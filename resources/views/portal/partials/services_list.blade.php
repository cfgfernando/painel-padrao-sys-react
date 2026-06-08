@if(isset($services) && $services->count() > 0)
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($services as $index => $service)
    <div class="glass-panel rounded-xl overflow-hidden group hover:border-[#f2ca50]/20 transition-all duration-300">
        <div class="p-6 h-full flex flex-col">
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-full bg-[#f2ca50]/10 flex items-center justify-center text-[#f2ca50]">
                    <span class="material-symbols-outlined text-lg">content_cut</span>
                </div>
                <span class="font-mono text-[10px] text-[#d0c5af]/40 tracking-widest uppercase">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <h3 class="font-headline text-xl text-[#F4F3EF] mb-2">{{ $service->name }}</h3>
            <p class="text-[#d0c5af] text-sm leading-relaxed flex-1">{{ $service->description ?? 'Serviço premium de barbearia artesanal.' }}</p>
            <div class="mt-6 pt-4 border-t border-white/5 flex items-center justify-between">
                <span class="text-[#f2ca50] font-headline text-xl font-bold">{{ $service->formatted_price }}</span>
                <span class="font-mono text-[10px] text-[#d0c5af]/50 tracking-widest">{{ $service->formatted_duration }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="text-center py-10">
    <p class="text-[#d0c5af]/50 font-mono text-sm uppercase tracking-widest">Nenhum serviço cadastrado.</p>
</div>
@endif
