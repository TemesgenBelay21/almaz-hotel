<?php

$title = 'Admin Dashboard - Almaz Hotel';
require __DIR__ . '/../layouts/admin-header.php';
?>

<div class="admin-toolbar">
    <div class="admin-header"><h1>Dashboard Overview</h1></div>
</div>

<div class="stat-cards">

    <div class="stat-card accent">
        <div class="label">Today's Check-ins</div>
        <div class="value"><?= $todayCheckins ?></div>
    </div>

    <div class="stat-card accent">
        <div class="label">Today's Check-outs</div>
        <div class="value"><?= $todayCheckouts ?></div>
    </div>

    <div class="stat-card">
        <div class="label">Occupancy Rate</div>
        <div class="value"><?= $occupancyRate ?>%</div>
    </div>

    <div class="stat-card">
        <div class="label">Revenue This Month</div>
        <div class="value"><?= number_format($revenueThisMonth, 0) ?> ETB</div>
    </div>

</div>

<div class="stat-cards" style="grid-template-columns: repeat(3, 1fr);">

    <div class="stat-card">
        <div class="label">Total Bookings</div>
        <div class="value"><?= $totalBookings ?></div>
    </div>

    <div class="stat-card">
        <div class="label">Total Customers</div>
        <div class="value"><?= $totalCustomers ?></div>
    </div>

    <div class="stat-card">
        <div class="label">Active Room Types</div>
        <div class="value"><?= $totalRoomTypes ?></div>
    </div>

</div>

<div class="table-box" style="padding: 30px; margin-top: 10px;">
    <h3 style="margin-bottom: 14px;">Quick Links</h3>
    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/admin/rooms/create" class="btn btn-primary btn-sm">+ Add Room Type</a>
        <a href="<?= BASE_URL ?>/admin/bookings" class="btn btn-outline-dark btn-sm">View Bookings</a>
        <a href="<?= BASE_URL ?>/admin/bookings/calendar" class="btn btn-outline-dark btn-sm">Occupancy Calendar</a>
        <a href="<?= BASE_URL ?>/admin/reviews" class="btn btn-outline-dark btn-sm">Moderate Reviews</a>
    </div>
</div>

    </main>
</div>
</body>
</html>
