<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Scan QR Absensi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; font-family:Arial,Helvetica,sans-serif; }
    .card{ max-width:420px; margin:40px auto; padding:18px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.06);}
    #reader{ width:100%; }
    #result{ min-height:40px; margin-top:12px; white-space:pre-wrap; }
  </style>
</head>
<body>
  <div class="card">
    <h4 class="text-center mb-3">📷 Scan QR Absensi</h4>
    <div id="reader"></div>
    <div id="result" class="text-center mt-3"></div>
    <div class="text-center mt-3">
      <a href="{{ url('/') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <p class="text-muted small text-center mt-2">Jika kamera tidak tersedia, coba buka halaman ini lewat browser di HP.</p>
  </div>

  <script src="https://unpkg.com/html5-qrcode"></script>
  <script>
    // tampilkan pesan awal
    const resultEl = document.getElementById('result');
    resultEl.innerText = 'Menunggu kamera...';

    // fungsi callback saat QR terbaca
    async function onScanSuccess(decodedText, decodedResult) {
      resultEl.innerText = 'QR terdeteksi: ' + decodedText + '\nMengirim data ke server...';
      try {
        const res = await fetch("{{ route('scan.post') }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
          },
          body: JSON.stringify({ id: decodedText })
        });
        const json = await res.json();
        if (res.ok && json.success) {
          resultEl.innerText = '✅ ' + json.message;
        } else {
          resultEl.innerText = '⚠️ ' + (json.message || 'Gagal memproses');
        }
      } catch (e) {
        resultEl.innerText = '❌ Error koneksi: ' + e.message;
      }

      // hentikan scanner supaya tidak double-scan
      try { await html5QrcodeScanner.clear(); } catch(e){ console.warn(e); }
    }

    function onScanError(err) {
      // boleh kosong
    }

    // inisialisasi scanner
    const html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 }, false);

    // mintakan kamera (browser akan meminta izin)
    Html5Qrcode.getCameras().then(cameras => {
      if (cameras && cameras.length) {
        // pilih kamera belakang kalau ada
        let cameraId = cameras[0].id;
        for (let c of cameras) {
          if (/back|rear|belakang/i.test(c.label)) { cameraId = c.id; break; }
        }
        html5QrcodeScanner.render(onScanSuccess, onScanError);
        // start with selected camera
        html5QrcodeScanner.start(cameraId, { fps: 10, qrbox: 250 }, onScanSuccess, onScanError)
          .catch(err => {
            resultEl.innerText = 'Tidak dapat mengakses kamera: ' + err;
          });
      } else {
        resultEl.innerText = 'Tidak menemukan kamera. Coba buka halaman ini lewat HP.';
      }
    }).catch(err => {
      resultEl.innerText = 'Gagal memeriksa kamera: ' + err;
    });
  </script>
</body>
</html>
