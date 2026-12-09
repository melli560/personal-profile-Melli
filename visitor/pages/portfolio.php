<?php
// Hubungkan ke database
require_once __DIR__ . '/../database/connection.php';

// Ambil semua data portfolio dari database
$query = mysqli_query($conn, "SELECT * FROM portfolio_section ORDER BY id DESC");
?>

<section id="portfolio" class="portfolio section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>My Portfolio</h2>
    <p>
      Beberapa kegiatan dan karya pilihan yang mencerminkan hal positif dan pengalaman saya.
    </p>
  </div>

  <div class="container">

    <div class="isotope-layout"
      data-default-filter="*"
      data-layout="masonry"
      data-sort="original-order">

      <!-- Kategori Portfolio -->
      <ul class="portfolio-filters isotope-filters"
        data-aos="fade-up"
        data-aos-delay="100">

        <li data-filter="*" class="filter-active">All</li>
        <li data-filter=".filter-pramuka">Ekstra</li>
        <li data-filter=".filter-sertifikat">Sertifikat</li>
        <li data-filter=".filter-kegiatan-lainnya">Kegiatan lain</li>

      </ul>

      <!-- Portfolio Container -->
      <div class="row gy-4 isotope-container"
        data-aos="fade-up"
        data-aos-delay="200">

        <?php while ($row = mysqli_fetch_assoc($query)) {

          // Ambil kategori dari database
          $kategori = $row['kategori'];

          // Amankan nama kategori untuk class filter
          $filter = 'filter-' . $kategori;
        ?>

          <div class="col-lg-4 col-md-6 portfolio-item isotope-item <?= htmlspecialchars($filter) ?>">

            <div class="portfolio-content h-100">

              <!-- Gambar Portfolio -->
              <img
                src="admin/asset/img/<?= htmlspecialchars($row['gambar']) ?>"
                class="img-fluid"
                alt="<?= htmlspecialchars($row['judul']) ?>">

              <div class="portfolio-info">

                <!-- Judul -->
                <h4><?= htmlspecialchars($row['judul']) ?></h4>

                <!-- Deskripsi -->
                <p><?= htmlspecialchars($row['deskripsi']) ?></p>

                <!-- Preview Gambar -->
                <a
                  href="admin/asset/img/<?= htmlspecialchars($row['gambar']) ?>"
                  title="<?= htmlspecialchars($row['judul']) ?>"
                  data-gallery="portfolio-gallery-<?= htmlspecialchars($kategori) ?>"
                  class="glightbox preview-link">
                  <i class="bi bi-zoom-in"></i>
                </a>

              </div>
            </div>
          </div>

        <?php } ?>

      </div>
    </div>
  </div>
</section>