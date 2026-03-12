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
<div
      class="hero page-inner overlay"
      style="background-image: url('images/hero_bg_3.jpg')"
    >
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up">Formulir</h1>

            <nav
              aria-label="breadcrumb"
              data-aos="fade-up"
              data-aos-delay="200"
            >
              <ol class="breadcrumb text-center justify-content-center">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li
                  class="breadcrumb-item active text-white-50"
                  aria-current="page"
                >
                  Formulir
                </li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
    <br>
    <div class="contain">
        <h2 class="text-center">Formulir Jual Beli Motor</h2>
        <table border="1" class="table table-striped table-hover">
            <form action="index.php?target=terima" method="post"> 
                <tr>
                    <td>Nama</td>
                    <td>:<input name="nama" type="text" placeholder="Diisi dengan baik dan teliti" size="30" /></td>
                </tr>
                <tr>
                    <td>Tanggal lahir</td>
                    <td>:<input name="tgl" type="date" /></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:<input name="alamat" type="textarea" /></td>
                </tr>
                <tr>
                    <td rowspan="2">Jenis Kelamin</td>
                    <td>:<input type="radio" name="gender" value="laki-laki" />pria</td>
                </tr>
                <tr>
                    <td>:<input type="radio" name="gender" value="Perempuan" />wanita</td>
                </tr>
                <tr>
                    <td>Tanggal Transaksi</td>
                    <td>:<input name="transaksi" type="date" />
                    <td>
                </tr>
                <tr>
                    <td rowspan="4">Layanan Tersedia</td>
                    <td>:<input type="checkbox" name="layanan[]" value="deskripsi motor" />Deskripsi Motor
                    <td>
                </tr>
                <tr>
                    <td>:<input type="checkbox" name="layanan[]" value="proses pembelian" />Proses Pembelian
                    <td>
                </tr>
                <tr>
                    <td>:<input type="checkbox" name="layanan[]" value="layanan keuangan" />Layanan Keuangan</td>
                </tr>
                <tr>
                    <td>:<input type="checkbox" name="layanan[]" value="pusat bantuan" />Pusat Bantuan</td>
                </tr>
                <tr>
                    <td>Jenis Motor</td>
                    <td>
                        <select name="jenis">
                            <option value="Yamaha">Yamaha</option>
                            <option value="Honda" selected>Honda</option>
                            <option value="Suzuki">Suzuki</option>
                            <option value="Kawasaki">Kawasaki</option>
                            <option value="Ducati">Ducati</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="Input Data" />
                        <input type="reset" value="Hapus Data" />

                    </td>

                </tr>
                </tr>
            </form>
        </table>
    </div>

   