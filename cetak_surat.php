<?php
session_start();

// Perbaikan Path Koneksi (Tanpa ../)
require_once 'config/koneksi.php';

/** @var mysqli $koneksi */

// Ambil ID dari URL
$id = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

// Validasi jika ID kosong
if (empty($id)) {
    echo "<script>alert('ID Surat tidak valid!'); window.close();</script>";
    exit;
}

// Query mengambil data surat
$query = mysqli_query($koneksi, "SELECT * FROM pengajuan_surat WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// Validasi jika data tidak ada di database
if (!$data) {
    echo "Data surat tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan - <?php echo htmlspecialchars($data['nama']); ?></title>
    <!-- FontAwesome & Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif; 
            padding: 40px; 
            background-color: #ffffff;
        }

        .kop-surat { 
            border-bottom: 3px double #000; 
            margin-bottom: 20px; 
            padding-bottom: 10px; 
        }

        /* Menyembunyikan elemen tombol navigasi saat diprint/save PDF */
        @media print {
            .no-print { 
                display: none !important; 
            }
            body { 
                padding: 0; 
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak / Save PDF & Close -->
    <div class="no-print mb-4 d-flex justify-content-between align-items-center">
        <span class="text-muted small">* Pilih <b>"Save as PDF" / "Simpan sebagai PDF"</b> pada tujuan printer untuk mengunduh dokumen.</span>
        <div>
            <button onclick="window.print()" class="btn btn-success me-2">
                <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
            </button>
            <button onclick="window.close()" class="btn btn-secondary">
                <i class="fa-solid fa-xmark"></i> Tutup
            </button>
        </div>
    </div>

    <!-- Kop Surat Desa -->
    <div class="kop-surat text-center">
        <h5 class="m-0 fw-bold">PEMERINTAH KABUPATEN TASIKMALAYA</h5>
        <h4 class="m-0 fw-bold">KECAMATAN GUNUNG TANJUNG</h4>
        <h3 class="m-0 fw-bold">DESA JATIJAYA</h3>
        <p class="m-0 small">Jl. Raya Desa Jatijaya No. 01 Kode Pos 46183</p>
    </div>

    <!-- Judul & Nomor Surat -->
    <div class="text-center mb-4">
        <h5 class="text-decoration-underline fw-bold mb-0 text-uppercase"><?php echo htmlspecialchars($data['jenis_surat']); ?></h5>
        <small>Nomor: 140 / <?php echo str_pad($data['id'], 3, '0', STR_PAD_LEFT); ?> / Pem-Des / <?php echo date('Y'); ?></small>
    </div>

    <!-- Isi Dokumen Surat -->
    <p>Yang bertanda tangan di bawah ini Kepala Desa Jatijaya, Kecamatan Gunung Tanjung, Kabupaten Tasikmalaya, menerangkan dengan sebenarnya bahwa:</p>

    <table class="table table-borderless w-75 mx-auto">
        <tr>
            <td width="30%">Nama Lengkap</td>
            <td width="5%">:</td>
            <th><?php echo htmlspecialchars($data['nama']); ?></th>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td><?php echo htmlspecialchars($data['nik']); ?></td>
        </tr>
        <tr>
            <td>No. HP/WA</td>
            <td>:</td>
            <td><?php echo htmlspecialchars($data['no_hp']); ?></td>
        </tr>
        <tr>
            <td>Jenis Permohonan</td>
            <td>:</td>
            <td><?php echo htmlspecialchars($data['jenis_surat']); ?></td>
        </tr>
        <tr>
            <td>Keterangan / Keperluan</td>
            <td>:</td>
            <td><?php echo htmlspecialchars($data['keterangan']); ?></td>
        </tr>
    </table>

    <p class="mt-3">Bahwa nama tersebut di atas adalah benar warga Desa Jatijaya. Surat keterangan ini dibuat untuk keperluan: <strong><?php echo htmlspecialchars($data['keterangan']); ?></strong>.</p>

    <p class="mt-2">Demikian surat keterangan ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.</p>

    <!-- Tanda Tangan -->
    <div class="row mt-5">
        <div class="col-6"></div>
        <div class="col-6 text-center">
            <p class="mb-1">Jatijaya, <?php echo date('d F Y'); ?></p>
            <p class="mb-5">Kepala Desa Jatijaya</p>
            <br><br>
            <p class="fw-bold text-decoration-underline">( KEPALA DESA JATIJAYA )</p>
        </div>
    </div>

    <script>
        // Otomatis memicu jendela cetak sistem saat halaman dibuka
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>