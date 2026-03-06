<?php
include 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');
$tanggal_sekarang = date('d F Y');
$item_pilihan = isset($_GET['item']) ? htmlspecialchars($_GET['item']) : 'General';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['company_name'];
    $metode = $_POST['payment_method'];
    $nominal = $_POST['nominal']; // Tangkap input nominal baru

    // Upload Gambar
    $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
    $nama_file = $_FILES['payment_proof']['name'];
    $x = explode('.', $nama_file);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['payment_proof']['tmp_name'];
    $nama_baru = time() . "_" . $nama_file; // Biar nama file tidak bentrok

    if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {

        // Tambahkan kode ini sebelum baris move_uploaded_file
        if (!file_exists('uploads')) {
            mkdir('uploads', 0777, true);
        }

        // Baru kemudian baris move_uploaded_file Anda
        move_uploaded_file($file_tmp, 'uploads/' . $nama_baru);

        // move_uploaded_file($file_tmp, 'uploads/' . $nama_baru);

        // Query Simpan ke Database
        $query = "INSERT INTO pembayaran (tanggal, item_pembayaran, nama_penyewa, metode_pembayaran, nominal, bukti_bayar) 
                  VALUES ('$tanggal_sekarang', '$item_pilihan', '$nama', '$metode', '$nominal', '$nama_baru')";

        if (mysqli_query($conn, $query)) {
            $status_pembayaran = 'success';
        } else {
            $status_pembayaran = 'error';
        }
    }
}
?>

<?php
// Mengambil nama item dari URL (berdasarkan yang diklik di index.php)
$item_pilihan = isset($_GET['item']) ? htmlspecialchars($_GET['item']) : 'Pembayaran Tidak Diketahui';
$status_pembayaran = '';

// Proses backend ketika form di-submit (Langkah: Submit Payment -> Process Payment)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulasi menangkap data
    $company_name = $_POST['company_name'];
    $payment_method = $_POST['payment_method'];

    // Simulasi Process Payment (Mengecek apakah ada file bukti pembayaran yang diunggah)
    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
        $status_pembayaran = 'success'; // Langkah: Payment Successful
    } else {
        $status_pembayaran = 'error';   // Langkah: Payment Failed
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembayaran - PT. Pasar Rauh</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --dark-blue: #1A365D;
            --light-blue: #3182CE;
            --grey: #F1F5F9;
            --white: #FFFFFF;
            --black: #111827;
            --text-grey: #64748B;
        }

        body {
            background-color: #E2E8F0;
            font-family: 'Segoe UI', Roboto, sans-serif;
            color: var(--black);
        }

        .app-container {
            max-width: 480px;
            margin: 0 auto;
            background-color: var(--grey);
            min-height: 100vh;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .header-bg {
            background: linear-gradient(135deg, var(--dark-blue), var(--light-blue));
            color: var(--white);
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .back-btn {
            color: var(--white);
            font-size: 1.5rem;
            text-decoration: none;
        }

        .form-wrapper {
            padding: 1.5rem;
            flex-grow: 1;
        }

        .form-card {
            background-color: var(--white);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--dark-blue);
        }

        .btn-submit {
            background-color: var(--dark-blue);
            color: var(--white);
            font-weight: 600;
            border-radius: 10px;
            padding: 0.8rem;
            width: 100%;
            border: none;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background-color: var(--light-blue);
        }

        /* --- Tambahkan CSS ini di dalam tag <style> form_bayar.php --- */
        .logo-mini {
            width: 40px;
            height: 40px;
            background-color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .logo-mini img {
            width: 80%;
            height: auto;
        }
    </style>
</head>

<body>

    <div class="app-container">
        <!-- <div class="header-bg">
            <a href="index.php" class="back-btn"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h5 class="mb-0 fw-bold">Detail Pembayaran</h5>
                <small class="opacity-75"><?= $item_pilihan ?></small>
            </div>
        </div> -->

        <!-- <div class="header-bg">
            <a href="index.php" class="back-btn"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h5 class="mb-0 fw-bold">Detail Pembayaran</h5>
                <small class="opacity-75"><?= $item_pilihan ?></small>
            </div>
        </div> -->

        <div class="header-bg">
            <a href="index.php" class="back-btn"><i class="bi bi-arrow-left"></i></a>

            <div class="logo-mini ms-2 me-3">
                <img src="logo_pr_head.png" alt="Logo PR">
            </div>

            <div>
                <h5 class="mb-0 fw-bold">Detail Pembayaran</h5>
                <small class="opacity-75"><?= $item_pilihan ?></small>
            </div>
        </div>

        <div class="form-wrapper">
            <div class="form-card">
                <form id="formPembayaran" method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label text-muted">Tanggal Pembayaran</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-calendar3 text-primary"></i>
                            </span>
                            <input type="text" class="form-control bg-light border-start-0 fw-bold"
                                name="transaction_date"
                                value="<?= $tanggal_sekarang; ?>"
                                readonly>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">*Tanggal ditentukan otomatis oleh sistem</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Perusahaan / Penyewa</label>
                        <input type="text" class="form-control" name="company_name" id="company_name" placeholder="Contoh: Toko Berkah" required>
                    </div>

                    <!-- <div class="mb-3">
                        <label class="form-label">Nama Perusahaan / Penyewa</label>
                        <input type="text" class="form-control" name="company_name" id="company_name" placeholder="Contoh: Toko Berkah" required>
                    </div> -->

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select class="form-select" name="payment_method" id="payment_method" onchange="tampilkanDetailBayar(this.value)" required>
                            <option value="" disabled selected>Pilih metode...</option>
                            <option value="Scan QRIS">Scan QRIS</option>
                            <option value="Transfer Dana">Transfer Dana</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nominal Pembayaran (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" class="form-control" name="nominal" placeholder="Contoh: 50000" required>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">*Masukkan angka saja tanpa titik/koma</small>
                    </div>

                    <div id="detail_pembayaran" class="mb-3 p-3 rounded" style="display:none; background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Upload Bukti Pembayaran</label>
                        <input class="form-control" type="file" name="payment_proof" id="payment_proof" accept="image/*" required>
                        <small class="text-muted" style="font-size: 0.8rem;">Lampirkan screenshot atau foto struk.</small>
                    </div>

                    <!-- <button type="button" class="btn-submit" onclick="validasiDanKonfirmasi()">Kirim Pembayaran</button> -->
                    <button type="button" class="btn-submit mb-2" onclick="validasiDanKonfirmasi()">Kirim Pembayaran</button>

                    <a href="index.php" class="btn btn-outline-secondary w-100 fw-bold" style="border-radius: 10px; padding: 0.8rem;">
                        <i class="bi bi-x-circle me-1"></i> Batal / Pilih Ulang
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        /**
         * Fungsi untuk menampilkan detail instruksi pembayaran
         * Berdasarkan pilihan metode (QRIS, Dana, atau Bank)
         */
        function tampilkanDetailBayar(metode) {
            const detailDiv = document.getElementById('detail_pembayaran');
            detailDiv.style.display = 'block';
            let konten = "";

            // Logika tampilan berdasarkan input user
            if (metode === "Scan QRIS") {
                konten = `
                <div class="text-center animate__animated animate__fadeIn">
                    <small class="text-muted d-block mb-2">Silakan Scan Kode QRIS Resmi:</small>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=PT_PASAR_RAUH_PAYMENT" 
                         alt="QRIS PT Pasar Rauh" 
                         class="img-fluid rounded shadow-sm border p-2 bg-white" 
                         style="max-width: 160px;">
                    <p class="mt-2 mb-0 fw-bold text-dark">PT. PASAR RAUH</p>
                    <span class="badge bg-success" style="font-size: 0.7rem;">NMID: ID1234567890</span>
                </div>`;
            } else if (metode === "Transfer Dana") {
                konten = `
                <div class="d-flex align-items-center animate__animated animate__fadeIn">
                    <div class="bg-light p-2 rounded-circle me-3">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_danain.png" alt="Dana" style="width: 35px;">
                    </div>
                    <div>
                        <small class="text-muted d-block">Nomor Akun DANA:</small>
                        <strong class="fs-5 text-primary">085161749544</strong>
                        <small class="d-block text-secondary">a.n PT. Pasar Rauh</small>
                    </div>
                </div>`;
            } else if (metode === "Transfer Bank") {
                konten = `
                <div class="small animate__animated animate__fadeIn">
                    <p class="text-muted mb-2 border-bottom pb-1">Silakan transfer ke salah satu rekening:</p>
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-wallet2 text-primary me-2"></i><strong>BCA</strong></span>
                        <span class="badge bg-light text-dark border">8127367812</span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-wallet2 text-primary me-2"></i><strong>Mandiri</strong></span>
                        <span class="badge bg-light text-dark border">6127318298328</span>
                    </div>
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-wallet2 text-primary me-2"></i><strong>Permata</strong></span>
                        <span class="badge bg-light text-dark border">957727127</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-wallet2 text-primary me-2"></i><strong>Seabank</strong></span>
                        <span class="badge bg-light text-dark border">672312389993</span>
                    </div>
                    <div class="mt-2 pt-2 border-top text-center">
                        <small class="text-danger fw-bold">*Semua Rekening a.n PT. Pasar Rauh</small>
                    </div>
                </div>`;
            }

            detailDiv.innerHTML = konten;
        }

        /**
         * Fungsi Validasi & Konfirmasi sesuai Flowchart
         */
        function validasiDanKonfirmasi() {
            const form = document.getElementById('formPembayaran');
            const company = document.getElementById('company_name').value;
            const method = document.getElementById('payment_method').value;
            const nominal = document.querySelector('input[name="nominal"]').value; // Ambil nilai nominal
            const proof = document.getElementById('payment_proof').value;

            // 1. Langkah: Validate Input Data
            if (!company || !method || !proof || !nominal) {
                Swal.fire({
                    title: 'Data Belum Lengkap!',
                    text: 'Mohon isi semua data (termasuk nominal) dan lampirkan bukti bayar.',
                    icon: 'warning',
                    confirmButtonColor: '#1A365D'
                });
                return;
            }

            // Fungsi untuk format rupiah di tampilan konfirmasi
            const formatRupiah = (angka) => {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(angka);
            };

            // 2. Langkah: Confirm Data
            Swal.fire({
                title: 'Konfirmasi Data',
                html: `Apakah data ini sudah benar?<br><br>
        <div class="text-start small bg-light p-3 rounded border">
            <b>Tanggal:</b> <?= $tanggal_sekarang; ?><br>
            <b>Penyewa:</b> ${company}<br>
            <b>Metode:</b> ${method}<br>
            <b>Nominal:</b> <span class="text-primary fw-bold">${formatRupiah(nominal)}</span>
        </div>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1A365D',
                cancelButtonColor: '#64748B',
                confirmButtonText: 'Ya, Kirim!',
                cancelButtonText: 'Cek Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    // 3. Langkah: Submit & Process Payment
                    Swal.fire({
                        title: 'Sedang Mengirim...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    form.submit();
                }
            });
        }

        // 4. Langkah: Notify User (Pesan Sukses/Gagal dari Server)
        <?php if ($status_pembayaran === 'success'): ?>
            Swal.fire({
                title: 'Pembayaran Berhasil!',
                text: 'Bukti pembayaran telah terkirim. Admin akan segera memverifikasi.',
                icon: 'success',
                confirmButtonColor: '#3182CE'
            }).then(() => {
                window.location.href = 'index.php';
            });
        <?php elseif ($status_pembayaran === 'error'): ?>
            Swal.fire({
                title: 'Gagal Terkirim',
                text: 'Pastikan file bukti bayar adalah gambar dan coba lagi.',
                icon: 'error',
                confirmButtonColor: '#1A365D'
            });
        <?php endif; ?>

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Nomor berhasil disalin!',
                showConfirmButton: false,
                timer: 1500
            });
        }
    </script>
</body>

</html>