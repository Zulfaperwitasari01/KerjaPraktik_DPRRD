<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>NARASI - Sistem Arsip Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+Javanese:wght@500;600;700&display=swap" rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css"
        rel="stylesheet">

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        :root {
            --sidebar-bg: #0b1220;
            --sidebar-surface: #111827;
            --sidebar-border: rgba(255, 255, 255, 0.06);
            --sidebar-text: #94a3b8;
            --sidebar-text-hover: #f1f5f9;
            --primary: #16a34a;
            --primary-dark: #15803d;
            --primary-light: #dcfce7;
            --primary-glow: rgba(22, 163, 74, 0.25);
            --page-bg: #f1f5f9;
            --card-bg: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --radius-sm: 10px;
            --radius-md: 14px;
            --radius-lg: 18px;
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 4px 20px rgba(15, 23, 42, 0.06);
            --shadow-lg: 0 8px 30px rgba(15, 23, 42, 0.08);
        }

        * {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        body {
            background: var(--page-bg);
            color: var(--text-primary);
        }

        /* ── Sidebar ── */
        .navbar-vertical {
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #0f172a 50%, #1e293b 100%);
            min-height: 100vh;
            width: 270px;
            border-right: 1px solid var(--sidebar-border);
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            padding: 8px 4px 28px;
            border-bottom: 1px solid var(--sidebar-border);
            margin-bottom: 24px;
        }

        .sidebar-brand-icon {
            width: 72px;
            height: 72px;
            flex: 0 0 72px;
            border-radius: 14px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        }

        .sidebar-brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 11px;
        }

        .sidebar-brand-text h1 {
            font-size: 1.35rem;
            font-weight: 800;
            color: white;
            margin: 0;
            letter-spacing: -0.02em;
        }

        .sidebar-brand-text small {
            color: var(--sidebar-text);
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .nav-section {
            margin-bottom: 22px;
        }

        .nav-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #475569;
            padding: 0 14px;
            margin-bottom: 8px;
        }

        .navbar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--sidebar-text);
            border-radius: var(--radius-sm);
            padding: 11px 14px;
            margin-bottom: 4px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            position: relative;
        }

        .navbar-nav .nav-link i {
            width: 20px;
            text-align: left;
            justify-content: left;
            align-items: left;
            font-size: 0.95rem;
            opacity: 0.85;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: var(--sidebar-text-hover);
            transform: translateX(2px);
        }

        .navbar-nav .nav-link.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 16px var(--primary-glow);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .navbar-nav .nav-link.active i {
            opacity: 1;
        }

        .navbar-nav .nav-link.active::before {
            content: '';
            position: absolute;
            left: -1px;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: white;
            border-radius: 0 4px 4px 0;
            opacity: 0.6;
        }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid var(--sidebar-border);
            padding-top: 18px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: var(--radius-md);
            border: 1px solid var(--sidebar-border);
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .user-box .user-name {
            font-weight: 600;
            color: white;
            font-size: 0.88rem;
            line-height: 1.3;
        }

        .user-box .user-role {
            color: var(--sidebar-text);
            font-size: 0.75rem;
        }

        .logout-btn {
            width: 100%;
            margin-top: 12px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #fca5a5;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: #ef4444;
            border-color: #ef4444;
            color: white;
        }

        /* ── Topbar ── */
        .topbar {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: 22px 28px;
            box-shadow: var(--shadow-md);
            margin-bottom: 28px;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        .topbar-subtitle {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin: 4px 0 0;
        }

        .topbar-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 0.78rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 50px;
        }

        /* ── Cards ── */
        .content-card {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            background: var(--card-bg);
            overflow: hidden;
        }

        .content-card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 18px 24px;
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-primary);
        }

        .content-card .card-body {
            padding: 24px;
        }

        .stat-card {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            background: var(--card-bg);
            transition: transform 0.2s, box-shadow 0.2s;
            overflow: hidden;
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card .card-body {
            padding: 22px 24px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            margin-bottom: 14px;
        }

        .stat-icon.green { background: #dcfce7; color: #16a34a; }
        .stat-icon.blue { background: #dbeafe; color: #2563eb; }
        .stat-icon.purple { background: #ede9fe; color: #7c3aed; }
        .stat-icon.orange { background: #ffedd5; color: #ea580c; }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            margin: 6px 0 0;
            letter-spacing: -0.03em;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            opacity: 0.06;
            transform: translate(30%, -30%);
        }

        .stat-card.green::after { background: #16a34a; }
        .stat-card.blue::after { background: #2563eb; }
        .stat-card.purple::after { background: #7c3aed; }
        .stat-card.orange::after { background: #ea580c; }

        /* ── Tables ── */
        .table-modern thead th {
            background: #f8fafc;
            color: var(--text-secondary);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid var(--border-color);
            padding: 14px 16px;
        }

        .table-modern tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }

        .table-modern tbody tr {
            transition: background 0.15s;
        }

        .table-modern tbody tr:hover {
            background: #f8fafc;
        }

        /* ── Buttons ── */
        .btn {
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            box-shadow: 0 2px 8px var(--primary-glow);
        }

        .btn-success:hover {
            background: linear-gradient(135deg, var(--primary-dark), #166534);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px var(--primary-glow);
        }

        .btn-action {
            width: 34px;
            height: 34px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: none;
            transition: all 0.15s;
        }

        .btn-action-view { background: #e0f2fe; color: #0284c7; }
        .btn-action-view:hover { background: #0284c7; color: white; }
        .btn-action-edit { background: #fef3c7; color: #d97706; }
        .btn-action-edit:hover { background: #d97706; color: white; }
        .btn-action-delete { background: #fee2e2; color: #dc2626; }
        .btn-action-delete:hover { background: #dc2626; color: white; }
        .btn-action-download { background: #dcfce7; color: #16a34a; }
        .btn-action-download:hover { background: #16a34a; color: white; }

        .action-group {
            display: flex;
            gap: 6px;
        }

        /* ── Badges ── */
        .badge-role {
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 50px;
        }

        .badge-role.admin { background: #ede9fe; color: #6d28d9; }
        .badge-role.pimpinan { background: #dbeafe; color: #1d4ed8; }
        .badge-role.staff { background: #dcfce7; color: #15803d; }
        .badge-status-pending { background: #fef3c7; color: #b45309; }
        .badge-status-done { background: #dcfce7; color: #15803d; }

        /* ── Forms ── */
        .form-control, .form-select {
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-color);
            padding: 10px 14px;
            font-size: 0.9rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
        }

        .search-box input {
            padding-left: 40px;
            border-radius: 50px;
            background: #f8fafc;
        }

        .page-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-header-row h3 {
            font-weight: 700;
            font-size: 1.15rem;
            margin: 0;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 2.5rem;
            opacity: 0.3;
            margin-bottom: 12px;
        }

        /* ── SweetAlert2 Theme ── */
        .swal2-popup.narasi-popup {
            border-radius: var(--radius-lg) !important;
            padding: 28px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            box-shadow: var(--shadow-lg) !important;
        }

        .swal2-popup.narasi-popup .swal2-title {
            font-weight: 700 !important;
            font-size: 1.25rem !important;
            color: var(--text-primary) !important;
        }

        .swal2-popup.narasi-popup .swal2-html-container {
            text-align: left !important;
            color: var(--text-secondary) !important;
        }

        .swal2-popup.narasi-popup .swal2-input,
        .swal2-popup.narasi-popup .swal2-textarea,
        .swal2-popup.narasi-popup .swal2-select {
            border-radius: var(--radius-sm) !important;
            border: 1px solid var(--border-color) !important;
            font-size: 0.9rem !important;
            box-shadow: none !important;
        }

        .swal2-popup.narasi-popup .swal2-input:focus,
        .swal2-popup.narasi-popup .swal2-textarea:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px var(--primary-glow) !important;
        }

        .swal2-popup.narasi-popup .swal2-actions {
            gap: 10px !important;
            margin-top: 8px !important;
        }

        .swal2-popup.narasi-popup .swal2-confirm {
            border-radius: var(--radius-sm) !important;
            font-weight: 600 !important;
            padding: 10px 24px !important;
        }

        .swal2-popup.narasi-popup .swal2-cancel {
            border-radius: var(--radius-sm) !important;
            font-weight: 600 !important;
            padding: 10px 24px !important;
        }

        .modal-form-group {
            margin-bottom: 16px;
        }

        .modal-form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 6px;
            color: var(--text-primary);
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .detail-item {
            background: #f8fafc;
            border-radius: var(--radius-sm);
            padding: 14px 16px;
            border: 1px solid var(--border-color);
        }

        .detail-item label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-secondary);
            margin-bottom: 4px;
        }

        .detail-item span {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.95rem;
        }

        .detail-description {
            background: #f8fafc;
            border-radius: var(--radius-sm);
            padding: 16px;
            border: 1px solid var(--border-color);
            margin-top: 16px;
        }

        .preview-frame {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            overflow: hidden;
            margin-top: 16px;
        }

        .preview-frame iframe {
            display: block;
            width: 100%;
            height: 450px;
            border: none;
        }

        .role-banner {
            border-radius: var(--radius-md);
            padding: 14px 18px;
            margin-bottom: 24px;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .role-banner.staff-readonly {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
        }

        .role-banner.staff-upload {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        .role-banner.admin {
            background: #faf5ff;
            border: 1px solid #e9d5ff;
            color: #7c3aed;
        }

        .read-only-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 50px;
        }



        /* NARASI visual refresh — applies to application pages, not loading screens */
        :root {
            --primary: #247a55;
            --primary-dark: #1c6244;
            --primary-light: #e7f3ec;
            --primary-glow: rgba(36, 122, 85, .15);
            --page-bg: #f5f7f6;
            --border-color: #e5ebe7;
            --text-primary: #1d2b24;
            --text-secondary: #718078;
            --radius-sm: 10px;
            --radius-md: 15px;
            --radius-lg: 19px;
            --shadow-sm: 0 2px 8px rgba(25, 55, 39, .04);
            --shadow-md: 0 8px 24px rgba(25, 55, 39, .06);
            --shadow-lg: 0 16px 38px rgba(25, 55, 39, .09);
        }
        body { background: #f5f7f6; color: var(--text-primary); }
        .navbar-vertical { background: linear-gradient(180deg,#173d2d 0%,#153629 100%); box-shadow: 5px 0 24px rgba(20,55,39,.09); }
        .sidebar-brand { padding-bottom: 22px; margin-bottom: 20px; }
        .sidebar-brand-icon { width: 62px; height: 62px; flex-basis: 62px; border-radius: 15px; }
        .sidebar-brand-text h1 { letter-spacing: .01em; }
        .nav-section-label { color: #a6bdb0; }
        .navbar-nav .nav-link { padding: 12px 14px; border-radius: 11px; font-weight: 600; }
        .navbar-nav .nav-link.active { background: rgba(255,255,255,.14); box-shadow: inset 3px 0 #b9dfc8; border-color: rgba(255,255,255,.08); }
        .navbar-nav .nav-link.active::before { display:none; }
        .navbar-nav .nav-link:hover { background: rgba(255,255,255,.09); transform: translateX(1px); }
        .topbar { padding: 20px 26px; border-radius: 17px; box-shadow: 0 4px 18px rgba(25,55,39,.045); margin-bottom: 24px; }
        .topbar-title { font-size: 1.42rem; font-weight: 800; }
        .content-card,.stat-card { border-radius: 17px; box-shadow: 0 4px 18px rgba(25,55,39,.045); }
        .content-card .card-body { padding: 26px; }
        .content-card .card-header { padding: 18px 24px; background: #fff; }
        .stat-card:hover { transform: translateY(-2px); }
        .table-responsive { border: 1px solid var(--border-color); border-radius: 13px; }
        .table-modern { margin-bottom: 0; }
        .table-modern thead th { background: #f5f8f6; color: #68786f; border-bottom: 1px solid #e4ebe6; padding: 15px 16px; white-space: nowrap; }
        .table-modern tbody td { padding: 15px 16px; color: #425249; }
        .table-modern tbody tr:last-child td { border-bottom: 0; }
        .table-modern tbody tr:hover { background: #f8fbf9; }
        .btn { min-height: 39px; padding: 9px 15px; border-radius: 10px; font-weight: 650; letter-spacing: 0; box-shadow: none; }
        .btn-sm { min-height: 33px; padding: 6px 11px; border-radius: 8px; font-size: .8rem; }
        .btn-success { background: #247a55; border: 1px solid #247a55; box-shadow: 0 3px 8px rgba(36,122,85,.12); }
        .btn-success:hover,.btn-success:focus { background: #1c6244; border-color: #1c6244; transform: translateY(-1px); box-shadow: 0 5px 12px rgba(36,122,85,.16); }
        .btn-outline-success { color: #247a55; border-color: #b9d7c5; }
        .btn-outline-success:hover { color: #fff; background: #247a55; border-color: #247a55; }
        .btn-outline-secondary { color: #526158; border-color: #d7e0da; background: #fff; }
        .btn-outline-secondary:hover { color: #263b2f; background: #f1f5f2; border-color: #c6d3ca; }
        .btn-danger { background: #c64b4b; border-color: #c64b4b; }
        .btn-action { min-height: 35px; }
        .form-control,.form-select { min-height: 42px; border-radius: 10px; border-color: #dce5df; background-color: #fff; }
        textarea.form-control { min-height: unset; }
        .form-control:focus,.form-select:focus { border-color: #75ad8d; box-shadow: 0 0 0 3px rgba(36,122,85,.11); }
        .form-label { color: #35483d; font-size: .84rem; font-weight: 700; }
        .page-header-row { gap: 16px; }
        .page-header-row h3 { color: #26392e; font-weight: 800; }
        .badge { border-radius: 7px; padding: 6px 9px; font-weight: 650; }
        .read-only-badge { border: 1px solid #e2e8e4; background: #f5f7f6; }
        .empty-state { padding: 42px 20px; }
        .dropdown-menu { border: 1px solid #e6ece8; border-radius: 12px; box-shadow: var(--shadow-md); padding: 7px; }
        .dropdown-item { border-radius: 8px; padding: 9px 12px; }
        .pagination .page-link { color: #247a55; border-radius: 8px; margin: 0 2px; }
        .pagination .active .page-link { background: #247a55; border-color: #247a55; }
        .swal2-popup.narasi-popup { border: 1px solid #e8eee9 !important; }
        @media (max-width: 991px) {
            .topbar { padding: 17px 18px; }
            .content-card .card-body { padding: 18px; }
            .page-header-row { align-items: flex-start; flex-wrap: wrap; }
        }
        @media (max-width: 575px) {
            .topbar-title { font-size: 1.15rem; }
            .topbar { align-items: flex-start; gap: 12px; }
            .content-card .card-body { padding: 14px; }
            .btn { min-height: 37px; }
        }


        /* NARASI — refined botanical / warm editorial theme */
        :root {
            --primary: #315b45;
            --primary-dark: #244735;
            --primary-light: #e8efe8;
            --primary-glow: rgba(49, 91, 69, .13);
            --page-bg: #f5f3ec;
            --card-bg: #fffefa;
            --text-primary: #26372d;
            --text-secondary: #7b887e;
            --border-color: #e8e8df;
            --radius-sm: 11px;
            --radius-md: 16px;
            --radius-lg: 21px;
            --shadow-sm: 0 2px 8px rgba(38, 55, 45, .035);
            --shadow-md: 0 8px 24px rgba(38, 55, 45, .055);
            --shadow-lg: 0 16px 38px rgba(38, 55, 45, .085);
        }
        html { background: var(--page-bg); }
        body { background: var(--page-bg); color: var(--text-primary); letter-spacing: -.008em; }
        .page-wrapper { background: var(--page-bg); }
        /* ══════════════════════════════════════════════════════════════
           NARASI SIDEBAR — BALANCED EXECUTIVE WIDTH & SPACED FOOTER
           ══════════════════════════════════════════════════════════════ */
        .navbar-vertical {
            background: linear-gradient(180deg, #1c3c2e 0%, #163428 55%, #132b21 100%) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 6px 0 28px rgba(18, 45, 34, 0.12) !important;
        }

        @media (min-width: 992px) {
            .navbar-vertical.navbar-expand-lg {
                width: 285px !important;
            }
            .navbar-vertical.navbar-expand-lg ~ .page-wrapper {
                margin-left: 285px !important;
            }
        }

        /* Ruang padding samping & vertikal sidebar (~1 cm jarak lega dari tepi) */
        .navbar-vertical .container-fluid {
            padding: 22px 20px 24px !important;
        }

        /* ── Brand Section (Tetap sesuai screenshot yang disukai pengguna) ── */
        .sidebar-brand-wrapper {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 6px 2px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.10);
            margin-bottom: 22px;
        }

        .brand-logo-pod {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            border-radius: 14px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        }

        .brand-logo-pod img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-info-wrap {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .brand-title-row {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .brand-app-name {
            font-size: 1.32rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 0.05em;
            line-height: 1.1;
        }

        .brand-version-pill {
            font-size: 0.64rem;
            font-weight: 750;
            padding: 2px 7px;
            border-radius: 20px;
            background: rgba(34, 197, 94, 0.22);
            color: #6ee7b7;
            border: 1px solid rgba(52, 211, 153, 0.35);
            letter-spacing: 0.02em;
        }

        .brand-tagline {
            color: #a7f3d0;
            font-size: 0.67rem;
            font-weight: 750;
            letter-spacing: 0.09em;
            text-transform: uppercase;
        }

        .brand-institution {
            color: #bdcfc2;
            font-size: 0.72rem;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-institution i {
            color: #eab308;
            font-size: 0.68rem;
        }

        /* ── Navigation Sections & Clean Links (Simpel seperti awal) ── */
        .nav-section {
            margin-bottom: 22px;
        }

        .nav-section-label {
            font-size: 0.68rem;
            font-weight: 750;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #a9c0b0;
            padding: 0 10px;
            margin-bottom: 8px;
        }

        .navbar-nav .nav-link {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            color: #d0ddd3 !important;
            border-radius: 12px !important;
            padding: 11px 14px !important;
            margin-bottom: 4px !important;
            font-size: 0.9rem !important;
            font-weight: 600 !important;
            transition: all 0.2s ease !important;
            border: 1px solid transparent !important;
            background: transparent !important;
        }

        .navbar-nav .nav-link i {
            width: 20px !important;
            font-size: 1rem !important;
            color: #b9cdbf !important;
            text-align: center !important;
            transition: all 0.2s ease !important;
        }

        .navbar-nav .nav-link:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.08) !important;
            transform: translateX(2px) !important;
        }

        .navbar-nav .nav-link:hover i {
            color: #ffffff !important;
        }

        .navbar-nav .nav-link.active {
            color: #244735 !important;
            background: #e6eee4 !important;
            border-color: transparent !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1) !important;
            font-weight: 700 !important;
        }

        .navbar-nav .nav-link.active i {
            color: #315b45 !important;
        }

        /* ── Sidebar Footer (User Mode & Logout Diberi Jarak Lega ~1 cm) ── */
        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.10);
            padding-top: 22px;
            padding-bottom: 8px;
            margin-left: 2px;
            margin-right: 2px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            margin-bottom: 14px;
            transition: background 0.2s ease;
        }

        .user-box:hover {
            background: rgba(255, 255, 255, 0.11);
        }

        .avatar {
            width: 42px !important;
            height: 42px !important;
            border-radius: 12px !important;
            background: #dce8dc !important;
            color: #244735 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-weight: 750 !important;
            font-size: 1.05rem !important;
            flex-shrink: 0 !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15) !important;
        }

        .user-info-text {
            min-width: 0;
            flex: 1;
        }

        .user-name {
            font-weight: 700 !important;
            color: #ffffff !important;
            font-size: 0.9rem !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }

        .user-mode-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.73rem;
            font-weight: 600;
            color: #a7f3d0;
            margin-top: 3px;
        }

        .user-mode-tag .mode-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 5px #34d399;
        }

        .logout-btn {
            width: 100% !important;
            border-radius: 12px !important;
            font-weight: 650 !important;
            font-size: 0.88rem !important;
            padding: 11px 16px !important;
            background: rgba(239, 68, 68, 0.15) !important;
            border: 1px solid rgba(239, 68, 68, 0.28) !important;
            color: #fca5a5 !important;
            transition: all 0.2s ease !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
        }

        .logout-btn:hover {
            background: #dc2626 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35) !important;
            transform: translateY(-1px);
        }
        .topbar { background: rgba(255,254,250,.88); border: 1px solid #e9e8df; border-radius: 18px; box-shadow: 0 3px 14px rgba(38,55,45,.035); padding: 19px 25px; }
        .topbar-title { color: #26372d; font-size: 1.38rem; letter-spacing: -.045em; }
        .topbar-subtitle { color: #879187; }
        .content-card, .stat-card, .dashboard-panel, .dashboard-stat { background: #fffefa; border: 1px solid #e9e8df; border-radius: 18px; box-shadow: 0 4px 16px rgba(38,55,45,.035); }
        .content-card .card-header, .dashboard-panel .card-header { background: transparent; border-bottom: 1px solid #eeeee7; color: #304638; }
        .table-modern thead th, .table thead th { background: #f7f7f0; color: #78857b; }
        .table-modern tbody tr:hover, .table-hover tbody tr:hover { background: #f8faf5; }
        .btn-success { background: #315b45; border-color: #315b45; }
        .btn-success:hover, .btn-success:focus { background: #244735; border-color: #244735; }
        .btn-outline-success { color: #315b45; border-color: #c6d5c8; }
        .btn-outline-success:hover { background: #315b45; border-color: #315b45; }
        .form-control:focus, .form-select:focus { border-color: #91ad96; box-shadow: 0 0 0 3px rgba(49,91,69,.10); }
        .pagination .page-link { color: #315b45; }
        .pagination .active .page-link { background: #315b45; border-color: #315b45; }
        .dropdown-menu { background: #fffefa; border-color: #e9e8df; }
        @media (max-width: 991px) {
            .navbar-vertical { box-shadow: 0 8px 22px rgba(25,51,38,.12); }
            .topbar { margin-bottom: 20px; }
        }

    </style>

</head>

<script>

const token =
    localStorage.getItem('token');

if(!token){

    window.location.href = '/';

}

</script>

<body>

<div class="page">

    <aside class="navbar navbar-vertical navbar-expand-lg navbar-dark">

        <div class="container-fluid d-flex flex-column h-100">

            <!-- Brand Header -->
            <div class="sidebar-brand-wrapper">
                <div class="brand-logo-pod">
                    <img src="{{ asset('images/logo_dprd.png') }}" alt="Logo DPRD Kota Yogyakarta">
                </div>
                <div class="brand-info-wrap">
                    <div class="brand-title-row">
                        <span class="brand-app-name">NARASI</span>
                        <span class="brand-version-pill">v2.4</span>
                    </div>
                    <div class="brand-tagline">ARSIP & TATA NASKAH</div>
                    <div class="brand-institution">
                        <i class="fa-solid fa-landmark"></i>
                        <span>DPRD Kota Yogyakarta</span>
                    </div>
                </div>
            </div>

            <!-- Navigation Links (Kembali simpel & bersih sesuai awal) -->
            <div class="navbar-nav w-100 flex-grow-1">

                <div class="nav-section">
                    <div class="nav-section-label">Menu Utama</div>

                    <a href="/dashboard"
                       class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="/archives"
                       class="nav-link {{ request()->is('archives*') ? 'active' : '' }}">
                        <i class="fa-solid fa-folder-open"></i>
                        <span>Arsip</span>
                    </a>

                    <a href="/letters"
                       class="nav-link {{ request()->is('letters*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-signature"></i>
                        <span>Pembuat Surat</span>
                    </a>

                    <a href="/dispositions"
                       class="nav-link {{ request()->is('dispositions*') ? 'active' : '' }}">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Disposisi</span>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-label">Pengaturan</div>

                    <a href="/categories"
                       class="nav-link {{ request()->is('categories*') ? 'active' : '' }}">
                        <i class="fa-solid fa-tags"></i>
                        <span>Kategori</span>
                    </a>

                    <a href="/users"
                       class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users-gear"></i>
                        <span>User</span>
                    </a>
                </div>

            </div>

            <!-- Footer: Mode Pengguna & Logout (Diberi jarak lega agar tidak mepet) -->
            <div class="sidebar-footer w-100">

                <div class="user-box">
                    <div class="avatar">
                        <span id="avatarLetter">A</span>
                    </div>
                    <div class="user-info-text">
                        <div id="userName" class="user-name">Admin</div>
                        <div class="user-mode-tag">
                            <span class="mode-dot"></span>
                            <span>Mode: <strong id="userRole">Administrator</strong></span>
                        </div>
                    </div>
                </div>

                <button
                    onclick="logout()"
                    class="btn logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>

            </div>

        </div>

    </aside>

    <div class="page-wrapper">

        <div class="page-body">

            <div class="container-xl py-4">

                <div class="topbar">

                    <div>

                        <h2 class="topbar-title">@yield('title')</h2>

                        @hasSection('subtitle')
                            <p class="topbar-subtitle">@yield('subtitle')</p>
                        @endif

                    </div>

                    <div class="topbar-badge">
                        <i class="fa-solid fa-circle-check" style="font-size:0.6rem;"></i>
                        Online
                    </div>

                </div>

                <div id="roleBanner" class="role-banner d-none"></div>

                @yield('content')

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>

<script>

window.NarasiSwal = Swal.mixin({
    customClass: {
        popup: 'narasi-popup',
        confirmButton: 'btn btn-success',
        cancelButton: 'btn btn-secondary',
        denyButton: 'btn btn-danger'
    },
    buttonsStyling: true,
    confirmButtonColor: '#16a34a',
    cancelButtonColor: '#64748b'
});

window.getAuthUser = () => {

    try {
        return JSON.parse(localStorage.getItem('user'));
    } catch {
        return null;
    }

};

window.getUserRole = () => {

    const user = getAuthUser();

    if(!user?.roles?.length){
        return null;
    }

    return user.roles[0].name.toLowerCase();

};

window.isAdmin = () => getUserRole() === 'admin';

window.isStaff = () => getUserRole() === 'staff';

window.canManageSystem = () => isAdmin();

window.canUploadArchive = () => isAdmin() || isStaff();

window.canDeleteArchive = () => isAdmin();

window.canCreateDisposition = () => isAdmin() || getUserRole() === 'pimpinan';

window.formatRoleLabel = (role) => {

    const labels = {
        admin: 'Administrator',
        staff: 'Staff',
        pimpinan: 'Pimpinan'
    };

    return labels[(role || '').toLowerCase()] || role;

};

window.setupRoleBanner = () => {

    const banner = document.getElementById('roleBanner');

    if(!banner){
        return;
    }

    const role = getUserRole();
    const path = window.location.pathname;

    if(isStaff()){

        banner.classList.remove('d-none');

        if(path.includes('/archives/create')){

            banner.className = 'role-banner staff-upload';
            banner.innerHTML =
                '<i class="fa-solid fa-cloud-arrow-up"></i>' +
                'Mode Staff — Anda dapat mengunggah arsip baru ke sistem.';

        } else {

            banner.className = 'role-banner staff-readonly';
            banner.innerHTML =
                '<i class="fa-solid fa-eye"></i>' +
                'Mode Staff — Anda hanya dapat melihat data. Untuk menambah arsip, buka menu <strong>Arsip → Tambah Arsip</strong>.';

        }

        return;

    }

    if(isAdmin()){

        banner.classList.remove('d-none');
        banner.className = 'role-banner admin';
        banner.innerHTML =
            '<i class="fa-solid fa-shield-halved"></i>' +
            'Mode Administrator — Anda memiliki akses penuh ke seluruh fitur sistem.';

    }

};

document.addEventListener('DOMContentLoaded', async () => {

    const token = localStorage.getItem('token');

    let user = getAuthUser();

    if(!user){
        window.location.href = '/';
        return;
    }

    if(!user.roles?.length && token){

        try {

            const response = await fetch('/api/users/me', {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            if(response.ok){

                const result = await response.json();
                user = result.data;
                localStorage.setItem('user', JSON.stringify(user));

            }

        } catch(error){
            console.log(error);
        }

    }

    document.getElementById('userName').innerText = user.name;

    document.getElementById('avatarLetter').innerText =
        user.name.charAt(0).toUpperCase();

    if(user.roles && user.roles.length > 0){

        document.getElementById('userRole').innerText =
            formatRoleLabel(user.roles[0].name);

    }

    setupRoleBanner();

    document.dispatchEvent(new CustomEvent('narasi:auth-ready'));

});

async function logout(){

    const token =
        localStorage.getItem('token');

    try{

        await fetch('/api/auth/logout',{

            method:'POST',

            headers:{

                'Authorization':
                'Bearer ' + token,

                'Accept':
                'application/json'

            }

        });

    }catch(error){

        console.log(error);

    }

    localStorage.removeItem('token');

    localStorage.removeItem('user');

    NarasiSwal.fire({

        icon:'success',

        title:'Logout Berhasil',

        timer:1200,

        showConfirmButton:false

    });

    setTimeout(() => {

        window.location.href = '/';

    }, 1200);

}

</script>

</body>
</html>
