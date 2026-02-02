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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 24px;
        }

        .header .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid white;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .welcome-card h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #666;
            line-height: 1.6;
        }

        .badge {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-card h3 {
            color: #667eea;
            font-size: 32px;
            margin: 10px 0;
        }

        .stat-card p {
            color: #666;
            font-size: 14px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .menu-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .menu-item i {
            font-size: 32px;
            color: #667eea;
            margin-bottom: 10px;
        }

        .menu-item h3 {
            color: #333;
            font-size: 16px;
        }

        .menu-item p {
            color: #999;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>👨‍💼 Admin Dashboard</h1>
        <div class="user-info">
            <span>Selamat datang, <strong>{{ auth()->user()->name }}</strong></span>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
            <p>Anda login sebagai administrator dengan role: <span class="badge">{{ strtoupper(auth()->user()->role) }}</span></p>
            <p style="margin-top: 15px;">Sebagai admin, Anda memiliki akses penuh ke semua fitur sistem termasuk manajemen pengguna, pengaturan, dan laporan.</p>
        </div>

        <h3 style="color: #333; margin: 20px 0;">Statistik</h3>
        <div class="stats">
            <div class="stat-card">
                <p>Total Pengguna</p>
                <h3>{{ \App\Models\User::count() }}</h3>
                <p style="font-size: 12px; color: #999;">Terakhir update hari ini</p>
            </div>
            <div class="stat-card">
                <p>Admin</p>
                <h3>{{ \App\Models\User::where('role', 'admin')->count() }}</h3>
                <p style="font-size: 12px; color: #999;">Akun admin aktif</p>
            </div>
            <div class="stat-card">
                <p>User Biasa</p>
                <h3>{{ \App\Models\User::where('role', 'user')->count() }}</h3>
                <p style="font-size: 12px; color: #999;">Akun pengguna reguler</p>
            </div>
        </div>

        <h3 style="color: #333; margin: 30px 0 20px;">Menu Admin</h3>
        <div class="menu">
            <div class="menu-item">
                <div style="font-size: 32px; margin-bottom: 10px;">👥</div>
                <h3>Kelola Pengguna</h3>
                <p>Lihat dan kelola semua pengguna</p>
            </div>
            <div class="menu-item">
                <div style="font-size: 32px; margin-bottom: 10px;">⚙️</div>
                <h3>Pengaturan Sistem</h3>
                <p>Konfigurasi aplikasi</p>
            </div>
            <div class="menu-item">
                <div style="font-size: 32px; margin-bottom: 10px;">📊</div>
                <h3>Laporan</h3>
                <p>Lihat laporan dan analitik</p>
            </div>
            <div class="menu-item">
                <div style="font-size: 32px; margin-bottom: 10px;">📋</div>
                <h3>Log Aktivitas</h3>
                <p>Pantau aktivitas pengguna</p>
            </div>
        </div>
    </div>
</body>
</html>
