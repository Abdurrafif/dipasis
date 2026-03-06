<?php
// Data dinamis menggunakan array PHP
// Anda bisa menghubungkan bagian ini ke database MySQL nantinya
$menu_pembayaran = [
    ["id" => 1, "nama" => "Iuran Sampah", "icon" => "bi-trash"],
    ["id" => 2, "nama" => "Iuran Listrik", "icon" => "bi-lightning-charge"],
    ["id" => 3, "nama" => "Iuran Listrik Gantung", "icon" => "bi-plug"],
    ["id" => 4, "nama" => "Iuran Kebersihan", "icon" => "bi-stars"],
    ["id" => 5, "nama" => "Sewa Ruko", "icon" => "bi-shop"],
    ["id" => 6, "nama" => "Sewa Lapak", "icon" => "bi-basket2"],
    ["id" => 7, "nama" => "Iuran Keamanan", "icon" => "bi-shield-check"] // Pilihan ke-7 yang ditambahkan
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Pasar Rauh - Pembayaran Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* Variabel Warna Kustom */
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
            /* Latar belakang luar untuk layar besar */
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: var(--black);
        }

        /* Container khusus agar tampil seperti aplikasi HP di desktop */
        .app-container {
            max-width: 480px;
            margin: 0 auto;
            background-color: var(--grey);
            min-height: 100vh;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* Desain Header */
        .header-bg {
            background: linear-gradient(135deg, var(--dark-blue), var(--light-blue));
            color: var(--white);
            border-bottom-left-radius: 25px;
            border-bottom-right-radius: 25px;
            padding: 2.5rem 1.5rem 4rem 1.5rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        /* Kartu Menu Pembayaran */
        .menu-wrapper {
            margin-top: -3rem;
            padding: 0 1rem;
        }

        .menu-card {
            background-color: var(--white);
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            padding: 1.2rem 0.5rem;
            height: 100%;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            text-align: center;
        }

        .menu-card:hover,
        .menu-card:active {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(49, 130, 206, 0.2);
            border-color: var(--light-blue);
        }

        /* Ikon Menu */
        .icon-box {
            width: 55px;
            height: 55px;
            background-color: var(--grey);
            color: var(--dark-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 0.8rem auto;
            transition: all 0.3s ease;
        }

        .menu-card:hover .icon-box {
            background-color: var(--light-blue);
            color: var(--white);
        }

        .card-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 0;
            line-height: 1.3;
        }

        /* Desain Footer/Bottom Nav sederhana */
        .bottom-nav {
            position: sticky;
            bottom: 0;
            background-color: var(--white);
            padding: 1rem;
            border-top: 1px solid #E2E8F0;
            text-align: center;
            color: var(--text-grey);
            font-size: 0.85rem;
        }

        /* --- Tambahkan CSS ini di dalam tag <style> --- */
        .logo-container {
            width: 100px;
            /* Ukuran wadah logo */
            height: 100px;
            background-color: var(--white);
            /* Warna latar belakang lingkaran */
            border-radius: 50%;
            /* Ini yang membuatnya jadi bulat sempurna */
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px auto;
            /* Mengetengahkan dan memberi jarak bawah */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            /* Bayangan halus agar pop-out */
            border: 3px solid rgba(255, 255, 255, 0.5);
            /* Bingkai transparan putih */
            overflow: hidden;
            /* Memastikan gambar tidak keluar dari lingkaran */
        }

        .logo-container img {
            width: 80%;
            /* Ukuran gambar di dalam lingkaran */
            height: auto;
            /* Jika gambar logo asli tidak persegi, tambahkan ini:
    object-fit: contain; 
    */
        }
    </style>
</head>

<body>

    <div class="app-container">
        <!-- <div class="header-bg text-center">
            <h3 class="fw-bold mb-1">PT. Pasar Rauh</h3>
            <p class="mb-0 opacity-75" style="font-size: 0.9rem;">Layanan Pembayaran Digital Terpadu</p>
        </div> -->

        <!-- <div class="header-bg text-center">
            <img src="logo_pr_head.png" alt="Logo PT Pasar Rauh" style="width: 120px; height: auto; margin-bottom: 10px;">
            <h3 class="fw-bold mb-1">PT. Pasar Rauh</h3>
            <p class="mb-0 opacity-75" style="font-size: 0.9rem;">Layanan Pembayaran Digital Terpadu</p>
        </div> -->

        <div class="header-bg text-center">
            <div class="logo-container">
                <img src="logo_pr_head.png" alt="Logo PT Pasar Rauh">
            </div>

            <h3 class="fw-bold mb-1">PT. Pasar Rauh</h3>
            <p class="mb-0 opacity-75" style="font-size: 0.9rem;">Layanan Pembayaran Digital Terpadu</p>
        </div>

        <div class="menu-wrapper">
            <div class="row g-3">
                <?php foreach ($menu_pembayaran as $menu): ?>
                    <div class="col-6 col-sm-4">
                        <div class="menu-card" onclick="pilihMenu('<?= $menu['nama'] ?>')">
                            <div class="icon-box">
                                <i class="<?= $menu['icon'] ?>"></i>
                            </div>
                            <p class="card-title"><?= $menu['nama'] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="text-center mt-4 mb-4">
            <a href="admin.php" class="text-decoration-none text-muted" style="font-size: 0.7rem;">
                <i class="bi bi-lock-fill"></i> Panel Admin PT. Pasar Rauh
            </a>
        </div>

        <div style="height: 50px;"></div>

        <div class="bottom-nav mt-auto">
            <strong>&copy; <?= date("Y"); ?> PT. Pasar Rauh.</strong><br>
            Semua Hak Dilindungi.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function pilihMenu(namaMenu) {
            // Menggunakan SweetAlert agar popup terlihat modern
            Swal.fire({
                title: 'Lanjutkan Pembayaran?',
                text: "Anda memilih menu: " + namaMenu,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1A365D', // Dark Blue
                cancelButtonColor: '#64748B', // Text Grey
                confirmButtonText: 'Ya, Lanjut',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses!',
                        text: 'Mengarahkan ke halaman ' + namaMenu + '...',
                        icon: 'success',
                        confirmButtonColor: '#3182CE' // Light Blue
                    });
                    Swal.fire({
                        title: 'Memproses!',
                        text: 'Mengarahkan ke form pembayaran...',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        // Mengirim data menu yang dipilih ke halaman form_bayar.php
                        window.location.href = 'form_bayar.php?item=' + encodeURIComponent(namaMenu);
                    });
                }
            });
        }
    </script>
</body>

</html>