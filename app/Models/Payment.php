<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\FiltersByDate;
use Illuminate\Support\Str;

class Payment extends Model
{
    use FiltersByDate; 
    
    protected $fillable = [
        'booking_id', 'provider', 'order_id', 'amount', 'status', 'payment_type', 'transaction_id',
        'snap_token', 'redirect_url', 'expires_at', 'paid_at',
        'refund_status', 'refund_amount', 'refund_reference', 'refunded_at', 'last_payload',
        'gateway_fee', 'gateway_fee_source', 'refund_proof_path',
    ];

    protected function casts(): array
    {
        return [
            'expires_at'   => 'datetime',
            'paid_at'      => 'datetime',
            'refunded_at'  => 'datetime',
            'last_payload' => 'array',
        ];
    }

    public function booking() { return $this->belongsTo(Booking::class); }

    /** Nama metode yang mudah dibaca, misalnya "Virtual account (BCA)" atau "GoPay". */
public function methodLabel(): string
{
    $type    = (string) $this->payment_type;
    $payload = $this->last_payload ?? [];

    if ($type === '') {
        return __('ui.pay_method_mock');
    }

    $base = __('ui.pay_method_' . $type);

    if ($base === 'ui.pay_method_' . $type) {
        $base = Str::headline($type);   // metode baru yang belum punya terjemahan
    }

    $detail = match ($type) {
        'bank_transfer' => strtoupper((string) ($payload['va_numbers'][0]['bank'] ?? (isset($payload['permata_va_number']) ? 'permata' : ''))),
        'qris'          => ucfirst((string) ($payload['acquirer'] ?? '')),
        'credit_card'   => isset($payload['masked_card']) ? '•••• ' . substr((string) $payload['masked_card'], -4) : '',
        default         => '',
    };

    return $detail !== '' ? "{$base} ({$detail})" : $base;
}

/** Metode ini biasanya bisa di-refund otomatis lewat Midtrans. */
public function refundsAutomatically(): bool
{
    return in_array($this->payment_type, \App\Services\Payment\MidtransPayments::REFUNDABLE, true);
}
}