<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-1">Update Data</p>
                <h1 class="h3 mb-1">Portfolio Section</h1>
                <p class="text-muted mb-0">Form perubahan data untuk portfolio section</p>
            </div>
        </div>
    </div>

    <section class="row g-3">
        <div class="col-12 col-xl-12">
            <?php
            require 'function/PortfolioFunction.php';

            // Ambil data sesuai ID
            $id = (int) $_GET['id'];

            // Query data dari database
            $ambil = $conn->query("SELECT * FROM portfolio_section WHERE id = $id");
            $data = $ambil->fetch_assoc();

            if (!$data) {
                echo "<script>
                    alert('Data portfolio tidak ditemukan!');
                    document.location.href = 'index.php?page=portfolio';
                </script>";
                exit;
            }

            if (isset($_POST['submit'])) {
                if (update($_POST) !== false) {
                    echo "<script>
                        alert('Data portfolio berhasil diubah!');
                        document.location.href = 'index.php?page=portfolio';
                    </script>";
                    exit;
                } else {
                    echo "<script>alert('Data portfolio gagal diubah!');</script>";
                }
            }
            ?>

            <form class="panel needs-validation" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <input type="hidden" name="gambarLama" value="<?= htmlspecialchars($data['gambar']) ?>">

                <div class="row g-3">

                    <div class="col-md-12">
                        <label class="form-label" for="judul">Judul</label>
                        <input class="form-control" id="judul" type="text" name="judul"
                            required value="<?= htmlspecialchars($data['judul']) ?>">
                        <div class="invalid-feedback">Judul wajib diisi.</div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label" for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi"
                            rows="4" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
                        <div class="invalid-feedback">Deskripsi wajib diisi.</div>
                    </div>
                    <!-- Pilihan Kategori Portfolio -->
                    <div class="col-md-12">
                        <label class="form-label" for="kategori">Kategori Portfolio</label>
                        <select class="form-select" id="kategori" name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>

                            <option value="pramuka"
                                <?= ($data['kategori'] == 'pramuka') ? 'selected' : '' ?>>
                                Ekstra
                            </option>

                            <option value="sertifikat"
                                <?= ($data['kategori'] == 'sertifikat') ? 'selected' : '' ?>>
                                Sertifikat
                            </option>

                            <option value="kegiatan-lainnya"
                                <?= ($data['kategori'] == 'kegiatan-lainnya') ? 'selected' : '' ?>>
                                Kegiatan lain
                            </option>
                        </select>
                    </div>

                    <!-- Menampilkan gambar lama -->
                    <div class="col-md-12">
                        <label class="form-label">Gambar Lama</label><br>
                        <img src="asset/img/<?= htmlspecialchars($data['gambar']) ?>"
                            alt="Gambar Portfolio"
                            style="width: 200px; height: auto; border-radius: 8px;">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label" for="gambar">Ganti Gambar Portfolio</label>
                        <input class="form-control" id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2MB.</small>
                    </div>

                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-primary" type="submit" name="submit">
                        <i class="bi bi-send" aria-hidden="true"></i> Update Data
                    </button>
                </div>

            </form>
        </div>
    </section>
</div>