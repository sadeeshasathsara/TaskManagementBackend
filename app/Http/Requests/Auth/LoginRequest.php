<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'company_id' => ['nullable', 'integer'],
            'branch_id' => ['nullable', 'integer'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $user = Auth::user();

        // 1. Check if user account is active
        if (isset($user->is_active) && !$user->is_active) {
            Auth::logout();
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'Your account is deactivated. Please contact the administrator.',
            ]);
        }

        $selectedCompanyId = $this->input('company_id');
        $selectedBranchId = $this->input('branch_id');

        // 2. Role-Based Company and Branch Verification
        if ($user->hasRole('Super Admin')) {
            // Super Admin: No mandatory company or branch match required
            session([
                'company_id' => $selectedCompanyId ?: $user->company_id,
                'branch_id' => $selectedBranchId ?: $user->branch_id,
            ]);
        } elseif ($user->hasRole('Company Admin') || $user->hasRole('Tenant Admin')) {
            // Company Admin: Must match their registered company_id
            if (empty($selectedCompanyId) || (int)$selectedCompanyId !== (int)$user->company_id) {
                Auth::logout();
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'company_id' => 'Invalid company selected. Please select your registered company.',
                ]);
            }

            session([
                'company_id' => $user->company_id,
                'branch_id' => $selectedBranchId ?: $user->branch_id,
            ]);
        } else {
            // Other Users Must match BOTH company and branch
            if (empty($selectedCompanyId) || (int)$selectedCompanyId !== (int)$user->company_id) {
                Auth::logout();
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'company_id' => 'Invalid company selected. Please select your registered company.',
                ]);
            }

            if (!empty($user->branch_id) && (empty($selectedBranchId) || (int)$selectedBranchId !== (int)$user->branch_id)) {
                Auth::logout();
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'branch_id' => 'Invalid branch selected. Please select your assigned branch.',
                ]);
            }

            session([
                'company_id' => $user->company_id,
                'branch_id' => $user->branch_id,
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
