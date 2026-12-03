<?php
session_start();
require '../config/database.php';

$renewalPlans = array(
    'Bronze' => array('days' => 7, 'price' => '50.00'),
    'Silver' => array('days' => 30, 'price' => '150.00'),
    'Gold' => array('days' => 365, 'price' => '500.00')
);
$paymentMethods = array('cash', 'gcash', 'bank_transfer');
$plansById = array();
$pageError = '';
$formError = '';
$success = isset($_SESSION['renewal_success']) ? $_SESSION['renewal_success'] : null;
unset($_SESSION['renewal_success']);

if (empty($_SESSION['renewal_csrf'])) {
    $_SESSION['renewal_csrf'] = bin2hex(random_bytes(32));
}

function renewEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function renewDateIsValid($value)
{
    if ($value === '') {
        return true;
    }

    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}

try {
    foreach ($renewalPlans as $name => $details) {
        $days = $details['days'];
        $price = $details['price'];
        $description = $name . ' membership (' . $days . ' days)';
        $setup = $conn->prepare(
            "INSERT INTO membership_plans (plan_name, duration_days, price, description, status)
             VALUES (?, ?, ?, ?, 'active')
             ON DUPLICATE KEY UPDATE plan_id = plan_id"
        );
        if (!$setup) {
            throw new RuntimeException('Unable to prepare renewal plan setup.');
        }
        $setup->bind_param('sids', $name, $days, $price, $description);
        if (!$setup->execute()) {
            throw new RuntimeException('Unable to set up renewal plans.');
        }
        $setup->close();

        $lookup = $conn->prepare(
            'SELECT plan_id, duration_days, price, status FROM membership_plans WHERE plan_name = ?'
        );
        if (!$lookup) {
            throw new RuntimeException('Unable to prepare renewal plan lookup.');
        }
        $lookup->bind_param('s', $name);
        if (!$lookup->execute()) {
            throw new RuntimeException('Unable to load renewal plans.');
        }
        $plan = $lookup->get_result()->fetch_assoc();
        $lookup->close();

        if (
            !$plan ||
            (int) $plan['duration_days'] !== $days ||
            (float) $plan['price'] !== (float) $price ||
            $plan['status'] !== 'active'
        ) {
            throw new RuntimeException('The ' . $name . ' plan is inactive or has different details.');
        }
        $plansById[(int) $plan['plan_id']] = array(
            'plan_name' => $name,
            'duration_days' => $days,
            'price' => $plan['price']
        );
    }
} catch (Throwable $exception) {
    error_log('Renewal plan setup failed: ' . $exception->getMessage());
    $pageError = $exception->getMessage();
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST' && $pageError === '') {
    $postedToken = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
    $memberId = filter_var(
        isset($_POST['member_id']) ? $_POST['member_id'] : null,
        FILTER_VALIDATE_INT,
        array('options' => array('min_range' => 1))
    );
    $planId = filter_var(
        isset($_POST['plan_id']) ? $_POST['plan_id'] : null,
        FILTER_VALIDATE_INT,
        array('options' => array('min_range' => 1))
    );
    $paymentMethod = isset($_POST['payment_method']) ? (string) $_POST['payment_method'] : '';

    if (!hash_equals($_SESSION['renewal_csrf'], $postedToken)) {
        $formError = 'Your form session expired. Refresh the page and try again.';
    } elseif (!$memberId || !isset($plansById[$planId])) {
        $formError = 'Choose a registered member and a valid plan.';
    } elseif (!in_array($paymentMethod, $paymentMethods, true)) {
        $formError = 'Choose a valid payment method.';
    } else {
        try {
            $conn->begin_transaction();

            $memberLookup = $conn->prepare('SELECT member_id FROM members WHERE member_id = ? FOR UPDATE');
            $memberLookup->bind_param('i', $memberId);
            if (!$memberLookup->execute() || !$memberLookup->get_result()->fetch_assoc()) {
                throw new RuntimeException('The selected member was not found.');
            }
            $memberLookup->close();

            $latestLookup = $conn->prepare(
                'SELECT membership_id, end_date, status
                 FROM memberships
                 WHERE member_id = ?
                 ORDER BY membership_id DESC
                 LIMIT 1
                 FOR UPDATE'
            );
            $latestLookup->bind_param('i', $memberId);
            if (!$latestLookup->execute()) {
                throw new RuntimeException('Unable to load the current membership.');
            }
            $latestMembership = $latestLookup->get_result()->fetch_assoc();
            $latestLookup->close();

            $today = new DateTimeImmutable('today');
            $startDate = $today;
            if (
                $latestMembership &&
                $latestMembership['status'] !== 'cancelled' &&
                $latestMembership['end_date'] >= $today->format('Y-m-d')
            ) {
                $startDate = (new DateTimeImmutable($latestMembership['end_date']))->modify('+1 day');
            }
            $endDate = $startDate->modify('+' . ($plansById[$planId]['duration_days'] - 1) . ' days');
            $startDateValue = $startDate->format('Y-m-d');
            $endDateValue = $endDate->format('Y-m-d');

            $insertMembership = $conn->prepare(
                "INSERT INTO memberships (member_id, plan_id, start_date, end_date, status)
                 VALUES (?, ?, ?, ?, 'active')"
            );
            $insertMembership->bind_param('iiss', $memberId, $planId, $startDateValue, $endDateValue);
            if (!$insertMembership->execute()) {
                throw new RuntimeException('Unable to create the new membership record.');
            }
            $newMembershipId = (int) $conn->insert_id;
            $insertMembership->close();

            if ($latestMembership) {
                $replaceCards = $conn->prepare(
                    "UPDATE membership_cards card
                     INNER JOIN memberships membership ON membership.membership_id = card.membership_id
                     SET card.card_status = 'replaced'
                     WHERE membership.member_id = ? AND card.card_status = 'active'"
                );
                $replaceCards->bind_param('i', $memberId);
                if (!$replaceCards->execute()) {
                    throw new RuntimeException('Unable to replace the previous membership card.');
                }
                $replaceCards->close();
            }

            $receiptNumber = 'REN-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(4)));
            $amount = $plansById[$planId]['price'];
            $insertPayment = $conn->prepare(
                "INSERT INTO payments
                    (membership_id, receipt_number, amount, payment_method, payment_status)
                 VALUES (?, ?, ?, ?, 'paid')"
            );
            $insertPayment->bind_param('isss', $newMembershipId, $receiptNumber, $amount, $paymentMethod);
            if (!$insertPayment->execute()) {
                throw new RuntimeException('Unable to save the renewal payment.');
            }
            $insertPayment->close();

            $qrToken = bin2hex(random_bytes(32));
            $insertCard = $conn->prepare(
                "INSERT INTO membership_cards (membership_id, qr_token, card_status)
                 VALUES (?, ?, 'active')"
            );
            $insertCard->bind_param('is', $newMembershipId, $qrToken);
            if (!$insertCard->execute()) {
                throw new RuntimeException('Unable to issue the renewed membership card.');
            }
            $insertCard->close();

            if ($latestMembership && $latestMembership['status'] === 'active') {
                $expirePrevious = $conn->prepare(
                    "UPDATE memberships SET status = 'expired' WHERE membership_id = ?"
                );
                $previousMembershipId = (int) $latestMembership['membership_id'];
                $expirePrevious->bind_param('i', $previousMembershipId);
                if (!$expirePrevious->execute()) {
                    throw new RuntimeException('Unable to update the previous membership status.');
                }
                $expirePrevious->close();
            }

            $conn->commit();
            $_SESSION['renewal_success'] = array(
                'member_id' => $memberId,
                'membership_id' => $newMembershipId,
                'plan_name' => $plansById[$planId]['plan_name'],
                'start_date' => $startDateValue,
                'end_date' => $endDateValue,
                'qr_token' => $qrToken
            );
            $_SESSION['renewal_csrf'] = bin2hex(random_bytes(32));
            header('Location: renew.php?member_id=' . (int) $memberId . '&renewed=1');
            exit;
        } catch (Throwable $exception) {
            $conn->rollback();
            error_log('Membership renewal failed: ' . $exception->getMessage());
            $formError = 'Renewal failed; no membership, payment, or card changes were saved.';
        }
    }
}

$search = isset($_GET['search']) ? substr(trim((string) $_GET['search']), 0, 100) : '';
$selectedMemberId = filter_var(
    isset($_GET['member_id']) ? $_GET['member_id'] : null,
    FILTER_VALIDATE_INT,
    array('options' => array('min_range' => 1))
);
$dateFrom = isset($_GET['date_from']) ? trim((string) $_GET['date_from']) : '';
$dateTo = isset($_GET['date_to']) ? trim((string) $_GET['date_to']) : '';
$filterError = '';
if (!renewDateIsValid($dateFrom) || !renewDateIsValid($dateTo)) {
    $filterError = 'Enter valid dates for the history filters.';
    $dateFrom = '';
    $dateTo = '';
} elseif ($dateFrom !== '' && $dateTo !== '' && $dateFrom > $dateTo) {
    $filterError = 'The start date must be on or before the end date.';
    $dateFrom = '';
    $dateTo = '';
}

$analytics = array('active' => 0, 'expiring' => 0, 'expired' => 0, 'renewals' => 0);
$memberResults = array();
$selectedMember = null;
$history = array();

if ($pageError === '') {
    try {
        $analyticsQuery = $conn->query(
            "SELECT
                SUM(latest.status = 'active' AND latest.end_date >= CURDATE()) AS active_count,
                SUM(latest.status = 'active' AND latest.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)) AS expiring_count,
                SUM(latest.status <> 'cancelled' AND (latest.status = 'expired' OR latest.end_date < CURDATE())) AS expired_count,
                (SELECT COUNT(*)
                 FROM memberships renewed
                 WHERE renewed.created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                   AND renewed.created_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 1 MONTH)
                   AND EXISTS (
                       SELECT 1 FROM memberships previous
                       WHERE previous.member_id = renewed.member_id
                         AND previous.membership_id < renewed.membership_id
                   )) AS renewals_count
             FROM memberships latest
             INNER JOIN (
                 SELECT member_id, MAX(membership_id) AS membership_id
                 FROM memberships GROUP BY member_id
             ) current_membership ON current_membership.membership_id = latest.membership_id"
        );
        if (!$analyticsQuery) {
            throw new RuntimeException('Unable to load membership analytics.');
        }
        $counts = $analyticsQuery->fetch_assoc();
        if ($counts) {
            $analytics = array(
                'active' => (int) $counts['active_count'],
                'expiring' => (int) $counts['expiring_count'],
                'expired' => (int) $counts['expired_count'],
                'renewals' => (int) $counts['renewals_count']
            );
        }

        if ($search !== '') {
            $memberSearch = $conn->prepare(
                "SELECT member_id, first_name, last_name
                 FROM members
                 WHERE CAST(member_id AS CHAR) = ? OR first_name LIKE ? OR last_name LIKE ?
                    OR CONCAT(first_name, ' ', last_name) LIKE ?
                 ORDER BY first_name, last_name LIMIT 20"
            );
            $likeSearch = '%' . $search . '%';
            $memberSearch->bind_param('ssss', $search, $likeSearch, $likeSearch, $likeSearch);
            if (!$memberSearch->execute()) {
                throw new RuntimeException('Unable to search registered members.');
            }
            $result = $memberSearch->get_result();
            while ($member = $result->fetch_assoc()) {
                $memberResults[] = $member;
            }
            $memberSearch->close();
        }

        if ($selectedMemberId) {
            $memberDetails = $conn->prepare(
                "SELECT person.member_id, person.first_name, person.last_name,
                        membership.membership_id, membership.start_date, membership.end_date,
                        membership.status, plan.plan_name
                 FROM members person
                 LEFT JOIN memberships membership ON membership.membership_id = (
                     SELECT MAX(current_membership.membership_id)
                     FROM memberships current_membership
                     WHERE current_membership.member_id = person.member_id
                 )
                 LEFT JOIN membership_plans plan ON plan.plan_id = membership.plan_id
                 WHERE person.member_id = ?"
            );
            $memberDetails->bind_param('i', $selectedMemberId);
            if (!$memberDetails->execute()) {
                throw new RuntimeException('Unable to load selected member details.');
            }
            $selectedMember = $memberDetails->get_result()->fetch_assoc();
            $memberDetails->close();
        }

        $historySql =
            "SELECT CONCAT(person.first_name, ' ', person.last_name) AS member_name,
                    previous_plan.plan_name AS previous_plan, current_plan.plan_name AS new_plan,
                    membership.created_at AS renewal_date, membership.end_date AS expiration_date,
                    COALESCE((SELECT payment.payment_status FROM payments payment
                              WHERE payment.membership_id = membership.membership_id
                              ORDER BY payment.payment_id DESC LIMIT 1), 'pending') AS payment_status
             FROM memberships membership
             INNER JOIN members person ON person.member_id = membership.member_id
             INNER JOIN membership_plans current_plan ON current_plan.plan_id = membership.plan_id
             INNER JOIN memberships previous_membership ON previous_membership.membership_id = (
                 SELECT MAX(previous.membership_id) FROM memberships previous
                 WHERE previous.member_id = membership.member_id
                   AND previous.membership_id < membership.membership_id
             )
             INNER JOIN membership_plans previous_plan ON previous_plan.plan_id = previous_membership.plan_id
             WHERE 1 = 1";
        $historyParams = array();
        $historyTypes = '';
        if ($search !== '') {
            $historySql .= " AND (CONCAT(person.first_name, ' ', person.last_name) LIKE ? OR CAST(person.member_id AS CHAR) = ?)";
            $historyParams[] = '%' . $search . '%';
            $historyParams[] = $search;
            $historyTypes .= 'ss';
        }
        if ($dateFrom !== '') {
            $historySql .= ' AND DATE(membership.created_at) >= ?';
            $historyParams[] = $dateFrom;
            $historyTypes .= 's';
        }
        if ($dateTo !== '') {
            $historySql .= ' AND DATE(membership.created_at) <= ?';
            $historyParams[] = $dateTo;
            $historyTypes .= 's';
        }
        $historySql .= ' ORDER BY membership.created_at DESC, membership.membership_id DESC';

        if ($historyParams) {
            $historyQuery = $conn->prepare($historySql);
            $historyQuery->bind_param($historyTypes, ...$historyParams);
            if (!$historyQuery->execute()) {
                throw new RuntimeException('Unable to load renewal history.');
            }
            $historyResult = $historyQuery->get_result();
        } else {
            $historyResult = $conn->query($historySql);
            if (!$historyResult) {
                throw new RuntimeException('Unable to load renewal history.');
            }
        }
        while ($renewal = $historyResult->fetch_assoc()) {
            $history[] = $renewal;
        }
        if (isset($historyQuery)) {
            $historyQuery->close();
        }

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="membership-renewals-' . date('Y-m-d') . '.csv"');
            $output = fopen('php://output', 'w');
            fputcsv($output, array('Member name', 'Previous plan', 'New plan', 'Renewal date', 'Expiration date', 'Payment status'));
            foreach ($history as $renewal) {
                fputcsv($output, array(
                    $renewal['member_name'], $renewal['previous_plan'], $renewal['new_plan'],
                    $renewal['renewal_date'], $renewal['expiration_date'], $renewal['payment_status']
                ));
            }
            fclose($output);
            exit;
        }
    } catch (Throwable $exception) {
        error_log('Renewal page data load failed: ' . $exception->getMessage());
        $pageError = 'Some membership information could not be loaded. Please try again.';
    }
}

$exportQuery = $_GET;
$exportQuery['export'] = 'csv';
$exportUrl = 'renew.php?' . http_build_query($exportQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renew Membership | Gym System</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="mid-box">
            <div class="sidebar">
                <div class="sidebar-brand">
                    <span class="brand-mark">G</span>
                    <div><strong>Gym System</strong><small>Management</small></div>
                </div>
                <nav class="sidebar-nav" aria-label="Main navigation">
                    <ul>
                        <li><a href="../index.php"><span class="nav-icon">▦</span>Dashboard</a></li>
                        <li><a href="member_records.php"><span class="nav-icon">♙</span>Members</a></li>
                        <li><a href="payments.php"><span class="nav-icon">₱</span>Payment</a></li>
                        <li><a class="active" href="renew.php"><span class="nav-icon">↻</span>Renewal</a></li>
                        <li><a href="attendance.php"><span class="nav-icon">✓</span>Attendance</a></li>
                        <li><a href="reports.php"><span class="nav-icon">▥</span>Reports</a></li>
                        <li><a href="settings.php"><span class="nav-icon">⚙</span>Settings</a></li>
                        <li class="logout-item"><a href="pages/logout.php"><span class="nav-icon">⇥</span>Logout</a></li>
                    </ul>
                </nav>
            </div>

            <main class="main-content renew-page">
                <header class="renew-header">
                    <span class="renew-eyebrow">MEMBERSHIP MANAGEMENT</span>
                    <h1>Renew Membership</h1>
                    <p>Review membership details, renewal records, and payment history.</p>
                </header>

                <?php if ($pageError !== ''): ?>
                    <div class="renew-alert renew-alert-error" role="alert"><?php echo renewEscape($pageError); ?></div>
                <?php endif; ?>
                <?php if ($formError !== ''): ?>
                    <div class="renew-alert renew-alert-error" role="alert"><?php echo renewEscape($formError); ?></div>
                <?php endif; ?>
                <?php if ($filterError !== ''): ?>
                    <div class="renew-alert renew-alert-error" role="alert"><?php echo renewEscape($filterError); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="renew-alert renew-alert-success" role="status">
                        Renewed <?php echo renewEscape($success['plan_name']); ?> membership for member #<?php echo (int) $success['member_id']; ?>.
                        New membership card token: <?php echo renewEscape($success['qr_token']); ?>
                    </div>
                <?php endif; ?>

                <section class="renew-overview">
                    <div class="renew-section-heading">
                        <div><span class="renew-eyebrow">AT A GLANCE</span><h2>Membership analytics</h2></div>
                    </div>
                    <div class="renew-stats">
                        <article class="renew-stat"><span>Active memberships</span><strong><?php echo $analytics['active']; ?></strong></article>
                        <article class="renew-stat"><span>Expiring soon</span><strong><?php echo $analytics['expiring']; ?></strong></article>
                        <article class="renew-stat"><span>Expired memberships</span><strong><?php echo $analytics['expired']; ?></strong></article>
                        <article class="renew-stat"><span>Renewals this month</span><strong><?php echo $analytics['renewals']; ?></strong></article>
                    </div>
                </section>

                <section class="renew-panel">
                    <div class="renew-section-heading">
                        <div><span class="renew-eyebrow">MEMBER RENEWAL</span><h2>Search member</h2></div>
                    </div>
                    <form class="renew-search-form" method="get" action="renew.php">
                        <label for="member-search">Member name or ID
                            <input id="member-search" name="search" type="search" maxlength="100" value="<?php echo renewEscape($search); ?>" placeholder="Search registered members">
                        </label>
                        <button class="renew-button renew-button-secondary" type="submit">Search</button>
                    </form>

                    <?php if ($search !== ''): ?>
                        <div class="renew-member-results">
                            <?php if ($memberResults): ?>
                                <?php foreach ($memberResults as $member): ?>
                                    <a class="renew-member-result" href="renew.php?member_id=<?php echo (int) $member['member_id']; ?>">
                                        <span><?php echo renewEscape($member['first_name'] . ' ' . $member['last_name']); ?></span>
                                        <small>Member #<?php echo (int) $member['member_id']; ?></small>
                                        <strong>View details →</strong>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="renew-empty-note">No registered members matched that search.</p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($selectedMember): ?>
                        <?php
                        $currentStatus = 'No membership';
                        if ($selectedMember['membership_id'] !== null) {
                            if ($selectedMember['status'] === 'cancelled') {
                                $currentStatus = 'Cancelled';
                            } elseif ($selectedMember['status'] === 'expired' || $selectedMember['end_date'] < date('Y-m-d')) {
                                $currentStatus = 'Expired';
                            } else {
                                $currentStatus = 'Active';
                            }
                        }
                        ?>
                        <div class="renew-current-membership">
                            <div class="renew-current-heading">
                                <div>
                                    <span class="renew-eyebrow">CURRENT MEMBERSHIP DETAILS</span>
                                    <h3><?php echo renewEscape($selectedMember['first_name'] . ' ' . $selectedMember['last_name']); ?></h3>
                                    <small>Member #<?php echo (int) $selectedMember['member_id']; ?></small>
                                </div>
                                <span class="renew-status"><?php echo renewEscape($currentStatus); ?></span>
                            </div>
                            <?php if ($selectedMember['membership_id'] !== null): ?>
                                <dl class="renew-detail-grid">
                                    <div><dt>Current plan</dt><dd><?php echo renewEscape($selectedMember['plan_name']); ?></dd></div>
                                    <div><dt>Start date</dt><dd><?php echo renewEscape(date('M d, Y', strtotime($selectedMember['start_date']))); ?></dd></div>
                                    <div><dt>Expiration date</dt><dd><?php echo renewEscape(date('M d, Y', strtotime($selectedMember['end_date']))); ?></dd></div>
                                    <div><dt>Membership status</dt><dd><?php echo renewEscape($currentStatus); ?></dd></div>
                                </dl>
                            <?php else: ?>
                                <p class="renew-empty-note">This member does not have a previous membership.</p>
                            <?php endif; ?>
                        </div>
                        <form class="renew-issue-form" method="post" action="renew.php?member_id=<?php echo (int) $selectedMember['member_id']; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo renewEscape($_SESSION['renewal_csrf']); ?>">
                            <input type="hidden" name="member_id" value="<?php echo (int) $selectedMember['member_id']; ?>">
                            <label for="renew-plan">New plan
                                <select id="renew-plan" name="plan_id" required>
                                    <option value="">Select a plan</option>
                                    <?php foreach ($plansById as $planId => $plan): ?>
                                        <option value="<?php echo $planId; ?>">
                                            <?php echo renewEscape($plan['plan_name']); ?> — ₱<?php echo number_format((float) $plan['price'], 2); ?> / <?php echo $plan['duration_days']; ?> days
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label for="renew-payment-method">Payment method
                                <select id="renew-payment-method" name="payment_method" required>
                                    <option value="">Select a payment method</option>
                                    <option value="cash">Cash</option>
                                    <option value="gcash">GCash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                </select>
                            </label>
                            <button class="renew-button renew-button-primary" type="submit">Confirm Renewal</button>
                        </form>
                    <?php elseif ($selectedMemberId): ?>
                        <p class="renew-empty-note">That member ID was not found.</p>
                    <?php endif; ?>
                </section>

                <section class="renew-panel renew-history">
                    <div class="renew-section-heading renew-history-heading">
                        <div><span class="renew-eyebrow">MEMBERSHIP RECORDS</span><h2>Renewal history</h2></div>
                        <a class="renew-button renew-button-secondary" href="<?php echo renewEscape($exportUrl); ?>">Export report</a>
                    </div>
                    <form class="renew-history-filters" method="get" action="renew.php">
                        <label for="history-search">Member name or ID
                            <input id="history-search" name="search" type="search" maxlength="100" value="<?php echo renewEscape($search); ?>" placeholder="Search history">
                        </label>
                        <label for="history-from">Renewed from
                            <input id="history-from" name="date_from" type="date" value="<?php echo renewEscape($dateFrom); ?>">
                        </label>
                        <label for="history-to">Renewed to
                            <input id="history-to" name="date_to" type="date" value="<?php echo renewEscape($dateTo); ?>">
                        </label>
                        <button class="renew-button renew-button-secondary" type="submit">Apply filters</button>
                    </form>
                    <div class="renew-table-wrap">
                        <table class="renew-table">
                            <thead><tr><th>Member name</th><th>Previous plan</th><th>New plan</th><th>Renewal date</th><th>Expiration date</th><th>Payment status</th></tr></thead>
                            <tbody>
                                <?php if ($history): ?>
                                    <?php foreach ($history as $renewal): ?>
                                        <tr>
                                            <td><?php echo renewEscape($renewal['member_name']); ?></td>
                                            <td><?php echo renewEscape($renewal['previous_plan']); ?></td>
                                            <td><?php echo renewEscape($renewal['new_plan']); ?></td>
                                            <td><?php echo renewEscape(date('M d, Y', strtotime($renewal['renewal_date']))); ?></td>
                                            <td><?php echo renewEscape(date('M d, Y', strtotime($renewal['expiration_date']))); ?></td>
                                            <td><?php echo renewEscape(ucfirst($renewal['payment_status'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td class="renew-empty-cell" colspan="6">No renewal records match these filters.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
