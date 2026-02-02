<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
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
            background: #2ecc71;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }

        .user-details {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }

        .user-details h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .user-field {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .user-field:last-child {
            border-bottom: none;
        }

        .user-field label {
            font-weight: 600;
            color: #333;
        }

        .user-field value {
            color: #666;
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

        .info-box {
            background: #e8f4f8;
            border-left: 4px solid #3498db;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            color: #2c3e50;
        }

        .info-box strong {
            color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>👤 User Dashboard</h1>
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
            <p>Anda telah berhasil login sebagai pengguna biasa dengan role: <span class="badge">{{ strtoupper(auth()->user()->role) }}</span></p>
            <p style="margin-top: 15px;">Halaman ini adalah dashboard pribadi Anda. Di sini Anda dapat melihat informasi profil dan mengakses fitur-fitur yang tersedia untuk pengguna.</p>
        </div>

        <div class="user-details">
            <h3>📋 Informasi Profil</h3>
            <div class="user-field">
                <label>Nama:</label>
                <value>{{ auth()->user()->name }}</value>
            </div>
            <div class="user-field">
                <label>Email:</label>
                <value>{{ auth()->user()->email }}</value>
            </div>
            <div class="user-field">
                <label>Role:</label>
                <value><span class="badge">{{ strtoupper(auth()->user()->role) }}</span></value>
            </div>
            <div class="user-field">
                <label>Bergabung sejak:</label>
                <value>{{ auth()->user()->created_at->translatedFormat('d F Y H:i') }}</value>
            </div>

            <div class="info-box">
                <strong>ℹ️ Catatan:</strong> Akun Anda memiliki akses terbatas. Untuk mengakses fitur administratif, hubungi administrator sistem.
            </div>
        </div>

        <h3 style="color: #333; margin: 30px 0 20px;">Menu Pengguna</h3>
        <div class="menu">
            <div class="menu-item">
                <div style="font-size: 32px; margin-bottom: 10px;">👤</div>
                <h3>Profil Saya</h3>
                <p>Lihat dan edit profil</p>
            </div>
            <div class="menu-item">
                <div style="font-size: 32px; margin-bottom: 10px;">🔐</div>
                <h3>Ubah Password</h3>
                <p>Keamanan akun</p>
            </div>
            <div class="menu-item">
                <div style="font-size: 32px; margin-bottom: 10px;">📧</div>
                <h3>Notifikasi</h3>
                <p>Atur preferensi notifikasi</p>
            </div>
            <div class="menu-item">
                <div style="font-size: 32px; margin-bottom: 10px;">❓</div>
                <h3>Bantuan</h3>
                <p>Hubungi dukungan teknis</p>
            </div>
        </div>
    </div>
</body>
</html>
