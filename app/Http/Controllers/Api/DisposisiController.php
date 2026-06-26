<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DisposisiRequest;
use App\Http\Resources\DisposisiResource;
use App\Models\Disposisi;
use App\Services\DisposisiService;
use Illuminate\Http\Request;

class DisposisiController extends Controller
{
    public function __construct(protected DisposisiService $service) {}

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'prioritas', 'to_user_id']);

        return DisposisiResource::collection($this->service->list($request->integer('per_page', 15), $filters));
    }

    public function store(DisposisiRequest $request)
    {
        $disposisi = $this->service->kirim($request->validated());

        return DisposisiResource::make($disposisi)->response()->setStatusCode(201);
    }

    public function tindakLanjut(Request $request, Disposisi $disposisi)
    {
        $data = $request->validate([
            'status_tindak_lanjut' => ['required', 'in:menunggu,proses,selesai'],
            'catatan' => ['nullable', 'string'],
        ]);

        return DisposisiResource::make($this->service->tindakLanjut($disposisi->id, $data));
    }
}
