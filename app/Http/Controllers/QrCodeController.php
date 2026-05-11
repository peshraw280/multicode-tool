<?php

namespace App\Http\Controllers;

use App\Models\NavLink;
use App\Models\PlanChangeRequest;
use App\Models\QrCode;
use App\Models\QrCodeScanEvent;
use App\Support\PlanCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class QrCodeController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();
        if ($user->is_admin && request()->routeIs('home')) {
            return redirect()->route('admin.plan-requests.index');
        }

        $plan = PlanCatalog::forUser($user);
        $databaseAvailable = true;

        // Get the last 5 generated codes to show in History tab
        $history = collect();
        $navLinks = collect();
        $billingRequests = collect();

        try {
            $history = QrCode::query()
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
        } catch (Throwable $exception) {
            $databaseAvailable = false;
            Log::warning('home.history_unavailable', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);
        }

        try {
            $billingRequests = PlanChangeRequest::query()
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
        } catch (Throwable $exception) {
            $databaseAvailable = false;
            Log::warning('home.billing_requests_unavailable', [
                'user_id' => $user->id,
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
            $databaseAvailable = false;
            Log::warning('home.nav_links_unavailable', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return view('home', compact('history', 'navLinks', 'plan', 'databaseAvailable', 'billingRequests'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|string|max:50',
            'content' => 'required|string',
            'settings' => 'nullable',
        ]);

        $settings = $validated['settings'] ?? null;

        if (is_string($settings)) {
            $decoded = json_decode($settings, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw ValidationException::withMessages([
                    'settings' => 'The settings field must be valid JSON.',
                ]);
            }

            $settings = $decoded;
        }

        if (!is_null($settings) && !is_array($settings)) {
            throw ValidationException::withMessages([
                'settings' => 'The settings field must be an array or JSON object.',
            ]);
        }

        $user = $request->user();
        $plan = PlanCatalog::forUser($user);
        $type = strtolower((string) $validated['type']);

        if (!in_array($type, $plan['allowed_history_types'], true)) {
            return response()->json([
                'message' => "Your {$plan['label']} plan does not allow this feature yet.",
            ], 403);
        }

        $maxSavedCodes = $plan['max_saved_codes'];
        if (is_int($maxSavedCodes)) {
            $used = (int) $user->total_saved_codes;

            if ($used >= $maxSavedCodes) {
                return response()->json([
                    'message' => "You reached your {$plan['label']} plan lifetime limit ({$maxSavedCodes} items).",
                ], 422);
            }
        }

        if ($plan['key'] === PlanCatalog::GOLD && is_array($settings)) {
            $settings['colors'] = [
                'start' => '#000000',
                'middle' => '#000000',
                'end' => '#000000',
                'corners' => '#000000',
            ];
        }

        $publicToken = null;
        $qrType = strtolower((string) data_get($settings, 'qrType', ''));
        if ($type === 'qr' && $qrType === 'restaurant-menu') {
            $incomingToken = trim((string) data_get($settings, 'menu.publicToken', ''));
            if ($incomingToken !== '' && preg_match('/^[a-zA-Z0-9_-]{12,80}$/', $incomingToken) === 1) {
                $publicToken = $incomingToken;
            } else {
                $publicToken = $this->createPublicToken();
            }

            if (
                $publicToken !== null
                && QrCode::query()->where('public_token', $publicToken)->exists()
            ) {
                $publicToken = $this->createPublicToken();
            }

            data_set($settings, 'menu.publicToken', $publicToken);
            if (!data_get($settings, 'menu.hostedUrl')) {
                data_set($settings, 'menu.hostedUrl', route('menu.page', ['token' => $publicToken]));
            }
        }

        $qr = QrCode::create([
            'user_id' => $user->id,
            'public_token' => $publicToken,
            'type' => $validated['type'],
            'content' => $validated['content'],
            'settings' => $settings,
        ]);

        $user->increment('total_saved_codes');

        return response()->json([
            'success' => true,
            'id' => $qr->id,
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $user = $request->user();
        $plan = PlanCatalog::forUser($user);
        $limit = (int) $request->query('limit', 20);
        $planCap = (int) $plan['max_history_fetch'];
        $limit = max(1, min($limit, $planCap));

        $historyQuery = $this->buildHistoryQuery($request, $user->id);
        $history = $historyQuery
            ->latest()
            ->take($limit)
            ->get([
                'id',
                'public_token',
                'type',
                'content',
                'settings',
                'is_archived',
                'scan_count',
                'unique_scan_count',
                'last_scanned_at',
                'created_at',
            ]);

        return response()->json([
            'success' => true,
            'data' => $history,
        ]);
    }

    public function analytics(Request $request): JsonResponse
    {
        $user = $request->user();
        $qrCodes = QrCode::query()
            ->where('user_id', $user->id)
            ->get([
                'id',
                'type',
                'settings',
                'is_archived',
                'scan_count',
                'unique_scan_count',
                'last_scanned_at',
                'created_at',
            ]);

        $qrIds = $qrCodes->pluck('id')->all();
        $totalCodes = $qrCodes->count();
        $totalScans = (int) $qrCodes->sum('scan_count');
        $totalUniqueScans = (int) $qrCodes->sum('unique_scan_count');
        $averageScans = $totalCodes > 0 ? round($totalScans / $totalCodes, 2) : 0;
        $lastActivity = $qrCodes->max('last_scanned_at');

        $startDate = now()->startOfDay()->subDays(13);
        $dailyTrend = collect();
        for ($date = $startDate->copy(); $date->lte(now()); $date->addDay()) {
            $dailyTrend->push([
                'date' => $date->toDateString(),
                'label' => $date->format('M d'),
                'count' => 0,
            ]);
        }

        $deviceBreakdown = collect();
        $locationBreakdown = collect();

        if (!empty($qrIds)) {
            $events = QrCodeScanEvent::query()
                ->whereIn('qr_code_id', $qrIds)
                ->where('scanned_at', '>=', $startDate)
                ->get(['scan_date', 'device_type', 'country_code']);

            $trendMap = $events
                ->groupBy(static fn (QrCodeScanEvent $event): string => $event->scan_date->toDateString())
                ->map(static fn ($rows): int => $rows->count());

            $dailyTrend = $dailyTrend->map(function (array $row) use ($trendMap): array {
                $row['count'] = (int) ($trendMap[$row['date']] ?? 0);
                return $row;
            });

            $deviceBreakdown = $events
                ->groupBy('device_type')
                ->map(static fn ($rows, $device): array => [
                    'device' => $device,
                    'count' => $rows->count(),
                ])
                ->sortByDesc('count')
                ->values();

            $locationBreakdown = $events
                ->groupBy(static fn (QrCodeScanEvent $event): string => strtoupper((string) ($event->country_code ?: 'Unknown')))
                ->map(static fn ($rows, $country): array => [
                    'country' => $country,
                    'count' => $rows->count(),
                ])
                ->sortByDesc('count')
                ->values()
                ->take(8)
                ->values();
        }

        $topCodes = $qrCodes
            ->sortByDesc('scan_count')
            ->take(6)
            ->map(function (QrCode $qrCode): array {
                $settings = is_array($qrCode->settings) ? $qrCode->settings : [];
                $name = (string) data_get($settings, 'name', 'Untitled QR');

                return [
                    'id' => $qrCode->id,
                    'name' => $name,
                    'type' => $this->detectCategory($qrCode->type, $settings),
                    'scan_count' => (int) $qrCode->scan_count,
                    'unique_scan_count' => (int) $qrCode->unique_scan_count,
                    'last_scanned_at' => optional($qrCode->last_scanned_at)->toISOString(),
                    'is_archived' => (bool) $qrCode->is_archived,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'totals' => [
                'codes' => $totalCodes,
                'total_scans' => $totalScans,
                'unique_scans' => $totalUniqueScans,
                'average_scans_per_code' => $averageScans,
                'last_activity' => optional($lastActivity)->toISOString(),
                'active_codes' => (int) $qrCodes->where('is_archived', false)->count(),
                'archived_codes' => (int) $qrCodes->where('is_archived', true)->count(),
            ],
            'daily_trend' => $dailyTrend->values(),
            'device_breakdown' => $deviceBreakdown,
            'location_breakdown' => $locationBreakdown,
            'top_codes' => $topCodes,
        ]);
    }

    public function duplicate(Request $request, QrCode $qrCode): JsonResponse
    {
        $user = $request->user();
        if (!$this->isOwner($qrCode, (int) $user->id)) {
            return response()->json([
                'message' => 'Record not found.',
            ], 404);
        }

        $plan = PlanCatalog::forUser($user);
        $maxSavedCodes = $plan['max_saved_codes'];
        if (is_int($maxSavedCodes) && (int) $user->total_saved_codes >= $maxSavedCodes) {
            return response()->json([
                'message' => "You reached your {$plan['label']} plan lifetime limit ({$maxSavedCodes} items).",
            ], 422);
        }

        $settings = is_array($qrCode->settings) ? $qrCode->settings : [];
        $originalName = trim((string) data_get($settings, 'name', 'QR Record'));
        data_set($settings, 'name', $originalName . ' (Copy)');

        $publicToken = null;
        $duplicateContent = $qrCode->content;
        if ($this->detectCategory($qrCode->type, $settings) === 'restaurant-menu') {
            $publicToken = $this->createPublicToken();
            data_set($settings, 'menu.publicToken', $publicToken);
            $hostedUrl = route('menu.page', ['token' => $publicToken]);
            data_set($settings, 'menu.hostedUrl', $hostedUrl);

            $menuHostedEnabled = (bool) data_get($settings, 'menu.hostedEnabled', false);
            if ($menuHostedEnabled || str_contains((string) $duplicateContent, '/menu/')) {
                $duplicateContent = $hostedUrl;
            }
        }

        $duplicate = QrCode::query()->create([
            'user_id' => $user->id,
            'public_token' => $publicToken,
            'type' => $qrCode->type,
            'content' => $duplicateContent,
            'settings' => $settings,
            'is_archived' => false,
            'scan_count' => 0,
            'unique_scan_count' => 0,
            'last_scanned_at' => null,
        ]);

        $user->increment('total_saved_codes');

        return response()->json([
            'success' => true,
            'data' => $duplicate,
        ]);
    }

    public function archive(Request $request, QrCode $qrCode): JsonResponse
    {
        $user = $request->user();
        if (!$this->isOwner($qrCode, (int) $user->id)) {
            return response()->json([
                'message' => 'Record not found.',
            ], 404);
        }

        $data = $request->validate([
            'archived' => 'nullable|boolean',
        ]);

        $archived = array_key_exists('archived', $data)
            ? (bool) $data['archived']
            : !$qrCode->is_archived;

        $qrCode->update([
            'is_archived' => $archived,
        ]);

        return response()->json([
            'success' => true,
            'archived' => $archived,
        ]);
    }

    public function bulkDestroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => 'required|array|min:1|max:200',
            'ids.*' => 'integer',
        ]);

        $ids = collect($data['ids'])
            ->map(static fn ($value): int => (int) $value)
            ->filter(static fn (int $value): bool => $value > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return response()->json([
                'success' => true,
                'deleted' => 0,
            ]);
        }

        $deleted = QrCode::query()
            ->where('user_id', (int) $request->user()->id)
            ->whereIn('id', $ids)
            ->delete();

        return response()->json([
            'success' => true,
            'deleted' => $deleted,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $history = $this->buildHistoryQuery($request, (int) $request->user()->id)
            ->latest()
            ->limit(2000)
            ->get([
                'id',
                'type',
                'content',
                'settings',
                'is_archived',
                'scan_count',
                'unique_scan_count',
                'last_scanned_at',
                'created_at',
            ]);

        $fileName = 'qr-history-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($history) {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                return;
            }

            fputcsv($output, [
                'id',
                'name',
                'type',
                'status',
                'created_at',
                'scan_count',
                'unique_scan_count',
                'last_scanned_at',
                'content',
            ]);

            foreach ($history as $item) {
                $settings = is_array($item->settings) ? $item->settings : [];

                fputcsv($output, [
                    $item->id,
                    data_get($settings, 'name', 'QR Record'),
                    $this->detectCategory((string) $item->type, $settings),
                    $item->is_archived ? 'archived' : 'active',
                    optional($item->created_at)?->toDateTimeString(),
                    (int) $item->scan_count,
                    (int) $item->unique_scan_count,
                    optional($item->last_scanned_at)?->toDateTimeString(),
                    (string) $item->content,
                ]);
            }

            fclose($output);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function destroy(QrCode $qrCode): JsonResponse
    {
        if ((int) $qrCode->user_id !== (int) auth()->id()) {
            return response()->json([
                'message' => 'Record not found.',
            ], 404);
        }

        $qrCode->delete();

        return response()->json([
            'success' => true,
            'message' => 'History item deleted.',
        ]);
    }

    public function menuPage(Request $request, string $token): View
    {
        $qrCode = QrCode::query()
            ->where('public_token', $token)
            ->first();

        $profile = null;
        if ($qrCode) {
            $profile = data_get($qrCode->settings, 'menu.profile');
        }

        if (!$profile) {
            $profile = $this->decodeMenuPayload((string) $request->query('payload', ''));
        }

        if (!is_array($profile)) {
            abort(404);
        }

        if ($qrCode) {
            $this->recordMenuScan($qrCode, $request);
        }

        return view('menu.show', [
            'menu' => $this->normalizeMenuProfile($profile),
            'qrCode' => $qrCode,
            'menuUrl' => route('menu.page', ['token' => $token]),
        ]);
    }

    private function buildHistoryQuery(Request $request, int $userId)
    {
        $query = QrCode::query()->where('user_id', $userId);

        $status = strtolower((string) $request->query('status', 'all'));
        if ($status === 'active') {
            $query->where('is_archived', false);
        } elseif ($status === 'archived') {
            $query->where('is_archived', true);
        }

        $typeFilter = strtolower((string) $request->query('type', 'all'));
        if ($typeFilter !== '' && $typeFilter !== 'all') {
            if (in_array($typeFilter, ['qr', 'barcode', 'scanned'], true)) {
                $query->where('type', $typeFilter);
            } else {
                $query->where('type', 'qr')
                    ->where('settings', 'like', '%"qrType":"' . $typeFilter . '"%');
            }
        }

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function ($nested) use ($search) {
                $nested->where('content', 'like', '%' . $search . '%')
                    ->orWhere('settings', 'like', '%' . $search . '%');
            });
        }

        $dateFrom = trim((string) $request->query('date_from', ''));
        if ($dateFrom !== '') {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        $dateTo = trim((string) $request->query('date_to', ''));
        if ($dateTo !== '') {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query;
    }

    private function isOwner(QrCode $qrCode, int $userId): bool
    {
        return (int) $qrCode->user_id === $userId;
    }

    private function detectCategory(string $type, array $settings): string
    {
        $normalizedType = strtolower($type);
        if ($normalizedType === 'qr') {
            return strtolower((string) data_get($settings, 'qrType', 'qr'));
        }

        return $normalizedType;
    }

    private function createPublicToken(): string
    {
        do {
            $token = Str::lower(Str::random(28));
        } while (QrCode::query()->where('public_token', $token)->exists());

        return $token;
    }

    private function decodeMenuPayload(string $payload): ?array
    {
        $payload = trim($payload);
        if ($payload === '') {
            return null;
        }

        $normalized = str_replace(['-', '_'], ['+', '/'], $payload);
        $padding = strlen($normalized) % 4;
        if ($padding > 0) {
            $normalized .= str_repeat('=', 4 - $padding);
        }

        $decoded = base64_decode($normalized, true);
        if ($decoded === false) {
            return null;
        }

        $data = json_decode($decoded, true);
        if (!is_array($data)) {
            return null;
        }

        return $data;
    }

    private function normalizeMenuProfile(array $profile): array
    {
        $items = Arr::where((array) data_get($profile, 'items', []), static function ($item): bool {
            return is_array($item) && trim((string) data_get($item, 'name', '')) !== '';
        });

        $normalizedItems = array_values(array_map(static function (array $item): array {
            return [
                'name' => trim((string) data_get($item, 'name', 'Item')),
                'price' => trim((string) data_get($item, 'price', '')),
                'description' => trim((string) data_get($item, 'description', '')),
                'category' => trim((string) data_get($item, 'category', 'General')),
                'tags' => trim((string) data_get($item, 'tags', '')),
                'image' => trim((string) data_get($item, 'image', '')),
            ];
        }, $items));

        return [
            'restaurantName' => trim((string) data_get($profile, 'restaurantName', 'Restaurant')),
            'subtitle' => trim((string) data_get($profile, 'subtitle', 'Menu')),
            'contact' => trim((string) data_get($profile, 'contact', '')),
            'address' => trim((string) data_get($profile, 'address', '')),
            'hours' => trim((string) data_get($profile, 'hours', '')),
            'coverImage' => trim((string) data_get($profile, 'coverImage', '')),
            'primaryColor' => $this->sanitizeHexColor((string) data_get($profile, 'primaryColor', '#0f766e'), '#0f766e'),
            'bgColor' => $this->sanitizeHexColor((string) data_get($profile, 'bgColor', '#fff8ef'), '#fff8ef'),
            'textColor' => $this->sanitizeHexColor((string) data_get($profile, 'textColor', '#102a43'), '#102a43'),
            'template' => trim((string) data_get($profile, 'template', 'classic')),
            'items' => $normalizedItems,
            'actions' => [
                'orderUrl' => trim((string) data_get($profile, 'actions.orderUrl', '')),
                'whatsapp' => trim((string) data_get($profile, 'actions.whatsapp', '')),
                'instagram' => trim((string) data_get($profile, 'actions.instagram', '')),
                'website' => trim((string) data_get($profile, 'actions.website', '')),
                'mapUrl' => trim((string) data_get($profile, 'actions.mapUrl', '')),
            ],
        ];
    }

    private function recordMenuScan(QrCode $qrCode, Request $request): void
    {
        try {
            $now = now();
            $userAgent = Str::limit((string) $request->userAgent(), 512, '');
            $locale = Str::limit((string) $request->server('HTTP_ACCEPT_LANGUAGE', ''), 32, '');
            $countryCode = $this->detectCountryCode($locale);
            $visitorHash = hash(
                'sha256',
                implode('|', [
                    (string) $request->ip(),
                    strtolower($userAgent),
                ])
            );
            $ipHash = hash('sha256', (string) $request->ip());
            $device = $this->detectDeviceType($userAgent);
            $isUnique = !QrCodeScanEvent::query()
                ->where('qr_code_id', $qrCode->id)
                ->where('visitor_hash', $visitorHash)
                ->exists();

            QrCodeScanEvent::query()->create([
                'qr_code_id' => $qrCode->id,
                'scanned_at' => $now,
                'scan_date' => $now->toDateString(),
                'visitor_hash' => $visitorHash,
                'device_type' => $device,
                'locale' => $locale,
                'country_code' => $countryCode,
                'user_agent' => $userAgent,
                'referrer' => Str::limit((string) $request->headers->get('referer', ''), 512, ''),
                'ip_hash' => $ipHash,
            ]);

            $qrCode->increment('scan_count');
            if ($isUnique) {
                $qrCode->increment('unique_scan_count');
            }

            $qrCode->forceFill([
                'last_scanned_at' => $now,
            ])->save();
        } catch (Throwable $exception) {
            Log::warning('menu.scan_tracking_failed', [
                'qr_code_id' => $qrCode->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    private function detectDeviceType(string $userAgent): string
    {
        $ua = strtolower($userAgent);
        if ($ua === '') {
            return 'unknown';
        }

        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
            return 'tablet';
        }

        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'mobile';
        }

        if (str_contains($ua, 'bot') || str_contains($ua, 'crawl') || str_contains($ua, 'spider')) {
            return 'bot';
        }

        return 'desktop';
    }

    private function detectCountryCode(string $locale): ?string
    {
        if ($locale === '') {
            return null;
        }

        if (preg_match('/[a-z]{2}-([a-z]{2})/i', $locale, $matches) === 1) {
            return strtoupper($matches[1]);
        }

        return null;
    }

    private function sanitizeHexColor(string $value, string $fallback): string
    {
        $candidate = trim($value);
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $candidate) === 1) {
            return strtolower($candidate);
        }

        return $fallback;
    }
}
