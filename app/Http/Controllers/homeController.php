<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use App\Http\Controllers\GalleryController;

class homeController extends Controller
{
    public function index()
    {
        $galleryController = new GalleryController();
        $galleryItems = $galleryController->getGalleryData();
        $donations = Donation::where('is_public', true)->orderByDesc('date')->paginate(10);

        return view('home/index', [
            'title' => 'Yayasan Tunas Daya Loka Indonesia',
            'galleryItems' => $galleryItems
        ], compact('donations'));
    }
}
