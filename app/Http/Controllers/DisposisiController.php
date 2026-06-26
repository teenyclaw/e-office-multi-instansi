<?php

namespace App\Http\Controllers;

use App\Http\Requests\DisposisiRequest;
use App\Models\Disposisi;
use App\Services\DisposisiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisposisiController extends Controller
{
    public function __construct(protected DisposisiService $service) {}

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'prioritas']);

        // Staff hanya melihat disposisi yang ditujukan kepadanya.
        if (! Auth::user()->can('disposisi.create')) {
            $filters['to_user_id'] = Auth::id();
        }

        $disposisi = $this->service->list(10, $filters);

        return view('disposisi.index', compact('disposisi', 'filters'));
    }

    public function show(Disposisi $disposisi)
    {
        $disposisi->load(['suratMasuk.lampirans', 'pengirim', 'penerima', 'children.penerima']);

        return view('disposisi.show', compact('disposisi'));
    }

    public function store(DisposisiRequest $request)
    {
        $this->service->kirim($request->validated());

        return back()->with('success', 'Disposisi berhasil dikirim.');
    }

    public function tindakLanjut(Request $request, Disposisi $disposisi)
    {
        if ($disposisi->to_user_id !== Auth::id() && ! Auth::user()->isSuperAdmin()) {
            abort(403, 'Anda bukan penerima disposisi ini.');
        }

        $data = $request->validate([
            'status_tindak_lanjut' => ['required', 'in:menunggu,proses,selesai'],
            'catatan' => ['nullable', 'string'],
        ]);

        $this->service->tindakLanjut($disposisi->id, $data);

        return back()->with('success', 'Tindak lanjut disposisi diperbarui.');
    }
}
