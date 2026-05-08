<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Undangan - Admin</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        :root { --primary: #4f46e5; --bg-admin: #f1f5f9; --card-bg: #ffffff; --text-main: #0f172a; --border: #e2e8f0; }
        body { margin: 0; font-family: 'Inter', sans-serif; background-color: var(--bg-admin); padding: 2rem; color: var(--text-main); }
        .container { max-width: 1100px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
        .header h1 { margin: 0; font-size: 1.75rem; }
        .header-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center; }
        .user-info { font-size: 0.875rem; color: var(--text-main); background: white; padding: 0.4rem 0.9rem; border-radius: 999px; border: 1px solid var(--border); display: flex; align-items: center; gap: 0.4rem; }
        .btn { background-color: var(--primary); color: white; padding: 0.6rem 1.2rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; font-size: 0.9rem; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.4rem; border: none; cursor: pointer; }
        .btn-settings { background-color: #64748b; }
        .btn-edit { background-color: #f59e0b; }
        .btn-view { background-color: var(--primary); }
        .btn-logout { background-color: #ef4444; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 0.75rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.07); }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--border); }
        th { background-color: #f8fafc; font-weight: 600; color: #475569; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #f8fafc; }
        .badge { display: inline-block; background: #e0e7ff; color: #4338ca; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
        .action-links { display: flex; gap: 0.5rem; }
        @media (max-width: 768px) {
            body { padding: 1rem; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
            .header { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>📋 Daftar Undangan</h1>
                <p style="margin: 0.25rem 0 0; color: #64748b; font-size: 0.95rem;">Kelola seluruh surat undangan resmi instansi.</p>
            </div>
            <div class="header-actions">
                <span class="user-info">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    {{ auth()->user()->name }}
                </span>
                <a href="{{ route('admin.settings.index') }}" class="btn btn-settings">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    Pengaturan Instansi
                </a>
                <a href="{{ route('admin.invitations.create') }}" class="btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Buat Undangan Baru
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-logout">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 1rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border: 1px solid #86efac;">
                ✓ {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Subjek / Perihal</th>
                    <th>Jml Penerima</th>
                    <th>Tanggal Acara</th>
                    <th>Kehadiran</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invitations as $invitation)
                <tr>
                    <td style="font-weight: 600;">{{ $invitation->subject }}</td>
                    <td><span class="badge">{{ $invitation->recipients->count() }} orang</span></td>
                    <td>{{ $invitation->event_date->translatedFormat('d M Y, H:i') }}</td>
                    <td>
                        @php
                            $attended = $invitation->recipients->whereNotNull('attended_at')->count();
                            $total = $invitation->recipients->count();
                        @endphp
                        @if($total > 0)
                            <span style="color: {{ $attended == $total ? '#16a34a' : '#64748b' }}; font-weight: 500;">
                                {{ $attended }}/{{ $total }}
                            </span>
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <div class="action-links" style="justify-content: flex-end;">
                            <a href="{{ route('invitations.show', $invitation->id) }}" class="btn btn-view" style="padding: 0.4rem 0.9rem; font-size: 0.85rem;">Lihat</a>
                            <a href="{{ route('admin.invitations.edit', $invitation->id) }}" class="btn btn-edit" style="padding: 0.4rem 0.9rem; font-size: 0.85rem;">Edit</a>
                        </div>
                    </td>
                </tr>
                @endforeach
                @if($invitations->isEmpty())
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b; padding: 3rem;">
                        Belum ada undangan yang dibuat. <a href="{{ route('admin.invitations.create') }}" style="color: var(--primary); font-weight: 600;">Buat Sekarang</a>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>
