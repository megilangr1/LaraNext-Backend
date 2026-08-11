<?php

namespace App\Http\Controllers\v1\Reference;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RolesController extends BaseController
{
    public function list(Request $request)
    {
        try {
            $data = new Role();
            $data = $data->where('name', '!=', 'MeGGi');
            $data = $data->orderBy('name', 'ASC')->get()->pluck('name');

            return $this->sendResponse($data);
        } catch (\Throwable $th) {
            return $this->sendErrorFromException($th);
        }
    }
}
