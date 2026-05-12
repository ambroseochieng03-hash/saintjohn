<?php
include '../includes/db.php';

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM posts WHERE id=$id");
    echo "<p style='color:green;'>Post deleted!</p>";
}

// FETCH POSTS
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

<div class="card">
    <h2>Manage Posts</h2>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Title</th>
            <th>Page</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['title'] ?></td>
            <td><?= $row['page_slug'] ?></td>
            <td>
                <a href="?page=manage_posts&delete=<?= $row['id'] ?>" onclick="return confirm('Delete this post?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>









<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
/* =========================================
   YOUTH STORE ADMIN PANEL
   -----------------------------------------
   - Manage products
   - Toggle availability
   - Delete products
   - Add new items
========================================= */

include __DIR__ . '/../../includes/db.php';
include __DIR__ . '/../includes/auth.php';

/* =========================================
   HANDLE PRODUCT ADD
========================================= */
if (isset($_POST['add_product'])) {

    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    $description = $_POST['description'];
    $price = $_POST['price'];
    $discount_price = $_POST['discount_price'] ?: 0;

    $stock = $_POST['stock'] ?? 0;
    $seller_name = $_POST['seller_name'] ?? '';
    $seller_contact = $_POST['seller_contact'] ?? '';

    /* -------------------------
       IMAGE UPLOAD
    ------------------------- */
    $image = null; // ALWAYS DEFINE FIRST

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        $upload_dir = __DIR__ . '/../uploads/youth_store/';

        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $image = time() . "_" . basename($_FILES['image']['name']);
        $tmp = $_FILES['image']['tmp_name'];

        if (!move_uploaded_file($tmp, $upload_dir . $image)) {
            die("Upload failed");
        }
    }

    move_uploaded_file($tmp, $upload_dir . $image);

    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    /* -------------------------
       INSERT PRODUCT
    ------------------------- */
    $stmt = $conn->prepare("
    INSERT INTO youth_products
    (category_id, name, slug, description, price, discount_price, image, stock, seller_name, seller_contact)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stock = $stock ?? 0;
    $seller_name = $seller_name ?? '';
    $seller_contact = $seller_contact ?? '';

    $stmt->bind_param(
        "isssddsiss",
        $category_id,
        $name,
        $slug,
        $description,
        $price,
        $discount_price,
        $image,
        $stock,
        $seller_name,
        $seller_contact
    );

    $stmt->execute();
    header("Location: dashboard.php?page=youth_store&success=1");
    exit();
}

/* =========================================
   DELETE PRODUCT
========================================= */


/* =========================================
   TOGGLE STATUS (ACTIVE / INACTIVE)
========================================= */
if (isset($_GET['toggle'])) {

    $id = (int) $_GET['toggle'];

    $stmt = $conn->prepare("
        UPDATE youth_products
        SET is_active = NOT is_active
        WHERE id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: dashboard.php?page=youth_store");
    exit();
}

/* =========================================
   FETCH PRODUCTS
========================================= */
$products = $conn->query("
    SELECT p.*, c.name AS category_name
    FROM youth_products p
    LEFT JOIN youth_categories c ON c.id = p.category_id
    ORDER BY p.created_at DESC
");

/* =========================================
   FETCH CATEGORIES (SAFE + RELIABLE)
========================================= */

$categories = [];

$result = $conn->query("
    SELECT id, name
    FROM youth_categories
    WHERE is_active = 1
    ORDER BY name ASC
");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>

<?php

/* =========================
   DELETE PRODUCT
========================= */

if (isset($_GET['delete'])) {

    $delete_id = (int) $_GET['delete'];

    /* DELETE PRODUCT IMAGE FIRST */
    $img_stmt = $conn->prepare("
        SELECT image FROM youth_products WHERE id=?
    ");

    $img_stmt->bind_param("i", $delete_id);
    $img_stmt->execute();

    $img_result = $img_stmt->get_result();

    if ($img = $img_result->fetch_assoc()) {

        $image_path = __DIR__ . '/../uploads/youth_store/' . $img['image'];

        if (!empty($img['image']) && file_exists($image_path)) {
            unlink($image_path);
        }
    }

    /* DELETE PRODUCT */
    $stmt = $conn->prepare("
        DELETE FROM youth_products WHERE id=?
    ");

    $stmt->bind_param("i", $delete_id);
    $stmt->execute();

    header("Location: dashboard.php?page=youth_store");
    exit();
}
?>

<!-- ================================
     STYLES
================================ -->
<style>
body {
    font-family: Arial;
    background: #f4f4f4;
}

.container {
    padding: 20px;
}

/* FORM */
.form-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

input, textarea, select {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
}

button {
    padding: 10px;
    background: #5D0011;
    color: white;
    border: none;
    cursor: pointer;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

/* CARD */
.card {
    background: white;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

/* BUTTONS */
.actions a {
    display: inline-block;
    margin: 5px 3px;
    padding: 5px 8px;
    text-decoration: none;
    font-size: 12px;
    border-radius: 5px;
}

.delete {
    background: red;
    color: white;
}

.toggle {
    background: orange;
    color: white;
}

.active {
    background: green;
    color: white;
}
</style>

<div class="container">

<!-- =========================================
     ADD PRODUCT FORM
========================================= -->
<div class="form-box">

    <h2>Add Youth Product</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="name" placeholder="Product Name" required>

        <select name="category_id" required>
            <option value="">Select Category</option>

            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>">
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <input type="number" name="price" placeholder="Price (KSh)" required>

        <input type="number" name="discount_price" placeholder="Discount Price (optional)">

        <textarea name="description" placeholder="Description"></textarea>

        <input type="file" name="image" required>

        <button type="submit" name="add_product">Add Product</button>

    </form>

</div>

<!-- =========================================
     PRODUCT LIST
========================================= -->
<div class="grid">

<?php while($p = $products->fetch_assoc()): ?>

<div class="card">

    <!-- IMAGE -->
    <img src="/saintjohn/admin/uploads/youth_store/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">

    <!-- NAME -->
    <h3><?= htmlspecialchars($p['name']) ?></h3>

    <!-- CATEGORY -->
    <small><?= htmlspecialchars($p['category_name']) ?></small>

    <!-- PRICES -->
    <p>
        <del>KSh <?= $p['price'] ?></del><br>
        <b>KSh <?= $p['discount_price'] ?? $p['price'] ?></b>
    </p>

    <!-- STATUS -->
    <p>
        Status:
        <?= $p['is_active'] ? '<span class="active">Active</span>' : '<span style="color:red">Inactive</span>' ?>
    </p>

    <!-- ACTIONS -->
    <div class="actions">

        <a class="toggle" href="?page=youth_store&toggle=<?= $p['id'] ?>">
            Toggle
        </a>

        <a class="delete" href="?page=youth_store&delete=<?= $p['id'] ?>"
           onclick="return confirm('Delete this product?')">
            Delete
        </a>

    </div>

</div>

<?php endwhile; ?>

</div>

</div>