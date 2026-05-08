<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Hadir - {{ $invitation->subject }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto+Serif:wght@300;400;500;600&display=swap');
        body { margin: 0; padding: 0; background-color: #525659; font-family: 'Roboto Serif', serif; }
        
        @page {
            size: A4;
            margin: 0;
        }

        .document-container { 
            background-color: white; 
            width: 210mm; 
            min-height: 297mm; 
            margin: 20px auto; 
            padding: 2cm 2cm 2cm 3cm; 
            box-sizing: border-box; 
            color: #000; 
            box-shadow: 0 0 20px rgba(0,0,0,0.3); 
        }
        
        .header-title { text-align: center; margin-bottom: 2rem; }
        .header-title h1 { font-size: 1.5rem; text-transform: uppercase; margin: 0 0 5px 0; }
        .header-title p { margin: 0; font-size: 1rem; }

        .kop-surat { display: flex; align-items: center; justify-content: center; border-bottom: 4px double #000; padding-bottom: 10px; margin-bottom: 20px; gap: 20px; }
        .kop-surat-logo { width: 80px; height: auto; object-fit: contain; }
        .kop-surat-text { text-align: center; }
        .kop-surat-text h1 { font-size: 1.8rem; margin: 0; text-transform: uppercase; font-weight: 800; letter-spacing: 1.5px; }
        .kop-surat-text p { margin: 2px 0; font-size: 0.9rem; }

        .meta-info { margin-bottom: 2rem; }
        .meta-info table { width: 100%; font-size: 0.95rem; }
        .meta-info td { padding: 3px 0; vertical-align: top; }
        .meta-info td:first-child { width: 150px; font-weight: bold; }
        .meta-info td:nth-child(2) { width: 20px; text-align: center; }

        .attendance-table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        .attendance-table th, .attendance-table td { border: 1px solid #000; padding: 8px 12px; font-size: 0.9rem; }
        .attendance-table th { background-color: #f1f5f9; text-align: center; font-weight: bold; }
        .attendance-table td.center { text-align: center; }

        @media print { 
            body { background-color: white; } 
            .document-container { box-shadow: none; margin: 0; border: none; padding: 2cm 2cm 2cm 3cm; } 
            .print-btn { display: none; } 
        }
        .print-btn { position: fixed; bottom: 30px; right: 30px; background: #2563eb; color: white; border: none; padding: 12px 24px; border-radius: 50px; cursor: pointer; font-family: sans-serif; font-weight: 600; box-shadow: 0 4px 6px rgba(0,0,0,0.2); z-index: 1000; }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">Cetak Dokumen</button>
    
    <div class="document-container">
        <div class="kop-surat">
            @if($invitation->logo_path)
                <img src="{{ asset('storage/' . $invitation->logo_path) }}" alt="Logo" class="kop-surat-logo">
            @endif
            <div class="kop-surat-text">
                @php
                    $lines = explode("\n", $invitation->letterhead);
                    $firstLine = array_shift($lines);
                @endphp
                <h1>{{ $firstLine }}</h1>
                @foreach($lines as $line)
                    <p>{{ $line }}</p>
                @endforeach
            </div>
        </div>

        <div class="header-title">
            <h1>DAFTAR HADIR</h1>
            <p>{{ $invitation->subject }}</p>
        </div>

        <div class="meta-info">
            <table>
                <tr>
                    <td>Tanggal & Waktu</td>
                    <td>:</td>
                    <td>{{ $invitation->event_date->translatedFormat('l, d F Y - H:i') }} WIB</td>
                </tr>
                <tr>
                    <td>Tempat</td>
                    <td>:</td>
                    <td>{{ $invitation->location }}</td>
                </tr>
            </table>
        </div>

        <table class="attendance-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Nomor Surat</th>
                    <th style="width: 45%;">Nama Penerima</th>
                    <th style="width: 25%;">Tanda Tangan / Waktu Hadir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invitation->recipients as $idx => $recipient)
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td class="center">{{ $recipient->letter_number ?? '-' }}</td>
                    <td>{{ $recipient->name }}</td>
                    <td>
                        @if($recipient->attended_at)
                            <span style="display: block; text-align: center; color: #166534; font-weight: bold;">Hadir ({{ $recipient->attended_at->format('H:i') }})</span>
                        @else
                            <span style="color: #94a3b8; font-family: monospace;">{{ $idx + 1 }}. ....................</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
