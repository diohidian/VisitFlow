<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Entity;

class EntityController extends Controller
{
    // fungsi untuk mendapatkan semua data entity (instansi) yang ada di database
    public function index()
    {
        $data = Entity::get();

        return response()->json($data);
    }

    //
}
