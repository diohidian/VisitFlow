<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class SalesController extends Controller
{
    public function index(): JsonResponse
    {
        $sales = User::query()
            ->where('role', 'SALES')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($sales);
    }
}
