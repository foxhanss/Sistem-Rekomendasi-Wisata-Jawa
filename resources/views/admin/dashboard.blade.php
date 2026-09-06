<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
        }

        .navbar {
            background: #667eea;
            color: white;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar h2 {
            font-size: 1.5rem;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logout-btn {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .logout-btn:hover {
            background-color: #dc2626;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        h1 {
            color: #1f2937;
            margin-bottom: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #3b82f6;
        }

        .stat-card h3 {
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1f2937;
        }

        .menu-section {
            background: white;
            border-radius: 0.75rem;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .menu-section h2 {
            color: #1f2937;
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .menu-item {
            display: block;
            padding: 1rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 0.5rem;
            transition: transform 0.3s, box-shadow 0.3s;
            font-weight: 600;
            text-align: center;
        }

        .menu-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .menu-item.secondary {
            background: #3b82f6;
        }

        .menu-item.info {
            background: #10b981;
        }

        .menu-item.warning {
            background: #f59e0b;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <h2>TemanTrip.Id Admin Panel</h2>
        <div class="navbar-right">
            <div class="user-info">
                <span>Halo, <strong>{{ auth()->user()->name }}</strong></span>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <h1>Dashboard Admin</h1>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Destinasi Wisata</h3>
                <div class="stat-number">{{ $totalDestinasi }}</div>
            </div>

            <div class="stat-card" style="border-left-color: #10b981;">
                <h3>Total Kategori</h3>
                <div class="stat-number">{{ $totalKategori }}</div>
            </div>

            <div class="stat-card" style="border-left-color: #f59e0b;">
                <h3>Total Konsultasi</h3>
                <div class="stat-number">{{ $totalKonsultasi }}</div>
            </div>
        </div>

        <!-- Menu Section -->
        <div class="menu-section">
            <h2>Menu Manajemen</h2>
            <div class="menu-grid">
                <a href="{{ route('admin.destinasi.index') }}" class="menu-item">
                    Kelola Destinasi
                </a>
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="menu-item info">
                    Kelola Kategori
                </a>
                <a href="{{ route('admin.gejala.index') }}" class="menu-item warning">
                    Kelola Preferensi
                </a>
                <a href="{{ route('admin.aturan.index') }}" class="menu-item">
                    Kelola Aturan
                </a>
                <a href="{{ route('admin.konsultasi.index') }}" class="menu-item">
                    Lihat Konsultasi
                </a>
                <a href="{{ route('beranda') }}" class="menu-item secondary">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div style="margin-top: 3rem; text-align: center; color: #9ca3af; font-size: 0.875rem;">
            <p>&copy; 2025 TemanTrip.Id - Sistem Rekomendasi Wisata Jawa</p>
        </div>
    </div>
</body>

</html>
