<?php
require "koneksi.php";

$id = $_GET['id'] ?? 0;
$query = "SELECT * FROM pendaftar WHERE ID = $id";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak dapat ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Detail Pendaftar </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<nav class="navbar bg-body-tertiary shadow-sm">
  <div class="container d-flex justify-content-between">
    <a class="navbar-brand fw-bold text-dark"> Kabar Kampus </a>
    <a href="index.php" class="btn btn-secondary btn-sm"> Kembali </a>
  </div>
</nav>

<div class="container my-5">
  <div class="card p-4 bg-light shadow-sm col-md-8 mx-auto">
    <h4 class="text-center mb-3"> Detail Pendaftar </h4> <hr>
    <ul class="list-group">
      <li class="list-group-item"><strong>ID : </strong> <?= $data['ID'] ?></li>
      <li class="list-group-item"><strong>Nama : </strong> <?= $data['Nama'] ?></li>
      <li class="list-group-item"><strong>Email : </strong> <?= $data['Email'] ?></li>
      <li class="list-group-item"><strong>No HP : </strong> <?= $data['No_Telephone'] ?></li>
      <li class="list-group-item"><strong>Jurusan : </strong> <?= $data['Jurusan'] ?></li>
      <li class="list-group-item"><strong>Minat Topik : </strong> <?= $data['Minat_Topik'] ?></li>
      <li class="list-group-item"><strong>Gender : </strong> <?= $data['Gender'] ?></li>
      <li class="list-group-item"><strong>Alasan : </strong> <?= $data['Alasan'] ?></li>
    </ul>
  </div>
</div>
</body>
</html>
