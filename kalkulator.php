

<div
      class="hero page-inner overlay"
      style="background-image: url('images/hero_bg_1.jpg')"
    >
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up">Kalkulator</h1>

            <nav
              aria-label="breadcrumb"
              data-aos="fade-up"
              data-aos-delay="200"
            >
              <ol class="breadcrumb text-center justify-content-center">
                <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
                <li
                  class="breadcrumb-item active text-white-50"
                  aria-current="page"
                >
                  Kalkulator
                </li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Cicilan Motor</title>
</head>
<body>
    <h1>Kalkulator Cicilan Motor</h1>
    <table border="1" class="table table-striped table-hover">
    <form method="post" action="index.php?target=terima2">
    <tr>
        <label for="harga_motor">Harga Motor (Rupiah): </label>
        <input type="number" id="harga_motor" name="harga_motor" required min="1">
        <br>
        <label for="tenor">Tenor (tahun): </label>
        <input type="number" id="tenor" name="tenor" required min="1" max="5">
        <br>
        <label for="bunga">Bunga (%): </label>
        <input type="number" id="bunga" name="bunga" step="0.01" required min="5" max="10">
        <br>
        <label for="uang_muka">Uang Muka (%): </label>
        <input type="number" id="uang_muka" name="uang_muka" required min="30" max="100">
        <br>
        <input type="submit" value="Hitung Simulasi">

        </tr>
      </tr>
    </form>
  </table>
  </div>
    </div>