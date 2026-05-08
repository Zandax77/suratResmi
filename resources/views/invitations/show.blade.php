<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Undangan</title>
    <link rel="stylesheet" href="{{ asset('css/invitation.css') }}">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; padding: 2rem; margin: 0; color: #1e293b; }
        .card { background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); max-width: 900px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .header h2 { margin: 0; font-size: 1.5rem; }
        .btn { padding: 0.5rem 1rem; background: #2563eb; color: white; text-decoration: none; border-radius: 0.375rem; font-weight: 500; font-size: 0.875rem; }
        .btn-success { background: #16a34a; }
        .btn-secondary { background: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; font-size: 0.95rem; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 1rem 0.5rem; text-align: left; }
        th { background: #f1f5f9; font-weight: 600; color: #475569; }
        .detail-row { display: grid; grid-template-columns: 150px 1fr; margin-bottom: 0.5rem; }
        .detail-label { font-weight: 600; color: #64748b; }
        @media (max-width: 768px) {
            body { padding: 1rem; }
            .card { padding: 1.5rem; }
            .header { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .header > div { width: 100%; }
            .btn { width: 100%; text-align: center; justify-content: center; box-sizing: border-box; }
            .detail-row { grid-template-columns: 1fr; gap: 0.2rem; margin-bottom: 1rem; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
        }
    </style>
</head>
<body>
    <div class="card">
        @if (session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                {{ session('success') }}
            </div>
        @endif

        <div class="header">
            <h2>{{ $invitation->subject }}</h2>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('invitations.scanner', $invitation->id) }}" class="btn" style="background: #8b5cf6;">Buka Scanner</a>
                <a href="{{ route('invitations.print_all', $invitation->id) }}" class="btn btn-success" target="_blank">Cetak Semua</a>
                <a href="{{ route('invitations.print_attendance', $invitation->id) }}" class="btn" style="background: #eab308; color: #fff;" target="_blank">Cetak Daftar Hadir</a>
                <a href="{{ route('admin.invitations.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
        
        <div style="margin-bottom: 2rem; background: #f8fafc; padding: 1.5rem; border-radius: 0.5rem; border: 1px solid #e2e8f0;">
            <div class="detail-row">
                <span class="detail-label">Tanggal Acara</span>
                <span>{{ $invitation->event_date->translatedFormat('d F Y H:i') }} WIB</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Lokasi</span>
                <span>{{ $invitation->location }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Format Nomor</span>
                <span>{{ $invitation->letter_number_format ?? '-' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status Kehadiran</span>
                <span>{{ $invitation->recipients->whereNotNull('attended_at')->count() }} / {{ $invitation->recipients->count() }} Tamu Hadir</span>
            </div>
        </div>

        <h3>Daftar Penerima</h3>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Surat</th>
                    <th>Nama Penerima</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invitation->recipients as $idx => $recipient)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><span style="background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 0.25rem; font-family: monospace;">{{ $recipient->letter_number ?? '-' }}</span></td>
                    <td style="font-weight: 500;">{{ $recipient->name }}</td>
                    <td>
                        @if($recipient->attended_at)
                            <span style="background: #dcfce7; color: #166534; padding: 0.2rem 0.5rem; border-radius: 0.25rem; font-size: 0.85rem; font-weight: 500;">Hadir ({{ $recipient->attended_at->format('H:i') }})</span>
                        @else
                            <span style="background: #f1f5f9; color: #64748b; padding: 0.2rem 0.5rem; border-radius: 0.25rem; font-size: 0.85rem;">Belum Hadir</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <a href="{{ route('invitations.print_single', ['invitation' => $invitation->id, 'recipient' => $recipient->id]) }}" class="btn" target="_blank">Cetak</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 2rem; color: #64748b;">Belum ada penerima.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
