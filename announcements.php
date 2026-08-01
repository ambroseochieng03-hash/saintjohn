<?php
include 'includes/header.php';
include 'includes/db.php';

/* =========================
   FETCH ANNOUNCEMENTS
========================= */
$stmt = $conn->prepare("
    SELECT * 
    FROM pages_content 
    WHERE page_name = 'announcements'
    ORDER BY
        CASE status
            WHEN 'URGENT' THEN 1
            WHEN 'NEW' THEN 2
            ELSE 3
        END,
        created_at DESC
");

$stmt->execute();
$result = $stmt->get_result();
?>

<style>
body {
    background: #FDF5E6;
    font-family: 'Poppins', sans-serif;
}

/* PAGE TITLE */
.page-title {
    text-align: center;
    color: #5D0011;
    margin: 25px 0;
    font-size: 2.2rem;
}

/* GRID LAYOUT */
.cards-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    padding: 20px;
}

/* CARD */
.announcement-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 6px 14px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease;
}

.announcement-card:hover {
    transform: translateY(-5px);
}

/* IMAGE */
.card-image {
    width: 100%;
    height: 240px;
    object-fit: cover;
    display: block;
}

/* BODY */
.card-body {
    padding: 18px;
}

.card-body h3 {
    margin-top: 0;
    color: #5D0011;
    font-size: 1.3rem;
    line-height: 1.4;
}

.card-body p {
    color: #333;
    line-height: 1.6;
    margin-bottom: 12px;
}

/* BADGES */
.badge {
    display: inline-block;
    padding: 5px 10px;
    font-size: 0.75rem;
    color: white;
    border-radius: 6px;
    font-weight: bold;
    margin-right: 8px;
}

.badge.new {
    background: blue;
    animation: blink 1s infinite;
}

.badge.urgent {
    background: red;
    animation: blink 1s infinite;
}

@keyframes blink {
    50% { opacity: 0; }
}

@keyframes pulse {
    50% { transform: scale(1.08); }
}

/* DATE */
.post-date {
    display: block;
    margin-top: 8px;
    color: #777;
    font-size: 0.85rem;
}

/* FILE LINK */
.file-link {
    display: inline-block;
    margin-top: 12px;
    color: #5D0011;
    font-weight: bold;
    text-decoration: none;
}

.file-link:hover {
    text-decoration: underline;
}

/* EMPTY STATE */
.no-content {
    text-align: center;
    font-size: 1.1rem;
    color: #555;
    margin: 50px 0;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .cards-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .cards-grid {
        grid-template-columns: 1fr;
        padding: 15px;
    }

    .page-title {
        font-size: 1.8rem;
    }

    .card-image {
        height: 220px;
    }
}
</style>

<main class="page-container">

    <h2 class="page-title">Announcements</h2>

    <?php if ($result->num_rows > 0): ?>

        <div class="cards-grid">

            <?php while ($row = $result->fetch_assoc()): ?>

                <?php
                    $file_path = !empty($row['file'])
                        ? "admin/uploads/announcements/" . htmlspecialchars($row['file'])
                        : '';

                    $is_image = ($row['file_type'] === 'image');
                    $has_file = !empty($row['file']);
                ?>

                <div class="announcement-card">

                    <!-- IMAGE -->
                    <?php if ($is_image && $has_file): ?>
                        <a href="<?php echo $file_path; ?>" target="_blank">
                            <img 
                                src="<?php echo $file_path; ?>" 
                                class="card-image" 
                                alt="Announcement Image"
                            >
                        </a>
                    <?php endif; ?>

                    <!-- BODY -->
                    <div class="card-body">

                        <h3>
                            <?php echo htmlspecialchars($row['title']); ?>

                            <?php if ($row['status'] === 'NEW'): ?>
                                <span class="badge new">NEW</span>
                            <?php elseif ($row['status'] === 'URGENT'): ?>
                                <span class="badge urgent">URGENT</span>
                            <?php endif; ?>
                        </h3>

                        <?php if (!empty($row['description'])): ?>
                            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                        <?php endif; ?>

                        <!-- NON-IMAGE FILE -->
                        <?php if ($has_file && !$is_image): ?>

                            <?php
                                $documentLabel = !empty($row['caption'])
                                    ? $row['caption']
                                    : $row['title'];
                            ?>

                            <a href="<?php echo $file_path; ?>"
                            target="_blank"
                            class="file-link">

                                📄 <?php echo htmlspecialchars($documentLabel); ?>

                            </a>

                        <?php endif; ?>

                        <!-- DATE -->
                        <span class="post-date">
                            Posted on <?php echo date("M d, Y", strtotime($row['created_at'])); ?>
                        </span>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <p class="no-content">No announcements available yet.</p>

    <?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>