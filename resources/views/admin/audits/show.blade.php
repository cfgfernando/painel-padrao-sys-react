@extends('layouts.app')

@section('header_title', 'Detalhes da Auditoria')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-title uppercase tracking-tighter">Detalhes do Evento</h1>
            <p class="text-neutral-500 font-medium mt-2">Log de Sistema #{{ $audit->id }}</p>
        </div>
        <a href="{{ route('admin.audits.index') }}" class="btn-neo btn-secondary px-6">Voltar</a>
    </div>

    <div class="card-neo p-8 space-y-6">
        <div class="grid grid-cols-2 gap-8">
            <div>
                <p class="text-[10px] font-bold text-neutral-500 uppercase tracking-widest mb-1">Operador</p>
                <p class="font-bold text-title">{{ $audit->user->name ?? 'SYSTEM' }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold text-neutral-500 uppercase tracking-widest mb-1">Endereço IP</p>
                <code class="px-2 py-1 bg-neutral-100 rounded text-neutral-600 text-sm font-mono">{{ $audit->ip_address }}</code>
            </div>
            <div>
                <p class="text-[10px] font-bold text-neutral-500 uppercase tracking-widest mb-1">Ação</p>
                <p class="font-bold text-accent">{{ $audit->action }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold text-neutral-500 uppercase tracking-widest mb-1">Data / Hora</p>
                <p class="font-bold text-title">{{ $audit->created_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>

        <hr class="border-neutral-100">

        <div>
            <p class="text-[10px] font-bold text-neutral-500 uppercase tracking-widest mb-3">Payload (Detalhes)</p>
            <pre class="bg-neutral-900 text-neutral-300 p-6 rounded-xl overflow-x-auto text-xs font-mono border border-white/5 shadow-inner">
{{ json_encode($audit->description, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
            </pre>
        </div>
    </div>
</div>
@endsection
