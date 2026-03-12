<style>
    .container2 {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 10%; 
        padding-bottom: 5%;
    }

    .table-kredit {
        border-collapse: collapse;
        width: 80%;
        text-align:center;
        margin: 20px 0;
    }

    .table-kredit th, .table-kredit td {
        border: 1px solid #ddd;
        padding: 10px;
    }

    .tablw-kredit th {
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

<div class="container2">
<?php
// menghitung pembayaran bulanan 
function hitung_pembayaran_bulanan($jumlah_pinjaman, $bunga, $tenor) {
    $bunga_bulanan = $bunga / 12; // Bunga per bulan
    $jumlah_periode = $tenor * 12; // Jumlah periode dalam bulan
    $pembayaran_bulanan = $jumlah_pinjaman * $bunga_bulanan * (pow(1 + $bunga_bulanan, $jumlah_periode) / (pow(1 + $bunga_bulanan, $jumlah_periode) - 1));
    return $pembayaran_bulanan;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Validasi input
        if (!isset($_POST["harga_motor"]) || $_POST["harga_motor"] <= 0) {
            throw new Exception("Harga motor harus lebih besar dari nol.");
        }

        if (!isset($_POST["tenor"]) || (int)$_POST["tenor"] <= 0) {
            throw new Exception("Tenor harus lebih besar dari nol.");
        }

        if (!isset($_POST["bunga"]) || (float)$_POST["bunga"] <= 0) {
            throw new Exception("Bunga harus lebih besar dari nol.");
        }

        if (!isset($_POST["uang_muka"]) || (float)$_POST["uang_muka"] <= 0) {
            throw new Exception("Uang muka harus lebih besar dari nol.");
        }

        $harga_motor = (float)$_POST["harga_motor"];
        $tenor = (int)$_POST["tenor"];
        $bunga = (float)$_POST["bunga"] / 100; // Bunga dalam desimal
        $uang_muka_persen = (float)$_POST["uang_muka"]; // Uang muka dalam persentase

      
        $uang_muka = $harga_motor * $uang_muka_persen / 100;
        $jumlah_pinjaman = $harga_motor - $uang_muka;

     
        $pembayaran_bulanan = hitung_pembayaran_bulanan($jumlah_pinjaman, $bunga, $tenor);

        $hasil = [
            "harga_motor" => $harga_motor,
            "uang_muka" => number_format($uang_muka, 2),
            "jumlah_pinjaman" => number_format($jumlah_pinjaman, 2),
            "bunga" => number_format($bunga * 100, 2),
            "tenor" => $tenor,
            "pembayaran_bulanan" => number_format($pembayaran_bulanan, 2),
        ];

        // Tampilkan informasi hasil
        
        echo "<p>Harga Motor: Rp " . $hasil["harga_motor"] . "</p>";
        echo "<p>Uang Muka: Rp " . $hasil["uang_muka"] . "</p>";
        echo "<p>Jumlah Pinjaman: Rp " . $hasil["jumlah_pinjaman"] . "</p>";
        echo "<p>Bunga: " . $hasil["bunga"] . "%</p>";
        echo "<p>Tenor: " . $hasil["tenor"] . " tahun</p>";
        echo "<p>Pembayaran Bulanan: Rp " . $hasil["pembayaran_bulanan"] . "</p>";
       


        //  tabel angsuran
        $tabel_angsuran = [];

        // Saldo awal adalah jumlah pinjaman
        $saldo = $jumlah_pinjaman;

        // Perulangan untuk setiap bulan
        for ($i = 1; $i <= $tenor * 12; $i++) {
            $bunga_angsuran = $saldo * ($bunga / 12); // Bunga bulanan
            $pokok_angsuran = $pembayaran_bulanan - $bunga_angsuran; // Pokok angsuran
            $saldo -= $pokok_angsuran; // Kurangi saldo dengan pokok

            // Tambahkan ke tabel angsuran
            $tabel_angsuran[] = [
                "periode" => $i,
                "pokok_angsuran" => number_format($pokok_angsuran, 2),
                "bunga_angsuran" => number_format($bunga_angsuran, 2),
                "saldo" => number_format($saldo, 2)
            ];
        }

        // Tampilkan tabel angsuran
        echo "<h2>Tabel Angsuran</h2>";
        echo "<table class='table-kredit'>";
        echo "<tr><th>Bulan</th><th>Pokok (Rp)</th><th>Bunga (Rp)</th><th>Saldo (Rp)</th></tr>";

        foreach ($tabel_angsuran as $angsuran) {
            echo "<tr>";
            echo "<td>" . $angsuran["periode"] . "</td>";
            echo "<td>" . $angsuran["pokok_angsuran"] . "</td>";
            echo "<td>" . $angsuran["bunga_angsuran"] . "</td>";
            echo "<td>" . $angsuran["saldo"] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } catch (Exception $e) {
        echo "Terjadi kesalahan: " . $e->getMessage();
    }
} else {
    echo "Formulir belum dikirim.";
}
?>
</div>
