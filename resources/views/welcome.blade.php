<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Vaccination Management System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #16a085;
            --primary-dark: #0f766e;
            --secondary: #ff7a59;
            --cream: #fff8ef;
            --mint: #e8fff8;
            --ink: #17324d;
            --muted: #6b7a8f;
            --line: #dce8e4;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--cream);
            color: var(--ink);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .site-nav {
            position: sticky;
            top: 0;
            z-index: 999;
            background: rgba(255, 248, 239, 0.92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(23, 50, 77, 0.08);
        }

        .nav-wrap {
            max-width: 1180px;
            margin: auto;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
            font-size: 24px;
            font-weight: 900;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(135deg, var(--primary), #4fd1b6);
            box-shadow: 0 12px 30px rgba(22, 160, 133, 0.25);
        }

        .brand span {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 26px;
        }

        .nav-links a {
            color: var(--muted);
            font-weight: 800;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: var(--primary-dark);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-soft,
        .btn-main {
            border: none;
            border-radius: 999px;
            padding: 11px 20px;
            font-weight: 900;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.25s ease;
        }

        .btn-soft {
            background: white;
            color: var(--primary-dark);
            border: 1px solid var(--line);
        }

        .btn-main {
            background: var(--primary);
            color: white;
            box-shadow: 0 14px 28px rgba(22, 160, 133, 0.22);
        }

        .btn-main:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
        }

        .btn-soft:hover {
            color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .hero {
            position: relative;
            padding: 90px 22px 70px;
            background:
                radial-gradient(circle at 10% 10%, rgba(22,160,133,0.15), transparent 30%),
                radial-gradient(circle at 90% 10%, rgba(255,122,89,0.18), transparent 28%),
                var(--cream);
        }

        .hero-wrap {
            max-width: 1180px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.02fr 0.98fr;
            gap: 50px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: white;
            border: 1px solid var(--line);
            color: var(--primary-dark);
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 76px);
            line-height: 0.96;
            letter-spacing: -1px;
            font-weight: 900;
            margin-bottom: 24px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero-text {
            color: var(--muted);
            font-size: 18px;
            line-height: 1.8;
            max-width: 570px;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }

        .trust-row {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }

        .trust-item strong {
            display: block;
            font-size: 26px;
            font-weight: 900;
            color: var(--ink);
        }

        .trust-item span {
            color: var(--muted);
            font-weight: 700;
            font-size: 13px;
        }

        .app-preview {
            background: white;
            border: 1px solid rgba(23, 50, 77, 0.08);
            border-radius: 32px;
            padding: 18px;
            box-shadow: 0 30px 80px rgba(23, 50, 77, 0.13);
        }

        .preview-top {
            background: linear-gradient(135deg, var(--primary), #64d8c3);
            border-radius: 24px;
            padding: 24px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .preview-top::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255,255,255,0.16);
            right: -55px;
            top: -55px;
        }

        .preview-label {
            font-size: 13px;
            font-weight: 800;
            opacity: 0.85;
        }

        .preview-title {
            font-size: 30px;
            font-weight: 900;
            margin: 8px 0 20px;
            position: relative;
            z-index: 2;
        }

        .dose-card {
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.24);
            border-radius: 18px;
            padding: 16px;
            position: relative;
            z-index: 2;
        }

        .dose-card h5 {
            font-weight: 900;
            margin-bottom: 4px;
        }

        .dose-card p {
            margin: 0;
            opacity: 0.85;
            font-size: 14px;
        }

        .preview-body {
            padding: 18px 4px 0;
        }

        .mini-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 8px;
            border-bottom: 1px solid #eef3f1;
        }

        .mini-row:last-child {
            border-bottom: none;
        }

        .mini-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: var(--mint);
            color: var(--primary-dark);
            flex-shrink: 0;
        }

        .mini-row h6 {
            margin: 0;
            font-weight: 900;
        }

        .mini-row p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .section {
            padding: 90px 22px;
        }

        .section.white {
            background: white;
        }

        .section.mint {
            background: var(--mint);
        }

        .section-wrap {
            max-width: 1180px;
            margin: auto;
        }

        .section-head {
            max-width: 720px;
            margin-bottom: 42px;
        }

        .section-head.center {
            text-align: center;
            margin-left: auto;
            margin-right: auto;
        }

        .tag {
            color: var(--secondary);
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: clamp(34px, 4vw, 52px);
            font-weight: 900;
            line-height: 1.05;
            margin-bottom: 14px;
        }

        .section-copy {
            color: var(--muted);
            font-size: 17px;
            line-height: 1.75;
        }

        .feature-card {
            height: 100%;
            background: white;
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 28px;
            transition: 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 45px rgba(23, 50, 77, 0.09);
        }

        .feature-icon {
            width: 58px;
            height: 58px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            background: var(--cream);
            color: var(--secondary);
            font-size: 22px;
            margin-bottom: 22px;
        }

        .feature-card h4 {
            font-weight: 900;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--muted);
            line-height: 1.7;
            margin: 0;
            font-weight: 600;
        }

        .roles {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .role-card {
            background: white;
            border-radius: 28px;
            padding: 30px;
            border: 1px solid var(--line);
            position: relative;
            overflow: hidden;
        }

        .role-card.parent {
            background: #fff3ed;
        }

        .role-card.hospital {
            background: #effbf8;
        }

        .role-card.admin {
            background: #f4f0ff;
        }

        .role-card i {
            font-size: 32px;
            color: var(--primary-dark);
            margin-bottom: 22px;
        }

        .role-card h3 {
            font-weight: 900;
            margin-bottom: 12px;
        }

        .role-card p {
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 22px;
            font-weight: 600;
        }

        .role-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .role-list li {
            display: flex;
            gap: 10px;
            color: var(--ink);
            font-weight: 800;
            margin-bottom: 10px;
        }

        .role-list i {
            font-size: 14px;
            margin: 4px 0 0;
            color: var(--primary);
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .step {
            background: white;
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 26px;
        }

        .step-number {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: white;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .step h4 {
            font-size: 18px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .step p {
            color: var(--muted);
            line-height: 1.6;
            margin: 0;
            font-weight: 600;
        }

        .doctor-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 26px;
            padding: 24px;
            text-align: center;
            height: 100%;
            transition: 0.25s ease;
        }

        .doctor-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 42px rgba(23, 50, 77, 0.1);
        }

        .doctor-avatar {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #8ee8d8);
            color: white;
            display: grid;
            place-items: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }

        .doctor-card h4 {
            font-weight: 900;
            margin-bottom: 4px;
        }

        .doctor-card .spec {
            color: var(--primary-dark);
            font-weight: 900;
            margin-bottom: 6px;
        }

        .doctor-card .hosp {
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
            margin: 0;
        }

        .contact-panel {
            background: var(--ink);
            color: white;
            border-radius: 34px;
            padding: 46px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: center;
        }

        .contact-panel h2 {
            font-size: clamp(32px, 4vw, 52px);
            font-weight: 900;
            line-height: 1.05;
            margin-bottom: 16px;
        }

        .contact-panel p {
            color: rgba(255,255,255,0.68);
            line-height: 1.8;
            margin: 0;
        }

        .contact-list {
            display: grid;
            gap: 14px;
        }

        .contact-item {
            display: flex;
            gap: 14px;
            align-items: center;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 18px;
            padding: 16px;
        }

        .contact-item i {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: var(--secondary);
            color: white;
            flex-shrink: 0;
        }

        .contact-item strong {
            display: block;
            font-weight: 900;
        }

        .contact-item span {
            color: rgba(255,255,255,0.68);
            font-weight: 700;
            font-size: 14px;
        }

        .map-wrap {
            border-radius: 28px;
            overflow: hidden;
            border: 1px solid var(--line);
            box-shadow: 0 20px 50px rgba(23, 50, 77, 0.08);
            margin-top: 26px;
        }

        .footer {
            background: white;
            border-top: 1px solid var(--line);
            padding: 45px 22px;
        }

        .footer-wrap {
            max-width: 1180px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .footer p {
            color: var(--muted);
            margin: 0;
            font-weight: 700;
        }

        .socials {
            display: flex;
            gap: 10px;
        }

        .socials a {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: var(--primary-dark);
            background: var(--mint);
        }

        @media (max-width: 992px) {
            .hero-wrap,
            .contact-panel {
                grid-template-columns: 1fr;
            }

            .roles,
            .steps {
                grid-template-columns: 1fr 1fr;
            }

            .nav-links {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .nav-wrap {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-actions {
                width: 100%;
                justify-content: space-between;
            }

            .btn-soft,
            .btn-main {
                padding: 10px 14px;
                font-size: 13px;
            }

            .roles,
            .steps {
                grid-template-columns: 1fr;
            }

            .hero {
                padding-top: 55px;
            }

            .section {
                padding: 65px 18px;
            }

            .contact-panel {
                padding: 28px;
                border-radius: 26px;
            }
        }
    </style>
</head>
<body>

    <nav class="site-nav">
        <div class="nav-wrap">
            <a href="#" class="brand">
                <span class="brand-icon"><i class="fas fa-shield-heart"></i></span>
                Vacci<span>Track</span>
            </a>

            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#users">Users</a>
                <a href="#process">Process</a>
                <a href="#doctors">Doctors</a>
                <a href="#contact">Contact</a>
            </div>

            <div class="nav-actions">
                <a href="/login" class="btn-soft"><i class="fas fa-right-to-bracket"></i> Login</a>
                <a href="/register" class="btn-main"><i class="fas fa-user-plus"></i> Register</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-wrap">
            <div>
                <div class="eyebrow">
                    <i class="fas fa-circle-check"></i>
                    Digital vaccination care for families
                </div>

                <h1>Never miss a child’s <span>vaccine</span> again.</h1>

                <p class="hero-text">
                    VacciTrack helps parents book appointments, hospitals manage vaccination records,
                    and admins monitor the complete immunization workflow from one simple system.
                </p>

                <div class="hero-buttons">
                    <a href="/register" class="btn-main"><i class="fas fa-calendar-plus"></i> Start Now</a>
                    <a href="#features" class="btn-soft"><i class="fas fa-arrow-down"></i> Explore Features</a>
                </div>

                <div class="trust-row">
                    <div class="trust-item">
                        <strong>10K+</strong>
                        <span>Children tracked</span>
                    </div>
                    <div class="trust-item">
                        <strong>500+</strong>
                        <span>Hospitals connected</span>
                    </div>
                    <div class="trust-item">
                        <strong>98%</strong>
                        <span>On-time reminders</span>
                    </div>
                </div>
            </div>

            <div class="app-preview">
                <div class="preview-top">
                    <div class="preview-label">Upcoming Vaccination</div>
                    <div class="preview-title">Measles Dose 2</div>

                    <div class="dose-card">
                        <h5>Tomorrow, 10:30 AM</h5>
                        <p>City Hospital, Karachi</p>
                    </div>
                </div>

                <div class="preview-body">
                    <div class="mini-row">
                        <div class="mini-icon"><i class="fas fa-baby"></i></div>
                        <div>
                            <h6>Child Profile</h6>
                            <p>Age-based vaccine schedule</p>
                        </div>
                    </div>

                    <div class="mini-row">
                        <div class="mini-icon"><i class="fas fa-bell"></i></div>
                        <div>
                            <h6>Smart Reminder</h6>
                            <p>Parents receive updates before due dates</p>
                        </div>
                    </div>

                    <div class="mini-row">
                        <div class="mini-icon"><i class="fas fa-file-medical"></i></div>
                        <div>
                            <h6>Digital Report</h6>
                            <p>Complete vaccination history anytime</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section white" id="features">
        <div class="section-wrap">
            <div class="section-head center">
                <div class="tag">Main Features</div>
                <h2 class="section-title">A cleaner way to manage vaccinations</h2>
                <p class="section-copy">
                    Designed for real healthcare workflows: appointments, reminders, hospital updates,
                    child records, and admin reporting.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
                        <h4>Appointment Booking</h4>
                        <p>Parents can book vaccination slots with verified hospitals quickly and clearly.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-syringe"></i></div>
                        <h4>Vaccine Tracking</h4>
                        <p>Track completed, pending, and upcoming vaccines for every registered child.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                        <h4>Health Reports</h4>
                        <p>Generate vaccination records that parents and hospitals can review anytime.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-hospital-user"></i></div>
                        <h4>Hospital Dashboard</h4>
                        <p>Hospitals can view bookings, update vaccine status, and manage appointments.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-user-shield"></i></div>
                        <h4>Admin Control</h4>
                        <p>Admins can manage users, hospitals, vaccine data, and platform activity.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-lock"></i></div>
                        <h4>Secure Records</h4>
                        <p>Child health data stays organized, protected, and accessible only to authorized users.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section mint" id="users">
        <div class="section-wrap">
            <div class="section-head">
                <div class="tag">Who Uses It</div>
                <h2 class="section-title">Built for parents, hospitals, and administrators</h2>
                <p class="section-copy">
                    Each user gets the tools they actually need, without making the system feel complicated.
                </p>
            </div>

            <div class="roles">
                <div class="role-card parent">
                    <i class="fas fa-people-roof"></i>
                    <h3>Parents</h3>
                    <p>Manage children, book vaccines, and view complete vaccination progress.</p>
                    <ul class="role-list">
                        <li><i class="fas fa-check"></i> Add child profiles</li>
                        <li><i class="fas fa-check"></i> Book appointments</li>
                        <li><i class="fas fa-check"></i> Download reports</li>
                    </ul>
                </div>

                <div class="role-card hospital">
                    <i class="fas fa-hospital"></i>
                    <h3>Hospitals</h3>
                    <p>Handle bookings, confirm visits, and update vaccination records.</p>
                    <ul class="role-list">
                        <li><i class="fas fa-check"></i> View appointment list</li>
                        <li><i class="fas fa-check"></i> Update vaccine status</li>
                        <li><i class="fas fa-check"></i> Manage availability</li>
                    </ul>
                </div>

                <div class="role-card admin">
                    <i class="fas fa-user-gear"></i>
                    <h3>Admins</h3>
                    <p>Control the whole platform and keep the vaccination network organized.</p>
                    <ul class="role-list">
                        <li><i class="fas fa-check"></i> Manage hospitals</li>
                        <li><i class="fas fa-check"></i> Manage vaccines</li>
                        <li><i class="fas fa-check"></i> View reports</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section white" id="process">
        <div class="section-wrap">
            <div class="section-head center">
                <div class="tag">Simple Process</div>
                <h2 class="section-title">From registration to vaccination in four steps</h2>
            </div>

            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h4>Create Account</h4>
                    <p>Register as a parent or hospital and access your dashboard.</p>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <h4>Add Details</h4>
                    <p>Parents add child information to generate the vaccine schedule.</p>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <h4>Book Slot</h4>
                    <p>Select a hospital, date, and appointment time for vaccination.</p>
                </div>

                <div class="step">
                    <div class="step-number">4</div>
                    <h4>Track Status</h4>
                    <p>Hospitals update records and parents can view progress instantly.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section mint" id="doctors">
        <div class="section-wrap">
            <div class="section-head center">
                <div class="tag">Medical Network</div>
                <h2 class="section-title">Trusted healthcare professionals</h2>
                <p class="section-copy">A sample of doctors connected through the VacciTrack hospital network.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="doctor-card">
                        <div class="doctor-avatar"><i class="fas fa-user-doctor"></i></div>
                        <h4>Dr. Ahmed Khan</h4>
                        <p class="spec">Pediatrician</p>
                        <p class="hosp">City Hospital</p>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="doctor-card">
                        <div class="doctor-avatar"><i class="fas fa-user-doctor"></i></div>
                        <h4>Dr. Sara Ali</h4>
                        <p class="spec">Child Specialist</p>
                        <p class="hosp">City Hospital</p>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="doctor-card">
                        <div class="doctor-avatar"><i class="fas fa-user-doctor"></i></div>
                        <h4>Dr. Usman Raza</h4>
                        <p class="spec">Immunologist</p>
                        <p class="hosp">Nova Care Hospital</p>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="doctor-card">
                        <div class="doctor-avatar"><i class="fas fa-user-doctor"></i></div>
                        <h4>Dr. Fatima Malik</h4>
                        <p class="spec">Pediatrician</p>
                        <p class="hosp">Bright life Hospital</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section white" id="contact">
        <div class="section-wrap">
            <div class="contact-panel">
                <div>
                    <div class="tag">Contact</div>
                    <h2>Need help with vaccination management?</h2>
                    <p>
                        Reach out for support, hospital onboarding, parent account help,
                        or vaccination record questions.
                    </p>
                </div>

                <div class="contact-list">
                    <div class="contact-item">
                        <i class="fas fa-location-dot"></i>
                        <div>
                            <strong>Address</strong>
                            <span>123 Health Street, Karachi, Pakistan</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Phone</strong>
                            <span>+92 300 1234567</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email</strong>
                            <span>info@vaccitrack.com</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="map-wrap">
                <div class="ratio ratio-21x9">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.5!2d67.0099!3d24.8607!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDUxJzM4LjUiTiA2N8KwMDAnMzUuNiJF!5e0!3m2!1sen!2s!4v1234567890"
                        allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-wrap">
            <a href="#" class="brand">
                <span class="brand-icon"><i class="fas fa-shield-heart"></i></span>
                Vacci<span>Track</span>
            </a>

            <p>© 2026 VacciTrack. Built for safer, simpler vaccination care.</p>

            <div class="socials">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>