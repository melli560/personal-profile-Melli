<section id="contact" class="contact section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Contact</h2>
    <p>
      Apakah anda ingin mengobrol dengan saya!
    </p>
  </div>
  <!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="info-wrap" data-aos="fade-up" data-aos-delay="200">
      <div class="row gy-5">
        <div class="col-lg-4">
          <div class="info-item d-flex align-items-center">
            <i class="bi bi-geo-alt flex-shrink-0"></i>
            <div class="info-item">
              <div>
                <h3>Alamat</h3>
                <p>Sorogenen.Dk.Bibis.Timbulharjo Sewon Bantul</p>
              </div>
            </div>
          </div>
        </div>
        <!-- End Info Item -->

        <div class="col-lg-4">
          <div class="info-item d-flex align-items-center">
            <i class="bi bi-telephone flex-shrink-0"></i>
            <div>
              <h3>Telepon<br /></h3>
              <p>088983731217</p>
            </div>
          </div>
        </div>
        <!-- End Info Item -->

        <div class="col-lg-4">
          <div class="info-item d-flex align-items-center">
            <i class="bi bi-envelope flex-shrink-0"></i>
            <div>
              <h3>Email</h3>
              <p>melliwati61gmailcom</p>
            </div>
          </div>
        </div>
        <!-- End Info Item -->
      </div>
    </div>
    <?php
    require 'visitor/function/contactFunction.php';

    if (isset($_POST['kirim'])) {
      if (tambah($_POST) > 0) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href = 'index.php';
              </script>";
      } else {
        echo "<script>alert('Data gagal ditambahkan!');</script>";
      }
    }
    ?>
    <form
      method="POST"
      class="card from-control">
      <div class="row gy-4">
        <div class="col-md-6">
          <input
            type="text"
            name="nama_pengirim"
            id="nama_pengirim"
            class="form-control"
            placeholder="Nama"
            required="" />
        </div>

        <div class="col-md-6">
          <input
            type="email"
            name="email_pengirim"
            id="email_pengirim"
            class="form-control"
            placeholder="Your Email"
            required="" />
        </div>

        <div class="col-md-12">
          <input
            type="text"
            class="form-control"
            name="subjek"
            id="subjek"
            placeholder="Subjek"
            required="" />
        </div>

        <div class="col-md-12">
          <textarea
            class="form-control"
            name="pesan"
            id="pesan"
            rows="6"
            placeholder="pesan"
            required=""></textarea>
        </div>

      </div class="col-md-12 text-center">
  </div>

  <button type="submit" name="kirim">Kirim Pesan</button>
  </div>
  </div>
  </form>
  <!-- End Contact Form -->
  </div>
</section>