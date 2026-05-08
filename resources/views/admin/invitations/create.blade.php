<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Undangan Resmi - Admin</title>
    <!-- Modern Font: Inter for UI -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-light: #e0e7ff;
            --bg-body: #f1f5f9;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #cbd5e1;
            --danger: #ef4444;
            --success: #10b981;
            --ring: rgba(79, 70, 229, 0.2);
        }
        
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.5;
        }

        .admin-container {
            padding: 3rem 1rem;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .form-card {
            background: var(--card-bg);
            width: 100%;
            max-width: 850px;
            padding: 3rem;
            border-radius: 1.25rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-header {
            margin-bottom: 2.5rem;
            text-align: center;
            border-bottom: 2px solid var(--primary-light);
            padding-bottom: 1.5rem;
        }

        .form-header h1 {
            font-size: 2.25rem;
            margin: 0 0 0.5rem;
            color: var(--primary);
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        .form-header p {
            color: var(--text-muted);
            margin: 0;
            font-size: 1.05rem;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-main);
            margin: 2rem 0 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .section-title::before {
            content: "";
            display: block;
            width: 8px;
            height: 24px;
            background: var(--primary);
            border-radius: 4px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #334155;
            font-size: 0.95rem;
        }

        .form-group label .required {
            color: var(--danger);
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            font-size: 1rem;
            font-family: inherit;
            box-sizing: border-box;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background-color: #fff;
            box-shadow: 0 0 0 4px var(--ring);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .help-text {
            display: block;
            margin-top: 0.4rem;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .highlight-box {
            background-color: var(--primary-light);
            border-left: 4px solid var(--primary);
            padding: 1rem 1.25rem;
            border-radius: 0 0.5rem 0.5rem 0;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            color: var(--primary-hover);
        }

        .highlight-box b {
            color: var(--primary);
        }

        .btn {
            background-color: var(--primary);
            color: white;
            padding: 0.875rem 2rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 1.05rem;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
        }

        .btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }
        
        .btn:active {
            transform: translateY(0);
        }

        /* File input styling */
        input[type=file]::file-selector-button {
            margin-right: 1rem;
            border: none;
            background: var(--primary-light);
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            color: var(--primary-hover);
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }
        input[type=file]::file-selector-button:hover {
            background: #c7d2fe;
        }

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
            <div class="form-header">
                <h1>Buat Undangan Resmi</h1>
                <p>Isi formulir berikut untuk menghasilkan dokumen undangan dan daftar penerima.</p>
            </div>

            <form action="{{ route('admin.invitations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @php $setting = \App\Models\Setting::first(); @endphp

                @if(!$setting?->letterhead)
                <div style="background:#fef9c3;border:1px solid #facc15;color:#854d0e;padding:1rem 1.25rem;border-radius:0.5rem;margin-bottom:2rem;font-size:0.95rem;">
                    ⚠️ <strong>Perhatian:</strong> Kop Surat instansi belum diatur.
                    <a href="{{ route('admin.settings.index') }}" style="color:#1d4ed8;font-weight:600;">Atur Kop Surat &amp; Logo</a> terlebih dahulu agar surat tampil lengkap.
                </div>
                @else
                <div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:1rem 1.25rem;border-radius:0.5rem;margin-bottom:2rem;font-size:0.95rem;">
                    ✓ <strong>Kop Surat</strong> akan otomatis menggunakan data instansi yang telah diatur.
                    <a href="{{ route('admin.settings.index') }}" style="color:#166534;font-weight:600;text-decoration:underline;">Ubah Pengaturan Instansi</a>
                </div>
                @endif

                <div class="section-title">Detail Acara & Undangan</div>

                <div class="form-group">
                    <label for="subject">Perihal / Judul Undangan <span class="required">*</span></label>
                    <input type="text" name="subject" id="subject" class="form-control" placeholder="Contoh: Undangan Rapat Evaluasi Belajar" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="event_date">Tanggal & Waktu Acara <span class="required">*</span></label>
                        <input type="datetime-local" name="event_date" id="event_date" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="location">Lokasi Acara <span class="required">*</span></label>
                        <input type="text" name="location" id="location" class="form-control" placeholder="Contoh: Aula Serbaguna Lantai 2" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Keterangan Singkat / Isi Undangan <span class="required">*</span></label>
                    <textarea name="description" id="description" class="form-control" placeholder="Tuliskan pesan pembuka, tujuan kegiatan, dan inti undangan di sini..." required></textarea>
                </div>

                <div class="section-title">Penomoran & Penerima Surat</div>
                
                <div class="highlight-box">
                    💡 <b>Tips Penerima Masal:</b> Jika Anda mengunggah file Excel, maka input <i>"Kepada / Penerima (Manual)"</i> akan otomatis diabaikan. Pastikan daftar nama pada Excel berada di <b>kolom pertama</b>.
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="letter_number_format">Format Nomor Surat <span class="text-muted" style="font-weight: normal">(Opsional)</span></label>
                        <input type="text" name="letter_number_format" id="letter_number_format" class="form-control" placeholder="Contoh: {NO}/UND/SMK/2026">
                        <span class="help-text">Ketik <b>{NO}</b> di posisi angka. Sistem akan otomatis mengisi angka berurut (001, 002, dst).</span>
                    </div>

                    <div class="form-group">
                        <label for="start_number">Mulai dari Angka <span class="text-muted" style="font-weight: normal">(Opsional)</span></label>
                        <input type="number" name="start_number" id="start_number" class="form-control" value="1" min="1">
                        <span class="help-text">Nomor awal untuk urutan surat.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="excel_file" style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Upload Daftar Penerima Excel <span class="text-muted" style="font-weight: normal">(Khusus Undangan Masal)</span></span>
                        <a href="{{ route('invitations.template') }}" style="color: var(--primary); font-size: 0.85rem; font-weight: normal; text-decoration: underline;">Unduh Template Excel</a>
                    </label>
                    <input type="file" name="excel_file" id="excel_file" class="form-control" accept=".xlsx, .xls, .csv">
                </div>

                <div class="form-group">
                    <label for="recipient">Kepada / Penerima (Manual)</label>
                    <input type="text" name="recipient" id="recipient" class="form-control" placeholder="Contoh: Bapak/Ibu Orang Tua Siswa">
                    <span class="help-text">Hanya digunakan jika Anda <b>tidak</b> mengunggah file Excel di atas.</span>
                </div>

                <div class="section-title">✍️ Tanda Tangan Pengesahan</div>

                <div class="form-group">
                    <label for="footer">Penutup / Jabatan Penandatangan <span class="text-muted" style="font-weight:normal">(Opsional)</span></label>
                    <input type="text" name="footer" id="footer" class="form-control"
                        value="{{ old('footer') }}"
                        placeholder="Contoh: Kepala Sekolah / Kepala Dinas Pendidikan">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="signature_name">Nama Penanggung Jawab <span class="required">*</span></label>
                        <input type="text" name="signature_name" id="signature_name" class="form-control"
                            value="{{ old('signature_name') }}"
                            placeholder="Contoh: Drs. H. Budi Santoso, M.Pd." required>
                    </div>
                    <div class="form-group">
                        <label for="signature_nip">NIP <span class="text-muted" style="font-weight:normal">(Opsional)</span></label>
                        <input type="text" name="signature_nip" id="signature_nip" class="form-control"
                            value="{{ old('signature_nip') }}"
                            placeholder="Contoh: 19800101 200501 1 001">
                    </div>
                </div>

                <div style="margin-top: 3rem;">
                    <button type="submit" class="btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        Buat &amp; Generate Surat Undangan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
