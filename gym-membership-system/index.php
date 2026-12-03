<?php
require 'config/database.php';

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
    <title>Main Page</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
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
                    <li><a class="active" href="index.php"><span class="nav-icon">▦</span>Dashboard</a></li>
                    <li><a href="pages/member_records.php"><span class="nav-icon">♙</span>Members</a></li>
                    <li><a href="pages/payments.php"><span class="nav-icon">₱</span>Payment</a></li>
                    <li><a href="pages/renew.php"><span class="nav-icon">↻</span>Renewal</a></li>
                    <li><a href="pages/attendance.php"><span class="nav-icon">✓</span>Attendance</a></li>
                    <li><a href="pages/reports.php"><span class="nav-icon">▥</span>Reports</a></li>
                    <li><a href="pages/settings.php"><span class="nav-icon">⚙</span>Settings</a></li>
                    <li class="logout-item"><a href="pages/logout.php"><span class="nav-icon">⇥</span>Logout</a></li>
                </ul>
                </nav>
            </div>




            <div class="main-content">
                <div class="box1">
                    <h5>YOUR GYM AT GLANCE</h5>
                    <h1>Dashboard</h1>
                    <p>Membership, payments, and attendance overview<p>
                </div>


                <div class="box2">
                    <h5>Overview</h5>
                    <h2>Membership Analytics</h2>
                    <div class="analytics-content">



                        <div class="analytics-box">
                            <span>Total Members</span>
                            <!-- Display total members -->
                            <h1><?php echo $totalMembers; ?></h1> 
                        </div>




                        
                        <div class="analytics-box">
                            <span>Monthly Revenue</span>
                            <h1>0</h1>
                        </div>
                        <div class="analytics-box">
                            <span>Today Attendance</span>
                            <h1>0</h1>
                        </div>
                    </div>
                </div>


                
                <div class="box2">
                    <h5>Get Started</h5>
                    <h2>Quick Actions</h2>
                    <div class="button-content">
                        <button class="action-button" onclick="window.location.href='pages/member.php'">Add New Member</button>
                        <button class="action-button" onclick="window.location.href='pages/renew.php'">Renew Membership</button>
                        <button class="action-button" onclick="window.location.href='pages/attendance.php'">Attendance Management</button>
                        <button class="action-button" onclick="window.location.href='pages/cards.php'">Membership Card Management</button>
                    </div>
                </div>


                <section class="box3 dashboard-insights" aria-labelledby="dashboard-insights-title">
                    <div class="dashboard-insights-heading">
                        <div>
                            <h5>GYM ACTIVITY</h5>
                            <h2 id="dashboard-insights-title">Your gym at a glance</h2>
                            <p>Quick snapshots to help you stay on top of daily operations.</p>
                        </div>
                        <span class="dashboard-insights-period">Overview</span>
                    </div>

                    <div class="dashboard-insight-grid">
                        <article class="dashboard-insight-card">
                            <div class="dashboard-insight-top">
                                <span class="dashboard-insight-icon" aria-hidden="true">◷</span>
                                <span class="dashboard-insight-label">MEMBERSHIPS</span>
                            </div>
                            <h3>Expiring soon</h3>
                            <strong class="dashboard-insight-value">—</strong>
                            <p>Memberships ending in the next 7 days.</p>
                            <a href="pages/member_records.php" class="dashboard-insight-link">View members <span aria-hidden="true">→</span></a>
                        </article>

                        <article class="dashboard-insight-card">
                            <div class="dashboard-insight-top">
                                <span class="dashboard-insight-icon" aria-hidden="true">♙</span>
                                <span class="dashboard-insight-label">NEW MEMBERS</span>
                            </div>
                            <h3>Recent registrations</h3>
                            <strong class="dashboard-insight-value">—</strong>
                            <p>New members registered this month.</p>
                            <a href="pages/member_records.php" class="dashboard-insight-link">Member records <span aria-hidden="true">→</span></a>
                        </article>

                        <article class="dashboard-insight-card">
                            <div class="dashboard-insight-top">
                                <span class="dashboard-insight-icon" aria-hidden="true">✓</span>
                                <span class="dashboard-insight-label">CHECK-IN</span>
                            </div>
                            <h3>Today's attendance</h3>
                            <strong class="dashboard-insight-value">—</strong>
                            <p>Member visits recorded today.</p>
                            <a href="pages/attendance.php" class="dashboard-insight-link">View attendance <span aria-hidden="true">→</span></a>
                        </article>

                        <article class="dashboard-insight-card">
                            <div class="dashboard-insight-top">
                                <span class="dashboard-insight-icon" aria-hidden="true">▤</span>
                                <span class="dashboard-insight-label">MEMBERSHIP PLANS</span>
                            </div>
                            <h3>Plan overview</h3>
                            <strong class="dashboard-insight-value">—</strong>
                            <p>Explore the available membership plans.</p>
                            <a href="pages/cards.php" class="dashboard-insight-link">View plans <span aria-hidden="true">→</span></a>
                        </article>
                    </div>
                </section>

                

            </div>
        
        </div>
    </div>
</body>
</html>