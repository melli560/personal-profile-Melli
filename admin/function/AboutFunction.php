<?php
include 'database/connection.php';

// Proses Tabah Data about 
function tambah($about)
{

    global $conn;
    // Kirim data nama lengkap ke dalam kolom nama lengkap
    $judul = htmlspecialchars($about['judul']);
    $deskripsi = htmlspecialchars($about['deskripsi']);
    // Kirim file gambar lewatbfunnction uploadGambar
    $gambar = uploadGambar();

    // Kirim semua data ke dalam tabel dan kolom 
    $query = "INSERT INTO `about_section` (judul, deskripsi,gambar)
    VALUES ('$judul','$deskripsi','$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function uploadGambar()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // Cek apakah gambar sudah dipilih
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, atau PNG!');</script>";
        return false;
    }

    // Cek ukuran file (maksimal 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar maksimal 2MB!');</script>";
        return false;
    }

    // Buat nama file acak agar tidak bentrok
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Pindahkan file ke folder 'img/' (pastikan folder ini sudah dibuat)
    move_uploaded_file($tmpName, 'asset/img/' . $namaFileBaru);

    return $namaFileBaru;
}

function update($about)
{
    global $conn;
    $id         = $about['id'];
    $judul      = htmlspecialchars($about['judul']);
    $deskripsi  = htmlspecialchars($about['deskripsi']);
    $gambarLama = htmlspecialchars($about['gambarLama']);

    if ($_FILES['gambar']['error'] === 4) {
        // tidak pilih gambar baru, pakai gambar lama
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        if (!$gambar) {
            return false;
        }
        // hapus file gambar lama
        $pathGambarLama = __DIR__ . '/../assets/img/' . $gambarLama;
        if (file_exists($pathGambarLama) && is_file($pathGambarLama)) {
            unlink($pathGambarLama);
        }
    }

    $query = "UPDATE about_section SET
                judul = '$judul',
                deskripsi = '$deskripsi',
                gambar = '$gambar'
              WHERE id = $id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function hapusAbout($id)
{
    global $conn;
    $idHapus = htmlspecialchars($id);

    // ambil data gambar dari database
    $result = mysqli_query($conn, "SELECT * FROM about_section WHERE id = '$id'");
    $about = mysqli_fetch_assoc($result);

    if ($about) {

        $pathGambar = __DIR__ . '/asset/img/' . $about['gambar'];
        if (!empty($hero['gambar']) && file_exists($pathGambar) && is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }

    mysqli_query($conn, "DELETE FROM about_section WHERE id = '$id'");

    return mysqli_affected_rows($conn);
}
