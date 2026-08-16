<?php

declare(strict_types=1);

use Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\RoomController;
use App\Controllers\BookingController;
use App\Controllers\PaymentController;
use App\Controllers\DashboardController;
use App\Controllers\ReviewController;
use App\Controllers\ContactController;
use App\Controllers\ProfileController;
use App\Controllers\GalleryController;

$router = new Router();

// Public pages
$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [HomeController::class, 'about']);
$router->get('/faq', [HomeController::class, 'faq']);
$router->get('/gallery', [GalleryController::class, 'index']);

// Rooms
$router->get('/rooms', [RoomController::class, 'index']);
$router->get('/rooms/show', [RoomController::class, 'show']);

// Auth
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// Booking (works for both guests and logged-in customers)
$router->get('/booking/create', [BookingController::class, 'create']);
$router->post('/booking/store', [BookingController::class, 'store']);
$router->get('/booking/confirmation', [BookingController::class, 'confirmation']);

// Payment (Chapa)
$router->get('/payment/initiate', [PaymentController::class, 'initiate']);
$router->get('/payment/callback', [PaymentController::class, 'callback']);

// Logged-in customer area
$router->get('/dashboard', [DashboardController::class, 'index']);
$router->post('/dashboard/cancel', [DashboardController::class, 'cancel']);
$router->get('/profile', [ProfileController::class, 'index']);
$router->post('/profile/update', [ProfileController::class, 'update']);

// Reviews
$router->get('/review/create', [ReviewController::class, 'create']);
$router->post('/review/store', [ReviewController::class, 'store']);

// Contact
$router->get('/contact', [ContactController::class, 'index']);
$router->post('/contact/store', [ContactController::class, 'store']);

return $router;
