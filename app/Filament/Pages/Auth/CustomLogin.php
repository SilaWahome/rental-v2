<?php

namespace App\Filament\Pages\Auth;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Models\Contracts\FilamentUser;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;

class CustomLogin extends BaseLogin
{
    use InteractsWithFormActions;

    protected string $view = 'filament.pages.auth.login';

    // Store captcha numbers as public Livewire properties
    // so they persist correctly across Livewire AJAX calls
    public int $captchaNum1 = 0;
    public int $captchaNum2 = 0;

    public function mount(): void
    {
        parent::mount();

        $this->cacheInteractsWithFormActions();

        // Always generate fresh captcha on page load
        $this->generateMathCaptcha();
    }

    protected function generateMathCaptcha(): void
    {
        $this->captchaNum1 = rand(1, 10);
        $this->captchaNum2 = rand(1, 10);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent()->revealable(),
            $this->getRememberFormComponent(),

            // Math Captcha — label reads from component properties (reliable with Livewire)
            TextInput::make('math_captcha')
                ->label(fn () => 'Security check: What is ' . $this->captchaNum1 . ' + ' . $this->captchaNum2 . '?')
                ->required()
                ->numeric()
                ->extraInputAttributes(['autocomplete' => 'off']),
        ]);
    }

    public function authenticate(): ?LoginResponse
    {
        // ── Rate limiting (raised to 5 attempts per minute) ────────────────────
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();
            return null;
        }

        $data = $this->form->getState();

        // ── Math Captcha validation ────────────────────────────────────────────
        $expectedSum = $this->captchaNum1 + $this->captchaNum2;

        if (empty($data['math_captcha']) || (int) $data['math_captcha'] !== $expectedSum) {
            // Regenerate captcha for next attempt
            $this->generateMathCaptcha();
            $this->fill(['data.math_captcha' => '']);

            throw ValidationException::withMessages([
                'data.math_captcha' => 'Incorrect answer. Please solve the new math problem.',
            ]);
        }

        // Regenerate captcha after successful validation
        $this->generateMathCaptcha();

        // ── Standard Filament authentication ──────────────────────────────────
        /** @var \Illuminate\Auth\SessionGuard $authGuard */
        $authGuard    = Filament::auth();
        $authProvider = $authGuard->getProvider();
        $credentials  = $this->getCredentialsFromFormData($data);

        $user = $authProvider->retrieveByCredentials($credentials);

        if (!$user || !$authProvider->validateCredentials($user, $credentials)) {
            $this->userUndertakingMultiFactorAuthentication = null;
            $this->fireFailedEvent($authGuard, $user, $credentials);
            $this->throwFailureValidationException();
        }

        if (!$authGuard->attemptWhen(
            $credentials,
            function ($user): bool {
                if (!($user instanceof FilamentUser)) {
                    return true;
                }
                return $user->canAccessPanel(Filament::getCurrentOrDefaultPanel());
            },
            $data['remember'] ?? false
        )) {
            $this->fireFailedEvent($authGuard, $user, $credentials);
            $this->throwFailureValidationException();
        }

        session()->regenerate();

        return app(LoginResponse::class);
    }

    protected function getFormActions(): array
    {
        return [$this->getAuthenticateFormAction()];
    }

    public function hasFullWidthFormActions(): bool
    {
        return true;
    }

    public function hasLogo(): bool
    {
        return true;
    }

    /**
     * Determine where to redirect after a successful login.
     */
    protected function getRedirectUrl(): string
    {
        $panel   = \Filament\Facades\Filament::getCurrentPanel();
        $panelId = $panel?->getId();

        if ($panelId === 'saas') {
            return route('filament.saas.pages.dashboard');
        }

        if ($panelId === 'tenant') {
            return route('filament.tenant.pages.dashboard');
        }

        return route('filament.admin.pages.dashboard');
    }
}
