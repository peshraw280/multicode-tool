<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\PlanCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        $planFromQuery = $request->query('plan');
        $selectedPlanKey = $planFromQuery ? PlanCatalog::normalize($planFromQuery) : null;
        $redirectTo = (string) $request->query('redirect_to', '');

        if (!in_array($redirectTo, ['billing', 'qr'], true)) {
            $redirectTo = null;
        }

        return view('auth.login', [
            'selectedPlanKey' => $selectedPlanKey,
            'selectedPlan' => $selectedPlanKey ? PlanCatalog::details($selectedPlanKey) : null,
            'redirectTo' => $redirectTo,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ((bool) auth()->user()->is_admin) {
            return redirect()->intended(route('admin.plan-requests.index'));
        }

        $redirectTo = (string) $request->input('redirect_to', '');
        if ($redirectTo === 'billing') {
            $plan = PlanCatalog::normalize((string) $request->input('plan'));

            return redirect()->to(route('billing.index', [
                'target_plan' => $plan,
            ]) . '#request-plan');
        }

        if ($redirectTo === 'qr') {
            return redirect()->to(route('home') . '#qr-gen');
        }

        return redirect()->intended(route('home'));
    }

    public function showAdminLogin(): View
    {
        return view('auth.admin-login');
    }

    public function loginAdmin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if (!(bool) auth()->user()->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'This account is not allowed to access admin login.'])
                ->onlyInput('email');
        }

        return redirect()->intended(route('admin.plan-requests.index'));
    }

    public function showRegister(Request $request): RedirectResponse
    {
        $planFromQuery = $request->query('plan');
        $params = ['show_signup' => 1];

        if ($planFromQuery) {
            $params['plan'] = PlanCatalog::normalize($planFromQuery);
        }

        return redirect()->to(route('landing', $params) . '#start-now');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'plan' => ['required', Rule::in(PlanCatalog::keys())],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'plan' => PlanCatalog::normalize($data['plan']),
            'total_saved_codes' => 0,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($request->boolean('continue_with_qr')) {
            return redirect()->to(route('home') . '#qr-gen');
        }

        return redirect()->route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
