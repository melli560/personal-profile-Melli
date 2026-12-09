<?php
include 'database/connection.php';

// Tambahan: Proses Hapus Data Portfolio
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $query = mysqli_prepare($conn, "DELETE FROM portfolio_section WHERE id = ?");
    mysqli_stmt_bind_param($query, "i", $id);

    if (mysqli_stmt_execute($query)) {
        echo "<script>
            alert('Data portfolio berhasil dihapus!');
            window.location.href = 'index.php?page=portfolio';
        </script>";
    } else {
        echo "<script>
            alert('Data portfolio gagal dihapus!');
            window.location.href = 'index.php?page=portfolio';
        </script>";
    }

    mysqli_stmt_close($query);
    exit;
}
?>

<style>
    th,
    td {

        text-align: center;
    }
</style>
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
        <a class="btn btn-primary btn-md" href="index.php?page=portfolio-tambah">Tambah Data</a>

    </div>

    <section class="panel">

        <div class="table-responsive">
            <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Kategori</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // fungsinya ngasih nomor yang berurutan dimulai
                    $i = 1;
                    $data = mysqli_query($conn, "SELECT * FROM 
                    portfolio_section");
                    while ($row = mysqli_fetch_assoc($data)) {
                    ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $row['judul'] ?></td>
                            <td><?= $row['deskripsi'] ?></td>
                            <td><?= $row['gambar'] ?></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td class="d-flex justify-content-center">
                                <a class="btn btn-warning btn-sm" href="index.php?page=portfolio-update&id=<?= $row['id'] ?>"><i class="bi bi-pencil"></i></a>

                                <!-- Tambahan: Tombol Hapus -->
                                <a class="btn btn-danger btn-sm ms-2"
                                    href="index.php?page=portfolio&hapus=<?= $row['id'] ?>"
                                    onclick="return confirm('Apakah kamu yakin ingin menghapus data portfolio ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>

                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</div>