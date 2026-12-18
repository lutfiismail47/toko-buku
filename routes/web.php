<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;

Route::get("/", [HomeController::class, "index"])->name("home");
Route::get("/katalog", [BookController::class, "index"])->name("catalog");

Route::prefix("admin")
    ->name("admin.")
    ->group(function () {
        // Halaman & proses login admin
        Route::get("/login", [
            AdminAuthController::class,
            "showLoginForm",
        ])->name("login");
        Route::post("/login", [AdminAuthController::class, "login"])
            ->middleware("throttle:5,1")
            ->name("login.submit");

        // Area khusus admin yang wajib login
        Route::middleware("admin.auth")->group(function () {
            Route::post("/logout", [
                AdminAuthController::class,
                "logout",
            ])->name("logout");

            Route::get("/dashboard", function () {
                return view("admin.dashboard");
            })->name("dashboard");

            // Route kelola buku, kategori, pesanan, pelanggan bisa ditaruh di sini
        });
    });
