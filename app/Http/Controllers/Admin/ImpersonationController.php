<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:impersonate')->only('impersonate');
    }

    /**
     * Impersonate a target user inside the admin panel.
     */
    public function impersonate(Request $request, User $user): RedirectResponse
    {
        $impersonator = $request->user();

        if ($request->session()->has('impersonator_id')) {
            return back()->with('error', 'شما هم‌اکنون در حال استفاده از ورود نیابتی هستید. ابتدا به حساب اصلی بازگردید.');
        }

        if ($impersonator === null || $user->id === $impersonator->id) {
            return back()->with('info', 'شما هم‌اکنون با همین حساب کاربری وارد شده‌اید.');
        }

        if (! $user->status) {
            return back()->with('error', 'امکان ورود با حساب کاربری غیرفعال وجود ندارد.');
        }

        $request->session()->put('impersonator_id', $impersonator->id);
        $request->session()->put('impersonator_name', $impersonator->name);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('success', "شما به‌عنوان {$user->name} وارد پنل شدید.");
    }

    /**
     * Restore the original impersonator session.
     */
    public function leave(Request $request): RedirectResponse
    {
        $impersonatorId = $request->session()->get('impersonator_id');
        abort_unless($impersonatorId, 403, 'نشست ورود نیابتی فعالی وجود ندارد.');

        $impersonator = User::findOrFail($impersonatorId);
        abort_unless($impersonator->can('impersonate'), 403, 'دسترسی غیرمجاز.');

        $request->session()->forget(['impersonator_id', 'impersonator_name']);

        Auth::login($impersonator);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'بازگشت به حساب اصلی با موفقیت انجام شد.');
    }
}
