<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Lokasi Desa</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Leaflet CSS (Untuk Peta) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        /* Container Peta dengan Tampilan Modern */
        .map-card {
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        #map {
            height: 450px;
            width: 100%;
            z-index: 1;
        }

        /* Styling Popup Marker */
        .leaflet-popup-content-wrapper {
            border-radius: 12px;
            padding: 5px;
        }

        .popup-content h6 {
            color: #198754;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .popup-content p {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 8px;
        }

        .btn-rute {
            background-color: #198754;
            color: white;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-rute:hover {
            background-color: #157347;
            color: white;
        }
    </style>
</head>
<body class="bg-light py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <!-- Judul Bagian -->
                <div class="text-center mb-4">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-bold mb-2">
                        <i class="fa-solid fa-location-dot me-1"></i> Lokasi Presisi
                    </span>
                    <h3 class="fw-bold text-dark">Peta Lokasi Kantor Desa Jatijaya</h3>
                    <p class="text-secondary small">Temukan lokasi kantor desa kami untuk keperluan administrasi dan layanan publik.</p>
                </div>

                <!-- Card Peta & Informasi -->
                <div class="card map-card bg-white">
                    <div class="row g-0">
                        
                        <!-- Area Peta (Kiri / Atas) -->
                        <div class="col-lg-8">
                            <div id="map"></div>
                        </div>

                        <!-- Panel Detail Informasi (Kanan / Bawah) -->
                        <div class="col-lg-4 p-4 d-flex flex-column justify-content-center bg-white border-start">
                            <h5 class="fw-bold text-dark mb-3">Informasi Kontak</h5>
                            
                            <div class="d-flex mb-3">
                                <div class="text-success fs-5 me-3">
                                    <i class="fa-solid fa-building-columns"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block fw-bold" style="font-size: 11px;">KANTOR DESA</small>
                                    <span class="fw-semibold text-dark small">Desa Jatijaya</span>
                                </div>
                            </div>

                            <div class="d-flex mb-3">
                                <div class="text-success fs-5 me-3">
                                    <i class="fa-solid fa-map-pin"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block fw-bold" style="font-size: 11px;">ALAMAT LENGKAP</small>
                                    <span class="fw-semibold text-dark small">Jl. Raya Gunung Tanjung No. 123, Kec. Gunung Tanjung, Kab. Tasikmalaya</span>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="text-success fs-5 me-3">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block fw-bold" style="font-size: 11px;">JAM OPERASIONAL</small>
                                    <span class="fw-semibold text-dark small">Senin - Jumat (08.00 - 15.30 WIB)</span>
                                </div>
                            </div>

                            <!-- Tombol Buka di Google Maps -->
                            <a id="btnGoogleMaps" href="#" target="_blank" class="btn btn-success fw-bold rounded-3 py-2 w-100">
                                <i class="fa-solid fa-diamond-turn-right me-2"></i>Petunjuk Rute (Google Maps)
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Leaflet JS (Library Peta) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // 1. Tentukan Koordinat Latitude & Longitude Lokasi Desa Anda
        // Silakan ganti titik koordinat di bawah sesuai lokasi asli kantor desa Anda
        const lat = -7.382910; 
        const lng = 108.239120;
        const namaDesa = "Kantor Desa Jatijaya";
        const alamatDesa = "Jl. Raya Gunung Tanjung No. 123";

        // 2. Inisialisasi Peta
        const map = L.map('map').setView([lat, lng], 15);

        // 3. Tambahkan Layer Peta dari OpenStreetMap
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        // 4. Buat Marker / Pin Lokasi
        const marker = L.marker([lat, lng]).addTo(map);

        // 5. Isi Popup saat Marker Diklik
        const linkGmaps = `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`;
        
        marker.bindPopup(`
            <div class="popup-content">
                <h6><i class="fa-solid fa-building-flag me-1"></i> ${namaDesa}</h6>
                <p>${alamatDesa}</p>
                <a href="${linkGmaps}" target="_blank" class="btn-rute">
                    <i class="fa-solid fa-location-arrow me-1"></i> Buka Rute
                </a>
            </div>
        `).openPopup();

        // 6. Set Link Tombol Google Maps di Panel Kanan
        document.getElementById('btnGoogleMaps').href = linkGmaps;
    </script>
</body>
</html>