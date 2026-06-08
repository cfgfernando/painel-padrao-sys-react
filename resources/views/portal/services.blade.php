@extends('layouts.portal')
@section('title', 'Signature Services')
@section('description', 'Serviços premium de barbearia clássica — cortes artesanais, barbas esculpidas e rituais de cuidado masculino.')

@section('content')
<section class="pt-32 md:pt-40 pb-24 md:pb-32 bg-[#121412]">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12">
        {{-- Section Header --}}
        <div class="max-w-2xl mb-20 fade-reveal">
            <span class="text-[#f2ca50] font-bold tracking-[0.4em] uppercase text-[12px] block mb-4">SIGNATURE COLLECTION</span>
            <h1 class="font-headline text-4xl md:text-6xl text-[#F4F3EF] mb-6">Nossos Serviços</h1>
            <p class="text-[#d0c5af] text-lg leading-relaxed">Cada serviço é um ritual meticulosamente elaborado, unindo técnicas ancestrais a padrões contemporâneos de excelência.</p>
        </div>

        {{-- Services Grid --}}
        @if(isset($services) && $services->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $index => $service)
            <div class="fade-reveal gold-border-gradient rounded-[20px] overflow-hidden group hover:shadow-[0_0_40px_rgba(242,202,80,0.08)] transition-all duration-500" style="transition-delay: {{ $index * 80 }}ms">
                <div class="bg-[#1f201e] p-8 md:p-10 h-full flex flex-col rounded-[19px]">
                    <div class="flex items-start justify-between mb-6">
                        <div class="w-14 h-14 rounded-full bg-[#f2ca50]/10 flex items-center justify-center text-[#f2ca50] group-hover:bg-[#f2ca50] group-hover:text-[#6b5500] transition-all duration-500">
                            <span class="material-symbols-outlined text-2xl">content_cut</span>
                        </div>
                        <span class="font-mono text-[10px] text-[#d0c5af]/40 tracking-widest uppercase">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h3 class="font-headline text-2xl text-[#F4F3EF] mb-3 group-hover:text-[#f2ca50] transition-colors">{{ $service->name }}</h3>
                    <p class="text-[#d0c5af] text-sm leading-relaxed flex-1">{{ $service->description ?? 'Serviço premium de barbearia artesanal com acabamento impecável.' }}</p>
                    <div class="mt-8 pt-6 border-t border-white/5 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <span class="text-[#f2ca50] font-headline text-2xl font-bold">{{ $service->formatted_price }}</span>
                            <span class="font-mono text-[10px] text-[#d0c5af]/50 tracking-widest bg-white/5 px-2 py-1 rounded">{{ $service->formatted_duration }}</span>
                        </div>
                        <button class="px-6 py-2 border border-[#f2ca50]/30 text-[#f2ca50] text-[10px] font-bold tracking-[0.2em] uppercase hover:bg-[#f2ca50] hover:text-[#6b5500] transition-all rounded-full btn-press opacity-0 group-hover:opacity-100">
                            RESERVAR
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 glass-panel rounded-[24px]">
            <svg class="w-16 h-16 text-[#d0c5af]/20 mx-auto mb-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/></svg>
            <p class="text-[#d0c5af]/50 font-mono text-sm uppercase tracking-widest">Nenhum serviço cadastrado</p>
            <p class="text-[#d0c5af]/30 text-sm mt-2">Os serviços serão exibidos aqui quando cadastrados.</p>
        </div>
        @endif
    </div>
</section>
@endsection
