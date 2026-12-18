<?php
namespace App\Http\Controllers;
use App\Models\{Alert, Article, ForumThread, IncidentReport, SopDocument, TeamMember};

class PageController extends Controller
{
    public function beranda() { return view('pages.beranda'); }
    public function profil()
    {
        $team = TeamMember::orderBy('urutan')->orderBy('id')->get();
        return view('pages.profil', compact('team'));
    }

    public function pantau()
    {
        $reports = IncidentReport::orderByDesc('tanggal')->orderByDesc('code')->limit(3000)->get()
            ->map(fn ($r) => [
                'id' => $r->code, 'date' => $r->tanggal->format('Y-m-d'), 'instansi' => $r->instansi,
                'jenis' => $r->jenis, 'prioritas' => $r->prioritas, 'status' => $r->status,
            ])->values();
        return view('pages.pantau', compact('reports'));
    }

    public function peringatan()
    {
        $alerts = Alert::orderByDesc('published_at')->orderBy('id')->get();
        return view('pages.peringatan', compact('alerts'));
    }

    public function edukasi()
    {
        $articles = Article::orderBy('sort_order')->orderBy('id')->get();
        $kategoriLabel = ['berita' => 'Berita', 'edukasi' => 'Edukasi', 'panduan' => 'Panduan', 'regulasi' => 'Regulasi & Laporan'];
        $sops = $this->sops('edukasi');
        return view('pages.edukasi', compact('articles', 'kategoriLabel', 'sops'));
    }

    public function hubungi()
    {
        $threads = ForumThread::latest()->limit(20)->get();
        $sops = $this->sops('hubungi');
        return view('pages.hubungi', compact('threads', 'sops'));
    }

    private function sops(string $halaman)
    {
        return SopDocument::where('halaman', $halaman)->orderBy('urutan')->orderBy('id')->get();
    }
}
