<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home() {
        return view('home');
    }

    public function about() {
        return view('about');
    }

    public function portfolio() {
        return view('portfolio');
    }

    public function cv() {
        return view('cv');
    }

    public function contact() {
        return view('contact');
    }
}
