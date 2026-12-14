@props(['variant' => 'light'])
@php
    $currentTheme = $activeTheme ?? \App\Support\ThemeManager::DEFAULT_THEME;
    $themes = $availableThemes ?? \App\Support\ThemeManager::all();
@endphp
<div class="inline-flex items-center rounded-xl p-1 border {{ $variant === 'dark' ? 'bg-slate-800/80 border-slate-700' : 'bg-slate-100 border-slate-200' }}" role="group" aria-label="Pilih Tema UI">
    @foreach($themes as $slug => $meta)
        @php $isActive = $currentTheme === $slug; @endphp
        <form action="{{ route('theme.switch') }}" method="POST" class="inline">
            @csrf
            <input type="hidden" name="theme" value="{{ $slug }}">
            <button type="submit"
                    class="px-2.5 py-1.5 rounded-lg text-xs font-semibold transition-all cursor-pointer flex items-center gap-1.5 whitespace-nowrap {{ $isActive
                        ? ($slug === 'fnb-tave'
                            ? 'bg-sky-600 text-white shadow-sm'
                            : ($variant === 'dark' ? 'bg-emerald-500 text-white shadow-sm' : 'bg-white text-slate-900 shadow-sm border border-slate-200'))
                        : ($variant === 'dark' ? 'text-slate-300 hover:text-white' : 'text-slate-600 hover:text-slate-900') }}"
                    title="{{ $meta['name'] }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $slug === 'fnb-tave' ? ($isActive ? 'bg-white' : 'bg-sky-500') : ($isActive && $variant === 'dark' ? 'bg-white' : 'bg-emerald-500') }}"></span>
                <span>{{ $meta['short'] }}</span>
            </button>
        </form>
    @endforeach
</div>
