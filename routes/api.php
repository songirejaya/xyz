<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Models\Gallery;

Route::get('/gallery', function () {
   return Gallery::all();
});