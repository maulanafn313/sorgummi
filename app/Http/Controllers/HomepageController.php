<?php

namespace App\Http\Controllers;

use App\Models\Homepage;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        $homepages = Homepage::where('is_active', true)
            ->orderBy('display_order')
            ->get();

        return view('homepages.index', compact('homepages'));
    }
}
