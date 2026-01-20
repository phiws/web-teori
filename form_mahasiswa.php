<?php
require 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Mahasiswa - UAS Pemrograman Web</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>FORM INPUT MAHASISWA</h1>
            <h2>UAS Pemrograman Web</h2>
            <p class="subtitle">Program Studi: Informatika | Dosen: Moh. Ali Romli, S.Kom., M.Kom. & Sutarman, S.Kom., M.Kom., Ph.D.</p>
        </div>

        <div class="form-container">
            <form action="proses_input.php" method="POST">
                <div class="form-group">
                    <label for="nim"> NIM</label>
                    <input type="text" id="nim" name="nim" maxlength="10" placeholder="Contoh: 20230001" required>
                </div>

                <div class="form-group">
                    <label for="nama_mhs"> Nama Lengkap</label>
                    <input type="text" id="nama_mhs" name="nama_mhs" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="email"> Email</label>
                    <input type="email" id="email" name="email" placeholder="contoh@email.com" required>
                </div>

                <div class="form-group">
                    <label for="id_jurusan_fk"> Jurusan</label>
                    <select id="id_jurusan_fk" name="id_jurusan_fk" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM tb_jurusan ORDER BY nama_jurusan");
                        while ($row = $stmt->fetch()) {
                            echo "<option value='{$row['id_jurusan']}'>{$row['nama_jurusan']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_dosenwali_fk"> Dosen Wali</label>
                    <select id="id_dosenwali_fk" name="id_dosenwali_fk" required>
                        <option value="">-- Pilih Dosen Wali --</option>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM tb_dosen ORDER BY nama_dosen_wali");
                        while ($row = $stmt->fetch()) {
                            echo "<option value='{$row['id_dosen']}'>{$row['nama_dosen_wali']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn">
                        Simpan Data
                    </button>
                    <a href="daftar_mahasiswa.php" class="btn btn-secondary">
                        Lihat Data
                    </a>
                </div>
            </form>
        </div>

        <div class="footer">
            <p>Sistem Input Data Mahasiswa - UAS Pemrograman Web 2025/2026</p>
            <div class="nav-links">
                <a href="form_mahasiswa.php">Form Input</a>
                <a href="daftar_mahasiswa.php">Daftar Mahasiswa</a>
                <a href="http://localhost/phpmyadmin" target="_blank">Database</a>
            </div>
        </div>
    </div>
</body>
</html>