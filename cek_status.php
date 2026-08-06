<?php
$page_title = "Cek Status Surat";
include 'includes/header.php';
include 'config/koneksi.php';

$nik_search = isset($_GET['nik']) ? mysqli_real_escape_string($koneksi, trim($_GET['nik'])) : '';
$hasil_pengajuan = null;

if (!empty($nik_search)) {
    $query_cek = mysqli_query($koneksi, "SELECT * FROM pengajuan_surat WHERE nik = '$nik_search' ORDER BY tanggal DESC");
    if ($query_cek) {
        $hasil_pengajuan = $query_cek;
    }
}
?>

<style>
    /* ------------------------------------
       HERO BANNER CEK STATUS
    ------------------------------------ */
    .hero-tracking-section {
        position: relative;
        background: linear-gradient(
            135deg, 
            rgba(15, 81, 50, 0.90) 0%, 
            rgba(25, 135, 84, 0.82) 100%
        ), 
        url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
        padding: 100px 0 80px 0;
        border-bottom-left-radius: 40px;
        border-bottom-right-radius: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .hero-badge {
        background-color: rgba(255, 255, 255, 0.95);
        color: #146338;
        font-weight: 700;
        padding: 8px 20px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.5px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .hero-subtitle {
        font-size: 1.15rem;
        opacity: 0.95;
        max-width: 750px;
        margin: 0 auto;
        line-height: 1.6;
        font-weight: 400;
        text-shadow: 0 1px 5px rgba(0,0,0,0.2);
    }

    /* FLOATING SEARCH BOX */
    .tracking-search-box {
        margin-top: -40px;
        position: relative;
        z-index: 10;
    }

    .card-status-item {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }

    .card-status-item:hover {
        transform: translateY(-5px);
    }

    .status-badge-pending { background-color: #ffc107; color: #000; }
    .status-badge-proses { background-color: #0d6efd; color: #fff; }
    .status-badge-selesai { background-color: #198754; color: #fff; }
    .status-badge-ditolak { background-color: #dc3545; color: #fff; }

    @media (max-width: 768px) {
        .hero-tracking-section {
            padding: 70px 0 60px 0;
            border-bottom-left-radius: 24px;
            border-bottom-right-radius: 24px;
        }
        .hero-title {
            font-size: 2.2rem;
        }
    }
</style>

<!-- 1. HERO SECTION BANNER -->
<section class="hero-tracking-section text-white mb-4">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="mb-3">
                    <span class="hero-badge">
                        <i class="fa-solid fa-magnifying-glass-location text-success"></i> Tracking Layanan
                    </span>
                </div>
                <h1 class="hero-title mb-3">Cek Status Surat</h1>
                <p class="hero-subtitle">
                    Pantau tahapan dan proses verifikasi pengajuan surat administrasi Anda secara real-time cukup dengan memasukkan NIK.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 2. FORM PENCARIAN NIK -->
<div class="container py-3 mb-5">
    
    <div class="row justify-content-center tracking-search-box mb-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 p-3 bg-white">
                <form action="cek_status.php" method="GET">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-9">
                            <div class="input-group border-0">
                                <span class="input-group-text bg-transparent border-0 text-muted ps-3">
                                    <i class="fa-solid fa-id-card fs-5"></i>
                                </span>
                                <input type="number" name="nik" class="form-control border-0 shadow-none py-2" placeholder="Masukkan 16 Digit NIK Anda..." value="<?php echo htmlspecialchars($nik_search); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success fw-bold w-100 py-2 rounded-3">
                                <i class="fa-solid fa-search me-1"></i> Cek Status
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 3. HASIL PENCARIAN -->
    <?php if (!empty($nik_search)): ?>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h4 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-list-check text-success me-2"></i> Hasil Riwayat Permohonan
                    </h4>
                    <span class="text-muted small">NIK: <strong><?php echo htmlspecialchars($nik_search); ?></strong></span>
                </div>

                <?php if ($hasil_pengajuan && mysqli_num_rows($hasil_pengajuan) > 0): ?>
                    <div class="d-flex flex-column gap-4">
                        <?php while ($row = mysqli_fetch_assoc($hasil_pengajuan)): ?>
                            <?php 
                                $status = isset($row['status']) ? $row['status'] : 'Pending';
                                $badge_class = 'status-badge-pending';
                                $status_icon = 'fa-clock';
                                
                                if (strtolower($status) == 'diproses') {
                                    $badge_class = 'status-badge-proses';
                                    $status_icon = 'fa-spinner fa-spin';
                                } elseif (strtolower($status) == 'selesai') {
                                    $badge_class = 'status-badge-selesai';
                                    $status_icon = 'fa-circle-check';
                                } elseif (strtolower($status) == 'ditolak') {
                                    $badge_class = 'status-badge-ditolak';
                                    $status_icon = 'fa-circle-xmark';
                                }
                            ?>
                            <div class="card card-status-item p-4">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="badge <?php echo $badge_class; ?> px-3 py-2 rounded-pill fw-bold">
                                                <i class="fa-solid <?php echo $status_icon; ?> me-1"></i> Status: <?php echo ucfirst($status); ?>
                                            </span>
                                            <small class="text-muted ms-2">
                                                <i class="fa-regular fa-calendar me-1"></i> <?php echo date('d M Y, H:i', strtotime($row['tanggal'])); ?> WIB
                                            </small>
                                        </div>
                                        
                                        <h5 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($row['jenis_surat']); ?></h5>
                                        <p class="text-secondary small mb-1">
                                            <strong>Pemohon:</strong> <?php echo htmlspecialchars($row['nama']); ?>
                                        </p>
                                        <p class="text-secondary small mb-0">
                                            <strong>Keperluan:</strong> <?php echo htmlspecialchars($row['keterangan']); ?>
                                        </p>
                                    </div>

                                    <div class="col-md-4 text-md-end border-start-md pt-3 pt-md-0">
                                        <?php if (strtolower($status) == 'selesai'): ?>
                                            <div class="mb-2">
                                                <span class="text-success small fw-bold d-block"><i class="fa-solid fa-check-circle me-1"></i> Surat Siap Diambil</span>
                                            </div>
                                            <a href="cetak_surat.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold" target="_blank">
                                                <i class="fa-solid fa-download me-1"></i> Unduh / Cetak
                                            </a>
                                        <?php elseif (strtolower($status) == 'ditolak'): ?>
                                            <div class="alert alert-danger p-2 small mb-0 rounded-3">
                                                <i class="fa-solid fa-circle-exclamation me-1"></i> Mohon hubungi kantor desa untuk konfirmasi berkas.
                                            </div>
                                        <?php else: ?>
                                            <div class="bg-light p-3 rounded-3 text-center">
                                                <small class="text-muted d-block mb-1">Estimasi Waktu</small>
                                                <span class="fw-bold text-dark">1x24 Jam Kerja</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="card border-0 shadow-sm rounded-4 text-center p-5 bg-white">
                        <div class="bg-light d-inline-block p-4 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class="fa-solid fa-folder-open fs-2 text-muted"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Data Tidak Ditemukan</h5>
                        <p class="text-muted small col-md-8 mx-auto">Tidak ditemukan pengajuan surat dengan NIK <strong><?php echo htmlspecialchars($nik_search); ?></strong>. Pastikan NIK yang Anda masukkan sudah benar atau silakan ajukan surat terlebih dahulu.</p>
                        <div class="mt-2">
                            <a href="layanan.php" class="btn btn-success rounded-pill fw-bold px-4">Buat Pengajuan Surat</a>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    <?php else: ?>
        <!-- PANDUAN PENGGUNAAN CEK STATUS -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold text-dark mb-2">Cara Memantau Permohonan Surat</h4>
                        <p class="text-muted small">Ikuti langkah mudah berikut untuk mengetahui perkembangan dokumen Anda</p>
                    </div>

                    <div class="row g-4 text-center">
                        <div class="col-md-4">
                            <div class="p-3">
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fa-solid fa-keyboard fs-4"></i>
                                </div>
                                <h6 class="fw-bold text-dark">1. Masukkan NIK</h6>
                                <p class="text-muted small mb-0">Isi 16 digit NIK sesuai dengan yang terdaftar saat mengajukan surat.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fa-solid fa-magnifying-glass fs-4"></i>
                                </div>
                                <h6 class="fw-bold text-dark">2. Klik Cek Status</h6>
                                <p class="text-muted small mb-0">Sistem akan secara otomatis mencari riwayat pengajuan Anda.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fa-solid fa-file-circle-check fs-4"></i>
                                </div>
                                <h6 class="fw-bold text-dark">3. Unduh Dokumen</h6>
                                <p class="text-muted small mb-0">Jika status telah 'Selesai', Anda dapat mengunduh surat secara langsung.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php 
include 'includes/footer.php'; 
?>