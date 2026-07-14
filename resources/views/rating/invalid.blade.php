@extends('layouts.app')

@section('title', 'Link Tidak Valid — PromoTix')

@section('content')
<div class="mx-auto max-w-lg px-4 sm:px-6 lg:px-8 py-24 text-center">
    <div class="glass rounded-3xl p-12">
        <div class="text-7xl mb-6">🔒</div>
        <h1 class="text-3xl font-bold mb-4 text-red-400">Link Tidak Valid</h1>
        <p class="text-gray-400 mb-8 leading-relaxed">
            {{ $message }}
        </p>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl glass text-white font-semibold hover:bg-white/10 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
