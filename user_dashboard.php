<?php
// user_dashboard.php
// EventNest - College Event Management System
// User Dashboard - Matches design language of homepage, login, register
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventNest · My Dashboard</title>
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

        /* ===== TOP BAR ===== */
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

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: white;
            padding: 0.4rem 1.2rem 0.4rem 0.8rem;
            border-radius: 60px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.02);
            border: 1px solid #e6edf8;
        }

        .user-profile .avatar {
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

        .user-profile .info {
            font-weight: 500;
            font-size: 0.9rem;
            color: #1a2a44;
        }

        .user-profile .info small {
            display: block;
            font-weight: 400;
            color: #7a8fb5;
            font-size: 0.7rem;
        }

        /* ===== WELCOME BANNER ===== */
        .welcome-banner {
            background: linear-gradient(135deg, #1e1e3f 0%, #2a2a5a 100%);
            border-radius: 48px;
            padding: 2.5rem 3rem;
            margin-bottom: 2.5rem;
            color: white;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 28px 40px -16px rgba(30, 30, 63, 0.3);
        }

        .welcome-banner h2 {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .welcome-banner p {
            opacity: 0.8;
            font-size: 1.1rem;
            margin-top: 0.3rem;
        }

        .welcome-banner .btn-create {
            background: white;
            border: none;
            padding: 0.9rem 2.2rem;
            border-radius: 60px;
            font-weight: 700;
            font-size: 1rem;
            color: #1e1e3f;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            cursor: default;
            box-shadow: 0 12px 20px -8px rgba(0, 0, 0, 0.2);
            transition: 0.15s;
        }

        .welcome-banner .btn-create i {
            font-size: 1.2rem;
        }

        .welcome-banner .btn-create:hover {
            transform: scale(1.02);
            background: #f0f4ff;
        }

        /* ===== STATS CARDS ===== */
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

        /* ===== SECTION HEADER ===== */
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

        /* ===== EVENT CARDS (matches homepage) ===== */
        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 2rem;
            margin: 1.5rem 0 3rem 0;
        }

        .event-card {
            background: white;
            border-radius: 32px;
            padding: 1.5rem 1.5rem 1.8rem;
            box-shadow: 0 12px 28px -10px rgba(0, 0, 0, 0.04);
            border: 1px solid #f0f3fa;
            transition: 0.2s;
            display: flex;
            flex-direction: column;
        }

        .event-card:hover {
            box-shadow: 0 24px 40px -16px rgba(79, 110, 247, 0.15);
            border-color: #d6e0ff;
            transform: translateY(-4px);
        }

        .event-date {
            display: inline-block;
            background: #eef2ff;
            border-radius: 60px;
            padding: 0.2rem 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #4f6ef7;
            letter-spacing: 0.3px;
            margin-bottom: 1rem;
            align-self: flex-start;
        }

        .event-card h3 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .event-location {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: #5d6b7e;
            font-size: 0.9rem;
            margin: 0.4rem 0 0.8rem 0;
        }

        .event-location i {
            color: #4f6ef7;
            width: 1rem;
        }

        .event-desc {
            color: #2f3b4b;
            font-size: 0.95rem;
            margin-bottom: 1.2rem;
            flex: 1;
        }

        .event-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #edf2f9;
            padding-top: 1rem;
            margin-top: auto;
        }

        .event-tag {
            background: #f2f4fc;
            padding: 0.2rem 0.8rem;
            border-radius: 60px;
            font-size: 0.75rem;
            font-weight: 500;
            color: #2f3b4b;
        }

        .event-tag i {
            margin-right: 4px;
            color: #4f6ef7;
        }

        .event-btn {
            background: transparent;
            border: 1px solid #d0dae9;
            border-radius: 60px;
            padding: 0.3rem 1.2rem;
            font-weight: 600;
            font-size: 0.8rem;
            color: #1e1e2f;
            transition: 0.2s;
            cursor: default;
        }

        .event-btn i {
            margin-left: 6px;
            font-size: 0.7rem;
        }

        .event-btn:hover {
            background: #4f6ef7;
            border-color: #4f6ef7;
            color: white;
        }

        /* ===== MY EVENTS TABLE ===== */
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

        .status-badge {
            display: inline-block;
            padding: 0.2rem 0.9rem;
            border-radius: 60px;
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: capitalize;
        }

        .status-badge.confirmed {
            background: #e2f3e4;
            color: #117f3a;
        }

        .status-badge.pending {
            background: #fff3d6;
            color: #a86800;
        }

        .status-badge.cancelled {
            background: #fee9e7;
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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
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
            .welcome-banner {
                padding: 2rem 1.5rem;
                flex-direction: column;
                text-align: center;
            }
            .welcome-banner .btn-create {
                margin-top: 1.5rem;
            }
        }

        @media (max-width: 600px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            .top-bar h1 {
                font-size: 1.4rem;
            }
            .user-profile .info {
                display: none;
            }
            .event-grid {
                grid-template-columns: 1fr;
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
        <a href="#"><i class="fas fa-calendar-plus"></i><span>My Events</span></a>
        <a href="#"><i class="fas fa-user-group"></i><span>Communities</span></a>
        <a href="#"><i class="fas fa-heart"></i><span>Saved</span></a>
        <a href="#"><i class="fas fa-bell"></i><span>Notifications</span></a>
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
        <h1><i class="fas fa-calendar-check"></i> My Dashboard</h1>
        <div class="user-profile">
            <div class="avatar">AR</div>
            <div class="info">
                Aarav R.
                <small>aarav@campus.edu</small>
            </div>
        </div>
    </div>

    <!-- ===== WELCOME BANNER ===== -->
    <div class="welcome-banner">
        <div>
            <h2>Welcome back, Aarav! 👋</h2>
            <p>Discover new events, connect with your college community.</p>
        </div>
        <div class="btn-create">
            <i class="fas fa-plus-circle"></i> Create Event
        </div>
    </div>

    <!-- ===== STATS ===== -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="label"><i class="fas fa-calendar-check" style="margin-right:4px;"></i> Attending</div>
            <div class="number">8 <i class="fas fa-check-circle"></i></div>
        </div>
        <div class="stat-card">
            <div class="label"><i class="fas fa-calendar-plus"></i> My Events</div>
            <div class="number">3 <i class="fas fa-calendar-day"></i></div>
        </div>
        <div class="stat-card">
            <div class="label"><i class="fas fa-user-group"></i> Communities</div>
            <div class="number">5 <i class="fas fa-users"></i></div>
        </div>
        <div class="stat-card">
            <div class="label"><i class="fas fa-heart"></i> Saved</div>
            <div class="number">12 <i class="fas fa-bookmark"></i></div>
        </div>
    </div>

    <!-- ===== UPCOMING EVENTS (similar to homepage) ===== -->
    <div class="section-header">
        <h2><i class="fas fa-calendar-week"></i> Upcoming Events</h2>
        <span class="btn-soft"><i class="fas fa-arrow-right"></i> View All</span>
    </div>
    <div class="event-grid">
        <div class="event-card">
            <span class="event-date"><i class="far fa-calendar-alt"></i> Jul 12, 2026</span>
            <h3>Design Jam</h3>
            <div class="event-location"><i class="fas fa-map-pin"></i> Creative Hub, Room 204</div>
            <div class="event-desc">Collab with design students — bring your sketchbook and ideas.</div>
            <div class="event-footer">
                <span class="event-tag"><i class="fas fa-user-friends"></i> 28 spots</span>
                <span class="event-btn">RSVP <i class="fas fa-arrow-right"></i></span>
            </div>
        </div>

        <div class="event-card">
            <span class="event-date"><i class="far fa-calendar-alt"></i> Jul 15, 2026</span>
            <h3>AI & Future Talks</h3>
            <div class="event-location"><i class="fas fa-map-pin"></i> STEM auditorium</div>
            <div class="event-desc">Keynote by Prof. Mehta + student panel on generative AI.</div>
            <div class="event-footer">
                <span class="event-tag"><i class="fas fa-user-friends"></i> 45 spots</span>
                <span class="event-btn">RSVP <i class="fas fa-arrow-right"></i></span>
            </div>
        </div>

        <div class="event-card">
            <span class="event-date"><i class="far fa-calendar-alt"></i> Jul 18, 2026</span>
            <h3>Outdoor Movie Night</h3>
            <div class="event-location"><i class="fas fa-map-pin"></i> Main lawn</div>
            <div class="event-desc">Classic film under the stars. Bring blankets and snacks!</div>
            <div class="event-footer">
                <span class="event-tag"><i class="fas fa-user-friends"></i> 60 spots</span>
                <span class="event-btn">RSVP <i class="fas fa-arrow-right"></i></span>
            </div>
        </div>
    </div>

    <!-- ===== MY EVENTS TABLE ===== -->
    <div class="section-header">
        <h2><i class="fas fa-calendar-check"></i> My Events</h2>
        <span class="btn-soft"><i class="fas fa-plus"></i> Create New</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><i class="fas fa-music" style="color:#4f6ef7;"></i> Spring Fest 2026</td>
                    <td>Jul 20, 2026</td>
                    <td>Main Auditorium</td>
                    <td><span class="status-badge confirmed">confirmed</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-eye"></i> <i class="fa-regular fa-pen-to-square"></i> <i class="fa-regular fa-calendar-minus"></i></div></td>
                </tr>
                <tr>
                    <td><i class="fas fa-laptop-code" style="color:#4f6ef7;"></i> Hackathon</td>
                    <td>Jul 25, 2026</td>
                    <td>Tech Hub</td>
                    <td><span class="status-badge pending">pending</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-eye"></i> <i class="fa-regular fa-pen-to-square"></i> <i class="fa-regular fa-calendar-minus"></i></div></td>
                </tr>
                <tr>
                    <td><i class="fas fa-paint-brush" style="color:#4f6ef7;"></i> Art Workshop</td>
                    <td>Aug 5, 2026</td>
                    <td>Fine Arts Building</td>
                    <td><span class="status-badge cancelled">cancelled</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-eye"></i> <i class="fa-regular fa-pen-to-square"></i> <i class="fa-regular fa-calendar-minus"></i></div></td>
                </tr>
                <tr>
                    <td><i class="fas fa-futbol" style="color:#4f6ef7;"></i> Football Tournament</td>
                    <td>Aug 12, 2026</td>
                    <td>Sports Complex</td>
                    <td><span class="status-badge upcoming">upcoming</span></td>
                    <td><div class="action-icons"><i class="fa-regular fa-eye"></i> <i class="fa-regular fa-pen-to-square"></i> <i class="fa-regular fa-calendar-minus"></i></div></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ===== RECOMMENDED COMMUNITIES ===== -->
    <div class="section-header" style="margin-top: 2.8rem;">
        <h2><i class="fas fa-user-group"></i> Recommended Communities</h2>
        <span class="btn-soft"><i class="fas fa-arrow-right"></i> Explore</span>
    </div>
    <div class="event-grid" style="grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); margin-top: 0.5rem;">
        <div class="event-card" style="padding: 1.2rem 1.2rem 1.4rem;">
            <i class="fas fa-music" style="color:#4f6ef7; font-size: 1.8rem; margin-bottom: 0.5rem;"></i>
            <h4 style="font-size: 1.1rem;">Music Club</h4>
            <div style="color: #5d6b7e; font-size: 0.85rem; margin: 0.3rem 0 0.8rem 0;">128 members</div>
            <div class="event-footer" style="border-top: none; padding-top: 0;">
                <span class="event-tag"><i class="fas fa-user"></i> 12 online</span>
                <span class="event-btn" style="padding: 0.2rem 1rem;">Join</span>
            </div>
        </div>
        <div class="event-card" style="padding: 1.2rem 1.2rem 1.4rem;">
            <i class="fas fa-code" style="color:#4f6ef7; font-size: 1.8rem; margin-bottom: 0.5rem;"></i>
            <h4 style="font-size: 1.1rem;">Tech Enthusiasts</h4>
            <div style="color: #5d6b7e; font-size: 0.85rem; margin: 0.3rem 0 0.8rem 0;">94 members</div>
            <div class="event-footer" style="border-top: none; padding-top: 0;">
                <span class="event-tag"><i class="fas fa-user"></i> 8 online</span>
                <span class="event-btn" style="padding: 0.2rem 1rem;">Join</span>
            </div>
        </div>
        <div class="event-card" style="padding: 1.2rem 1.2rem 1.4rem;">
            <i class="fas fa-paint-brush" style="color:#4f6ef7; font-size: 1.8rem; margin-bottom: 0.5rem;"></i>
            <h4 style="font-size: 1.1rem;">Art Collective</h4>
            <div style="color: #5d6b7e; font-size: 0.85rem; margin: 0.3rem 0 0.8rem 0;">76 members</div>
            <div class="event-footer" style="border-top: none; padding-top: 0;">
                <span class="event-tag"><i class="fas fa-user"></i> 5 online</span>
                <span class="event-btn" style="padding: 0.2rem 1rem;">Join</span>
            </div>
        </div>
    </div>

    <!-- ===== FOOTER ===== -->
    <div style="margin-top: 3rem; border-top: 1px solid #e4eaf2; padding-top: 1.5rem; color: #526077; font-size: 0.85rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
        <span><i class="fas fa-calendar-check" style="color:#4f6ef7;"></i> EventNest · Your college event hub</span>
        <span>© 2026 EventNest · College Edition</span>
    </div>

</main>
</body>
</html>