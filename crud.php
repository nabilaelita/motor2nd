
<div class="container center-table">
    <div class="table-container">
        <div class="btn-container"><br><br><br><br><br><br>
            <a href="kelola.php?action=add" type="button" class="btn btn-primary">Tambah Data</a>
        </div>
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Harga Barang</th>
                    <th>Merek Barang</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'koneksi.php';

                $sql = "SELECT komoditas.*, merk.nama_merk 
                        FROM komoditas 
                        INNER JOIN merk ON komoditas.id_merk = merk.id_merk;";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id_bahan']}</td>
                                <td>{$row['nama_bahan']}</td>
                                <td>{$row['harga_bahan']}</td>
                                <td>{$row['nama_merk']}</td>
                                <td>{$row['deskripsi']}</td>
                                <td><img src='{$row['gambar']}' style='width: 150px'></td>
                                <td class='actions'>
                                    <a href='kelola.php?action=edit&id={$row['id_bahan']}' class='btn btn-success btn-sm'>Edit</a>
                                    <a href='hapus.php?id_bahan={$row['id_bahan']}' class='btn btn-danger btn-sm'>Hapus</a>
                                </td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</div>
