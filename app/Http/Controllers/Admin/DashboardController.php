<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPosts = Post::query()->count();
        $totalMaterials = TeachingMaterial::query()->count();
        $totalDownloads = (int) TeachingMaterial::query()->sum('download_count');
        $totalPrograms = StudyProgram::query()->count();

        $latestMaterials = TeachingMaterial::query()
            ->with('studyProgram')
            ->latest()
            ->take(5)
            ->get();

        $topMaterials = TeachingMaterial::query()
            ->with('studyProgram')
            ->orderByDesc('download_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPosts',
            'totalMaterials',
            'totalDownloads',
            'totalPrograms',
            'latestMaterials',
            'topMaterials'
        ));
    }
}
