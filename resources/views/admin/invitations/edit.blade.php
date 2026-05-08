<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Undangan - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5; --primary-hover: #4338ca; --primary-light: #e0e7ff;
            --bg-body: #f1f5f9; --card-bg: #ffffff; --text-main: #0f172a;
            --text-muted: #64748b; --border: #cbd5e1; --required: #ef4444;
            --ring: rgba(79, 70, 229, 0.2);
        }
        body { margin: 0; font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: var(--text-main); line-height: 1.5; }
        .admin-container { padding: 3rem 1rem; min-height: 100vh; display: flex; justify-content: center; align-items: flex-start; }
        .form-card { background: var(--card-bg); width: 100%; max-width: 850px; padding: 3rem; border-radius: 1.25rem; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
        .form-header { margin-bottom: 2.5rem; text-align: center; border-bottom: 2px solid var(--primary-light); padding-bottom: 1.5rem; }
        .form-header h1 { font-size: 2rem; margin: 0 0 0.5rem; color: var(--primary); }
        .form-header p { color: var(--text-muted); margin: 0; }
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
        .btn-back { display: inline-flex; align-items: center; gap: 0.5rem; color: var(--text-muted); text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .btn-back:hover { color: var(--primary); }
        .section-title { font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin: 2rem 0 1.5rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border); }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: #334155; }
        .required { color: var(--required); }
        .form-control { width: 100%; padding: 0.75rem 1rem; font-size: 1rem; color: var(--text-main); background-color: #f8fafc; border: 1px solid var(--border); border-radius: 0.5rem; transition: border-color 0.15s, box-shadow 0.15s; box-sizing: border-box; }
        .form-control:focus { border-color: var(--primary); background-color: #fff; box-shadow: 0 0 0 4px var(--ring); outline: none; }
        textarea.form-control { min-height: 120px; resize: vertical; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .help-text { display: block; margin-top: 0.4rem; font-size: 0.85rem; color: var(--text-muted); }
        .btn-submit { background-color: var(--primary); color: white; padding: 0.875rem 2rem; border-radius: 0.5rem; font-weight: 600; font-size: 1.05rem; border: none; cursor: pointer; transition: all 0.2s; width: 100%; margin-top: 1.5rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
        .btn-submit:hover { background: var(--primary-hover); transform: translateY(-2px); }
        .readonly-box { background: #f8fafc; border: 1px solid var(--border); border-radius: 0.5rem; padding: 1rem 1.25rem; color: var(--text-muted); font-size: 0.95rem; }
        .readonly-box strong { color: var(--text-main); }
        @media (max-width: 768px) {
            .form-row { grid-template-columns: 1fr; gap: 1rem; }
            .form-card { padding: 1.5rem; }
            .admin-container { padding: 1rem; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="form-card">
            <div class="header-actions">
                <a href="{{ route('invitations.show', $invitation->id) }}" class="btn-back">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    Kembali ke Detail Undangan
                </a>
            </div>

            <div class="form-header">
                <h1>Edit Undangan</h1>
                <p>Perbarui detail acara pada surat undangan yang sudah dibuat.</p>
            </div>

            @if ($errors->any())
                <div style="background:#fee2e2;color:#991b1b;padding:1rem 1.25rem;border-radius:0.5rem;margin-bottom:2rem;border:1px solid #fca5a5;">
                    <strong>Terdapat kesalahan:</strong>
                    <ul style="margin: 0.5rem 0 0; padding-left: 1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.invitations.update', $invitation->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="section-title">Detail Acara &amp; Undangan</div>

                <div class="form-group">
                    <label for="subject">Perihal / Judul Undangan <span class="required">*</span></label>
                    <input type="text" name="subject" id="subject" class="form-control" value="{{ old('subject', $invitation->subject) }}" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="event_date">Tanggal &amp; Waktu Acara <span class="required">*</span></label>
                        <input type="datetime-local" name="event_date" id="event_date" class="form-control"
                            value="{{ old('event_date', $invitation->event_date->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="location">Lokasi Acara <span class="required">*</span></label>
                        <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $invitation->location) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Keterangan / Isi Undangan <span class="required">*</span></label>
                    <textarea name="description" id="description" class="form-control" required>{{ old('description', $invitation->description) }}</textarea>
                </div>

                <div class="section-title">Penomoran Surat</div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="letter_number_format">Format Nomor Surat</label>
                        <input type="text" name="letter_number_format" id="letter_number_format" class="form-control"
                            value="{{ old('letter_number_format', $invitation->letter_number_format) }}"
                            placeholder="Contoh: {NO}/UND/SMK/2026">
                        <span class="help-text">Mengubah format ini tidak akan mengubah nomor surat penerima yang sudah ada.</span>
                    </div>
                    <div class="form-group">
                        <label for="start_number">Mulai dari Angka</label>
                        <input type="number" name="start_number" id="start_number" class="form-control"
                            value="{{ old('start_number', $invitation->start_number) }}" min="1">
                    </div>
                </div>

                <div class="section-title">✍️ Tanda Tangan Pengesahan</div>

                <div class="form-group">
                    <label for="footer">Penutup / Jabatan Penandatangan <span style="font-weight:normal;color:#64748b;">(Opsional)</span></label>
                    <input type="text" name="footer" id="footer" class="form-control"
                        value="{{ old('footer', $invitation->footer) }}"
                        placeholder="Contoh: Kepala Sekolah / Kepala Dinas Pendidikan">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="signature_name">Nama Penanggung Jawab <span class="required">*</span></label>
                        <input type="text" name="signature_name" id="signature_name" class="form-control"
                            value="{{ old('signature_name', $invitation->signature_name) }}"
                            placeholder="Contoh: Drs. H. Budi Santoso, M.Pd." required>
                    </div>
                    <div class="form-group">
                        <label for="signature_nip">NIP <span style="font-weight:normal;color:#64748b;">(Opsional)</span></label>
                        <input type="text" name="signature_nip" id="signature_nip" class="form-control"
                            value="{{ old('signature_nip', $invitation->signature_nip) }}"
                            placeholder="Contoh: 19800101 200501 1 001">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</body>
</html>
