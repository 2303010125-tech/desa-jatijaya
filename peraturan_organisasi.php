<?php
session_start();
include 'config/koneksi.php';

// Ambil data instansi saat ini
$query = mysqli_query($koneksi, "SELECT * FROM pengaturan_instansi WHERE id = 1");
$data  = mysqli_fetch_assoc($query);

// Proses Simpan / Update Data
if (isset($_POST['simpan'])) {
    $nama_kementerian   = mysqli_real_escape_string($koneksi, $_POST['nama_kementerian']);
    $nama_kantor        = mysqli_real_escape_string($koneksi, $_POST['nama_kantor']);
    $nama_instansi      = mysqli_real_escape_string($koneksi, $_POST['nama_instansi']);
    $alamat             = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon            = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $email              = mysqli_real_escape_string($koneksi, $_POST['email']);
    $website            = mysqli_real_escape_string($koneksi, $_POST['website']);
    
    // Pejabat
    $nama_pimpinan      = mysqli_real_escape_string($koneksi, $_POST['nama_pimpinan']);
    $nip_pimpinan       = mysqli_real_escape_string($koneksi, $_POST['nip_pimpinan']);
    $jabatan_pimpinan   = mysqli_real_escape_string($koneksi, $_POST['jabatan_pimpinan']);

    // Statistik & Content
    $statistik_penduduk = mysqli_real_escape_string($koneksi, $_POST['statistik_penduduk']);
    $statistik_luas     = mysqli_real_escape_string($koneksi, $_POST['statistik_luas']);
    $statistik_dusun    = mysqli_real_escape_string($koneksi, $_POST['statistik_dusun']);
    $statistik_rtrw     = mysqli_real_escape_string($koneksi, $_POST['statistik_rtrw']);
    $tentang_desa       = mysqli_real_escape_string($koneksi, $_POST['tentang_desa']);
    $visi_desa          = mysqli_real_escape_string($koneksi, $_POST['visi_desa']);
    $misi_desa          = mysqli_real_escape_string($koneksi, $_POST['misi_desa']);

    // Folder Gambar
    if (!is_dir('assets/img')) {
        mkdir('assets/img', 0777, true);
    }

    // 1. Upload Logo
    $logo_nama = $data['logo'];
    if (isset($_FILES['logo']['name']) && $_FILES['logo']['name'] != '') {
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $logo_baru = 'logo_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['logo']['tmp_name'], 'assets/img/' . $logo_baru)) {
            $logo_nama = $logo_baru;
        }
    }

    // 2. Upload Foto Pimpinan / Kades
    $foto_pimpinan_nama = $data['foto_pimpinan'];
    if (isset($_FILES['foto_pimpinan']['name']) && $_FILES['foto_pimpinan']['name'] != '') {
        $ext_p = pathinfo($_FILES['foto_pimpinan']['name'], PATHINFO_EXTENSION);
        $foto_baru = 'kades_' . time() . '.' . $ext_p;
        if (move_uploaded_file($_FILES['foto_pimpinan']['tmp_name'], 'assets/img/' . $foto_baru)) {
            $foto_pimpinan_nama = $foto_baru;
        }
    }

    // Update Query
    $update = mysqli_query($koneksi, "UPDATE pengaturan_instansi SET 
        logo               = '$logo_nama',
        nama_kementerian   = '$nama_kementerian',
        nama_kantor        = '$nama_kantor',
        nama_instansi      = '$nama_instansi',
        alamat             = '$alamat',
        telepon            = '$telepon',
        email              = '$email',
        website            = '$website',
        nama_pimpinan      = '$nama_pimpinan',
        nip_pimpinan       = '$nip_pimpinan',
        jabatan_pimpinan   = '$jabatan_pimpinan',
        foto_pimpinan      = '$foto_pimpinan_nama',
        statistik_penduduk = '$statistik_penduduk',
        statistik_luas     = '$statistik_luas',
        statistik_dusun    = '$statistik_dusun',
        statistik_rtrw     = '$statistik_rtrw',
        tentang_desa       = '$tentang_desa',
        visi_desa          = '$visi_desa',
        misi_desa          = '$misi_desa'
        WHERE id = 1");

    if ($update) {
        echo "<script>alert('Semua Data Profil & Organisasi Berhasil Diperbarui!'); window.location.href='pengaturan_organisasi.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil & Struktur Organisasi Desa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-success text-white p-3 rounded-top-4">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-sliders me-2"></i>Pengaturan Profil & Struktur Desa</h5>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        
                        <!-- SEKSI LOGO & INFORMASI DASAR -->
                        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="fa-solid fa-building me-1"></i> Data Identitas Desa & Kop Surat</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Kabupaten / Induk</label>
                                <input type="text" name="nama_kementerian" class="form-control" value="<?php echo htmlspecialchars($data['nama_kementerian']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Kecamatan</label>
                                <input type="text" name="nama_kantor" class="form-control" value="<?php echo htmlspecialchars($data['nama_kantor']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Desa / Instansi</label>
                                <input type="text" name="nama_instansi" class="form-control" value="<?php echo htmlspecialchars($data['nama_instansi']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Upload Logo Instansi</label>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Lengkap Kantor Desa</label>
                            <textarea name="alamat" class="form-control" rows="2" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Telepon</label>
                                <input type="text" name="telepon" class="form-control" value="<?php echo htmlspecialchars($data['telepon']); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($data['email']); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Website</label>
                                <input type="text" name="website" class="form-control" value="<?php echo htmlspecialchars($data['website']); ?>">
                            </div>
                        </div>

                        <!-- SEKSI STATISTIK DESA -->
                        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="fa-solid fa-chart-pie me-1"></i> Data Kartu Statistik Desa</h6>
                        <div class="row mb-4">
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Jumlah Penduduk</label>
                                <input type="text" name="statistik_penduduk" class="form-control" value="<?php echo htmlspecialchars($data['statistik_penduduk']); ?>" placeholder="3.450">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Luas Wilayah</label>
                                <input type="text" name="statistik_luas" class="form-control" value="<?php echo htmlspecialchars($data['statistik_luas']); ?>" placeholder="450 Ha">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Kedusunan</label>
                                <input type="text" name="statistik_dusun" class="form-control" value="<?php echo htmlspecialchars($data['statistik_dusun']); ?>" placeholder="6 Dusun">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Wilayah RT & RW</label>
                                <input type="text" name="statistik_rtrw" class="form-control" value="<?php echo htmlspecialchars($data['statistik_rtrw']); ?>" placeholder="18 RT / 6 RW">
                            </div>
                        </div>

                        <!-- SEKSI PROFIL, VISI & MISI -->
                        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="fa-solid fa-file-lines me-1"></i> Tentang Desa, Visi & Misi</h6>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Teks 'Tentang Desa'</label>
                            <textarea name="tentang_desa" class="form-control" rows="4"><?php echo htmlspecialchars($data['tentang_desa']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Visi Desa</label>
                            <textarea name="visi_desa" class="form-control" rows="2"><?php echo htmlspecialchars($data['visi_desa']); ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Misi Utama Desa</label>
                            <textarea name="misi_desa" class="form-control" rows="4"><?php echo htmlspecialchars($data['misi_desa']); ?></textarea>
                        </div>

                        <!-- SEKSI KEPALA DESA / STRUKTUR -->
                        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="fa-solid fa-user-tie me-1"></i> Data Kepala Desa / Pimpinan</h6>
                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Nama Kepala Desa / Pimpinan</label>
                                <input type="text" name="nama_pimpinan" class="form-control" value="<?php echo htmlspecialchars($data['nama_pimpinan']); ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">NIP / NIPY</label>
                                <input type="text" name="nip_pimpinan" class="form-control" value="<?php echo htmlspecialchars($data['nip_pimpinan']); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Jabatan</label>
                                <input type="text" name="jabatan_pimpinan" class="form-control" value="<?php echo htmlspecialchars($data['jabatan_pimpinan']); ?>" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Foto Kepala Desa / Pimpinan</label>
                                <input type="file" name="foto_pimpinan" class="form-control" accept="image/*">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" name="simpan" class="btn btn-success fw-bold px-4 rounded-pill shadow-sm">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>