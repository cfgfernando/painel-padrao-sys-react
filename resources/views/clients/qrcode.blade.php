@extends('layouts.app')
@section('title', 'QR Code de Autocadastro')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">QR Code de Autocadastro</h1>
            <p class="text-sm text-slate-500 mt-1">Exiba ou imprima este QR Code para que os clientes façam o cadastro pelo próprio celular.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('clients.index') }}" class="btn-neo px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700">
                <i class="fas fa-arrow-left mr-2"></i> Voltar
            </a>
            <button onclick="window.print()" class="btn-neo px-4 py-2 text-white" style="background-color: {{ $systemSettings['accent_color'] ?? '#2563eb' }};">
                <i class="fas fa-print mr-2"></i> Imprimir
            </button>
        </div>
    </div>

    <!-- QR Code Card -->
    <div class="card-neo p-10 flex flex-col items-center justify-center text-center bg-white">
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-blue-600 mb-4">
                <span class="material-symbols-outlined text-3xl">qr_code_scanner</span>
            </div>
            <h2 class="text-xl font-bold text-slate-800 uppercase tracking-wide">Cadastro de Clientes</h2>
            <p class="text-slate-500 mt-2 max-w-md mx-auto">Aponte a câmera do seu celular para o código abaixo para iniciar o seu cadastro em nosso sistema.</p>
        </div>

        <div class="p-6 bg-white border-2 border-dashed border-slate-200 rounded-2xl mb-8 print:border-none print:p-0">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($url) }}" alt="QR Code" width="300" height="300" />
        </div>

        <div class="w-full max-w-md">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Link Direto</p>
            <div class="flex items-center gap-2">
                <input type="text" value="{{ $url }}" readonly class="input-neo font-mono text-sm" id="urlInput">
                <button type="button" onclick="copyUrl()" class="btn-neo px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700" title="Copiar Link">
                    <i class="fas fa-copy"></i>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyUrl() {
        var copyText = document.getElementById("urlInput");
        copyText.select();
        copyText.setSelectionRange(0, 99999); /* For mobile devices */
        navigator.clipboard.writeText(copyText.value);
        
        alert("Link copiado para a área de transferência!");
    }
</script>
@endpush
@endsection
