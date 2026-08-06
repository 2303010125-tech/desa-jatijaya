<?php
$page_title = "Profil Desa Jatijaya";

// Koneksi ke Database (menggunakan @ agar tidak tampil error jika MySQL mati)
$koneksi = @mysqli_connect("localhost", "root", "", "db_desa_jatijaya");

include 'includes/header.php';
?>

<!-- Leaflet Maps CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    /* HERO BANNER MATCHING EXACT DESIGN */
    .hero-banner {
        position: relative;
        background: linear-gradient(180deg, rgba(16, 94, 60, 0.92) 0%, rgba(13, 71, 45, 0.95) 100%),
                    url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
        border-radius: 0 0 28px 28px;
        padding: 60px 20px 70px 20px;
        color: #ffffff;
        text-align: center;
        margin-top: 0;
        margin-bottom: 40px;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: #ffffff;
        color: #105e3c;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 6px 18px;
        border-radius: 50px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .hero-banner h1 {
        font-size: 2.8rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 12px;
        color: #ffffff;
    }

    .hero-banner p {
        font-size: 0.98rem;
        color: rgba(255, 255, 255, 0.88);
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.6;
        font-weight: 400;
    }

    /* Card Styling & Hover */
    .card-custom {
        border: none;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
    }

    .avatar-kades {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border: 3px solid #105e3c;
    }

    .btn-green {
        background-color: #108a55;
        color: white;
        border-radius: 30px;
        padding: 10px 24px;
        font-weight: 600;
        border: none;
        transition: all 0.3s;
    }
    .btn-green:hover {
        background-color: #0d7347;
        color: white;
    }
</style>

<div class="container-fluid p-0">
    <!-- 1. HERO BANNER PERSIS DENGAN BERITA/INFORMASI -->
    <div class="hero-banner">
        <div class="hero-badge">
            <i class="fa-solid fa-id-card"></i> Profil Resmi
        </div>
        <h1>Profil Desa Jatijaya</h1>
        <p>Kecamatan Gunung Tanjung, Kabupaten Tasikmalaya. Mengenal lebih dekat sejarah, visi misi, potensi, dan tata kelola Pemerintah Desa Jatijaya.</p>
    </div>
</div>

<div class="container pb-5">

    <!-- 2. STATISTIK RINGKAS DESA -->
    <div class="row g-3 mb-5 justify-content-center">
        <div class="col-md-4 col-sm-6">
            <div class="card-custom p-4 text-center card-hover">
                <i class="fa-solid fa-users fa-2x mb-3" style="color: #105e3c;"></i>
                <h3 class="fw-bold text-dark mb-1">3.450</h3>
                <p class="text-muted small mb-0">Total Penduduk</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card-custom p-4 text-center card-hover">
                <i class="fa-solid fa-house-chimney fa-2x mb-3" style="color: #105e3c;"></i>
                <h3 class="fw-bold text-dark mb-1">1.120</h3>
                <p class="text-muted small mb-0">Kepala Keluarga</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card-custom p-4 text-center card-hover">
                <i class="fa-solid fa-map-location fa-2x mb-3" style="color: #105e3c;"></i>
                <h3 class="fw-bold text-dark mb-1">6 Dusun</h3>
                <p class="text-muted small mb-0">Kedusunan / RW</p>
            </div>
        </div>
    </div>

    <!-- 3. VISI & MISI -->
    <div class="card card-custom p-4 p-md-5 mb-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: #105e3c;"><i class="fa-solid fa-bullseye me-2"></i>Visi & Misi Desa</h3>
            <p class="text-muted small">Pedoman arah pembangunan Pemerintah Desa Jatijaya</p>
        </div>
        <div class="row g-4">
            <div class="col-md-5 border-end-md">
                <div class="p-4 bg-light rounded-4 h-100">
                    <h5 class="fw-bold mb-3" style="color: #105e3c;"><i class="fa-solid fa-eye me-2"></i>VISI</h5>
                    <p class="fst-italic text-dark mb-0 fs-6">
                        "Mewujudkan Desa Jatijaya yang Mandiri, Sejahtera, Agamis, dan Berdaya Saing Melalui Pelayanan Publik yang Transparan serta Pemanfaatan Potensi Lokal."
                    </p>
                </div>
            </div>
            <div class="col-md-7">
                <div class="p-2">
                    <h5 class="fw-bold mb-3" style="color: #105e3c;"><i class="fa-solid fa-list-check me-2"></i>MISI</h5>
                    <ul class="text-secondary small mb-0 lh-lg">
                        <li class="mb-2">Meningkatkan kualitas pelayanan administrasi kependudukan yang cepat dan transparan.</li>
                        <li class="mb-2">Mendorong produktivitas pertanian dan UMKM berbasis teknologi lokal.</li>
                        <li class="mb-2">Membangun infrastruktur jalan dan fasilitas umum desa secara merata.</li>
                        <li class="mb-2">Memperkuat nilai-nilai keagamaan dan gotong royong di tengah masyarakat.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. PERANGKAT & STRUKTUR ORGANISASI -->
    <div class="mb-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: #105e3c;"><i class="fa-solid fa-sitemap me-2"></i>Pemerintah Desa</h3>
            <p class="text-muted small">Aparatur yang siap melayani masyarakat Desa Jatijaya</p>
        </div>
        <div class="row g-4 justify-content-center text-center">
            <div class="col-md-3 col-sm-6">
                <div class="card-custom p-4 card-hover">
                    <img src="https://ui-avatars.com/api/?name=Kepala+Desa&background=105e3c&color=fff" class="rounded-circle avatar-kades mb-3" alt="Kepala Desa">
                    <h6 class="fw-bold text-dark mb-1">Ahmad Hidayat, S.IP</h6>
                    <p class="small fw-semibold mb-0" style="color: #105e3c;">Kepala Desa</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card-custom p-4 card-hover">
                    <img src="https://ui-avatars.com/api/?name=Sekretaris+Desa&background=105e3c&color=fff" class="rounded-circle avatar-kades mb-3" alt="Sekretaris Desa">
                    <h6 class="fw-bold text-dark mb-1">Budi Santoso, S.E</h6>
                    <p class="small fw-semibold mb-0" style="color: #105e3c;">Sekretaris Desa</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card-custom p-4 card-hover">
                    <img src="https://ui-avatars.com/api/?name=Kaur+Keuangan&background=105e3c&color=fff" class="rounded-circle avatar-kades mb-3" alt="Kaur Keuangan">
                    <h6 class="fw-bold text-dark mb-1">Siti Nurhaliza</h6>
                    <p class="small fw-semibold mb-0" style="color: #105e3c;">Kaur Keuangan</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card-custom p-4 card-hover">
                    <img src="https://ui-avatars.com/api/?name=Kasi+Pelayanan&background=105e3c&color=fff" class="rounded-circle avatar-kades mb-3" alt="Kasi Pelayanan">
                    <h6 class="fw-bold text-dark mb-1">Rahmat Hidayat</h6>
                    <p class="small fw-semibold mb-0" style="color: #105e3c;">Kasi Pelayanan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. LOKASI & PETA -->
    <div class="card card-custom p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="p-3 rounded-4" style="background-color: #e6f4ed; color: #105e3c;">
                        <i class="fa-solid fa-map-location-dot fa-2x"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark">Lokasi & Peta</h3>
                </div>
                
                <p class="text-secondary small mb-4">
                    Kantor Desa Jatijaya berlokasi strategis di pusat Kecamatan Gunungtanjung, dapat dijangkau dengan mudah oleh masyarakat untuk keperluan administrasi publik.
                </p>

                <div class="d-flex align-items-start gap-2 text-secondary small mb-3">
                    <i class="fa-solid fa-location-dot mt-1" style="color: #105e3c;"></i>
                    <span>Jl. Kp. Pannusan Gng. Cikodol, Jatijaya, Kec. Gunungtanjung, Kabupaten Tasikmalaya, Jawa Barat 46418</span>
                </div>

                <div class="d-flex align-items-center gap-2 text-secondary small mb-3">
                    <i class="fa-solid fa-clock" style="color: #105e3c;"></i>
                    <span>Jam Operasional: Senin - Jumat (08:00 - 15:30 WIB)</span>
                </div>

                <div class="d-flex align-items-center gap-2 text-secondary small mb-4">
                    <i class="fa-solid fa-phone" style="color: #105e3c;"></i>
                    <span>(0265) 1234567 / 0812-3456-7890</span>
                </div>

                <a href="https://maps.google.com/?q=Desa+Jatijaya+Gunungtanjung+Tasikmalaya" target="_blank" class="btn btn-green text-decoration-none">
                    <i class="fa-solid fa-diamond-turn-right me-1"></i> Petunjuk Arah
                </a>
            </div>

            <div class="col-lg-7">
                <div id="map-jatijaya" class="rounded-4 overflow-hidden border shadow-sm" style="height: 350px; width: 100%; z-index: 1;"></div>
            </div>
        </div>
    </div>

</div>

<!-- Script Peta Leaflet -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var lat = -7.4116;
        var lng = 108.2882;

        var map = L.map('map-jatijaya').setView([lat, lng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup('<b>Kantor Desa Jatijaya</b><br>Kec. Gunungtanjung, Kab. Tasikmalaya.')
            .openPopup();
    });
</script>

<?php 
include 'includes/footer.php'; 
?>