<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\GalleryController;

class homeController extends Controller
{
    public function index()
    {
        $galleryController = new GalleryController();
        $galleryItems = $galleryController->getGalleryData();

        return view('home/index', [
            'title' => 'Yayasan Tunas Daya Loka Indonesia',
            'galleryItems' => $galleryItems
        ]);
    }
}
