<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<?php
$page_name = 'projects';

$stmt = $conn->prepare("
    SELECT * FROM pages_content
    WHERE page_name=?
    ORDER BY
        CASE status
            WHEN 'URGENT' THEN 1
            WHEN 'NEW' THEN 2
            ELSE 3
        END,
        created_at DESC
");
$stmt->bind_param("s", $page_name);
$stmt->execute();
$result = $stmt->get_result();

$images = [];
$text_posts = [];
$file_posts = [];

while($row = $result->fetch_assoc()) {

    if ($row['file_type'] === 'image' && !empty($row['file'])) {
        $images[] = $row;
    } elseif (!empty($row['file'])) {
        $file_posts[] = $row;
    } else {
        $text_posts[] = $row;
    }
}

/* Merge text + files for cards */
$all_cards = array_merge($text_posts, $file_posts);

/* Top featured cards */
$featured_cards = array_slice($all_cards, 0, 3);

/* Remaining cards */
$remaining_cards = array_slice($all_cards, 3);
?>

<style>
body {
    background: #FDF5E6;
    font-family: 'Poppins', sans-serif;
}

.page-title {
    text-align: center;
    color: #5D0011;
    margin: 25px 0;
    font-size: 2rem;
}

/* TOP SECTION */
.top-layout {
    display: flex;
    gap: 25px;
    padding: 20px;
    flex-wrap: wrap;
}

/* IMAGE SECTION */
.image-section {
    flex: 1;
    min-width: 320px;
}

.slider-container {
    position: relative;
    width: 100%;
    height: 420px;
    overflow: hidden;
    border-radius: 14px;
    background: #ddd;
}

.slide {
    display: none;
    width: 100%;
    height: 100%;
}

.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.caption {
    text-align: center;
    padding: 8px;
    font-size: 0.95rem;
    color: #333;
    background: white;
}

/* FEATURED CARDS */
.featured-section {
    flex: 1;
    min-width: 320px;
}

.card {
    background: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 14px;
    box-shadow: 0 5px 12px rgba(0,0,0,0.08);
    border-left: 5px solid #5D0011;
}

.card h3 {
    margin-top: 0;
    color: #5D0011;
    font-size: 1.3rem;
}

.card p {
    line-height: 1.6;
    color: #333;
}

.card a {
    display: inline-block;
    margin-top: 10px;
    color: #5D0011;
    font-weight: bold;
    text-decoration: none;
}

/* BADGES */
.badge {
    display: inline-block;
    padding: 4px 8px;
    margin-left: 8px;
    color: white;
    font-size: 0.75rem;
    border-radius: 5px;
}

.new {
    background: blue;
    animation: blink 1s infinite;
}

.urgent {
    background: red;
    animation: pulse 1s infinite;
}

@keyframes blink {
    50% { opacity: 0; }
}

@keyframes pulse {
    50% { transform: scale(1.1); }
}

/* LOWER SECTION */
.lower-section {
    padding: 20px;
}

/* MOBILE */
@media (max-width: 768px) {

    .top-layout {
        flex-direction: column;
    }

    .slider-container {
        height: 280px;
    }

    .card {
        padding: 18px;
    }

    .page-title {
        font-size: 1.6rem;
    }
}
</style>

<main>

<h2 class="page-title">Church Projects</h2>

<!-- TOP LAYOUT -->
<div class="top-layout">

    <!-- IMAGE SLIDER -->
    <?php if(count($images) > 0): ?>
        <div class="image-section">
            <div class="slider-container">

                <?php foreach($images as $img): ?>
                    <div class="slide">
                        <img src="admin/uploads/<?php echo $page_name; ?>/<?php echo htmlspecialchars($img['file']); ?>" alt="">
                    </div>
                <?php endforeach; ?>

            </div>

            <?php if(!empty($images[0]['caption'])): ?>
                <div class="caption" id="slider-caption">
                    <?php echo htmlspecialchars($images[0]['caption']); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- FEATURED CARDS -->
    <div class="featured-section">

        <?php foreach($featured_cards as $post): ?>
            <div class="card">

                <h3>
                    <?php echo htmlspecialchars($post['title']); ?>

                    <?php if($post['status'] === 'NEW'): ?>
                        <span class="badge new">NEW</span>
                    <?php elseif($post['status'] === 'URGENT'): ?>
                        <span class="badge urgent">URGENT</span>
                    <?php endif; ?>
                </h3>

                <?php if(!empty($post['description'])): ?>
                    <p><?php echo nl2br(htmlspecialchars($post['description'])); ?></p>
                <?php endif; ?>

                <?php if(!empty($post['file']) && $post['file_type'] !== 'image'): ?>

                    <?php
                        $documentLabel = !empty($post['caption'])
                            ? $post['caption']
                            : $post['title'];
                    ?>

                    <a href="admin/uploads/<?php echo $page_name; ?>/<?php echo htmlspecialchars($post['file']); ?>"
                    target="_blank">

                        📄 <?php echo htmlspecialchars($documentLabel); ?>

                    </a>

                <?php endif; ?>

            </div>
        <?php endforeach; ?>

    </div>

</div>

<!-- LOWER FULL WIDTH -->
<div class="lower-section">

    <?php foreach($remaining_cards as $post): ?>
        <div class="card">

            <h3>
                <?php echo htmlspecialchars($post['title']); ?>

                <?php if($post['status'] === 'NEW'): ?>
                    <span class="badge new">NEW</span>
                <?php elseif($post['status'] === 'URGENT'): ?>
                    <span class="badge urgent">URGENT</span>
                <?php endif; ?>
            </h3>

            <?php if(!empty($post['description'])): ?>
                <p><?php echo nl2br(htmlspecialchars($post['description'])); ?></p>
            <?php endif; ?>

            <?php if(!empty($post['file']) && $post['file_type'] !== 'image'): ?>

                <?php
                    $documentLabel = !empty($post['caption'])
                        ? $post['caption']
                        : $post['title'];
                ?>

                <a href="admin/uploads/<?php echo $page_name; ?>/<?php echo htmlspecialchars($post['file']); ?>"
                target="_blank"
                class="file-link">

                    📄 <?php echo htmlspecialchars($documentLabel); ?>

                </a>

            <?php endif; ?>

        </div>
    <?php endforeach; ?>

</div>

</main>

<script>
const slides = document.querySelectorAll('.slide');
const captions = <?php echo json_encode(array_column($images, 'caption')); ?>;

let currentSlide = 0;

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.style.display = (i === index) ? 'block' : 'none';
    });

    const captionBox = document.getElementById("slider-caption");
    if (captionBox && captions[index]) {
        captionBox.textContent = captions[index];
    }
}

if (slides.length > 0) {
    showSlide(currentSlide);

    setInterval(() => {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }, 3500);
}
</script>

<?php include 'includes/footer.php'; ?>