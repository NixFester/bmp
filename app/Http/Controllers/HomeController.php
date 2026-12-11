<?php

namespace App\Http\Controllers;

use App\Services\PublicHomeCache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $data = PublicHomeCache::getHomeData();

        return view('welcome', [
            'publicPrograms' => $data['publicPrograms'],
            'legalDocuments' => $data['legalDocuments'],
            'publicGalleries' => $data['publicGalleries'],
        ]);
    }
}
