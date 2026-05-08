<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Kehadiran - {{ $invitation->subject }}</title>
    <!-- Load html5-qrcode -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        body { font-family: sans-serif; background: #0f172a; color: white; margin: 0; padding: 2rem; display: flex; flex-direction: column; align-items: center; min-height: 100vh; }
        .scanner-container { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); width: 100%; max-width: 500px; color: #1e293b; text-align: center; }
        h1 { font-size: 1.5rem; margin-top: 0; }
        #reader { width: 100%; border-radius: 0.5rem; overflow: hidden; margin-bottom: 1rem; border: none !important; }
        .btn { padding: 0.75rem 1.5rem; background: #2563eb; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
        .result-box { margin-top: 1rem; padding: 1rem; border-radius: 0.5rem; display: none; }
        .result-box.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; display: block; }
        .result-box.error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; display: block; }
    </style>
</head>
<body>
    <div class="scanner-container">
        <h1>Scanner Kehadiran</h1>
        <p style="color: #64748b; margin-bottom: 1.5rem;">Arahkan QR Code tamu ke kamera</p>
        
        <div id="reader"></div>

        <div id="result" class="result-box"></div>

        <div style="margin-top: 2rem;">
            <a href="{{ route('invitations.show', $invitation->id) }}" class="btn" style="background: #64748b;">Kembali ke Detail</a>
        </div>
    </div>

    <script>
        const invitationId = {{ $invitation->id }};
        let isProcessing = false;

        function onScanSuccess(decodedText, decodedResult) {
            if (isProcessing) return; // Prevent multiple scans at once
            
            isProcessing = true;
            document.getElementById('result').className = 'result-box';
            document.getElementById('result').innerText = 'Memproses...';
            document.getElementById('result').style.display = 'block';

            // Send AJAX request
            fetch(`/invitations/${invitationId}/attend`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ token: decodedText })
            })
            .then(response => response.json())
            .then(data => {
                const resultBox = document.getElementById('result');
                if (data.success) {
                    resultBox.className = 'result-box success';
                    resultBox.innerHTML = `<b>BERHASIL!</b><br>${data.message}<br>Nama: ${data.data.name}<br>Waktu: ${data.data.time}`;
                } else {
                    resultBox.className = 'result-box error';
                    resultBox.innerHTML = `<b>GAGAL!</b><br>${data.message}`;
                }
                
                // Allow scanning again after 3 seconds
                setTimeout(() => {
                    isProcessing = false;
                    resultBox.style.display = 'none';
                }, 3000);
            })
            .catch(error => {
                console.error('Error:', error);
                const resultBox = document.getElementById('result');
                resultBox.className = 'result-box error';
                resultBox.innerHTML = `<b>GAGAL!</b><br>Terjadi kesalahan jaringan.`;
                setTimeout(() => { isProcessing = false; }, 3000);
            });
        }

        function onScanFailure(error) {
            // handle scan failure
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { fps: 10, qrbox: {width: 250, height: 250} },
            /* verbose= */ false);
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    </script>
</body>
</html>
