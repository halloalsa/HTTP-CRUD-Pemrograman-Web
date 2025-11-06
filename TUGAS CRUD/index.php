<?php
require "koneksi.php";

$query = "SELECT * FROM pendaftar";
$result = mysqli_query($koneksi, $query);

if(!$result) {
  die("Query gagal : " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Kabar Kampus </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

    <style>
        .card img {
        height: 200px;
        width: 100%;
        object-fit: cover;
        }
    </style>

<body>
      <nav class="navbar bg-body-tertiary shadow-sm">
          <div class="container d-flex justify-content-between">
              <a class="navbar-brand fw-bold text-dark"> Kabar Kampus </a>
              <a href="add.php" class="btn btn-success"> Form Registrasi </a>
          </div>
      </nav>

<section class="container my-5">
  <h3 class="mb-4 bg-light"> Dashboard Pendaftaran </h3>
  <table class="table align-middle text-center">
    <thead class="table-light">

      <tr>
        <th> ID </th>
        <th> Nama </th>
        <th> Jurusan </th>
        <th> Gender </th>
        <th> Aksi </th>
      </tr>

    </thead>
    <tbody>
      <?php
      if (mysqli_num_rows($result) > 0) {
        while ($data = mysqli_fetch_assoc($result)) {
          echo "
          <tr>
            <td>{$data['ID']}</td>
            <td>{$data['Nama']}</td>
            <td>{$data['Jurusan']}</td>
            <td>{$data['Gender']}</td>
            <td>
              <a href='detail.php?id={$data['ID']}' class='btn btn-primary btn-sm'>Detail</a>
              <a href='update.php?id={$data['ID']}' class='btn btn-warning btn-sm text-white'>Edit</a>
              <a href='delete.php?id={$data['ID']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah anda yakin menghapus data ini?\")'>Hapus</a>
            </td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='5'>Belum ada data pendaftar.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</section>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
    crossorigin="anonymous"></script>
</body>
</html>
