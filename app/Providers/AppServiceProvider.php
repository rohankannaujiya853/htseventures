<?php

namespace App\Providers;

use App\Models\Payment;
use App\Models\PinRequest;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('master.admin_shell', function ($view) {
            $user = auth()->user();
            if (!$user || $user->role !== 'admin') {
                return;
            }

            $pendingKyc = User::pendingKyc()->count();
            $items = collect();
            if ($pendingKyc > 0) {
                $items->push([
                    'text' => $pendingKyc . ' members still have pending KYC',
                    'url' => route('kyc.index', ['status' => 'pending']),
                    'time' => 'open',
                ]);
            }
            foreach (PinRequest::where('status', 'pending')->latest()->take(5)->get() as $row) {
                $items->push([
                    'text' => 'Set request from ' . ($row->name ?: $row->member_id),
                    'url' => route('admin.pin.request.list'),
                    'time' => optional($row->created_at)->diffForHumans(),
                ]);
            }
            foreach (WalletTransaction::with('fromUser')->where('status', 'pending')->latest()->take(5)->get() as $row) {
                $items->push([
                    'text' => 'Wallet request from ' . ($row->fromUser->name ?? 'a student'),
                    'url' => route('admin.payment.requests'),
                    'time' => optional($row->created_at)->diffForHumans(),
                ]);
            }
            foreach (Payment::where('status', 'pending')->latest()->take(5)->get() as $row) {
                $items->push([
                    'text' => 'Payment pending for ' . $row->member_id,
                    'url' => route('payment.detail'),
                    'time' => optional($row->created_at)->diffForHumans(),
                ]);
            }

            $view->with('adminNotifications', $items->take(6));
            $view->with('adminNotificationCount', $pendingKyc
                + PinRequest::where('status', 'pending')->count()
                + WalletTransaction::where('status', 'pending')->count()
                + Payment::where('status', 'pending')->count());
        });
    }
}
