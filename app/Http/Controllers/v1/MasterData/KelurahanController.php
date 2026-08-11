<?php

namespace App\Http\Controllers\v1\MasterData;

use App\Helpers\MainHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Kelurahan\StoreKelurahanRequest;
use App\Http\Requests\Kelurahan\UpdateKelurahanRequest;
use App\Http\Resources\KelurahanResource;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KelurahanController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    #[Authorize('viewAny', Kelurahan::class)]
    public function index(Request $request)
    {
        try {
            $data = new Kelurahan();

            $data = $data->with([
                'kecamatan'
            ]);

            if ($request->search) {
                $data = $data->where(function ($q) use ($request) {
                    return $q->where('nama_kelurahan', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('kode_kelurahan', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('keterangan', 'LIKE', '%' . $request->search . '%');
                });
            }

            if ($request->id_kecamatan) {
                $data = $data->whereHas('kecamatan', fn($q) => $q->where('uuid', '=', $request->id_kecamatan));
            }

            $data = $this->applySort($data, $request, [
                'id',
                'kode_kelurahan',
                'nama_kelurahan',
                'keterangan',
                'created_at',
            ])->paginate(10);

            return $this->sendResponse((new MainHelper)->paginatedResponse($data, KelurahanResource::class), 'KELURAHAN200');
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
            $data = new Kelurahan();

            $data = $data->with(['kecamatan']);

            if ($request->search) {
                $data = $data->where(function ($q) use ($request) {
                    return $q->where('nama_kelurahan', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('kode_kelurahan', 'LIKE', '%' . $request->search . '%');
                });
            }

            $data = $data->orderBy('nama_kelurahan', 'ASC')->get();

            return $this->sendResponse(KelurahanResource::collection($data), 'KELURAHAN200');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    #[Authorize('create', Kelurahan::class)]
    public function store(StoreKelurahanRequest $request)
    {
        try {
            $data = $request->validated();

            // Resolve uuid_kecamatan to id_kecamatan
            $kecamatan = Kecamatan::where('uuid', $data['id_kecamatan'])->firstOrFail();

            $checkKode = Kelurahan::where('id_kecamatan', '=', $kecamatan->id)->where('kode_kelurahan', '=', $data['kode_kelurahan'], 'and')->first();
            if ($checkKode) return $this->sendError(ValidationException::withMessages([
                'kode_kelurahan' => 'Kode Kelurahan sudah digunakan.'
            ])->errors(), 'V400', null, 422);


            $create = DB::transaction(function () use ($data, $kecamatan) {
                return Kelurahan::create([
                    'id_kecamatan' => $kecamatan->id,
                    'kode_kelurahan' => $data['kode_kelurahan'],
                    'nama_kelurahan' => $data['nama_kelurahan'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]);
            });

            return $this->sendResponse(new KelurahanResource($create), 'KELURAHAN201');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Display the specified resource.
     */
    #[Authorize('view', 'kelurahan')]
    public function show(Kelurahan $kelurahan)
    {
        try {
            $kelurahan->load(['kecamatan']);

            return $this->sendResponse(new KelurahanResource($kelurahan), 'KELURAHAN202');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    #[Authorize('update', 'kelurahan')]
    public function update(UpdateKelurahanRequest $request, Kelurahan $kelurahan)
    {
        try {
            $data = $request->validated();

            $updateData = $data;
            if (isset($data['id_kecamatan'])) {
                $kecamatan = Kecamatan::where('uuid', $data['id_kecamatan'])->firstOrFail();
                $updateData['id_kecamatan'] = $kecamatan->id;
            }

            $checkKode = Kelurahan::where('id_kecamatan', '=', $updateData['id_kecamatan'] ?? $kelurahan->id_kecamatan)->where('kode_kelurahan', '=', $updateData['kode_kelurahan'] ?? $kelurahan->kode_kelurahan, 'and')->where('id', '!=', $kelurahan->id, 'and')->first();
            if ($checkKode) return $this->sendError(ValidationException::withMessages([
                'kode_kelurahan' => 'Kode Kelurahan sudah digunakan.'
            ])->errors(), 'V400', null, 422);

            $update = DB::transaction(function () use ($updateData, $kelurahan) {
                $kelurahan->update($updateData);
                return $kelurahan;
            });

            return $this->sendResponse(new KelurahanResource($update), 'KELURAHAN203');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Authorize('delete', 'kelurahan')]
    public function destroy(Kelurahan $kelurahan)
    {
        try {
            DB::transaction(function () use ($kelurahan) {
                return $kelurahan->delete();
            });

            return $this->sendResponse(null, 'KELURAHAN204');
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }
}
