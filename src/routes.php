<?php

use DoramaTracker\Controllers\{
    AuthController,
    HomeController,
    ProfileController,
    MyListController,
    CatalogController,
    FriendsController,
};

return [
    ['method' => 'GET', 'path' => '/login', 'handler' => [AuthController::class, 'showLogin']],
    ['method' => 'POST', 'path' => '/login', 'handler' => [AuthController::class, 'login']],
    ['method' => 'GET', 'path' => '/register', 'handler' => [AuthController::class, 'showRegister']],
    ['method' => 'POST', 'path' => '/register', 'handler' => [AuthController::class, 'register']],
    ['method' => 'POST', 'path' => '/logout', 'handler' => [AuthController::class, 'logout']],

    ['method' => 'GET', 'path' => '/', 'handler' => [HomeController::class, 'index']],
    ['method' => 'GET', 'path' => '/dashboard', 'handler' => [HomeController::class, 'index']],

    ['method' => 'GET', 'path' => '/my-list', 'handler' => [MyListController::class, 'index']],
    ['method' => 'POST', 'path' => '/my-list/add', 'handler' => [MyListController::class, 'add']],
    ['method' => 'PUT', 'path' => '/my-list/{id}/status', 'handler' => [MyListController::class, 'updateStatus']],
    ['method' => 'PUT', 'path' => '/my-list/{id}/rating', 'handler' => [MyListController::class, 'updateRating']],
    ['method' => 'POST', 'path' => '/my-list/{id}/review', 'handler' => [MyListController::class, 'addReview']],
    ['method' => 'DELETE', 'path' => '/my-list/{id}', 'handler' => [MyListController::class, 'remove']],

    ['method' => 'GET', 'path' => '/catalog', 'handler' => [CatalogController::class, 'index']],
    ['method' => 'GET', 'path' => '/catalog/{id}', 'handler' => [CatalogController::class, 'show']],

    ['method' => 'GET', 'path' => '/profile/{username}', 'handler' => [ProfileController::class, 'show']],
    ['method' => 'GET', 'path' => '/profile', 'handler' => [ProfileController::class, 'myProfile']],
    ['method' => 'POST', 'path' => '/profile/avatar', 'handler' => [ProfileController::class, 'uploadAvatar']],
    ['method' => 'PUT', 'path' => '/profile', 'handler' => [ProfileController::class, 'update']],
    ['method' => 'GET', 'path' => '/friends', 'handler' => [FriendsController::class, 'index']],
    ['method' => 'GET', 'path' => '/friends/search', 'handler' => [FriendsController::class, 'search']],
    ['method' => 'POST', 'path' => '/friends/request/{userId}', 'handler' => [FriendsController::class, 'sendRequest']],
    ['method' => 'POST', 'path' => '/friends/accept/{requestId}', 'handler' => [FriendsController::class, 'acceptRequest']],
    ['method' => 'POST', 'path' => '/friends/reject/{requestId}', 'handler' => [FriendsController::class, 'rejectRequest']],
    ['method' => 'DELETE', 'path' => '/friends/{friendId}', 'handler' => [FriendsController::class, 'remove']],
];