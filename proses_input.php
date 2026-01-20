<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $nama_mhs = $_POST['nama_mhs'];
    $email = $_POST['email'];
    $id_jurusan_fk = $_POST['id_jurusan_fk'];
    $id_dosenwali_fk = $_POST['id_dosenwali_fk'];
    
    // Validasi
    $errors = [];
    
    if (empty($nim)) {
        $errors[] = "NIM tidak boleh kosong!";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid!";
    }
    
    // Jika ada error
    if (!empty($errors)) {
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Error - UAS Pemrograman Web</title>
            <link rel="stylesheet" href="assets/css/style.css">
        </head>
        <body>
            <div class="container">
                <div class="alert alert-error">
                    <span class="alert-icon">❌</span>
                    <div>
                        <strong>Terjadi Kesalahan:</strong>
                        <ul style="margin-top: 10px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="btn-group">
                    <a href="form_mahasiswa.php" class="btn"> Kembali ke Form</a>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
    
    // Insert data
    $sql = "INSERT INTO tb_mahasiswa (nim, nama_mhs, email, id_jurusan_fk, id_dosenwali_fk) 
            VALUES (:nim, :nama_mhs, :email, :id_jurusan, :id_dosen)";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([
            ':nim' => $nim,
            ':nama_mhs' => $nama_mhs,
            ':email' => $email,
            ':id_jurusan' => $id_jurusan_fk,
            ':id_dosen' => $id_dosenwali_fk
        ]);
        
        // Redirect dengan pesan sukses
        header('Location: daftar_mahasiswa.php?status=sukses');
        exit();
        
    } catch (PDOException $e) {
        // Jika NIM duplikat
        if ($e->errorInfo[1] == 1062) {
            ?>
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Error - UAS Pemrograman Web</title>
                <link rel="stylesheet" href="assets/css/style.css">
            </head>
            <body>
                <div class="container">
                    <div class="alert alert-error">
                        <span class="alert-icon">⚠️</span>
                        <div>
                            <strong>NIM Sudah Terdaftar!</strong>
                            <p style="margin-top: 10px;">NIM <strong><?php echo $nim; ?></strong> sudah ada di database.</p>
                        </div>
                    </div>
                    <div class="btn-group">
                        <a href="form_mahasiswa.php" class="btn"> Kembali ke Form</a>
                        <a href="daftar_mahasiswa.php" class="btn btn-secondary"> Lihat Data</a>
                    </div>
                </div>
            </body>
            </html>
            <?php
        } else {
            die("Error: " . $e->getMessage());
        }
    }
} else {
    header('Location: form_mahasiswa.php');
    exit();
}
?>