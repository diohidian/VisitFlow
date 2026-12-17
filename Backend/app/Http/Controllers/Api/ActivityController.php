<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    // mendapatkan semua data activity (kunjungan) yang ada di database
    public function index()
    {
        $data = Activity::get();

        return response()->json($data);
    }

    // fungsi untuk menyimpan data activity (kunjungan) baru ke database
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'entity_id' => ['required', 'string', 'exists:entities,id'],
            'sales_id' => [
                'required',
                'string',
                Rule::exists('users', 'id')->where(function (QueryBuilder $query): void {
                    $query->where('role', 'SALES')->where('is_active', true);
                }),
            ],
            'visit_date' => ['required', 'date'],
            'segment' => ['required', Rule::in(['B2G', 'B2B'])],
            'status' => ['required', Rule::in(Activity::STATUSES)],
        ]);

        $data = Activity::create($validated);

        return response()->json($data);
    }

    // fungsi untuk mengubah status kunjungan menjadi VISITED atau NOT_VISITED
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Activity::STATUSES)],
        ]);

        $data = Activity::findOrFail($id);
        $data->update($validated);

        return response()->json($data);
    }

    // fungsi untuk menghapus data activity (kunjungan) dari database
    public function delete($id): JsonResponse
    {
        $data = Activity::findOrFail($id);
        $data->delete();

        return response()->json($data);
    }
}
