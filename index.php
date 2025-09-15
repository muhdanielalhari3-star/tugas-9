<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Obat - Cyberpunk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        /* === BACKGROUND MATRIX STYLE === */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: #000;
            color: #fff;
            overflow-x: hidden;
        }

        /* Efek kode jatuh ala matrix */
        canvas#matrix {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: #000;
        }

        /* === CARD UTAMA === */
        .container {
            margin-top: 50px;
            background: rgba(0, 0, 0, 0.7);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 30px #0ff, 0 0 60px #0f0;
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            font-weight: bold;
            text-align: center;
            background: linear-gradient(90deg, #ff00ff, #00ffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* === TABEL === */
        table {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            overflow: hidden;
        }
        thead {
            background: linear-gradient(90deg, #ff00cc, #3333ff);
            color: #fff;
        }
        tbody tr:hover {
            background: rgba(0, 255, 255, 0.2);
            transition: 0.3s;
        }

        /* === BUTTONS === */
        .btn-primary {
            background: linear-gradient(90deg, #ff512f, #dd2476);
            border: none;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            transform: scale(1.05);
            background: linear-gradient(90deg, #dd2476, #ff512f);
        }
        .btn-warning {
            background: linear-gradient(90deg, #f7971e, #ffd200);
            border: none;
            font-weight: bold;
        }
        .btn-danger {
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
            border: none;
            font-weight: bold;
        }

        /* Animasi Loading */
        #loading {
            position: fixed;
            width: 100%;
            height: 100%;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #222;
            border-top: 6px solid #0ff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            box-shadow: 0 0 20px #0ff;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: scale(0.9);}
            to {opacity: 1; transform: scale(1);}
        }
    </style>
</head>
<body>
<!-- Loading Spinner -->
<div id="loading">
    <div class="spinner"></div>
</div>

<!-- Background Matrix -->
<canvas id="matrix"></canvas>

<div class="container">
    <h2>📋 Data Obat</h2>
    <a href="tambah_obat.php" class="btn btn-primary btn-sm mb-3">+ Tambah Obat</a>
    <table class="table table-bordered table-striped text-dark">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Jenis Obat</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $result = mysqli_query($mysqli, "SELECT * FROM obat ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['kode_obat']) ?></td>
                <td><?= htmlspecialchars($row['nama_obat']) ?></td>
                <td><?= htmlspecialchars($row['jenis_obat']) ?></td>
                <td><?= htmlspecialchars($row['harga']) ?></td>
                <td><?= htmlspecialchars($row['stok']) ?></td>
                <td>
                    <a href="update_obat.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_obat.php?id=<?= $row['id'] ?>" 
                       onclick="return confirm('Yakin hapus data ini?')" 
                       class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<script>
    // Hilangkan loading saat page selesai
    window.onload = function() {
        document.getElementById("loading").style.display = "none";
    };

    // Efek Matrix
    const canvas = document.getElementById('matrix');
    const ctx = canvas.getContext('2d');
    canvas.height = window.innerHeight;
    canvas.width = window.innerWidth;

    const letters = "アカサタナハマヤラワ0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const fontSize = 14;
    const columns = canvas.width / fontSize;
    const drops = [];

    for (let x = 0; x < columns; x++) drops[x] = 1;

    function draw() {
        ctx.fillStyle = "rgba(0, 0, 0, 0.05)";
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = "#0F0";
        ctx.font = fontSize + "px monospace";

        for (let i = 0; i < drops.length; i++) {
            const text = letters.charAt(Math.floor(Math.random() * letters.length));
            ctx.fillText(text, i * fontSize, drops[i] * fontSize);
            if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                drops[i] = 0;
            }
            drops[i]++;
        }
    }
    setInterval(draw, 35);
</script>
</body>
</html>
