<?php
include 'database/connection.php';

// Mengambil data pesan dari database
$data = mysqli_query($conn, "SELECT * FROM contact_section ORDER BY id DESC");
?>

<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-1">Data</p>
                <h1 class="h3 mb-1">Tables</h1>
                <p class="text-muted mb-0">Use responsive, searchable tables for operational records.</p>
            </div>
        </div>

    </div>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="h5 mb-1 section-title">
                    <i class="bi bi-table" aria-hidden="true"></i>
                    <span>Data Contact</span>
                </h2>
                <p class="text-muted mb-0">Daftar pesan dari pengunjung website.</p>
            </div>

            <input class="form-control form-control-sm table-search"
                type="search"
                placeholder="Cari pesan..."
                data-table-search="ordersTable"
                aria-label="Cari pesan">
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengirim</th>
                        <th>Email</th>
                        <th>Subjek</th>
                        <th>Pesan</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    // Nomor urut data
                    $i = 1;

                    while ($row = mysqli_fetch_assoc($data)) {
                    ?>

                        <tr>
                            <td class="fw-semibold"><?= $i++; ?></td>

                            <td>
                                <?= htmlspecialchars($row['nama_pengirim']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['email_pengirim']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['subjek']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['pesan']); ?>
                            </td>

                            <td class="text-end">
                                <button class="btn btn-light btn-sm"
                                    type="button"
                                    onclick="alert('<?= htmlspecialchars(addslashes($row['pesan']), ENT_QUOTES); ?>')">
                                    View
                                </button>
                            </td>
                        </tr>

                    <?php } ?>

                    <?php if (mysqli_num_rows($data) == 0) { ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada pesan dari pengunjung.
                            </td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>
    </section>
</div>