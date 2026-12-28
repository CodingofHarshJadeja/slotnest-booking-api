<?php

namespace App\Http\Controllers;

use App\Models\Service;

class SiteController extends Controller
{
    public function home()
    {
        return view('home', ['services' => $this->active()->take(4)]);
    }

    public function services()
    {
        return view('services', ['services' => $this->active()]);
    }

    private function active()
    {
        return Service::where('is_active', true)->orderBy('price')->get();
    }
}
