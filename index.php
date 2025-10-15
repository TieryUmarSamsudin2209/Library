<?php

require 'controllers/AuthController.php';
require 'controllers/HomeController.php';
require 'controllers/BookController.php';

$server = $_SERVER["REQUEST_URI"];


if ($server == "/") {
    return HomeController::index();
}

if ($server == "/dashboard") {
    return HomeController::home();
}

if ($server == "/book") {
    return BookController::index();
}

if ($server == "/create-book") {
    $method = $_SERVER["REQUEST_METHOD"];
    if ($method == "GET") {
        return BookController::create();
    }
    return BookController::store();
}

// Tambahkan routing untuk edit, update, dan delete
if (preg_match('/^\/edit-book\/(\d+)$/', $server, $matches)) {
    $method = $_SERVER["REQUEST_METHOD"];
    if ($method == "GET") {
        return BookController::edit($matches[1]);
    }
    return BookController::update($matches[1]);
}

if (preg_match('/^\/delete-book\/(\d+)$/', $server, $matches)) {
    return BookController::delete($matches[1]);
}

if ($server == "/create-member") {

    $method = $_SERVER["REQUEST_METHOD"];

    if ($method == "GET") {

        return AuthController::register();
    }

    return AuthController::store();
}

if ($server == "/logout") {
    return AuthController::destroy();
}

if ($server == "/auth") {

    $method = $_SERVER["REQUEST_METHOD"];

    if ($method == "GET") {
        return AuthController::index();
    }

    return AuthController::auth();
}

return require "views/notFoundPage.php";