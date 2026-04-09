<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

if (!is_dir(UPLOAD_DIR_FS)) {
    mkdir(UPLOAD_DIR_FS, 0755, true);
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    set_flash('error', 'Product not found.');
    redirect('admin/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $price = (string) ($_POST['price'] ?? '0');
    $description = trim((string) ($_POST['description'] ?? ''));
    $stock = (int) ($_POST['stock'] ?? 0);

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    $priceF = filter_var($price, FILTER_VALIDATE_FLOAT);
    if ($priceF === false || $priceF < 0) {
        $errors[] = 'Valid price is required.';
    }
    if ($stock < 0) {
        $errors[] = 'Stock cannot be negative.';
    }

    $imageName = $product['image'];
    if (empty($errors) && !empty($_FILES['image']['name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
        $f = $_FILES['image'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowed, true)) {
            $errors[] = 'Image must be JPG, PNG, GIF, or WebP.';
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Image must be 2MB or smaller.';
        } else {
            $old = basename((string) $product['image']);
            if ($old !== '' && is_file(UPLOAD_DIR_FS . DIRECTORY_SEPARATOR . $old)) {
                @unlink(UPLOAD_DIR_FS . DIRECTORY_SEPARATOR . $old);
            }
            $imageName = uniqid('p_', true) . '.' . $ext;
            if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR_FS . DIRECTORY_SEPARATOR . $imageName)) {
                $errors[] = 'Could not save image.';
                $imageName = $product['image'];
            }
        }
    }

    if (empty($errors)) {
        $upd = db()->prepare('UPDATE products SET name = ?, price = ?, image = ?, description = ?, stock = ? WHERE id = ?');
        $upd->execute([$name, $priceF, $imageName, $description, $stock, $id]);
        set_flash('success', 'Product updated.');
        redirect('admin/dashboard.php');
    }
} else {
    $_POST = $product;
}

$pageTitle = 'Edit product';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<h1>Edit product</h1>
<?php foreach ($errors as $e): ?>
    <div class="alert alert-error"><?= h($e) ?></div>
<?php endforeach; ?>
<p><img src="<?= h(product_image_url($product['image'])) ?>" alt="" style="max-width:200px;border-radius:8px"></p>
<form method="post" enctype="multipart/form-data" class="stack">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" required value="<?= h($_POST['name'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="price">Price</label>
        <input type="number" id="price" name="price" step="0.01" min="0" required value="<?= h((string) ($_POST['price'] ?? '0')) ?>">
    </div>
    <div class="form-group">
        <label for="stock">Stock</label>
        <input type="number" id="stock" name="stock" min="0" required value="<?= h((string) ($_POST['stock'] ?? '0')) ?>">
    </div>
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description"><?= h($_POST['description'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
        <label for="image">New image (optional)</label>
        <input type="file" id="image" name="image" accept="image/*">
    </div>
    <button type="submit" class="btn">Save changes</button>
    <a class="btn btn-secondary" href="<?= h(BASE_URL) ?>/admin/dashboard.php">Back</a>
</form>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
