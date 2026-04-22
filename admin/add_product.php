<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_admin();

$errors = [];
$name = '';
$price = '';
$description = '';
$image = '';

$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $price = trim((string) ($_POST['price'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $image = trim((string) ($_POST['image'] ?? ''));

    $imagePath = $image;
    $uploadProvided = isset($_FILES['image_file']) && (int) ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

    if ($name === '') {
        $errors[] = 'Product name is required.';
    }

    if (!is_numeric($price) || (float) $price < 0) {
        $errors[] = 'Valid price is required.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if (!$uploadProvided && $image === '') {
        $errors[] = 'Provide either an image upload or an image URL/path.';
    }

    if ($uploadProvided) {
        $uploadError = (int) ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE);
        $tmpPath = (string) ($_FILES['image_file']['tmp_name'] ?? '');
        $originalName = (string) ($_FILES['image_file']['name'] ?? '');
        $fileSize = (int) ($_FILES['image_file']['size'] ?? 0);

        if ($uploadError !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed. Please try another file.';
        } else {
            $extension = strtolower((string) pathinfo($originalName, PATHINFO_EXTENSION));
            if (!in_array($extension, $allowedExtensions, true)) {
                $errors[] = 'Only jpg, jpeg, png, webp, and gif files are allowed.';
            }

            if ($fileSize <= 0 || $fileSize > 3 * 1024 * 1024) {
                $errors[] = 'Image size must be between 1 byte and 3 MB.';
            }

            $mimeType = '';
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo !== false) {
                    $mimeType = (string) finfo_file($finfo, $tmpPath);
                    finfo_close($finfo);
                }
            }

            if ($mimeType !== '' && !in_array($mimeType, $allowedMimeTypes, true)) {
                $errors[] = 'Invalid image MIME type.';
            }
        }

        if (!$errors) {
            $uploadDir = __DIR__ . '/../uploads/products';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                $errors[] = 'Could not create upload directory.';
            }

            if (!$errors) {
                try {
                    $newFileName = 'product_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
                } catch (Throwable $e) {
                    $newFileName = 'product_' . date('YmdHis') . '_' . mt_rand(1000, 9999) . '.' . $extension;
                }

                $targetPath = $uploadDir . '/' . $newFileName;
                if (!move_uploaded_file($tmpPath, $targetPath)) {
                    $errors[] = 'Failed to save uploaded image.';
                } else {
                    $imagePath = 'uploads/products/' . $newFileName;
                }
            }
        }
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO products (name, price, description, image) VALUES (:name, :price, :description, :image)');
        $stmt->execute([
            'name' => $name,
            'price' => (float) $price,
            'description' => $description,
            'image' => $imagePath,
        ]);

        $_SESSION['flash_success'] = 'Product added successfully.';
        redirect('admin/dashboard.php');
    }
}

$pageTitle = 'Add Product';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="card form-card">
    <h1>Add Product</h1>

    <?php if ($errors): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <div><?= h($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label for="name">Product Name</label>
        <input id="name" name="name" required value="<?= h($name) ?>">

        <label for="price">Price</label>
        <input id="price" name="price" type="number" min="0" step="0.01" required value="<?= h($price) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" required><?= h($description) ?></textarea>

        <label for="image_file">Upload Product Image (jpg, png, webp, gif - max 3 MB)</label>
        <input id="image_file" name="image_file" type="file" accept="image/jpeg,image/png,image/webp,image/gif">

        <label for="image">Or Image URL / relative path</label>
        <input id="image" name="image" value="<?= h($image) ?>" placeholder="uploads/products/item.jpg or https://...">

        <button type="submit">Save Product</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php';
