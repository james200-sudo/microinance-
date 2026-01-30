<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    public function show(): View
    {
        $user = auth()->user();
        
        if ($user->two_factor_enabled) {
            return view('two-factor.manage', compact('user'));
        }
        
        return view('two-factor.enable', compact('user'));
    }

    public function enable(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Le mot de passe est incorrect.']);
        }

        $secret = $this->google2fa->generateSecretKey();
        
        $user->update([
            'two_factor_secret' => encrypt($secret),
        ]);

        return redirect()->route('two-factor.confirm');
    }

    public function showConfirm(): View
    {
        $user = auth()->user();
        
        if (!$user->two_factor_secret || $user->two_factor_enabled) {
            return redirect()->route('two-factor.index');
        }

        $secret = decrypt($user->two_factor_secret);
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        $writer = new Writer(
            new ImageRenderer(
                new RendererStyle(200),
                new SvgImageBackEnd()
            )
        );

        $qrCodeSvg = $writer->writeString($qrCodeUrl);

        return view('two-factor.confirm', compact('user', 'secret', 'qrCodeSvg'));
    }

    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = auth()->user();
        $secret = decrypt($user->two_factor_secret);

        $valid = $this->google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'Le code est invalide.']);
        }

        $recoveryCodes = $this->generateRecoveryCodes();

        $user->update([
            'two_factor_enabled' => true,
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ]);

        activity()
            ->causedBy($user)
            ->log('Two-factor authentication enabled');

        return redirect()->route('two-factor.recovery-codes')
            ->with('success', 'Authentification à deux facteurs activée avec succès.');
    }

    public function showRecoveryCodes(): View
    {
        $user = auth()->user();
        
        if (!$user->two_factor_enabled) {
            return redirect()->route('two-factor.index');
        }

        $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);

        return view('two-factor.recovery-codes', compact('recoveryCodes'));
    }

    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Le mot de passe est incorrect.']);
        }

        $recoveryCodes = $this->generateRecoveryCodes();

        $user->update([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ]);

        activity()
            ->causedBy($user)
            ->log('Two-factor recovery codes regenerated');

        return redirect()->route('two-factor.recovery-codes')
            ->with('success', 'Codes de récupération régénérés avec succès.');
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Le mot de passe est incorrect.']);
        }

        $user->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
        ]);

        activity()
            ->causedBy($user)
            ->log('Two-factor authentication disabled');

        return redirect()->route('profile.show')
            ->with('success', 'Authentification à deux facteurs désactivée.');
    }

    public function showChallenge(): View
    {
        return view('two-factor.challenge');
    }

    public function verifyChallenge(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = auth()->user();
        $secret = decrypt($user->two_factor_secret);

        $valid = $this->google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);
            
            if (in_array($request->code, $recoveryCodes)) {
                $recoveryCodes = array_diff($recoveryCodes, [$request->code]);
                
                $user->update([
                    'two_factor_recovery_codes' => encrypt(json_encode(array_values($recoveryCodes))),
                ]);

                session(['two_factor_verified' => true]);

                return redirect()->intended(route('dashboard'));
            }

            return back()->withErrors(['code' => 'Le code est invalide.']);
        }

        session(['two_factor_verified' => true]);

        return redirect()->intended(route('dashboard'));
    }

    protected function generateRecoveryCodes(): array
    {
        $codes = [];
        
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(substr(bin2hex(random_bytes(5)), 0, 10));
        }

        return $codes;
    }
}
