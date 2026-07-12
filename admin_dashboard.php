<?php
// admin_dashboard.php
// EventNest - College Event Management System
// Admin Dashboard - Integrated with Login, Register, and Homepage design language
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventNest · Admin Dashboard</title>
    <!-- Font Awesome 6 (free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: #f5f7fc;
            min-height: 100vh;
            display: flex;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 270px;
            background: #0d1b2a;
            color: #b8c9e8;
            padding: 2rem 1.2rem;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            flex-shrink: 0;
            border-right: 1px solid rgba(255,255,255,0.03);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 1.7rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 2.8rem;
            letter-spacing: -0.5px;
        }

        .sidebar-brand i {
            color: #5f7cff;
            font-size: 2rem;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            flex: 1;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.8rem 1rem;
            border-radius: 14px;
            color: #9aafd0;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .sidebar-nav a i {
            width: 1.6rem;
            font-size: 1.1rem;
            text-align: center;
            color: #7a8fb5;
        }

        .sidebar-nav a:hover {
            background: #1a2d44;
            color: #ffffff;
        }

        .sidebar-nav a:hover i {
            color: #5f7cff;
        }

        .sidebar-nav a.active {
            background: #1f3460;
            color: #ffffff;
            box-shadow: 0 4px 16px rgba(79, 110, 247, 0.15);
        }

        .sidebar-nav a.active i {
            color: #5f7cff;
        }

        .sidebar-footer {
            border-top: 1px solid #1f2d44;
            padding-top: 1.5rem;
            margin-top: 0.8rem;
            font-size: 0.85rem;
        }

        .sidebar-footer a {
            color: #9aafd0;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.6rem 0;
            transition: 0.2s;
        }

        .sidebar-footer a:hover {
            color: #ffffff;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            padding: 2rem 2.8rem 3rem;
            overflow-x: auto;
        }

        /* ===== TOP BAR (matches homepage/login style) ===== */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.2rem;
            margin-bottom: 2.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
        }

        .top-bar h1 {
            font-size: 2rem;
            font-weight: 800;
            color: #1e1e2f;
            letter-spacing: -0.8px;
        }

        .top-bar h1 i {
            color: #4f6ef7;
            margin-right: 0.6rem;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: white;
            padding: 0.4rem 1.2rem 0.4rem 0.8rem;
            border-radius: 60px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.02);
            border: 1px solid #e6edf8;
        }

        .admin-profile .avatar {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #4f6ef7, #7a5cf7);
            border-radius: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .admin-profile .info {
            font-weight: 500;
            font-size: 0.9rem;
            color: #1a2a44;
        }

        .admin-profile .info small {
            display: block;
            font-weight: 400;
            color: #7a8fb5;
            font-size: 0.7rem;
        }

        /* ===== STATS CARDS (matches homepage category cards) ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.8rem;
        }

        .stat-card {
            background: white;
            border-radius: 28px;
            padding: 1.5rem 1.5rem;
            box-shadow: 0 10px 25px -8px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.02);
            transition: 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: #4f6ef7;
            border-radius: 0 4px 4px 0;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -12px rgba(79, 110, 247, 0.12);
            border-color: #e0e8ff;
        }

        .stat-card .label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #6b7f9e;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .stat-card .number {
            font-size: 2.4rem;
            font-weight: 700;
            color: #1e1e2f;
            margin-top: 0.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .stat-card .number i {
            font-size: 1.2rem;
            color: #4f6ef7;
        }

        .stat-card .trend {
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.4rem;
            color: #2a8e5c;
        }

        .stat-card .trend.down {
            color: #b13b30;
        }

        /* ===== SECTION HEADER (matches homepage section-title) ===== */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 2.5rem 0 1.2rem 0;
        }

        .section-header h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e1e2f;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .section-header h2 i {
            color: #4f6ef7;
        }

        .section-header .btn-soft {
            background: #eef2ff;
            padding: 0.4rem 1.2rem;
            border-radius: 60px;
            font-weight: 600;
            font-size: 0.8rem;
            color: #4f6ef7;
            border: none;
            cursor: default;
            transition: 0.2s;
        }

        .section-header .btn-soft i {
            margin-right: 4px;
        }

        .section-header .btn-soft:hover {
            background: #dce4ff;
            transform: scale(1.02);
        }

        /* ===== TABLE (clean, matches homepage cards) ===== */
        .table-wrapper {
            background: white;
            border-radius: 28px;
            padding: 0.2rem 0.2rem 0.2rem 0.2rem;
            border: 1px solid #f0f3fa;
            overflow-x: auto;
            box-shadow: 0 12px 28px -10px rgba(0, 0, 0, 0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th {
            text-align: left;
            padding: 1.2rem 1.2rem 0.8rem 1.2rem;
            font-weight: 600;
            color: #3b4d6a;
            border-bottom: 1px solid #edf2f9;
            font-size: 0.75rem;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        td {
            padding: 0.9rem 1.2rem;
            border-bottom: 1px solid #f1f6fd;
            color: #1a2a44;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #fafcff;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }

        .user-cell .avatar-sm {
            width: 34px;
            height: 34px;
            background: #eef2ff;
            border-radius: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #4f6ef7;
            font-size: 0.75rem;
            flex-shrink: 0;
        }

        .status-badge {
            display: inline-block;
            padding: 0.2rem 0.9rem;
            border-radius: 60px;
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: capitalize;
        }

        .status-badge.active {
            background: #e2f3e4;
            color: #117f3a;
        }

        .status-badge.pending {
            background: #fff3d6;
            color: #a86800;
        }

        .status-badge.reported {
            background: #fee9e7;
            color: #b13b30;
        }

        .status-badge.flagged {
            background: #fde8e8;
            color: #b13b30;
        }

        .status-badge.upcoming {
            background: #dbeafe;
            color: #1a5c9e;
        }

        .action-icons {
            display: flex;
            gap: 0.6rem;
            font-size: 0.95rem;
            color: #687f9e;
        }

        .action-icons i {
            cursor: default;
            transition: 0.15s;
            padding: 0.2rem;
            border-radius: 8px;
        }

        .action-icons i:hover {
            background: #eef2ff;
            color: #4f6ef7;
        }

        .action-icons i.fa-check-circle {
            color: #2a8e5c;
        }

        .action-icons i.fa-times-circle {
            color: #b13b30;
        }

        .action-icons i.fa-flag {
            color: #c07c2b;
        }

        /* ===== TWO COLUMN (reports & inappropriate) ===== */
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2.5rem;
        }

        /* ===== RESPONSIVE (matches homepage/login) ===== */
        @media (max-width: 900px) {
            .two-col {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .sidebar {
                width: 80px;
                padding: 1.2rem 0.6rem;
            }
            .sidebar-brand span,
            .sidebar-nav a span,
            .sidebar-footer span {
                display: none;
            }
            .sidebar-brand {
                justify-content: center;
                font-size: 1.8rem;
            }
            .sidebar-nav a {
                justify-content: center;
                padding: 0.8rem;
            }
            .sidebar-nav a i {
                font-size: 1.4rem;
                width: auto;
            }
            .sidebar-footer a {
                justify-content: center;
            }
            .main-content {
                padding: 1.5rem;
            }
        }

        @media (max-width: 600px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            .top-bar h1 {
                font-size: 1.4rem;
            }
            .admin-profile .info {
                display: none;
            }
        }
    </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-calendar-check"></i>
        <span>EventNest</span>
    </div>
    <nav class="sidebar-nav">
        <a href="#" class="active"><i class="fas fa-gauge-high"></i><span>Dashboard</span></a>
        <a href="#"><i class="fas fa-users"></i><span>Users</span></a>
        <a href="#"><i class="fas fa-calendar-plus"></i><span>Events</span></a>
        <a href="#"><i class="fas fa-flag"></i><span>Reports</span></a>
        <a href="#"><i class="fas fa-triangle-exclamation"></i><span>Inappropriate</span></a>
        <a href="#"><i class="fas fa-gear"></i><span>Settings</span></a>
    </nav>
    <div class="sidebar-footer">
        <a href="#"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        <div style="margin-top: 0.8rem; color: #5b6f92; font-size: 0.7rem;">
            <i class="fas fa-graduation-cap"></i> College Edition
        </div>
    </div>
</aside>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">

    <!-- ===== TOP BAR ===== -->
    <div class="top-bar">
        <h1><i class="fas fa-calendar-check"></i> Admin Dashboard</h1>
        <div class="admin-profile">
            <div class="avatar">AK</div>
            <div class="info">
                Admin Kumar
                <small>admin@eventnest.edu</small>
            </div>
        </div>
    </div>

    <!-- ===== STATS ===== -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="label"><i class="fas fa-user" style="margin-right:4px;"></i> Total Users</div>
            <div class="number">1,248 <i class="fas fa-user-plus"></i></div>
            <div class="trend"><i class="fas fa-arrow-up"></i> 12% this month</div>
        </div>
        <div class="stat-card">
            <div class="label"><i class="fas fa-calendar-day"></i> Events</div>
            <div class="number">342 <i class="fas fa-calendar-plus"></i></div>
            <div class="trend"><i class="fas fa-arrow-up"></i> 8 new this week</div>
        </div>
        <div class="stat-card">
            <div class="label"><i class="fas fa-flag"></i> Reports</div>
            <div class="number">18 <i class="fas fa-circle-exclamation" style="color:#c07c2b;"></i></div>
            <div class="trend down"><i class="fas fa-arrow-down"></i> 3 pending</div>
        </div>
        <div class="stat-card">
            <div class="label"><i class="fas fa-ban"></i> Inappropriate</div>
            <div class="number">4 <i class="fas fa-shield" style="color:#b13b30;"></i></div>
            <div class="trend down"><i class="fas fa-flag"></i> 2 flagged</div>
        </div>
    </div>

    <!-- ===== USERS TABLE ===== -->
    <div class="section-header">
        <h2><i class="fas fa-users"></i> Manage Users</h2>
        <span class="btn-soft"><i class="fas fa-plus"></i> Add User</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Joined</th>
                    <th>Events</th>
                    <th>Status</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><div class="user-cell"><span class="avatar-sm">AR</span> Aarav R.</div></td>
                    <td>aarav@campus.edu</td>
                    <td>Mar 2026</td>
                    <td>8</td>
                    <td><span class="status-badge active">active</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-pen-to-square"></i> <i class="fa-regular fa-flag"></i></div></td>
                </tr>
                <tr>
                    <td><div class="user-cell"><span class="avatar-sm">SM</span> Sita M.</div></td>
                    <td>sita.m@college.edu</td>
                    <td>Feb 2026</td>
                    <td>14</td>
                    <td><span class="status-badge active">active</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-pen-to-square"></i> <i class="fa-regular fa-flag"></i></div></td>
                </tr>
                <tr>
                    <td><div class="user-cell"><span class="avatar-sm">RK</span> Raj K.</div></td>
                    <td>raj.k@uni.edu</td>
                    <td>Jan 2026</td>
                    <td>3</td>
                    <td><span class="status-badge pending">pending</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-pen-to-square"></i> <i class="fa-regular fa-flag"></i></div></td>
                </tr>
                <tr>
                    <td><div class="user-cell"><span class="avatar-sm">PG</span> Priya G.</div></td>
                    <td>priya.g@college.edu</td>
                    <td>Apr 2026</td>
                    <td>22</td>
                    <td><span class="status-badge reported">reported</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-pen-to-square"></i> <i class="fa-solid fa-flag" style="color:#b13b30;"></i></div></td>
                </tr>
                <tr>
                    <td><div class="user-cell"><span class="avatar-sm">AS</span> Anjali S.</div></td>
                    <td>anjali@college.edu</td>
                    <td>May 2026</td>
                    <td>5</td>
                    <td><span class="status-badge active">active</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-pen-to-square"></i> <i class="fa-regular fa-flag"></i></div></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ===== EVENTS TABLE ===== -->
    <div class="section-header">
        <h2><i class="fas fa-calendar-day"></i> Upcoming Events</h2>
        <span class="btn-soft"><i class="fas fa-filter"></i> Filter</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Organizer</th>
                    <th>Date</th>
                    <th>Attendees</th>
                    <th>Status</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><i class="fas fa-music" style="color:#4f6ef7;"></i> Spring Fest 2026</td>
                    <td>Student Council</td>
                    <td>Jul 20, 2026</td>
                    <td>128</td>
                    <td><span class="status-badge upcoming">upcoming</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-eye"></i> <i class="fa-regular fa-flag"></i></div></td>
                </tr>
                <tr>
                    <td><i class="fas fa-laptop-code" style="color:#4f6ef7;"></i> Hackathon</td>
                    <td>Tech Club</td>
                    <td>Jul 25, 2026</td>
                    <td>64</td>
                    <td><span class="status-badge upcoming">upcoming</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-eye"></i> <i class="fa-regular fa-flag"></i></div></td>
                </tr>
                <tr>
                    <td><i class="fas fa-futbol" style="color:#4f6ef7;"></i> Inter-College Sports</td>
                    <td>Sports Dept</td>
                    <td>Aug 2, 2026</td>
                    <td>200+</td>
                    <td><span class="status-badge pending">pending</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-eye"></i> <i class="fa-regular fa-flag"></i></div></td>
                </tr>
                <tr>
                    <td><i class="fas fa-paint-brush" style="color:#4f6ef7;"></i> Art Exhibition</td>
                    <td>Fine Arts Club</td>
                    <td>Aug 10, 2026</td>
                    <td>45</td>
                    <td><span class="status-badge flagged">flagged</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-eye"></i> <i class="fa-solid fa-flag" style="color:#b13b30;"></i></div></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ===== REPORTS & INAPPROPRIATE ===== -->
    <div class="two-col">
        <!-- Reports -->
        <div>
            <div class="section-header" style="margin-top: 0;">
                <h2><i class="fas fa-flag"></i> Recent Reports</h2>
                <span class="btn-soft">3 new</span>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Reported By</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Anita S.</td>
                            <td>Spam</td>
                            <td><span class="status-badge pending">pending</span></td>
                        </tr>
                        <tr>
                            <td>Ravi D.</td>
                            <td>Offensive</td>
                            <td><span class="status-badge reported">review</span></td>
                        </tr>
                        <tr>
                            <td>Group user</td>
                            <td>Fake profile</td>
                            <td><span class="status-badge active">resolved</span></td>
                        </tr>
                        <tr>
                            <td>Meera K.</td>
                            <td>Inappropriate</td>
                            <td><span class="status-badge pending">pending</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inappropriate Content -->
        <div>
            <div class="section-header" style="margin-top: 0;">
                <h2><i class="fas fa-triangle-exclamation"></i> Inappropriate</h2>
                <span class="btn-soft">2 flagged</span>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Content</th>
                            <th>Type</th>
                            <th style="text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>“Solo trip” post</td>
                            <td>Misleading</td>
                            <td><div class="action-icons" style="justify-content:center;"><i class="fa-regular fa-circle-check" style="color:#2a8e5c;"></i> <i class="fa-regular fa-circle-xmark" style="color:#b13b30;"></i></div></td>
                        </tr>
                        <tr>
                            <td>Comment on event</td>
                            <td>Harassment</td>
                            <td><div class="action-icons" style="justify-content:center;"><i class="fa-regular fa-circle-check" style="color:#2a8e5c;"></i> <i class="fa-regular fa-circle-xmark" style="color:#b13b30;"></i></div></td>
                        </tr>
                        <tr>
                            <td>Event poster</td>
                            <td>Inappropriate</td>
                            <td><div class="action-icons" style="justify-content:center;"><i class="fa-regular fa-circle-check" style="color:#2a8e5c;"></i> <i class="fa-regular fa-circle-xmark" style="color:#b13b30;"></i></div></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===== FOOTER (matches homepage) ===== -->
    <div style="margin-top: 3rem; border-top: 1px solid #e4eaf2; padding-top: 1.5rem; color: #526077; font-size: 0.85rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
        <span><i class="fas fa-shield-alt" style="color:#4f6ef7;"></i> Admin: manage users, events, reports &amp; inappropriate content.</span>
        <span><i class="fas fa-calendar-check"></i> EventNest · College Edition 2026</span>
    </div>

</main>
</body>
</html>