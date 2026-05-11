<?php

namespace App\Http\Controllers;

use App\Mail\PlanChangeDecisionMail;
use App\Models\PlanChangeRequest;
use App\Models\User;
use App\Support\PlanCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class BillingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $plans = PlanCatalog::all();
        $currentPlan = PlanCatalog::forUser($user);
        $paymentMethods = $this->paymentMethodOptions();
        $selectedTargetPlan = $request->query('target_plan')
            ? PlanCatalog::normalize($request->query('target_plan'))
            : null;
        $databaseAvailable = $this->isDatabaseAvailable();

        $requests = collect();
        if ($databaseAvailable) {
            try {
                $requests = PlanChangeRequest::query()
                    ->where('user_id', $user->id)
                    ->latest()
                    ->limit(20)
                    ->get();
            } catch (Throwable $exception) {
                $databaseAvailable = false;

                Log::warning('billing.index.requests_unavailable', [
                    'user_id' => $user->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return view('pages.billing', [
            'title' => 'Billing & Plan Management',
            'currentPlan' => $currentPlan,
            'plans' => $plans,
            'paymentMethods' => $paymentMethods,
            'selectedTargetPlan' => $selectedTargetPlan,
            'requests' => $requests,
            'databaseAvailable' => $databaseAvailable,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        $data = $request->validate([
            'billing_type' => ['required', Rule::in(['personal', 'company'])],
            'billing_full_name' => ['nullable', 'string', 'max:255'],
            'billing_company_name' => ['nullable', 'string', 'max:255'],
            'billing_tax_id' => ['nullable', 'string', 'max:120'],
            'billing_email' => ['nullable', 'email', 'max:255'],
            'billing_phone' => ['nullable', 'string', 'max:40'],
            'billing_country' => ['nullable', 'string', 'max:120'],
            'billing_city' => ['nullable', 'string', 'max:120'],
            'billing_address' => ['nullable', 'string', 'max:255'],
            'billing_postal_code' => ['nullable', 'string', 'max:40'],
        ]);

        if ($data['billing_type'] === 'personal') {
            $data['billing_company_name'] = null;
            $data['billing_tax_id'] = null;
        }

        $user->update($data);

        return redirect()
            ->to(route('home') . '#dashboard-billing')
            ->with('success', 'Billing profile updated.');
    }

    public function requestPlanChange(Request $request): RedirectResponse
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()
                ->route('billing.index')
                ->withErrors(['billing' => $this->databaseUnavailableMessage()]);
        }

        $user = $request->user();
        $currentPlanKey = PlanCatalog::normalize($user->plan);

        $data = $request->validate([
            'target_plan' => ['required', Rule::in(PlanCatalog::keys())],
            'user_note' => ['nullable', 'string', 'max:1200'],
            'payment_method' => ['required', Rule::in(array_keys($this->paymentMethodOptions()))],
            'payment_code' => ['required', 'string', 'max:120'],
        ]);

        $targetPlanKey = PlanCatalog::normalize($data['target_plan']);
        if ($targetPlanKey === $currentPlanKey) {
            return back()->withErrors([
                'target_plan' => 'Choose a different plan from your current plan.',
            ])->withInput();
        }

        $hasPending = PlanChangeRequest::query()
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending_payment', 'pending_review'])
            ->exists();

        if ($hasPending) {
            return back()->withErrors([
                'target_plan' => 'You already have a pending plan change request.',
            ])->withInput();
        }

        $target = PlanCatalog::details($targetPlanKey);

        $planChangeRequest = PlanChangeRequest::query()->create([
            'user_id' => $user->id,
            'current_plan' => $currentPlanKey,
            'target_plan' => $targetPlanKey,
            'status' => 'pending_payment',
            'amount' => (int) ($target['monthly_amount'] ?? 0),
            'currency' => 'IQD',
            'payment_method' => $data['payment_method'],
            'payment_code' => trim((string) $data['payment_code']),
            'reference' => 'TMP-' . Str::upper(Str::random(12)),
            'user_note' => $data['user_note'] ?? null,
        ]);

        $planChangeRequest->reference = sprintf('UPG-%d-%d', $user->id, $planChangeRequest->id);
        $planChangeRequest->save();

        Log::info('billing.request.created', [
            'request_id' => $planChangeRequest->id,
            'user_id' => $user->id,
            'current_plan' => $currentPlanKey,
            'target_plan' => $targetPlanKey,
            'amount' => $planChangeRequest->amount,
            'payment_method' => $planChangeRequest->payment_method,
        ]);

        return redirect()
            ->route('billing.index')
            ->with('success', "Plan change request created. Use reference {$planChangeRequest->reference} in your bank transfer.");
    }

    public function submitReceipt(Request $request, PlanChangeRequest $planChangeRequest): RedirectResponse
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()
                ->route('billing.index')
                ->withErrors(['billing' => $this->databaseUnavailableMessage()]);
        }

        $user = $request->user();
        if ((int) $planChangeRequest->user_id !== (int) $user->id) {
            abort(404);
        }

        if ($planChangeRequest->status !== 'pending_payment') {
            return back()->withErrors([
                'receipt' => 'Receipt can only be uploaded for pending payment requests.',
            ]);
        }

        $data = $request->validate([
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $path = $data['receipt']->store('plan-receipts', $this->receiptDisk());

        $planChangeRequest->update([
            'receipt_path' => $path,
            'status' => 'pending_review',
            'submitted_at' => now(),
        ]);

        Log::info('billing.request.receipt_uploaded', [
            'request_id' => $planChangeRequest->id,
            'user_id' => $user->id,
            'receipt_path' => $path,
        ]);

        return redirect()
            ->route('billing.index')
            ->with('success', 'Receipt uploaded. Your request is now pending review.');
    }

    public function cancel(Request $request, PlanChangeRequest $planChangeRequest): RedirectResponse
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()
                ->route('billing.index')
                ->withErrors(['billing' => $this->databaseUnavailableMessage()]);
        }

        $user = $request->user();
        if ((int) $planChangeRequest->user_id !== (int) $user->id) {
            abort(404);
        }

        if (!in_array($planChangeRequest->status, ['pending_payment', 'pending_review'], true)) {
            return back()->withErrors([
                'cancel' => 'Only pending requests can be cancelled.',
            ]);
        }

        $planChangeRequest->update([
            'status' => 'cancelled',
        ]);

        Log::info('billing.request.cancelled', [
            'request_id' => $planChangeRequest->id,
            'user_id' => $user->id,
        ]);

        return redirect()
            ->route('billing.index')
            ->with('success', 'Plan change request cancelled.');
    }

    public function viewReceipt(Request $request, PlanChangeRequest $planChangeRequest): Response
    {
        $user = $request->user();
        if (!$this->canAccessRequest($user, $planChangeRequest)) {
            Log::warning('billing.request.receipt_unauthorized_view', [
                'request_id' => $planChangeRequest->id,
                'actor_user_id' => $user?->id,
            ]);
            abort(404);
        }

        $disk = $this->receiptDisk();

        if (empty($planChangeRequest->receipt_path) || !Storage::disk($disk)->exists($planChangeRequest->receipt_path)) {
            abort(404, 'Receipt file not found.');
        }

        return Storage::disk($disk)->response(
            $planChangeRequest->receipt_path,
            basename($planChangeRequest->receipt_path),
            [],
            'inline'
        );
    }

    public function downloadReceipt(Request $request, PlanChangeRequest $planChangeRequest): Response
    {
        $user = $request->user();
        if (!$this->canAccessRequest($user, $planChangeRequest)) {
            Log::warning('billing.request.receipt_unauthorized_download', [
                'request_id' => $planChangeRequest->id,
                'actor_user_id' => $user?->id,
            ]);
            abort(404);
        }

        $disk = $this->receiptDisk();

        if (empty($planChangeRequest->receipt_path) || !Storage::disk($disk)->exists($planChangeRequest->receipt_path)) {
            abort(404, 'Receipt file not found.');
        }

        return Storage::disk($disk)->download(
            $planChangeRequest->receipt_path,
            basename($planChangeRequest->receipt_path)
        );
    }

    public function adminIndex(): View
    {
        $databaseAvailable = $this->isDatabaseAvailable();
        $requests = collect();

        if ($databaseAvailable) {
            try {
                $requests = PlanChangeRequest::query()
                    ->with(['user', 'reviewer'])
                    ->latest()
                    ->limit(100)
                    ->get();
            } catch (Throwable $exception) {
                $databaseAvailable = false;

                Log::warning('billing.admin.requests_unavailable', [
                    'error' => $exception->getMessage(),
                    'actor_user_id' => auth()->id(),
                ]);
            }
        }

        return view('pages.admin-plan-requests', [
            'title' => 'Plan Change Requests',
            'requests' => $requests,
            'databaseAvailable' => $databaseAvailable,
            'paymentMethods' => $this->paymentMethodOptions(),
        ]);
    }

    public function approve(Request $request, PlanChangeRequest $planChangeRequest): RedirectResponse
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()
                ->route('admin.plan-requests.index')
                ->withErrors(['billing' => $this->databaseUnavailableMessage()]);
        }

        if ($planChangeRequest->status !== 'pending_review') {
            return back()->withErrors([
                'approve' => 'Only pending review requests can be approved.',
            ]);
        }

        $user = $planChangeRequest->user;
        $user->plan = PlanCatalog::normalize($planChangeRequest->target_plan);
        $user->plan_changed_at = now();
        $user->save();

        $planChangeRequest->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'approved_at' => now(),
            'rejected_reason' => null,
        ]);

        Mail::to($user->email)->send(new PlanChangeDecisionMail($planChangeRequest->fresh(), true));

        Log::info('billing.request.approved', [
            'request_id' => $planChangeRequest->id,
            'reviewed_by' => auth()->id(),
            'target_user_id' => $user->id,
            'new_plan' => $user->plan,
        ]);

        return redirect()
            ->route('admin.plan-requests.index')
            ->with('success', "Approved and updated {$user->email} to {$user->plan} plan.");
    }

    public function reject(Request $request, PlanChangeRequest $planChangeRequest): RedirectResponse
    {
        if (!$this->isDatabaseAvailable()) {
            return redirect()
                ->route('admin.plan-requests.index')
                ->withErrors(['billing' => $this->databaseUnavailableMessage()]);
        }

        if ($planChangeRequest->status !== 'pending_review') {
            return back()->withErrors([
                'reject' => 'Only pending review requests can be rejected.',
            ]);
        }

        $data = $request->validate([
            'rejected_reason' => ['required', 'string', 'max:1000'],
        ]);

        $planChangeRequest->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejected_reason' => $data['rejected_reason'],
        ]);

        if ($planChangeRequest->user) {
            Mail::to($planChangeRequest->user->email)->send(new PlanChangeDecisionMail($planChangeRequest->fresh(), false));
        }

        Log::info('billing.request.rejected', [
            'request_id' => $planChangeRequest->id,
            'reviewed_by' => auth()->id(),
            'target_user_id' => $planChangeRequest->user_id,
            'reason' => $data['rejected_reason'],
        ]);

        return redirect()
            ->route('admin.plan-requests.index')
            ->with('success', 'Request rejected.');
    }

    private function canAccessRequest(?User $user, PlanChangeRequest $planChangeRequest): bool
    {
        if (!$user) {
            return false;
        }

        return (int) $planChangeRequest->user_id === (int) $user->id || (bool) $user->is_admin;
    }

    private function isDatabaseAvailable(): bool
    {
        try {
            DB::connection()->getPdo();

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function databaseUnavailableMessage(): string
    {
        return 'Billing is temporarily unavailable because the database connection is down. Please try again shortly.';
    }

    private function receiptDisk(): string
    {
        return (string) config('filesystems.receipts', config('filesystems.default', 'local'));
    }

    private function paymentMethodOptions(): array
    {
        return [
            'fib' => 'FIB',
            'national_bank_of_iraq' => 'National Bank of Iraq',
            'iraq_region' => 'More in the Iraq region',
        ];
    }
}
