<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Alert, Article, ForumThread, IncidentReport};

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total' => IncidentReport::count(),
            'pending' => IncidentReport::where('status', '!=', 'selesai')->count(),
            'selesai' => IncidentReport::where('status', 'selesai')->count(),
            'p1' => IncidentReport::where('prioritas', 'P1')->where('status', '!=', 'selesai')->count(),
            'alerts' => Alert::count(), 'articles' => Article::count(), 'threads' => ForumThread::count(),
            'latest' => IncidentReport::latest('id')->limit(8)->get(),
        ]);
    }
}
