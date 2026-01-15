<?php
$conn = mysqli_connect(
  "localhost",
  "username",
  "password",
  "database"
);

if (!$conn) {
  die("Koneksi gagal");
}
?>
