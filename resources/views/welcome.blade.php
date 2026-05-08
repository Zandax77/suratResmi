<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Undangan Resmi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar {
            padding: 1.5rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .logo {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .hero {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 4rem 2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #0f172a 0%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p {
            font-size: 1.25rem;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            max-width: 600px;
            line-height: 1.6;
        }
        .btn-primary {
            display: inline-block;
            background-color: var(--primary);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 999px;
            font-size: 1.125rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 4px 14px 0 rgba(79, 70, 229, 0.39);
        }
        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.23);
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            padding: 4rem 3rem;
            background: white;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            box-sizing: border-box;
        }
        .feature-card {
            padding: 2rem;
            border-radius: 1rem;
            background: var(--bg);
            border: 1px solid #e2e8f0;
            text-align: left;
        }
        .feature-icon {
            width: 48px;
            height: 48px;
            background: #e0e7ff;
            color: var(--primary);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .feature-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }
        .feature-desc {
            color: var(--text-muted);
            line-height: 1.5;
        }
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .navbar { padding: 1rem 1.5rem; }
            .features { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="/" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            e-Undangan
        </a>
        <a href="{{ route('admin.invitations.index') }}" class="btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.95rem;">Dashboard Admin</a>
    </nav>

    <main class="hero">
        <h1>Kelola Undangan Resmi dengan Mudah & Profesional</h1>
        <p>Sistem terpadu untuk membuat, mendistribusikan, dan melacak kehadiran tamu undangan instansi Anda secara real-time dengan teknologi QR Code.</p>
        <a href="{{ route('admin.invitations.index') }}" class="btn-primary">Mulai Gunakan Sekarang</a>
    </main>

    <div style="background: white;">
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">✨</div>
                <div class="feature-title">Desain Standar Resmi</div>
                <div class="feature-desc">Template surat undangan yang telah disesuaikan dengan standar margin dan format surat resmi instansi pemerintahan.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <div class="feature-title">Import Masal (Excel)</div>
                <div class="feature-desc">Tidak perlu input satu per satu. Cukup upload file Excel berisi ratusan daftar nama tamu, sistem akan memprosesnya dalam hitungan detik.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <div class="feature-title">Presensi QR Code</div>
                <div class="feature-desc">Setiap undangan dilengkapi QR Code unik. Pindai saat tamu tiba untuk otomatis mencatat waktu kehadiran secara akurat.</div>
            </div>
        </div>
    </div>
</body>
</html>
