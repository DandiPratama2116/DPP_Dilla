<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - HangSpot</title>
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

    <!-- Contact Hero -->
    <section class="contact-hero">
        <h1>Hubungi kami</h1>
        <p>Hubungi kami untuk pertanyaan, saran, atau kerja sama<br>terkait rekomendasi tempat makan dan minum.</p>
    </section>

    <!-- Contact Info Section -->
    <section class="contact-info-section">
        <p class="contact-intro">Gunakan informasi berikut untuk menghubungi kami dan mendapatkan<br>bantuan terkait layanan rekomendasi kuliner.</p>
        
        <div class="contact-cards">
            <!-- Email Card -->
            <div class="contact-card">
                <div class="icon-wrapper">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email Kami</h3>
                <p><a href="https://mail.google.com/mail/?view=cm&fs=1&to=laawoo05@gmail.com" target="_blank" style="color: inherit; text-decoration: none;">laawoo05@gmail.com</a></p>
            </div>

            <!-- Chat Card -->
            <div class="contact-card">
                <div class="icon-wrapper">
                     <i class="fas fa-comment-dots"></i>
                </div>
                <h3>Layanan Chat</h3>
                <p><a href="https://wa.me/6287727135157" target="_blank" style="color: inherit; text-decoration: none;">(+62)877-2713-5157</a></p>
            </div>

            <!-- Hours Card -->
            <div class="contact-card">
                <div class="icon-wrapper">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Jam Operasional</h3>
                <p>Senin - Jumat<br>09.00 - 16.00</p>
            </div>
        </div>
    </section>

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
