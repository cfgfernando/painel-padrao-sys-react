@extends('layouts.portal')
@section('title', 'Grooming & Care')
@section('description', 'Produtos premium de grooming masculino — selecionados para o homem moderno que valoriza qualidade e tradição.')

@section('content')
<section class="pt-32 md:pt-40 pb-24 md:pb-32 bg-[#121412]">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12">
        {{-- Section Header --}}
        <div class="max-w-2xl mb-20 fade-reveal">
            <span class="text-[#f2ca50] font-bold tracking-[0.4em] uppercase text-[12px] block mb-4">CURATED COLLECTION</span>
            <h1 class="font-headline text-4xl md:text-6xl text-[#F4F3EF] mb-6">Grooming & Care</h1>
            <p class="text-[#d0c5af] text-lg leading-relaxed">Uma seleção curada dos melhores produtos para o ritual diário do homem que não faz concessões com a qualidade.</p>
        </div>

        {{-- Products Grid --}}
        @if(isset($products) && $products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $index => $product)
            @php $img = 'product' . (($index % 3) + 1) . '.jpg'; @endphp
            <div class="fade-reveal glass-panel rounded-[20px] overflow-hidden group hover:border-[#f2ca50]/20 transition-all duration-500" style="transition-delay: {{ $index * 80 }}ms">
                <div class="aspect-[4/3] overflow-hidden">
                    <img alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" src="{{ asset('images/portal/' . $img) }}">
                </div>
                <div class="p-8">
                    <div class="flex items-center gap-3 mb-4">
                        @php $color = $product->stock_status_color ?? 'amber'; @endphp
                        <span class="font-mono text-[9px] tracking-[0.2em] uppercase font-bold px-3 py-1 rounded-full border
                            {{ $color === 'green' ? 'bg-green-500/10 text-green-400 border-green-500/20' :
                               ($color === 'red' ? 'bg-red-500/10 text-red-400 border-red-500/20' :
                               'bg-[#f2ca50]/10 text-[#f2ca50] border-[#f2ca50]/20') }}">
                            {{ $product->stock_status_label ?? 'HERITAGE' }}
                        </span>
                    </div>
                    <h3 class="font-headline text-xl text-[#F4F3EF] mb-2 group-hover:text-[#f2ca50] transition-colors">{{ $product->name }}</h3>
                    <p class="text-[#d0c5af] text-sm leading-relaxed mb-6">{{ $product->description ?? '' }}</p>
                    <div class="flex items-center justify-between pt-6 border-t border-white/5">
                        <span class="text-[#f2ca50] font-headline text-2xl font-bold">{{ $product->formatted_price }}</span>
                        <button class="px-6 py-2 border border-[#f2ca50]/30 text-[#f2ca50] text-[10px] font-bold tracking-[0.2em] uppercase hover:bg-[#f2ca50] hover:text-[#6b5500] transition-all rounded-full btn-press">
                            ADICIONAR
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 glass-panel rounded-[24px]">
            <svg class="w-16 h-16 text-[#d0c5af]/20 mx-auto mb-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <p class="text-[#d0c5af]/50 font-mono text-sm uppercase tracking-widest">Nenhum produto cadastrado</p>
            <p class="text-[#d0c5af]/30 text-sm mt-2">Os produtos serão exibidos aqui quando cadastrados.</p>
        </div>
        @endif
    </div>
</section>
@endsection
