<?php
include 'config/koneksi.php';

// 1. Cek Koneksi Database
if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// 2. Tangkap ID dari URL (Contoh: detail_pengumuman.php?id=1)
$id = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

if (empty($id)) {
    die("<div style='padding: 20px; color: red;'><b>Error:</b> ID Pengumuman tidak ditemukan pada URL.</div>");
}

// 3. Query Ambil Data Pengumuman Berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM pengumuman WHERE id = '$id'");

if (!$query) {
    die("<div style='padding: 20px; color: red;'><b>Query Error:</b> " . mysqli_error($koneksi) . "<br><i>Pastikan nama tabel di database adalah 'pengumuman'.</i></div>");
}

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("<div style='padding: 20px; color: red;'><b>Data Tidak Ditemukan:</b> Pengumuman dengan ID <b>" . htmlspecialchars($id) . "</b> tidak ada di database.</div>");
}

// 4. Deteksi Otomatis Kolom Isi / Teks Pengumuman agar tidak error Undefined Array Key
$isi_pengumuman = $data['isi']
    ?? $data['deskripsi']
    ?? $data['isi_pengumuman']
    ?? $data['konten']
    ?? $data['detail']
    ?? $data['keterangan']
    ?? 'Belum ada isi pengumuman.';

// Deteksi Otomatis Kolom Judul
$judul_pengumuman = $data['judul']
    ?? $data['nama_pengumuman']
    ?? $data['judul_pengumuman']
    ?? 'Pengumuman';

// Update Views / Dilihat (Opsional)
if (isset($data['views'])) {
    mysqli_query($koneksi, "UPDATE pengumuman SET views = views + 1 WHERE id = '$id'");
}

// Set Path Gambar Pengumuman
$gambar = (!empty($data['gambar']) && file_exists('uploads/pengumuman/' . $data['gambar']))
    ? 'uploads/pengumuman/' . $data['gambar']
    : 'https://via.placeholder.com/800x400?text=Tidak+Ada+Gambar';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($judul_pengumuman); ?> - Desa Jatijaya</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- html2pdf.js untuk Export PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }

        .card-detail {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .img-header {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            border-radius: 12px;
        }

        .meta-info {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .isi-pengumuman {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #333;
            text-align: justify;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .card-detail {
                box-shadow: none !important;
            }

            body {
                background-color: #fff;
            }
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <!-- Navigasi & Aksi (Tidak Ikut Tercetak saat Export PDF) -->
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <!-- Area Konten Detail Pengumuman -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card card-detail bg-white p-4 p-md-5" id="area-detail">

                    <!-- Badge Kategori / Status -->
                    <div class="mb-2">
                        <span class="badge bg-primary px-3 py-2 rounded-pill">
                            <?php echo htmlspecialchars($data['kategori'] ?? 'Pengumuman Resmi'); ?>
                        </span>
                    </div>

                    <!-- Judul Pengumuman -->
                    <h1 class="fw-bold text-dark mb-3">
                        <?php echo htmlspecialchars($judul_pengumuman); ?>
                    </h1>

                    <!-- Meta Informasi (Penulis, Tanggal, Views) -->
                    <div class="meta-info d-flex flex-wrap align-items-center gap-3 border-bottom pb-3 mb-4">
                        <div>
                            <i class="fa-regular fa-user text-primary me-1"></i>
                            <span><?php echo htmlspecialchars($data['penulis'] ?? $data['author'] ?? 'Admin Desa'); ?></span>
                        </div>
                        <div>
                            <i class="fa-regular fa-calendar-alt text-primary me-1"></i>
                            <span><?php echo isset($data['tanggal']) ? date('d F Y', strtotime($data['tanggal'])) : (isset($data['created_at']) ? date('d F Y', strtotime($data['created_at'])) : date('d F Y')); ?></span>
                        </div>
                        <?php if (isset($data['views'])): ?>
                            <div>
                                <i class="fa-regular fa-eye text-primary me-1"></i>
                                <span><?php echo $data['views']; ?>x Dilihat</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Gambar Pengumuman (Jika ada) -->
                    <?php if (!empty($data['gambar'])): ?>
                        <div class="mb-4">
                            <img src="<?php echo $gambar; ?>" class="img-header shadow-sm" alt="Gambar Pengumuman">
                        </div>
                    <?php endif; ?>

                    <!-- Isi Pengumuman (Sudah Aman dari Error) -->
                    <div class="isi-pengumuman mt-3">
                        <?php
                        // Mengubah baris baru (\n) menjadi tag <br> secara otomatis
                        echo nl2br(htmlspecialchars_decode($isi_pengumuman));
                        ?>
                    </div>

                    <!-- File Lampiran (Jika Ada) -->
                    <?php if (!empty($data['file_lampiran']) && file_exists('uploads/lampiran/' . $data['file_lampiran'])): ?>
                        <div class="mt-5 p-3 bg-light rounded-3 d-flex align-items-center justify-content-between border no-print">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-file-lines fa-2x text-danger me-3"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Lampiran Berkas Resmi</h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($data['file_lampiran']); ?></small>
                                </div>
                            </div>
                            <a href="uploads/lampiran/<?php echo $data['file_lampiran']; ?>" download class="btn btn-sm btn-outline-danger px-3 rounded-pill">
                                <i class="fa-solid fa-download me-1"></i> Unduh Lampiran
                            </a>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <!-- Script Download PDF -->
    <script>
        function downloadPDF() {
            const element = document.getElementById('area-detail');
            const options = {
                margin: [10, 10, 10, 10],
                filename: 'Pengumuman_<?php echo sprintf("%03d", $data['id']); ?>.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            html2pdf().set(options).from(element).save();
        }
    </script>

</body>

</html>