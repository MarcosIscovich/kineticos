<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    /**
     * Get current tenant information including visual branding tokens.
     */
    public function show(Request $request): JsonResponse
    {
        $slug = $request->query('slug', 'en-movimiento');
        $tenant = Tenant::where('slug', $slug)->first();

        if (!$tenant) {
            return response()->json([
                'error' => 'Tenant no encontrado',
                'slug' => $slug,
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
            'primary_color' => $tenant->primary_color ?? '#FF6B00',
            'bg_color' => $tenant->bg_color ?? '#090D16',
            'surface_color' => $tenant->surface_color ?? '#111827',
            'accent_color' => $tenant->accent_color ?? '#10B981',
            'logo_url' => $tenant->logo_url,
            'website_url' => $tenant->website_url,
            'has_public_landing' => (bool) $tenant->has_public_landing,
            'ai_injury_suggestions_enabled' => (bool) ($tenant->ai_injury_suggestions_enabled ?? true),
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

    /**
     * Serve dynamic PWA manifest.webmanifest tailored to the tenant's brand, colors, and logo.
     */
    public function manifest(string $slug): JsonResponse
    {
        $tenant = Tenant::where('slug', $slug)->first();

        $name = $tenant?->brand_name ? "{$tenant->brand_name} | KineticOS" : 'KineticOS — Plataforma para Gimnasios';
        $shortName = $tenant?->brand_name ?: 'KineticOS';
        $themeColor = $tenant?->primary_color ?: '#06B6D4';
        $bgColor = $tenant?->bg_color ?: '#090D16';
        $iconSrc = ($tenant?->logo_url && str_starts_with($tenant->logo_url, 'http'))
            ? $tenant->logo_url
            : '/logoEnMovimiento.png';

        return response()->json([
            'name' => $name,
            'short_name' => $shortName,
            'description' => 'Control de turnos, rutinas guiadas y seguimiento inteligente para tu gimnasio.',
            'start_url' => "/?tenant={$slug}&mode=pwa",
            'display' => 'standalone',
            'background_color' => $bgColor,
            'theme_color' => $themeColor,
            'orientation' => 'portrait-primary',
            'icons' => [
                [
                    'src' => $iconSrc,
                    'sizes' => '192x192',
                    'type' => 'image/png',
                    'purpose' => 'any maskable',
                ],
                [
                    'src' => $iconSrc,
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'any maskable',
                ],
            ],
        ])->header('Content-Type', 'application/manifest+json');
    }

    /**
     * Update tenant branding colors, logo, and optional AI injury suggestion flag (Admin/Staff).
     */
    public function updateBranding(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'brand_name' => 'nullable|string|max:100',
            'primary_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'bg_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'surface_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'logo_url' => 'nullable|string|max:350000',
            'website_url' => 'nullable|url|max:255',
            'has_public_landing' => 'nullable|boolean',
            'ai_injury_suggestions_enabled' => 'nullable|boolean',
        ]);

        $user = $request->user();
        $tenant = $user->tenant_id
            ? Tenant::find($user->tenant_id)
            : Tenant::where('slug', 'en-movimiento')->first();

        if (!$tenant) {
            return response()->json(['success' => false, 'message' => 'Gimnasio no encontrado.'], 404);
        }

        $tenant->update([
            'brand_name' => $validated['brand_name'] ?? $tenant->brand_name,
            'primary_color' => strtoupper($validated['primary_color']),
            'bg_color' => strtoupper($validated['bg_color']),
            'surface_color' => strtoupper($validated['surface_color']),
            'accent_color' => strtoupper($validated['accent_color']),
            'logo_url' => array_key_exists('logo_url', $validated) ? $validated['logo_url'] : $tenant->logo_url,
            'website_url' => array_key_exists('website_url', $validated) ? $validated['website_url'] : $tenant->website_url,
            'has_public_landing' => $validated['has_public_landing'] ?? $tenant->has_public_landing,
            'ai_injury_suggestions_enabled' => $validated['ai_injury_suggestions_enabled'] ?? $tenant->ai_injury_suggestions_enabled,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Identidad visual actualizada en la base de datos.',
            'tenant' => $tenant->fresh(),
        ]);
    }
}
