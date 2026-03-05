<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pendakian</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg-base: #0d1117;
            --bg-surface: #161b22;
            --bg-elevated: #1c2330;
            --bg-card: #21262d;
            --border: #30363d;
            --border-light: #3d444d;
            --accent-green: #3fb950;
            --accent-teal: #39d0c8;
            --accent-blue: #58a6ff;
            --accent-amber: #e3b341;
            --accent-red: #f85149;
            --accent-purple: #bc8cff;
            --text-primary: #e6edf3;
            --text-secondary: #8b949e;
            --text-muted: #6e7681;
            --sidebar-w: 240px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-base);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }

        .logo-mark {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-blue));
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .logo-text {
            font-family: 'Sora', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.3px;
        }

        .logo-sub {
            font-size: 10px;
            color: var(--text-muted);
            font-weight: 400;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            padding: 20px 12px;
            flex: 1;
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 0 8px;
            margin-bottom: 8px;
            margin-top: 16px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all .18s ease;
            text-decoration: none;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: var(--bg-elevated);
            color: var(--text-primary);
        }

        .nav-item.active {
            background: rgba(57, 208, 200, .12);
            color: var(--accent-teal);
        }

        .nav-item .nav-icon {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--border);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--accent-red);
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            transition: background .18s;
            font-family: inherit;
        }

        .logout-btn:hover {
            background: rgba(248, 81, 73, .1);
        }

        /* ── MAIN ── */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── HEADER ── */
        .header {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .header-brand {
            font-family: 'Sora', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.3px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-date {
            font-size: 12px;
            color: var(--text-muted);
        }

        .notif-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            display: grid;
            place-items: center;
            cursor: pointer;
            color: var(--text-secondary);
            font-size: 16px;
            transition: all .18s;
        }

        .notif-btn:hover {
            border-color: var(--accent-teal);
            color: var(--accent-teal);
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 6px 12px 6px 6px;
            cursor: pointer;
            transition: border-color .18s;
        }

        .user-chip:hover {
            border-color: var(--border-light);
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-blue));
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .user-info .user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1;
        }

        .user-info .user-role {
            font-size: 10.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* ── CONTENT ── */
        .content {
            padding: 28px;
            flex: 1;
        }

        .page-title {
            font-family: 'Sora', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            position: relative;
            overflow: hidden;
            transition: border-color .2s, transform .2s;
            cursor: default;
        }

        .stat-card:hover {
            border-color: var(--border-light);
            transform: translateY(-2px);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
        }

        .stat-card.green::before {
            background: var(--accent-green);
        }

        .stat-card.teal::before {
            background: var(--accent-teal);
        }

        .stat-card.blue::before {
            background: var(--accent-blue);
        }

        .stat-card.amber::before {
            background: var(--accent-amber);
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .stat-label {
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: grid;
            place-items: center;
            font-size: 16px;
        }

        .stat-card.green .stat-icon {
            background: rgba(63, 185, 80, .15);
            color: var(--accent-green);
        }

        .stat-card.teal .stat-icon {
            background: rgba(57, 208, 200, .15);
            color: var(--accent-teal);
        }

        .stat-card.blue .stat-icon {
            background: rgba(88, 166, 255, .15);
            color: var(--accent-blue);
        }

        .stat-card.amber .stat-icon {
            background: rgba(227, 179, 65, .15);
            color: var(--accent-amber);
        }

        .stat-value {
            font-family: 'Sora', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1;
            margin-bottom: 6px;
        }

        .stat-change {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11.5px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 20px;
        }

        .stat-change.up {
            background: rgba(63, 185, 80, .12);
            color: var(--accent-green);
        }

        .stat-change.down {
            background: rgba(248, 81, 73, .12);
            color: var(--accent-red);
        }

        /* ── CHARTS ── */
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 28px;
        }

        .chart-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
        }

        .chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .chart-subtitle {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .chart-badge {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 20px;
        }

        .chart-badge.teal {
            background: rgba(57, 208, 200, .15);
            color: var(--accent-teal);
        }

        .chart-badge.blue {
            background: rgba(88, 166, 255, .15);
            color: var(--accent-blue);
        }

        .chart-wrap {
            position: relative;
            height: 210px;
        }

        /* ── TABLE SECTION ── */
        .table-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
        }

        .table-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .table-desc {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 7px 12px;
            transition: border-color .18s;
        }

        .search-box:focus-within {
            border-color: var(--accent-teal);
        }

        .search-box input {
            background: none;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: var(--text-primary);
            width: 180px;
        }

        .search-box input::placeholder {
            color: var(--text-muted);
        }

        .search-icon {
            color: var(--text-muted);
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: var(--bg-elevated);
            padding: 11px 22px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .15s;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: var(--bg-elevated);
        }

        tbody td {
            padding: 13px 22px;
            font-size: 13.5px;
            color: var(--text-secondary);
        }

        .td-name {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar-sm {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
            color: #fff;
        }

        .name-text {
            font-weight: 600;
            color: var(--text-primary);
        }

        .badge-origin {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            background: var(--bg-elevated);
            color: var(--text-secondary);
            border: 1px solid var(--border);
        }

        .badge-guide {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            background: rgba(88, 166, 255, .1);
            color: var(--accent-blue);
        }

        .date-cell {
            color: var(--text-secondary);
            font-size: 13px;
        }

        /* Animations */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card {
            animation: fadeUp .45s ease both;
        }

        .stat-card:nth-child(1) {
            animation-delay: .05s;
        }

        .stat-card:nth-child(2) {
            animation-delay: .10s;
        }

        .stat-card:nth-child(3) {
            animation-delay: .15s;
        }

        .stat-card:nth-child(4) {
            animation-delay: .20s;
        }

        .charts-grid {
            animation: fadeUp .45s .25s ease both;
        }

        .table-card {
            animation: fadeUp .45s .35s ease both;
        }

        /* Avatar colors */
        .av-1 {
            background: linear-gradient(135deg, #39d0c8, #58a6ff);
        }

        .av-2 {
            background: linear-gradient(135deg, #3fb950, #39d0c8);
        }

        .av-3 {
            background: linear-gradient(135deg, #e3b341, #f85149);
        }

        .av-4 {
            background: linear-gradient(135deg, #bc8cff, #58a6ff);
        }

        .av-5 {
            background: linear-gradient(135deg, #f85149, #e3b341);
        }

        .av-6 {
            background: linear-gradient(135deg, #58a6ff, #bc8cff);
        }

        .table-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .pagination {
            display: flex;
            gap: 4px;
        }

        .page-btn {
            padding: 4px 10px;
            border-radius: 6px;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            font-size: 12.5px;
            cursor: pointer;
            transition: all .15s;
            font-family: inherit;
        }

        .page-btn:hover,
        .page-btn.active {
            background: rgba(57, 208, 200, .15);
            border-color: var(--accent-teal);
            color: var(--accent-teal);
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-mark">
                <div class="logo-icon">⛰️</div>
                <div>
                    <div class="logo-text">SummitAdmin</div>
                    <div class="logo-sub">Manajemen Pendakian</div>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Core</div>
            <a href="#" class="nav-item active">
                <span class="nav-icon">📊</span> Dashboard
            </a>

            <div class="nav-section-label">Data</div>
            <a href="#" class="nav-item">
                <span class="nav-icon">🧗</span> Pendaki
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">🎫</span> Tiket
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">🪖</span> Guide
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">🗺️</span> Jalur Pendakian
            </a>

            <div class="nav-section-label">Laporan</div>
            <a href="#" class="nav-item">
                <span class="nav-icon">📈</span> Statistik
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">💰</span> Keuangan
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <span>🚪</span> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">

        <!-- HEADER -->
        <header class="header">
            <div class="header-brand">Admin</div>
            <div class="header-right">
                <span class="header-date" id="headerDate"></span>
                <div class="notif-btn">🔔</div>
                <div class="user-chip">
                    <div class="user-avatar" id="userAvatarInitial">A</div>
                    <div class="user-info">
                        <div class="user-name">{{ auth('admin')->user()->name }}</div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="content">

            <div class="page-title">Dashboard</div>
            <div class="page-subtitle">Selamat datang kembali, {{ auth('admin')->user()->name }}. Berikut ringkasan
                aktivitas hari ini.</div>

            <!-- STAT CARDS -->
            <div class="stats-grid">
                <div class="stat-card green">
                    <div class="stat-header">
                        <span class="stat-label">Total Pendaki</span>
                        <div class="stat-icon">🧗</div>
                    </div>
                    <div class="stat-value">{{ count($climbings) }}</div>
                </div>

                <div class="stat-card teal">
                    <div class="stat-header">
                        <span class="stat-label">Tiket Terjual</span>
                        <div class="stat-icon">🎫</div>
                    </div>
                    <div class="stat-value">
                        <div class="stat-value">{{ count($climbings) }}</div>
                    </div>
                </div>

                <div class="stat-card blue">
                    <div class="stat-header">
                        <span class="stat-label">Jumlah Guide</span>
                        <div class="stat-icon">🪖</div>
                    </div>
                    <div class="stat-value">{{ count($guides) }}</div>
                </div>

                <div class="stat-card amber">
                    <div class="stat-header">
                        <span class="stat-label">Akumulasi Penjualan</span>
                        <div class="stat-icon">💰</div>
                    </div>
                    <div class="stat-value" style="font-size:20px">Rp.
                        {{ number_format($income->sum('income'), 0, ',', '.') }}</div>
                </div>
            </div>

            <!-- CHARTS -->
            <div class="charts-grid">
                <!-- Daily -->
                <div class="chart-card">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">Penjualan Tiket Harian</div>
                            <div class="chart-subtitle">14 hari terakhir</div>
                        </div>
                        <span class="chart-badge teal">Harian</span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="dailyChart"></canvas>
                    </div>
                </div>

                <!-- Monthly -->
                <div class="chart-card">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">Penjualan Tiket Bulanan</div>
                            <div class="chart-subtitle">Januari – Desember 2024</div>
                        </div>
                        <span class="chart-badge blue">Bulanan</span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="table-card">
                <div class="table-header">
                    <div>
                        <div class="table-title">Daftar Pendaki Terdaftar</div>
                        <div class="table-desc">Semua pendaki yang telah melakukan registrasi</div>
                    </div>
                    <div class="search-box">
                        <span class="search-icon">🔍</span>
                        <input type="text" placeholder="Cari pendaki...">
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Asal</th>
                            <th>Tiket</th>
                            <th>Tanggal Naik</th>
                            <th>Tanggal Turun</th>
                            <th>Penanggung Jawab (Guide)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($climbings as $climbing)
                            <tr>
                                <td style="color:var(--text-muted);font-size:12px">
                                    {{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                                </td>
                                <td>
                                    <div class="td-name">
                                        @if ($climbing->status == 'climbing')
                                            <div class="avatar-sm av-3">CL</div>
                                        @else
                                            <div class="avatar-sm av-2">DN</div>
                                        @endif
                                        <span class="name-text">{{ $climbing->name }}</span>
                                    </div>
                                </td>
                                <td><span class="badge-origin">{{ $climbing->residence }}</span></td>
                                <td><span class="badge-ticket">{{ $climbing->ticket->name }}</span></td>
                                <td class="date-cell">
                                    {{ \Carbon\Carbon::parse($climbing->check_in_date)->format('d M Y') }}</td>
                                <td class="date-cell">
                                    @if ($climbing->check_out_date)
                                        {{ \Carbon\Carbon::parse($climbing->check_out_date)->format('d M Y') }}
                                    @else
                                        Belum Turun
                                    @endif
                                </td>
                                <td><span class="badge-guide">{{ $climbing->group->guide->name }}</span></td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>

                <div class="table-footer">
                    <span>Menampilkan 1–6 dari 1.284 pendaki</span>
                    <div class="pagination">
                        <button class="page-btn active">1</button>
                        <button class="page-btn">2</button>
                        <button class="page-btn">3</button>
                        <button class="page-btn">›</button>
                    </div>
                </div>
            </div>

        </div><!-- /content -->
    </div><!-- /main -->

    <script>
        // Header date
        const d = new Date();
        document.getElementById('headerDate').textContent =
            d.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

        // Avatar initial from rendered name
        const nameEl = document.querySelector('.user-name');
        if (nameEl) {
            const parts = nameEl.textContent.trim().split(' ');
            document.getElementById('userAvatarInitial').textContent =
                parts.length >= 2 ? parts[0][0] + parts[1][0] : parts[0][0];
        }

        // ── Chart defaults ──
        Chart.defaults.color = '#8b949e';
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

        const gridColor = 'rgba(48,54,61,0.8)';

        // ── Daily Chart ──
        new Chart(document.getElementById('dailyChart'), {
            type: 'line',
            data: {
                labels: ['19/1', '20/1', '21/1', '22/1', '23/1', '24/1', '25/1', '26/1', '27/1', '28/1', '29/1',
                    '30/1', '31/1', '1/2'
                ],
                datasets: [{
                    label: 'Tiket Terjual',
                    data: [42, 58, 35, 70, 55, 90, 67, 82, 48, 75, 60, 95, 88, 110],
                    borderColor: '#39d0c8',
                    backgroundColor: 'rgba(57,208,200,0.08)',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#39d0c8',
                    pointBorderColor: '#0d1117',
                    pointBorderWidth: 2,
                    tension: 0.45,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            font: {
                                size: 10.5
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            font: {
                                size: 10.5
                            }
                        },
                        beginAtZero: true
                    }
                }
            }
        });

        // ── Monthly Chart ──
        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Tiket Terjual',
                    data: [320, 410, 380, 510, 620, 750, 820, 790, 670, 580, 490, 847],
                    backgroundColor: (ctx) => {
                        const i = ctx.dataIndex;
                        const colors = [
                            'rgba(88,166,255,0.5)', 'rgba(88,166,255,0.5)', 'rgba(88,166,255,0.5)',
                            'rgba(88,166,255,0.5)', 'rgba(88,166,255,0.5)', 'rgba(88,166,255,0.5)',
                            'rgba(88,166,255,0.5)', 'rgba(88,166,255,0.5)', 'rgba(88,166,255,0.5)',
                            'rgba(88,166,255,0.5)', 'rgba(88,166,255,0.5)', 'rgba(88,166,255,0.85)',
                        ];
                        return colors[i];
                    },
                    borderColor: 'rgba(88,166,255,0.9)',
                    borderWidth: 1,
                    borderRadius: 5,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            font: {
                                size: 10.5
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            font: {
                                size: 10.5
                            }
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>
