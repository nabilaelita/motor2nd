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

<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_bahan = $_POST['id_bahan'];
    $nama = $_POST['nama_bahan'];
    $harga = $_POST['harga_bahan'];
    $deskripsi = $_POST['deskripsi'];
    $id_merk = $_POST['id_merk'];
    $gambar = '';

    // Handle file upload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['gambar']['tmp_name'];
        $fileName = $_FILES['gambar']['name'];
        $fileSize = $_FILES['gambar']['size'];
        $fileType = $_FILES['gambar']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;

        $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');
        if (in_array($fileExtension, $allowedfileExtensions)) {
            $uploadFileDir = './uploads/';
            $dest_path = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $gambar = $dest_path;
            } else {
                echo "There was some error moving the file to upload directory. Please make sure the upload directory is writable by web server.";
            }
        } else {
            echo "Upload failed. Allowed file types: " . implode(',', $allowedfileExtensions);
        }
    }

    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $sql = "INSERT INTO komoditas (nama_bahan, harga_bahan, deskripsi, id_merk, gambar) VALUES ('$nama', '$harga', '$deskripsi', '$id_merk', '$gambar')";
        if ($conn->query($sql) === TRUE) {
            header("Location: crud.php?message=Data berhasil ditambahkan");
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'edit') {
        $sql = "UPDATE komoditas SET nama_bahan='$nama', harga_bahan='$harga', deskripsi='$deskripsi', id_merk='$id_merk'";
        if (!empty($gambar)) {
            $sql .= ", gambar='$gambar'";
        }
        $sql .= " WHERE id_bahan='$id_bahan'";

        if ($conn->query($sql) === TRUE) {
            header("Location: crud.php?message=Data berhasil diupdate");
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

$conn->close();
?>
