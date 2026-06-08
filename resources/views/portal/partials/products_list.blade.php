@if(isset($products) && $products->count() > 0)
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($products as $index => $product)
    @php $img = 'product' . (($index % 3) + 1) . '.jpg'; @endphp
    <div class="glass-panel rounded-xl overflow-hidden group hover:border-[#f2ca50]/20 transition-all duration-300">
        <div class="flex h-full">
            <div class="w-1/3 overflow-hidden">
                <img alt="{{ $product->name }}" class="w-full h-full object-cover" src="{{ asset('images/portal/' . $img) }}">
            </div>
            <div class="w-2/3 p-5 flex flex-col">
                <div class="flex items-center gap-2 mb-2">
                    @php $color = $product->stock_status_color ?? 'amber'; @endphp
                    <span class="font-mono text-[8px] tracking-[0.2em] uppercase font-bold px-2 py-0.5 rounded-full border
                        {{ $color === 'green' ? 'bg-green-500/10 text-green-400 border-green-500/20' :
                           ($color === 'red' ? 'bg-red-500/10 text-red-400 border-red-500/20' :
                           'bg-[#f2ca50]/10 text-[#f2ca50] border-[#f2ca50]/20') }}">
                        {{ $product->stock_status_label ?? 'HERITAGE' }}
                    </span>
                </div>
                <h3 class="font-headline text-lg text-[#F4F3EF] mb-1">{{ $product->name }}</h3>
                <p class="text-[#d0c5af] text-xs leading-relaxed flex-1">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>
                <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between">
                    <span class="text-[#f2ca50] font-headline text-lg font-bold">{{ $product->formatted_price }}</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="text-center py-10">
    <p class="text-[#d0c5af]/50 font-mono text-sm uppercase tracking-widest">Nenhum produto cadastrado.</p>
</div>
@endif
