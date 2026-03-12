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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Tambah/Edit Data</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <?php
    include 'koneksi.php';

    $id_bahan = '';
    $nama = '';
    $id_merk = '';
    $harga = '';
    $deskripsi = '';
    $gambar = '';
    $action = 'add';

    if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
        $id_bahan = $_GET['id'];
        $sql = "SELECT * FROM komoditas WHERE id_bahan='$id_bahan'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $id_bahan = $row['id_bahan'];
            $nama = $row['nama_bahan'];
            $id_merk = $row['id_merk'];
            $harga = $row['harga_bahan'];
            $deskripsi = $row['deskripsi'];
            $gambar = $row['gambar'];
            $action = 'edit';
        }
    }
    ?>

    <h2 class="text-center"><?php echo ($action == 'edit') ? 'Formulir Edit Data' : 'Formulir Tambah Data'; ?></h2>
    <form action="proses.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_bahan" value="<?php echo $id_bahan; ?>">
        <div class="form-group row">
            <label for="nama_bahan" class="col-sm-2 col-form-label">Nama Barang</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="nama_bahan" name="nama_bahan" value="<?php echo $nama; ?>" placeholder="Masukkan Nama Barang">
            </div>
        </div>
        <div class="form-group row">
            <label for="id_merk" class="col-sm-2 col-form-label">Merek Barang</label>
            <div class="col-sm-10">
                <select name="id_merk" class="form-control">
                    <?php
                    $datas = $conn->query("SELECT * FROM merk");
                    while($row = $datas->fetch_assoc()) {
                        $selected = ($row['id_merk'] == $id_merk) ? 'selected' : '';
                        echo "<option value='".$row['id_merk']."' $selected>".$row['nama_merk']."</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label for="harga_bahan" class="col-sm-2 col-form-label">Harga Barang</label>
            <div class="col-sm-10">
                <input type="number" class="form-control" id="harga_bahan" name="harga_bahan" value="<?php echo $harga; ?>" placeholder="Masukkan Harga Barang">
            </div>
        </div>
        <div class="form-group row">
            <label for="deskripsi" class="col-sm-2 col-form-label">Deskripsi</label>
            <div class="col-sm-10">
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Masukkan Deskripsi Barang"><?php echo $deskripsi; ?></textarea>
            </div>
        </div>
        <div class="form-group row">
            <label for="gambar" class="col-sm-2 col-form-label">Gambar</label>
            <div class="col-sm-10">
                <input type="file" class="form-control-file" id="gambar" name="gambar">
                <?php if ($action == 'edit' && !empty($gambar)) { ?>
                    <img src="<?php echo $gambar; ?>" alt="Gambar Barang" class="img-thumbnail mt-2" style="width: 150px;">
                <?php } ?>
            </div>
        </div>
        <input type="hidden" name="action" value="<?php echo $action; ?>">
        <div class="form-group row">
            <div class="col-sm-10 offset-sm-2">
                <button type="submit" class="btn btn-success"><?php echo ($action == 'edit') ? 'Simpan Perubahan' : 'Tambahkan'; ?></button>
                <a href="crud.php" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>

<!-- Include Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
