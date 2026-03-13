<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        return view('home.index');
    }

    /**
     * Display the about page.
     */
    public function about()
    {
        return view('about.index');
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        return view('contact.index');
    }
}
