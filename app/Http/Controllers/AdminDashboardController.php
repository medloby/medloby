<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\TreatmentPackage;
use App\Services\AdminDashboardMetrics;
use App\Services\PlatformAdminAudit;
use App\Services\PrivacyPublication;
use App\Services\ReleaseConfiguration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

final class AdminDashboardController extends Controller
{
    public function workspace(Request $request): Response
    {
        $view = $request->user()->isVerifiedPlatformAdmin() ? 'platform-admin-workspace' : 'platform-support-workspace';

        return response()->view($view)->header('Cache-Control', 'private, no-store');
    }

    public function show(AdminDashboardMetrics $metrics): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $metrics->overview()])->header('Cache-Control', 'private, no-store');
    }

    public function analytics(AdminDashboardMetrics $metrics): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $metrics->analytics()])->header('Cache-Control', 'private, no-store');
    }

    public function clinicPackages(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'required', Rule::in(['active', 'inactive'])],
            'page' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $packages = TreatmentPackage::query()
            ->select('id', 'business_id', 'branch_id', 'name', 'price', 'currency', 'is_active', 'is_offer_enabled', 'valid_until')
            ->with(['business:id,name', 'branch:id,name'])
            ->whereRelation('business', 'type', 'clinic')
            ->when(isset($filters['status']), fn ($query) => $query->where('is_active', $filters['status'] === 'active'))
            ->latest('id')->paginate(25)
            ->through(fn (TreatmentPackage $package) => [
                'id' => $package->id,
                'title' => $package->name,
                'clinic' => $package->business?->name,
                'branch' => $package->branch?->name,
                'amount' => $package->price,
                'currency' => $package->currency,
                'status' => $package->is_active ? 'active' : 'inactive',
                'offer_enabled' => $package->is_offer_enabled,
                'valid_until' => $package->valid_until?->toDateString(),
            ]);

        return response()->json(['success' => true, 'data' => $packages])->header('Cache-Control', 'private, no-store');
    }

    public function offers(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'required', Rule::in(['pending', 'accepted', 'rejected', 'expired'])],
            'page' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $offers = Offer::query()
            ->select('id', 'business_id', 'branch_id', 'title', 'amount', 'currency', 'status', 'valid_until')
            ->with(['business:id,name', 'branch:id,name'])
            ->when(isset($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->latest('id')->paginate(25)
            ->through(fn (Offer $offer) => [
                'id' => $offer->id,
                'title' => $offer->title,
                'clinic' => $offer->business?->name,
                'branch' => $offer->branch?->name,
                'amount' => $offer->amount,
                'currency' => $offer->currency,
                'status' => $offer->status,
                'valid_until' => $offer->valid_until?->toISOString(),
            ]);

        return response()->json(['success' => true, 'data' => $offers])->header('Cache-Control', 'private, no-store');
    }

    public function operations(ReleaseConfiguration $release, PrivacyPublication $privacy): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $release->operationSummary(app('migrator'), $privacy),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function audit(Request $request, PlatformAdminAudit $audit): JsonResponse
    {
        $filters = $request->validate([
            'source' => ['sometimes', 'required', Rule::in(PlatformAdminAudit::SOURCES)],
            'page' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $audit->recent($filters['source'] ?? null),
        ])->header('Cache-Control', 'private, no-store');
    }
}
