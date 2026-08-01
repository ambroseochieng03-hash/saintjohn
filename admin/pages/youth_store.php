<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

include __DIR__ . '/../../includes/db.php';
include __DIR__ . '/../includes/auth.php';

/* =========================
   FETCH PRODUCT FOR EDIT
========================= */
$edit_product = null;

if (isset($_GET['edit'])) {

    $edit_id = (int) $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM youth_products WHERE id=?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();

    $edit_product = $stmt->get_result()->fetch_assoc();
}

/* =========================
   ADD PRODUCT
========================= */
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

    $image = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        $allowed = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/bmp',
            'image/avif'
        ];

        $mime = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($mime, $allowed)) {
            die("Only image uploads are allowed.");
        }

        $upload_dir = __DIR__ . '/../uploads/youth_store/';

        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $image = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $upload_dir . $image
        );
    }

    $stmt = $conn->prepare("
        INSERT INTO youth_products
        (category_id, name, slug, description, price, discount_price, image, stock, seller_name, seller_contact)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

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

    header("Location: dashboard.php?page=youth_store");
    exit();
}

/* =========================
   UPDATE PRODUCT
========================= */
if (isset($_POST['update_product'])) {

    $id = (int) $_POST['id'];

    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $discount_price = $_POST['discount_price'] ?: 0;

    $image_sql = "";

    if (!empty($_FILES['image']['name'])) {

        $allowed = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/bmp',
            'image/avif'
        ];

        $mime = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($mime, $allowed)) {
            die("Only image uploads are allowed.");
        }

        $upload_dir = __DIR__ . '/../uploads/youth_store/';

        $image = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $upload_dir . $image
        );

        $image_sql = ", image='$image'";
    }

    $stmt = $conn->prepare("
        UPDATE youth_products
        SET category_id=?, name=?, description=?, price=?, discount_price=?
        $image_sql
        WHERE id=?
    ");

    $stmt->bind_param(
        "issddi",
        $category_id,
        $name,
        $description,
        $price,
        $discount_price,
        $id
    );

    $stmt->execute();

    header("Location: dashboard.php?page=youth_store");
    exit();
}

/* =========================
   DELETE PRODUCT
========================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("SELECT image FROM youth_products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $img = $stmt->get_result()->fetch_assoc();

    if (!empty($img['image'])) {
        $path = __DIR__ . '/../uploads/youth_store/' . $img['image'];
        if (file_exists($path)) unlink($path);
    }

    $stmt = $conn->prepare("DELETE FROM youth_products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: dashboard.php?page=youth_store");
    exit();
}

/* =========================
   TOGGLE STATUS
========================= */
if (isset($_GET['toggle'])) {

    $id = (int) $_GET['toggle'];

    $stmt = $conn->prepare("
        UPDATE youth_products
        SET is_active = NOT is_active
        WHERE id=?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: dashboard.php?page=youth_store");
    exit();
}

/* =========================
   FETCH DATA
========================= */
$products = $conn->query("
    SELECT p.*, c.name AS category_name
    FROM youth_products p
    LEFT JOIN youth_categories c ON c.id = p.category_id
    ORDER BY p.created_at DESC
");

$categories = $conn->query("
    SELECT id, name
    FROM youth_categories
    WHERE is_active = 1
");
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

.edit{
    background:#D4AF37;
    color:white;
}

@media (max-width:768px){

    .grid{
        grid-template-columns:repeat(2,1fr);
        gap:10px;
    }

    .card{
        padding:12px;
    }

    .card img{
        height:180px;
        object-fit:cover;
    }

    .actions a{
        display:block;
        width:100%;
        text-align:center;
        margin:4px 0;
        box-sizing:border-box;
    }

}
</style>

<div class="container">

<!-- =========================================
     ADD / EDIT PRODUCT FORM
========================================= -->
<div class="form-box">

    <h2>
        <?= $edit_product ? 'Edit Product' : 'Add Youth Product' ?>
    </h2>

    <form method="POST" enctype="multipart/form-data">

        <!-- EDIT ID -->
        <?php if ($edit_product): ?>
            <input type="hidden" name="id" value="<?= $edit_product['id'] ?>">
        <?php endif; ?>

        <!-- NAME -->
        <input type="text"
               name="name"
               placeholder="Product Name"
               value="<?= $edit_product['name'] ?? '' ?>"
               required>

        <!-- CATEGORY -->
        <select name="category_id" required>
            <option value="">Select Category</option>

            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>"
                    <?= ($edit_product && $edit_product['category_id'] == $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <!-- PRICE -->
        <input type="number"
               name="price"
               placeholder="Price (KSh)"
               value="<?= $edit_product['price'] ?? '' ?>"
               required>

        <!-- DISCOUNT -->
        <input type="number"
                name="discount_price"
                placeholder="Discount Price"
                value="<?= $edit_product['discount_price'] ?? '' ?>"
                required>

        <!-- DESCRIPTION -->
        <textarea name="description"
                    placeholder="Description"
                    required><?= $edit_product['description'] ?? '' ?></textarea>

        <!-- IMAGE -->
        <input type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp,.bmp,.avif,image/*"
                <?= $edit_product ? '' : 'required' ?>>

        <!-- BUTTON -->
        <?php if ($edit_product): ?>
            <button type="submit" name="update_product">Update Product</button>
        <?php else: ?>
            <button type="submit" name="add_product">Add Product</button>
        <?php endif; ?>

    </form>

</div>

<!-- =========================================
     PRODUCT LIST
========================================= -->
<div class="grid">

<?php while($p = $products->fetch_assoc()): ?>

<div class="card">

    <!-- IMAGE (FIXED SAFE VERSION) -->
    <?php
    // 1. Safe image name
    $img = !empty($p['image']) ? $p['image'] : 'default-product.png';

    // 2. SERVER path (for checking existence)
    $server_path = __DIR__ . "/../uploads/youth_store/" . $img;

    // 3. WEB path (what browser uses)
    $web_path = "uploads/youth_store/" . $img;

    // 4. Fallback image if missing
    if (!file_exists($server_path) || empty($p['image'])) {
        $web_path = "assets/img/default-product.png";
    }
    ?>

    <img src="<?= $web_path ?>" alt="<?= htmlspecialchars($p['name']) ?>">

    <!-- NAME -->
    <h3><?= htmlspecialchars($p['name']) ?></h3>

    <!-- CATEGORY -->
    <small><?= htmlspecialchars($p['category_name']) ?></small>

    <!-- PRICES -->
    <p>
        <del>KSh <?= number_format($p['price']) ?></del><br>
        <b>KSh <?= number_format($p['discount_price'] ?? $p['price']) ?></b>
    </p>

    <!-- STATUS -->
    <p>
        Status:
        <?= $p['is_active']
            ? '<span class="active">Active</span>'
            : '<span style="color:red">Inactive</span>' ?>
    </p>

    <!-- ACTIONS -->
    <div class="actions">

        <a class="toggle"
           href="?page=youth_store&toggle=<?= $p['id'] ?>">
            Toggle
        </a>

        <a class="edit"
           href="?page=youth_store&edit=<?= $p['id'] ?>">
            Edit
        </a>

        <a class="delete"
           href="?page=youth_store&delete=<?= $p['id'] ?>"
           onclick="return confirm('Delete this product?')">
            Delete
        </a>

    </div>

</div>

<?php endwhile; ?>

</div>

</div>