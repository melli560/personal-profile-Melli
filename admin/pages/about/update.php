<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-1">Tambah Data</p>
                <h1 class="h3 mb-1">About Section</h1>
                <p class="text-muted mb-0">Form penambahan data untuk about section</p>
            </div>
        </div>
    </div>

    <section class="row g-3">
        <div class="col-12 col-xl-12">
            <?php
            require 'function/AboutFunction.php';

            // ambil data sesuai id nya 
            $id = $_GET['id'];

            // query data dari database mysqli
            $ambil = $conn->query("SELECT * FROM about_section WHERE id= $id");
            $data = $ambil->fetch_assoc();

            if (isset($_POST['submit'])) {
                if (update($_POST) > 0) {
                    echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href = 'index.php?page=about';
              </script>";
                } else {
                    echo "<script>alert('Data gagal ditambahkan!');</script>";
                }
            }
            ?>

            <form class="panel needs-validation" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <input type="hidden" name="gambarLama" value="<?= htmlspecialchars($data['gambar']); ?>">

                <div class="row g-3">

                    <!-- Judul About -->
                    <div class="col-md-12">
                        <label class="form-label" for="judul">Judul</label>
                        <input class="form-control"
                            id="judul"
                            type="text"
                            name="judul"
                            required
                            value="<?= htmlspecialchars($data['judul']); ?>">
                        <div class="invalid-feedback">Judul wajib diisi.</div>
                    </div>

                    <!-- Deskripsi About -->
                    <div class="col-md-12">
                        <label class="form-label" for="deskripsi">Deskripsi</label>
                        <textarea class="form-control"
                            id="deskripsi"
                            name="deskripsi"
                            rows="5"
                            required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                        <div class="invalid-feedback">Deskripsi wajib diisi.</div>
                    </div>

                    <!-- Gambar Lama -->
                    <div class="col-md-12">
                        <label class="form-label">Foto About Saat Ini</label>
                        <div>
                            <img src="asset/img/<?= htmlspecialchars($data['gambar']); ?>"
                                alt="Gambar About"
                                style="width: 200px;height:auto">
                        </div>
                    </div>

                    <!-- Upload Gambar -->
                    <div class="col-md-12">
                        <label class="form-label" for="gambar">Foto About</label>
                        <input class="form-control"
                            id="gambar"
                            name="gambar"
                            type="file"
                            accept=".jpg,.jpeg,.png">
                        <div class="invalid-feedback">Gambar wajib diinput.</div>
                    </div>

                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-primary" type="submit" name="submit">
                        <i class="bi bi-send" aria-hidden="true"></i>
                        Submit Form
                    </button>
                </div>

            </form>
        </div>
    </section>
</div>