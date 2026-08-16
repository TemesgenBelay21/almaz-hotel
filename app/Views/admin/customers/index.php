<?php

$title = 'Manage Customers - Almaz Hotel';
require __DIR__ . '/../../layouts/admin-header.php';
?>

<div class="admin-header"><h1>Registered Customers</h1></div>

<div class="table-box">
<table class="data-table">
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Joined</th>
<th></th>
</tr>
</thead>
<tbody>

<?php foreach ($customers as $c): ?>
<tr>
<td><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></td>
<td><?= htmlspecialchars($c['email']) ?></td>
<td><?= htmlspecialchars($c['phone'] ?? '-') ?></td>
<td><?= htmlspecialchars($c['created_at']) ?></td>
<td><a href="<?= BASE_URL ?>/admin/customers/show?id=<?= $c['id'] ?>" class="btn btn-outline-dark btn-sm">View Bookings</a></td>
</tr>
<?php endforeach; ?>

<?php if (empty($customers)): ?>
<tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding:30px;">No registered customers yet.</td></tr>
<?php endif; ?>

</tbody>
</table>
</div>

    </main>
</div>
</body>
</html>
