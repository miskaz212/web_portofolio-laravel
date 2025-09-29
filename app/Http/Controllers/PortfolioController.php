<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $featured = Project::where('featured', true)->get();
        $projects = Project::latest()->paginate(9);
        return view('portfolio.index', compact('featured','projects'));
    }
   public function all()
    {
        $projects = Project::latest()->paginate(12); // semua project, 12 per halaman
        return view('portfolio.all', compact('projects'));
    }
    public function show($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        return view('portfolio.show', compact('project'));
    }
}
