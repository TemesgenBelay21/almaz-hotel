<?php

$title = 'Customer Details - Almaz Hotel';
require __DIR__ . '/../../layouts/admin-header.php';
?>

<div class="admin-header"><h1><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?></h1></div>

<div class="table-box" style="padding:24px; margin-bottom:24px;">
    <p><strong>Email:</strong> <?= htmlspecialchars($customer['email']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($customer['phone'] ?? '-') ?></p>
    <p><strong>Joined:</strong> <?= htmlspecialchars($customer['created_at']) ?></p>
</div>

<h3 style="margin-bottom:14px;">Booking History</h3>

<div class="table-box">
<table class="data-table">
<thead>
<tr>
<th>#</th>
<th>Room</th>
<th>Check-in</th>
<th>Check-out</th>
<th>Total</th>
<th>Status</th>
</tr>
</thead>
<tbody>

<?php foreach ($bookings as $b): ?>
<tr>
<td>#<?= $b['id'] ?></td>
<td><?= htmlspecialchars($b['room_name']) ?></td>
<td><?= htmlspecialchars($b['check_in']) ?></td>
<td><?= htmlspecialchars($b['check_out']) ?></td>
<td><?= number_format((float) $b['total_price'], 2) ?> ETB</td>
<td><span class="badge badge-<?= strtolower($b['status']) ?>"><?= $b['status'] ?></span></td>
</tr>
<?php endforeach; ?>

<?php if (empty($bookings)): ?>
<tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:30px;">No bookings yet.</td></tr>
<?php endif; ?>

</tbody>
</table>
</div>

<a href="<?= BASE_URL ?>/admin/customers" class="btn btn-outline-dark" style="margin-top:20px; display:inline-block;">&larr; Back to Customers</a>

    </main>
</div>
</body>
</html>
