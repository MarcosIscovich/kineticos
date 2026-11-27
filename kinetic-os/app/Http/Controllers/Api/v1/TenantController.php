<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    /**
     * Get current tenant information.
     */
    public function show(Request $request): JsonResponse
    {
        $slug = $request->query('slug', 'en-movimiento');
        $tenant = Tenant::where('slug', $slug)->first();

        if (!$tenant) {
            return response()->json([
                'error' => 'Tenant no encontrado',
                'slug' => $slug
            ], 404);
        }

        return response()->json([
            'id' => $tenant->id,
            'slug' => $tenant->slug,
            'brand_name' => $tenant->brand_name,
            'legal_name' => $tenant->legal_name,
            'location' => $tenant->location,
            'phone' => $tenant->phone,
            'alias_transfer' => $tenant->alias_transfer,
            'hourly_capacity_max' => $tenant->hourly_capacity_max,
            'primary_color' => $tenant->primary_color,
            'operating_hours' => [
                'days' => 'Lunes a Viernes',
                'morning' => '07:30 a 11:30 hs',
                'afternoon' => '15:00 a 22:00 hs',
            ],
            'head_coach' => [
                'name' => 'Lic. Matías Quiroga',
                'title' => 'Head Coach & Director',
            ],
        ]);
    }
}
