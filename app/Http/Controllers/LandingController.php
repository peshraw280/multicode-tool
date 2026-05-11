<?php

namespace App\Http\Controllers;

use App\Models\NavLink;
use App\Models\QrCode;
use App\Models\SiteText;
use App\Models\Staff;
use App\Models\User;
use App\Support\PlanCatalog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class LandingController extends Controller
{
    public function index(Request $request): View
    {
        $siteTexts = [];
        $staffMembers = collect();
        $navLinks = collect();
        $selectedPlanKey = $request->query('plan')
            ? PlanCatalog::normalize((string) $request->query('plan'))
            : PlanCatalog::GOLD;
        $stats = [
            'total_users' => 0,
            'total_codes' => 0,
            'code_types' => 0,
            'active_creators' => 0,
        ];

        $databaseAvailable = false;
        try {
            DB::connection()->getPdo();
            $databaseAvailable = true;
        } catch (Throwable) {
            $databaseAvailable = false;
        }

        if ($databaseAvailable) {
            try {
                $siteTexts = SiteText::query()
                    ->get(['text_key', 'text_value'])
                    ->pluck('text_value', 'text_key')
                    ->toArray();
            } catch (Throwable $exception) {
                Log::warning('landing.site_texts_unavailable', [
                    'error' => $exception->getMessage(),
                ]);
            }

            try {
                $staffMembers = Staff::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();
            } catch (Throwable $exception) {
                Log::warning('landing.staff_unavailable', [
                    'error' => $exception->getMessage(),
                ]);
            }

            try {
                $navLinks = NavLink::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();
            } catch (Throwable $exception) {
                Log::warning('landing.nav_links_unavailable', [
                    'error' => $exception->getMessage(),
                ]);
            }

            try {
                $stats['total_users'] = User::query()->count();
            } catch (Throwable $exception) {
                Log::warning('landing.total_users_unavailable', [
                    'error' => $exception->getMessage(),
                ]);
            }

            try {
                $stats['total_codes'] = QrCode::query()->count();
                $stats['code_types'] = QrCode::query()
                    ->whereNotNull('type')
                    ->distinct()
                    ->count('type');
                $stats['active_creators'] = QrCode::query()
                    ->whereNotNull('user_id')
                    ->distinct()
                    ->count('user_id');
            } catch (Throwable $exception) {
                Log::warning('landing.qr_stats_unavailable', [
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return view('landing', [
            'siteTexts' => $siteTexts,
            'staffMembers' => $staffMembers,
            'navLinks' => $navLinks,
            'stats' => $stats,
            'plans' => PlanCatalog::all(),
            'databaseAvailable' => $databaseAvailable,
            'selectedPlanKey' => $selectedPlanKey,
            'showSignupRequested' => $request->boolean('show_signup') || $request->filled('plan'),
        ]);
    }
}
