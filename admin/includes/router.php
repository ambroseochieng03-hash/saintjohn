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

    default:
        include __DIR__ . '/../pages/content_page.php';
        break;
}
?>