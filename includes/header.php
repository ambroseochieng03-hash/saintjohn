<?php
include __DIR__ . '/db.php';

/* =========================
   FETCH PAGE BADGES
========================= */
$badges = [];

$query = "
SELECT page_name,
CASE 
    WHEN SUM(status='URGENT') > 0 THEN 'URGENT'
    WHEN SUM(status='NEW') > 0 THEN 'NEW'
    ELSE 'NONE'
END as status
FROM pages_content
WHERE status != 'NONE'
GROUP BY page_name
";

$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    $badges[$row['page_name']] = $row['status'];
}

/* =========================
   BADGE HELPERS
========================= */
function showBadge($page, $badges) {
    if (isset($badges[$page])) {
        if ($badges[$page] === 'URGENT') {
            return '<span class="badge urgent">URGENT</span>';
        }
        if ($badges[$page] === 'NEW') {
            return '<span class="badge new">NEW</span>';
        }
    }
    return '';
}

function getGroupStatus($pages, $badges) {
    $hasNew = false;

    foreach ($pages as $page) {
        if (isset($badges[$page])) {
            if ($badges[$page] === 'URGENT') {
                return 'URGENT';
            }
            if ($badges[$page] === 'NEW') {
                $hasNew = true;
            }
        }
    }

    return $hasNew ? 'NEW' : 'NONE';
}

function showGroupBadge($pages, $badges) {
    $status = getGroupStatus($pages, $badges);

    if ($status === 'URGENT') {
        return '<span class="badge urgent">URGENT</span>';
    }

    if ($status === 'NEW') {
        return '<span class="badge new">NEW</span>';
    }

    return '';
}

/* =========================
   GROUPS
========================= */
$ministries_pages = ['youth', 'choir', 'pmc', 'education'];
$more_pages = ['projects', 'outstations', 'contact', 'about'];

/* =========================
   GLOBAL MENU STATUS
========================= */
$menu_status = getGroupStatus(
    array_merge(['announcements'], $ministries_pages, $more_pages),
    $badges
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ST. JOHN THE EVANGELIST CATHOLIC CHURCH ERANKAU – DIOCESE OF NGONG</title>
    <meta name="description" content="Official website of St. John The Evangelist Catholic Church – Erankau.">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<style>
/* =========================
   HEADER ONLY CSS
========================= */
header {
    background: #5D0011;
    color: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.25);
    position: relative;
    z-index: 9999;
}

.header-content {
    max-width: 1300px;
    margin: auto;
    padding: 15px 20px;
    display: flex;
    flex-direction: column;
}

/* TOP */
.top-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.logo-wrapper {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.church-logo {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #D4AF37;
    flex-shrink: 0;
}

.title-text h1 {
    margin: 0;
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    line-height: 1.3;
}

.diocese {
    margin: 4px 0 0;
    color: #D4AF37;
    font-weight: bold;
}

/* MENU TOGGLE */
.menu-toggle {
    display: none;
    background: transparent;
    border: none;
    color: white;
    font-size: 1.4rem;
    font-weight: bold;
    cursor: pointer;
    padding: 10px 14px;
    border-radius: 8px;
    border: 2px solid rgba(255,255,255,0.2);
    flex-shrink: 0;
}

/* NAV */
nav {
    margin-top: 15px;
}

.main-menu {
    list-style: none;
    display: flex;
    gap: 18px;
    padding: 0;
    margin: 0;
    justify-content: flex-end;
    flex-wrap: wrap;
}

.main-menu li {
    position: relative;
}

.main-menu a,
.dropdown-btn {
    color: white;
    text-decoration: none;
    font-weight: bold;
    padding: 10px 12px;
    display: inline-block;
    background: transparent;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    font-family: inherit;
}

.main-menu a:hover,
.dropdown-btn:hover {
    color: #D4AF37;
}

/* DESKTOP DROPDOWN */
.dropdown:hover .dropdown-menu {
    display: block;
}

.dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    background: #5D0011;
    min-width: 220px;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.35);
    padding: 8px 0;
}

.dropdown-menu li {
    display: block;
}

.dropdown-menu a {
    display: block;
    padding: 10px 15px;
}

.dropdown-menu a:hover {
    background: #D4AF37;
    color: #5D0011;
}

/* BADGES */
.badge {
    display: inline-block;
    margin-left: 6px;
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 0.65rem;
    font-weight: bold;
    color: white;
    vertical-align: middle;
}

.badge.new {
    background: #007bff;
    animation: blinkSlow 1.8s infinite;
}

.badge.urgent {
    background: red;
    animation: pulseUrgent 1s infinite;
}

/* MENU BADGE */
.menu-badge {
    font-size: 0.75rem;
    padding: 5px 10px;
}

/* ANIMATIONS */
@keyframes blinkSlow {
    0% { opacity: 1; }
    50% { opacity: 0.35; }
    100% { opacity: 1; }
}

@keyframes pulseUrgent {
    0% { transform: scale(1); }
    50% { transform: scale(1.22); }
    100% { transform: scale(1); }
}

/* MOBILE */
@media (max-width: 992px) {

    .header-content {
        padding: 12px 15px;
    }

    .title-text h1 {
        font-size: 1.05rem;
    }

    .diocese {
        font-size: 0.85rem;
    }

    .church-logo {
        width: 65px;
        height: 65px;
    }

    .menu-toggle {
        display: inline-block;
    }

    nav {
        display: none;
        width: 100%;
        margin-top: 15px;
        background: rgba(255,255,255,0.04);
        border-radius: 12px;
        padding: 10px 0;
    }

    nav.active {
        display: block;
    }

    .main-menu {
        flex-direction: column;
        align-items: stretch;
        gap: 0;
    }

    .main-menu li {
        width: 100%;
    }

    .main-menu a,
    .dropdown-btn {
        width: 100%;
        text-align: left;
        padding: 14px 18px;
        box-sizing: border-box;
    }

    /* MOBILE DROPDOWN */
    .dropdown:hover .dropdown-menu {
        display: none;
    }

    .dropdown-menu {
        position: static;
        display: none;
        box-shadow: none;
        background: rgba(255,255,255,0.05);
        border-radius: 0;
        min-width: 100%;
    }

    .dropdown.open .dropdown-menu {
        display: block;
    }

    .dropdown-menu a {
        padding-left: 35px;
    }
}

@media (max-width: 992px) {

    /* FORCE SAFE MOBILE STRUCTURE WITHOUT BREAKING DESKTOP */
    .top-header {
        display: grid;
        grid-template-columns: 1fr;
        grid-template-rows: auto auto;
        row-gap: 10px;
    }

    /* ROW 1: LOGO + TITLE */
    .logo-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .church-logo {
        width: 65px;
        height: 65px;
    }

    .title-text h1 {
        font-size: 1.05rem;
        line-height: 1.2;
    }

    .diocese {
        font-size: 0.85rem;
    }

    /* ROW 2: MENU RIGHT ALIGNED */
    .menu-toggle {
        width: 100%;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
    }

    /* NAV SAFETY (UNCHANGED BEHAVIOR) */
    nav {
        display: none;
        width: 100%;
    }

    nav.active {
        display: block;
    }
}

</style>
</head>
<body>

<header>
    <div class="header-content">

        <!-- TOP HEADER -->
        <div class="top-header">

            <div class="logo-wrapper">
                <img src="assets/images/logo.jpeg" alt="St. John Logo" class="church-logo">

                <div class="title-text">
                    <h1>
                        <span class="desktop-title">ST. JOHN THE EVANGELIST CATHOLIC CHURCH ERANKAU</span>
                        <span class="mobile-title">ST. JOHN THE EVANGELIST CHURCH</span>
                    </h1>
                    <p class="diocese">Diocese of Ngong</p>
                </div>
            </div>

            <!-- MENU BUTTON -->
            <button class="menu-toggle" id="menuToggle">
                ☰ MENU
                <?php
                    if ($menu_status === 'URGENT') {
                        echo '<span class="badge urgent menu-badge">URGENT</span>';
                    } elseif ($menu_status === 'NEW') {
                        echo '<span class="badge new menu-badge">NEW</span>';
                    }
                ?>
            </button>

        </div>

        <!-- NAVIGATION -->
        <nav id="mainNav">
            <ul class="main-menu">

                <li><a href="index.php">Home</a></li>

                <li>
                    <a href="announcements.php">
                        Announcements <?= showBadge('announcements', $badges) ?>
                    </a>
                </li>

                <!-- MINISTRIES -->
                <li class="dropdown">
                    <button class="dropdown-btn">
                        Ministries <?= showGroupBadge($ministries_pages, $badges) ?> ▼
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="youth.php">Youth <?= showBadge('youth', $badges) ?></a></li>
                        <li><a href="youth_store.php">🛍 Youth Store <?= showBadge('youth_store', $badges) ?></a></li>
                        <li><a href="choir.php">Choir <?= showBadge('choir', $badges) ?></a></li>
                        <li><a href="pmc.php">PMC <?= showBadge('pmc', $badges) ?></a></li>
                        <li><a href="education.php">Education <?= showBadge('education', $badges) ?></a></li>
                    </ul>
                </li>

                <!-- MORE -->
                <li class="dropdown">
                    <button class="dropdown-btn">
                        More <?= showGroupBadge($more_pages, $badges) ?> ▼
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="projects.php">Projects <?= showBadge('projects', $badges) ?></a></li>
                        <li><a href="outstations.php">Outstations <?= showBadge('outstations', $badges) ?></a></li>
                        <li><a href="contact.php">Contact <?= showBadge('contact', $badges) ?></a></li>
                        <li><a href="about.php">About <?= showBadge('about', $badges) ?></a></li>
                    </ul>
                </li>

            </ul>
        </nav>

    </div>
</header>

<script>
/* =========================
   MOBILE MENU TOGGLE
========================= */
const menuToggle = document.getElementById("menuToggle");
const mainNav = document.getElementById("mainNav");

menuToggle.addEventListener("click", () => {
    mainNav.classList.toggle("active");
});

/* =========================
   MOBILE DROPDOWNS
========================= */
document.querySelectorAll(".dropdown-btn").forEach(button => {
    button.addEventListener("click", function(e) {
        if (window.innerWidth <= 992) {
            e.preventDefault();
            this.parentElement.classList.toggle("open");
        }
    });
});
</script>

<style>
/* TITLE SWITCH */
.mobile-title {
    display: none;
}

@media (max-width: 992px) {
    .desktop-title {
        display: none;
    }

    .mobile-title {
        display: inline;
    }
}
</style>