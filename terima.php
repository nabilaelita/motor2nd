<style>
    .container2 {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 10%; 
        margin-bottom: 5%;
    }
</style>

<div class="container2">
    <?php
    $nama = $_POST['nama'];
    $tanggal_lahir = $_POST['tgl'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = isset($_POST['gender']) ? $_POST['gender'] : "";
    $tanggal_transaksi = $_POST['transaksi'];
    $layanan_tersedia = isset($_POST['layanan']) ? (is_array($_POST['layanan']) ? $_POST['layanan'] : array()) : array();
    $jenis = $_POST['jenis'];

    switch ($jenis) {
        case "Honda":
            break;
        case "Yamaha":
            break;
        case "Suzuki":
            break;
        case "Kawasaki":
            break;
        case "Lain-lain":
            break;
    }

    echo "<table border='1' style='margin: 0 auto;'>"; // Add 'margin: 0 auto;' to center the table
    echo "<tr><td>Nama:</td><td>$nama</td></tr>";
    echo "<tr><td>Tanggal Lahir:</td><td>$tanggal_lahir</td></tr>";
    echo "<tr><td>Alamat:</td><td>$alamat</td></tr>";
    echo "<tr><td>Jenis Kelamin:</td><td>$jenis_kelamin</td></tr>";
    echo "<tr><td>Tanggal Transaksi:</td><td>$tanggal_transaksi</td></tr>";
    echo "<tr><td>Layanan Tersedia:</td><td>";
    if (!empty($layanan_tersedia)) {
        foreach ($layanan_tersedia as $value) {
            echo $value . ", ";
        }
    }
    echo "<tr><td>Jenis Motor:</td><td>$jenis</td></tr>";
    
    echo "</td></tr>";
    echo "</table>";
    ?>
</div>