<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports &amp; Analytics | Gym System</title>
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
                        <li><a href="payments.php"><span class="nav-icon">₱</span>Payment</a></li>
                        <li><a href="renew.php"><span class="nav-icon">↻</span>Renewal</a></li>
                        <li><a href="attendance.php"><span class="nav-icon">✓</span>Attendance</a></li>
                        <li><a class="active" href="reports.php"><span class="nav-icon">▥</span>Reports</a></li>
                        <li><a href="settings.php"><span class="nav-icon">⚙</span>Settings</a></li>
                        <li class="logout-item"><a href="pages/logout.php"><span class="nav-icon">⇥</span>Logout</a></li>
                    </ul>
                </nav>
            </div>

            <main class="main-content reports-page">
                <header class="reports-header">
                    <div>
                        <span class="reports-eyebrow">BUSINESS OVERVIEW</span>
                        <h1>Reports &amp; Analytics</h1>
                        <p>Keep an eye on membership, revenue, and attendance performance.</p>
                    </div>
                    <span class="reports-connection-status"><span aria-hidden="true"></span> Database not connected</span>
                </header>

                <div class="reports-notice" role="status">
                    This is a frontend preview. Report values will appear after the database is connected.
                </div>

                <section class="reports-overview" aria-labelledby="reports-overview-title">
                    <div class="reports-section-heading">
                        <div>
                            <span class="reports-eyebrow">AT A GLANCE</span>
                            <h2 id="reports-overview-title">Performance summary</h2>
                        </div>
                        <span class="reports-period">Current month · Preview</span>
                    </div>
                    <div class="reports-stats">
                        <article class="reports-stat">
                            <span class="reports-stat-icon" aria-hidden="true">₱</span>
                            <div><span>Revenue</span><strong>—</strong><small>Payment totals</small></div>
                        </article>
                        <article class="reports-stat">
                            <span class="reports-stat-icon" aria-hidden="true">♙</span>
                            <div><span>Active members</span><strong>—</strong><small>Current memberships</small></div>
                        </article>
                        <article class="reports-stat">
                            <span class="reports-stat-icon" aria-hidden="true">✓</span>
                            <div><span>Attendance</span><strong>—</strong><small>Check-ins this month</small></div>
                        </article>
                        <article class="reports-stat">
                            <span class="reports-stat-icon" aria-hidden="true">↻</span>
                            <div><span>Renewals</span><strong>—</strong><small>Renewals this month</small></div>
                        </article>
                    </div>
                </section>

                <div class="reports-grid">
                    <section class="reports-panel reports-chart-panel" aria-labelledby="revenue-report-title">
                        <div class="reports-section-heading">
                            <div>
                                <span class="reports-eyebrow">REVENUE</span>
                                <h2 id="revenue-report-title">Revenue overview</h2>
                            </div>
                            <span class="reports-panel-period">Last 6 months</span>
                        </div>
                        <div class="reports-empty-chart">
                            <div class="reports-chart-grid" aria-hidden="true"></div>
                            <div class="reports-chart-message">
                                <span aria-hidden="true">▥</span>
                                <strong>Revenue data will appear here</strong>
                                <p>Connect payment records to view monthly revenue trends.</p>
                            </div>
                            <div class="reports-chart-months" aria-hidden="true">
                                <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span>
                            </div>
                        </div>
                    </section>

                    <section class="reports-panel reports-membership-panel" aria-labelledby="membership-report-title">
                        <div class="reports-section-heading">
                            <div>
                                <span class="reports-eyebrow">MEMBERSHIPS</span>
                                <h2 id="membership-report-title">Membership status</h2>
                            </div>
                        </div>
                        <div class="reports-status-list">
                            <div><span class="reports-status-dot reports-dot-active"></span><span>Active memberships</span><strong>—</strong></div>
                            <div><span class="reports-status-dot reports-dot-expiring"></span><span>Expiring soon</span><strong>—</strong></div>
                            <div><span class="reports-status-dot reports-dot-expired"></span><span>Expired memberships</span><strong>—</strong></div>
                        </div>
                        <p class="reports-panel-note">Membership counts will populate when the membership data source is connected.</p>
                    </section>
                </div>

                <section class="reports-panel reports-activity-panel" aria-labelledby="reports-activity-title">
                    <div class="reports-section-heading">
                        <div>
                            <span class="reports-eyebrow">REPORT CENTER</span>
                            <h2 id="reports-activity-title">Available reports</h2>
                            <p>Report previews are ready for data integration.</p>
                        </div>
                    </div>
                    <div class="reports-table-wrap">
                        <table class="reports-table">
                            <thead>
                                <tr>
                                    <th scope="col">Report</th>
                                    <th scope="col">Includes</th>
                                    <th scope="col">Data status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Revenue report</strong></td>
                                    <td>Payments, totals, and monthly trends</td>
                                    <td><span class="reports-pending">Awaiting connection</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Membership report</strong></td>
                                    <td>Plan distribution and membership status</td>
                                    <td><span class="reports-pending">Awaiting connection</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Attendance report</strong></td>
                                    <td>Check-ins and visit trends</td>
                                    <td><span class="reports-pending">Awaiting connection</span></td>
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