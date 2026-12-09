
<?php
include 'database/connection.php';

// Pengaman jika input gambar belum tersedia
if (!isset($_FILES['gambar'])) {
    $_FILES['gambar'] = [
        'name' => '',
        'size' => 0,
        'error' => UPLOAD_ERR_NO_FILE,
        'tmp_name' => ''
    ];
}

// Proses Tambah Data portfolio
function tambah($portfolio)

{
    global $conn;

    $judul = htmlspecialchars($portfolio['judul']);
    $deskripsi = htmlspecialchars($portfolio['deskripsi']);
    $kategori = htmlspecialchars($portfolio['kategori']);

    // Upload gambar
    $gambar = uploadGambarPortfolio();

    if (!$gambar) {
        return false;
    }

    $query = "INSERT INTO portfolio_section (judul, deskripsi, gambar, kategori)
VALUES ('$judul', '$deskripsi', '$gambar', '$kategori')";
    $judul = mysqli_query($conn, $query);

    if (!$judul) {
        die('Query gagal: ' . mysqli_error($conn));
    }

    return mysqli_affected_rows($conn);
}

// Function Upload Gambar Portfolio
function uploadGambarPortfolio()
{
    if (!isset($_FILES['gambar'])) {
        echo "<script>alert('Input gambar tidak ditemukan!');</script>";
        return false;
    }

    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    if ($error !== UPLOAD_ERR_OK) {
        echo "<script>alert('Terjadi kesalahan saat mengupload gambar!');</script>";
        return false;
    }

    // Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, atau PNG!');</script>";
        return false;
    }

    // Cek ukuran maksimal 2MB
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar maksimal 2MB!');</script>";
        return false;
    }

    // Nama file acak
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // TAMBAHAN: Lokasi folder gambar yang benar
    $folderGambar = __DIR__ . '/../asset/img/';

    if (!is_dir($folderGambar)) {
        mkdir($folderGambar, 0777, true);
    }

    if (!move_uploaded_file($tmpName, $folderGambar . $namaFileBaru)) {
        echo "<script>alert('Gagal memindahkan gambar!');</script>";
        return false;
    }

    return $namaFileBaru;
}

// Function Update Portfolio
function update($portfolio)
{
    global $conn;

    $id = (int) $portfolio['id'];
    $judul = htmlspecialchars($portfolio['judul']);
    $deskripsi = htmlspecialchars($portfolio['deskripsi']);
    $gambarLama = htmlspecialchars($portfolio['gambarLama']);

    if (!isset($_FILES['gambar'])) {
        $_FILES['gambar'] = [
            'name' => '',
            'size' => 0,
            'error' => UPLOAD_ERR_NO_FILE,
            'tmp_name' => ''
        ];
    }

    // Jika tidak memilih gambar baru
    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambarPortfolio();

        if (!$gambar) {
            return false;
        }
    }

    // Query update
    $query = "UPDATE portfolio_section SET
                judul = '$judul',
                deskripsi = '$deskripsi',
                gambar = '$gambar'
                WHERE id = '$id'";

    $hasil = mysqli_query($conn, $query);

    if (!$hasil) {
        die('Query gagal: ' . mysqli_error($conn));
    }

    // Hapus gambar lama jika gambar berhasil diganti
    if ($_FILES['gambar']['error'] !== 4) {

        $pathGambarLama = __DIR__ . '/../asset/img/' . basename($gambarLama);

        if (
            !empty($gambarLama) &&
            file_exists($pathGambarLama) &&
            is_file($pathGambarLama)
        ) {
            unlink($pathGambarLama);
        }
    }

    return mysqli_affected_rows($conn);
}

// Function Delete Portfolio
function delete($id)
{
    global $conn;

    $idHapus = (int) $id;

    // Ambil data gambar dari database
    $result = mysqli_query(
        $conn,
        "SELECT * FROM portfolio_section WHERE id = '$idHapus'"
    );

    $portfolio = mysqli_fetch_assoc($result);

    if ($portfolio) {

        // Lokasi gambar yang benar
        $pathGambar = __DIR__ . '/../asset/img/' . basename($portfolio['gambar']);

        // Hapus gambar dari folder
        if (
            !empty($portfolio['gambar']) &&
            file_exists($pathGambar) &&
            is_file($pathGambar)
        ) {
            unlink($pathGambar);
        }
    }

    // Hapus data dari database
    mysqli_query(
        $conn,
        "DELETE FROM portfolio_section WHERE id = '$idHapus'"
    );

    return mysqli_affected_rows($conn);
}
