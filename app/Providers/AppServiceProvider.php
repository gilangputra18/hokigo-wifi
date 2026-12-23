<?php

namespace App\Providers;

use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Support\Facades\URL;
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
        if (config('app.env') === 'production' || request()->server('HTTP_X_FORWARDED_PROTO') === 'https') {
            URL::forceScheme('https');
        }

        // Fast In-Memory & Session-Cached View Composer for Sidebar Badges (Eliminates DB queries on page navigation)
        View::composer('layouts.app', function ($view) {
            static $counts = null;
            if ($counts !== null) {
                $view->with('sidebarCounts', $counts);
                return;
            }

            $today = now()->toDateString();

            try {
                $cached = session('sidebar_counts');
                $cachedTime = (int) session('sidebar_counts_time', 0);
                $cachedDate = session('sidebar_counts_date');
                if (is_array($cached) && $cachedDate === $today && (time() - $cachedTime) < 300) {
                    $counts = $cached;
                    $view->with('sidebarCounts', $counts);
                    return;
                }
            } catch (\Throwable $e) {
                // Ignore if session not active
            }

            try {
                $nowMonth = now()->format('Y-m');

                // Auto-ensure current month invoices at most once per day per session so due-date notifications on the 1st never miss
                $ensuredDate = null;
                try {
                    $ensuredDate = session('invoices_ensured_date');
                } catch (\Throwable $e) {
                    // Ignore if session not active
                }
                if ($ensuredDate !== $today) {
                    Invoice::ensureForPeriod($nowMonth);
                }

                $invRow = Invoice::whereIn('status', ['unpaid', 'overdue'])
                    ->selectRaw("COUNT(CASE WHEN period = ? THEN 1 END) as unpaid_month, COUNT(CASE WHEN due_date <= ? THEN 1 END) as due_count", [$nowMonth, $today])
                    ->first();

                $counts = [
                    'total_customers' => Customer::count(),
                    'unpaid_month' => (int) ($invRow->unpaid_month ?? 0),
                    'due_count' => (int) ($invRow->due_count ?? 0),
                ];

                try {
                    session([
                        'sidebar_counts' => $counts,
                        'sidebar_counts_time' => time(),
                        'sidebar_counts_date' => $today,
                        'invoices_ensured_date' => $today,
                    ]);
                } catch (\Throwable $e) {
                    // Ignore session write failure
                }
            } catch (\Throwable $e) {
                $counts = [
                    'total_customers' => 0,
                    'unpaid_month' => 0,
                    'due_count' => 0,
                ];
            }

            $view->with('sidebarCounts', $counts);
        });
    }
}
