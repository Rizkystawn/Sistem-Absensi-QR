<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi QR</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #eef2ff, #f9fafb);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .popup {
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
            padding: 40px;
            text-align: center;
            width: 350px;
        }
        h2 {
            margin-bottom: 20px;
        }
        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            margin: 10px 0;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-admin {
            background-color: #4f46e5;
            color: white;
        }
        .btn-admin:hover {
            background-color: #4338ca;
        }
        .btn-karyawan {
            background-color: #10b981;
            color: white;
        }
        .btn-karyawan:hover {
            background-color: #059669;
        }
    </style>
</head>
<body>
<div class="popup">
    <h2>Selamat Datang 👋</h2>
    <p>Pilih jenis login Anda</p>
    <button class="btn-admin" onclick="window.location.href='/admin/dashboard'">Login Admin</button>
    <button class="btn-karyawan" onclick="window.location.href='/karyawan/dashboard'">Login Karyawan</button>
</div>
</body>
</html>
<script>
    // Tambahkan efek hover pada tombol
    const buttons = document.querySelectorAll('button');
    buttons.forEach(button => {
        button.addEventListener('mouseover', () => {
            button.style.transform = 'scale(1.05)';
            button.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';
        });
        button.addEventListener('mouseout', () => {
            button.style.transform = 'scale(1)';
            button.style.boxShadow = 'none';
        });
    });