<?php

$title = 'Edit Room Type - Almaz Hotel';
require __DIR__ . '/../../layouts/admin-header.php';
?>

<div class="admin-header"><h1>Edit Room Type</h1></div>

<?php if (!empty($_SESSION['errors'])): ?>
<div class="alert alert-error">
    <?php foreach ($_SESSION['errors'] as $error): ?><p><?= htmlspecialchars($error) ?></p><?php endforeach; ?>
</div>
<?php unset($_SESSION['errors']); endif; ?>

<div class="form-card wide">

<img src="<?= asset_image($room['image_main']) ?>" alt="" style="width:100%; max-width:320px; height:180px; object-fit:cover; border-radius:8px; margin-bottom:20px;">

<form method="POST" action="<?= BASE_URL ?>/admin/rooms/update" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $room['id'] ?>">

    <div class="form-group">
        <label>Room Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($room['name']) ?>" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($room['description']) ?></textarea>
    </div>

    <div class="form-group">
        <label>Price per Night (ETB)</label>
        <input type="number" step="0.01" min="0" name="price_per_night" value="<?= $room['price_per_night'] ?>" required>
    </div>

    <div class="form-group">
        <label>Capacity (max guests)</label>
        <input type="number" min="1" name="capacity" value="<?= $room['capacity'] ?>" required>
    </div>

    <div class="form-group">
        <label>Size (sqm, optional)</label>
        <input type="number" min="0" name="size_sqm" value="<?= htmlspecialchars((string)($room['size_sqm'] ?? '')) ?>">
    </div>

    <div class="form-group">
        <label>Total Physical Rooms of This Type</label>
        <input type="number" min="1" name="total_rooms" value="<?= $room['total_rooms'] ?>" required>
    </div>

    <div class="form-group">
        <label>Amenities (comma-separated)</label>
        <input type="text" name="amenities" value="<?= htmlspecialchars($room['amenities']) ?>">
    </div>

    <div class="form-group">
        <label>Replace Main Image (optional)</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <button type="submit" class="btn btn-primary btn-block">Update Room Type</button>

</form>

</div>

    </main>
</div>
</body>
</html>
