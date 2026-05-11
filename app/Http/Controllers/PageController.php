<?php

namespace App\Http\Controllers;

use App\Models\NavLink;
use App\Models\QrCode;
use App\Support\PlanCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class PageController extends Controller
{
    public function account(): View
    {
        $user = auth()->user();
        $plan = PlanCatalog::forUser($user);
        $currentHistoryCount = 0;

        try {
            $currentHistoryCount = QrCode::query()
                ->where('user_id', $user->id)
                ->count();
        } catch (Throwable $exception) {
            Log::warning('account.history_count_unavailable', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);
        }

        $usedCount = (int) $user->total_saved_codes;
        $maxSaved = $plan['max_saved_codes'];
        $remaining = is_int($maxSaved) ? max(0, $maxSaved - $usedCount) : null;

        return view('pages.simple', [
            'title' => 'Account',
            'description' => 'Manage your profile, plan access, and usage limits.',
            'navLinks' => $this->navLinks(),
            'accountData' => [
                'user_name' => $user->name,
                'user_email' => $user->email,
                'plan' => $plan,
                'used_count' => $usedCount,
                'current_history_count' => $currentHistoryCount,
                'remaining' => $remaining,
            ],
        ]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'job_title' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'address_line' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update($data);

        return redirect()
            ->to(route('home') . '#my-account')
            ->with('success', 'Account profile updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => $data['password'],
        ]);

        return redirect()
            ->to(route('home') . '#my-account')
            ->with('success', 'Password changed successfully.');
    }

    public function updateSecurity(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        $data = $request->validate([
            'security_auto_logout_minutes' => ['required', Rule::in(['0', '15', '30', '60', '120'])],
        ]);

        $user->update([
            'security_login_alerts' => $request->boolean('security_login_alerts'),
            'security_new_device_alerts' => $request->boolean('security_new_device_alerts'),
            'security_auto_logout_minutes' => (int) $data['security_auto_logout_minutes'],
        ]);

        return redirect()
            ->to(route('home') . '#my-account')
            ->with('success', 'Security preferences updated.');
    }

    public function contact(): View
    {
        return view('pages.simple', [
            'title' => 'Contact',
            'description' => 'Reach our support team for account help, billing questions, and technical issues.',
            'navLinks' => $this->navLinks(),
            'contactData' => [
                'support_email' => 'support@multicode-tool.com',
                'billing_email' => 'payments@multicode-tool.com',
                'support_phone' => '+1 (555) 010-4821',
                'hours' => 'Mon-Fri, 9:00 AM - 6:00 PM (UTC-5)',
                'target_response' => 'Within 1 business day',
                'required_info' => [
                    'Your account email address',
                    'Short issue summary (1 sentence)',
                    'Plan name (Starter, Growth, or Scale)',
                    'Reference ID for payment/plan requests (if applicable)',
                    'Screenshot or exact error message',
                ],
            ],
        ]);
    }

    public function paymentMethods(Request $request): View
    {
        $planFromQuery = $request->query('plan');
        $selectedPlan = $planFromQuery ? PlanCatalog::details($planFromQuery) : null;

        return view('pages.payment-methods', [
            'title' => 'Payment Methods',
            'navLinks' => $this->navLinks(),
            'plans' => PlanCatalog::all(),
            'selectedPlan' => $selectedPlan,
            'bankDetails' => [
                'account_name' => 'Multi Code Tool LLC',
                'bank_name' => 'Example National Bank',
                'account_number' => 'XXXXXX1234',
                'iban' => 'US00EXAMPLE000000001234',
                'swift_bic' => 'EXAMUS33',
                'routing_number' => '021000021',
                'account_type' => 'Business Checking',
                'currency' => 'IQD',
                'branch_name' => 'Main Business Branch',
                'branch_address' => '100 Finance Ave, New York, NY 10001, USA',
                'transfer_note' => 'Send exact IQD amount and use your invoice number or account email as payment reference.',
                'support_email' => 'payments@multicode-tool.com',
                'support_phone' => '+1 (555) 010-4821',
            ],
            'recommendations' => [
                'Require a payment reference for every transfer (invoice number or account email).',
                'Ask customer to send transfer receipt immediately after payment.',
                'Set manual verification SLA to 1 business day.',
                'Keep one dedicated support email for all payment confirmations.',
                'Enable automatic suspension if payment is not confirmed by due date.',
            ],
        ]);
    }

    public function terms(): View
    {
        return view('pages.simple', [
            'title' => 'Terms of Service',
            'description' => 'By using Multi Code Tool, you agree to the service terms below.',
            'navLinks' => $this->navLinks(),
            'contentSections' => [
                [
                    'heading' => 'Acceptable Use',
                    'items' => [
                        'Use the platform only for lawful business and personal workflows.',
                        'Do not upload harmful content, malware links, or deceptive QR destinations.',
                        'You are responsible for data and links encoded in your generated assets.',
                    ],
                ],
                [
                    'heading' => 'Plans and Billing',
                    'items' => [
                        'Plan limits and feature access depend on your selected plan tier.',
                        'Plan upgrade requests are processed after payment verification.',
                        'We may reject or reverse fraudulent payment claims.',
                    ],
                ],
                [
                    'heading' => 'Account Responsibility',
                    'items' => [
                        'Keep your account credentials secure and private.',
                        'You are responsible for actions performed through your account.',
                        'If you suspect unauthorized access, contact support immediately.',
                    ],
                ],
            ],
        ]);
    }

    public function privacy(): View
    {
        return view('pages.simple', [
            'title' => 'Privacy Policy',
            'description' => 'This page explains what data we collect and how we use it.',
            'navLinks' => $this->navLinks(),
            'contentSections' => [
                [
                    'heading' => 'Data We Collect',
                    'items' => [
                        'Account data such as name, email, and plan selection.',
                        'Generated QR/barcode records and related settings history.',
                        'Billing request data including receipt files for manual review.',
                    ],
                ],
                [
                    'heading' => 'How We Use Data',
                    'items' => [
                        'To provide and secure your account and feature access.',
                        'To process billing requests and plan updates.',
                        'To improve reliability, abuse prevention, and support response.',
                    ],
                ],
                [
                    'heading' => 'Data Access and Retention',
                    'items' => [
                        'Only authorized staff and admins can review billing evidence.',
                        'Data is retained as needed for service operation and compliance.',
                        'Contact support if you need account-related data assistance.',
                    ],
                ],
            ],
        ]);
    }

    private function navLinks()
    {
        try {
            return NavLink::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        } catch (Throwable $exception) {
            Log::warning('page.nav_links_unavailable', [
                'error' => $exception->getMessage(),
            ]);

            return collect();
        }
    }
}
