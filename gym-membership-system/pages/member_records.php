
<?php
require '../config/database.php';

// Retrieve all registered members
$query = "
    SELECT
        member_id,
        first_name,
        last_name,
        age,
        gender,
        contact_number,
        email,
        address,
        created_at
    FROM members
    ORDER BY created_at DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Members Management</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <div class="mid-box">
        <div class="sidebar">
                <div class="sidebar-brand">
                    <span class="brand-mark">G</span>
                    <div>
                        <strong>Gym System</strong>
                        <small>Management</small>
                    </div>
                </div>
                <nav class="sidebar-nav" aria-label="Main navigation">
                <ul>
                    <li><a href="../index.php"><span class="nav-icon">▦</span>Dashboard</a></li>
                    <li><a class="active" href="pages/member_records.php"><span class="nav-icon">♙</span>Members</a></li>
                    <li><a href="payments.php"><span class="nav-icon">₱</span>Payment</a></li>
                    <li><a href="renew.php"><span class="nav-icon">↻</span>Renewal</a></li>
                    <li><a href="attendance.php"><span class="nav-icon">✓</span>Attendance</a></li>
                    <li><a href="reports.php"><span class="nav-icon">▥</span>Reports</a></li>
                    <li><a href="settings.php"><span class="nav-icon">⚙</span>Settings</a></li>
                    <li class="logout-item"><a href="pages/logout.php"><span class="nav-icon">⇥</span>Logout</a></li>
                </ul>
                </nav>
            </div>

        <div class="main-content">

            <!-- PAGE HEADER -->
            <div class="box1">
                <div class="member-records-heading">
                    <div>
                        <h5>MEMBER RECORDS</h5>
                        <h1>Members Management</h1>
                        <p>View and manage all registered gym members.</p>
                    </div>
                    <a class="member-back" href="../index.php">Back to Dashboard</a>
                </div>
            </div>


            <!-- MEMBERS TABLE -->
            <div class="box2">

                <div class="table-heading">
                    <div>
                        <h5>MEMBERS</h5>
                        <h2>Registered Members</h2>
                    </div>

                    <span>
                        Total Members:
                        <strong><?php echo $result->num_rows; ?></strong>
                    </span>
                </div>


                <div class="table-container">

                    <table class="members-table">

                        <thead>
                            <tr>
                                <th>Member ID</th>
                                <th>Full Name</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Contact Number</th>
                                <th>Email Address</th>
                                <th>Address</th>
                                <th>Date Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($result->num_rows > 0): ?>

                                <?php while ($member = $result->fetch_assoc()): ?>

                                    <tr>

                                        <td>
                                            <?php echo htmlspecialchars($member['member_id']); ?>
                                        </td>

                                        <td>
                                            <strong>
                                                <?php
                                                echo htmlspecialchars(
                                                    $member['first_name'] . ' ' . $member['last_name']
                                                );
                                                ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($member['age'] ?? '—'); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($member['gender'] ?? '—'); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($member['contact_number']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($member['email'] ?? '—'); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($member['address']); ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo $member['created_at']
                                                ? date('M d, Y', strtotime($member['created_at']))
                                                : '—';
                                            ?>
                                        </td>

                                        <td class="action-column">
                                            <!-- Future action buttons will go here -->
                                            —
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9" class="empty-record">
                                        No registered members found.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
