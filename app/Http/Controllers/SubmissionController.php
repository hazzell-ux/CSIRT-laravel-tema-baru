<?php
namespace App\Http\Controllers;
use App\Models\{ForumThread, IncidentReport};
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function report(Request $r)
    {
        $d = $r->validate([
            'pelapor' => 'required|string|max:200',
            'tlp' => 'required|in:TLP:RED,TLP:AMBER,TLP:GREEN',
            'kritikalitas' => 'required|in:P1,P2,P3',
            'jenis' => 'required|string|max:150',
            'kronologi' => 'required|string|max:5000',
        ]);
        $rep = IncidentReport::create([
            'instansi' => $d['pelapor'], 'tlp' => $d['tlp'], 'prioritas' => $d['kritikalitas'],
            'jenis' => $d['jenis'], 'kronologi' => $d['kronologi'], 'status' => 'pending',
            'tanggal' => now()->toDateString(), 'ip' => $r->ip(),
        ]);
        return response()->json(['code' => $rep->code, 'message' => 'Laporan diterima dengan nomor ' . $rep->code . '.'], 201);
    }

    public function forum(Request $r)
    {
        $d = $r->validate([
            'nama' => 'required|string|max:150', 'instansi' => 'required|string|max:200',
            'email' => 'required|email|max:200', 'kategori' => 'required|string|max:120',
            'judul' => 'required|string|max:300', 'isi' => 'required|string|max:5000',
        ]);
        ForumThread::create($d);
        return response()->json(['message' => 'Laporan berhasil ditambahkan ke papan forum.'], 201);
    }
}
