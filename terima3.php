<style>
    .container2 {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 20%; 
        padding-bottom: 10%;
    }

    .table-kredit {
        border-collapse: collapse;
        width: 80%;
        text-align:center;
        margin: 20px 0;
    }

    .table-kredit th, .table-kredit td {
        border: 1px solid #ddd;
        padding: 20px;
    }

    .table-kredit th {
        background-color: #f2f2f2;
        font-weight: bold;
    }

    h2 {
        text-align: center;
        color: #333;
    }

    p {
        text-align: center;
        color: #555;
    }
</style>
    <div class="contain">
        <h2 class="text-center">Formulir Jual Beli Motor</h2>
        <table border="1" class="table table-striped table-hover">
            <form action="index.php?target=barang.php" method="post"> 
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idBarang = $_POST['id'];
    $namaBarang = $_POST['nama'];
    $hargaBarang = $_POST['harga'];
    $satuanBarang = $_POST['satuan'];
    $tanggalInput = date('j F Y', strtotime($_POST['tgl']));

    // Cek apakah ada file yang diunggah
    if (isset($_FILES['gambar'])) {
        $namaFile = $_FILES['gambar']['name'];
        $tmpFile = $_FILES['gambar']['tmp_name'];
        $ukuranFile = $_FILES['gambar']['size'];
        $errorFile = $_FILES['gambar']['error'];

        // Cek apakah ada error pada file
        if ($errorFile === 0) {
            if ($ukuranFile <= 1000000) {
                // Direktori tempat menyimpan file
                $direktoriUpload = 'uploads/';

                // Memindahkan file ke direktori upload dengan nama unik
                $namaFileBaru = uniqid() . '_' . basename($namaFile);
                $lokasiBaru = $direktoriUpload . $namaFileBaru;
                move_uploaded_file($tmpFile, $lokasiBaru);

                // Menyimpan data ke file teks
                $data = "$idBarang,$namaBarang,$hargaBarang,$satuanBarang,$namaFileBaru,$tanggalInput\n";
                $fileData = 'data_produk.txt';
                file_put_contents($fileData, $data, FILE_APPEND | LOCK_EX);

                echo "<div>Data berhasil disimpan.</div>";
            } else {
                echo "<div>Ukuran file terlalu besar. Maksimal 1MB.</div>";
            }
        } else {
            echo "<div>Terjadi kesalahan saat mengunggah file.</div>";
        }
    }
}

// Tampilkan data barang/jasa dari file teks
$fileData = 'data_produk.txt';
if (file_exists($fileData)) {
    $dataBarang = file($fileData, FILE_IGNORE_NEW_LINES);
    if (!empty($dataBarang)) {
        echo "<h2>Data Barang/Jasa</h2>";
        echo "<table class='table-kredit'>";
        echo "<tr><th>No</th><th>ID Barang</th><th>Nama Barang</th><th>Harga</th><th>Satuan</th><th>Gambar</th><th>Tanggal Input</th></tr>";

        $no = 1;
        foreach ($dataBarang as $barang) {
            $detailBarang = explode(',', $barang);
            echo "<tr>";
            echo "<td>$no</td>";
            echo "<td>{$detailBarang[0]}</td>";
            echo "<td>{$detailBarang[1]}</td>";
            echo "<td>{$detailBarang[2]}</td>";
            echo "<td>{$detailBarang[3]}</td>";
            echo "<td><img src='uploads/{$detailBarang[4]}' alt='{$detailBarang[1]}' width='100'></td>";
            echo "<td>{$detailBarang[5]}</td>";
            echo "</tr>";
            $no++;
        }

        echo "</table>";
    } else {
        echo "<div>Data barang/jasa belum tersedia.</div>";
    }
} else {
    echo "<div>File data tidak ditemukan.</div>";
}
?>