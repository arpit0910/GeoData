<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Plan;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use App\Services\FreeRegistrationSubscriptionService;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login', ['chosen' => $this->chosenPlan()]);
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (Auth::user()->status === 0 && !Auth::user()->is_admin) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => 'Your account is inactive. Please contact support.',
                ]);
            }
            $request->session()->regenerate();

            return $this->afterSignIn($request->integer('plan'));
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register', ['chosen' => $this->chosenPlan()]);
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request, FreeRegistrationSubscriptionService $freeSubscription)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required', 
                'string', 
                'min:8', 
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]{8,}$/'
            ],
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number and one special character.'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => null,
            'available_credits' => 0,
        ]);

        $freeSubscription->provision($user);

        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Exception $e) {
            \Log::error('Could not send welcome email: ' . $e->getMessage());
        }

        Auth::login($user);
        if ($request->integer('plan')) {
            $request->session()->put('registration_plan', $request->integer('plan'));
        }

        return redirect()->route('profile.complete');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function completeProfile()
    {
        $user = Auth::user();
        $countries = Country::orderBy('name')->get();
        return view('auth.complete-profile', compact('countries', 'user'));
    }

    public function saveProfile(Request $request)
    {
        $request->merge([
            'country_code' => $request->filled('country_code')
                ? '+' . ltrim($request->input('country_code'), '+')
                : null,
            'gst_number' => $request->filled('gst_number')
                ? strtoupper($request->input('gst_number'))
                : null,
        ]);

        $request->validate([
            'company_name' => 'required|string|max:255',
            'company_website' => 'nullable|url|max:255',
            'gst_number' => ['nullable', 'string', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'country_code' => ['required', 'string', 'regex:/^\+[1-9][0-9]{0,3}$/'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{7,15}$/'],
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'pincode' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
        ], [
            'gst_number.regex' => 'Please enter a valid 15-character Indian GSTIN.',
            'country_code.regex' => 'Please enter a valid country code, for example +91.',
            'phone.regex' => 'Mobile number must contain only 7 to 15 digits.',
            'pincode.regex' => 'Please enter a valid 6-digit Indian PIN code.'
        ]);

        $user = Auth::user();
        $user->update([
            'company_name' => $request->company_name,
            'company_website' => $request->company_website,
            'gst_number' => $request->gst_number,
            'country_code' => $request->country_code,
            'phone' => $request->phone,
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'country_id' => $request->country_id,
            'pincode' => $request->pincode,
            'state_id' => $request->state_id,
            'city_id' => $request->city_id,
        ]);

        return $this->afterSignIn((int) $request->session()->pull('registration_plan'))
            ->with('success', 'Profile completed successfully! Your free account is ready.');
    }

    private function chosenPlan(): ?Plan
    {
        $id = (int) old('plan', request()->integer('plan'));
        return $id ? Plan::where('status', 1)->find($id) : null;
    }

    private function afterSignIn(int $id)
    {
        $plan = $id ? Plan::where('status', 1)->whereIn('billing_cycle', ['monthly', 'yearly'])->find($id) : null;
        if ($plan) {
            return redirect()->to(route('pricing', ['billing' => $plan->billing_cycle, 'plan' => $plan->id]).'#plan-'.$plan->id);
        }

        return redirect()->route('dashboard');
    }
}
