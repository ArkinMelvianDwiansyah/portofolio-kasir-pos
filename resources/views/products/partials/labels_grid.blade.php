@if($layout === 'shelf_tag')
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
    @foreach($labels as $label)
    <div class="border-2 border-slate-900 rounded-lg p-3 bg-white flex flex-col justify-between break-inside-avoid">
        <div>
            <p class="text-xs font-bold text-slate-900 uppercase leading-tight line-clamp-2">{{ $label['name'] }}</p>
            <p class="text-[10px] font-mono text-slate-500 mt-0.5">SKU: {{ $label['sku'] }}</p>
        </div>
        <div class="my-2 border-y border-dashed border-slate-300 py-1.5 flex items-baseline justify-between">
            <span class="text-xl font-black text-slate-900 tracking-tight">Rp {{ number_format($label['price'], 0, ',', '.') }}</span>
            <span class="text-xs font-bold text-slate-600">/ {{ $label['unit'] }}</span>
        </div>
        @if($label['is_multi_unit'] && $label['alt_unit'])
        <p class="text-[10px] font-semibold text-emerald-700 mb-1.5">
            Grosir ({{ $label['alt_unit'] }}): Rp {{ number_format($label['alt_price'], 0, ',', '.') }}
        </p>
        @endif
        <div class="flex flex-col items-center pt-1">
            <div class="max-w-full overflow-hidden">{!! $label['svg'] !!}</div>
            <span class="text-[9px] font-mono tracking-widest text-slate-700 mt-0.5">{{ $label['code'] }}</span>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
    @foreach($labels as $label)
    <div class="border border-slate-400 rounded p-2 bg-white text-center flex flex-col items-center justify-between break-inside-avoid">
        <p class="text-[10px] font-bold text-slate-900 leading-tight line-clamp-2 w-full">{{ $label['name'] }}</p>
        <div class="my-1 max-w-full overflow-hidden flex flex-col items-center">
            {!! $label['svg'] !!}
            <span class="text-[8.5px] font-mono tracking-wider text-slate-600 mt-0.5">{{ $label['code'] }}</span>
        </div>
        <div class="w-full text-center font-extrabold text-[11px] text-slate-900 pt-0.5 border-t border-slate-200 tabular-nums">
            Rp {{ number_format($label['price'], 0, ',', '.') }}
        </div>
    </div>
    @endforeach
</div>
@endif
