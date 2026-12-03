@extends('account.layout')

@section('back')
    <div>
        <a href="{{ route('account.settings') }}" class="inline-flex items-center gap-2 text-sm font-bold text-sagara-blue hover:text-sagara-navy transition">
            <i class="fa-solid fa-arrow-left"></i> {{ __('ui.back') }}
        </a>
    </div>
@endsection

@section('account')
    <div class="bg-white rounded-3xl border border-slate-100 shadow-md p-6 sm:p-8">
        <h2 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-5">
            {{ __('ui.language_currency') }}
        </h2>

        <form method="POST" action="{{ route('preferences.update') }}" class="space-y-5">
            @csrf

            <div class="grid sm:grid-cols-2 gap-4">
                {{-- BAHASA --}}
                <div>
                    <label for="locale" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        {{ __('ui.language') }}
                    </label>
                    <select id="locale" name="locale"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-sagara-blue focus:ring-sagara-blue">
                        @foreach ($locales as $code => $label)
                            <option value="{{ $code }}" @selected($code === $currentLocale)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('locale')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- MATA UANG --}}
                <div>
                    <label for="currency" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        {{ __('ui.currency') }}
                    </label>
                    <select id="currency" name="currency"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-sagara-blue focus:ring-sagara-blue">
                        @foreach ($currencies as $c)
                            <option value="{{ $c->code }}" @selected($c->code === $currentCode)>
                                {{ $c->code }}@if (!empty($c->name)) &ndash; {{ $c->name }}@endif
                            </option>
                        @endforeach
                    </select>
                    @error('currency')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-sagara-blue hover:bg-sagara-navy text-white text-sm font-bold shadow-md shadow-sagara-blue/20 transition">
                    {{ __('ui.save') }}
                </button>
                <a href="{{ route('account.settings') }}"
                   class="px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-sagara-blue/10 hover:text-sagara-blue text-sm font-bold transition">
                    {{ __('ui.cancel') }}
                </a>
            </div>
        </form>
    </div>
@endsection