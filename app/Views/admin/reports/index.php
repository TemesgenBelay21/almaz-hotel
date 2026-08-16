<?php

$title = 'Reports - Almaz Hotel';
require __DIR__ . '/../../layouts/admin-header.php';

$maxRevenue = 0;
foreach ($revenueByMonth as $row) {
    $maxRevenue = max($maxRevenue, (float) $row['revenue']);
}
?>

<div class="admin-header"><h1>Reports</h1></div>

<div class="stat-cards" style="grid-template-columns: repeat(2, 1fr);">

    <div class="stat-card">
        <div class="label">Current Occupancy Rate</div>
        <div class="value"><?= $occupancyRate ?>%</div>
    </div>

    <div class="stat-card accent">
        <div class="label">Most Booked Room Type</div>
        <div class="value" style="font-size:22px;">
            <?= $mostBooked ? htmlspecialchars($mostBooked['name']) . ' (' . $mostBooked['total'] . ')' : 'No bookings yet' ?>
        </div>
    </div>

</div>

<div class="table-box" style="padding:30px;">

    <h3 style="margin-bottom:20px;">Revenue by Month (Paid Bookings)</h3>

    <?php if (empty($revenueByMonth)): ?>
    <p style="color:var(--text-muted);">No paid bookings yet.</p>
    <?php else: ?>

    <div style="display:flex; align-items:flex-end; gap:16px; height:220px; padding-top:20px;">
        <?php foreach ($revenueByMonth as $row): ?>
        <?php $heightPct = $maxRevenue > 0 ? ((float) $row['revenue'] / $maxRevenue) * 100 : 0; ?>
        <div style="flex:1; height:100%; display:flex; flex-direction:column; justify-content:flex-end; text-align:center;">
            <div style="background:var(--gold); border-radius:6px 6px 0 0; height:<?= max(4, $heightPct) ?>%; display:flex; align-items:flex-start; justify-content:center;">
                <span style="color:#fff; font-size:11px; margin-top:4px;"><?= number_format((float) $row['revenue'], 0) ?></span>
            </div>
            <div style="font-size:11px; color:var(--text-muted); margin-top:8px;"><?= $row['month'] ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>

</div>

    </main>
</div>
</body>
</html>
