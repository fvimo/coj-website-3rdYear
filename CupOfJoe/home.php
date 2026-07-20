<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    // Not logged in, redirect to index/landing or login page
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cup Of Joe - Home</title>
    <link rel="stylesheet" href="home.css">
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="background-overlay"></div>
    <header>
        <nav>
            <ul class="nav-links">  
                <li><a href="home.php" class="active">HOME</a></li>
                <li><a href="music.php">MUSIC</a></li>
                <li><a href="tour.php">TOUR</a></li>
                <li class="logo">
                    <a href="toc.php">
                        <img src="pictures/logo.png" alt="Band Logo" class="logo-img">
                    </a>
                </li>
                <li><a href="merch.php">MERCH</a></li>
                <li><a href="about.php">ABOUT</a></li>
                <li><a href="contact.php">CONTACT</a></li>
                <li><a href="account.php">MY ACCOUNT</a></li>
                <li><a href="logout.php">LOGOUT</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-inner">
                <div class="hero-image-container">
                    <img src="pictures/cover7.jpg" alt="Band Group Photo" class="hero-image">
                </div>
                <div class="hero-welcome">
                    <h1>Welcome to Cup Of Joe</h1>
                    <p class="tagline">Discover our music, follow our journey, and join the community.</p>
                </div>
            </div>
        </section>
        <section class="featured-music">
            <h2>Featured Music</h2>
            <div class="spotify-embed-wrapper">
               <iframe style="border-radius:18px" src="https://open.spotify.com/embed/album/2WOyuTsNHF90SryrS3kmIN?utm_source=generator&theme=0" width="100%" height="420" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
            </div>
        </section>
        <!-- Upcoming Shows -->
        <section class="upcoming-shows">
            <h2>Upcoming Shows</h2>
            <ul class="shows-list">
                <li>
                    <span class="show-date">JUN 13, 2025</span>
                    <span class="show-venue">USLS COLISEUM, Bacolod City</span>
                    <span class="show-tickets"><a href="#">Tickets</a></span>
                </li>
                <li>
                    <span class="show-date">JUL 21, 2025</span>
                    <span class="show-venue">Rotonda Rosales, Pangasinan</span>
                    <span class="show-tickets"><a href="#">Tickets</a></span>
                </li>
            </ul>
        </section>
        <!-- About Band Preview -->
       <section class="about-preview">
    <h2>About Cup Of Joe</h2>
    <div class="about-content">
        <img src="pictures/logo.png" alt="Cup Of Joe Band" class="about-photo">
        <p>
           The band’s unique name, Cup of Joe, is a slang word for a cup of coffee. And just like coffee, <br></br> wanted to produce different blends of music for people to listen to, especially when they need that refreshing boost to get through the day.
            <a href="about.php" class="about-link">Read more &rarr;</a>
        </p>
    </div>
</section>
        <!-- Newsletter Signup & Socials (side by side on wide screens) -->
        <section class="cta-row">
            <div class="newsletter">
                <h2>Stay Updated</h2>
                <form class="newsletter-form">
                    <input type="email" placeholder="Enter your email" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
            <div class="socials">
    <h2>Connect With Us</h2>
    <div class="social-icons">  
        <a href="https://www.instagram.com/cupofjoemusic_/?hl=en" target="_blank" class="social-icon">
            <img src="pictures/instagram.png" alt="Instagram">
        </a>
        <a href="https://x.com/cupofjoemusic?lang=en" target="_blank" class="social-icon">
            <img src="pictures/x.jpg" alt="Twitter">
        </a>
        <a href="https://www.facebook.com/CupOfJoeRecords/" target="_blank" class="social-icon">
            <img src="pictures/facebook.png" alt="Facebook">
        </a>
</div>
        </section>
    </main>
    <footer>
            <div class="footer-copy">
                &copy; 2025 Cup Of Joe. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>