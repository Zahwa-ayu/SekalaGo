@php
    $record    = $record ?? null;
    $nameLabel = $nameLabel ?? __('ui.name');
    $locales   = collect(config('sekalago.locales'))->map(fn ($v, $code) => is_array($v) ? ($v['name'] ?? strtoupper($code)) : $v);

    $isRequired = fn ($code) => in_array($code, \App\Services\ManualTranslations::REQUIRED, true);

    $rows      = $record?->translations ?? collect();
    $nameValue = old('name', $rows->firstWhere('locale', 'id')?->name ?? $rows->first()?->name ?? '');

    $card  = 'bg-white rounded-3xl border border-slate-100 shadow-md p-6';
    $lbl   = 'block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1';
    $input = 'w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sagara-blue';
    $chip  = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition';

    // Indonesia dan English selalu tampil. Bahasa lain tampil hanya jika sudah ada isinya (data lama atau isian sebelumnya).
    $filled = [];
    foreach ($locales as $code => $name) {
        $filled[$code] = filled(old("description.$code", $rows->firstWhere('locale', $code)?->description ?? ''));
    }
    $shown   = fn ($code) => $isRequired($code) || $filled[$code];
    $hasMore = $locales->keys()->contains(fn ($code) => ! $shown($code));
@endphp

<div class="space-y-6">
    {{-- NAMA (SATU UNTUK SEMUA BAHASA) --}}
    <div class="{{ $card }} space-y-2">
        <label class="{{ $lbl }}">{{ $nameLabel }}</label>
        <input type="text" name="name" value="{{ $nameValue }}" maxlength="255" required class="{{ $input }}">
        <p class="text-[11px] text-slate-400">{{ __('ui.name_single_hint') }}</p>
    </div>

    {{-- DESKRIPSI PER BAHASA --}}
    @foreach ($locales as $code => $name)
        <div data-locale-card="{{ $code }}" class="{{ $card }} space-y-3 {{ $shown($code) ? '' : 'hidden' }}">
            <div class="flex items-center justify-between gap-3">
                <h3 class="font-extrabold text-slate-900">
                    {{ __('ui.description') }} {{ $name }} ({{ strtoupper($code) }})
                    <span class="ml-1 text-[11px] font-bold {{ $isRequired($code) ? 'text-red-600' : 'text-slate-400' }}">{{ $isRequired($code) ? __('ui.lang_required') : __('ui.lang_optional') }}</span>
                </h3>

                @unless ($isRequired($code))
                    <button type="button" data-remove-locale="{{ $code }}" class="text-xs font-bold text-slate-400 hover:text-red-600 transition">
                        <i class="fa-solid fa-xmark"></i> {{ __('ui.lang_close') }}
                    </button>
                @endunless
            </div>

            <textarea name="description[{{ $code }}]" rows="4" maxlength="2000" @required($isRequired($code)) class="{{ $input }}">{{ old("description.$code", $rows->firstWhere('locale', $code)?->description ?? '') }}</textarea>
        </div>
    @endforeach

    {{-- TAMBAHKAN BAHASA LAINNYA --}}
    <div id="lang-picker" class="{{ $hasMore ? '' : 'hidden' }}">
        <button type="button" id="lang-toggle"
                class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-3xl border-2 border-dashed border-slate-200 text-sm font-bold text-slate-500 hover:border-sagara-blue hover:text-sagara-blue transition">
            <i class="fa-solid fa-language"></i> {{ __('ui.add_other_language') }}
        </button>

        <div id="lang-menu" class="hidden mt-3 flex flex-wrap gap-2">
            @foreach ($locales as $code => $name)
                @unless ($isRequired($code))
                    <button type="button" data-add-locale="{{ $code }}" class="{{ $chip }} {{ $shown($code) ? 'hidden' : '' }}">
                        <i class="fa-solid fa-plus"></i> {{ $name }} ({{ strtoupper($code) }})
                    </button>
                @endunless
            @endforeach
        </div>
    </div>
</div>

<script>
    (function () {
        const picker = document.getElementById('lang-picker');
        const toggle = document.getElementById('lang-toggle');
        const menu   = document.getElementById('lang-menu');
        if (!picker || !toggle || !menu) return;

        const addButtons = () => Array.from(document.querySelectorAll('[data-add-locale]'));
        const cardOf     = (code) => document.querySelector('[data-locale-card="' + code + '"]');

        const refresh = () => {
            const remaining = addButtons().some((b) => !b.classList.contains('hidden'));
            picker.classList.toggle('hidden', !remaining);
            if (!remaining) menu.classList.add('hidden');
        };

        toggle.addEventListener('click', () => menu.classList.toggle('hidden'));

        addButtons().forEach((btn) => btn.addEventListener('click', () => {
            const card = cardOf(btn.dataset.addLocale);
            if (!card) return;
            card.classList.remove('hidden');
            btn.classList.add('hidden');
            card.querySelector('textarea')?.focus();
            refresh();
        }));

        document.querySelectorAll('[data-remove-locale]').forEach((btn) => btn.addEventListener('click', () => {
            const code = btn.dataset.removeLocale;
            const card = cardOf(code);
            if (!card) return;
            card.querySelectorAll('textarea').forEach((el) => { el.value = ''; });
            card.classList.add('hidden');
            document.querySelector('[data-add-locale="' + code + '"]')?.classList.remove('hidden');
            refresh();
        }));
    })();
</script>