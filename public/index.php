<?php

declare(strict_types=1);

// 1. Load Bootstrap
require_once dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Controllers\HomeController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\MemberController;
use App\Controllers\Admin\MembershipController;
use App\Controllers\Admin\WorkoutController;
use App\Controllers\Admin\ExerciseController;
use App\Controllers\Admin\GalleryController;
use App\Controllers\Admin\MessageController;

// 2. Initialize Router
$router = new Router();

// ═══════════════════════════════════════════════════════════════
// PUBLIC ROUTES
// ═══════════════════════════════════════════════════════════════
$router->get('/', [HomeController::class, 'index']);
$router->post('/contact', [HomeController::class, 'sendMessage']);

// ═══════════════════════════════════════════════════════════════
// ADMIN AUTHENTICATION ROUTES
// ═══════════════════════════════════════════════════════════════
$router->get('/admin/login', [AuthController::class, 'showLoginForm']);
$router->post('/admin/login', [AuthController::class, 'login']);
$router->get('/admin/logout', [AuthController::class, 'logout']);
$router->post('/admin/logout', [AuthController::class, 'logout']);

// ═══════════════════════════════════════════════════════════════
// PROTECTED ADMIN ROUTES (AuthMiddleware)
// ═══════════════════════════════════════════════════════════════
// Dashboard
$router->get('/admin', [DashboardController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);

// Members Management CRUD
$router->get('/admin/members', [MemberController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/members/create', [MemberController::class, 'create'], [AuthMiddleware::class]);
$router->post('/admin/members/create', [MemberController::class, 'store'], [AuthMiddleware::class]);
$router->get('/admin/members/show/{id}', [MemberController::class, 'show'], [AuthMiddleware::class]);
$router->get('/admin/members/edit/{id}', [MemberController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/admin/members/edit/{id}', [MemberController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/members/toggle/{id}', [MemberController::class, 'toggleStatus'], [AuthMiddleware::class]);
$router->post('/admin/members/delete/{id}', [MemberController::class, 'destroy'], [AuthMiddleware::class]);

// Memberships CRUD
$router->get('/admin/memberships', [MembershipController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/memberships/create', [MembershipController::class, 'create'], [AuthMiddleware::class]);
$router->post('/admin/memberships/create', [MembershipController::class, 'store'], [AuthMiddleware::class]);
$router->get('/admin/memberships/edit/{id}', [MembershipController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/admin/memberships/edit/{id}', [MembershipController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/memberships/delete/{id}', [MembershipController::class, 'destroy'], [AuthMiddleware::class]);

// Exercises Database CRUD
$router->get('/admin/exercises', [ExerciseController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/exercises/create', [ExerciseController::class, 'create'], [AuthMiddleware::class]);
$router->post('/admin/exercises/create', [ExerciseController::class, 'store'], [AuthMiddleware::class]);
$router->get('/admin/exercises/edit/{id}', [ExerciseController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/admin/exercises/edit/{id}', [ExerciseController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/exercises/delete/{id}', [ExerciseController::class, 'destroy'], [AuthMiddleware::class]);

// Workouts CRUD
$router->get('/admin/workouts', [WorkoutController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/workouts/create', [WorkoutController::class, 'create'], [AuthMiddleware::class]);
$router->post('/admin/workouts/create', [WorkoutController::class, 'store'], [AuthMiddleware::class]);
$router->get('/admin/workouts/edit/{id}', [WorkoutController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/admin/workouts/edit/{id}', [WorkoutController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/workouts/delete/{id}', [WorkoutController::class, 'destroy'], [AuthMiddleware::class]);

// Gallery CRUD
$router->get('/admin/gallery', [GalleryController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/gallery/create', [GalleryController::class, 'create'], [AuthMiddleware::class]);
$router->post('/admin/gallery/create', [GalleryController::class, 'store'], [AuthMiddleware::class]);
$router->get('/admin/gallery/edit/{id}', [GalleryController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/admin/gallery/edit/{id}', [GalleryController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/gallery/delete/{id}', [GalleryController::class, 'destroy'], [AuthMiddleware::class]);

// Messages (Inbox)
$router->get('/admin/messages', [MessageController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/messages/view/{id}', [MessageController::class, 'view'], [AuthMiddleware::class]);
$router->post('/admin/messages/delete/{id}', [MessageController::class, 'destroy'], [AuthMiddleware::class]);

// 3. Dispatch Request
$router->dispatch();
