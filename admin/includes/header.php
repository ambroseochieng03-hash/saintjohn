<header class="admin-header">

    <div class="header-left">
        <img src="../assets/images/logo.jpeg" alt="Logo">
        <h2>St. John Admin Panel</h2>
    </div>

    <div class="header-right">
        Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?> 
    </div>
<button class="menu-toggle" onclick="toggleSidebar()">☰</button>
</header>