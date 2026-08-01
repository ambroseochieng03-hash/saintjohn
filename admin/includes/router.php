<?php

switch ($page) {

    case 'dashboard':
        include __DIR__ . '/../pages/dashboard_home.php';
        break;

    case 'chat':
        include __DIR__ . '/../pages/chat.php';
        break;

    case 'profile':
        include __DIR__ . '/../pages/profile.php';
        break;  
    
    case 'youth_store':
        include __DIR__ . '/../pages/youth_store.php';
        break;
        
    case 'home_manager':
        include __DIR__ . '/../pages/home_manager.php';
        break;    

    default:
        include __DIR__ . '/../pages/content_page.php';
        break;

    case 'home_manager':
        include __DIR__ . '/../pages/home/home_manager.php';
        break;

    case 'home_hero':
        include __DIR__ . '/../pages/home/slider.php';
        break;

    case 'home_videos':
        include __DIR__ . '/../pages/home/videos.php';
        break;

    case 'home_links':
        include __DIR__ . '/../pages/home/links.php';
        break;

    case 'home_alerts':
        include __DIR__ . '/../pages/home/alerts.php';
        break;

    case 'mass':
        include __DIR__ . '/../pages/home/mass.php';
        break;

    case 'sacraments':
        include __DIR__ . '/../pages/home/sacraments.php';
        break;    
}
?>