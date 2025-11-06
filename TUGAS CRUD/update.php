<?php
require "koneksi.php";
$id = $_GET['id'] ?? 0;

$result = $koneksi->query("SELECT * FROM pendaftar WHERE ID=$id");
if (!$result || mysqli_num_rows($result) == 0) {
    die("Data tidak ditemukan!");
}

$data = $result->fetch_assoc();
$minat = !empty($data['Minat_Topik']) ? explode(',', $data['Minat_Topik']) : []; 

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $password = $_POST['password'];
    $jurusan = $_POST['jurusan'];
    $minat_topik = isset($_POST['minat_topik']) ? implode(',', $_POST['minat_topik']) : '';
    $gender = $_POST['gender'];
    $alasan = $_POST['alasan'];

    $query = "UPDATE pendaftar SET Nama='$nama', Email='$email', No_Telephone='$no_hp', Password='$password', Jurusan='$jurusan', Minat_Topik='$minat_topik', Gender='$gender', Alasan='$alasan WHERE ID=$id";

    if ($koneksi->query($query)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Update Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar bg-body-secondary">
    <div class="container">
        <a class="navbar-brand fw-bold ">Kabar Kampus</a>
        <a class="btn btn-danger" href="index.php" role="button">Kembali</a>
    </div>
</nav>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm p-4 bg-light">
            <h3 class="mb-3 text-center">Update Data</h3><hr> 
            <form method="POST">
                <div class="d-flex gap-2 mb-3">
                    <div class="flex-fill">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" value="<?= $data['Nama'] ?>">
                    </div>
                    <div class="flex-fill">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" name="email" value="<?= $data['Email'] ?>">
                    </div>
                </div>

                <div class="d-flex gap-2 mb-3">
                    <div class="flex-fill">
                        <label class="form-label">Nomor Telepon (WhatsApp)</label>
                        <input type="text" class="form-control" name="no_hp" value="<?= $data['No_Telephone'] ?>">
                    </div>
                    <div class="flex-fill">
                        <label class="form-label">Password Akun</label>
                        <input type="password" class="form-control" name="password" value="<?= $data['Password'] ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jurusan</label>
                    <select name="jurusan" class="form-select">
                        <option value="">Pilih Jurusan...</option>
                        <option value="Teknik Pertambangan" <?= $data['Jurusan'] == 'Teknik Pertambangan' ? 'selected' : '' ?>>Teknik Pertambangan</option>
                        <option value="Kriminologi" <?= $data['Jurusan'] == 'Kriminologi' ? 'selected' : '' ?>>Kriminologi</option>
                        <option value="Informatika" <?= $data['Jurusan'] == 'Informatika' ? 'selected' : '' ?>>Informatika</option>
                        <option value="Sastra Indonesia" <?= $data['Jurusan'] == 'Sastra Indonesia' ? 'selected' : '' ?>>Sastra Indonesia</option>
                        <option value="DKV" <?= $data['Jurusan'] == 'DKV' ? 'selected' : '' ?>>DKV</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Minat Topik</label><br>
                    <input type="checkbox" name="minat_topik[]" value="Event Kampus" <?= in_array('Event Kampus', $minat) ? 'checked' : '' ?>> Event Kampus<br>
                    <input type="checkbox" name="minat_topik[]" value="Teknologi" <?= in_array('Teknologi', $minat) ? 'checked' : '' ?>> Teknologi<br>
                    <input type="checkbox" name="minat_topik[]" value="Politik" <?= in_array('Politik', $minat) ? 'checked' : '' ?>> Politik<br>
                    <input type="checkbox" name="minat_topik[]" value="Musik" <?= in_array('Musik', $minat) ? 'checked' : '' ?>> Musik<br>
                </div>

                <div class="mb-3">
                    <label class="form-label me-3">Gender:</label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="Laki-laki" <?= $data['Gender'] == 'Laki-laki' ? 'checked' : '' ?>>
                        <label class="form-check-label">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="Perempuan" <?= $data['Gender'] == 'Perempuan' ? 'checked' : '' ?>>
                        <label class="form-check-label">Perempuan</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alasan Bergabung</label>
                    <textarea class="form-control" name="alasan" rows="3"><?= $data['Alasan'] ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="update" class="btn btn-primary flex-fill">Update Data</button>
                    <input class="btn btn-danger px-4" type="reset" value="Reset">
                </div>
            </form>
        </div>  
    </div>  
    </div>
</div>
</body>
</html>