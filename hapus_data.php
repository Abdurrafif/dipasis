<?php
include 'koneksi.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Ambil nama file gambar terlebih dahulu untuk dihapus dari folder uploads
    $sql_get = "SELECT bukti_bayar FROM pembayaran WHERE id = '$id'";
    $res_get = mysqli_query($conn, $sql_get);
    $data = mysqli_fetch_assoc($res_get);

    if ($data) {
        $path = "uploads/" . $data['bukti_bayar'];
        if (file_exists($path)) {
            unlink($path); // Menghapus file gambar dari server
        }
    }

    // Hapus data dari database
    $query = "DELETE FROM pembayaran WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "error";
    }
}
