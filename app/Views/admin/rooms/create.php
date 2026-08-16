<?php

$title = 'Add Room Type - Almaz Hotel';
require __DIR__ . '/../../layouts/admin-header.php';
?>

<div class="admin-header"><h1>Add Room Type</h1></div>

<?php if (!empty($_SESSION['errors'])): ?>
<div class="alert alert-error">
    <?php foreach ($_SESSION['errors'] as $error): ?><p><?= htmlspecialchars($error) ?></p><?php endforeach; ?>
</div>
<?php unset($_SESSION['errors']); endif; ?>

<div class="form-card wide">

<form method="POST" action="<?= BASE_URL ?>/admin/rooms/store" enctype="multipart/form-data">

    <div class="form-group">
        <label>Room Name</label>
        <input type="text" name="name" placeholder="e.g. Deluxe Room" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4" placeholder="Describe the room..."></textarea>
    </div>

    <div class="form-group">
        <label>Price per Night (ETB)</label>
        <input type="number" step="0.01" min="0" name="price_per_night" required>
    </div>

    <div class="form-group">
        <label>Capacity (max guests)</label>
        <input type="number" min="1" name="capacity" required>
    </div>

    <div class="form-group">
        <label>Size (sqm, optional)</label>
        <input type="number" min="0" name="size_sqm">
    </div>

    <div class="form-group">
        <label>Total Physical Rooms of This Type</label>
        <input type="number" min="1" name="total_rooms" required>
    </div>

    <div class="form-group">
        <label>Amenities (comma-separated)</label>
        <input type="text" name="amenities" placeholder="WiFi,Air Conditioning,Mini Bar">
    </div>

    <div class="form-group">
        <label>Main Image</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>
    </div>

    <div class="form-group">
        <label>Gallery Images (optional, multiple)</label>
        <input type="file" name="gallery[]" accept=".jpg,.jpeg,.png,.webp" multiple>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Save Room Type</button>

</form>

</div>

    </main>
</div>
</body>
</html>
