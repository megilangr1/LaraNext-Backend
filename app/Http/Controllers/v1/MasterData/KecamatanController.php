<?php

namespace App\Http\Controllers\v1\MasterData;

use App\Helpers\MainHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Kecamatan\StoreKecamatanRequest;
use App\Http\Requests\Kecamatan\UpdateKecamatanRequest;
use App\Http\Resources\KecamatanResource;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Facades\DB;

class KecamatanController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    #[Authorize('viewAny', Kecamatan::class)]
    public function index(Request $request)
    {
        try {
            $data = new Kecamatan();

            if ($request->search) {
                $data = $data->where(function ($q) use ($request) {
                    return $q->where('nama_kecamatan', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('kode_kecamatan', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('keterangan', 'LIKE', '%' . $request->search . '%');
                });
            }

            $data = $this->applySort($data, $request, [
                'id',
                'kode_kecamatan',
                'nama_kecamatan',
                'keterangan',
                'created_at',
            ])->paginate(10);

            return $this->sendResponse((new MainHelper)->paginatedResponse($data, KecamatanResource::class), 'KECAMATAN200');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Display a listing for reference (no pagination).
     */
    public function list(Request $request)
    {
        try {
            $data = new Kecamatan();

            if ($request->search) {
                $data = $data->where(function ($q) use ($request) {
                    return $q->where('nama_kecamatan', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('kode_kecamatan', 'LIKE', '%' . $request->search . '%');
                });
            }

            $data = $data->orderBy('nama_kecamatan', 'ASC')->get();

            return $this->sendResponse(KecamatanResource::collection($data), 'KECAMATAN200');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    #[Authorize('create', Kecamatan::class)]
    public function store(StoreKecamatanRequest $request)
    {
        try {
            $data = $request->validated();

            $create = DB::transaction(function () use ($data, $request) {
                return Kecamatan::create([
                    'kode_kecamatan' => $data['kode_kecamatan'],
                    'nama_kecamatan' => $data['nama_kecamatan'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]);
            });

            return $this->sendResponse(new KecamatanResource($create), 'KECAMATAN201');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Display the specified resource.
     */
    #[Authorize('view', 'kecamatan')]
    public function show(Kecamatan $kecamatan)
    {
        try {
            return $this->sendResponse(new KecamatanResource($kecamatan), 'KECAMATAN202');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    #[Authorize('update', 'kecamatan')]
    public function update(UpdateKecamatanRequest $request, Kecamatan $kecamatan)
    {
        try {
            $data = $request->validated();

            $updateData = $data;

            $update = DB::transaction(function () use ($updateData, $kecamatan) {
                $kecamatan->update($updateData);
                return $kecamatan;
            });

            return $this->sendResponse(new KecamatanResource($update), 'KECAMATAN203');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Authorize('delete', 'kecamatan')]
    public function destroy(Kecamatan $kecamatan)
    {
        try {
            DB::transaction(function () use ($kecamatan) {
                return $kecamatan->delete();
            });

            return $this->sendResponse(null, 'KECAMATAN204');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }
}
