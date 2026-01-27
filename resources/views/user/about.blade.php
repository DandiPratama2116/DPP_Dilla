<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang HangSpot - HangSpot</title>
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

    <div style="padding: 20px 5% 0;">
        <a href="{{ route('home') }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
        </a>
    </div>

    <!-- About Content -->
    <div class="about-container">
        <div class="about-text">
            <h1>Tentang HangSpot</h1>
            <p><strong>HangSpot</strong> adalah platform rekomendasi kafe dan restoran yang membantu pengguna menemukan tempat makan dan nongkrong terbaik dengan mudah dan cepat. Kami menyajikan informasi tempat berdasarkan kategori, rating, dan ulasan agar pengguna dapat menentukan pilihan sesuai kebutuhan dan preferensi.</p>
            
            <p>HangSpot hadir sebagai solusi bagi pencinta kuliner yang ingin menemukan tempat makan, minum, atau sekadar bersantai tanpa harus bingung memilih. Kami percaya bahwa pengalaman kuliner yang baik dimulai dari informasi yang tepat dan terpercaya.</p>
            
            <p>Selain membantu pengguna, HangSpot juga menjadi wadah bagi kafe dan restoran untuk memperkenalkan tempat mereka kepada lebih banyak orang melalui informasi yang jelas dan relevan.<br>
            Kami terus berupaya mengembangkan HangSpot agar menjadi platform rekomendasi kuliner yang informatif, mudah digunakan, dan bermanfaat bagi semua pihak.</p>
        </div>
        
        <div class="about-image">
            <svg width="200" height="200" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Simple placeholder icon for food/location -->
                <path d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5C13.38 6.5 14.5 7.62 14.5 9C14.5 10.38 13.38 11.5 12 11.5Z" fill="#F27B35"/>
                <path d="M20 9H22V15H20V9ZM2 9H4V15H2V9Z" fill="#F27B35"/>
            </svg>
             <!-- In a real scenario, use an img tag with the orange illustration provided -->
             <!-- <img src="/path/to/illustration.png" alt="About Illustration"> -->
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2025 HangSpot. All rights reserved.
    </footer>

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
</body>
</html>
