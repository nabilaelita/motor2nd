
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
            <form action="index.php?target=terima3" method="post" enctype="multipart/form-data">
            <tr>
                    <td>ID Barang</td>
                    <td>:<input name="id" type="text" placeholder="Diisi dengan baik dan teliti" size="30" /></td>
                </tr>
                <tr>
                    <td>Nama Barang</td>
                    <td>:<input name="nama" type="text" /></td>
                </tr>
                <tr>
                    <td>Harga Barang</td>
                    <td>:<input name="harga" type="text" /></td>
                </tr>
                <tr>
                    <td>Satuan</td>
                    <td>:<input name="satuan" type="text" /></td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>:<input name="tgl" type="date" /><td>
                </tr>
                <tr>
                    <td>Gambar Ilustrasi</td>
                    <td>:<input name="gambar" type="file" /><td>
                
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
    <div>
        <img src="uploads/nama_file_gambar.jpeg" alt="Gambar Ilustrasi">
    </div>
</div>
</div>

