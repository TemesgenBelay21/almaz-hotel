<?php

$title = 'Manage Bookings - Almaz Hotel';
require __DIR__ . '/../../layouts/admin-header.php';

$statuses = ['Pending', 'Confirmed', 'CheckedIn', 'CheckedOut', 'Cancelled'];
$currentFilter = $_GET['status'] ?? '';
?>

<div class="admin-toolbar">
    <div class="admin-header"><h1>Manage Bookings</h1></div>
    <a href="<?= BASE_URL ?>/admin/bookings/calendar" class="btn btn-outline-dark">View Calendar</a>
</div>

<div style="margin-bottom:20px; display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= BASE_URL ?>/admin/bookings" class="btn btn-sm <?= $currentFilter === '' ? 'btn-primary' : 'btn-outline-dark' ?>">All</a>
    <?php foreach ($statuses as $s): ?>
    <a href="<?= BASE_URL ?>/admin/bookings?status=<?= $s ?>" class="btn btn-sm <?= $currentFilter === $s ? 'btn-primary' : 'btn-outline-dark' ?>"><?= $s ?></a>
    <?php endforeach; ?>
</div>

<div class="table-box">
<table class="data-table">
<thead>
<tr>
<th>#</th>
<th>Guest</th>
<th>Room</th>
<th>Check-in</th>
<th>Check-out</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Update</th>
</tr>
</thead>
<tbody>

<?php foreach ($bookings as $b): ?>
<tr>
<td>#<?= $b['id'] ?></td>
<td>
    <?= htmlspecialchars($b['guest_name']) ?><br>
    <span style="color:var(--text-muted); font-size:12px;"><?= htmlspecialchars($b['guest_email']) ?></span>
</td>
<td><?= htmlspecialchars($b['room_name']) ?></td>
<td><?= htmlspecialchars($b['check_in']) ?></td>
<td><?= htmlspecialchars($b['check_out']) ?></td>
<td><?= number_format((float) $b['total_price'], 2) ?> ETB</td>
<td><span class="badge badge-<?= strtolower($b['payment_status']) ?>"><?= $b['payment_status'] ?></span></td>
<td><span class="badge badge-<?= strtolower($b['status']) ?>"><?= $b['status'] ?></span></td>
<td>
    <form method="GET" action="<?= BASE_URL ?>/admin/bookings/status" style="display:inline;">
        <input type="hidden" name="id" value="<?= $b['id'] ?>">
        <select name="status" onchange="this.form.submit()" style="padding:6px; border-radius:5px; border:1px solid #ddd;">
            <?php foreach (['Pending','Confirmed','CheckedIn','CheckedOut','Cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= $b['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</td>
</tr>
<?php endforeach; ?>

<?php if (empty($bookings)): ?>
<tr><td colspan="9" style="text-align:center; color:var(--text-muted); padding:30px;">No bookings found.</td></tr>
<?php endif; ?>

</tbody>
</table>
</div>

    </main>
</div>
</body>
</html>
