<?php
use Illuminate\Support\Facades\Route;

// Landing page; the web app lives at /app/index.html
Route::get('/', fn () => redirect('/home/index.html'));
