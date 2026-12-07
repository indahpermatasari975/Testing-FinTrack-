<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Beranda') - FinTrack</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ========================================
           PENGATURAN DASAR FINTRACK
        ======================================== */

        :root {
            --navy: #0b2637;
            --navy2: #123d50;
            --green: #08a879;
            --soft: #f3f7fb;
            --ink: #132d48;
            --muted: #71839a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--soft);
            color: var(--ink);
            font-family: Inter, system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 14px;
        }

        /* ========================================
           SIDEBAR
        ======================================== */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: clamp(116px, 16vw, 245px);
            background: linear-gradient(170deg, var(--navy), #071d2d);
            padding: 25px 17px;
            color: white;
            z-index: 10;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 21px;
            font-weight: 750;
            letter-spacing: -.5px;
            padding: 4px 12px 32px;
        }

        .brand-mark {
            display: inline-flex;
            width: 31px;
            height: 31px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #08aa7b;
            margin-right: 9px;
            color: #fff;
        }

        .nav-title {
            font-size: 10px;
            color: #7493a3;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 12px 10px;
            margin-top: 12px;
        }

        .side-link {
            display: flex;
            gap: 13px;
            align-items: center;
            text-decoration: none;
            color: #b7c9d2;
            padding: 12px 13px;
            border-radius: 9px;
            margin: 2px 0;
            font-weight: 550;
            transition: .15s;
        }

        .side-link:hover {
            background: #ffffff12;
            color: white;
        }

        .side-link.active {
            background: #078c6a;
            color: white;
            box-shadow: 0 5px 15px #006b5140;
        }

        .side-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .side-bottom {
            margin-top: auto;
            border-top: 1px solid #ffffff1a;
            padding-top: 16px;
        }

        /* ========================================
           MAIN DAN NAVBAR
        ======================================== */

        .main {
            margin-left: clamp(116px, 16vw, 245px);
            min-height: 100vh;
        }

        .topbar {
            height: 35px;
            background: white;
            border-bottom: 1px solid #e8edf3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 14px;
        }

        .topbar-title {
            font-weight: 650;
            color: #30465d;
        }

        .user-pill {
            border: 1px solid #e4eaf0;
            border-radius: 30px;
            padding: 7px 12px;
            color: #4c6074;
            font-size: 12px;
        }

        .menu-toggle {
            display: block;
            border: 0;
            background: none;
            color: #254359;
            font-size: 17px;
            padding: 2px 6px;
        }

        .admin-avatar {
            width: 21px;
            height: 21px;
            border: 1px solid #b8c8d7;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #54718a;
            font-size: 12px;
        }

        .admin-dropdown {
            border: 1px solid #e4eaf0;
            border-radius: 20px;
            background: white;
            padding: 4px 10px;
            color: #263d56;
            font-size: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-menu {
            min-width: 155px;
            padding: 8px;
            border: 1px solid #e7edf3;
            border-radius: 9px;
            box-shadow: 0 8px 25px #17354a14;
        }

        .admin-menu-user {
            font-size: 11px;
            color: #77889a;
            padding: 6px 9px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ========================================
           KONTEN HALAMAN
        ======================================== */

        .page {
            max-width: 1500px;
            margin: 0 auto;
            padding: 16px 14px 30px;
        }

        .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .page-head h1 {
            font-size: 25px;
            font-weight: 750;
            letter-spacing: -.7px;
            margin: 0 0 5px;
        }

        .page-head p {
            margin: 0;
            color: var(--muted);
        }

        .card-soft {
            background: #fff;
            border: 1px solid #e7edf3;
            border-radius: 14px;
            box-shadow: 0 5px 18px #203a5108;
        }

        .stat-card {
            padding: 20px 21px;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .stat-label {
            color: #74849a;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-number {
            font-size: 25px;
            font-weight: 760;
            letter-spacing: -.8px;
            margin-top: 9px;
        }

        .stat-foot {
            font-size: 11px;
            color: #7c8b9c;
            margin-top: 5px;
        }

        .stat-icon {
            position: absolute;
            right: 19px;
            top: 18px;
            width: 41px;
            height: 41px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .icon-green {
            background: #e5f8f1;
            color: #08a879;
        }

        .icon-red {
            background: #fff0ee;
            color: #ed7565;
        }

        .icon-blue {
            background: #eaf1ff;
            color: #5d82df;
        }

        .section-card {
            padding: 21px 22px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        .section-subtitle {
            font-size: 12px;
            color: #8290a1;
            margin-top: 4px;
        }

        /* ========================================
           TABEL UMUM
        ======================================== */

        .table {
            --bs-table-bg: transparent;
            margin: 0;
        }

        .table thead th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #8794a4;
            font-weight: 650;
            border-bottom: 1px solid #e9eef3;
            padding: 12px 13px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 13px;
            border-color: #f0f3f6;
            vertical-align: middle;
            color: #40556c;
        }

        .table tbody tr:last-child td {
            border-bottom: 0;
        }

        .table-hover tbody tr:hover {
            background: #f8fbfd;
        }

        .badge-soft {
            background: #e8f8f2;
            color: #078b66;
        }

        .badge-red {
            background: #fff0ee;
            color: #c75b4f;
        }

        .btn-primary {
            --bs-btn-bg: #078f6d;
            --bs-btn-border-color: #078f6d;
            --bs-btn-hover-bg: #067859;
            --bs-btn-hover-border-color: #067859;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-outline-secondary {
            border-color: #dce4eb;
            color: #53677d;
            border-radius: 8px;
        }

        /* ========================================
           GRAFIK
        ======================================== */

        .chart {
            height: 220px;
            display: flex;
            align-items: flex-end;
            gap: 25px;
            padding: 15px 10px 0;
            border-bottom: 1px solid #ebf0f4;
        }

        .month-bars {
            flex: 1;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 9px;
            height: 100%;
            position: relative;
        }

        .bar {
            width: min(25%, 45px);
            border-radius: 6px 6px 0 0;
            min-height: 3px;
            background: linear-gradient(180deg, #37c99d, #08a879);
        }

        .bar.expense {
            background: linear-gradient(180deg, #ffbe62, #f2a13b);
        }

        .month-name {
            position: absolute;
            bottom: -25px;
            font-size: 11px;
            color: #7c8b9a;
            white-space: nowrap;
        }

        .legend {
            font-size: 11px;
            color: #65788d;
        }

        .legend span {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin: 0 5px 0 12px;
            background: #08a879;
        }

        .legend span.orange {
            background: #f2a13b;
        }

        /* ========================================
           DASHBOARD
        ======================================== */

        .dashboard-page {
            padding-top: 1px;
        }

        .dashboard-heading {
            margin: 0 0 12px;
        }

        .dashboard-heading h1 {
            font-size: 17px;
            font-weight: 750;
            letter-spacing: -.35px;
            margin: 0 0 2px;
        }

        .dashboard-heading p {
            font-size: 10px;
            color: var(--muted);
            margin: 0;
        }

        .dashboard-stats {
            --bs-gutter-x: 9px;
            --bs-gutter-y: 9px;
            margin: 0 0 9px;
        }

        .dashboard-stats > [class*="col-"] {
            padding-top: 0;
        }

        .dashboard-page .stat-card {
            min-height: 64px;
            padding: 9px 11px;
            border-radius: 9px;
            box-shadow: 0 3px 11px #203a5108;
        }

        .dashboard-page .stat-label {
            font-size: 9px;
            font-weight: 550;
            color: #50657a;
        }

        .dashboard-page .stat-number {
            font-size: 16px;
            line-height: 1.05;
            letter-spacing: -.25px;
            margin-top: 3px;
        }

        .dashboard-page .stat-foot {
            font-size: 8px;
            color: #07986e;
            margin-top: 3px;
        }

        .dashboard-page .stat-icon {
            right: 10px;
            top: 10px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 14px;
        }

        .dashboard-page .stat-icon svg {
            width: 18px;
            height: 18px;
        }

        .dashboard-panels {
            --bs-gutter-x: 9px;
            --bs-gutter-y: 9px;
        }

        .dashboard-panel {
            padding: 10px 11px;
            border-radius: 9px;
            box-shadow: 0 3px 11px #203a5108;
        }

        .panel-heading {
            height: 21px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 7px;
            white-space: nowrap;
        }

        .dashboard-panel .section-title {
            font-size: 10px;
            font-weight: 700;
        }

        .dashboard-panel .panel-symbol {
            font-size: 12px;
            margin-right: 3px;
        }

        .dashboard-panel .legend {
            font-size: 7px;
        }

        .dashboard-panel .legend span {
            width: 6px;
            height: 6px;
            margin-left: 5px;
            margin-right: 2px;
        }

        .dashboard-panel .see-all {
            font-size: 8px;
            text-decoration: none;
            color: #4188ff;
            white-space: nowrap;
        }

        .finance-chart {
            height: 123px;
            display: grid;
            grid-template-columns: 21px minmax(0, 1fr);
            gap: 2px;
            padding-top: 3px;
        }

        .chart-scale {
            height: 101px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 0 1px 0 0;
            color: #4d6174;
            font-size: 7px;
            line-height: 1;
        }

        .chart-main {
            height: 118px;
            display: flex;
            align-items: stretch;
            position: relative;
            min-width: 0;
        }

        .chart-guides {
            position: absolute;
            inset: 0 0 17px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 0;
        }

        .chart-guides i {
            display: block;
            border-top: 1px solid #edf1f4;
        }

        .chart-month {
            position: relative;
            z-index: 1;
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
        }

        .chart-bars {
            height: 101px;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 4px;
        }

        .bar-column {
            position: relative;
            height: 100%;
            width: 25%;
            max-width: 25px;
            display: flex;
            align-items: flex-end;
        }

        .bar {
            width: 100%;
            min-height: 2px;
            border-radius: 4px 4px 0 0;
        }

        .income-bar {
            background: linear-gradient(180deg, #31c895, #14b886);
        }

        .expense-bar {
            background: linear-gradient(180deg, #ffb64f, #f3a02e);
        }

        .bar-value {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-size: 7px;
            line-height: 1;
            color: #40566b;
            white-space: nowrap;
        }

        .month-name {
            position: static;
            height: 17px;
            padding-top: 4px;
            font-size: 8px;
            color: #263d56;
            white-space: nowrap;
        }

        .chart-empty {
            position: absolute;
            inset: 20px 0 0;
        }

        .dashboard-table {
            table-layout: fixed;
        }

        .dashboard-table thead th {
            font-size: 7px;
            letter-spacing: 0;
            padding: 6px 4px;
        }

        .dashboard-table tbody td {
            font-size: 7px;
            padding: 7px 4px;
            color: #263d56;
            line-height: 1.2;
        }

        .dashboard-table th:nth-child(1) {
            width: 19%;
        }

        .dashboard-table th:nth-child(2) {
            width: 13%;
        }

        .dashboard-table th:nth-child(3) {
            width: 35%;
        }

        .dashboard-table th:nth-child(4) {
            width: 33%;
        }

        .dashboard-table .description-cell {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 100px;
        }

        /* ========================================
           SIDEBAR COLLAPSED
        ======================================== */

        body.sidebar-collapsed .sidebar {
            width: 75px;
            padding: 20px 10px;
        }

        body.sidebar-collapsed .sidebar .brand {
            padding: 5px 11px 30px;
        }

        body.sidebar-collapsed .sidebar .brand-name,
        body.sidebar-collapsed .sidebar .side-text {
            display: none;
        }

        body.sidebar-collapsed .sidebar .side-link {
            justify-content: center;
            padding: 12px 8px;
        }

        body.sidebar-collapsed .main {
            margin-left: 75px;
        }

        /* ========================================
           FORM UMUM
        ======================================== */

        .form-card {
            max-width: 720px;
            padding: 26px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 650;
            color: #3a5067;
        }

        .form-control,
        .form-select {
            border-color: #dfe7ee;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4bc5a0;
            box-shadow: 0 0 0 .2rem #08a8791a;
        }

        .alert {
            border: 0;
            border-radius: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 42px;
            color: #8996a5;
        }

        .pagination {
            margin: 0;
        }

        .page-link {
            color: #078f6d;
        }

        .mobile-menu {
            display: none;
        }

        /* ========================================
           LAPORAN PROFIT / LOSS
        ======================================== */

        .report-grid {
            display: grid;
            grid-template-columns: minmax(220px, .82fr) minmax(0, 2.18fr);
            gap: 15px;
        }

        .report-visual {
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-height: 390px;
            background: linear-gradient(160deg, #fff, #f1fbf8);
        }

        .report-visual svg {
            width: min(100%, 210px);
            margin-bottom: 14px;
        }

        .report-visual h2 {
            font-size: 19px;
            font-weight: 750;
            line-height: 1.35;
            margin: 0 0 9px;
        }

        .report-visual p {
            font-size: 12px;
            color: #708197;
            line-height: 1.65;
            margin: 0;
            max-width: 220px;
        }

        .report-table-card {
            padding: 20px 21px;
            min-width: 0;
        }

        .report-table-card .table thead th,
        .report-table-card .table tbody td {
            padding: 10px 11px;
        }

        .report-filter {
            display: flex;
            justify-content: flex-end;
            align-items: end;
            gap: 8px;
            margin-bottom: 14px;
        }

        .report-filter label {
            font-size: 11px;
            color: #78899a;
            display: block;
            margin-bottom: 4px;
        }

        .report-filter input {
            max-width: 155px;
        }

        .report-filter button {
            white-space: nowrap;
        }

        /* ========================================
           MASTER KATEGORI - HEADER
        ======================================== */

        .category-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 25px 28px;
            margin-bottom: 20px;
            border-radius: 16px;
            background: linear-gradient(115deg, #ffffff 45%, #e5f8f1);
            border: 1px solid #e5eee9;
            position: relative;
            overflow: hidden;
        }

        .category-hero::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: #08a8790c;
            right: -50px;
            top: -100px;
        }

        .category-hero-content {
            display: flex;
            align-items: center;
            gap: 17px;
            position: relative;
            z-index: 1;
        }

        .category-icon-large {
            width: 57px;
            height: 57px;
            border-radius: 15px;
            background: #e3f7ef;
            color: #07966f;
            display: grid;
            place-items: center;
            font-size: 25px;
            flex-shrink: 0;
        }

        .category-eyebrow {
            display: block;
            color: #07966f;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: 1.3px;
            margin-bottom: 5px;
        }

        .category-hero h1 {
            font-size: 25px;
            font-weight: 760;
            letter-spacing: -.6px;
            margin: 0 0 5px;
            color: #132d48;
        }

        .category-hero p {
            font-size: 13px;
            color: #71839a;
            margin: 0;
        }

        .btn-category-add {
            background: #078f6d;
            color: white;
            border: 1px solid #078f6d;
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            white-space: nowrap;
            position: relative;
            z-index: 1;
        }

        .btn-category-add:hover {
            background: #06785c;
            border-color: #06785c;
            color: white;
        }

        /* ========================================
           MASTER KATEGORI - KARTU RINGKASAN
        ======================================== */

        .category-stat-row {
            margin-bottom: 20px;
        }

        .category-stat-card {
            position: relative;
            overflow: hidden;
            min-height: 137px;
            padding: 20px 21px;
            border-radius: 14px;
            background: white;
            border: 1px solid #e8eef2;
            box-shadow: 0 5px 18px #203a5108;
            transition: .2s ease;
        }

        .category-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px #203a5112;
        }

        .category-stat-label {
            font-size: 12px;
            color: #71839a;
            font-weight: 600;
        }

        .category-stat-number {
            font-size: 29px;
            font-weight: 760;
            color: #17344e;
            margin-top: 8px;
            line-height: 1.1;
        }

        .category-stat-description {
            font-size: 11px;
            color: #8a99a9;
            margin-top: 6px;
        }

        .category-stat-icon {
            position: absolute;
            top: 19px;
            right: 20px;
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .stat-total .category-stat-icon {
            background: #eaf1ff;
            color: #5d82df;
        }

        .stat-income .category-stat-icon {
            background: #e5f8f1;
            color: #07966f;
        }

        .stat-expense .category-stat-icon {
            background: #fff0ee;
            color: #e87565;
        }

        /* ========================================
           MASTER KATEGORI - TABEL
        ======================================== */

        .category-table-card {
            padding: 20px 21px 0;
            overflow: hidden;
            border-radius: 15px;
            background: white;
            border: 1px solid #e7edf3;
            box-shadow: 0 5px 18px #203a5108;
        }

        .category-table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 17px;
        }

        .category-table-heading h5 {
            font-size: 15px;
            font-weight: 750;
            margin: 0 0 5px;
            color: #17344e;
        }

        .category-table-heading p {
            font-size: 11px;
            color: #8290a1;
            margin: 0;
        }

        .category-search {
            width: 240px;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 12px;
            border: 1px solid #e1e9ef;
            border-radius: 9px;
            background: #fbfcfd;
            color: #8290a1;
        }

        .category-search:focus-within {
            border-color: #42b995;
            box-shadow: 0 0 0 3px #08a87912;
        }

        .category-search input {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: #334a61;
            font-size: 12px;
        }

        .category-table {
            min-width: 690px;
            margin-bottom: 0;
        }

        .category-table thead th {
            background: #f6f9fb;
            color: #71839a;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .5px;
            text-transform: uppercase;
            padding: 14px 13px;
            border-bottom: 1px solid #e9eef3;
        }

        .category-table tbody td {
            padding: 14px 13px;
            border-color: #edf1f4;
            vertical-align: middle;
            font-size: 12px;
            color: #40556c;
        }

        .category-row {
            transition: background .15s ease;
        }

        .category-row:hover {
            background: #f7fbf9;
        }

        .category-name-cell {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .category-row-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: grid;
            place-items: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .row-income {
            background: #e8f8f2;
            color: #078b66;
        }

        .row-expense {
            background: #fff0ee;
            color: #d66b5d;
        }

        .category-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 20px;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: 700;
        }

        .income-badge {
            background: #e8f8f2;
            color: #078b66;
        }

        .expense-badge {
            background: #fff0ee;
            color: #c75b4f;
        }

        .account-count {
            color: #60758a;
            font-size: 12px;
        }

        .category-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
        }

        .category-actions form {
            margin: 0;
        }

        .btn-edit-category,
        .btn-delete-category {
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            white-space: nowrap;
        }

        .btn-edit-category {
            color: #536c83;
            border: 1px solid #dce5ed;
            background: white;
        }

        .btn-edit-category:hover {
            color: #078f6d;
            border-color: #078f6d;
            background: #f0faf6;
        }

        .btn-delete-category {
            color: #df6257;
            border: 1px solid #f1d3d0;
            background: white;
        }

        .btn-delete-category:hover {
            color: white;
            border-color: #dc6257;
            background: #dc6257;
        }

        /* ========================================
           MASTER KATEGORI - KOSONG DAN FOOTER
        ======================================== */

        .category-empty {
            padding: 42px 15px;
            text-align: center;
        }

        .category-empty-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 13px;
            border-radius: 17px;
            display: grid;
            place-items: center;
            font-size: 25px;
            color: #07966f;
            background: #e8f8f2;
        }

        .category-empty h6 {
            font-size: 14px;
            font-weight: 750;
            color: #263d56;
        }

        .category-empty p,
        .category-no-result {
            font-size: 12px;
            color: #8795a5;
        }

        .category-table-footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 2px;
            margin-top: 5px;
            border-top: 1px solid #edf1f4;
            color: #8a98a8;
            font-size: 10px;
        }

        /* ========================================
           TAMPILAN RESPONSIF
        ======================================== */

        @media(max-width: 900px) {
            .report-grid {
                grid-template-columns: 1fr;
            }

            .report-visual {
                min-height: 230px;
            }

            .report-visual svg {
                width: 145px;
                margin-bottom: 7px;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                position: relative;
                width: auto;
                height: auto;
                display: flex;
                flex-direction: row;
                align-items: center;
                padding: 9px 14px;
            }

            .brand {
                padding: 0;
                margin-right: auto;
            }

            .brand-name {
                display: inline;
            }

            .sidebar nav,
            .nav-title,
            .side-bottom {
                display: none;
            }

            .sidebar.mobile-open nav {
                display: block;
                position: absolute;
                z-index: 12;
                top: 57px;
                left: 0;
                right: 0;
                background: var(--navy);
                padding: 12px 14px 16px;
                box-shadow: 0 10px 20px #00182438;
            }

            .sidebar.mobile-open .nav-title,
            .sidebar.mobile-open .side-text {
                display: block;
            }

            .sidebar.mobile-open .side-link {
                justify-content: flex-start;
            }

            .main {
                margin: 0;
            }

            .topbar {
                height: 35px;
                padding: 0 12px;
            }

            .page {
                padding: 20px 14px;
            }

            .page:has(.dashboard-page) {
                padding: 12px 14px 25px;
            }

            .page-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-head h1 {
                font-size: 22px;
            }

            .stat-number {
                font-size: 21px;
            }

            .chart {
                gap: 8px;
            }

            .section-card {
                padding: 16px 14px;
            }

            .table thead th,
            .table tbody td {
                padding: 10px 9px;
            }

            .report-visual {
                min-height: 210px;
            }

            .report-table-card {
                padding: 15px 12px;
            }

            .report-filter {
                justify-content: flex-start;
            }

            .dashboard-heading {
                margin-bottom: 9px;
            }

            .dashboard-page .stat-card {
                min-height: 72px;
            }

            .dashboard-page .stat-number {
                font-size: 15px;
            }

            .dashboard-panels > .col-12 {
                width: 100%;
            }

            .dashboard-panel {
                min-height: 170px;
            }

            /* Master Kategori Mobile */

            .category-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px 17px;
            }

            .category-hero-content {
                align-items: flex-start;
            }

            .category-hero h1 {
                font-size: 21px;
            }

            .category-table-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .category-search {
                width: 100%;
            }

            .category-stat-card {
                min-height: 120px;
            }

            .category-table-card {
                padding: 16px 12px 0;
            }

            .category-table-footer {
                flex-direction: column;
            }
        }

        /* ========================================
           DASHBOARD - UKURAN LAYAR BESAR
        ======================================== */

        body.dashboard-layout .sidebar {
            width: 230px;
            padding: 20px 13px;
        }

        body.dashboard-layout .main {
            margin-left: 230px;
        }

        body.dashboard-layout .brand {
            font-size: 19px;
            padding: 4px 10px 27px;
        }

        body.dashboard-layout .nav-title {
            margin-top: 8px;
            padding-bottom: 8px;
        }

        body.dashboard-layout .side-link {
            gap: 10px;
            padding: 10px 11px;
            font-size: 14px;
            border-radius: 8px;
        }

        body.dashboard-layout .side-icon {
            font-size: 15px;
            width: 19px;
        }

        body.dashboard-layout .page {
            max-width: none;
            padding: 22px 22px 32px;
        }

        body.dashboard-layout .page footer {
            display: none;
        }

        body.dashboard-layout .dashboard-heading {
            margin-bottom: 18px;
        }

        body.dashboard-layout .dashboard-heading h1 {
            font-size: 23px;
            letter-spacing: -.5px;
        }

        body.dashboard-layout .dashboard-heading p {
            font-size: 13px;
        }

        body.dashboard-layout .dashboard-stats {
            --bs-gutter-x: 14px;
            --bs-gutter-y: 14px;
            margin-bottom: 14px;
        }

        body.dashboard-layout .dashboard-page .stat-card {
            min-height: 94px;
            padding: 14px 16px;
            border-radius: 12px;
        }

        body.dashboard-layout .dashboard-page .stat-label {
            font-size: 12px;
        }

        body.dashboard-layout .dashboard-page .stat-number {
            font-size: 22px;
            margin-top: 5px;
        }

        body.dashboard-layout .dashboard-page .stat-foot {
            font-size: 10px;
            margin-top: 5px;
        }

        body.dashboard-layout .dashboard-page .stat-icon {
            right: 14px;
            top: 14px;
            width: 39px;
            height: 39px;
            font-size: 17px;
        }

        body.dashboard-layout .dashboard-page .stat-icon svg {
            width: 21px;
            height: 21px;
        }

        body.dashboard-layout .dashboard-panels {
            --bs-gutter-x: 14px;
            --bs-gutter-y: 14px;
        }

        body.dashboard-layout .dashboard-panel {
            min-height: 315px;
            padding: 15px 16px;
            border-radius: 12px;
        }

        body.dashboard-layout .panel-heading {
            height: 28px;
            gap: 9px;
        }

        body.dashboard-layout .dashboard-panel .section-title {
            font-size: 13px;
        }

        body.dashboard-layout .dashboard-panel .panel-symbol {
            display: inline-flex;
            align-items: center;
            margin-right: 4px;
        }

        body.dashboard-layout .dashboard-panel .legend {
            font-size: 10px;
        }

        body.dashboard-layout .dashboard-panel .legend span {
            width: 8px;
            height: 8px;
            margin-left: 8px;
            margin-right: 4px;
        }

        body.dashboard-layout .dashboard-panel .see-all {
            font-size: 10px;
        }

        body.dashboard-layout .finance-chart {
            height: 245px;
            grid-template-columns: 32px minmax(0, 1fr);
            gap: 5px;
            padding-top: 8px;
        }

        body.dashboard-layout .chart-scale {
            height: 205px;
            font-size: 10px;
        }

        body.dashboard-layout .chart-main {
            height: 235px;
        }

        body.dashboard-layout .chart-guides {
            inset: 0 0 22px;
        }

        body.dashboard-layout .chart-bars {
            height: 205px;
            gap: 7px;
        }

        body.dashboard-layout .bar-column {
            max-width: 38px;
        }

        body.dashboard-layout .bar {
            border-radius: 5px 5px 0 0;
        }

        body.dashboard-layout .bar-value {
            font-size: 10px;
        }

        body.dashboard-layout .month-name {
            height: 22px;
            padding-top: 6px;
            font-size: 10px;
        }

        body.dashboard-layout .dashboard-table thead th {
            font-size: 10px;
            padding: 9px 7px;
        }

        body.dashboard-layout .dashboard-table tbody td {
            font-size: 10px;
            padding: 11px 7px;
        }

        body.dashboard-layout .dashboard-table .description-cell {
            max-width: 220px;
        }

        body.dashboard-layout.sidebar-collapsed .sidebar {
            width: 75px;
            padding: 20px 10px;
        }

        body.dashboard-layout.sidebar-collapsed .main {
            margin-left: 75px;
        }

        @media(max-width: 900px) {
            body.dashboard-layout .dashboard-panels > .col-6 {
                width: 100%;
            }

            body.dashboard-layout .dashboard-panel {
                min-height: 285px;
            }
        }

        @media(max-width: 600px) {
            body.dashboard-layout .sidebar {
                position: relative;
                width: auto;
                padding: 9px 14px;
            }

            body.dashboard-layout .main {
                margin-left: 0;
            }

            body.dashboard-layout .page {
                padding: 16px 12px 24px;
            }

            body.dashboard-layout .dashboard-page .stat-card {
                min-height: 78px;
            }

            body.dashboard-layout .dashboard-page .stat-number {
                font-size: 17px;
            }

            body.dashboard-layout .dashboard-panels > .col-6 {
                width: 100%;
            }

            body.dashboard-layout .dashboard-panel {
                min-height: 265px;
                padding: 12px 10px;
            }

            body.dashboard-layout .dashboard-panel .section-title {
                font-size: 11px;
            }

            body.dashboard-layout .dashboard-panel .legend {
                font-size: 8px;
            }

            body.dashboard-layout .finance-chart {
                height: 220px;
                grid-template-columns: 27px minmax(0, 1fr);
            }

            body.dashboard-layout .chart-scale {
                height: 180px;
                font-size: 8px;
            }

            body.dashboard-layout .chart-main {
                height: 210px;
            }

            body.dashboard-layout .chart-bars {
                height: 180px;
            }

            body.dashboard-layout .dashboard-table tbody td {
                font-size: 8px;
                padding: 8px 4px;
            }
        }

        /* ========================================
           CRUD UMUM
        ======================================== */

        body.crud-layout .page {
            max-width: 1440px;
            padding: 22px 24px 38px;
        }

        body.crud-layout .crud-head {
            align-items: center;
            gap: 18px;
            margin-bottom: 18px;
        }

        body.crud-layout .crud-head h1 {
            font-size: 23px;
            letter-spacing: -.45px;
            margin-bottom: 4px;
        }

        body.crud-layout .crud-head p {
            font-size: 13px;
            color: #71839a;
        }

        body.crud-layout .crud-head .btn {
            font-size: 13px;
            padding: 9px 14px;
        }

        body.crud-layout .crud-list-card {
            padding: 7px 14px;
            border-radius: 13px;
        }

        body.crud-layout .crud-table {
            min-width: 680px;
        }

        body.crud-layout .crud-table thead th {
            background: #f7fafc;
            color: #687d91;
            font-size: 10px;
            letter-spacing: .35px;
            padding: 12px 12px;
            border-bottom-color: #e7edf3;
        }

        body.crud-layout .crud-table tbody td {
            font-size: 13px;
            padding: 11px 12px;
            color: #334a61;
        }

        body.crud-layout .crud-table tbody tr:hover {
            background: #f8fbfd;
        }

        body.crud-layout .crud-table .badge.text-bg-light {
            background: #f0f4f7 !important;
            color: #344a60 !important;
            font-size: 11px;
            padding: 6px 8px;
        }

        body.crud-layout .crud-table .btn-sm {
            font-size: 11px;
            padding: 5px 9px;
            border-radius: 7px;
        }

        body.crud-layout .crud-table form {
            margin: 0;
        }

        body.crud-layout .crud-form-card {
            max-width: 780px;
            padding: 23px 25px;
            border-radius: 14px;
        }

        body.crud-layout .crud-form-card .form-label {
            font-size: 12px;
            margin-bottom: 6px;
        }

        body.crud-layout .crud-form-card .form-control,
        body.crud-layout .crud-form-card .form-select {
            min-height: 42px;
            padding: 9px 11px;
            font-size: 13px;
        }

        body.crud-layout .crud-form-card .btn {
            font-size: 13px;
            padding: 9px 15px;
        }

        body.crud-layout .crud-form-card .mb-3 {
            margin-bottom: 0 !important;
        }

        body.crud-layout .crud-form-card .mb-4 {
            margin-bottom: 20px !important;
        }

        @media(max-width: 700px) {
            body.crud-layout .page {
                padding: 17px 12px 28px;
            }

            body.crud-layout .crud-head {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 14px;
            }

            body.crud-layout .crud-head h1 {
                font-size: 21px;
            }

            body.crud-layout .crud-head .btn {
                align-self: flex-start;
            }

            body.crud-layout .crud-list-card {
                padding: 5px 8px;
            }

            body.crud-layout .crud-table thead th,
            body.crud-layout .crud-table tbody td {
                padding: 9px 8px;
            }

            body.crud-layout .crud-form-card {
                padding: 18px 15px;
            }
        }


        /* Tampilan utama FinTrack */
        body{background:radial-gradient(circle at 94% 3%,#e6f6f0 0,transparent 320px),#f4f7fb;line-height:1.55}
        .sidebar{width:248px;padding:25px 16px;box-shadow:8px 0 28px #102a3a12}
        .main{margin-left:248px}
        .brand{padding-bottom:34px}.brand-mark{box-shadow:0 5px 14px #08aa7b45}
        .side-link{min-height:43px;gap:11px;padding:10px 12px;border-radius:10px;font-size:13px}
        .side-link.active{background:linear-gradient(105deg,#07966f,#08a879);box-shadow:0 7px 18px #006b5130}
        .topbar{position:sticky;top:0;z-index:8;height:58px;padding:0 25px;box-shadow:0 2px 10px #17354a08}
        .menu-toggle{width:36px;height:36px;border-radius:9px;transition:background .18s ease}.menu-toggle:hover{background:#f0f5f7}
        .admin-avatar{width:31px;height:31px;background:#f0faf6;border-color:#d7eee5;color:#078f6d}
        .admin-dropdown{min-height:34px;padding:5px 11px;border-radius:9px;font-size:12px}
        .page{max-width:1600px;padding:30px 32px 48px}.page-head{margin-bottom:22px}.page-head h1{font-size:27px;letter-spacing:-.75px}.page-head p{font-size:14px}
        .card-soft{border-color:#e5ebf1;border-radius:16px;box-shadow:0 8px 24px #213b5009}
        .btn{transition:transform .16s ease,box-shadow .16s ease,background-color .16s ease}.btn-primary{box-shadow:0 5px 12px #078f6d20}.btn-primary:hover{transform:translateY(-1px);box-shadow:0 7px 16px #078f6d2b}
        .form-control,.form-select{min-height:43px;border-color:#dfe7ee;background-color:#fff;transition:border-color .18s ease,box-shadow .18s ease}.form-control:focus,.form-select:focus{border-color:#43b995;box-shadow:0 0 0 .22rem #08a87918}
        .table tbody tr{transition:background-color .15s ease}.report-grid{gap:18px}.report-visual,.report-table-card{border:1px solid #e5ebf1;border-radius:16px;box-shadow:0 8px 24px #213b5009}.report-visual{background:linear-gradient(155deg,#fff 42%,#effaf6)}.report-table-card{background:#fff}
        body.crud-layout .page{max-width:1520px;padding:30px 32px 46px}body.crud-layout .crud-head h1{font-size:27px}
        body.crud-layout .crud-list-card,body.crud-layout .crud-form-card{border-color:#e5ebf1;border-radius:16px;box-shadow:0 8px 24px #213b5009}
        body.crud-layout .crud-form-card{max-width:850px;padding:28px}body.crud-layout .crud-form-card .mb-3{margin-bottom:0!important}
        .resource-hero{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:24px 27px;margin-bottom:19px;border:1px solid #e4eee9;border-radius:16px;background:linear-gradient(115deg,#fff 48%,#eaf8f3);box-shadow:0 7px 20px #213b5007}
        .resource-hero-content{display:flex;align-items:center;gap:16px}.resource-icon{display:grid;width:54px;height:54px;flex:0 0 54px;place-items:center;border-radius:15px;font-size:22px}.resource-icon-blue{background:#edf2ff;color:#5d82df}.resource-icon-green{background:#e5f8f1;color:#078f6d}
        .resource-eyebrow{display:block;margin-bottom:4px;color:#078f6d;font-size:10px;font-weight:750;letter-spacing:1.25px}.resource-hero h1{margin:0 0 4px;color:#132d48;font-size:24px;font-weight:760;letter-spacing:-.55px}.resource-hero p{margin:0;color:#71839a;font-size:13px}
        .resource-add-button{display:inline-flex;align-items:center;justify-content:center;min-height:42px;padding:9px 15px;border:1px solid #078f6d;border-radius:9px;background:#078f6d;color:#fff;font-size:13px;font-weight:650;white-space:nowrap}.resource-add-button:hover{transform:translateY(-1px);border-color:#06785c;background:#06785c;color:#fff;box-shadow:0 7px 16px #078f6d2b}
        .resource-table-card{overflow:hidden;padding:20px 21px 0;border:1px solid #e5ebf1;border-radius:16px;background:#fff;box-shadow:0 8px 24px #213b5009}.resource-table-heading{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:15px}
        .resource-table-heading h2{margin:0 0 4px;color:#17344e;font-size:15px;font-weight:750}.resource-table-heading p{margin:0;color:#8290a1;font-size:11px}.resource-total{padding:7px 11px;border:1px solid #e5eee9;border-radius:20px;background:#f5fbf8;color:#078b66;font-size:11px;font-weight:650;white-space:nowrap}
        .resource-table{min-width:760px;margin:0}.resource-table thead th{padding:13px 12px;border-bottom:1px solid #e7edf2;background:#f6f9fb;color:#71839a;font-size:10px;font-weight:750;letter-spacing:.45px;text-transform:uppercase}.resource-table tbody td{padding:12px;border-color:#edf1f4;color:#40556c;font-size:12px;vertical-align:middle}.resource-table tbody tr:hover{background:#f7fbf9}
        .account-code{display:inline-block;padding:5px 8px;border-radius:7px;background:#f0f4f7;color:#344a60;font-size:11px;font-weight:700}.resource-actions{display:flex;align-items:center;justify-content:flex-end;gap:7px}.resource-actions form{margin:0}.transaction-description{min-width:145px}
        .resource-empty{padding:42px 15px;text-align:center}.resource-empty>span{display:grid;width:56px;height:56px;margin:0 auto 12px;place-items:center;border-radius:16px;background:#e8f8f2;color:#078f6d;font-size:23px}.resource-empty h3{margin:0 0 5px;color:#263d56;font-size:14px;font-weight:750}.resource-empty p{margin:0 0 14px;color:#8795a5;font-size:12px}.resource-pagination{padding:17px 0 5px}.resource-pagination nav{display:flex;justify-content:flex-end}.resource-pagination .pagination{align-items:center;gap:5px;margin:0}.resource-pagination .page-item{margin:0}.resource-pagination .page-link{display:flex;min-width:35px;height:35px;align-items:center;justify-content:center;padding:6px 11px;border:1px solid #e1e9ef;border-radius:9px!important;background:#fff;color:#536b80;font-size:12px;font-weight:600;box-shadow:0 2px 5px #17354a08;transition:all .16s ease}.resource-pagination .page-link:hover{border-color:#a9dfce;background:#f2faf6;color:#078f6d}.resource-pagination .page-item.active .page-link{border-color:#078f6d;background:linear-gradient(135deg,#07966f,#08a879);color:#fff;box-shadow:0 4px 10px #078f6d30}.resource-pagination .page-item.disabled .page-link{border-color:#edf1f4;background:#f8fafb;color:#b3bec8;box-shadow:none}.resource-table-footer{display:flex;justify-content:space-between;gap:10px;padding:13px 2px;margin-top:5px;border-top:1px solid #edf1f4;color:#8a98a8;font-size:10px}
        @media(max-width:900px){.resource-table-card{padding-right:14px;padding-left:14px}}
        @media(max-width:600px){.sidebar{width:auto}.main{margin-left:0}.topbar{height:52px;padding:0 14px}.page,body.crud-layout .page{padding:20px 14px 32px}.page-head h1,body.crud-layout .crud-head h1{font-size:22px}.resource-hero{align-items:flex-start;flex-direction:column;padding:19px 17px}.resource-hero-content{align-items:flex-start}.resource-icon{width:45px;height:45px;flex-basis:45px;border-radius:12px;font-size:19px}.resource-hero h1{font-size:21px}.resource-hero p{font-size:12px}.resource-table-card{padding:16px 11px 0}.resource-table-heading{align-items:flex-start}.resource-total{font-size:10px}.resource-table-footer{flex-direction:column}.resource-pagination nav{justify-content:center}.resource-pagination .pagination{flex-wrap:wrap}body.crud-layout .crud-form-card{padding:20px 16px}}

        /* ========================================
           BADGE NOTIFIKASI & HALAMAN CRUD SERAGAM
        ======================================== */

        .notification-sidebar-badge {
            margin-left: auto;
            min-width: 21px;
            padding: 2px 6px;
            border-radius: 999px;
            background: #d8fbef;
            color: #087a5b;
            text-align: center;
            font-size: 10px;
            font-weight: 800;
        }

        .crud-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .crud-page-header h1 {
            margin: 0 0 4px;
            font-size: 24px;
            font-weight: 700;
            color: #132d48;
            letter-spacing: -.4px;
        }

        .crud-page-header p {
            margin: 0;
            font-size: 13px;
            color: #64748b;
        }

        .btn-crud-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #07966f;
            color: #ffffff;
            border: 1px solid #07966f;
            border-radius: 9px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-crud-add:hover {
            background: #067c5c;
            border-color: #067c5c;
            color: #ffffff;
        }

        .crud-card {
            background: #ffffff;
            border: 1px solid #e5ebf1;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .crud-table-clean {
            margin-bottom: 0;
        }

        .crud-table-clean thead th {
            background: #f4f7fb;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            padding: 14px 18px;
            border-bottom: 1px solid #e5ebf1;
        }

        .crud-table-clean tbody td {
            padding: 14px 18px;
            color: #334155;
            font-size: 13px;
            border-color: #eef2f6;
            vertical-align: middle;
        }

        .crud-table-clean tbody tr:hover {
            background: #f8fbfd;
        }

        .crud-action-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .crud-action-group form {
            margin: 0;
        }

        .btn-crud-edit {
            background: #6d9de6;
            color: #ffffff;
            border: none;
            border-radius: 7px;
            padding: 5px 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-crud-edit:hover {
            background: #5588d6;
            color: #ffffff;
        }

        .btn-crud-delete {
            background: #df7773;
            color: #ffffff;
            border: none;
            border-radius: 7px;
            padding: 5px 13px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-crud-delete:hover {
            background: #cc5f5b;
            color: #ffffff;
        }

        .crud-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 18px;
            background: #ffffff;
            border-top: 1px solid #eef2f6;
            font-size: 12px;
            color: #64748b;
        }

        .crud-pagination-wrap .pagination {
            margin: 0;
            gap: 6px;
        }

        .crud-pagination-wrap .page-link {
            min-width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 10px;
            border-radius: 7px !important;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
        }

        .crud-pagination-wrap .page-item.active .page-link {
            background: #0d7a9c;
            border-color: #0d7a9c;
            color: #ffffff;
        }

        .crud-modal .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
        }

        .crud-modal .modal-header {
            border-bottom: 1px solid #eef2f6;
            padding: 18px 22px 14px;
        }

        .crud-modal .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #132d48;
        }

        .crud-modal .modal-body {
            padding: 18px 22px;
        }

        .crud-modal .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .crud-modal .modal-footer {
            border-top: none;
            padding: 4px 22px 20px;
            gap: 8px;
        }

        .btn-modal-cancel {
            background: #eef2f6;
            color: #475569;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-modal-cancel:hover {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-modal-save {
            background: #07966f;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-modal-save:hover {
            background: #067c5c;
            color: #ffffff;
        }

        @media(max-width: 600px) {
            .crud-page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .crud-card-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="@yield('body-class')">

<!-- ========================================
     SIDEBAR FINTRACK
======================================== -->

<aside class="sidebar">

    <a class="brand text-white text-decoration-none"
       href="{{ route('dashboard') }}">

        <span class="brand-mark">
            <svg viewBox="0 0 32 32" width="23" height="23"
                 fill="none" aria-hidden="true">
                <path d="M26 4C15 4 7 8 5 17c-1 5 2 9 6 9C20 26 25 16 26 4Z"
                      fill="white"/>
                <path d="M8 28c4-8 9-13 15-17"
                      stroke="#08765E" stroke-width="2"
                      stroke-linecap="round"/>
            </svg>
        </span>

        <span class="brand-name">FinTrack</span>
    </a>

    <nav>
        <div class="nav-title">Menu</div>

        <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           href="{{ route('dashboard') }}">
            <span class="side-icon">&#9632;</span>
            <span class="side-text">Dashboard</span>
        </a>

        <a class="side-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}"
           href="{{ route('kategori.index') }}">
            <span class="side-icon">&#9638;</span>
            <span class="side-text">Master Kategori</span>
        </a>

        <a class="side-link {{ request()->routeIs('akun.*') ? 'active' : '' }}"
           href="{{ route('akun.index') }}">
            <span class="side-icon">&#9636;</span>
            <span class="side-text">Master COA</span>
        </a>

        <a class="side-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}"
           href="{{ route('transaksi.index') }}">
            <span class="side-icon">&#8645;</span>
            <span class="side-text">Transaksi</span>
        </a>

        <a class="side-link {{ request()->routeIs('anggaran.*') ? 'active' : '' }}"
           href="{{ route('anggaran.index') }}">
            <span class="side-icon"><i class="bi bi-wallet2"></i></span>
            <span class="side-text">Anggaran Bulanan</span>
        </a>

        <a class="side-link {{ request()->routeIs('notifikasi.*') ? 'active' : '' }}"
           href="{{ route('notifikasi.index') }}">
            <span class="side-icon"><i class="bi bi-bell"></i></span>
            <span class="side-text">Notifikasi</span>
            @if(($unreadNotificationsCount ?? 0) > 0)
                <span class="notification-sidebar-badge">{{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}</span>
            @endif
        </a>

        <a class="side-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}"
           href="{{ route('laporan.index') }}">
            <span class="side-icon">&#9635;</span>
            <span class="side-text">Laporan Profit/Loss</span>
        </a>
    </nav>

    <div class="side-bottom">

        <a class="side-link" href="#">
            <span class="side-icon">&#9881;</span>
            <span class="side-text">Pengaturan</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="side-link w-100 border-0 bg-transparent text-start">

                <span class="side-icon">&#10162;</span>
                <span class="side-text">Keluar</span>

            </button>
        </form>

    </div>

</aside>

<!-- ========================================
     KONTEN UTAMA
======================================== -->

<main class="main">

    <!-- Navbar -->
    <header class="topbar">

        <div class="d-flex align-items-center gap-2">

            <button class="menu-toggle"
                    type="button"
                    aria-label="Buka menu"
                    onclick="if(window.innerWidth<=600){document.querySelector('.sidebar').classList.toggle('mobile-open')}else{document.body.classList.toggle('sidebar-collapsed')}">
                &#9776;
            </button>

        </div>

        <div class="d-flex align-items-center gap-2">

            <span class="admin-avatar">&#9786;</span>

            <div class="dropdown">

                <button class="admin-dropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                    {{ auth()->user()?->name ?? 'User' }}
                    <span>&#9662;</span>

                </button>

                <div class="dropdown-menu dropdown-menu-end admin-menu">

                    <div class="admin-menu-user">
                        {{ auth()->user()?->email ?? auth()->user()?->name }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="dropdown-item small">
                            Keluar
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </header>

    <!-- Isi halaman -->
    <div class="page">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                Periksa kembali isian yang bertanda salah.
            </div>
        @endif

        @yield('content')

        <footer class="text-center mt-4 small"
                style="color:#98a4b1">
            FinTrack · Catatan pemasukan dan pengeluaran
        </footer>

    </div>

</main>

<!-- ========================================
     JAVASCRIPT
======================================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.querySelectorAll('[data-confirm]').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            if (!confirm('Yakin ingin menghapus data ini?')) {
                event.preventDefault();
            }

        });

    });
</script>

@stack('scripts')

</body>
</html>
