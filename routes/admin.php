<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AdminRoomController;
use App\Controllers\AdminBookingController;
use App\Controllers\AdminCustomerController;
use App\Controllers\AdminReviewController;
use App\Controllers\AdminReportController;

// $router is already in scope here - this file is require'd from
// inside public/index.php, right after routes/web.php built it.

$router->get('/admin', [AdminController::class, 'index']);

// Room management
$router->get('/admin/rooms', [AdminRoomController::class, 'index']);
$router->get('/admin/rooms/create', [AdminRoomController::class, 'create']);
$router->post('/admin/rooms/store', [AdminRoomController::class, 'store']);
$router->get('/admin/rooms/edit', [AdminRoomController::class, 'edit']);
$router->post('/admin/rooms/update', [AdminRoomController::class, 'update']);
$router->get('/admin/rooms/toggle-status', [AdminRoomController::class, 'toggleStatus']);
$router->post('/admin/rooms/delete', [AdminRoomController::class, 'delete']);

// Booking management
$router->get('/admin/bookings', [AdminBookingController::class, 'index']);
$router->get('/admin/bookings/status', [AdminBookingController::class, 'updateStatus']);
$router->get('/admin/bookings/calendar', [AdminBookingController::class, 'calendar']);

// Customer management
$router->get('/admin/customers', [AdminCustomerController::class, 'index']);
$router->get('/admin/customers/show', [AdminCustomerController::class, 'show']);

// Review moderation
$router->get('/admin/reviews', [AdminReviewController::class, 'index']);
$router->get('/admin/reviews/status', [AdminReviewController::class, 'updateStatus']);

// Reports
$router->get('/admin/reports', [AdminReportController::class, 'index']);
