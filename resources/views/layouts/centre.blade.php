<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Academy Portal - ' . ($instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA'))</title>

    <!-- Browser Favicon & Touch Icons -->
    @include('partials.favicon')

    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --centre-navy: #0B3D91;
            --centre-navy-dark: #072b6b;
            --centre-navy-sidebar: #0f172a;
            --centre-indigo: #0B3D91;
            --centre-indigo-light: #1e40af;
            --centre-accent: #FF8A00;
            --centre-accent-hover: #e07800;
            --centre-cyan: #0B3D91;
            --centre-cyan-light: #3b82f6;
            --centre-teal: #0F9D58;
            --centre-text-dark: #1F2937;
            --centre-text-muted: #64748b;
            --centre-bg-page: #F8FAFC;
            --centre-card-bg: #ffffff;
            --centre-border: #e2e8f0;
            --centre-sidebar-width: 270px;
            --centre-sidebar-collapsed-width: 76px;
            --centre-header-height: 64px;
        }

        html, body {
            max-width: 100%;
            overflow-x: clip;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--centre-bg-page);
            color: var(--centre-text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* Refined Unified Bharat SkillNova Button System */
        .btn:not(.btn-close) {
            border-radius: 5px !important;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.36rem 0.85rem;
            line-height: 1.4;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.38rem;
            transition: all 0.18s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn:not(.btn-close):active {
            transform: translateY(0) scale(0.985);
        }

        .btn-primary {
            background: linear-gradient(180deg, #0e4ab0 0%, #0B3D91 100%) !important;
            border-color: #0B3D91 !important;
            box-shadow: 0 3px 10px rgba(11, 61, 145, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(180deg, #0B3D91 0%, #072b6b 100%) !important;
            box-shadow: 0 5px 14px rgba(11, 61, 145, 0.28);
            transform: translateY(-1px);
        }

        .btn-success {
            background: linear-gradient(180deg, #12b164 0%, #0F9D58 100%) !important;
            border-color: #0F9D58 !important;
            box-shadow: 0 3px 10px rgba(15, 157, 88, 0.2);
        }

        .btn-success:hover {
            background: linear-gradient(180deg, #0F9D58 0%, #0b7d45 100%) !important;
            box-shadow: 0 5px 14px rgba(15, 157, 88, 0.28);
            transform: translateY(-1px);
        }

        .btn-sm:not(.btn-close) {
            padding: 0.24rem 0.62rem !important;
            font-size: 0.76rem !important;
            line-height: 1.35 !important;
            border-radius: 4px !important;
        }

        .btn-lg:not(.btn-close) {
            padding: 0.52rem 1.15rem !important;
            font-size: 0.9rem !important;
            border-radius: 6px !important;
        }

        body.centre-sidebar-open {
            overflow: hidden;
        }

        /* Enhanced Card Design (Admin ERP Aligned) */
        .card,
        .card.border-0,
        .stat-card,
        .dce-stat-card,
        .dce-table-card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05) !important;
            background-color: #ffffff;
            transition: box-shadow 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .card:hover,
        .stat-card:hover,
        .dce-stat-card:hover {
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08) !important;
        }

        /* KPI Card Colored Left Borders */
        .card.border-start.border-4.border-primary,
        .stat-card.border-start.border-4.border-primary,
        .stat-card.border-start.border-primary,
        .dce-stat-card.border-start.border-primary {
            border-left: 4px solid var(--centre-cyan, #0284c7) !important;
        }
        .card.border-start.border-4.border-success,
        .stat-card.border-start.border-4.border-success,
        .stat-card.border-start.border-success,
        .dce-stat-card.border-start.border-success {
            border-left: 4px solid #10b981 !important;
        }
        .card.border-start.border-4.border-danger,
        .stat-card.border-start.border-4.border-danger,
        .stat-card.border-start.border-danger,
        .dce-stat-card.border-start.border-danger {
            border-left: 4px solid #ef4444 !important;
        }
        .card.border-start.border-4.border-warning,
        .stat-card.border-start.border-4.border-warning,
        .stat-card.border-start.border-warning,
        .dce-stat-card.border-start.border-warning {
            border-left: 4px solid #f59e0b !important;
        }
        .card.border-start.border-4.border-info,
        .stat-card.border-start.border-4.border-info,
        .stat-card.border-start.border-info,
        .dce-stat-card.border-start.border-info {
            border-left: 4px solid #06b6d4 !important;
        }
        .card.border-start.border-4.border-dark,
        .stat-card.border-start.border-4.border-dark,
        .stat-card.border-start.border-dark {
            border-left: 4px solid #1e293b !important;
        }

        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 0.85rem 1.15rem;
            font-weight: 700;
            color: #0f172a;
        }

        .card-body {
            padding: 1.15rem 1.25rem;
        }

        /* Unified Executive Buttons, Page Header & Breadcrumbs */
        .centre-content-wrapper .container-fluid > .d-flex:first-child,
        .centre-content-wrapper > .d-flex:first-child {
            background: #ffffff;
            border: 1px solid #dbe3ef;
            border-left: 4px solid #0B3D91;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 18px !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
        }
        .centre-content-wrapper .card-header {
            background: linear-gradient(135deg, #f8fbff 0%, #ffffff 100%) !important;
            border-bottom: 1px solid #e2e8f0 !important;
            font-family: 'Poppins', 'Inter', sans-serif;
            color: #0B3D91;
        }
        .centre-content-wrapper .table thead th,
        .centre-content-wrapper .table-custom thead th {
            background: #f1f5ff !important;
            color: #0B3D91 !important;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 2px solid #dbe3ef !important;
        }
        .centre-content-wrapper .table-hover tbody tr:hover {
            background-color: #f8fbff;
        }
        .centre-content-wrapper .btn:not(.btn-close) {
            border-radius: 6px !important;
            font-weight: 600;
            font-size: 0.84rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.38rem;
            transition: all 0.18s ease;
        }
        .centre-content-wrapper .btn-primary {
            background: linear-gradient(180deg, #0e4ab0 0%, #0B3D91 100%);
            border-color: #0B3D91;
            box-shadow: 0 3px 10px rgba(11, 61, 145, 0.2);
        }
        .centre-content-wrapper .breadcrumb {
            display: inline-flex;
            align-items: center;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 0.76rem;
        }
        .centre-content-wrapper .breadcrumb a {
            text-decoration: none;
            font-weight: 600;
            color: #0B3D91;
        }

        /* Form controls inside cards */
        .card .form-control,
        .card .form-select,
        .form-control,
        .form-select {
            border-radius: 6px !important;
            font-size: 0.84rem;
            border: 1px solid #cbd5e1;
            padding: 0.42rem 0.75rem;
        }

        .card .form-control:focus,
        .card .form-select:focus,
        .form-control:focus,
        .form-select:focus {
            border-color: var(--centre-cyan, #0284c7);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        /* Modern Enterprise Table Styling (Admin ERP Aligned) */
        .table-custom,
        .table {
            width: 100%;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table-custom thead th,
        .table thead th,
        .table th {
            background-color: #f8fafc !important;
            color: #475569 !important;
            font-size: 0.72rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            padding: 0.65rem 0.85rem !important;
            border-bottom: 2px solid #e2e8f0 !important;
            vertical-align: middle !important;
            white-space: nowrap !important;
        }

        .table-custom tbody tr,
        .table tbody tr {
            transition: background-color 0.15s ease;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-custom tbody tr:hover td,
        .table tbody tr:hover td {
            background-color: #f8fafc !important;
        }

        .table-custom tbody td,
        .table tbody td {
            padding: 0.65rem 0.85rem !important;
            vertical-align: middle !important;
            color: #334155;
            font-size: 0.82rem !important;
            border-bottom: 1px solid #f1f5f9 !important;
        }

        .table-custom .badge,
        .table .badge {
            font-size: 0.72rem !important;
            font-weight: 600 !important;
            padding: 0.25rem 0.55rem !important;
            border-radius: 4px !important;
        }

        .table-custom .btn,
        .table .btn {
            padding: 0.2rem 0.55rem !important;
            font-size: 0.75rem !important;
            border-radius: 5px !important;
            white-space: nowrap !important;
        }

        /* Sleek Table Responsive Container */
        .table-responsive {
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f8fafc;
            border-radius: 0 0 8px 8px;
        }

        .table-responsive::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #f8fafc;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .table-scroll-hint {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            font-size: 0.7rem;
            color: #94a3b8;
            padding: 0.35rem 0.85rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        /* Mobile Responsive Adjustments for Tables */
        @media (max-width: 767.98px) {
            .table-custom thead th {
                padding: 0.6rem 0.7rem;
                font-size: 0.66rem;
                letter-spacing: 0.4px;
            }
            
            .table-custom tbody td {
                padding: 0.6rem 0.7rem;
                font-size: 0.78rem;
            }

            .table-custom .btn-sm {
                padding: 0.25rem 0.55rem !important;
                font-size: 0.72rem !important;
                white-space: nowrap !important;
            }

            .table-custom .badge {
                font-size: 0.66rem !important;
                padding: 0.25rem 0.5rem !important;
                white-space: nowrap !important;
            }
        }

        /* ==========================================================================
           PAGINATION SYSTEM (Bootstrap 5 & SVG Guard)
           ========================================================================== */
        .pagination {
            margin-bottom: 0;
            gap: 4px;
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .pagination .page-item .page-link {
            border-radius: 6px !important;
            padding: 0.25rem 0.6rem;
            font-size: 0.78rem;
            color: #334155;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .pagination .page-item .page-link:hover {
            background-color: #f1f5f9;
            color: var(--centre-cyan, #0284c7);
            border-color: #cbd5e1;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--centre-cyan, #0284c7) !important;
            border-color: var(--centre-cyan, #0284c7) !important;
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: 0 2px 4px rgba(2, 132, 199, 0.25);
        }

        .pagination .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
            border-color: #e2e8f0;
            cursor: not-allowed;
            opacity: 0.6;
        }

        /* Hard guard against giant runaway SVGs in pagination */
        .pagination svg,
        .page-item svg,
        nav[role="navigation"] svg,
        .pagination-wrapper svg,
        nav svg {
            width: 14px !important;
            height: 14px !important;
            max-width: 14px !important;
            max-height: 14px !important;
            display: inline-block;
            vertical-align: middle;
        }

        /* Top Header */
        .centre-header {
            background: linear-gradient(135deg, #090e1f 0%, #0f172a 45%, #1e1b4b 100%);
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.25);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            min-height: 56px;
            z-index: 1030;
            display: flex;
            align-items: center;
            padding: 8px 16px;
        }

        .centre-brand-title {
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: -0.3px;
            line-height: 1.2;
            white-space: nowrap;
        }

        .centre-brand-sub {
            font-size: 0.65rem;
            letter-spacing: 0.5px;
            line-height: 1.1;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .centre-code-badge {
            background: rgba(245, 158, 11, 0.18);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.4);
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            padding: 3px 9px;
            border-radius: 6px;
            font-weight: 700;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .wallet-pill {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 6px !important;
            padding: 4px 10px;
            color: #ffffff;
            font-size: 0.8rem;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
        }

        .wallet-pill:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #fbbf24;
            border-color: rgba(245, 158, 11, 0.5);
            transform: translateY(-1px);
        }

        /* Persistent Franchise Sidebar Layout */
        .centre-wrapper {
            display: flex;
            flex: 1;
            min-height: calc(100vh - var(--centre-header-height));
            position: relative;
        }

        /* Sidebar Styling */
        .centre-sidebar {
            width: var(--centre-sidebar-width);
            background-color: var(--centre-navy-sidebar);
            color: #94a3b8;
            flex-shrink: 0;
            position: sticky;
            top: var(--centre-header-height);
            height: calc(100vh - var(--centre-header-height));
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            z-index: 1040;
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1), transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .centre-sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .centre-sidebar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
        }
        .centre-sidebar::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        .centre-sidebar::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }

        /* Sidebar Centre Profile Card */
        .centre-sidebar-profile {
            padding: 16px;
            background: linear-gradient(180deg, rgba(30, 27, 75, 0.6) 0%, rgba(15, 23, 42, 0.6) 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .centre-avatar-box {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0284c7 0%, #38bdf8 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.3);
            flex-shrink: 0;
        }

        .centre-sidebar-nav {
            padding: 12px 10px 30px;
            flex-grow: 1;
        }

        .centre-nav-heading {
            font-size: 0.68rem;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1px;
            color: #64748b;
            padding: 14px 14px 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .centre-sidebar .nav-link {
            color: #cbd5e1;
            font-size: 0.88rem;
            font-weight: 500;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
        }

        .centre-sidebar .nav-link i {
            width: 22px;
            font-size: 1.05rem;
            color: #94a3b8;
            text-align: center;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .centre-sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
            transform: translateX(2px);
        }

        .centre-sidebar .nav-link:hover i {
            color: var(--centre-cyan-light);
        }

        .centre-sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(2, 132, 199, 0.25) 0%, rgba(30, 27, 75, 0.2) 100%);
            border-left: 3px solid var(--centre-cyan-light);
            font-weight: 700;
        }

        .centre-sidebar .nav-link.active i {
            color: var(--centre-cyan-light);
        }

        .centre-sidebar .nav-link .badge {
            margin-left: auto;
            font-size: 0.72rem;
            font-weight: 700;
        }

        /* Sidebar Footer */
        .centre-sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(10, 16, 31, 0.8);
            font-size: 0.8rem;
        }

        /* Collapsed Desktop State */
        body.sidebar-collapsed .centre-sidebar {
            width: var(--centre-sidebar-collapsed-width);
        }
        body.sidebar-collapsed .centre-sidebar .centre-sidebar-profile-text,
        body.sidebar-collapsed .centre-sidebar .centre-nav-heading,
        body.sidebar-collapsed .centre-sidebar .nav-link span,
        body.sidebar-collapsed .centre-sidebar .nav-link .badge,
        body.sidebar-collapsed .centre-sidebar .centre-sidebar-footer-text {
            display: none !important;
        }
        body.sidebar-collapsed .centre-sidebar .nav-link {
            justify-content: center;
            padding: 12px;
        }
        body.sidebar-collapsed .centre-sidebar .nav-link i {
            margin: 0;
            width: auto;
            font-size: 1.25rem;
        }
        body.sidebar-collapsed .centre-sidebar .centre-avatar-box {
            margin: 0 auto;
        }

        /* Content Area */
        .centre-content-wrapper {
            flex-grow: 1;
            min-width: 0;
            padding: 24px;
            background-color: var(--centre-bg-page);
        }

        /* Cards & Components */
        .stat-card {
            border: 1px solid var(--centre-border);
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
        }

        /* Mobile Backdrop */
        .centre-sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(2px);
            z-index: 1038;
            opacity: 0;
            transition: opacity 0.28s ease;
        }

        .centre-sidebar-backdrop.show {
            display: block;
            opacity: 1;
        }

        /* Mobile Fixed Bottom Navigation Bar */
        .centre-mobile-bottom-bar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            border-top: 1px solid var(--centre-border);
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.08);
            z-index: 1035;
            padding: 6px 4px 8px;
            height: 64px;
        }

        .centre-mobile-bottom-bar .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--centre-text-muted);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 6px;
            border-radius: 8px;
            transition: all 0.2s ease;
            flex: 1;
            min-height: 48px;
        }

        .centre-mobile-bottom-bar .bottom-nav-item i {
            font-size: 1.15rem;
            margin-bottom: 2px;
        }

        /* ==============================================================
           DARK MODE SUPPORT (html[data-mode="dark"])
           ============================================================== */
        html[data-mode="dark"] body,
        html[data-mode="dark"] .centre-wrapper,
        html[data-mode="dark"] .centre-content-wrapper {
            background-color: #0b1120 !important;
            color: #e2e8f0 !important;
        }
        html[data-mode="dark"] .card,
        html[data-mode="dark"] .stat-card,
        html[data-mode="dark"] .card > .card-header,
        html[data-mode="dark"] .card-header,
        html[data-mode="dark"] .card-header.bg-white,
        html[data-mode="dark"] .card-header.bg-light,
        html[data-mode="dark"] .card-footer,
        html[data-mode="dark"] .list-group-item,
        html[data-mode="dark"] .modal-content {
            background: #111c32 !important;
            background-color: #111c32 !important;
            border-color: #1e293b !important;
            color: #e2e8f0 !important;
        }
        html[data-mode="dark"] .card-header,
        html[data-mode="dark"] .card > .card-header {
            background: #16223b !important;
            background-color: #16223b !important;
        }
        html[data-mode="dark"] .bg-white,
        html[data-mode="dark"] .bg-light,
        html[data-mode="dark"] .bg-body,
        html[data-mode="dark"] [style*="background: #fff"],
        html[data-mode="dark"] [style*="background:#fff"],
        html[data-mode="dark"] [style*="background-color: #fff"] {
            background: #16223b !important;
            background-color: #16223b !important;
            color: #e2e8f0 !important;
        }
        html[data-mode="dark"] .centre-content-wrapper > .d-flex.flex-wrap.justify-content-between,
        html[data-mode="dark"] .centre-content-wrapper > div > .d-flex.flex-wrap.justify-content-between {
            background: #111c32 !important;
            border-color: #1e293b !important;
            color: #e2e8f0 !important;
        }
        html[data-mode="dark"] .text-dark:not(.btn-warning):not(.btn-info):not(.bg-warning),
        html[data-mode="dark"] .text-black,
        html[data-mode="dark"] .text-black-50,
        html[data-mode="dark"] .text-body,
        html[data-mode="dark"] .centre-content-wrapper label,
        html[data-mode="dark"] .centre-content-wrapper .form-label,
        html[data-mode="dark"] .centre-content-wrapper h1,
        html[data-mode="dark"] .centre-content-wrapper h2,
        html[data-mode="dark"] .centre-content-wrapper h3,
        html[data-mode="dark"] .centre-content-wrapper h4,
        html[data-mode="dark"] .centre-content-wrapper h5,
        html[data-mode="dark"] .centre-content-wrapper h6 {
            color: #f1f5f9 !important;
        }
        html[data-mode="dark"] .centre-content-wrapper .btn-outline-dark,
        html[data-mode="dark"] .centre-content-wrapper .btn-outline-secondary,
        html[data-mode="dark"] .centre-content-wrapper .btn-light {
            background-color: #16223b !important;
            color: #e2e8f0 !important;
            border-color: #475569 !important;
        }
        html[data-mode="dark"] .centre-content-wrapper .btn-outline-dark:hover,
        html[data-mode="dark"] .centre-content-wrapper .btn-outline-secondary:hover {
            background-color: #1e293b !important;
            color: #ffffff !important;
        }
        html[data-mode="dark"] .btn-warning,
        html[data-mode="dark"] .btn-warning.text-dark,
        html[data-mode="dark"] .badge.bg-warning {
            color: #0f172a !important;
        }
        html[data-mode="dark"] .text-muted,
        html[data-mode="dark"] .text-secondary {
            color: #94a3b8 !important;
        }
        html[data-mode="dark"] .table,
        html[data-mode="dark"] .table > :not(caption) > * > *,
        html[data-mode="dark"] .table td,
        html[data-mode="dark"] .table tbody tr,
        html[data-mode="dark"] .table-custom,
        html[data-mode="dark"] .table-custom td,
        html[data-mode="dark"] .table-custom tbody tr {
            --bs-table-bg: #111c32 !important;
            --bs-table-color: #e2e8f0 !important;
            background-color: #111c32 !important;
            border-color: #1e293b !important;
            color: #e2e8f0 !important;
        }
        html[data-mode="dark"] .table thead,
        html[data-mode="dark"] .table thead tr,
        html[data-mode="dark"] .table thead th,
        html[data-mode="dark"] .table-light th,
        html[data-mode="dark"] .table-custom thead,
        html[data-mode="dark"] .table-custom thead tr,
        html[data-mode="dark"] .table-custom thead th {
            --bs-table-bg: #16223b !important;
            background-color: #16223b !important;
            color: #93c5fd !important;
            border-color: #1e293b !important;
        }
        html[data-mode="dark"] .table td span:not(.badge),
        html[data-mode="dark"] .table td div:not(.badge),
        html[data-mode="dark"] .table td small,
        html[data-mode="dark"] .table-custom td span:not(.badge),
        html[data-mode="dark"] .table-custom td div:not(.badge),
        html[data-mode="dark"] .table-custom td small {
            color: #cbd5e1 !important;
        }
        html[data-mode="dark"] .table td .badge.bg-primary-subtle,
        html[data-mode="dark"] .table-custom td .badge.bg-primary-subtle {
            background-color: rgba(59, 130, 246, 0.2) !important;
            color: #93c5fd !important;
        }
        html[data-mode="dark"] .table td .badge.bg-success-subtle,
        html[data-mode="dark"] .table-custom td .badge.bg-success-subtle {
            background-color: rgba(16, 185, 129, 0.2) !important;
            color: #6ee7b7 !important;
        }
        html[data-mode="dark"] .table td .badge.bg-secondary-subtle,
        html[data-mode="dark"] .table-custom td .badge.bg-secondary-subtle {
            background-color: rgba(148, 163, 184, 0.2) !important;
            color: #e2e8f0 !important;
        }
        html[data-mode="dark"] .table td .badge.bg-info-subtle,
        html[data-mode="dark"] .table-custom td .badge.bg-info-subtle {
            background-color: rgba(14, 165, 233, 0.2) !important;
            color: #7dd3fc !important;
        }
        html[data-mode="dark"] .table td .text-dark,
        html[data-mode="dark"] .table td a:not(.btn),
        html[data-mode="dark"] .table-custom td .text-dark,
        html[data-mode="dark"] .table-custom td a:not(.btn) {
            color: #93c5fd !important;
        }
        html[data-mode="dark"] .badge.bg-light,
        html[data-mode="dark"] .badge.bg-white,
        html[data-mode="dark"] .badge.text-dark:not(.bg-warning):not(.bg-info) {
            background-color: #1e293b !important;
            color: #e2e8f0 !important;
            border-color: #334155 !important;
        }
        html[data-mode="dark"] .badge.bg-warning {
            color: #0f172a !important;
        }
        html[data-mode="dark"] .table thead th,
        html[data-mode="dark"] .table-light th {
            background-color: #16223b !important;
            color: #93c5fd !important;
            border-color: #1e293b !important;
        }
        html[data-mode="dark"] .form-control,
        html[data-mode="dark"] .form-select,
        html[data-mode="dark"] .input-group-text {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }
        html[data-mode="dark"] .form-control::placeholder {
            color: #64748b !important;
        }
        html[data-mode="dark"] .dropdown-menu {
            background-color: #111c32 !important;
            border: 1px solid #1e293b !important;
        }
        html[data-mode="dark"] .dropdown-item {
            color: #e2e8f0 !important;
        }
        html[data-mode="dark"] .dropdown-item:hover {
            background-color: #1e293b !important;
            color: #ffffff !important;
        }
        html[data-mode="dark"] .centre-mobile-bottom-bar {
            background-color: #0f172a !important;
            border-top-color: #1e293b !important;
        }
        html[data-mode="dark"] .centre-mobile-bottom-bar .bottom-nav-item {
            color: #94a3b8 !important;
        }
        html[data-mode="dark"] .centre-mobile-bottom-bar .bottom-nav-item.active {
            color: #38bdf8 !important;
        }

        .centre-mobile-bottom-bar .bottom-nav-item.active {
            color: var(--centre-cyan);
            background-color: #f0f9ff;
        }

        .centre-mobile-bottom-bar .bottom-nav-item.home-elevated {
            position: relative;
            top: -16px;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            color: #ffffff;
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            border-radius: 50%;
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.4);
            border: 3px solid #ffffff;
        }

        .centre-mobile-bottom-bar .bottom-nav-item.home-elevated i {
            font-size: 1.3rem;
            margin-bottom: 0;
        }

        /* Responsive Media Queries */
        @media (max-width: 991.98px) {
            .centre-sidebar-backdrop {
                z-index: 1050 !important;
            }
            .centre-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: calc(-1 * var(--centre-sidebar-width));
                height: 100vh;
                box-shadow: 6px 0 25px rgba(0, 0, 0, 0.35);
                z-index: 1055 !important;
            }

            .centre-sidebar.show {
                transform: translateX(var(--centre-sidebar-width));
            }

            .centre-content-wrapper {
                padding: 16px 14px 88px 14px !important;
            }

            .centre-mobile-bottom-bar {
                display: flex;
            }
        }

        /* Mobile Card & Header System (< 768px) */
        @media (max-width: 767.98px) {
            .centre-header {
                min-height: 54px;
                padding: 6px 10px !important;
            }

            .centre-brand-title {
                font-size: 0.88rem !important;
                max-width: 140px;
            }

            .centre-brand-sub {
                font-size: 0.6rem !important;
                letter-spacing: 0.3px;
            }

            .centre-header-logo {
                height: 30px !important;
                padding: 1px !important;
            }

            .wallet-pill {
                padding: 3px 8px !important;
                font-size: 0.74rem !important;
                height: 30px !important;
                gap: 4px !important;
            }

            /* Modern Mobile Cards Across All Modules */
            .card {
                border: 1px solid #e2e8f0 !important;
                border-radius: 12px !important;
                box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05) !important;
                margin-bottom: 1rem !important;
            }

            .card-header {
                padding: 0.75rem 0.95rem !important;
                background-color: #ffffff !important;
                border-bottom: 1px solid #f1f5f9 !important;
                border-top-left-radius: 12px !important;
                border-top-right-radius: 12px !important;
            }

            .card-header h5,
            .card-header h6,
            .card-header .h5,
            .card-header .h6 {
                font-size: 0.88rem !important;
                font-weight: 700 !important;
            }

            .card-body,
            .card-body.p-4,
            .card-body.p-3 {
                padding: 0.95rem 1rem !important;
            }

            .card-footer {
                padding: 0.75rem 0.95rem !important;
                border-bottom-left-radius: 12px !important;
                border-bottom-right-radius: 12px !important;
            }

            /* Clean Form Spacing inside Cards on Mobile */
            .card .form-label {
                font-size: 0.78rem !important;
                font-weight: 700 !important;
                color: #334155 !important;
                margin-bottom: 0.25rem !important;
            }

            .card .form-control,
            .card .form-select {
                font-size: 0.83rem !important;
                padding: 0.45rem 0.7rem !important;
                border-radius: 7px !important;
                border: 1px solid #cbd5e1 !important;
            }

            .card .form-text {
                font-size: 0.7rem !important;
                margin-top: 0.25rem !important;
                color: #64748b !important;
            }

            .card .input-group-text {
                font-size: 0.8rem !important;
                padding: 0.45rem 0.65rem !important;
            }

            /* Stat Cards on Mobile */
            .stat-card {
                padding: 0.8rem 0.9rem !important;
                border-radius: 10px !important;
                margin-bottom: 0.5rem;
            }

            .stat-card .fs-4,
            .stat-card .h4 {
                font-size: 1.25rem !important;
            }

            /* Page Headers on Mobile */
            .centre-content-wrapper h3,
            .centre-content-wrapper .h3,
            .centre-content-wrapper h2,
            .centre-content-wrapper .h2,
            .centre-content-wrapper h4,
            .centre-content-wrapper .h4 {
                font-size: 1.15rem !important;
                line-height: 1.3 !important;
            }

            .centre-content-wrapper p.text-muted.small {
                font-size: 0.75rem !important;
            }

            /* Mobile Action Headers Stacking */
            .centre-content-wrapper > .d-flex.justify-content-between,
            .centre-content-wrapper > .d-flex.flex-wrap.justify-content-between,
            .centre-content-wrapper .container-fluid > .d-flex.justify-content-between,
            .centre-content-wrapper .container-fluid > .d-flex.flex-column.flex-md-row.justify-content-between,
            .centre-content-wrapper .container-fluid > .d-flex.flex-wrap.justify-content-between {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px !important;
                margin-bottom: 1rem !important;
            }

            .centre-content-wrapper > .d-flex.justify-content-between > .d-flex,
            .centre-content-wrapper > .d-flex.flex-wrap.justify-content-between > .d-flex,
            .centre-content-wrapper .container-fluid > .d-flex > .d-flex {
                width: 100% !important;
                flex-wrap: wrap !important;
                gap: 6px !important;
            }

            .centre-content-wrapper > .d-flex.justify-content-between > .d-flex .btn,
            .centre-content-wrapper > .d-flex.flex-wrap.justify-content-between > .d-flex .btn,
            .centre-content-wrapper .container-fluid > .d-flex > .d-flex .btn {
                flex: 1 1 auto !important;
                text-align: center !important;
                justify-content: center !important;
                font-size: 0.78rem !important;
                padding: 0.35rem 0.65rem !important;
            }

            .centre-content-wrapper {
                padding: 12px 10px 88px 10px !important;
            }
        }

        @media (max-width: 575.98px) {
            :root {
                --centre-sidebar-width: 280px;
                --centre-header-height: 54px;
            }

            .centre-brand-title {
                font-size: 0.82rem !important;
                max-width: 120px;
            }

            .centre-brand-sub {
                font-size: 0.55rem !important;
            }
        }

        @media (max-width: 380px) {
            .centre-brand-title {
                font-size: 0.78rem !important;
                max-width: 105px;
            }
            .wallet-pill {
                padding: 2px 6px !important;
                font-size: 0.72rem !important;
            }
        }

        /* Print styles */
        @media print {
            .centre-header, .centre-sidebar, .centre-mobile-bottom-bar, .no-print, .centre-sidebar-backdrop {
                display: none !important;
            }
            .centre-content-wrapper,
            .centre-content-wrapper > .container,
            .centre-content-wrapper > .container-fluid {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $authUser = Auth::user();
        $authCentre = $authUser?->centre ?? ($authUser?->isSuperAdmin() ? \App\Models\Centre::first() : null);
        $walletBalance = $authCentre?->wallet?->balance ?? 0.00;
    @endphp

    <!-- Top Header Bar -->
    <header class="centre-header px-2 px-sm-3 px-lg-4 text-white">
        <div class="d-flex justify-content-between align-items-center w-100 gap-1 gap-sm-2">
            <!-- Left: Sidebar Toggle, Institute Brand & Centre Code -->
            <div class="d-flex align-items-center gap-1 gap-sm-2 gap-md-3 flex-grow-1 overflow-hidden me-1">
                <!-- Sidebar Hamburger Button (Desktop Collapsible & Mobile Drawer) -->
                <button class="btn btn-link text-white p-1 border-0 flex-shrink-0" id="centreSidebarToggle" type="button" aria-label="Toggle Franchise Sidebar">
                    <i class="fa-solid fa-bars fs-5 fs-md-4"></i>
                </button>

                <a href="{{ route('centre.dashboard') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 overflow-hidden">
                    <img src="{{ $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png') }}" 
                         alt="{{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}" 
                         class="rounded bg-white p-1 flex-shrink-0 centre-header-logo" 
                         style="height: 44px; width: auto; object-fit: contain;">
                    <div class="overflow-hidden lh-1">
                        <div class="centre-brand-title text-white text-truncate">
                            {{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}
                        </div>
                        <div class="centre-brand-sub text-warning fw-semibold text-truncate mt-0.5">FRANCHISE &amp; STUDY CENTRE PORTAL</div>
                    </div>
                </a>

                @if($authCentre)
                <div class="d-none d-lg-flex align-items-center ms-2 ps-3 border-start border-white-50">
                    <span class="centre-code-badge"><i class="fa-solid fa-code-branch me-1"></i>{{ $authCentre->centre_code }}</span>
                    <span class="small text-white-50 ms-2 fw-semibold text-truncate" style="max-width: 200px;">{{ $authCentre->centre_name }}</span>
                </div>
                @endif
            </div>

            <!-- Right: Wallet Quick Top-up, User Menu & Shortcuts -->
            <div class="d-flex align-items-center gap-1 gap-sm-2 flex-shrink-0">
                @if(!auth()->user()?->isStaff())
                <!-- Quick Wallet Pill with Direct Top-up Shortcut -->
                <a href="{{ route('centre.wallet.index') }}" class="wallet-pill" title="Academy Coin Balance">
                    <i class="fa-solid fa-coins text-warning"></i>
                    <span class="d-none d-sm-inline fw-semibold text-white-50">Coins:</span>
                    <span class="fw-bold text-white">{{ number_format($walletBalance, 0) }}</span>
                </a>
                @endif

                <!-- Quick Action Button (Desktop) -->
                <div class="d-none d-xl-flex align-items-center gap-2">
                    <a href="{{ route('centre.students.create') }}" class="btn btn-sm btn-info text-white rounded-2 px-3 fw-semibold">
                        <i class="fa-solid fa-user-plus me-1"></i>New Admission
                    </a>
                </div>

                <!-- Light/Dark Theme Toggle -->
                <button type="button" class="btn btn-sm btn-outline-light rounded-2 px-2" id="centreModeToggle" title="Toggle Light/Dark Mode" aria-label="Toggle Light/Dark Mode">
                    <i class="fa-solid fa-circle-half-stroke"></i>
                </button>

                <!-- Centre Director Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light rounded-2 px-2 px-sm-3 dropdown-toggle d-flex align-items-center gap-1 gap-sm-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-user-tie text-warning"></i>
                        <span class="d-none d-md-inline fw-semibold">{{ $authCentre->director_name ?? ($authUser?->name ?? 'Centre Director') }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2 mt-2" style="min-width: 240px;">
                        <li class="px-3 py-2 border-bottom bg-light">
                            <div class="fw-bold text-dark">{{ $authCentre->centre_name ?? 'Study Centre' }}</div>
                            <div class="small text-muted">{{ $authUser?->email ?? '' }}</div>
                            @if($authCentre)
                            <span class="badge bg-primary-subtle text-primary font-monospace mt-1">{{ $authCentre->centre_code }}</span>
                            @endif
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('centre.profile.show') }}">
                                <i class="fa-solid fa-id-card-clip text-primary me-2"></i>Centre Profile & Details
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('centre.downloads.certificate') }}">
                                <i class="fa-solid fa-certificate text-warning me-2"></i>Affiliation Certificate
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('centre.wallet.topup') }}">
                                <i class="fa-solid fa-plus-circle text-success me-2"></i>Recharge Wallet
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('centre.support.index') }}">
                                <i class="fa-solid fa-headset text-info me-2"></i>Head Office Support
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <!-- WRAPPER: SIDEBAR + CONTENT -->
    <div class="centre-wrapper">
        <!-- Dark Backdrop for Mobile Slide-Out Drawer -->
        <div class="centre-sidebar-backdrop" id="centreSidebarBackdrop"></div>

        <!-- PERSISTENT FRANCHISE SIDEBAR -->
        <aside class="centre-sidebar" id="centreSidebar">
            <!-- Mobile Drawer Header with Close Button -->
            <div class="d-flex d-lg-none justify-content-between align-items-center p-3 border-bottom border-white-50 border-opacity-10">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ $instituteSettings['logo_url'] ?? asset('images/bsn-logo.png') }}" 
                         alt="{{ $instituteSettings['institute_name'] ?? 'BHARAT SKILLNOVA' }}" 
                         class="rounded bg-white p-1" 
                         style="height: 40px; width: auto;">
                    <div class="text-white fw-bold small">FRANCHISE MENU</div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-light rounded-circle" id="centreSidebarCloseBtn" style="width: 32px; height: 32px; padding: 0;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Centre Info Card Header -->
            <div class="centre-sidebar-profile">
                <div class="d-flex align-items-center gap-3">
                    <div class="centre-avatar-box">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <div class="centre-sidebar-profile-text overflow-hidden">
                        <div class="text-white fw-bold text-truncate" style="font-size: 0.95rem;">
                            {{ $authCentre->centre_name ?? 'Franchise Centre' }}
                        </div>
                        <div class="d-flex align-items-center gap-1 mt-1">
                            <span class="badge bg-warning text-dark font-monospace fw-bold" style="font-size: 0.72rem;">
                                {{ $authCentre->centre_code ?? 'DCE-CENTRE' }}
                            </span>
                            <span class="text-white-50 small text-truncate">{{ $authCentre->city ?? 'Bihar' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Wallet Quick Topup Block inside Sidebar -->
                <div class="centre-sidebar-profile-text mt-3 pt-2 border-top border-white-50 border-opacity-10 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50" style="font-size: 0.72rem;">ACADEMY COINS</div>
                        <div class="fw-bold text-warning font-monospace" style="font-size: 1.05rem;">
                            <i class="fa-solid fa-coins me-1"></i>{{ number_format($walletBalance, 0) }} Coins
                        </div>
                    </div>
                    <a href="{{ route('centre.wallet.topup') }}" class="btn btn-xs btn-outline-warning text-warning py-1 px-2 rounded small" style="font-size: 0.72rem;">
                        <i class="fa-solid fa-plus me-1"></i>Request
                    </a>
                </div>
            </div>

            <!-- Navigation Links List (21 Core Franchise Modules) -->
            <nav class="centre-sidebar-nav">
                <!-- Group 1: Core -->
                <div class="centre-nav-heading">
                    <i class="fa-solid fa-grip-vertical text-muted"></i>
                    <span>Core Management</span>
                </div>
                <a class="nav-link {{ request()->routeIs('centre.dashboard') ? 'active' : '' }}" href="{{ route('centre.dashboard') }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Group 2: Students & Admissions -->
                <div class="centre-nav-heading">
                    <i class="fa-solid fa-user-graduate text-muted"></i>
                    <span>Students & Admissions</span>
                </div>
                <a class="nav-link {{ request()->routeIs('centre.students.index') && !request()->has('filter') ? 'active' : '' }}" href="{{ route('centre.students.index') }}">
                    <i class="fa-solid fa-users"></i>
                    <span>All Students</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.students.create') ? 'active' : '' }}" href="{{ route('centre.students.create') }}">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Direct Admission</span>
                </a>
                <a class="nav-link {{ request()->fullUrlIs(route('centre.students.index', ['filter' => 'admission_form'])) ? 'active' : '' }}" href="{{ route('centre.students.index', ['filter' => 'admission_form']) }}">
                    <i class="fa-solid fa-file-contract"></i>
                    <span>Admission Forms</span>
                </a>
                <a class="nav-link {{ request()->fullUrlIs(route('centre.students.index', ['filter' => 'id_card'])) ? 'active' : '' }}" href="{{ route('centre.students.index', ['filter' => 'id_card']) }}">
                    <i class="fa-solid fa-id-card-clip"></i>
                    <span>Digital ID Cards</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.enquiries.*') ? 'active' : '' }}" href="{{ route('centre.enquiries.index') }}">
                    <i class="fa-solid fa-bullhorn text-warning"></i>
                    <span>Landing Leads / Enquiries</span>
                </a>

                <!-- Group 3: Academics & Exams -->
                <div class="centre-nav-heading">
                    <i class="fa-solid fa-book-open text-muted"></i>
                    <span>Academics & Batches</span>
                </div>
                <a class="nav-link {{ request()->routeIs('centre.batches.index') && !request()->routeIs('centre.batches.attendance*') ? 'active' : '' }}" href="{{ route('centre.batches.index') }}">
                    <i class="fa-solid fa-users-rectangle"></i>
                    <span>Batch Schedules</span>
                </a>
                <a class="nav-link {{ (request()->routeIs('centre.attendance.*') || request()->routeIs('centre.batches.attendance')) && !request()->routeIs('centre.batches.attendance.report') ? 'active' : '' }}" href="{{ route('centre.attendance.index') }}">
                    <i class="fa-solid fa-clipboard-user"></i>
                    <span>Daily Attendance</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.batches.attendance.report') ? 'active' : '' }}" href="{{ route('centre.batches.attendance.report') }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Attendance Reports</span>
                </a>

                <!-- Group 4: Examinations & Results -->
                <div class="centre-nav-heading">
                    <i class="fa-solid fa-pen-nib text-muted"></i>
                    <span>Examinations</span>
                </div>
                <a class="nav-link {{ request()->routeIs('centre.exams.index') ? 'active' : '' }}" href="{{ route('centre.exams.index') }}">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Exam Schedules</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.exams.hall-tickets*') ? 'active' : '' }}" href="{{ route('centre.exams.hall-tickets.index') }}">
                    <i class="fa-solid fa-ticket"></i>
                    <span>Hall Tickets</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.exams.marks*') ? 'active' : '' }}" href="{{ route('centre.exams.marks.index') }}">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Marks Entry</span>
                </a>

                <!-- Group 5: Academic Resources -->
                <div class="centre-nav-heading">
                    <i class="fa-solid fa-folder-open text-muted"></i>
                    <span>Resources & Certificates</span>
                </div>
                <a class="nav-link {{ request()->routeIs('centre.downloads.index') ? 'active' : '' }}" href="{{ route('centre.downloads.index') }}">
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                    <span>Study Materials</span>
                </a>
                <a class="nav-link" href="{{ route('study.pdf-library.index') }}" target="_blank">
                    <i class="fa-solid fa-file-pdf text-warning"></i>
                    <span>PDF Library (Drive)</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.downloads.student-certificates*') ? 'active' : '' }}" href="{{ route('centre.downloads.student-certificates') }}">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>Student Certificates</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.downloads.certificate') ? 'active' : '' }}" href="{{ route('centre.downloads.certificate') }}">
                    <i class="fa-solid fa-certificate"></i>
                    <span>Affiliation Certificate</span>
                </a>

                <!-- Group 6: Finance & Wallet -->
                <div class="centre-nav-heading">
                    <i class="fa-solid fa-indian-rupee-sign text-muted"></i>
                    <span>Finance & Accounts</span>
                </div>
                <a class="nav-link {{ request()->routeIs('centre.fees.index') && !request()->has('receipts') ? 'active' : '' }}" href="{{ route('centre.fees.index') }}">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Fee Collections</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.fees.create') ? 'active' : '' }}" href="{{ route('centre.fees.create') }}">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                    <span>Collect Student Fee</span>
                </a>
                <a class="nav-link {{ request()->fullUrlIs(route('centre.fees.index', ['tab' => 'receipts'])) ? 'active' : '' }}" href="{{ route('centre.fees.index', ['tab' => 'receipts']) }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    <span>Fee Receipts</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.fees.dues') ? 'active' : '' }}" href="{{ route('centre.fees.dues') }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Outstanding Dues</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.wallet.index') ? 'active' : '' }}" href="{{ route('centre.wallet.index') }}">
                    <i class="fa-solid fa-coins"></i>
                    <span>Coin Wallet &amp; Ledger</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.wallet.topup') ? 'active' : '' }}" href="{{ route('centre.wallet.topup') }}">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span>Request Coins (Cash)</span>
                </a>

                <!-- Group 7: Support & Operations -->
                <div class="centre-nav-heading">
                    <i class="fa-solid fa-headset text-muted"></i>
                    <span>Support & Desk</span>
                </div>
                <a class="nav-link {{ request()->routeIs('centre.support.index') ? 'active' : '' }}" href="{{ route('centre.support.index') }}">
                    <i class="fa-solid fa-ticket-simple"></i>
                    <span>Support Tickets</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.support.create') ? 'active' : '' }}" href="{{ route('centre.support.create') }}">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Create Ticket</span>
                </a>

                <!-- Group 8: Account & Centre Profile -->
                <div class="centre-nav-heading">
                    <i class="fa-solid fa-gear text-muted"></i>
                    <span>Settings & Account</span>
                </div>
                <a class="nav-link {{ request()->routeIs('centre.landing.*') ? 'active' : '' }}" href="{{ route('centre.landing.edit') }}">
                    <i class="fa-solid fa-paintbrush text-info"></i>
                    <span>My Landing Page</span>
                </a>
                <a class="nav-link {{ request()->routeIs('centre.profile.show') ? 'active' : '' }}" href="{{ route('centre.profile.show') }}">
                    <i class="fa-solid fa-building-user"></i>
                    <span>Centre Profile</span>
                </a>
                <a class="nav-link" href="{{ route('centre.profile.show') }}#passwordSection">
                    <i class="fa-solid fa-key"></i>
                    <span>Change Password</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="nav-link w-100 text-danger border-0 bg-transparent text-start">
                        <i class="fa-solid fa-right-from-bracket text-danger"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </nav>

            <!-- Sidebar Bottom Info -->
            <div class="centre-sidebar-footer">
                <div class="centre-sidebar-footer-text d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-white small fw-bold">BHARAT SKILLNOVA ERP</div>
                        <div class="text-white-50" style="font-size: 0.72rem;">Helpline: 9162384660</div>
                    </div>
                    <span class="badge bg-success-subtle text-success font-monospace">ONLINE</span>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="centre-content-wrapper">
            <!-- Flash Notifications -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="fa-solid fa-circle-check fs-5 text-success"></i>
                <div class="flex-grow-1 fw-medium">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation fs-5 text-danger"></i>
                <div class="flex-grow-1 fw-medium">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation fs-5 text-warning"></i>
                <div class="flex-grow-1 fw-medium">{{ session('warning') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(isset($errors) && $errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <div class="fw-bold mb-1"><i class="fa-solid fa-circle-xmark me-1"></i>Please correct the following errors:</div>
                <ul class="mb-0 small ps-3">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Fixed Mobile Bottom Navigation Bar (1-Thumb Thumbzone Access) -->
    <nav class="centre-mobile-bottom-bar">
        <a href="{{ route('centre.students.index') }}" class="bottom-nav-item {{ request()->routeIs('centre.students.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-graduate"></i>
            <span>Students</span>
        </a>
        <a href="{{ route('centre.attendance.index') }}" class="bottom-nav-item {{ request()->routeIs('centre.attendance.*') || request()->routeIs('centre.batches.*') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Attendance</span>
        </a>
        <a href="{{ route('centre.dashboard') }}" class="bottom-nav-item home-elevated {{ request()->routeIs('centre.dashboard') ? 'active' : '' }}" title="Dashboard Home">
            <i class="fa-solid fa-house"></i>
        </a>
        <a href="{{ route('centre.fees.index') }}" class="bottom-nav-item {{ request()->routeIs('centre.fees.*') ? 'active' : '' }}">
            <i class="fa-solid fa-receipt"></i>
            <span>Fees</span>
        </a>
        <button type="button" class="bottom-nav-item border-0 bg-transparent" id="centreMobileBottomMenuTrigger" aria-label="Open Full Menu">
            <i class="fa-solid fa-bars-staggered"></i>
            <span>Menu</span>
        </button>
    </nav>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Franchise Panel Interactive JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('centreSidebar');
            const toggleBtn = document.getElementById('centreSidebarToggle');
            const closeBtn = document.getElementById('centreSidebarCloseBtn');
            const backdrop = document.getElementById('centreSidebarBackdrop');
            const bottomMenuTrigger = document.getElementById('centreMobileBottomMenuTrigger');

            // Restore desktop collapsed state from localStorage
            if (window.innerWidth >= 992) {
                if (localStorage.getItem('centre_sidebar_collapsed') === 'true') {
                    document.body.classList.add('sidebar-collapsed');
                }
            }

            function openMobileSidebar() {
                sidebar.classList.add('show');
                backdrop.classList.add('show');
                document.body.classList.add('centre-sidebar-open');
            }

            function closeMobileSidebar() {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
                document.body.classList.remove('centre-sidebar-open');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    if (window.innerWidth >= 992) {
                        // Desktop collapsible toggle
                        document.body.classList.toggle('sidebar-collapsed');
                        const isCollapsed = document.body.classList.contains('sidebar-collapsed');
                        localStorage.setItem('centre_sidebar_collapsed', isCollapsed ? 'true' : 'false');
                    } else {
                        // Mobile slide-out toggle
                        if (sidebar.classList.contains('show')) {
                            closeMobileSidebar();
                        } else {
                            openMobileSidebar();
                        }
                    }
                });
            }

            if (bottomMenuTrigger) {
                bottomMenuTrigger.addEventListener('click', function () {
                    openMobileSidebar();
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', closeMobileSidebar);
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeMobileSidebar);
            }

            // Auto-close mobile drawer when any link is tapped
            sidebar.querySelectorAll('.centre-sidebar-nav a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        closeMobileSidebar();
                    }
                });
            });

            // Close on escape key
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                    closeMobileSidebar();
                }
            });

            // Auto-detect overflowing tables on mobile and insert swipe hint
            function checkCentreTableScrollHints() {
                if (window.innerWidth < 992) {
                    document.querySelectorAll('.table-responsive').forEach(function (el) {
                        const prevText = el.previousElementSibling?.textContent || '';
                        if (el.scrollWidth > el.clientWidth && !el.previousElementSibling?.classList.contains('table-scroll-hint') && !prevText.includes('Scroll horizontally') && !prevText.includes('Swipe table')) {
                            const hint = document.createElement('div');
                            hint.className = 'table-scroll-hint d-lg-none';
                            hint.innerHTML = '<i class="fa-solid fa-arrows-left-right me-1 text-primary"></i> Swipe table horizontally';
                            el.parentNode.insertBefore(hint, el);
                        }
                    });
                }
            }
            checkCentreTableScrollHints();
            window.addEventListener('resize', checkCentreTableScrollHints);

            // Light / Dark Mode Toggle (synced across all panels)
            const savedMode = localStorage.getItem('bsn_admin_mode') || 'light';
            document.documentElement.setAttribute('data-mode', savedMode);
            const centreModeToggle = document.getElementById('centreModeToggle');
            if (centreModeToggle) {
                centreModeToggle.addEventListener('click', function () {
                    const next = document.documentElement.getAttribute('data-mode') === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-mode', next);
                    localStorage.setItem('bsn_admin_mode', next);
                });
            }

            // Auto-dismiss alert notifications after 5 seconds
            setTimeout(function () {
                document.querySelectorAll('.alert.alert-dismissible:not(.alert-important)').forEach(function (alert) {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    if (bsAlert) bsAlert.close();
                });
            }, 5000);
        });
    </script>
    @stack('scripts')
</body>
</html>
