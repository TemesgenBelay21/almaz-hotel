<?php

declare(strict_types=1);

use Core\Auth;

?>
<nav class="navbar">
    <div class="container">
        <a href="<?= BASE_URL ?>/" class="navbar-brand">ALMAZ <span>HOTEL</span></a>

        <div class="navbar-links">
            <a href="<?= BASE_URL ?>/">Home</a>
            <a href="<?= BASE_URL ?>/rooms">Rooms</a>
            <a href="<?= BASE_URL ?>/gallery">Gallery</a>
            <a href="<?= BASE_URL ?>/about">About</a>
            <a href="<?= BASE_URL ?>/contact">Contact</a>
            <a href="<?= BASE_URL ?>/faq">FAQ</a>
        </div>

        <div class="navbar-actions">
            <?php if (Auth::check()): ?>
                <?php if (Auth::isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/admin" class="btn btn-outline">Admin Panel</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/dashboard" class="btn btn-outline">My Bookings</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/logout" class="btn btn-primary">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login" class="btn btn-outline">Login</a>
                <a href="<?= BASE_URL ?>/rooms" class="btn btn-primary">Book Now</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
