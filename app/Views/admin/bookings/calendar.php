<?php

$title = 'Occupancy Calendar - Almaz Hotel';
require __DIR__ . '/../../layouts/admin-header.php';

$monthStart = new DateTime($month . '-01');
$daysInMonth = (int) $monthStart->format('t');
$startWeekday = (int) $monthStart->format('N'); // 1 (Mon) - 7 (Sun)

$prevMonth = (clone $monthStart)->modify('-1 month')->format('Y-m');
$nextMonth = (clone $monthStart)->modify('+1 month')->format('Y-m');

// Group bookings by each day of the month they actually occupy
$byDay = [];
foreach ($bookings as $b) {
    $ci = new DateTime($b['check_in']);
    $co = new DateTime($b['check_out']);
    $cursor = clone $ci;

    while ($cursor < $co) {
        if ($cursor->format('Y-m') === $month) {
            $byDay[(int) $cursor->format('j')][] = $b;
        }
        $cursor->modify('+1 day');
    }
}
?>

<div class="admin-toolbar">
    <div class="admin-header"><h1>Occupancy Calendar - <?= $monthStart->format('F Y') ?></h1></div>
    <div style="display:flex; gap:8px;">
        <a href="<?= BASE_URL ?>/admin/bookings/calendar?month=<?= $prevMonth ?>" class="btn btn-outline-dark btn-sm">&larr; Prev</a>
        <a href="<?= BASE_URL ?>/admin/bookings/calendar?month=<?= $nextMonth ?>" class="btn btn-outline-dark btn-sm">Next &rarr;</a>
    </div>
</div>

<div class="calendar-grid" style="margin-bottom:8px;">
    <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d): ?>
    <div style="text-align:center; font-weight:700; color:var(--text-muted); font-size:12px;"><?= $d ?></div>
    <?php endforeach; ?>
</div>

<div class="calendar-grid">

    <?php for ($i = 1; $i < $startWeekday; $i++): ?>
    <div></div>
    <?php endfor; ?>

    <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
    <div class="calendar-day">
        <div class="day-num"><?= $day ?></div>
        <?php if (!empty($byDay[$day])): ?>
            <?php foreach (array_slice($byDay[$day], 0, 3) as $b): ?>
            <div class="calendar-booking" title="<?= htmlspecialchars($b['guest_name'] . ' - ' . $b['room_name']) ?>">
                <?= htmlspecialchars($b['room_name']) ?>
            </div>
            <?php endforeach; ?>
            <?php if (count($byDay[$day]) > 3): ?>
            <div style="font-size:10px; color:var(--text-muted);">+<?= count($byDay[$day]) - 3 ?> more</div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php endfor; ?>

</div>

    </main>
</div>
</body>
</html>
