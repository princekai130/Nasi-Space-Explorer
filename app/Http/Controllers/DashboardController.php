<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Planet;
use App\Models\Article;
use App\Models\Favorite;

class DashboardController extends Controller
{
    public function index()
    {
        $userCount = User::count();
        $planetCount = Planet::count();
        $articleCount = Article::count();
        $favoriteCount = Favorite::count();

        return view('admin.dashboard', compact(
            'userCount',
            'planetCount',
            'articleCount',
            'favoriteCount'
        ));
    }
}
