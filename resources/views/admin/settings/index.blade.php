<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            {{ __('Configurações do Sistema') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    
                    @if (session('success'))
                        <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-4 rounded-lg border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.settings.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($settings as $setting)
                                <div>
                                    <label for="{{ $setting->key }}" class="block font-medium text-sm text-gray-700">
                                        {{ $setting->description ?? ucwords(str_replace('_', ' ', $setting->key)) }}
                                    </label>

                                    @if ($setting->type === 'color')
                                        <div class="flex items-center mt-1">
                                            <input type="color" name="{{ $setting->key }}" id="{{ $setting->key }}" value="{{ $setting->value }}" class="h-10 w-14 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <span class="ml-3 text-sm text-gray-500">{{ $setting->value }}</span>
                                        </div>
                                    @elseif ($setting->type === 'image')
                                        <input type="file" name="{{ $setting->key }}" id="{{ $setting->key }}" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#f1f5f9] file:text-[#1c2434] hover:file:bg-gray-200">
                                        @if ($setting->value)
                                            <div class="mt-2">
                                                <img src="{{ $setting->value }}" alt="Logo Atual" class="h-12 object-contain bg-gray-100 p-1 rounded-md">
                                            </div>
                                        @endif
                                    @else
                                        <input type="text" name="{{ $setting->key }}" id="{{ $setting->key }}" value="{{ $setting->value }}" class="mt-1 border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm block w-full">
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-end mt-4 pt-4 border-t border-gray-100">
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-[17px] text-white hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 transition ease-in-out duration-150">
                                Salvar Configurações
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
