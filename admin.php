<?php
session_start();
include 'koneksi.php';

// Konfigurasi Password Admin
$password_rahasia = "adminrauh2026";

// Proses Login
if (isset($_POST['login'])) {
    $password_input = $_POST['password_admin'];
    if ($password_input === $password_rahasia) {
        $_SESSION['admin_auth'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Password salah! Akses ditolak.";
    }
}

// Proses Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// --- LOGIKA FILTER (SUDAH DIPERBAIKI) ---
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$query_str = "SELECT * FROM pembayaran";

if ($filter == 'pending') {
    $query_str .= " WHERE status='Pending'";
} elseif ($filter == 'verified') {
    $query_str .= " WHERE status='Verified'";
}

$query_str .= " ORDER BY id DESC";
$query = mysqli_query($conn, $query_str);

// Ambil angka statistik (selalu ambil dari seluruh data untuk kartu)
$count_all = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pembayaran"));
$count_pending = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pembayaran WHERE status='Pending'"));
$count_verified = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pembayaran WHERE status='Verified'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - PT. Pasar Rauh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --dark-blue: #1A365D;
            --light-blue: #3182CE;
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .logo-circle {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border: 2px solid var(--dark-blue);
        }

        .sidebar {
            background: var(--dark-blue);
            min-height: 100vh;
            color: white;
        }

        .stat-card {
            transition: all 0.2s ease-in-out;
            cursor: pointer;
            border: none;
            border-radius: 15px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .active-filter {
            border: 2px solid var(--dark-blue) !important;
            background-color: #f8fafc !important;
        }
    </style>
</head>

<body>

    <?php if (!isset($_SESSION['admin_auth'])): ?>
        <div class="login-container px-3">
            <div class="login-card text-center">
                <div class="logo-circle"><img src="logo_pr_head.png" alt="Logo" style="width: 70%;"></div>
                <h4 class="fw-bold text-dark">Admin Login</h4>
                <p class="text-muted small">Masukkan password untuk akses panel</p>
                <?php if (isset($error)): ?><div class="alert alert-danger py-2 small"><?= $error ?></div><?php endif; ?>
                <form method="POST">
                    <div class="mb-3 text-start">
                        <label class="form-label small fw-bold">Password Admin</label>
                        <input type="password" name="password_admin" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100 fw-bold py-2" style="background-color: var(--dark-blue);">Buka Panel Admin</button>
                </form>
            </div>
        </div>

    <?php else: ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-2 d-none d-md-block sidebar py-4 text-center">
                    <div class="bg-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; padding: 10px;">
                        <img src="logo_pr_head.png" style="width: 100%;">
                    </div>
                    <h6 class="fw-bold mb-4 text-white">PT. PASAR RAUH</h6>
                    <div class="nav flex-column nav-pills text-start px-3">
                        <a href="admin.php" class="nav-link active bg-light text-dark mb-2"><i class="bi bi-grid-1x2 me-2"></i> History</a>
                        <a href="?logout=1" class="nav-link text-white opacity-75"><i class="bi bi-power me-2"></i> Keluar</a>
                    </div>
                </div>

                <div class="col-md-10 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold"><i class="bi bi-journal-text me-2"></i>Riwayat Pembayaran</h4>
                        <span class="badge bg-white text-dark border p-2"><?= date('l, d M Y') ?></span>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <a href="admin.php?filter=all" class="text-decoration-none">
                                <div class="card stat-card p-3 bg-white border-start border-primary border-4 <?= $filter == 'all' ? 'active-filter' : '' ?>">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div><small class="text-muted fw-bold">TOTAL DATA</small>
                                            <h2 class="fw-bold mb-0 text-dark"><?= $count_all ?></h2>
                                        </div>
                                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle"><i class="bi bi-collection text-primary fs-3"></i></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="admin.php?filter=pending" class="text-decoration-none">
                                <div class="card stat-card p-3 bg-white border-start border-warning border-4 <?= $filter == 'pending' ? 'active-filter' : '' ?>">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div><small class="text-muted fw-bold">PENDING</small>
                                            <h2 class="fw-bold mb-0 text-warning"><?= $count_pending ?></h2>
                                        </div>
                                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle"><i class="bi bi-hourglass-split text-warning fs-3"></i></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="admin.php?filter=verified" class="text-decoration-none">
                                <div class="card stat-card p-3 bg-white border-start border-success border-4 <?= $filter == 'verified' ? 'active-filter' : '' ?>">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div><small class="text-muted fw-bold">VERIFIED</small>
                                            <h2 class="fw-bold mb-0 text-success"><?= $count_verified ?></h2>
                                        </div>
                                        <div class="bg-success bg-opacity-10 p-3 rounded-circle"><i class="bi bi-patch-check text-success fs-3"></i></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- <div class="mb-3">
                        <span class="text-muted small">Menampilkan: </span>
                        <span class="badge bg-dark text-capitalize px-3"><?= $filter == 'all' ? 'Semua Data' : $filter ?></span>
                    </div> -->

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small">Menampilkan: </span>
                            <span class="badge bg-dark text-capitalize px-3"><?= $filter == 'all' ? 'Semua Data' : $filter ?></span>
                        </div>
                        <button onclick="exportToExcel()" class="btn btn-sm btn-success shadow-sm">
                            <i class="bi bi-file-earmark-excel me-1"></i> Export ke Excel
                        </button>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Penyewa</th>
                                        <th>Item</th>
                                        <th>Nominal</th>
                                        <th>Metode</th>
                                        <th>Bukti</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold"><?= $row['nama_penyewa'] ?></div>
                                                <small class="text-muted"><?= $row['tanggal'] ?></small>
                                            </td>
                                            <!-- <td><span class="badge bg-light text-dark fw-normal border"><?= $row['item_pembayaran'] ?></span></td> -->
                                            <td><span class="badge bg-light text-dark fw-normal"><?= $row['item_pembayaran'] ?></span></td>
                                            <td><strong>Rp <?= number_format($row['nominal'], 0, ',', '.') ?></strong></td>
                                            <td><small><?= $row['metode_pembayaran'] ?></small></td>
                                            <td><small><?= $row['metode_pembayaran'] ?></small></td>
                                            <td>
                                                <a href="uploads/<?= $row['bukti_bayar'] ?>" target="_blank">
                                                    <img src="uploads/<?= $row['bukti_bayar'] ?>" class="rounded shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill px-3 <?= $row['status'] == 'Pending' ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success' ?>">
                                                    <?= $row['status'] ?>
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <?php if ($row['status'] == 'Pending'): ?>
                                                        <button class="btn btn-sm btn-success verifikasi-btn" data-id="<?= $row['id'] ?>" title="Verifikasi">
                                                            <i class="bi bi-check-lg"></i>
                                                        </button>
                                                    <?php endif; ?>

                                                    <button class="btn btn-sm btn-outline-danger hapus-btn" data-id="<?= $row['id'] ?>" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('.verifikasi-btn').click(function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Verifikasi Pembayaran?',
                    text: "Pastikan bukti transfer sudah sesuai.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#1A365D',
                    confirmButtonText: 'Ya, Verifikasi!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.post('update_status.php', {
                            id: id
                        }, function(res) {
                            if (res === "success") {
                                Swal.fire({
                                        title: 'Berhasil!',
                                        icon: 'success',
                                        timer: 1000,
                                        showConfirmButton: false
                                    })
                                    .then(() => {
                                        location.reload();
                                    });
                            }
                        });
                    }
                });
            });
        });

        // Script untuk Hapus Data
        $('.hapus-btn').click(function() {
            const btn = $(this);
            const id = btn.data('id');

            Swal.fire({
                title: 'Hapus Data?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#64748B',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'hapus_data.php',
                        type: 'POST',
                        data: {
                            id: id
                        },
                        success: function(response) {
                            if (response === "success") {
                                Swal.fire({
                                    title: 'Terhapus!',
                                    text: 'Data telah berhasil dihapus.',
                                    icon: 'success',
                                    timer: 1000,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error', 'Gagal menghapus data.', 'error');
                            }
                        }
                    });
                }
            });
        });

        function exportToExcel() {
            // Ambil elemen tabel
            const table = document.querySelector("table");
            const html = table.outerHTML;

            // Tambahkan styling agar format di Excel tetap rapi
            const header = "<meta charset='utf-8'><style>table, th, td { border: 1px solid black; border-collapse: collapse; }</style>";
            const footer = "";
            const completeHtml = header + html + footer;

            // Buat Blob dan link unduhan
            const blob = new Blob([completeHtml], {
                type: "application/vnd.ms-excel"
            });

            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");

            // Nama file dinamis sesuai filter
            const fileName = "Laporan_Pembayaran_<?= $filter ?>_" + new Date().toLocaleDateString() + ".xls";

            a.href = url;
            a.download = fileName;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }
    </script>
</body>

</html>