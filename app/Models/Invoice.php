<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'period',
        'amount',
        'due_date',
        'status',
        'paid_at',
        'payment_method',
        'notes',
        'wa_sent_at',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'wa_sent_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(FinancialTransaction::class);
    }

    /**
     * Automatically ensure monthly invoices exist for all active/isolated customers in a given period (e.g. "2026-12"),
     * and promote any past-due 'unpaid' invoices to 'overdue'.
     */
    public static function ensureForPeriod(?string $period = null, ?int $createdBy = null): int
    {
        static $checkedPeriods = [];

        $now = Carbon::now();
        $period = $period ?: $now->format('Y-m');

        if (isset($checkedPeriods[$period])) {
            return 0;
        }
        $checkedPeriods[$period] = true;

        $todayStart = $now->copy()->startOfDay();
        $todayStr = $todayStart->toDateString();

        // Keep overdue statuses synchronized for past due dates
        try {
            static::where('status', 'unpaid')
                ->whereDate('due_date', '<', $todayStr)
                ->update(['status' => 'overdue']);
        } catch (\Throwable $e) {
            // Ignore transient update failure
        }

        $periodDate = Carbon::createFromFormat('Y-m', $period)->startOfMonth();

        $missingCustomers = Customer::whereIn('status', ['active', 'isolated'])
            ->whereNotExists(function ($q) use ($period) {
                $q->select(DB::raw(1))
                    ->from('invoices')
                    ->whereColumn('invoices.customer_id', 'customers.id')
                    ->where('invoices.period', $period);
            })
            ->get(['id', 'monthly_fee', 'due_date_day']);

        if ($missingCustomers->isEmpty()) {
            return 0;
        }

        $periodCompact = str_replace('-', '', $period);
        $timestamp = $now->toDateTimeString();
        $rows = [];

        foreach ($missingCustomers as $customer) {
            $day = min((int) ($customer->due_date_day ?: 10), $periodDate->daysInMonth);
            $dueDate = $periodDate->copy()->setDay($day)->startOfDay();
            $status = $todayStart->gt($dueDate) ? 'overdue' : 'unpaid';

            $rows[] = [
                'invoice_number' => 'INV-' . $periodCompact . '-' . str_pad((string) $customer->id, 4, '0', STR_PAD_LEFT),
                'customer_id' => $customer->id,
                'period' => $period,
                'amount' => $customer->monthly_fee,
                'due_date' => $dueDate->format('Y-m-d'),
                'status' => $status,
                'notes' => 'Tagihan bulanan otomatis',
                'created_by' => $createdBy,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            static::insertOrIgnore($chunk);
        }

        return count($rows);
    }

    /**
     * Generate WhatsApp reminder URL matching the exact format:
     * Yth, Pelanggan Hokigo WiFi..
     * Sebagai pengingat, Hari ini pembayaran wifi🙏🏻
     * Bisa dibayarkan melalui rekening berikut:
     * MUHAMMAD IRZAQ IRAWAN 
     * 7233297792 BSI
     */
    public function getWhatsappUrlAttribute(): string
    {
        $customer = $this->customer;
        if (!$customer || empty($customer->clean_phone)) {
            return '#';
        }

        $companyName = Setting::get('company_name', 'Hokigo WiFi');
        $bankInfo = Setting::get('bank_accounts', "MUHAMMAD IRZAQ IRAWAN\n7233297792 BSI");
        $dueDate = $this->due_date ? $this->due_date->isoFormat('D MMMM Y') : '-';
        $formattedAmount = 'Rp ' . number_format($this->amount, 0, ',', '.');
        $packageName = $customer->package?->name ?? 'Internet Bulanan';

        $message = "Yth, Pelanggan {$companyName}..\n"
            . "*{$customer->name}* (ID: *{$customer->customer_code}*)\n\n"
            . "Sebagai pengingat, Hari ini pembayaran wifi🙏🏻\n\n"
            . "📦 Paket: *{$packageName}*\n"
            . "💰 Total Tagihan: *{$formattedAmount}*\n"
            . "📅 Jatuh Tempo: *{$dueDate}*\n\n"
            . "Bisa dibayarkan melalui rekening berikut:\n\n"
            . "{$bankInfo}\n\n"
            . "Konfirmasi & Bukti Transfer kirim ke WA Admin:\n"
            . "https://wa.me/6281227391262\n\n"
            . "Terima kasih! 🙏✨";

        return 'https://api.whatsapp.com/send?phone=' . $customer->clean_phone . '&text=' . rawurlencode($message);
    }

    /**
     * Generate WhatsApp receipt URL after payment
     */
    public function getWhatsappReceiptUrlAttribute(): string
    {
        $customer = $this->customer;
        if (!$customer || empty($customer->clean_phone)) {
            return '#';
        }

        $companyName = Setting::get('company_name', 'Hokigo WiFi');
        $formattedAmount = 'Rp ' . number_format($this->amount, 0, ',', '.');
        $paidDate = $this->paid_at ? $this->paid_at->isoFormat('D MMMM Y HH:mm') : now()->isoFormat('D MMMM Y HH:mm');
        $periodName = \Carbon\Carbon::createFromFormat('Y-m', $this->period)->isoFormat('MMMM Y');
        $method = strtoupper($this->payment_method ?? 'TUNAI');
        $packageName = $customer->package?->name ?? 'Internet Bulanan';

        $message = "Yth, Pelanggan {$companyName}..\n"
            . "*{$customer->name}* (ID: *{$customer->customer_code}*)\n\n"
            . "✅ *BUKTI PEMBAYARAN WIFI - LUNAS*\n"
            . "Terima kasih, pembayaran tagihan Anda telah kami terima:\n\n"
            . "🧾 No. Faktur: *{$this->invoice_number}*\n"
            . "📦 Paket: *{$packageName}*\n"
            . "🗓️ Periode: *{$periodName}*\n"
            . "💳 Metode: *{$method}*\n"
            . "💰 Jumlah: *{$formattedAmount}*\n"
            . "⏰ Waktu: *{$paidDate}*\n\n"
            . "Layanan internet Anda tetap aktif dan lancar. Terima kasih telah setia bersama *{$companyName}*! 🚀🌐";

        return 'https://api.whatsapp.com/send?phone=' . $customer->clean_phone . '&text=' . rawurlencode($message);
    }
}
