<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Instansi - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5; --primary-hover: #4338ca; --primary-light: #e0e7ff;
            --bg-body: #f1f5f9; --card-bg: #ffffff; --text-main: #0f172a;
            --text-muted: #64748b; --border: #cbd5e1; --ring: rgba(79, 70, 229, 0.2);
        }
        body { margin: 0; font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: var(--text-main); line-height: 1.5; }
        .admin-container { padding: 3rem 1rem; min-height: 100vh; display: flex; justify-content: center; align-items: flex-start; }
        .form-card { background: var(--card-bg); width: 100%; max-width: 750px; padding: 3rem; border-radius: 1.25rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .form-header { margin-bottom: 2.5rem; text-align: center; border-bottom: 2px solid var(--primary-light); padding-bottom: 1.5rem; }
        .form-header h1 { font-size: 2rem; margin: 0 0 0.5rem; color: var(--primary); }
        .form-header p { color: var(--text-muted); margin: 0; font-size: 0.95rem; }
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .btn-back { display: inline-flex; align-items: center; gap: 0.5rem; color: var(--text-muted); text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .btn-back:hover { color: var(--primary); }
        .section-title { font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin: 2rem 0 1.5rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 0.5rem; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: #334155; font-size: 0.95rem; }
        .form-control { width: 100%; padding: 0.75rem 1rem; font-size: 1rem; color: var(--text-main); background-color: #f8fafc; border: 1.5px solid var(--border); border-radius: 0.5rem; transition: all 0.15s; box-sizing: border-box; font-family: inherit; }
        .form-control:focus { border-color: var(--primary); background-color: #fff; box-shadow: 0 0 0 4px var(--ring); outline: none; }
        .form-control.is-invalid { border-color: #ef4444; background-color: #fff5f5; }
        textarea.form-control { min-height: 120px; resize: vertical; }
        .help-text { display: block; margin-top: 0.4rem; font-size: 0.82rem; color: var(--text-muted); }
        .invalid-feedback { display: block; margin-top: 0.35rem; font-size: 0.82rem; color: #dc2626; font-weight: 500; }
        .btn-submit { background-color: var(--primary); color: white; padding: 0.9rem 2rem; border-radius: 0.5rem; font-weight: 700; font-size: 1.05rem; border: none; cursor: pointer; transition: all 0.2s; width: 100%; margin-top: 2rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; box-shadow: 0 4px 14px rgba(79,70,229,0.25); }
        .btn-submit:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(79,70,229,0.35); }
        input[type=file]::file-selector-button { margin-right: 1rem; border: none; background: var(--primary-light); padding: 0.5rem 1rem; border-radius: 0.25rem; color: var(--primary-hover); cursor: pointer; font-weight: 600; transition: background 0.2s; font-family: inherit; }
        input[type=file]::file-selector-button:hover { background: #c7d2fe; }
        .logo-preview { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.25rem; background: #f8fafc; border: 1px dashed var(--border); border-radius: 0.5rem; margin-bottom: 1rem; }
        .logo-preview img { max-height: 70px; max-width: 200px; object-fit: contain; }
        .logo-preview span { font-size: 0.85rem; color: var(--text-muted); }
        @media (max-width: 768px) { .form-card { padding: 1.5rem; } .admin-container { padding: 1rem; } }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="form-card">
            <div class="header-actions">
                <a href="{{ route('admin.invitations.index') }}" class="btn-back">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    Kembali ke Dashboard
                </a>
            </div>

            <div class="form-header">
                <h1>⚙️ Pengaturan Instansi</h1>
                <p>Nama, alamat, dan logo instansi yang diatur di sini akan otomatis tampil di setiap surat undangan yang dibuat.</p>
            </div>

            {{-- Validation Error Summary --}}
            @if ($errors->any())
            <div style="background:#fef2f2;border:1px solid #fca5a5;color:#b91c1c;padding:1rem 1.25rem;border-radius:0.65rem;margin-bottom:1.5rem;">
                <strong style="display:flex;align-items:center;gap:0.4rem;margin-bottom:0.5rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Terdapat kesalahan. Periksa kembali isian berikut:
                </strong>
                <ul style="margin:0;padding-left:1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="section-title">
                    🏛️ Identitas Instansi
                </div>

                <div class="form-group">
                    <label for="letterhead">Nama &amp; Alamat Instansi (Kop Surat) <span style="color:#ef4444">*</span></label>
                    <textarea name="letterhead" id="letterhead" rows="4"
                        class="form-control {{ $errors->has('letterhead') ? 'is-invalid' : '' }}"
                        placeholder="PEMERINTAH KABUPATEN BANDUNG&#10;DINAS PENDIDIKAN DAN KEBUDAYAAN&#10;Jl. Raya Soreang No. 123, Kab. Bandung 40900&#10;Telp. (022) 5891234  |  Fax. (022) 5891235"
                        required>{{ old('letterhead', $setting->letterhead) }}</textarea>
                    @error('letterhead')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                    <span class="help-text">Tulis setiap baris identitas (nama instansi, unit, alamat, telp) dipisah dengan Enter.</span>
                </div>

                <div class="section-title">
                    🖼️ Logo Instansi
                </div>

                <div class="form-group">
                    @if($setting->logo_path)
                    <div class="logo-preview">
                        <img src="{{ asset('storage/' . $setting->logo_path) }}" alt="Logo Saat Ini">
                        <span>Logo aktif saat ini. Upload logo baru untuk menggantinya.</span>
                    </div>
                    @endif
                    <label for="logo">{{ $setting->logo_path ? 'Ganti Logo' : 'Upload Logo' }} <span style="color:var(--text-muted);font-weight:normal;">(Opsional, JPG/PNG/SVG maks. 2MB)</span></label>
                    <input type="file" name="logo" id="logo"
                        class="form-control {{ $errors->has('logo') ? 'is-invalid' : '' }}"
                        accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml">
                    @error('logo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Simpan Pengaturan Instansi
                </button>
            </form>
        </div>
    </div>
</body>
</html>
