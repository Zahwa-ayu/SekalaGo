<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Payment\MidtransPayments;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->query('view');
        abort_unless(in_array($view, [null, '', 'refund', 'failed'], true), 404);

        $payments = Payment::query()
            ->with('booking')
            ->betweenDates($request->query('by') === 'paid' ? 'paid_at' : 'created_at', $request->query('from'), $request->query('to'))
            ->when($view === 'refund', fn ($q) => $q->where('refund_status', 'manual_pending'))
            ->when($view === 'failed', fn ($q) => $q->whereIn('status', ['failed', 'expired']))
            ->latest()
            ->paginate((int) config('sekalago.per_page', 15))
            ->withQueryString();

        return view('admin.payments.index', [
            'payments'    => $payments,
            'view'        => $view,
            'manualCount' => Payment::where('refund_status', 'manual_pending')->count(),
            'driver'      => config('sekalago.payment_driver'),
            'fees' => [
                        'month'     => (int) Payment::whereIn('status', ['paid', 'refunded'])->where('paid_at', '>=', now()->startOfMonth())->sum('gateway_fee'),
                        'estimated' => Payment::whereIn('status', ['paid', 'refunded'])->where('gateway_fee_source', 'estimate')->count(),
                    ],
        ]);
    }

/** Satu refund manual: bukti transfer wajib, referensi opsional. */
public function manualRefunded(Request $request, Payment $payment)
{
    abort_unless($payment->refund_status === 'manual_pending', 404);

    $data = $request->validate([
        'proof'     => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        'reference' => ['nullable', 'string', 'max:100'],
    ]);

    $path = $request->file('proof')->store('refund-proofs', 'local');

    try {
        DB::transaction(fn () => $this->markRefunded($payment, $path, $data['reference'] ?? null));
    } catch (\Throwable $e) {
        Storage::disk('local')->delete($path);

        throw $e;
    }

    return back()->with('success', __('ui.refund_marked_done'));
}

/** Beberapa refund manual sekaligus dengan satu bukti transfer (misalnya transfer massal). */
public function bulkRefunded(Request $request)
{
    $data = $request->validate([
        'ids'       => ['required', 'array', 'min:1', 'max:100'],
        'ids.*'     => ['integer'],
        'proof'     => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        'reference' => ['nullable', 'string', 'max:100'],
    ]);

    $payments = Payment::whereIn('id', $data['ids'])->where('refund_status', 'manual_pending')->get();

    if ($payments->isEmpty()) {
        return back()->with('error', __('ui.refund_bulk_none'));
    }

    $path = $request->file('proof')->store('refund-proofs', 'local');

    try {
        DB::transaction(function () use ($payments, $path, $data) {
            foreach ($payments as $payment) {
                $this->markRefunded($payment, $path, $data['reference'] ?? null);
            }
        });
    } catch (\Throwable $e) {
        Storage::disk('local')->delete($path);

        throw $e;
    }

    return back()->with('success', __('ui.refund_bulk_done', [
        'done'    => $payments->count(),
        'skipped' => count($data['ids']) - $payments->count(),
    ]));
}

/** Terima perkiraan biaya gateway sebagai angka aktual untuk beberapa pembayaran sekaligus. */
public function bulkFee(Request $request)
{
    $data = $request->validate([
        'ids'   => ['required', 'array', 'min:1', 'max:100'],
        'ids.*' => ['integer'],
    ]);

    $count = Payment::whereIn('id', $data['ids'])
        ->whereIn('status', ['paid', 'refunded'])
        ->where('gateway_fee_source', 'estimate')
        ->update(['gateway_fee_source' => 'actual']);

    return back()->with($count > 0 ? 'success' : 'error', $count > 0
        ? __('ui.fee_bulk_done', ['count' => $count])
        : __('ui.fee_bulk_none'));
}

/** Bukti transfer refund: hanya admin yang berhak. */
public function refundProof(Payment $payment)
{
    abort_unless($payment->refund_proof_path && Storage::disk('local')->exists($payment->refund_proof_path), 404);

    return Storage::disk('local')->response($payment->refund_proof_path);
}

private function markRefunded(Payment $payment, string $path, ?string $reference): void
{
    $payment->update([
        'status'            => 'refunded',
        'refund_status'     => 'manual_done',
        'refund_reference'  => $reference ?: $payment->refund_reference,
        'refund_proof_path' => $path,
        'refunded_at'       => now(),
    ]);

    if (filled($reference)) {
        Booking::whereKey($payment->booking_id)->update(['refund_reference' => $reference]);
    }
}


        /** Admin mengoreksi biaya gateway dengan angka aktual dari laporan Midtrans. */
    public function correctFee(Request $request, Payment $payment)
    {
        abort_unless(in_array($payment->status, ['paid', 'refunded'], true), 404);

        $data = $request->validate([
            'gateway_fee' => ['required', 'integer', 'min:0', 'max:' . (int) $payment->amount],
        ]);

        $payment->update(['gateway_fee' => $data['gateway_fee'], 'gateway_fee_source' => 'actual']);

        return back()->with('success', __('ui.gateway_fee_saved'));
    }

    public function retryRefund(Payment $payment, MidtransPayments $midtrans)
{
    $result = $midtrans->retryRefund($payment);

    return back()->with($result['ok'] ? 'success' : 'error', $result['ok']
        ? __('ui.refund_retry_done')
        : __('ui.refund_retry_failed', ['reason' => $result['message']]));
}
}