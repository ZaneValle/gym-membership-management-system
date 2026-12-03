<?php
require '../config/database.php';

// Get total registered members
$totalMembersQuery = "SELECT COUNT(*) AS total FROM members";
$totalMembersResult = $conn->query($totalMembersQuery);

$totalMembers = 0;

if ($totalMembersResult) {
    $row = $totalMembersResult->fetch_assoc();
    $totalMembers = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments | Gym System</title>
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
                    <li><a href="member_records.php"><span class="nav-icon">♙</span>Members</a></li>
                    <li><a class="active" href="payments.php"><span class="nav-icon">₱</span>Payment</a></li>
                    <li><a href="renew.php"><span class="nav-icon">↻</span>Renewal</a></li>
                    <li><a href="attendance.php"><span class="nav-icon">✓</span>Attendance</a></li>
                    <li><a href="reports.php"><span class="nav-icon">▥</span>Reports</a></li>
                    <li><a href="settings.php"><span class="nav-icon">⚙</span>Settings</a></li>
                    <li class="logout-item"><a href="pages/logout.php"><span class="nav-icon">⇥</span>Logout</a></li>
                </ul>
                </nav>
            </div>




            <main class="main-content payments-page">
                <header class="payments-header">
                    <div>
                        <span class="payments-eyebrow">PAYMENT MANAGEMENT</span>
                        <h1>Payments</h1>
                        <p>Review member transactions and keep track of gym revenue.</p>
                    </div>
                </header>

                <section class="payments-overview" aria-labelledby="payments-overview-title">
                    <div class="payments-section-heading">
                        <div>
                            <span class="payments-eyebrow">AT A GLANCE</span>
                            <h2 id="payments-overview-title">Payment overview</h2>
                        </div>
                        <span class="payments-note">Summary updates when payment tracking is connected</span>
                    </div>
                    <div class="payments-stats">
                        <article class="payments-stat">
                            <span class="payments-stat-icon" aria-hidden="true">₱</span>
                            <div>
                                <span>Revenue this month</span>
                                <strong>—</strong>
                            </div>
                            <small>Current month</small>
                        </article>
                        <article class="payments-stat">
                            <span class="payments-stat-icon" aria-hidden="true">↗</span>
                            <div>
                                <span>Today's revenue</span>
                                <strong>—</strong>
                            </div>
                            <small>Today's payments</small>
                        </article>
                        <article class="payments-stat">
                            <span class="payments-stat-icon" aria-hidden="true">▤</span>
                            <div>
                                <span>Total transactions</span>
                                <strong>—</strong>
                            </div>
                            <small>All recorded payments</small>
                        </article>
                    </div>
                </section>

                <section class="payments-records" aria-labelledby="payment-records-title">
                    <div class="payments-section-heading payments-records-heading">
                        <div>
                            <span class="payments-eyebrow">TRANSACTION HISTORY</span>
                            <h2 id="payment-records-title">Payment records</h2>
                            <p>Search and review member payment details.</p>
                        </div>
                    </div>
                    <form class="payments-search-form">
                        <label for="payment-search">Search payments
                            <input id="payment-search" name="search" type="search" placeholder="Search by member or receipt number">
                        </label>
                        <label for="payment-date">Payment date
                            <select id="payment-date" name="payment_date">
                                <option value="all">All dates</option>
                                <option value="today">Today</option>
                                <option value="week">This week</option>
                                <option value="month">This month</option>
                            </select>
                        </label>
                        <button class="payments-button" type="button">Search</button>
                    </form>
                    <div class="payments-table-wrap">
                        <table class="payments-table">
                            <thead>
                                <tr>
                                    <th scope="col">First name</th>
                                    <th scope="col">Last name</th>
                                    <th scope="col">Receipt number</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Membership plan</th>
                                    <th scope="col">Payment date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="payments-empty-record" colspan="6">Payment records will appear here when payment tracking is connected.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        
        </div>
    </div>
</body>
</html>