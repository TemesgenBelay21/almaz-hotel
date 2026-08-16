<?php

declare(strict_types=1);

use Core\Auth;

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function navClass(string $path, string $needle): string
{
    return str_contains($path, $needle) ? 'active' : '';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?? 'Admin - Almaz Hotel' ?></title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<div class="dash-layout" style="padding-top:0;">

    <aside class="dash-sidebar" style="padding-top:30px;">
        <div style="color:#fff; font-family:'Playfair Display',serif; font-size:22px; padding:0 16px 26px;">
            ALMAZ <span style="color:var(--gold);">ADMIN</span>
        </div>

        <a href="<?= BASE_URL ?>/admin" class="<?= navClass($currentPath, '/admin') && $currentPath === BASE_URL . '/admin' ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="<?= BASE_URL ?>/admin/rooms" class="<?= navClass($currentPath, 'rooms') ?>"><i class="fa-solid fa-bed"></i> Rooms</a>
        <a href="<?= BASE_URL ?>/admin/bookings" class="<?= navClass($currentPath, 'bookings') ?>"><i class="fa-solid fa-calendar-check"></i> Bookings</a>
        <a href="<?= BASE_URL ?>/admin/bookings/calendar" class="<?= navClass($currentPath, 'calendar') ?>"><i class="fa-solid fa-calendar-days"></i> Calendar</a>
        <a href="<?= BASE_URL ?>/admin/customers" class="<?= navClass($currentPath, 'customers') ?>"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="<?= BASE_URL ?>/admin/reviews" class="<?= navClass($currentPath, 'reviews') ?>"><i class="fa-solid fa-star"></i> Reviews</a>
        <a href="<?= BASE_URL ?>/admin/reports" class="<?= navClass($currentPath, 'reports') ?>"><i class="fa-solid fa-chart-line"></i> Reports</a>

        <div style="border-top:1px solid #3a3a3a; margin-top:20px; padding-top:20px;">
            <a href="<?= BASE_URL ?>/">.<i class="fa-solid fa-globe"></i> View Site</a>
            <a href="<?= BASE_URL ?>/logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="dash-main">
