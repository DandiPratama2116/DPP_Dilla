<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $place->nama }} - HangSpot</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">
            <img src="{{ asset('icons/hangspot.png') }}" alt="HangSpot Logo" class="logo-icon" style="margin-left: 0;">
            HangSpot
        </div>
        <div class="menu-icon" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>
        <div class="nav-menu" id="navMenu">
            <ul>
                <li><a href="{{ route('contact') }}">Kontak</a></li>
                <li><a href="{{ route('about') }}">Tentang Kami</a></li>
            </ul>
        </div>
    </header>

    <div class="main-content">
        <!-- Back Button -->
        <a href="{{ route('home') }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
        </a>

        <!-- Detail Hero Image -->
        <div class="detail-hero-image-simple">
            <img src="{{ $place->header_image ? asset('storage/' . $place->header_image) : 'https://via.placeholder.com/640x480?text=No+Image' }}" alt="{{ $place->nama }} Storefront">
        </div>

        <!-- Title & Description -->
        <div class="detail-header">
            <h1>{{ $place->nama }}</h1>
            <p class="description-quote">"{{ $place->deskripsi }}"</p>
        </div>

        <!-- Info Grid -->
        <div class="detail-info-grid">
            <div class="info-row">
                <div class="info-cell">
                    <span class="info-label">Jam Buka</span>
                    <span class="info-value">{{ substr($place->jam_buka, 0, 5) }} - {{ substr($place->jam_tutup, 0, 5) }} WIB</span>
                </div>
                <div class="info-cell">
                    <span class="info-label">Fasilitas</span>
                    <span class="info-value">
                        @php
                            $fasilitas = json_decode($place->fasilitas);
                            if (is_array($fasilitas)) {
                                echo implode(', ', $fasilitas);
                            } else {
                                echo $place->fasilitas ?? '-';
                            }
                        @endphp
                    </span>
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-cell">
                    <span class="info-label">Kategori</span>
                    <span class="info-value">{{ $place->kategori->nama ?? '-' }}</span>
                </div>
                <div class="info-cell">
                    <span class="info-label">Alamat</span>
                    <span class="info-value">{{ $place->alamat }}</span>
                </div>
            </div>
        </div>

        <!-- Gallery Section -->
        <div class="gallery-section">
            <h3 class="gallery-title">Daftar Menu</h3>
            <div class="gallery-grid">
                @php
                    $menus = $place->galleries->where('jenis', 'menu');
                @endphp
                @if($menus->count() > 0)
                    @foreach($menus as $img)
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $img->path) }}" alt="Menu {{ $place->nama }}" onclick="openLightbox(this.src)">
                        </div>
                    @endforeach
                @else
                    <p class="no-data">Belum ada gambar menu.</p>
                @endif
            </div>

            <h3 class="gallery-title" style="margin-top: 40px;">Suasana Tempat</h3>
            <div class="gallery-grid">
                @php
                    $suasana = $place->galleries->where('jenis', 'suasana');
                @endphp
                @if($suasana->count() > 0)
                    @foreach($suasana as $img)
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $img->path) }}" alt="Suasana {{ $place->nama }}" onclick="openLightbox(this.src)">
                        </div>
                    @endforeach
                @else
                    <p class="no-data">Belum ada gambar suasana.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2025 HangSpot. All rights reserved.
    </footer>

    <div id="lightbox" class="lightbox-modal" onclick="closeLightbox()">
        <span class="lightbox-close">&times;</span>
        <img id="lightbox-img" class="lightbox-content">
    </div>

    <script>
        function toggleMenu() {
            var menu = document.getElementById("navMenu");
            if (menu.style.display === "block") {
                menu.style.display = "none";
            } else {
                menu.style.display = "block";
            }
        }
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            var menu = document.getElementById("navMenu");
            var icon = document.querySelector('.menu-icon');
            var isClickInside = menu.contains(event.target) || icon.contains(event.target);

            if (!isClickInside && menu.style.display === "block") {
                menu.style.display = "none";
            }
        });

        // Lightbox Functions
        function openLightbox(src) {
            const lightbox = document.getElementById('lightbox');
            const img = document.getElementById('lightbox-img');
            img.src = src;
            lightbox.style.display = 'flex';
        }

        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
        }
    </script>
</body>
</html>
