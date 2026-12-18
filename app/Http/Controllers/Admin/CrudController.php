<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class CrudController extends Controller
{
    private function cfg(string $res): array
    {
        $c = config("admin.resources.$res");
        abort_unless($c, 404);
        return $c;
    }
    private function rules(array $c, $item = null): array
    {
        // Berkas wajib saat menambah data, opsional saat mengubah.
        return collect($c['fields'])->map(fn ($f) => ($f['type'] ?? '') === 'file'
            ? ($item ? 'nullable|' : 'required|') . $f['rules']
            : $f['rules'])->all();
    }
    private function isUpload(array $f): bool { return in_array($f['type'] ?? '', ['image', 'file'], true); }

    /** Susun data simpan, termasuk unggah gambar/berkas (disimpan di public/uploads/<dir>). */
    private function payload(Request $r, array $c, $item = null): array
    {
        $data = $r->validate($this->rules($c, $item));
        foreach ($c['fields'] as $k => $f) {
            if (!$this->isUpload($f)) continue;
            unset($data[$k]);
            if ($r->hasFile($k)) {
                $file = $r->file($k);
                // Berkas PDF diberi nama dari judul agar nama unduhannya mudah dikenali.
                $base = $f['type'] === 'file' ? Str::slug($data['judul'] ?? 'dokumen') . '-' . Str::random(6) : Str::random(14);
                $name = $base . '.' . $file->extension();
                $file->move(public_path('uploads/' . $f['dir']), $name);
                $data[$k] = 'uploads/' . $f['dir'] . '/' . $name;
                if ($item && $item->$k && str_starts_with($item->$k, 'uploads/')) @unlink(public_path($item->$k));
            }
        }
        return $data;
    }

    public function index(Request $r, string $res)
    {
        $c = $this->cfg($res);
        $q = $c['model']::query();

        if (($s = trim((string) $r->query('q', ''))) !== '') {
            $like = '%' . $s . '%';
            $q->where(function ($w) use ($c, $like) { foreach ($c['search'] as $col) $w->orWhere($col, 'like', $like); });
        }
        foreach (array_keys($c['filters'] ?? []) as $col) {
            $v = $r->query($col);
            if ($v !== null && $v !== '') $q->where($col, $v);
        }
        if (isset($c['date'])) {
            if ($r->filled('dari'))   $q->whereDate($c['date'], '>=', $r->query('dari'));
            if ($r->filled('sampai')) $q->whereDate($c['date'], '<=', $r->query('sampai'));
        }

        $sort = array_key_exists((string) $r->query('sort'), $c['columns']) ? $r->query('sort') : $c['order'][0];
        $dir  = $r->query('sort') ? ($r->query('dir') === 'asc' ? 'asc' : 'desc') : $c['order'][1];
        isset($c['sort_raw'][$sort])
            ? $q->orderByRaw($c['sort_raw'][$sort] . ' ' . $dir)
            : $q->orderBy($sort, $dir);
        $q->orderByDesc('id');

        if ($r->query('export') === 'csv' && isset($c['export'])) return $this->csv($q, $c, $res);

        $opts = [];
        foreach (array_keys($c['filters'] ?? []) as $col) {
            $opts[$col] = $c['model']::query()->whereNotNull($col)->distinct()->orderBy($col)->pluck($col);
        }
        $rows = $q->paginate(15)->withQueryString();
        return view('admin.index', compact('res', 'c', 'rows', 'sort', 'dir', 'opts'));
    }

    private function csv($q, array $c, string $res)
    {
        $cols = $c['export'];
        $safe = function ($v) {
            if ($v instanceof Carbon) $v = $v->format('Y-m-d');
            $v = (string) $v;
            return ($v !== '' && strpbrk($v[0], "=+-@\t\r") !== false) ? "'" . $v : $v;  // cegah formula injection di Excel
        };
        return response()->streamDownload(function () use ($q, $cols, $safe) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, $cols);
            foreach ($q->cursor() as $row) fputcsv($o, array_map(fn ($k) => $safe($row->$k), $cols));
            fclose($o);
        }, $res . '-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function create(string $res)
    {
        $c = $this->cfg($res);
        return view('admin.form', ['res' => $res, 'c' => $c, 'item' => new $c['model']]);
    }
    public function store(Request $r, string $res)
    {
        $c = $this->cfg($res);
        $c['model']::create($this->payload($r, $c));
        return redirect()->route('admin.crud.index', $res)->with('ok', 'Data berhasil disimpan.');
    }
    public function edit(string $res, int $id)
    {
        $c = $this->cfg($res);
        return view('admin.form', ['res' => $res, 'c' => $c, 'item' => $c['model']::findOrFail($id)]);
    }
    public function update(Request $r, string $res, int $id)
    {
        $c = $this->cfg($res);
        $item = $c['model']::findOrFail($id);
        $item->update($this->payload($r, $c, $item));
        return redirect()->route('admin.crud.index', $res)->with('ok', 'Perubahan disimpan.');
    }
    public function destroy(string $res, int $id)
    {
        $c = $this->cfg($res);
        $item = $c['model']::findOrFail($id);
        foreach ($c['fields'] as $k => $f) {
            if ($this->isUpload($f) && $item->$k && str_starts_with($item->$k, 'uploads/')) @unlink(public_path($item->$k));
        }
        $item->delete();
        return back()->with('ok', 'Data dihapus.');
    }

    /** Ubah status laporan langsung dari tabel. */
    public function status(Request $r, int $id)
    {
        $d = $r->validate(['status' => 'required|in:pending,diproses,selesai']);
        \App\Models\IncidentReport::findOrFail($id)->update($d);
        return back()->with('ok', 'Status laporan diperbarui.');
    }
}
