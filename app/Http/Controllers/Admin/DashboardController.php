<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Photo;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'photos' => Photo::query()
                ->withCount(['likes', 'comments'])
                ->orderByDesc('id')
                ->get(),
            'comments' => Comment::query()
                ->with('photo')
                ->latest()
                ->get(),
            'categories' => Photo::query()
                ->orderBy('category')
                ->distinct()
                ->pluck('category'),
        ]);
    }
}
