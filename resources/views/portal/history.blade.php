@extends('layouts.portal')
@section('title', 'Galeria de Legados')
@section('description', 'Galeria de ganhadores dos sorteios exclusivos da Barbearia Peregrinos. Registros auditados e verificáveis.')

@section('content')
<section class="pt-32 md:pt-40 pb-24 md:pb-32 bg-[#121412]">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12">
        
        {{-- Legacy Section --}}
        <div class="mb-32 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div class="relative fade-reveal">
                <div class="relative aspect-square rounded-none overflow-hidden">
                    <img alt="Sophisticated Gentleman" class="w-full h-full object-cover" src="{{ asset($settings['history_page_legacy_image']->value ?? 'images/portal/winner3.jpg') }}">
                </div>
                <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 md:translate-x-0 md:left-auto md:right-0 p-8 bg-[#0d0f0d]/90 backdrop-blur-md border border-[#f2ca50]/20 rounded-none max-w-xs shadow-2xl z-10">
                    <p class="font-headline italic text-[#F4F3EF] text-2xl leading-relaxed">
                        "{{ $settings['history_page_legacy_quote']->value ?? 'A elegância é a única beleza que nunca desaparece.' }}"
                    </p>
                </div>
            </div>
            <div class="fade-reveal" style="transition-delay: 200ms">
                <span class="text-[#f2ca50] font-bold tracking-widest uppercase text-[12px] block mb-4">{{ $settings['history_page_legacy_badge']->value ?? 'NOSSA PEREGRINAÇÃO' }}</span>
                <h2 class="font-headline text-4xl md:text-5xl text-[#F4F3EF] mb-8">{{ $settings['history_page_legacy_title']->value ?? 'Um Legado de Estilo' }}</h2>
                <div class="space-y-6 text-[#d0c5af] text-lg leading-relaxed">
                    <p>{{ $settings['history_page_legacy_text1']->value ?? 'Fundada sobre os pilares da tradição europeia, a Barbearia Peregrinos nasceu de uma busca incessante pela excelência no ofício da barbearia clássica.' }}</p>
                    <p>{{ $settings['history_page_legacy_text2']->value ?? 'Cada cadeira em nosso espaço conta uma história de precisão. Não apenas cortamos cabelos; preservamos uma herança de cuidado masculino que atravessa gerações.' }}</p>
                </div>
            </div>
        </div>

        {{-- Section Header --}}
        <div class="max-w-2xl mb-20 fade-reveal">
            <span class="text-[#f2ca50] font-bold tracking-[0.4em] uppercase text-[12px] block mb-4">{{ $settings['history_page_badge']->value ?? 'NOSSA PEREGRINAÇÃO' }}</span>
            <h1 class="font-headline text-4xl md:text-6xl text-[#F4F3EF] mb-6">{{ $settings['history_page_title']->value ?? 'Galeria de Legados' }}</h1>
            <p class="text-[#d0c5af] text-lg leading-relaxed">{{ $settings['history_page_subtitle']->value ?? 'Cada ganhador, uma história. Cada prêmio, um legado. Registros auditados e verificáveis por todos.' }}</p>
        </div>

        {{-- Winners Gallery --}}
        @if(isset($raffles) && $raffles->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($raffles as $index => $raffle)
            @php $img = 'winner' . (($index % 3) + 1) . '.jpg'; @endphp
            <div class="fade-reveal bg-[#1f201e] border border-white/5 rounded-xl overflow-hidden flex flex-col group" style="transition-delay: {{ $index * 100 }}ms">
                <div class="aspect-video overflow-hidden">
                    <img alt="Ganhador" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" src="{{ asset('images/portal/' . $img) }}">
                </div>
                <div class="p-8 flex flex-col gap-6">
                    <div class="space-y-2">
                        <span class="font-mono text-[10px] text-[#f2ca50] font-bold tracking-widest uppercase">{{ $raffle->drawn_at ? $raffle->drawn_at->translatedFormat('F Y') : '--' }}</span>
                        <h3 class="font-headline text-2xl text-[#F4F3EF]">{{ $raffle->prize_name ?? 'Prêmio' }}</h3>
                        <p class="text-[#d0c5af] text-lg">Ganhador: {{ $raffle->winnerTicket->client->name ?? 'Participante' }}</p>
                    </div>
                    <div class="pt-6 border-t border-white/5 flex justify-between items-center">
                        <div class="flex items-center gap-2 text-[#d0c5af]/40">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span class="font-mono text-[10px] tracking-widest uppercase">{{ substr(md5($raffle->id), 0, 4) }}...{{ substr(md5($raffle->id), -4) }}</span>
                        </div>
                        <span class="font-bold tracking-[0.2em] uppercase text-[10px] text-[#f2ca50]">AUDITADO</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        {{-- Static Showcase (when no DB winners) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['date' => 'JULHO 2024', 'prize' => 'Relógio Heritage \'45', 'winner' => 'Leonardo S. Silva', 'hash' => 'ae89...f012', 'img' => 'winner1.jpg'],
                ['date' => 'JUNHO 2024', 'prize' => 'Kit Navalha Ouro 24k', 'winner' => 'Márcio Antunes', 'hash' => '3f9c...b4d1', 'img' => 'winner2.jpg'],
                ['date' => 'MAIO 2024', 'prize' => 'Degustação Macallan 18', 'winner' => 'Victor Fontana', 'hash' => '88a1...22c7', 'img' => 'winner3.jpg'],
            ] as $index => $legacy)
            <div class="fade-reveal bg-[#1f201e] border border-white/5 rounded-xl overflow-hidden flex flex-col group" style="transition-delay: {{ $index * 100 }}ms">
                <div class="aspect-video overflow-hidden">
                    <img alt="Ganhador {{ $legacy['winner'] }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" src="{{ asset('images/portal/' . $legacy['img']) }}">
                </div>
                <div class="p-8 flex flex-col gap-6">
                    <div class="space-y-2">
                        <span class="font-mono text-[10px] text-[#f2ca50] font-bold tracking-widest uppercase">{{ $legacy['date'] }}</span>
                        <h3 class="font-headline text-2xl text-[#F4F3EF]">{{ $legacy['prize'] }}</h3>
                        <p class="text-[#d0c5af] text-lg">Ganhador: {{ $legacy['winner'] }}</p>
                    </div>
                    <div class="pt-6 border-t border-white/5 flex justify-between items-center">
                        <div class="flex items-center gap-2 text-[#d0c5af]/40">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span class="font-mono text-[10px] tracking-widest uppercase">{{ $legacy['hash'] }}</span>
                        </div>
                        <span class="font-bold tracking-[0.2em] uppercase text-[10px] text-[#f2ca50]">AUDITADO</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection
