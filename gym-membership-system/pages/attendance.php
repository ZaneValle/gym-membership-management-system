<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance | Gym System</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="mid-box">
            <aside class="sidebar">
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
                        <li><a class="active" href="attendance.php"><span class="nav-icon">✓</span>Attendance</a></li>
                        <li><a href="reports.php"><span class="nav-icon">▥</span>Reports</a></li>
                        <li><a href="settings.php"><span class="nav-icon">⚙</span>Settings</a></li>
                        <li class="logout-item"><a href="logout.php"><span class="nav-icon">⇥</span>Logout</a></li>
                    </ul>
                </nav>
            </aside>

            <main class="main-content attendance-page">
                <header class="attendance-header">
                    <div>
                        <span class="attendance-eyebrow">MEMBER CHECK-IN</span>
                        <h1>Attendance</h1>
                        <p>Track gym visits and review member check-ins.</p>
                    </div>
                </header>

                <section class="attendance-overview" aria-labelledby="attendance-overview-title">
                    <div class="attendance-section-heading">
                        <div>
                            <span class="attendance-eyebrow">AT A GLANCE</span>
                            <h2 id="attendance-overview-title">Attendance overview</h2>
                        </div>
                        <span class="attendance-placeholder-note">Stats will appear when tracking is connected</span>
                    </div>
                    <div class="attendance-stats">
                        <article class="attendance-stat">
                            <span class="attendance-stat-icon">✓</span>
                            <div>
                                <span>Total check-ins</span>
                                <strong>—</strong>
                            </div>
                            <small>All time</small>
                        </article>
                        <article class="attendance-stat">
                            <span class="attendance-stat-icon">▦</span>
                            <div>
                                <span>This week</span>
                                <strong>—</strong>
                            </div>
                            <small>Weekly visits</small>
                        </article>
                        <article class="attendance-stat">
                            <span class="attendance-stat-icon">◷</span>
                            <div>
                                <span>This month</span>
                                <strong>—</strong>
                            </div>
                            <small>Monthly visits</small>
                        </article>
                    </div>
                </section>

                <section class="attendance-tools" aria-label="Attendance check-in options">
                    <article class="attendance-panel scanner-panel">
                        <div class="attendance-section-heading">
                            <div>
                                <span class="attendance-eyebrow">QUICK CHECK-IN</span>
                                <h2>QR scanner</h2>
                            </div>
                            <span class="attendance-status"><span></span> Not connected</span>
                        </div>
                        <div class="scanner-preview" role="status">
                            <span class="scanner-frame" aria-hidden="true"></span>
                            <strong>Camera preview</strong>
                            <p>Scanner preview will appear here when the camera is connected.</p>
                        </div>
                        <button class="attendance-button attendance-button-muted" type="button" disabled>Scanner unavailable</button>
                    </article>

                    <article class="attendance-panel manual-checkin-panel">
                        <div class="attendance-section-heading">
                            <div>
                                <span class="attendance-eyebrow">MANUAL CHECK-IN</span>
                                <h2>Find a member</h2>
                            </div>
                        </div>
                        <p class="attendance-panel-copy">Enter a member ID to look them up and record a visit.</p>
                        <form class="attendance-member-form">
                            <label for="member-id">Member ID</label>
                            <div class="attendance-input-row">
                                <input id="member-id" name="member_id" type="text" placeholder="e.g. 1024">
                                <button class="attendance-button" type="button">Find member</button>
                            </div>
                        </form>
                        <p class="attendance-form-note">Member lookup and check-in are not connected yet.</p>
                    </article>
                </section>

                <section class="attendance-panel attendance-records" aria-labelledby="attendance-records-title">
                    <div class="attendance-section-heading attendance-records-heading">
                        <div>
                            <span class="attendance-eyebrow">CHECK-IN HISTORY</span>
                            <h2 id="attendance-records-title">Attendance records</h2>
                            <p>Review and search member visit records.</p>
                        </div>
                        <button class="attendance-button attendance-button-outline" type="button" disabled>Export records</button>
                    </div>
                    <form class="attendance-search-form">
                        <label class="attendance-search-field" for="attendance-search">Search records
                            <input id="attendance-search" type="search" placeholder="Search by member name">
                        </label>
                        <label class="attendance-date-field" for="attendance-date">Date range
                            <select id="attendance-date" name="date_range">
                                <option value="all">All dates</option>
                                <option value="today">Today</option>
                                <option value="week">This week</option>
                                <option value="month">This month</option>
                            </select>
                        </label>
                        <button class="attendance-button" type="button">Search</button>
                    </form>
                    <div class="attendance-table-wrap">
                        <table class="attendance-table">
                            <thead>
                                <tr>
                                    <th scope="col">First name</th>
                                    <th scope="col">Last name</th>
                                    <th scope="col">Membership card type</th>
                                    <th scope="col">Time in</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="attendance-empty-record" colspan="4">No attendance records yet.</td>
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