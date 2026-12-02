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

        // Auto-ensure plain_password column exists on users table (Serverless PostgreSQL Supabase)
        try {
            static $plainPassChecked = false;
            if (!$plainPassChecked) {
                $plainPassChecked = true;
                if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'plain_password')) {
                    \Illuminate\Support\Facades\Schema::table('users', function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->string('plain_password')->nullable()->after('password');
                    });
                }
            }
        } catch (\Throwable $e) {}

        // Auto-ensure broadcast_logs table exists (Serverless PostgreSQL Supabase)
        try {
            static $broadcastTableChecked = false;
            if (!$broadcastTableChecked) {
                $broadcastTableChecked = true;
                if (!\Illuminate\Support\Facades\Schema::hasTable('broadcast_logs')) {
                    \Illuminate\Support\Facades\Schema::create('broadcast_logs', function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->id();
                        $table->string('title')->nullable();
                        $table->text('message');
                        $table->string('target_type')->default('selected');
                        $table->string('village_names')->nullable();
                        $table->text('village_ids')->nullable();
                        $table->string('customer_status')->default('active');
                        $table->integer('total_recipients')->default(0);
                        $table->integer('sent_count')->default(0);
                        $table->integer('failed_count')->default(0);
                        $table->unsignedBigInteger('created_by')->nullable();
                        $table->timestamps();
                    });
                }
            }
        } catch (\Throwable $e) {}

        // Auto-ensure voucher inventory & distribution tables exist (Serverless PostgreSQL Supabase)
        try {
            static $voucherTablesChecked = false;
            if (!$voucherTablesChecked) {
                $voucherTablesChecked = true;

                // 1. voucher_stocks
                if (!\Illuminate\Support\Facades\Schema::hasTable('voucher_stocks')) {
                    \Illuminate\Support\Facades\Schema::create('voucher_stocks', function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->id();
                        $table->unsignedBigInteger('village_id');
                        $table->string('period', 7);
                        $table->string('voucher_type')->default('Voucher Rp 5.000');
                        $table->decimal('price_per_unit', 12, 2)->default(5000);
                        $table->unsignedInteger('initial_stock')->default(0);
                        $table->unsignedInteger('allocated_stock')->default(0);
                        $table->text('notes')->nullable();
                        $table->unsignedBigInteger('created_by')->nullable();
                        $table->timestamps();
                    });
                }

                // 2. voucher_sellers
                if (!\Illuminate\Support\Facades\Schema::hasTable('voucher_sellers')) {
                    \Illuminate\Support\Facades\Schema::create('voucher_sellers', function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->id();
                        $table->unsignedBigInteger('village_id');
                        $table->string('name');
                        $table->string('phone', 25)->nullable();
                        $table->string('address')->nullable();
                        $table->decimal('default_fee_per_unit', 12, 2)->default(1000);
                        $table->boolean('is_active')->default(true);
                        $table->unsignedBigInteger('created_by')->nullable();
                        $table->timestamps();
                    });
                }

                // 3. voucher_allocations
                if (!\Illuminate\Support\Facades\Schema::hasTable('voucher_allocations')) {
                    \Illuminate\Support\Facades\Schema::create('voucher_allocations', function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->id();
                        $table->unsignedBigInteger('village_id');
                        $table->unsignedBigInteger('voucher_seller_id');
                        $table->unsignedBigInteger('voucher_stock_id')->nullable();
                        $table->string('period', 7);
                        $table->string('voucher_type')->default('Voucher Rp 5.000');
                        $table->string('allocation_type', 20)->default('initial'); // 'initial' (stok awal/lama) atau 'additional' (stok tambahan)
                        $table->decimal('price_per_unit', 12, 2)->default(5000);
                        $table->unsignedInteger('quantity_given')->default(0);
                        $table->unsignedInteger('quantity_sold')->default(0);
                        $table->date('allocation_date')->nullable();
                        $table->text('notes')->nullable();
                        $table->unsignedBigInteger('created_by')->nullable();
                        $table->timestamps();
                    });
                } else {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('voucher_allocations', 'allocation_type')) {
                        \Illuminate\Support\Facades\Schema::table('voucher_allocations', function (\Illuminate\Database\Schema\Blueprint $table) {
                            $table->string('allocation_type', 20)->default('initial')->after('voucher_type');
                        });
                    }
                }

                // 4. Add columns to voucher_sales if not present
                if (\Illuminate\Support\Facades\Schema::hasTable('voucher_sales')) {
                    \Illuminate\Support\Facades\Schema::table('voucher_sales', function (\Illuminate\Database\Schema\Blueprint $table) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('voucher_sales', 'voucher_seller_id')) {
                            $table->unsignedBigInteger('voucher_seller_id')->nullable()->after('seller_phone');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('voucher_sales', 'voucher_allocation_id')) {
                            $table->unsignedBigInteger('voucher_allocation_id')->nullable()->after('voucher_seller_id');
                        }
                    });
                }

                // Ensure Hampul can sell vouchers (set to hybrid if pppoe)
                try {
                    \Illuminate\Support\Facades\DB::table('villages')
                        ->where('name', 'Hampul')
                        ->where('system_type', 'pppoe')
                        ->update(['system_type' => 'hybrid']);
                } catch (\Throwable $e) {}
            }
        } catch (\Throwable $e) {}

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
                if (is_array($cached) && $cachedDate === $today && (time() - $cachedTime) < 60) {
                    $counts = $cached;
                    $view->with('sidebarCounts', $counts);
                    return;
                }
            } catch (\Throwable $e) {
                // Ignore if session not active
            }

            try {
                $nowMonth = now()->format('Y-m');

                // Auto-ensure current month invoices exist so due-date notifications on the 1st never miss
                Invoice::ensureForPeriod($nowMonth);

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
