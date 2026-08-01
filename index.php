<?php
/*
|--------------------------------------------------------------------------
| ST. JOHN CHURCH HOMEPAGE (PRODUCTION VERSION)
|--------------------------------------------------------------------------
| Features:
| - Hero slider (NO pagination - UX critical)
| - Alerts bar (limited display)
| - Mass & Sacraments (paginated)
| - Videos (paginated)
| - Links (paginated)
|--------------------------------------------------------------------------
*/

include 'includes/header.php';
include 'includes/db.php';

/* =========================================================
   PAGINATION CONFIGURATION
========================================================= */
$limit = 8; // items per page (safe for production UX)

/* -------------------------
   PAGE PARAMETERS
------------------------- */
$massPage  = isset($_GET['mass_page']) ? max(1, (int)$_GET['mass_page']) : 1;
$linksPage = isset($_GET['links_page']) ? max(1, (int)$_GET['links_page']) : 1;
$videoPage = isset($_GET['video_page']) ? max(1, (int)$_GET['video_page']) : 1;

/* -------------------------
   OFFSETS (SQL SKIP LOGIC)
------------------------- */
$massOffset  = ($massPage - 1) * $limit;
$linksOffset = ($linksPage - 1) * $limit;
$videoOffset = ($videoPage - 1) * $limit;


/* =========================================================
   HERO SLIDER (NO PAGINATION - ALWAYS FULL LOAD)
========================================================= */
$hero = $conn->query("
    SELECT * FROM pages_content
    WHERE page_name = 'home_hero'
    ORDER BY created_at DESC
");


/* =========================================================
   ALERTS (LIMITED - NOT PAGINATED)
   Reason: UI should only show latest alerts
========================================================= */
$alerts = $conn->query("
    SELECT * FROM pages_content
    WHERE page_name = 'home_alerts'
    ORDER BY created_at DESC
    LIMIT 5
");


/* =========================================================
   MASS & SACRAMENTS (PAGINATED)
========================================================= */
$massStmt = $conn->prepare("
    SELECT * FROM pages_content
    WHERE page_name = 'mass'
    ORDER BY created_at DESC
    LIMIT ? OFFSET ?
");
$massStmt->bind_param("ii", $limit, $massOffset);
$massStmt->execute();
$mass = $massStmt->get_result();


$sacramentsStmt = $conn->prepare("
    SELECT * FROM pages_content
    WHERE page_name = 'sacraments'
    ORDER BY created_at DESC
    LIMIT ? OFFSET ?
");
$sacramentsStmt->bind_param("ii", $limit, $massOffset);
$sacramentsStmt->execute();
$sacraments = $sacramentsStmt->get_result();


/* =========================================================
   VIDEOS (PAGINATED)
========================================================= */
$videoStmt = $conn->prepare("
    SELECT * FROM pages_content
    WHERE page_name = 'home_videos'
    ORDER BY created_at DESC
    LIMIT ? OFFSET ?
");
$videoStmt->bind_param("ii", $limit, $videoOffset);
$videoStmt->execute();
$videos = $videoStmt->get_result();


/* =========================================================
   LINKS (PAGINATED)
========================================================= */
$linkStmt = $conn->prepare("
    SELECT * FROM pages_content
    WHERE page_name = 'home_links'
    ORDER BY created_at DESC
    LIMIT ? OFFSET ?
");
$linkStmt->bind_param("ii", $limit, $linksOffset);
$linkStmt->execute();
$links = $linkStmt->get_result();

?>
<style>

/* =========================================================
   GLOBAL SECTION SYSTEM (CONSISTENT DESIGN LANGUAGE)
========================================================= */

.section {
    padding: 60px 20px;
    text-align: center;
}

.section h2 {
    font-size: 1.8rem;
    color: #5D0011;
    margin-bottom: 30px;
}

/* Alternating background for readability */
.section.dark {
    background: #f6f6f6;
}

/* =========================================================
   HERO SLIDER
========================================================= */

.hero {
    width: 100%;
    height: 70vh;
    position: relative;
    overflow: hidden;
}

.hero-slider {
    width: 100%;
    height: 100%;
}

.hero-slide {
    display: none;
    width: 100%;
    height: 100%;
    position: relative;
}

.hero-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Overlay text on hero */
.hero-overlay {
    position: absolute;
    bottom: 25px;
    left: 25px;
    background: rgba(0,0,0,0.45);
    color: #fff;
    padding: 15px 18px;
    border-radius: 10px;
}

.hero-overlay h1 {
    margin: 0;
    font-size: 1.5rem;
}

/* =========================================================
   ALERT BAR (URGENT INFO)
========================================================= */

.alert-bar {
    background: #c00000;
    color: white;
    padding: 12px;
    font-weight: bold;
    white-space: nowrap;
    overflow: hidden;
}

/* =========================================================
   CARD SYSTEM (UNIFIED UI COMPONENT)
========================================================= */

.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    text-align: left;
    transition: 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-4px);
}

/* =========================================================
   IMAGES INSIDE CARDS
========================================================= */

.card img {
    width: 100%;
    border-radius: 10px;
    margin-top: 10px;
}

/* =========================================================
   VIDEO GRID (HOME VIDEOS)
========================================================= */

.video-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.video-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

.video-card video {
    width: 100%;
    height: 220px;
    object-fit: cover;
    background: black;
}

.video-title {
    padding: 12px;
    font-weight: bold;
    color: #5D0011;
}

/* =========================================================
   RESPONSIVE VIDEO GRID
========================================================= */

@media(max-width:1100px){
    .video-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media(max-width:768px){
    .video-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .video-card video {
        height: 180px;
    }
}

@media(max-width:480px){
    .video-card video {
        height: 150px;
    }
}

/* =========================
   SCROLL DOWN ARROW
========================= */

.scroll-down {
    position: absolute;
    bottom: 25px;
    left: 50%;
    transform: translateX(-50%);
    cursor: pointer;
    z-index: 10;
}

/* arrow shape */
.scroll-down .arrow {
    width: 28px;
    height: 28px;
    border-left: 3px solid white;
    border-bottom: 3px solid white;
    transform: rotate(-45deg);
    animation: bounce 1.5s infinite;
    opacity: 0.9;
}

/* smooth bounce effect */
@keyframes bounce {
    0%, 100% {
        transform: rotate(-45deg) translate(0, 0);
    }
    50% {
        transform: rotate(-45deg) translate(-5px, 5px);
    }
}

/* optional fade-out when scrolling */
.scroll-hide {
    opacity: 0;
    transition: 0.4s ease;
}

.pagination {
    margin-top: 20px;
    text-align: center;
}

.pagination a {
    display: inline-block;
    padding: 8px 12px;
    margin: 3px;
    border-radius: 6px;
    background: #eee;
    text-decoration: none;
    color: #333;
}

.pagination a.active {
    background: #5D0011;
    color: white;
}

/* =========================
   LINKS GRID MODERN UI
========================= */

.links-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
}

/* CARD AS LINK */
.link-card {
    display: block;
    text-decoration: none;
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: all 0.25s ease;
    color: inherit;
}

/* HOVER EFFECT */
.link-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}

/* IMAGE SECTION */
.link-image img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    display: block;
}

/* CONTENT AREA */
.link-content {
    padding: 15px 18px;
    text-align: left;
}

.link-content h3 {
    margin: 0 0 8px;
    color: #5D0011;
    font-size: 1.1rem;
}

/* DESCRIPTION */
.link-content p {
    font-size: 0.95rem;
    color: #444;
    line-height: 1.4;
}

/* CTA TEXT */
.open-link {
    display: inline-block;
    margin-top: 10px;
    font-weight: bold;
    color: #D4AF37;
    font-size: 0.9rem;
}


/* =========================================================
   SACRAMENTS SECTION (SPECIAL DESIGN)
   - Distinct styling for sacraments content
   - Emphasize importance with unique card design
========================================================= */

.sacrament-section {
    background: #f8f6f4;
}

/* grid tuned for readability */
.sacrament-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 18px;
}

/* card redesign */
.sacrament-card {
    background: #fff;
    border-left: 5px solid #5D0011;
    padding: 18px 20px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    transition: 0.2s ease;
}

.sacrament-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

/* title styling */
.sacrament-title {
    font-size: 1.1rem;
    font-weight: bold;
    color: #5D0011;
    margin-bottom: 10px;
}

/* text styling */
.sacrament-text {
    font-size: 0.95rem;
    line-height: 1.6;
    color: #333;
}

/* =========================================================
   MASS SECTION (SPECIAL DESIGN)
   - Distinct styling for mass content
   - Emphasize importance with unique card design
========================================================= */
.mass-section {
    background: #f9f7f5;
}

/* GRID */
.mass-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 18px;
}

/* CARD */
.mass-card {
    background: #fff;
    border-left: 5px solid #D4AF37; /* gold church accent */
    padding: 18px 20px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    transition: 0.2s ease;
}

.mass-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

/* TITLE */
.mass-title {
    font-size: 1.05rem;
    font-weight: bold;
    color: #5D0011;
    margin-bottom: 10px;
}

/* BODY TEXT */
.mass-body {
    font-size: 0.95rem;
    line-height: 1.6;
    color: #333;
}

/* PAGINATION */
.pagination {
    margin-top: 25px;
    text-align: center;
}

.pagination a {
    display: inline-block;
    padding: 8px 12px;
    margin: 3px;
    border-radius: 6px;
    background: #eee;
    text-decoration: none;
    color: #333;
    transition: 0.2s ease;
}

.pagination a:hover {
    background: #5D0011;
    color: white;
}

.pagination a.active {
    background: #5D0011;
    color: white;
}

/* =========================================================
   ALERT BAR (URGENT MESSAGES)
   - Scrolling marquee style for multiple alerts
   - Pause on hover for readability
========================================================= */
.alert-bar {
    background: #c00000;
    color: white;
    padding: 10px 0;
    overflow: hidden;
    position: relative;
}

/* scrolling container */
.alert-track {
    display: flex;
    gap: 40px;
    white-space: nowrap;
    animation: scrollAlerts 20s linear infinite;
}

/* individual alert */
.alert-item {
    display: inline-block;
    font-weight: bold;
    padding: 6px 12px;
    background: rgba(255,255,255,0.15);
    border-radius: 20px;
}

/* smooth scrolling effect */
@keyframes scrollAlerts {
    0% {
        transform: translateX(100%);
    }
    100% {
        transform: translateX(-100%);
    }
}

/* pause on hover (nice UX upgrade) */
.alert-bar:hover .alert-track {
    animation-play-state: paused;
}

</style>

<main>

<!-- =========================================================
     HERO SECTION
========================================================= -->
<section class="hero">
    <div class="hero-slider">

        <?php while($row = $hero->fetch_assoc()): ?>
            <?php if($row['file']): ?>
                <div class="hero-slide">
                    <img src="admin/uploads/home_hero/<?php echo $row['file']; ?>">

                    <!-- Overlay branding -->
                    <div class="hero-overlay">
                        <h1>St. John Catholic Church</h1>
                        <p>Erankau – Diocese of Ngong</p>
                    </div>
                </div>
            <?php endif; ?>
        <?php endwhile; ?>

        <!-- Scroll Down Indicator -->
        <div class="scroll-down" onclick="scrollToContent()">
            <div class="arrow"></div>
        </div>

    </div>
</section>

<!-- =========================================================
     ALERT SECTION (URGENT MESSAGES)
========================================================= -->
<?php if($alerts->num_rows > 0): ?>
<div class="alert-bar">

    <div class="alert-track">

        <?php while($a = $alerts->fetch_assoc()): ?>

            <span class="alert-item">
                🚨 <?= htmlspecialchars($a['title']) ?>
            </span>

        <?php endwhile; ?>

    </div>

</div>
<?php endif; ?>

<!-- =========================================================
     MASS 
========================================================= -->
<section class="section mass-section">
    <h2>⛪ Mass </h2>

    <div class="mass-grid">

        <?php while($m = $mass->fetch_assoc()): ?>

            <?php
                $title = $m['title'];
                $desc  = $m['description'];

                // Default values (fallback for old records)
                $day = $time = $type = $location = "";

                /*
                 * NEW FORMAT PARSING
                 * Expected format stored in DB:
                 * Day: Sunday | Time: 8:00 AM | Type: Youth Mass | Location: Main Church
                */
                if (strpos($desc, 'Day:') !== false) {

                    preg_match('/Day:\s*(.*?)\s*\|/', $desc, $d1);
                    preg_match('/Time:\s*(.*?)\s*\|/', $desc, $d2);
                    preg_match('/Type:\s*(.*?)\s*\|/', $desc, $d3);
                    preg_match('/Location:\s*(.*)/', $desc, $d4);

                    $day = $d1[1] ?? '';
                    $time = $d2[1] ?? '';
                    $type = $d3[1] ?? '';
                    $location = $d4[1] ?? '';
                }
            ?>

            <div class="mass-card">

                <div class="mass-title">
                    ⛪ <?= htmlspecialchars($title) ?>
                </div>

                <div class="mass-body">

                    <?php if ($day || $time || $type || $location): ?>

                        <div style="display:flex; flex-direction:column; gap:10px; margin-top:10px;">

                            <?php if ($day): ?>
                                <div style="display:flex; align-items:center; gap:8px; padding:8px 12px; background:#f6f6f6; border-radius:10px;">
                                    <span style="font-size:14px;"></span>
                                    <strong style="color:#5D0011; min-width:60px;">Day:</strong>
                                    <span style="color:#333;"><?= htmlspecialchars($day) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($time): ?>
                                <div style="display:flex; align-items:center; gap:8px; padding:8px 12px; background:#f6f6f6; border-radius:10px;">
                                    <span style="font-size:14px;"></span>
                                    <strong style="color:#5D0011; min-width:60px;">Time:</strong>
                                    <span style="color:#333;"><?= htmlspecialchars($time) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($type): ?>
                                <div style="display:flex; align-items:center; gap:8px; padding:8px 12px; background:#f6f6f6; border-radius:10px;">
                                    <span style="font-size:14px;"></span>
                                    <strong style="color:#5D0011; min-width:60px;">Type:</strong>
                                    <span style="color:#333;"><?= htmlspecialchars($type) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($location): ?>
                                <div style="display:flex; align-items:center; gap:8px; padding:8px 12px; background:#f6f6f6; border-radius:10px;">
                                    <span style="font-size:14px;"> </span>
                                    <strong style="color:#5D0011; min-width:60px;">Location:</strong>
                                    <span style="color:#333;"><?= htmlspecialchars($location) ?></span>
                                </div>
                            <?php endif; ?>

                        </div>

                    <?php else: ?>

                        <!-- OLD FORMAT FALLBACK -->
                        <div style="margin-top:10px; color:#333; line-height:1.6;">
                            <?= nl2br(htmlspecialchars($desc)) ?>
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

    <!-- PAGINATION -->
    <div class="pagination">
        <?php for ($i = 1; $i <= ceil($massTotal / $limit); $i++): ?>
            <a href="?mass_page=<?= $i ?>" class="<?= $i == $massPage ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

</section>

<!-- =========================================================
     VIDEOS SECTION
========================================================= -->
<section class="section dark">
    <h2>🎥 Church Videos</h2>

    <div class="video-grid">

        <?php while($v = $videos->fetch_assoc()): ?>

            <?php
                $videoPath = "admin/uploads/home_videos/" . $v['file'];
            ?>

            <div class="video-card">

                <video muted loop playsinline preload="metadata" controls>
                    <source src="<?= htmlspecialchars($videoPath) ?>" type="video/mp4">
                    Your browser does not support video playback.
                </video>

                <div class="video-title">
                    <?= htmlspecialchars($v['title']) ?>
                </div>

            </div>

        <?php endwhile; ?>

    </div>
</section>


<!-- =========================================================
     LINKS 
========================================================= -->
<section class="section">
    <h2>🔗 Updates & Links</h2>

    <div class="card-grid links-grid">

        <?php while($l = $links->fetch_assoc()): ?>

            <?php
                $title = htmlspecialchars($l['title']);
                $desc  = htmlspecialchars($l['description']);

                // URL handling (NOT displayed anywhere)
                $url = trim($l['caption']); // (your DB uses caption as URL)

                if (!empty($url) && !preg_match("~^(https?://)~i", $url)) {
                    $url = "https://" . $url;
                }

                if (empty($url)) {
                    $url = "#";
                }

                // image
                $img = !empty($l['file']) 
                    ? "admin/uploads/home_links/" . $l['file'] 
                    : null;
            ?>

            <!-- CLICKABLE CARD (URL HIDDEN INSIDE HREF ONLY) -->
            <a href="<?= htmlspecialchars($url) ?>" target="_blank" class="link-card">

                <?php if ($img): ?>
                    <div class="link-image">
                        <img src="<?= htmlspecialchars($img) ?>" alt="<?= $title ?>">
                    </div>
                <?php endif; ?>

                <div class="link-content">

                    <h3><?= $title ?></h3>

                    <!-- DESCRIPTION ONLY (NO URL EVER SHOWN) -->
                    <?php if (!empty($desc)): ?>
                        <p><?= $desc ?></p>
                    <?php endif; ?>

                    <span class="open-link">
                        Open link →
                    </span>

                </div>

            </a>

        <?php endwhile; ?>

    </div>
</section>

<!-- =========================================================
     SACRAMENTS
========================================================= -->
<section class="section sacrament-section">
    <h2>✝ Sacraments</h2>

    <div class="sacrament-grid">

        <?php while($s = $sacraments->fetch_assoc()): ?>

            <?php
                $title = $s['title'];
                $desc  = $s['description'];

                // Default values (old format safe fallback)
                $type = $date = $location = $content = "";

                /*
                 * NEW FORMAT EXPECTED:
                 * Type: Baptism | Date: 2026-01-01 | Location: Main Church
                 *
                 * Content is stored after structure OR inline below
                */

                if (strpos($desc, 'Type:') !== false) {

                    preg_match('/Type:\s*(.*?)\s*\|/', $desc, $t1);
                    preg_match('/Date:\s*(.*?)\s*\|/', $desc, $t2);
                    preg_match('/Location:\s*(.*?)\s*\n/', $desc, $t3);

                    $type = $t1[1] ?? '';
                    $date = $t2[1] ?? '';
                    $location = $t3[1] ?? '';

                    // Everything after first line becomes content (if exists)
                    $parts = explode("\n", $desc, 2);
                    $content = $parts[1] ?? '';
                }
            ?>

            <div class="sacrament-card">

                <div class="sacrament-title">
                    ✝ <?= htmlspecialchars($title) ?>
                </div>

                <div class="sacrament-text">

                    <?php if ($type || $date || $location || $content): ?>

                        <div style="display:flex; flex-direction:column; gap:10px; margin-top:10px;">

                            <!-- META GRID -->
                            <?php if ($type || $date || $location): ?>
                                <div style="display:flex; flex-direction:column; gap:8px;">

                                    <?php if ($type): ?>
                                        <div style="display:flex; align-items:center; gap:10px; padding:8px 12px; background:#f6f6f6; border-radius:10px;">
                                            <span>🕊</span>
                                            <strong style="color:#5D0011; min-width:55px;">Type:</strong>
                                            <span style="color:#333;"><?= htmlspecialchars($type) ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($date): ?>
                                        <div style="display:flex; align-items:center; gap:10px; padding:8px 12px; background:#f6f6f6; border-radius:10px;">
                                            <span>📅</span>
                                            <strong style="color:#5D0011; min-width:55px;">Date:</strong>
                                            <span style="color:#333;"><?= htmlspecialchars($date) ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($location): ?>
                                        <div style="display:flex; align-items:center; gap:10px; padding:8px 12px; background:#f6f6f6; border-radius:10px;">
                                            <span>📍</span>
                                            <strong style="color:#5D0011; min-width:55px;">Location:</strong>
                                            <span style="color:#333;"><?= htmlspecialchars($location) ?></span>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            <?php endif; ?>

                            <!-- CONTENT BLOCK -->
                            <?php if ($content): ?>
                                <div style="
                                    margin-top:6px;
                                    padding:12px 14px;
                                    background:#fff;
                                    border-left:4px solid #D4AF37;
                                    border-radius:10px;
                                    color:#333;
                                    line-height:1.6;
                                    font-size:0.95rem;
                                ">
                                    <?= nl2br(htmlspecialchars($content)) ?>
                                </div>
                            <?php endif; ?>

                        </div>

                    <?php else: ?>

                        <!-- OLD FORMAT FALLBACK -->
                        <div style="margin-top:10px; color:#333; line-height:1.6;">
                            <?= nl2br(htmlspecialchars($desc)) ?>
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        <?php endwhile; ?>

    </div>
</section>

</main>

<script>
/* =========================================================
   HERO SLIDER LOGIC
========================================================= */

const slides = document.querySelectorAll(".hero-slide");
let index = 0;

function showSlide(i) {
    slides.forEach((s, idx) => {
        s.style.display = (idx === i) ? "block" : "none";
    });
}

if (slides.length > 0) {
    showSlide(index);

    setInterval(() => {
        index = (index + 1) % slides.length;
        showSlide(index);
    }, 5000);
}

// Scroll down function for the arrow
function scrollToContent() {
    window.scrollTo({
        top: document.querySelector(".hero").offsetHeight,
        behavior: "smooth"
    });
}

window.addEventListener("scroll", function () {
    const arrow = document.querySelector(".scroll-down");

    if (window.scrollY > 50) {
        arrow.classList.add("scroll-hide");
    } else {
        arrow.classList.remove("scroll-hide");
    }
});
</script>


<?php include 'includes/footer.php'; ?>