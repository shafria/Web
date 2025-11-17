<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; }
        .container {
            width: 500px; margin: auto; background: #fff;
            padding: 20px; border-radius: 12px; margin-top: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; }
        label { display: block; margin-top: 10px; }
        input, select {
            width: 100%; padding: 8px; margin-top: 5px;
            border: 1px solid #ccc; border-radius: 6px;
        }
        button {
            margin-top: 15px; padding: 10px 15px; width: 100%;
            background: #3498db; color: white; border: none;
            border-radius: 8px; cursor: pointer;
        }
        button:hover { background: #2980b9; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
    </style>
</head>
<body>
<div class="container">
    <h2>Form Input Data Mahasiswa</h2>
    <form action="simpan.php" method="POST">
        <label>NIM</label>
        <input type="text" name="nim" required>

        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Prodi</label>
        <select name="prodi" required>
            <option value="">-- Pilih Prodi --</option>
            <option value="TI">Teknik Informatika</option>
            <option value="SI">Teknologi Rekayasa Komputer Jaringan</option>
            <option value="MI">Teknologi Rekayasa Multimedia</option>
        </select>

        <label>Email</label>
        <input type="email" name="email" required>

        <button type="submit">Simpan</button>
    </form>

    <h2>Data Mahasiswa</h2>
    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['nim']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['prodi']}</td>
                    <td>{$row['email']}</td>
                    <td><a href='hapus.php?nim={$row['nim']}' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a></td>
                 </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>