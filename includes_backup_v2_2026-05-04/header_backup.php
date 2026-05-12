

<?php
include __DIR__ . '/db.php';

// Fetch badge data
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

while($row = $result->fetch_assoc()){
    $badges[$row['page_name']] = $row['status'];
}

// Badge function
function showBadge($page, $badges){
    if(isset($badges[$page])){
        if($badges[$page] === 'URGENT'){
            return '<span class="badge urgent">URGENT</span>';
        }
        if($badges[$page] === 'NEW'){
            return '<span class="badge new">NEW</span>';
        }
    }
    return '';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ST. JOHN THE EVANGELIST CATHOLIC CHURCH ERANKAU – DIOCESE OF NGONG</title>
    <meta name="description" content="Official website of St. John The Evangelist Catholic Church – Erankau. Mass schedules, announcements, youth programs, and more.">
    <meta name="keywords" content="St John The Evangelist Catholic Church, Erankau, Catholic, Mass, Youth Ministry, PMC, Choir">
    <meta name="author" content="Ambrose Ochieng">
    
    <!-- CSS -->
    <link rel="stylesheet" href="/saintjohn/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
    <div class="header-content">
        <div class="logo-wrapper">
            <img src="assets/images/logo.jpeg" alt="St. John Logo" class="church-logo">
            <div class="title-text">
                <h1>ST. JOHN THE EVANGELIST CATHOLIC CHURCH ERANKAU</h1>
                <p class="diocese">Diocese of Ngong</p>
            </div>
        </div>

        <nav id="main-nav">
            <ul class="main-menu">
                <li><a href="index.php">Home</a></li>

                <li><a href="announcements.php">Announcements <?= showBadge('announcements', $badges) ?></a></li>

                <li><a href="youth.php">Youth <?= showBadge('youth', $badges) ?></a></li>

                <li><a href="choir.php">Choir <?= showBadge('choir', $badges) ?></a></li>

                <li class="dropdown">
                    <a href="#">More ▼</a>
                    <ul class="dropdown-menu">
                        <li><a href="projects.php">Projects <?= showBadge('projects', $badges) ?></a></li>

                        <li><a href="pmc.php">PMC <?= showBadge('pmc', $badges) ?></a></li>

                        <li><a href="education.php">Education <?= showBadge('education', $badges) ?></a></li>

                        <li><a href="outstations.php">Outstations <?= showBadge('outstations', $badges) ?></a></li>

                        <li><a href="contact.php">Contacts <?= showBadge('contact', $badges) ?></a></li>
                        
                        <li><a href="about.php">About Us <?= showBadge('about', $badges) ?></a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</header>