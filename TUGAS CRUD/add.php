<?php
require "koneksi.php";

if (isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $no_hp = $_POST['no_hp'];
  $password = $_POST['password'];
  $jurusan = $_POST['jurusan'];
  $minat_topik = isset($_POST['minat_topik']) ? $_POST['minat_topik'] : [];
  $minat = implode(',', $minat_topik);
  $gender = $_POST['gender'];
  $alasan = $_POST['alasan'];

  $query = "INSERT INTO pendaftar (Nama, Email, No_Telephone, Password, Jurusan, Minat_Topik, Gender, Alasan)
            VALUES ('$nama','$email','$no_hp','$password','$jurusan','$minat','$gender','$alasan')";
  
  if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
  } else {
    echo "<script>alert('Gagal menyimpan data!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Registrasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<nav class="navbar bg-body-tertiary shadow-sm">
  <div class="container d-flex justify-content-between">
    <a class="navbar-brand fw-bold text-dark"> Kabar Kampus </a>
    <a href="index.php" class="btn btn-secondary btn-sm"> Kembali </a>
  </div>
</nav>

<div class="container my-4">
  <div class="card p-4 bg-light shadow-sm col-md-8 mx-auto">
    <h4 class="text-center mb-3"> Formulir Pendaftaran Akun </h4> <hr>

    <form method="POST">
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label"> Nama Lengkap </label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label"> Email </label>
          <input type="email" name="email" class="form-control" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label"> No. Telepon </label>
          <input type="text" name="no_hp" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label"> Password </label>
          <input type="password" name="password" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label"> Jurusan </label>
        <select name="jurusan" class="form-select" required>
          <option value=""> Pilih jurusan... </option>
          <option value="Teknik Pertambangan"> Teknik Pertambangan </option>
          <option value="Kriminologi"> Kriminologi </option>
          <option value="Informatika"> Informatika </option>
          <option value="Sastra Indonesia"> Sastra Indonesia </option>
          <option value="DKV"> DKV </option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label"> Minat Topik </label><br>
        <input type="checkbox" name="minat_topik[]" value="Event Kampus"> Event Kampus <br>
        <input type="checkbox" name="minat_topik[]" value="Teknologi"> Teknologi <br>
        <input type="checkbox" name="minat_topik[]" value="Politik"> Politik <br>
        <input type="checkbox" name="minat_topik[]" value="Musik"> Musik
      </div>

      <div class="mb-3">
        <label class="form-label"> Gender </label><br>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" value="Laki-laki" required>
          <label class="form-check-label"> Laki-laki </label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" value="Perempuan">
          <label class="form-check-label"> Perempuan </label>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label"> Alasan Bergabung </label>
        <textarea name="alasan" class="form-control" rows="3"></textarea>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" name="simpan" class="btn btn-primary flex-fill"> Simpan </button>
        <input class="btn btn-danger px-4" type="reset" value="Reset">
      </div>
    </form>
  </div>
</div>
</body>
</html>
