@extends('layouts.app')

@section('content')
    @php
        $money = fn ($value) => format_price($value, 'IDR');
        $statusStyle = [
            'pending'  => 'bg-amber-100 text-amber-700',
            'paid'     => 'bg-emerald-100 text-emerald-700',
            'failed'   => 'bg-red-100 text-red-700',
            'expired'  => 'bg-slate-100 text-slate-500',
            'refunded' => 'bg-sky-100 text-sky-700',
        ];
        $tabs  = [null => 'all', 'refund' => 'payments_tab_refund', 'failed' => 'payments_tab_failed'];
        $input = 'rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/30';
    @endphp

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ __('ui.payments') }}</h1>
            <p class="text-sm text-slate-500 mt-1">{{ __('ui.payments_hint') }}</p>
        </div>

        @if ($driver !== 'midtrans')
            <div class="rounded-2xl bg-amber-50 border border-amber-200 px-5 py-3 text-sm text-amber-800">
                <i class="fa-solid fa-flask"></i> {{ __('ui.payments_mock_mode') }}
            </div>
        @endif

        @if ($errors->any())
            <ul class="px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs list-disc list-inside">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif

        {{-- BIAYA GATEWAY --}}
        <div class="grid sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-md p-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ __('ui.gateway_fee_month') }}</div>
                <div class="text-xl font-black text-slate-900 mt-1">{{ $money($fees['month']) }}</div>
            </div>
            <div class="bg-white rounded-2xl border {{ $fees['estimated'] > 0 ? 'border-amber-200' : 'border-slate-100' }} shadow-md p-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ __('ui.gateway_fee_estimated') }}</div>
                <div class="text-xl font-black {{ $fees['estimated'] > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-1">{{ $fees['estimated'] }}</div>
                <div class="text-[11px] text-slate-500">{{ __('ui.gateway_fee_estimated_hint') }}</div>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach ($tabs as $value => $label)
                <a href="{{ route('admin.payments.index', $value ? ['view' => $value] : []) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ (string) $view === (string) $value ? 'bg-sagara-navy text-white shadow-md' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ __('ui.' . $label) }}
                    @if ($value === 'refund' && $manualCount > 0)
                        <span class="ml-1 px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px]">{{ $manualCount }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        <x-date-filter :by="['created' => __('ui.date_by_created'), 'paid' => __('ui.date_by_paid')]" />

        {{-- AKSI UNTUK YANG DICENTANG (muncul setelah ada yang dipilih) --}}
        <form id="bulk-form" method="POST" enctype="multipart/form-data"
              class="hidden sticky top-20 z-10 bg-white rounded-2xl border border-sky-200 shadow-lg px-4 py-3 flex flex-wrap items-center gap-3">
            @csrf
            <span class="text-sm font-bold text-slate-700"><span id="bulk-count">0</span> {{ __('ui.bulk_selected') }}</span>

            <div id="bulk-refund" class="hidden flex flex-wrap items-center gap-2">
                <input type="file" name="proof" accept="image/jpeg,image/png,image/webp,application/pdf" class="text-xs max-w-56" aria-label="{{ __('ui.payout_proof') }}">
                <input name="reference" maxlength="100" placeholder="{{ __('ui.payout_reference_optional') }}" class="{{ $input }} w-44">
                <button formaction="{{ route('admin.payments.bulk-refunded') }}" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition whitespace-nowrap">
                    {{ __('ui.refund_mark_done') }}
                </button>
            </div>

            <button id="bulk-fee" formaction="{{ route('admin.payments.bulk-fee') }}" formnovalidate
                    class="hidden px-3 py-2 rounded-xl bg-slate-100 hover:bg-sky-100 hover:text-sky-700 text-slate-700 text-xs font-bold transition whitespace-nowrap">
                {{ __('ui.fee_confirm_estimates') }}
            </button>
        </form>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-3 w-8"><input type="checkbox" id="check-all" class="rounded border-slate-300 text-sky-500" aria-label="{{ __('ui.select_all') }}"></th>
                            <th class="text-left px-3 py-3">{{ __('ui.payment_order') }}</th>
                            <th class="text-left px-3 py-3">{{ __('ui.payment_method') }}</th>
                            <th class="text-right px-3 py-3">{{ __('ui.payout_amount') }}</th>
                            <th class="text-left px-3 py-3">{{ __('ui.kpi_gateway') }}</th>
                            <th class="text-left px-3 py-3">{{ __('ui.account_status') }}</th>
                            <th class="text-left px-3 py-3">{{ __('ui.payout_created_on') }}</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($payments as $payment)
                            @php
                                $settled   = in_array($payment->status, ['paid', 'refunded'], true);
                                $isRefund  = $payment->refund_status === 'manual_pending';
                                $isEstimate = $settled && $payment->gateway_fee_source === 'estimate';
                            @endphp
                            <tr class="hover:bg-slate-50/60 align-top">
                                <td class="px-4 py-3">
                                    @if ($isRefund || $isEstimate)
                                        <input type="checkbox" name="ids[]" value="{{ $payment->id }}" form="bulk-form"
                                               data-refund="{{ $isRefund ? 1 : 0 }}" data-fee="{{ $isEstimate ? 1 : 0 }}"
                                               class="row-check rounded border-slate-300 text-sky-500">
                                    @endif
                                </td>

                                <td class="px-3 py-3">
                                    <div class="font-mono text-xs font-bold text-slate-800">{{ $payment->order_id }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $payment->booking?->hotel_name }}</div>
                                </td>

                                <td class="px-3 py-3 text-xs">
                                    <div class="font-semibold text-slate-700">{{ $payment->methodLabel() }}</div>

                                    @if ($isRefund)
                                        <div class="mt-1 text-[10px] font-bold {{ $payment->refundsAutomatically() ? 'text-amber-600' : 'text-slate-500' }}">
                                            {{ $payment->refundsAutomatically() ? __('ui.refund_route_auto_failed') : __('ui.refund_route_manual') }}
                                        </div>
                                    @endif

                                    @if ($payment->transaction_id)
                                        <div class="font-mono text-[10px] text-slate-400" title="{{ __('ui.midtrans_transaction_id') }}">{{ Str::limit($payment->transaction_id, 14, '...') }}</div>
                                    @endif
                                </td>

                                <td class="px-3 py-3 text-right font-bold text-slate-900">{{ $money($payment->amount) }}</td>

                                <td class="px-3 py-3">
                                    @if ($settled)
                                        <form method="POST" action="{{ route('admin.payments.fee', $payment) }}" class="flex items-center gap-1.5">
                                            @csrf
                                            <input type="number" name="gateway_fee" min="0" max="{{ $payment->amount }}" required value="{{ $payment->gateway_fee }}" class="{{ $input }} w-24">
                                            <button class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-sky-100 hover:text-sky-700 text-slate-700 text-[11px] font-bold transition">{{ __('ui.gateway_fee_save') }}</button>
                                        </form>
                                        <div class="mt-1 text-[10px] font-bold {{ $payment->gateway_fee_source === 'actual' ? 'text-emerald-600' : 'text-amber-600' }}">
                                            {{ $payment->gateway_fee_source === 'actual' ? __('ui.gateway_fee_actual') : __('ui.gateway_fee_estimate') }}
                                        </div>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>

                                <td class="px-3 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold whitespace-nowrap {{ $statusStyle[$payment->status] ?? 'bg-slate-100 text-slate-600' }}">{{ __('ui.payment_status_' . $payment->status) }}</span>
                                    @if ($isRefund)
                                        <div class="mt-1 text-[11px] font-bold text-rose-600">{{ __('ui.refund_manual_pending') }}</div>
                                    @elseif ($payment->refund_reference)
                                        <div class="mt-1 text-[11px] text-slate-500">{{ $payment->refund_reference }}</div>
                                    @endif
                                    @if ($payment->refund_proof_path)
                                        <a href="{{ route('admin.payments.refund-proof', $payment) }}" target="_blank" rel="noopener" class="mt-1 inline-block text-[11px] font-bold text-sagara-blue hover:text-sagara-navy hover:underline">
                                            <i class="fa-solid fa-paperclip"></i> {{ __('ui.payout_proof_view') }}
                                        </a>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $payment->created_at->format('d/m/Y H:i') }}</td>

                                <td class="px-6 py-3">
                                    @if ($isRefund && $payment->refundsAutomatically())
                                        <form method="POST" action="{{ route('admin.payments.retry-refund', $payment) }}" class="mb-2 w-52">
                                            @csrf
                                            <button class="w-full px-3 py-1.5 rounded-lg bg-sagara-blue hover:bg-sagara-navy text-white text-[11px] font-bold transition">
                                                <i class="fa-solid fa-rotate-right"></i> {{ __('ui.refund_retry_auto') }}
                                            </button>
                                        </form>
                                    @endif

                                    @if ($isRefund)
                                        <form method="POST" action="{{ route('admin.payments.refunded', $payment) }}" enctype="multipart/form-data" class="flex flex-col gap-1.5 w-52">
                                            @csrf
                                            <input type="file" name="proof" required accept="image/jpeg,image/png,image/webp,application/pdf" class="text-[11px]" aria-label="{{ __('ui.payout_proof') }}">
                                            <input name="reference" maxlength="100" placeholder="{{ __('ui.payout_reference_optional') }}" class="{{ $input }}">
                                            <button class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition">{{ __('ui.refund_mark_done') }}</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-6 py-10 text-center text-slate-400 text-sm">{{ __('ui.no_results') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4">{{ $payments->links() }}</div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const bar     = document.getElementById('bulk-form');
            const count   = document.getElementById('bulk-count');
            const refund  = document.getElementById('bulk-refund');
            const fee     = document.getElementById('bulk-fee');
            const all     = document.getElementById('check-all');
            const checks  = () => Array.from(document.querySelectorAll('.row-check'));

            function refresh() {
                const picked = checks().filter((c) => c.checked);
                bar.classList.toggle('hidden', picked.length === 0);
                count.textContent = picked.length;
                refund.classList.toggle('hidden', !picked.some((c) => c.dataset.refund === '1'));
                fee.classList.toggle('hidden', !picked.some((c) => c.dataset.fee === '1'));
                all.checked = picked.length > 0 && picked.length === checks().length;
            }

            checks().forEach((c) => c.addEventListener('change', refresh));
            all.addEventListener('change', () => { checks().forEach((c) => { c.checked = all.checked; }); refresh(); });
        })();
    </script>
@endpush