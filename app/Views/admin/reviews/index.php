<?php

$title = 'Moderate Reviews - Almaz Hotel';
require __DIR__ . '/../../layouts/admin-header.php';
?>

<div class="admin-header"><h1>Moderate Reviews</h1></div>

<div class="table-box">
<table class="data-table">
<thead>
<tr>
<th>Guest</th>
<th>Room</th>
<th>Rating</th>
<th>Comment</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php foreach ($reviews as $r): ?>
<tr>
<td><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></td>
<td><?= htmlspecialchars($r['room_name']) ?></td>
<td><?= str_repeat('&#9733;', (int) $r['rating']) . str_repeat('&#9734;', 5 - (int) $r['rating']) ?></td>
<td style="max-width:280px;"><?= htmlspecialchars($r['comment']) ?></td>
<td><span class="badge badge-<?= strtolower($r['status']) ?>"><?= $r['status'] ?></span></td>
<td>
    <div style="display:flex; gap:6px;">
        <a href="<?= BASE_URL ?>/admin/reviews/status?id=<?= $r['id'] ?>&status=Approved" class="btn btn-primary btn-sm">Approve</a>
        <a href="<?= BASE_URL ?>/admin/reviews/status?id=<?= $r['id'] ?>&status=Hidden" class="btn btn-outline-dark btn-sm">Hide</a>
    </div>
</td>
</tr>
<?php endforeach; ?>

<?php if (empty($reviews)): ?>
<tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:30px;">No reviews submitted yet.</td></tr>
<?php endif; ?>

</tbody>
</table>
</div>

    </main>
</div>
</body>
</html>
