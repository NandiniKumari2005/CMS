<?php
require_once __DIR__ . '/../config.php';

$pageTitle = $pageTitle ?? 'UIT Information System';
$activePage = $activePage ?? 'home';
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle . ' - UIT Kolkata'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --uit-radius-card: 12px;
            --uit-radius-btn: 8px;
            --uit-radius-input: 8px;
            --uit-radius-lg: 16px;
            --uit-shadow-nav: 0 2px 8px rgba(0, 0, 0, 0.06);
            --uit-shadow-card: 0 4px 12px rgba(0, 0, 0, 0.08);
            --uit-shadow-card-hover: 0 8px 24px rgba(0, 0, 0, 0.12);
            --uit-shadow-button: 0 2px 8px rgba(37, 99, 235, 0.2);
        }

        html[data-bs-theme="light"] {
            --uit-bg: #ffffff;
            --uit-bg-secondary: #fefdfb; /* soft cream */
            --uit-bg-accent: #f1f5f9;
            --uit-surface: #ffffff;
            --uit-surface-soft: #f8fafc;
            --uit-primary: #16a34a; /* academic green */
            --uit-primary-hover: #15803d;
            --uit-accent: #eab308; /* academic yellow */
            --uit-accent-hover: #f59e0b;
            --uit-text-primary: #1f1f1f; /* body text */
            --uit-text-secondary: #4a4a4a; /* secondary */
            --uit-text-muted: #a3a3a3;
            --uit-border: #f0fdf4; /* light green border */
            --uit-success: #16a34a;
            --uit-warning: #eab308;
            --uit-error: #dc2626;
        }

        html[data-bs-theme="dark"] {
            --uit-bg: linear-gradient(to bottom, #0a0a0a, #1a1a1a);
            --uit-bg-secondary: #111827;
            --uit-bg-accent: #1e293b;
            --uit-surface: #020617;
            --uit-surface-soft: #020617;
            --uit-primary: #22c55e;
            --uit-primary-hover: #16a34a;
            --uit-accent: #fbbf24;
            --uit-accent-hover: #fb923c;
            --uit-text-primary: #e5e5e5;
            --uit-text-secondary: #a3a3a3;
            --uit-text-muted: #6b7280;
            --uit-border: #1f2937;
            --uit-success: #22c55e;
            --uit-warning: #fbbf24;
            --uit-error: #f97373;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--uit-bg);
            color: var(--uit-text-primary);
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 16px;
            line-height: 1.7;
        }

        /* Layout containers */
        .container {
            max-width: 1200px;
        }

        @media (min-width: 1024px) and (max-width: 1199.98px) {
            .container {
                max-width: 1100px;
            }
        }

        @media (min-width: 768px) and (max-width: 1023.98px) {
            .container {
                max-width: 90vw;
            }
        }

        @media (max-width: 767.98px) {
            .container {
                max-width: 95vw;
            }
        }

        section {
            padding-top: 80px;
            padding-bottom: 80px;
        }

        @media (max-width: 767.98px) {
            section {
                padding-top: 40px;
                padding-bottom: 40px;
            }
        }

        /* Navbar */
        .navbar {
            background-color: rgba(248, 250, 252, 0.92) !important;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(148, 163, 184, 0.5);
            box-shadow: var(--uit-shadow-nav);
            min-height: 80px;
            transition: background-color 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        html[data-bs-theme="dark"] .navbar {
            background-color: rgba(15, 23, 42, 0.9) !important;
            border-bottom-color: rgba(15, 23, 42, 0.9);
        }

        .navbar-brand {
            letter-spacing: 0.06em;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .uit-logo {
            width: 44px;
            height: 44px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.55rem;
            background-image: linear-gradient(135deg, #16a34a, #eab308);
            color: #ffffff;
            font-size: 1.25rem;
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .uit-logo-text {
            font-size: 1.35rem; /* ~22-24px */
            font-weight: 700;
            color: #1f1f1f;
        }

        html[data-bs-theme="dark"] .uit-logo-text {
            color: #f9fafb;
        }

        .navbar-brand:hover .uit-logo {
            transform: scale(1.05);
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.55);
        }

        .nav-link {
            font-weight: 600;
            font-size: 0.95rem;
            padding-inline: 0.75rem;
            position: relative;
            transition: color 0.2s ease;
        }

        html[data-bs-theme="light"] .nav-link {
            color: #1f1f1f !important;
        }

        html[data-bs-theme="dark"] .nav-link {
            color: #e5e5e5 !important;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: 0.15rem;
            width: 0;
            height: 2px;
            background-color: var(--uit-primary);
            transform: translateX(-50%);
            transition: width 0.3s ease;
        }

        .nav-link.active {
            color: var(--uit-primary) !important;
        }

        .nav-link:hover {
            color: var(--uit-primary) !important;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 60%;
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--uit-primary);
            border-color: var(--uit-primary);
            border-radius: var(--uit-radius-btn);
            min-height: 48px;
            font-weight: 600;
            font-size: 0.98rem;
            box-shadow: var(--uit-shadow-button);
            transform: translateY(0);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, filter 0.2s ease;
        }

        .btn-primary:hover {
            background-color: var(--uit-primary-hover);
            border-color: var(--uit-primary-hover);
            transform: translateY(-1px) scale(1.03);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            filter: brightness(1.05);
        }

        .btn-primary:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.3);
        }

        .btn-outline-primary,
        .btn-outline-secondary,
        .btn-light,
        .btn-outline-light {
            border-radius: var(--uit-radius-btn);
            min-height: 44px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        .btn-outline-primary:hover,
        .btn-outline-secondary:hover,
        .btn-light:hover,
        .btn-outline-light:hover {
            transform: translateY(-1px) scale(1.03);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
        }

        /* Cards */
        .card {
            background-color: var(--uit-surface);
            border-radius: var(--uit-radius-card);
            border: 1px solid var(--uit-border);
            box-shadow: var(--uit-shadow-card);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: var(--uit-shadow-card-hover);
            border-color: rgba(37, 99, 235, 0.4);
        }

        .card-header {
            border-bottom-color: var(--uit-border);
            font-weight: 600;
        }

        /* Typography helpers */
        h1, h2, h3, h4, h5, h6 {
            color: #0a3d0a;
        }

        html[data-bs-theme="dark"] h1,
        html[data-bs-theme="dark"] h2,
        html[data-bs-theme="dark"] h3,
        html[data-bs-theme="dark"] h4,
        html[data-bs-theme="dark"] h5,
        html[data-bs-theme="dark"] h6 {
            color: #ffffff;
        }

        .hero-heading {
            font-size: 2.625rem; /* ~42px mobile */
            font-weight: 800;
            letter-spacing: -0.04em;
            line-height: 1.1;
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        @media (min-width: 1200px) {
            .hero-heading {
                font-size: 4.5rem; /* 72px desktop */
            }
        }

        .section-heading {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        @media (min-width: 1200px) {
            .section-heading {
                font-size: 3rem; /* 48px */
            }
        }

        .body-text {
            font-size: 1.125rem; /* 18px */
            line-height: 1.7;
        }

        .card-title-lg {
            font-size: 1.5rem; /* 24px */
            font-weight: 600;
        }

        .small-text {
            font-size: 0.875rem; /* ~14px */
            line-height: 1.5;
        }

        /* Hero section */
        .hero-section {
            position: relative;
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #ffffff;
            padding: 40px 16px 56px;
            background-image:
                linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1562774053-701939374585?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        @media (max-width: 767.98px) {
            .hero-section {
                min-height: 100vh;
                padding-inline: 20px;
            }
        }

        .hero-inner {
            max-width: 900px;
            margin-inline: auto;
        }

        .hero-subtitle {
            max-width: 800px;
            margin-inline: auto;
            margin-top: 1.5rem; /* ~24px below heading */
            margin-bottom: 2.5rem; /* ~40px above buttons */
            font-size: 1.0625rem; /* ~17px mobile */
            line-height: 1.7;
            color: #e5e5e5;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        @media (min-width: 1200px) {
            .hero-subtitle {
                font-size: 1.25rem; /* 20px desktop */
            }
        }

        .hero-cta {
            gap: 1rem; /* 16px between buttons */
        }

        .hero-cta .hero-btn {
            min-height: 58px;
            min-width: 200px;
            border-radius: 10px;
            font-size: 1.0625rem; /* 17px */
            font-weight: 600;
            border-width: 2px;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease, color 0.18s ease;
        }

        .hero-btn-student {
            background-color: #16a34a;
            border-color: #16a34a;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.35);
        }

        .hero-btn-student:hover {
            background-color: #15803d;
            border-color: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.4);
        }

        .hero-btn-faculty {
            background-color: #eab308;
            border-color: #eab308;
            color: #1a1a1a;
            box-shadow: 0 4px 14px rgba(234, 179, 8, 0.35);
        }

        .hero-btn-faculty:hover {
            background-color: #facc15;
            border-color: #facc15;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(234, 179, 8, 0.4);
        }

        .hero-btn-admin {
            background-color: transparent;
            border-color: #16a34a;
            color: #bbf7d0;
        }

        .hero-btn-admin:hover {
            background-color: #16a34a;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.45);
        }

        @media (max-width: 767.98px) {
            .hero-cta {
                flex-direction: column;
            }

            .hero-cta .hero-btn {
                width: 100%;
            }
        }

        .hero-scroll-indicator {
            position: absolute;
            left: 50%;
            bottom: 24px;
            transform: translateX(-50%);
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
            color: #e2e8f0;
            font-size: 0.85rem;
            text-decoration: none;
            opacity: 0.9;
            animation: heroBounce 1.8s ease-in-out infinite;
        }

        .hero-scroll-indicator i {
            font-size: 1.3rem;
        }

        /* About section */
        .about-section {
            background-color: #ffffff;
            padding-top: 120px;
            padding-bottom: 120px;
        }

        html[data-bs-theme="dark"] .about-section {
            background-color: #0f0f0f;
        }

        .about-inner {
            max-width: 1000px;
            margin-inline: auto;
            padding-inline: 40px;
            text-align: center;
        }

        .about-heading {
            font-size: 2.375rem; /* 38px mobile */
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #0a3d0a;
        }

        @media (min-width: 992px) {
            .about-heading {
                font-size: 3.25rem; /* 52px desktop */
            }
        }

        html[data-bs-theme="dark"] .about-heading {
            color: #ffffff;
        }

        .about-heading-underline {
            width: 80px;
            height: 5px;
            border-radius: 3px;
            background-color: #16a34a;
            margin: 16px auto 48px;
        }

        .about-lead {
            font-size: 1.1875rem; /* ~19px mobile */
            line-height: 1.8;
            font-weight: 500;
            color: #404040;
            max-width: 850px;
            margin: 0 auto 36px;
            text-align: left;
        }

        @media (min-width: 992px) {
            .about-lead {
                font-size: 1.375rem; /* 22px desktop */
            }
        }

        html[data-bs-theme="dark"] .about-lead {
            color: #d4d4d4;
        }

        .about-body {
            max-width: 850px;
            margin: 0 auto 24px;
            font-size: 1.125rem; /* 18px desktop */
            line-height: 1.9;
            color: #262626;
            text-align: left;
        }

        @media (max-width: 767.98px) {
            .about-body {
                font-size: 1rem; /* 16px mobile */
            }
        }

        html[data-bs-theme="dark"] .about-body {
            color: #e5e5e5;
        }

        .about-stats-bar {
            margin-top: 48px;
            padding: 48px 24px;
            border-radius: 16px;
            background-color: #f0fdf4;
            border-left: 5px solid #16a34a;
        }

        html[data-bs-theme="dark"] .about-stats-bar {
            background-color: #052e16;
        }

        .about-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        @media (min-width: 992px) {
            .about-stats-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .about-stat {
            text-align: center;
        }

        .about-stat-icon {
            font-size: 1.4rem;
            color: #16a34a;
            margin-bottom: 8px;
        }

        .about-stat-number {
            font-size: 3rem; /* 48px */
            font-weight: 800;
            color: #16a34a;
            margin-bottom: 0.25rem;
        }

        .about-stat-label {
            font-size: 1rem;
            color: #525252;
        }

        html[data-bs-theme="dark"] .about-stat-label {
            color: #d1d5db;
        }

        /* Quick contact section */
        .quick-contact-section {
            background-color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .quick-contact-section {
            background-color: #1e293b;
        }

        .quick-contact-heading,
        .quick-contact-address-heading {
            color: #0a3d0a;
        }

        html[data-bs-theme="dark"] .quick-contact-heading,
        html[data-bs-theme="dark"] .quick-contact-address-heading {
            color: #f9fafb;
        }

        .quick-contact-item {
            display: flex;
            align-items: center;
            font-size: 1.0625rem;
        }

        .quick-contact-item + .quick-contact-item {
            margin-top: 20px;
        }

        .quick-contact-section .icon-pill {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }

        .quick-contact-icon-phone,
        .quick-contact-icon-email {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .quick-contact-icon-hours {
            background-color: #fef3c7;
            color: #eab308;
        }

        .quick-contact-address-box {
            border-left: 4px solid #16a34a;
            padding-left: 1.25rem;
        }

        /* Achievements grid */
        .achievements-section {
            background-color: var(--uit-bg-secondary);
        }

        .achievements-grid {
            max-width: 1200px;
            margin-inline: auto;
        }

        .achievement-card {
            position: relative;
            height: 100%;
            background-color: var(--uit-surface);
            border-radius: var(--uit-radius-card);
            border: 1px solid var(--uit-border);
            box-shadow: var(--uit-shadow-card);
            padding: 1.75rem 1.75rem 1.9rem;
            text-align: left;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .achievement-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--uit-shadow-card-hover);
        }

        .achievement-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            border-top-left-radius: var(--uit-radius-card);
            border-top-right-radius: var(--uit-radius-card);
        }

        .achievement-card--blue::before { background: linear-gradient(to right, #2563eb, #38bdf8); }
        .achievement-card--green::before { background: linear-gradient(to right, #059669, #22c55e); }
        .achievement-card--orange::before { background: linear-gradient(to right, #d97706, #f97316); }
        .achievement-card--purple::before { background: linear-gradient(to right, #7c3aed, #a855f7); }
        .achievement-card--teal::before { background: linear-gradient(to right, #0f766e, #14b8a6); }
        .achievement-card--pink::before { background: linear-gradient(to right, #db2777, #ec4899); }

        .achievement-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            background-color: var(--uit-bg-accent);
            color: var(--uit-primary);
            font-size: 1.4rem;
        }

        .achievement-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .achievement-meta {
            font-size: 0.95rem;
            color: var(--uit-text-secondary);
        }

        /* Programmes section */
        .programmes-section {
            background-color: #f8fafc;
        }

        .programmes-section .section-heading {
            text-align: center;
            color: #0a3d0a;
            position: relative;
            display: inline-block;
        }

        .programmes-section .section-heading::after {
            content: "";
            display: block;
            width: 60px;
            height: 4px;
            border-radius: 999px;
            background-color: #16a34a;
            margin: 16px auto 0;
        }

        .programme-card {
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid #f0fdf4;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.08);
            overflow: hidden;
        }

        html[data-bs-theme="dark"] .programme-card,
        html[data-bs-theme="dark"] .notice-card {
            background-color: #111827;
            border-color: #1f2937;
        }

        .programme-card::before {
            content: "";
            display: block;
            height: 4px;
            width: 100%;
            background-color: #16a34a;
        }

        .programme-card .card-body {
            padding: 2rem;
            font-size: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .programme-card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0a3d0a;
            margin-bottom: 0.25rem;
        }

        .programme-meta-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .programme-duration-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            background-color: #fef3c7;
            color: #92400e;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .programme-eligibility {
            font-size: 0.95rem;
        }

        .programme-learn-more {
            margin-top: 0.75rem;
            align-self: flex-start;
            background-color: #16a34a;
            border-color: #16a34a;
            color: #ffffff;
            border-radius: 999px;
            padding-inline: 1.25rem;
        }

        .programme-learn-more:hover {
            background-color: #15803d;
            border-color: #15803d;
        }

        /* Notices / Latest Updates */
        #notices {
            background-color: #ffffff;
        }

        #notices .section-heading {
            text-align: center;
            color: #0a3d0a;
            position: relative;
            display: inline-block;
        }

        #notices .section-heading::after {
            content: "";
            display: block;
            width: 60px;
            height: 4px;
            border-radius: 999px;
            background-color: #16a34a;
            margin: 16px auto 0;
        }

        #notices .updates-subtitle {
            text-align: center;
            max-width: 600px;
            margin-inline: auto;
        }

        .notice-card {
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid #f0fdf4;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.08);
        }

        .notice-date-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            background-color: #fef3c7;
            color: #92400e;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .notice-category-tag {
            display: inline-flex;
            align-items: center;
            padding: 0.15rem 0.6rem;
            border-radius: 999px;
            background-color: #ecfdf5;
            color: #166534;
            font-size: 0.78rem;
            font-weight: 600;
        }

        /* Generic animation helpers */
        .fade-in-up {
            opacity: 0;
            transform: translateY(12px);
            animation: fadeInUp 0.6s ease-out forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroBounce {
            0%, 100% { transform: translate(-50%, 0); }
            50% { transform: translate(-50%, -6px); }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-semibold" href="<?php echo $activePage === 'home' ? 'index.php' : '../index.php'; ?>">
            <span class="uit-logo"><i class="fas fa-graduation-cap"></i></span>
            <span class="uit-logo-text">UIT Kolkata</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if ($activePage === 'home'): ?>
                    <li class="nav-item"><a class="nav-link active" href="#home" data-section="home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#courses" data-section="courses">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="#notices" data-section="notices">Notices</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact" data-section="contact">Contact</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="../index.php#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="../index.php#courses">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="../index.php#notices">Notices</a></li>
                    <li class="nav-item"><a class="nav-link" href="../index.php#contact">Contact</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm" type="button" id="themeToggle">Light / Dark</button>
                <?php if (is_student_logged_in()): ?>
                    <span class="text-muted small">Welcome, <?php echo htmlspecialchars($_SESSION['student_name'] ?? 'Student'); ?></span>
                    <a class="btn btn-outline-danger btn-sm" href="<?php echo $activePage === 'home' ? 'student/logout.php' : 'logout.php'; ?>">Logout</a>
                <?php elseif (is_faculty_logged_in()): ?>
                    <span class="text-muted small">Welcome, <?php echo htmlspecialchars($_SESSION['faculty_name'] ?? 'Faculty'); ?></span>
                    <a class="btn btn-outline-danger btn-sm" href="<?php echo $activePage === 'home' ? 'faculty/logout.php' : 'logout.php'; ?>">Logout</a>
                <?php else: ?>
                    <a class="btn btn-primary btn-sm" href="<?php echo $activePage === 'home' ? 'student/login.php' : '../student/login.php'; ?>">Student</a>
                    <a class="btn btn-outline-primary btn-sm" href="<?php echo $activePage === 'home' ? 'faculty/login.php' : '../faculty/login.php'; ?>">Faculty</a>
                    <a class="btn btn-outline-secondary btn-sm" href="<?php echo $activePage === 'home' ? 'admin/login.php' : '../admin/login.php'; ?>">Admin</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<div class="container py-3 flex-grow-1">
