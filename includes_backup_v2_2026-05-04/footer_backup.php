<?php
/* =========================
   FOOTER COMPONENT
========================= */
?>

<style>
/* =========================
   FOOTER STYLES
========================= */
.site-footer {
    background: #4a000d;
    color: #ffffff;
    margin-top: 60px;
    border-top: 3px solid #D4AF37;
    padding: 40px 20px;
    text-align: center;
    font-family: 'Roboto', sans-serif;
}

/* Container */
.footer-inner {
    max-width: 1100px;
    margin: auto;
}

/* Church Title */
.footer-inner h3 {
    margin: 0;
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    color: #ffffff;
}

/* Diocese */
.footer-inner .diocese {
    margin: 6px 0 20px;
    color: #D4AF37;
    font-weight: bold;
}

/* Links */
.footer-links {
    margin: 20px 0;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
}

.footer-links a {
    color: #ffffff;
    text-decoration: none;
    font-weight: bold;
    font-size: 0.95rem;
    padding: 6px 10px;
    border-radius: 6px;
    transition: 0.3s ease;
}

.footer-links a:hover {
    color: #D4AF37;
    background: rgba(255,255,255,0.08);
}

/* Divider line feel */
.footer-divider {
    width: 60px;
    height: 2px;
    background: #D4AF37;
    margin: 20px auto;
    border-radius: 10px;
}

/* Copyright */
.footer-bottom {
    font-size: 0.85rem;
    opacity: 0.85;
    margin-top: 15px;
}

/* MOBILE */
@media (max-width: 768px) {

    .footer-inner h3 {
        font-size: 1.1rem;
    }

    .footer-links {
        flex-direction: column;
        gap: 10px;
    }

    .footer-links a {
        display: block;
    }
}
</style>

<footer class="site-footer">

    <div class="footer-inner">

        <!-- Church Identity -->
        <h3>St. John Catholic The Evangelist Catholic Church | Erankau</h3>
        <p class="diocese">Diocese of Ngong</p>

        <div class="footer-divider"></div>

        <!-- Quick Links -->
        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="announcements.php">Announcements</a>
            <a href="youth.php">Youth</a>
            <a href="contact.php">Contact</a>
            <a href="about.php">About</a>
        </div>

        <div class="footer-divider"></div>

        <!-- Copyright -->
        <p class="footer-bottom">
            &copy; 2026 St. John Catholic Church – Erankau | All rights reserved.
        </p>

    </div>

</footer>