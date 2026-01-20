<?php
require 'db_connect.php';

$sql = "SELECT 
        m.nim, 
        m.nama_mhs, 
        m.email, 
        j.nama_jurusan, 
        d.nama_dosen_wali 
        FROM tb_mahasiswa m
        INNER JOIN tb_jurusan j ON m.id_jurusan_fk = j.id_jurusan
        INNER JOIN tb_dosen d ON m.id_dosenwali_fk = d.id_dosen
        ORDER BY m.nim";
$stmt = $pdo->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa - UAS Pemrograman Web</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>DAFTAR MAHASISWA</h1>
            <h2>Data dengan JOIN 3 Tabel</h2>
            <p class="subtitle">Menampilkan nama jurusan dan dosen wali secara lengkap</p>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
            <div class="alert alert-success">
                <span class="alert-icon">✅</span>
                Data berhasil disimpan!
            </div>
        <?php endif; ?>

        <div class="table-container">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Email</th>
                            <th>Jurusan</th>
                            <th>Dosen Wali</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = $stmt->fetch()) {
                            echo "<tr>
                                    <td><strong>{$row['nim']}</strong></td>
                                    <td>{$row['nama_mhs']}</td>
                                    <td>{$row['email']}</td>
                                    <td><span class='badge'>{$row['nama_jurusan']}</span></td>
                                    <td>{$row['nama_dosen_wali']}</td>
                                  </tr>";
                            $no++;
                        }
                        
                        if ($stmt->rowCount() == 0) {
                            echo "<tr>
                                    <td colspan='5' style='text-align:center; padding:30px;'>
                                        Belum ada data mahasiswa. 
                                        <a href='form_mahasiswa.php' style='color:#667eea;'>Input data pertama</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="btn-group" style="margin-top: 30px;">
                <a href="form_mahasiswa.php" class="btn btn-success">
                    Tambah Data Baru
                </a>
                <a href="#" onclick="window.print()" class="btn btn-secondary">
                    Cetak Data
                </a>
            </div>
        </div>

        <div class="footer">
            <p>Total Data: <strong><?php echo $stmt->rowCount(); ?> mahasiswa</strong></p>
            <div class="nav-links">
                <a href="form_mahasiswa.php">Form Input</a>
                <a href="daftar_mahasiswa.php">Daftar Mahasiswa</a>
                <a href="http://localhost/phpmyadmin" target="_blank">Database</a>
            </div>
        </div>
    </div>
</body>
</html>