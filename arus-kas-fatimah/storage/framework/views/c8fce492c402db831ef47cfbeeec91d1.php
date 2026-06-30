<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'Dashboard'); ?> — Arus Kas Fatimah Collection</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js"></script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <style>
        :root {
            --fc-cream: #FAF9F6;
            --fc-pink: #f7dfe2;
            --fc-pink-light: #fbe9eb;
            --fc-pink-dark: #f0c9cd;
            --fc-brown: #6D4E3A;
            --fc-brown-light: #8B6F55;
            --fc-brown-faded: rgba(109, 78, 58, 0.06);
            --fc-brown-border: rgba(109, 78, 58, 0.12);
            --fc-white: #FFFFFF;
            --fc-shadow: 0 4px 24px rgba(109, 78, 58, 0.07);
            --fc-shadow-hover: 0 8px 40px rgba(109, 78, 58, 0.12);
            --sidebar-width: 17rem;
            --sidebar-collapsed: 4.5rem;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--fc-cream);
            color: var(--fc-brown);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--fc-brown-border); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--fc-brown-light); }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }

        .fc-layout { display: flex; min-height: 100vh; }

        .fc-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--fc-pink) 0%, var(--fc-pink-light) 100%);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            border-right: 1px solid var(--fc-brown-border);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        .fc-sidebar:hover { overflow-y: auto; }
        .fc-sidebar-brand {
            padding: 1.75rem 1.25rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            border-bottom: 1px solid var(--fc-brown-border);
            min-height: 5.5rem;
            transition: padding 0.35s ease;
        }
        .fc-sidebar-brand .logo-img {
            height: 2.8rem; width: auto;
            border-radius: 0.4rem;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }
        .fc-sidebar-brand:hover .logo-img {
            transform: scale(1.06);
        }
        .fc-sidebar-brand .brand-text { line-height: 1.2; white-space: nowrap; overflow: hidden; transition: opacity 0.3s ease; }
        .fc-sidebar-brand .brand-text .name {
            font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 800;
            color: var(--fc-brown); letter-spacing: 0.02em;
        }
        .fc-sidebar-brand .brand-text .sub {
            font-size: 0.6rem; font-weight: 600; color: var(--fc-brown-light);
            text-transform: uppercase; letter-spacing: 0.1em;
        }

        .fc-sidebar-nav { flex: 1; padding: 1rem 0.75rem; display: flex; flex-direction: column; gap: 0.25rem; }
        .fc-sidebar-label {
            padding: 0.75rem 0.75rem 0.35rem; font-size: 0.6rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.1em; color: var(--fc-brown-light); opacity: 0.7;
            white-space: nowrap; overflow: hidden;
        }
        .fc-sidebar-item {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.7rem 0.85rem; border-radius: 0.625rem;
            font-size: 0.85rem; font-weight: 500; color: var(--fc-brown);
            text-decoration: none; transition: all 0.25s ease; position: relative;
            white-space: nowrap; overflow: hidden;
        }
        .fc-sidebar-item:hover {
            background: var(--fc-brown-faded); transform: translateX(4px);
        }
        .fc-sidebar-item.active {
            background: var(--fc-brown); color: var(--fc-white);
            box-shadow: 0 2px 12px rgba(109, 78, 58, 0.25);
        }
        .fc-sidebar-item.active i { color: var(--fc-white); }
        .fc-sidebar-item i { width: 1.15rem; text-align: center; font-size: 1rem; color: var(--fc-brown); transition: transform 0.25s ease; flex-shrink: 0; }
        .fc-sidebar-item:hover i { transform: scale(1.15); }
        .fc-sidebar-item span { transition: opacity 0.3s ease; }

        .fc-sidebar.collapsed { width: var(--sidebar-collapsed); }
        .fc-sidebar.collapsed .fc-sidebar-brand { padding: 1.75rem 0.75rem 1.25rem; justify-content: center; }
        .fc-sidebar.collapsed .brand-text,
        .fc-sidebar.collapsed .fc-sidebar-label,
        .fc-sidebar.collapsed .fc-sidebar-item span { opacity: 0; width: 0; height: 0; overflow: hidden; margin: 0; padding: 0; }
        .fc-sidebar.collapsed .fc-sidebar-item { justify-content: center; padding: 0.7rem; }
        .fc-sidebar.collapsed .fc-sidebar-nav { padding: 1rem 0.5rem; }
        .fc-sidebar.collapsed ~ .fc-main { margin-left: var(--sidebar-collapsed); }

        .fc-sidebar-collapse-btn {
            position: relative;
            display: flex; align-items: center; justify-content: center;
            width: 100%; padding: 0.6rem;
            border: none; border-top: 1px solid var(--fc-brown-border);
            background: transparent; color: var(--fc-brown-light);
            font-size: 0.9rem; cursor: pointer;
            transition: all 0.25s ease;
        }
        .fc-sidebar-collapse-btn:hover { background: var(--fc-brown-faded); color: var(--fc-brown); }
        .fc-sidebar.collapsed .fc-sidebar-collapse-btn i { transform: rotate(180deg); }

        .fc-main {
            margin-left: var(--sidebar-width); flex: 1; display: flex;
            flex-direction: column; min-height: 100vh;
            transition: margin-left 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .fc-topbar {
            display: flex; align-items: center; gap: 1rem;
            padding: 0.85rem 1.75rem;
            background: rgba(255,255,255,0.85); backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--fc-brown-border);
            position: sticky; top: 0; z-index: 40;
        }
        .fc-topbar .page-title {
            font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--fc-brown);
        }
        .fc-topbar .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 0.75rem; }
        .fc-topbar .topbar-right .date-display { font-size: 0.8rem; color: var(--fc-brown-light); }
        .fc-topbar .topbar-right .btn-logout {
            padding: 0.4rem 1rem; border-radius: 0.5rem;
            border: 1px solid var(--fc-brown-border); background: transparent;
            color: var(--fc-brown); font-size: 0.8rem; font-family: 'Poppins', sans-serif;
            cursor: pointer; transition: all 0.25s ease;
        }
        .fc-topbar .topbar-right .btn-logout:hover {
            background: var(--fc-brown); color: var(--fc-white);
            transform: translateY(-1px); box-shadow: 0 2px 8px rgba(109, 78, 58, 0.2);
        }

        .fc-content { flex: 1; padding: 1.75rem; animation: fadeIn 0.4s ease; }

        .fc-card {
            background: var(--fc-white); border-radius: 1rem;
            box-shadow: var(--fc-shadow); border: 1px solid var(--fc-brown-border);
            overflow: hidden; transition: all 0.3s ease;
        }
        .fc-card:hover { box-shadow: var(--fc-shadow-hover); transform: translateY(-2px); }
        .fc-card-header {
            background: var(--fc-pink); padding: 1rem 1.25rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .fc-card-header h3 {
            font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 700; color: var(--fc-brown);
        }
        .fc-card-body { padding: 1.25rem; }

        .fc-btn {
            padding: 0.55rem 1.25rem; border-radius: 0.5rem; border: none;
            font-family: 'Poppins', sans-serif; font-size: 0.85rem; font-weight: 500;
            cursor: pointer; transition: all 0.25s ease; text-decoration: none;
            display: inline-flex; align-items: center; gap: 0.4rem;
        }
        .fc-btn:hover { transform: translateY(-1px); }
        .fc-btn-primary { background: var(--fc-brown); color: var(--fc-cream); }
        .fc-btn-primary:hover { background: var(--fc-brown-light); box-shadow: 0 4px 16px rgba(109, 78, 58, 0.3); }
        .fc-btn-outline { background: transparent; color: var(--fc-brown); border: 1.5px solid var(--fc-brown); }
        .fc-btn-outline:hover { background: var(--fc-brown); color: var(--fc-white); }
        .fc-btn-danger { background: #dc2626; color: white; }
        .fc-btn-danger:hover { background: #b91c1c; box-shadow: 0 4px 16px rgba(220, 38, 38, 0.3); }
        .fc-btn-sm { padding: 0.3rem 0.75rem; font-size: 0.75rem; }
        .fc-btn-active { background: var(--fc-pink-dark); color: var(--fc-brown); font-weight: 600; border: 1.5px solid var(--fc-pink-dark); }

        .fc-input {
            width: 100%; padding: 0.6rem 0.85rem; border-radius: 0.5rem;
            border: 1.5px solid var(--fc-brown-border); font-family: 'Poppins', sans-serif;
            font-size: 0.85rem; color: var(--fc-brown); background: var(--fc-white);
            outline: none; transition: all 0.25s ease;
        }
        .fc-input:focus { border-color: var(--fc-brown); box-shadow: 0 0 0 3px rgba(109, 78, 58, 0.08); }
        .fc-input:hover { border-color: var(--fc-brown-light); }
        .fc-select {
            width: 100%; padding: 0.6rem 0.85rem; border-radius: 0.5rem;
            border: 1.5px solid var(--fc-brown-border); font-family: 'Poppins', sans-serif;
            font-size: 0.85rem; color: var(--fc-brown); background: var(--fc-white);
            outline: none; cursor: pointer; transition: all 0.25s ease;
        }
        .fc-select:focus { border-color: var(--fc-brown); box-shadow: 0 0 0 3px rgba(109, 78, 58, 0.08); }
        .fc-select:hover { border-color: var(--fc-brown-light); }

        .fc-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .fc-table thead { background: var(--fc-pink); }
        .fc-table thead th {
            padding: 0.75rem 1rem; text-align: left; font-size: 0.7rem; font-weight: 600;
            color: var(--fc-brown); text-transform: uppercase; letter-spacing: 0.05em;
        }
        .fc-table tbody td {
            padding: 0.7rem 1rem; font-size: 0.85rem; color: var(--fc-brown);
            border-bottom: 1px solid var(--fc-brown-border);
        }
        .fc-table tbody tr { transition: all 0.2s ease; }
        .fc-table tbody tr:hover { background: var(--fc-brown-faded); transform: scale(1.002); }
        .fc-table tbody tr:last-child td { border-bottom: none; }
        .fc-table .amount-income { color: #059669; font-weight: 600; }
        .fc-table .amount-expense { color: #dc2626; font-weight: 600; }
        .fc-table .action-cell { white-space: nowrap; }

        .fc-badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.15rem 0.55rem; border-radius: 999px;
            font-size: 0.7rem; font-weight: 600; transition: all 0.2s;
        }
        .fc-badge:hover { transform: scale(1.05); }
        .fc-badge-income { background: rgba(5, 150, 105, 0.1); color: #059669; }
        .fc-badge-expense { background: rgba(220, 38, 38, 0.1); color: #dc2626; }

        .fc-stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            margin-bottom: 1.75rem;
        }
        .fc-stat-card {
            background: var(--fc-white); border-radius: 1rem;
            padding: 1.5rem; border: 1px solid var(--fc-brown-border);
            box-shadow: var(--fc-shadow);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: default;
        }
        .fc-stat-card:hover {
            box-shadow: var(--fc-shadow-hover); transform: translateY(-4px);
        }
        .fc-stat-card .stat-icon {
            width: 2.75rem; height: 2.75rem; border-radius: 0.75rem;
            background: var(--fc-pink); display: flex;
            align-items: center; justify-content: center;
            margin-bottom: 0.85rem; font-size: 1.3rem; color: var(--fc-brown);
            transition: all 0.35s ease;
        }
        .fc-stat-card:hover .stat-icon { transform: scale(1.1) rotate(-5deg); }
        .fc-stat-card .stat-label {
            font-size: 0.7rem; font-weight: 600; color: var(--fc-brown-light);
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        .fc-stat-card .stat-value {
            font-family: 'Poppins', sans-serif; font-size: 1.5rem;
            font-weight: 700; color: var(--fc-brown); margin-top: 0.15rem;
            letter-spacing: -0.02em;
        }
        .fc-stat-card.balance-card {
            background: linear-gradient(135deg, var(--fc-brown), var(--fc-brown-light));
            border-color: var(--fc-brown);
        }
        .fc-stat-card.balance-card .stat-label,
        .fc-stat-card.balance-card .stat-value { color: var(--fc-white); }
        .fc-stat-card.balance-card .stat-icon { background: rgba(255,255,255,0.2); color: var(--fc-white); }
        .fc-stat-card.balance-card:hover { box-shadow: 0 8px 40px rgba(109, 78, 58, 0.25); }

        .fc-chart-container {
            background: var(--fc-white); border-radius: 1rem; padding: 1.5rem;
            border: 1px solid var(--fc-brown-border); box-shadow: var(--fc-shadow);
            margin-bottom: 1.75rem; transition: all 0.3s ease;
        }
        .fc-chart-container:hover { box-shadow: var(--fc-shadow-hover); }

        .fc-flash {
            padding: 0.75rem 1rem; border-radius: 0.5rem;
            background: rgba(5, 150, 105, 0.1); color: #059669;
            font-size: 0.85rem; margin-bottom: 1rem;
            border: 1px solid rgba(5, 150, 105, 0.2);
            animation: fadeIn 0.3s ease;
        }

        .fc-period-filter {
            display: flex; gap: 0.35rem; background: var(--fc-cream);
            padding: 0.25rem; border-radius: 0.5rem; border: 1px solid var(--fc-brown-border);
        }
        .fc-period-btn {
            padding: 0.4rem 0.85rem; border: none; border-radius: 0.35rem;
            background: transparent; color: var(--fc-brown-light); font-family: 'Poppins', sans-serif;
            font-size: 0.75rem; font-weight: 500; cursor: pointer; transition: all 0.25s ease;
        }
        .fc-period-btn:hover { color: var(--fc-brown); background: var(--fc-brown-faded); }
        .fc-period-btn.active {
            background: var(--fc-brown); color: var(--fc-white);
            box-shadow: 0 2px 8px rgba(109, 78, 58, 0.2);
        }

        @media (max-width: 1023px) {
            .fc-sidebar { transform: translateX(-100%); width: var(--sidebar-width) !important; }
            .fc-sidebar.open { transform: translateX(0); }
            .fc-sidebar.collapsed { width: var(--sidebar-width) !important; transform: translateX(-100%); }
            .fc-sidebar.collapsed.open { transform: translateX(0); }
            .fc-sidebar.collapsed .brand-text,
            .fc-sidebar.collapsed .fc-sidebar-label,
            .fc-sidebar.collapsed .fc-sidebar-item span { opacity: 1; width: auto; height: auto; }
            .fc-sidebar.collapsed .fc-sidebar-item { justify-content: flex-start; padding: 0.7rem 0.85rem; }
            .fc-main { margin-left: 0 !important; }
            .fc-sidebar-toggle { display: flex !important; }
        }
        .fc-sidebar-toggle {
            display: none; background: none; border: none;
            font-size: 1.25rem; color: var(--fc-brown); cursor: pointer; padding: 0.25rem;
        }

        .pagination { display:flex; gap:0.25rem; list-style:none; flex-wrap:wrap; justify-content:center; margin-top:1rem; }
        .pagination li a, .pagination li span {
            display:inline-flex; align-items:center; justify-content:center;
            min-width:2.25rem; height:2.25rem; padding:0 0.5rem;
            border-radius:0.375rem; font-size:0.8rem;
            color:var(--fc-brown); background:var(--fc-white);
            border:1px solid var(--fc-brown-border); text-decoration:none; transition:all 0.2s ease;
        }
        .pagination li a:hover { background:var(--fc-pink); border-color:var(--fc-pink); }
        .pagination li.active span {
            background:var(--fc-brown); color:var(--fc-white); border-color:var(--fc-brown);
        }
        .pagination li.disabled span { opacity:0.4; }
        .fc-toast-container { position: fixed; top: 1.25rem; right: 1.25rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.75rem; pointer-events: none; max-width: 420px; width: 100%; }
        .fc-toast { pointer-events: auto; display: flex; align-items: center; gap: 0.75rem; padding: 0.9rem 1.25rem; border-radius: 0.75rem; background: var(--fc-white); box-shadow: 0 8px 32px rgba(109,78,58,0.18); border: 1px solid var(--fc-brown-border); font-size: 0.85rem; color: var(--fc-brown); animation: toastIn 0.4s ease forwards; min-width: 280px; }
        .fc-toast.toast-out { animation: toastOut 0.3s ease forwards; }
        .fc-toast .toast-icon { width: 1.75rem; height: 1.75rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.8rem; }
        .fc-toast.toast-success .toast-icon { background: rgba(5,150,105,0.1); color: #059669; }
        .fc-toast.toast-error .toast-icon { background: rgba(220,38,38,0.1); color: #dc2626; }
        .fc-toast .toast-close { margin-left: auto; background: none; border: none; color: var(--fc-brown-light); cursor: pointer; font-size: 1rem; padding: 0.15rem; line-height: 1; transition: color 0.2s; }
        .fc-toast .toast-close:hover { color: var(--fc-brown); }
        @keyframes toastIn { from { opacity: 0; transform: translateX(100%) scale(0.9); } to { opacity: 1; transform: translateX(0) scale(1); } }
        @keyframes toastOut { from { opacity: 1; transform: translateX(0) scale(1); } to { opacity: 0; transform: translateX(100%) scale(0.9); } }
    </style>
</head>
<body>
    <div class="fc-layout">
        <aside class="fc-sidebar" id="fcSidebar">
            <div class="fc-sidebar-brand">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Fatimah Collection" class="logo-img">
                <div class="brand-text">
                    <div class="name">Fatimah Collection</div>
                    <div class="sub">Sistem Arus Kas</div>
                </div>
            </div>
            <nav class="fc-sidebar-nav">
                <div class="fc-sidebar-label">Menu Utama</div>
                <a href="<?php echo e(route('dashboard')); ?>" class="fc-sidebar-item <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <i class="fas fa-th-large"></i> <span>Dashboard</span>
                </a>
                <a href="<?php echo e(route('income')); ?>" class="fc-sidebar-item <?php echo e(request()->routeIs('income') ? 'active' : ''); ?>">
                    <i class="fas fa-arrow-down"></i> <span>Pemasukan</span>
                </a>
                <a href="<?php echo e(route('expense')); ?>" class="fc-sidebar-item <?php echo e(request()->routeIs('expense') ? 'active' : ''); ?>">
                    <i class="fas fa-arrow-up"></i> <span>Pengeluaran</span>
                </a>
                <a href="<?php echo e(route('reports')); ?>" class="fc-sidebar-item <?php echo e(request()->routeIs('reports') ? 'active' : ''); ?>">
                    <i class="fas fa-file-alt"></i> <span>Laporan</span>
                </a></nav>
            <button class="fc-sidebar-collapse-btn" onclick="toggleCollapse()" title="">
                <i class="fas fa-chevron-left"></i>
            </button>
        </aside>

        <div class="fc-main">
            <header class="fc-topbar">
                <button class="fc-sidebar-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-title"><?php echo e($title ?? 'Dashboard'); ?></div>
                <div class="topbar-right">
                    <span class="date-display"><?php echo e(now()->format('l, d F Y')); ?></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>
            <main class="fc-content">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('message')): ?>
                    <div id="fcFlashData" data-message="<?php echo e(session('message')); ?>" style="display:none"></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php echo e($slot); ?>

            </main>
        </div>
    </div>

    <script>
        function toggleCollapse() {
            const sidebar = document.getElementById('fcSidebar');
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            document.getElementById('fcSidebar').classList.add('collapsed');
        }

        function toggleSidebar() {
            document.getElementById('fcSidebar').classList.toggle('open');
        }
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('fcSidebar');
            const toggle = document.querySelector('.fc-sidebar-toggle');
            if (window.innerWidth < 1024 && sidebar.classList.contains('open') && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    </script>
    <div id="fcToastContainer" class="fc-toast-container"></div>
    <script>
        function showToast(message, type) {
            type = type || 'success';
            var container = document.getElementById('fcToastContainer');
            if (!container) return;
            var icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
            var toast = document.createElement('div');
            toast.className = 'fc-toast toast-' + type;
            toast.innerHTML = '<div class="toast-icon"><i class="fas ' + (icons[type] || icons.success) + '"></i></div><span>' + message + '</span><button class="toast-close" onclick="dismissToast(this)"><i class="fas fa-times"></i></button>';
            container.appendChild(toast);
            setTimeout(function() { dismissToast(toast); }, 4000);
        }
        function dismissToast(el) {
            var toast = el.tagName === 'DIV' ? el : el.closest('.fc-toast');
            if (!toast) return;
            toast.classList.add('toast-out');
            setTimeout(function() { if (toast.parentNode) toast.parentNode.removeChild(toast); }, 300);
        }
        document.addEventListener('livewire:navigated', function() {
            var flash = document.getElementById('fcFlashData');
            if (flash) {
                showToast(flash.getAttribute('data-message'), 'success');
                setTimeout(function() { if (flash.parentNode) flash.parentNode.removeChild(flash); }, 100);
            }
        });
        window.addEventListener('toast', function(event) {
            showToast(event.detail.message, event.detail.type || 'success');
        });
    </script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\arus-kas-fatimah\arus-kas-fatimah\resources\views/layouts/cashflow.blade.php ENDPATH**/ ?>