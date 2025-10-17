<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi QR Code</title>
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }

        body {
            background: linear-gradient(135deg, #eef2ff, #f9fafb);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            text-align: center;
        }

        h1 {
            font-size: 2.2rem;
            color: #111827;
            margin-bottom: 30px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px;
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

        /* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 10;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 16px;
            width: 350px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            animation: fadeIn 0.3s ease;
        }

        .close {
            float: right;
            font-size: 20px;
            cursor: pointer;
            color: #6b7280;
        }

        .close:hover {
            color: #111827;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #d1d5db;
        }

        button[type=submit] {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: #4f46e5;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button[type=submit]:hover {
            background: #4338ca;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Selamat Datang di Sistem Absensi QR Code</h1>
    <button class="btn btn-admin" onclick="openModal('adminModal')">Login Admin</button>
    <button class="btn btn-karyawan" onclick="openModal('karyawanModal')">Login Karyawan</button>
</div>

<!-- Modal Admin -->
<div id="adminModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('adminModal')">&times;</span>
        <h3 style="margin-bottom:15px;">Login Admin 👨‍💼</h3>
        <form action="{{ route('login.admin.post') }}" method="POST">
    @csrf
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Masuk</button>
</form>

    </div>
</div>

<!-- Modal Karyawan -->
<div id="karyawanModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('karyawanModal')">&times;</span>
        <h3 style="margin-bottom:15px;">Login Karyawan 👷‍♂️</h3>
        <form action="/karyawan/dashboard" method="GET">
            <input type="text" placeholder="Nama Karyawan" required>
            <input type="password" placeholder="PIN atau Password" required>
            <button type="submit">Masuk</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).style.display = "flex";
    }
    function closeModal(id) {
        document.getElementById(id).style.display = "none";
    }
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = "none";
        }
    }
</script>

</body>
</html>
