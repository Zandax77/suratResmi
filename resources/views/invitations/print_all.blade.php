<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Semua Undangan</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto+Serif:wght@300;400;500;600&display=swap');
        body { margin: 0; padding: 0; background-color: #525659; }
        
        @page {
            size: A4;
            margin: 0;
        }

        .invitation-document { 
            background-color: white; 
            width: 210mm; 
            min-height: 297mm; 
            margin: 20px auto; 
            /* Margin standar surat resmi instansi: Atas 2cm, Kanan 2cm, Bawah 2cm, Kiri 3cm */
            padding: 2cm 2cm 2cm 3cm; 
            box-sizing: border-box; 
            font-family: 'Roboto Serif', serif; 
            color: #000; 
            line-height: 1.6; 
            position: relative; 
            box-shadow: 0 0 20px rgba(0,0,0,0.3); 
            page-break-after: always; 
        }
        .invitation-document:last-child { page-break-after: auto; }
        .kop-surat { display: flex; align-items: center; justify-content: center; border-bottom: 4px double #000; padding-bottom: 10px; margin-bottom: 30px; gap: 20px; }
        .kop-surat-logo { width: 80px; height: auto; object-fit: contain; }
        .kop-surat-text { text-align: center; }
        .kop-surat-text h1 { font-size: 1.8rem; margin: 0; text-transform: uppercase; font-weight: 800; letter-spacing: 1.5px; }
        .kop-surat-text p { margin: 2px 0; font-size: 0.9rem; }
        .letter-meta { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .meta-right { text-align: right; }
        .recipient-block { margin-bottom: 30px; }
        .invitation-body { text-align: justify; margin-bottom: 30px; }
        .event-details { margin: 25px 50px; }
        .detail-row { display: grid; grid-template-columns: 140px 20px 1fr; margin-bottom: 8px; }
        .signature-block { margin-top: 60px; margin-left: auto; width: 280px; text-align: center; }
        .signature-space { height: 80px; }
        .footer-note { 
            margin-top: 50px; 
            font-size: 0.95rem; 
            padding: 12px 15px;
            background-color: #fef2f2;
            border: 2px dashed #dc2626;
            color: #991b1b;
            font-weight: 600;
            border-radius: 8px;
            width: 65%;
        }
        @media print { 
            body { background-color: white; } 
            .invitation-document { box-shadow: none; margin: 0; padding: 2cm 2cm 2cm 3cm; border: none; } 
            .print-btn { display: none; } 
        }
        .print-btn { position: fixed; bottom: 30px; right: 30px; background: #2563eb; color: white; border: none; padding: 12px 24px; border-radius: 50px; cursor: pointer; font-family: sans-serif; font-weight: 600; box-shadow: 0 4px 6px rgba(0,0,0,0.2); z-index: 1000; }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">Cetak Semua Undangan (PDF)</button>

    @foreach($invitation->recipients as $recipient)
    <div class="invitation-document">
        <div class="kop-surat">
            @if($invitation->logo)
                <img src="{{ asset('storage/' . $invitation->logo) }}" alt="Logo Instansi" class="kop-surat-logo">
            @endif
            <div class="kop-surat-text">
                {!! nl2br(e($invitation->letterhead)) !!}
            </div>
        </div>

        <div class="letter-meta">
            <div class="meta-left">
                <div>Nomor: {{ $recipient->letter_number ?? '___/UND/' . date('Y') }}</div>
                <div>Lampiran: -</div>
                <div>Perihal: <strong>{{ $invitation->subject }}</strong></div>
            </div>
            <div class="meta-right">
                <div>{{ $invitation->created_at->translatedFormat('d F Y') }}</div>
            </div>
        </div>

        <div class="recipient-block">
            <p>Kepada Yth.<br>
            <strong>{{ $recipient->name }}</strong><br>
            Di Tempat</p>
        </div>

        <div class="invitation-body">
            <p>Dengan hormat,</p>
            <p>{!! nl2br(e($invitation->description)) !!}</p>
            
            <p>Adapun acara tersebut akan dilaksanakan pada:</p>
            
            <div class="event-details">
                <div class="detail-row">
                    <span>Hari / Tanggal</span>
                    <span>:</span>
                    <span>{{ $invitation->event_date->translatedFormat('l, d F Y') }}</span>
                </div>
                <div class="detail-row">
                    <span>Waktu</span>
                    <span>:</span>
                    <span>{{ $invitation->event_date->format('H:i') }} WIB s/d Selesai</span>
                </div>
                <div class="detail-row">
                    <span>Tempat</span>
                    <span>:</span>
                    <span>{{ $invitation->location }}</span>
                </div>
            </div>

            <p>Demikian undangan ini kami sampaikan, mengingat pentingnya acara tersebut kami sangat mengharapkan kehadiran Bapak/Ibu/Saudara tepat pada waktunya. Atas perhatian dan kerjasamanya kami ucapkan terima kasih.</p>
        </div>

        <div class="signature-block">
            <p>Hormat kami,</p>
            @if($invitation->footer)
                <p>{{ $invitation->footer }}</p>
            @endif
            <div class="signature-space"></div>
            <p style="margin-bottom: 0;"><strong>{{ $invitation->signature_name }}</strong></p>
            <p style="margin-top: 0;">NIP. {{ $invitation->signature_nip ?? '.........................' }}</p>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 50px;">
            <div class="footer-note" style="margin-top: 0;">
                ⚠️ PENTING: Harap membawa surat undangan ini pada saat acara berlangsung untuk keperluan presensi (Scan QR Code) di pintu masuk.
            </div>
            <div class="qr-code">
                @if($recipient->token)
                    {!! QrCode::size(80)->generate($recipient->token) !!}
                @else
                    <div style="width: 80px; height: 80px; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: #999; text-align: center;">No QR</div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</body>
</html>
