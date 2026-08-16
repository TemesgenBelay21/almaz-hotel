<?php

$title = 'Manage Rooms - Almaz Hotel';
require __DIR__ . '/../../layouts/admin-header.php';
?>

<div class="admin-toolbar">
    <div class="admin-header"><h1>Manage Room Types</h1></div>
    <a href="<?= BASE_URL ?>/admin/rooms/create" class="btn btn-primary">+ Add Room Type</a>
</div>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success">
    <?php foreach ($_SESSION['success'] as $msg): ?><p><?= htmlspecialchars($msg) ?></p><?php endforeach; ?>
</div>
<?php unset($_SESSION['success']); endif; ?>

<div class="table-box">
<table class="data-table">
<thead>
<tr>
<th>Image</th>
<th>Name</th>
<th>Price / Night</th>
<th>Capacity</th>
<th>Total Rooms</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

<?php foreach ($rooms as $room): ?>
<tr>
<td><img src="<?= asset_image($room['image_main']) ?>" alt="" style="width:70px; height:50px; object-fit:cover; border-radius:6px;"></td>
<td><?= htmlspecialchars($room['name']) ?></td>
<td><?= number_format((float) $room['price_per_night'], 2) ?> ETB</td>
<td><?= $room['capacity'] ?> guests</td>
<td><?= $room['total_rooms'] ?></td>
<td>
    <span class="badge <?= $room['status'] === 'active' ? 'badge-confirmed' : 'badge-cancelled' ?>">
        <?= htmlspecialchars(ucfirst($room['status'])) ?>
    </span>
</td>
<td>
    <div style="display:flex; gap:6px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/admin/rooms/edit?id=<?= $room['id'] ?>" class="btn btn-outline-dark btn-sm">Edit</a>

        <?php if ($room['status'] === 'active'): ?>
        <a href="<?= BASE_URL ?>/admin/rooms/toggle-status?id=<?= $room['id'] ?>&status=hidden" class="btn btn-outline-dark btn-sm">Hide</a>
        <?php else: ?>
        <a href="<?= BASE_URL ?>/admin/rooms/toggle-status?id=<?= $room['id'] ?>&status=active" class="btn btn-outline-dark btn-sm">Unhide</a>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/admin/rooms/delete" onsubmit="return confirm('Delete this room type permanently?');" style="display:inline;">
            <input type="hidden" name="id" value="<?= $room['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
        </form>
    </div>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>

    </main>
</div>
</body>
</html>
