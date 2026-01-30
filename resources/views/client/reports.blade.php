@extends('layouts.app')

@section('title', 'Rapports & Documents')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Rapports & Documents</h1>
                    <p class="text-sm font-medium text-gray-400 mt-1 uppercase tracking-widest">
                        Accédez aux documents mis à votre disposition
                    </p>
                </div>
            </div>
        </div>

        {{-- Files List --}}
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            @if (count($files) > 0)
                <div class="divide-y divide-gray-100">
                    @foreach ($files as $file)
                        <div class="p-6 flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $file['name'] }}</h4>
                                    <div class="flex items-center gap-3 mt-1">
                                        <span
                                            class="text-xs text-gray-400 font-medium uppercase tracking-wider">{{ $file['size'] }}</span>
                                        <span class="text-gray-300">•</span>
                                        <span
                                            class="text-xs text-gray-400 font-medium uppercase tracking-wider">{{ $file['date'] }}</span>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('client.reports.download', ['filename' => $file['filename']]) }}"
                                class="px-4 py-2 bg-white border border-gray-200 text-gray-600 font-bold rounded-lg hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all text-sm flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Télécharger
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-12 text-center">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 text-gray-300 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Aucun document disponible</h3>
                    <p class="text-gray-500 mt-1">Les rapports s'afficheront ici une fois générés.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
