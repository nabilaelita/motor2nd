<?php
include 'cek.php';

if (!isset($_SESSION['username'])) {
  echo "<script type='text/javascript'>
                alert('Silahkan login dulu kawan.');
                window.location.href = 'login.php';
              </script>";
  exit;
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Data</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_bahan'])) {
    $id_bahan = $_GET['id_bahan'];
?>
    <div class="container mt-5">
        <h2 class="text-center">Apakah Anda yakin ingin menghapus data ini?</h2>
        <div class="text-center">
            <!-- Perbaiki URL menjadi menggunakan metode POST -->
            <form method="POST" action="hapus.php">
                <input type="hidden" name="confirm" value="true">
                <input type="hidden" name="id_bahan" value="<?php echo $id_bahan; ?>">
                <button type="submit" class="btn btn-danger">Hapus</button>
                <a href="crud.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
<?php
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm']) && $_POST['confirm'] == 'true') {
    $id_bahan = $_POST['id_bahan'];

    // Lakukan proses penghapusan data
    $sql = "DELETE FROM komoditas WHERE id_bahan='$id_bahan'";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success text-center'>Data berhasil dihapus. <a href='crud.php'>Kembali</a></div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $conn->error . ". <a href='crud.php'>Kembali</a></div>";
    }

    $conn->close();
}
?>

<!-- Include Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
