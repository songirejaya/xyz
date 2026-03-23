<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $images = Gallery::latest()->get(); // latest images
        return view('frontend.Gallery', compact('images'));
    }
}