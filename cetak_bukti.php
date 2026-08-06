<?php
include 'config/koneksi.php';

$id       = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';
$download = isset($_GET['download']) ? $_GET['download'] : '';

if (empty($id)) {
    die("ID Permohonan tidak ditemukan.");
}

// Ambil data pengajuan dari database
$query = mysqli_query($koneksi, "SELECT * FROM pengajuan_surat WHERE id = '$id'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data permohonan tidak ditemukan.");
}

// Ambil data instansi dari database
$query_instansi = mysqli_query($koneksi, "SELECT * FROM pengaturan_instansi WHERE id = 1");
$instansi       = mysqli_fetch_assoc($query_instansi);

// Path Logo
$path_logo = (!empty($instansi['logo']) && file_exists('assets/img/' . $instansi['logo'])) 
             ? 'assets/img/' . $instansi['logo'] 
             : 'https://upload.wikimedia.org/wikipedia/commons/2/23/Kementerian_Agama_Indonesia_new_logo.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengajuan - <?php echo htmlspecialchars($data['nama']); ?></title>
    
    <!-- CDN html2pdf.js untuk Ekspor PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Times New Roman', Times, serif; background-color: #525659; margin: 0; padding: 20px 0; color: #000; }
        
        /* Lembar Kertas A4 */
        .paper {
            background: #ffffff;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 15mm 20mm 20mm 20mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
            position: relative;
        }

        /* Kop Surat */
        .kop-container { display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px; }
        .kop-logo { width: 85px; height: auto; }
        .kop-text { text-align: center; flex: 1; padding: 0 10px; }
        .kop-text h4 { margin: 0; font-size: 11pt; font-weight: bold; text-transform: uppercase; }
        .kop-text h3 { margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; }
        .kop-text h2 { margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; }
        .kop-text p { margin: 2px 0 0 0; font-size: 8.5pt; }
        .kop-line { border-top: 2px solid #000; border-bottom: 1px solid #000; height: 2px; margin-top: 4px; margin-bottom: 25px; }

        /* Judul Resi */
        .judul-surat { text-align: center; margin-bottom: 25px; }
        .judul-surat h3 { margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; text-decoration: underline; }
        .judul-surat p { margin: 4px 0 0 0; font-size: 11pt; }

        /* Detail Data */
        .content { font-size: 11pt; line-height: 1.5; text-align: justify; }
        .table-detail { width: 100%; margin: 15px 0 20px 25px; border-collapse: collapse; }
        .table-detail td { padding: 5px 0; vertical-align: top; font-size: 11pt; }
        .table-detail td.label { width: 160px; }
        .table-detail td.colon { width: 20px; text-align: center; }

        .status-badge { display: inline-block; padding: 2px 8px; border: 1px solid #000; font-weight: bold; text-transform: uppercase; font-size: 9.5pt; }

        /* Catatan Box */
        .box-catatan { border: 1px dashed #000; padding: 12px 15px; margin-top: 20px; font-size: 10pt; line-height: 1.4; background-color: #fafafa; }
        .box-catatan strong { display: block; margin-bottom: 4px; }

        /* Tanda Tangan */
        .ttd-wrapper { margin-top: 40px; float: right; width: 250px; text-align: center; font-size: 11pt; }
        .ttd-wrapper .qr-code { width: 85px; height: 85px; margin: 10px auto; display: block; }
        .ttd-wrapper .nama-pejabat { font-weight: bold; margin-bottom: 2px; text-decoration: underline; }

        /* CSS Print Browser */
        @media print {
            body { background: none; padding: 0; }
            .paper { box-shadow: none; margin: 0; width: 100%; padding: 10mm 15mm; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <!-- Tombol Navigasi Cetak / Download -->
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #108a55; color: #fff; border: none; border-radius: 50px; cursor: pointer; font-weight: bold; margin-right: 10px;">
            🖨️ Cetak Langsung
        </button>
        <button onclick="downloadPDF()" style="padding: 10px 20px; background: #d32f2f; color: #fff; border: none; border-radius: 50px; cursor: pointer; font-weight: bold;">
            📥 Download File PDF
        </button>
    </div>

    <!-- Area Kertas yang Diekspor ke PDF -->
    <div class="paper" id="area-pdf">
        
        <!-- Kop Surat Dinamis -->
        <div class="kop-container">
            <img src="<?php echo $path_logo; ?>" class="kop-logo" alt="Logo">
            <div class="kop-text">
                <h4><?php echo htmlspecialchars($instansi['nama_kementerian']); ?></h4>
                <h3><?php echo htmlspecialchars($instansi['nama_kantor']); ?></h3>
                <h2><?php echo htmlspecialchars($instansi['nama_instansi']); ?></h2>
                <p><?php echo htmlspecialchars($instansi['alamat']); ?> Tlp. <?php echo htmlspecialchars($instansi['telepon']); ?></p>
                <p>Web : <u><?php echo htmlspecialchars($instansi['website']); ?></u> Email : <u><?php echo htmlspecialchars($instansi['email']); ?></u></p>
            </div>
        </div>
        <div class="kop-line"></div>

        <!-- Judul Resi -->
        <div class="judul-surat">
            <h3>BUKTI PENGAJUAN PERMOHONAN</h3>
            <p>Nomor Registrasi : #RESI-<?php echo sprintf("%05d", $data['id']); ?>/<?php echo date('Y'); ?></p>
        </div>

        <!-- Isi Surat / Resi -->
        <div class="content">
            <p>Telah diterima berkas permohonan pengajuan surat secara sistem online dengan rincian data pemohon sebagai berikut :</p>

            <table class="table-detail">
                <tr>
                    <td class="label">Nama Pemohon</td>
                    <td class="colon">:</td>
                    <td><strong><?php echo htmlspecialchars($data['nama']); ?></strong></td>
                </tr>
                <tr>
                    <td class="label">NIK / NIM</td>
                    <td class="colon">:</td>
                    <td><?php echo htmlspecialchars($data['nik']); ?></td>
                </tr>
                <tr>
                    <td class="label">Jenis Surat</td>
                    <td class="colon">:</td>
                    <td><?php echo htmlspecialchars($data['jenis_surat']); ?></td>
                </tr>
                <tr>
                    <td class="label">Keperluan / Judul</td>
                    <td class="colon">:</td>
                    <td><i>"<?php echo htmlspecialchars($data['keterangan']); ?>"</i></td>
                </tr>
                <tr>
                    <td class="label">Tanggal Pengajuan</td>
                    <td class="colon">:</td>
                    <td><?php echo date('d F Y, H:i', strtotime($data['tanggal'])); ?> WIB</td>
                </tr>
                <tr>
                    <td class="label">Status Permohonan</td>
                    <td class="colon">:</td>
                    <td><span class="status-badge"><?php echo strtoupper($data['status']); ?></span></td>
                </tr>
            </table>

            <div class="box-catatan">
                <strong>Catatan Penting:</strong>
                1. Simpan lembar bukti penerimaan ini sebagai tanda verifikasi permohonan Anda.<br>
                2. Tunjukkan resi cetak ini kepada petugas administrasi saat verifikasi atau pengambilan berkas fisik di kantor.<br>
                3. Anda dapat memantau perkembangan status permohonan secara berkala pada sistem pelayanan online.
            </div>
        </div>

        <!-- Tanda Tangan & QR Code -->
        <div class="ttd-wrapper">
            <div class="tgl-ttd">
                Tasikmalaya, <?php echo date('d F Y', strtotime($data['tanggal'])); ?><br>
                Petugas Administrasi
            </div>
            
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=BUKTI+RESI+ID+<?php echo $data['id']; ?>+NAMA+<?php echo urlencode($data['nama']); ?>" class="qr-code" alt="QR Code">

            <div class="nama-pejabat">Sistem Pelayanan Online</div>
            <div><?php echo htmlspecialchars($instansi['nama_instansi']); ?></div>
        </div>

        <div style="clear: both;"></div>
    </div>

    <!-- Script JavaScript untuk Otomasi Download PDF / Print -->
    <script>
        function downloadPDF() {
            const element = document.getElementById('area-pdf');
            const options = {
                margin:       [10, 10, 10, 10],
                filename:     'Bukti_Pengajuan_<?php echo sprintf("%05d", $data['id']); ?>.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            // Jalankan Ekspor PDF
            html2pdf().set(options).from(element).save();
        }

        // Jika diklik tombol Download PDF dari halaman sebelumnya
        window.onload = function() {
            <?php if ($download == 'pdf'): ?>
                downloadPDF();
            <?php endif; ?>
        };
    </script>
</body>
</html>