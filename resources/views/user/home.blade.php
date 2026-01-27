<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HangSpot - Temukan Tempat Favorit Barumu</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">
            <img src="{{ asset('icons/hangspot.png') }}" alt="HangSpot Logo" class="logo-icon">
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
    </script>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Temukan Tempat Favorit Barumu</h1>
        <p>Cari dan temukan kafe, restoran, dan tempat nongkrong terbaik di sekitarmu.</p>

        <div class="search-container">
            <form action="{{ route('home') }}" method="GET" class="search-bar">
                <!-- Preserve category filter if exists -->
                @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                
                <div class="search-input-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tempat, lokasi, atau kuliner...">
                </div>
                <button type="submit" class="btn-search">Cari</button>
            </form>

            <div class="location-snippet" id="user-address" style="cursor: pointer;" title="Klik untuk memperbarui lokasi">
                <i class="fas fa-map-marker-alt location-icon" style="color: red;"></i>
                <span id="address-text">Mendeteksi Lokasi...</span>
            </div>
        </div>

        <div class="filters">
            <a href="{{ $category == 'Cafe' ? route('home') : route('home', ['category' => 'Cafe']) }}" class="filter-btn {{ $category == 'Cafe' ? 'active' : '' }}"><i class="fas fa-coffee"></i> Cafe</a>
            <a href="{{ $category == 'Resto' ? route('home') : route('home', ['category' => 'Resto']) }}" class="filter-btn {{ $category == 'Resto' ? 'active' : '' }}"><i class="fas fa-utensils"></i> Restoran</a>
            <a href="{{ $category == 'Snack' ? route('home') : route('home', ['category' => 'Snack']) }}" class="filter-btn {{ $category == 'Snack' ? 'active' : '' }}"><i class="fas fa-cookie-bite"></i> Snack</a>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            getLocation();

            // Auto-reset when search is cleared
            const searchInput = document.querySelector('input[name="search"]');
            if(searchInput) {
                searchInput.addEventListener('input', function() {
                    if(this.value === '') {
                        this.form.submit();
                    }
                });
            }
        });

        document.getElementById('user-address').addEventListener('click', function() {
            const txt = document.getElementById('address-text');
            if(txt) txt.innerText = "Memperbarui...";
            getLocation();
        });

        function getLocation() {
            const addressText = document.getElementById('address-text');
            
            if (navigator.geolocation) {
                const options = {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                };
                navigator.geolocation.getCurrentPosition(showPosition, showError, options);
            } else {
                if(addressText) addressText.innerText = "Geolocation tidak didukung browser ini.";
            }
        }

        function showPosition(position) {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            
            // 1. Update Address Text
            fetchAddress(lat, lon);

            // 2. Calculate Distances and Sort Cards
            sortNearestPlaces(lat, lon);
        }

        function fetchAddress(lat, lon) {
             const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`;
             fetch(url, { headers: { 'User-Agent': 'HangSpot-App/1.0' } })
                .then(response => response.json())
                .then(data => {
                    if(data && data.address) {
                        const road = data.address.road || '';
                        const suburb = data.address.suburb || data.address.village || '';
                        const city = data.address.city || data.address.town || data.address.county || ''; 
                        let formattedAddress = [road, suburb, city].filter(Boolean).join(', ');
                        if(!formattedAddress) formattedAddress = "Lokasi Terdeteksi";
                        document.getElementById('address-text').innerText = formattedAddress;
                    } else {
                        document.getElementById('address-text').innerText = "Alamat tidak ditemukan";
                    }
                })
                .catch(err => {
                    console.error(err);
                    document.getElementById('address-text').innerText = "Gagal memuat alamat";
                });
        }

        function sortNearestPlaces(userLat, userLon) {
            const container = document.getElementById('nearest-grid');
            if(!container) return;

            const cards = Array.from(container.getElementsByClassName('card-nearest'));

            // 1. Calculate Distances
            cards.forEach(card => {
                // Ensure correct parsing of coordinates (handle commas if any)
                let placeLatStr = String(card.dataset.lat || '').replace(',', '.');
                let placeLonStr = String(card.dataset.lon || '').replace(',', '.');
                
                const placeLat = parseFloat(placeLatStr);
                const placeLon = parseFloat(placeLonStr);

                if (!isNaN(placeLat) && !isNaN(placeLon) && placeLat !== 0) {
                    const dist = getDistanceFromLatLonInKm(userLat, userLon, placeLat, placeLon);
                    card.dataset.distance = dist;
                    const badge = card.querySelector('.distance-badge');
                    if(badge) {
                        badge.innerText = dist.toFixed(1) + " km";
                        // Update badge styling if very close
                        if(dist < 1.0) {
                            badge.style.backgroundColor = 'var(--primary-color)';
                            badge.style.fontWeight = 'bold';
                        } else {
                            badge.style.backgroundColor = 'rgba(0, 0, 0, 0.6)';
                            badge.style.fontWeight = 'normal';
                        }
                    }
                } else {
                    card.dataset.distance = 99999;
                    const badge = card.querySelector('.distance-badge');
                    if(badge) badge.innerText = "N/A";
                }
            });

            // 2. Sort Array (Ascending Distance)
            cards.sort((a, b) => {
                const distA = parseFloat(a.dataset.distance);
                const distB = parseFloat(b.dataset.distance);
                return distA - distB;
            });

            // 3. Re-append
            container.innerHTML = '';
            cards.forEach(card => {
                 card.style.order = ""; // Reset flex order just in case
                 container.appendChild(card);
            });
        }

        // Haversine Formula
        function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
            var R = 6371; // Radius of the earth in km
            var dLat = deg2rad(lat2-lat1);  
            var dLon = deg2rad(lon2-lon1); 
            var a = 
                Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) * 
                Math.sin(dLon/2) * Math.sin(dLon/2); 
            var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)); 
            var d = R * c; // Distance in km
            return d;
        }

        function deg2rad(deg) {
            return deg * (Math.PI/180)
        }

        function showError(error) {
            const addressText = document.getElementById('address-text');
            if(addressText) addressText.innerText = "Lokasi tidak tersedia";
        }
    </script>

    <!-- Terdekat Dari Kamu -->
    <section class="section-container">
        <h2 class="section-title">
            @if($category)
                Rekomendasi {{ $category }} Sekitarmu
            @else
                Rekomendasi Sekitarmu
            @endif
        </h2>
        <div class="card-grid horizontal-scroll" id="nearest-grid">
            @foreach($nearest as $item)
            <a href="{{ route('detail', $item->id) }}" class="card card-nearest" data-lat="{{ $item->latitude }}" data-lon="{{ $item->longitude }}">
                <div class="card-image">
                    <img src="{{ $item->header_image ? asset('storage/' . $item->header_image) : 'https://via.placeholder.com/640x480?text=No+Image' }}" alt="{{ $item->nama }}">
                    <span class="distance-badge">{{ '...' }} km</span>
                </div>
                <div class="card-content">
                    <h3 class="card-title">{{ $item->nama }}</h3>
                    <div class="card-category">
                        <span class="dot" style="background-color: #F27B35;"></span> {{ $item->kategori ? $item->kategori->nama : 'Uncategorized' }}
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- Baru Ditambahkan -->
    <section class="section-container">
        <h2 class="section-title">
            @if($category)
                Rekomendasi {{ $category }} Untuk Kamu
            @else
                Baru Ditambahkan
            @endif
        </h2>
        <div class="card-grid horizontal-scroll">
            @foreach($newest as $item)
            <a href="{{ route('detail', $item->id) }}" class="card">
                <div class="card-image">
                    <img src="{{ $item->header_image ? asset('storage/' . $item->header_image) : 'https://via.placeholder.com/640x480?text=No+Image' }}" alt="{{ $item->nama }}">
                </div>
                <div class="card-content">
                    <h3 class="card-title">{{ $item->nama }}</h3>
                    <div class="card-category">
                        <span class="dot" style="background-color: #F27B35;"></span> {{ $item->kategori ? $item->kategori->nama : 'Uncategorized' }}
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- Footer -->
    <footer>
        &copy; 2025 HangSpot. All rights reserved.
    </footer>

</body>
</html>
