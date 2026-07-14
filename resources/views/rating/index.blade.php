@extends('layouts.app')

@section('title', 'Ulasan & Rating — ' . ($storeName ?? 'PromoTix'))

@section('content')
<section class="py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl sm:text-4xl font-bold mb-4">Ulasan & Rating</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Terima kasih untuk semua pelanggan yang telah mempercayakan {{ $storeName ?? 'PromoTix' }} sebagai platform pilihanmu.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse($ratings as $rating)
                @php
                    $phone = $rating->order->customer_phone ?? '';
                    if (strlen($phone) > 6) {
                        $maskedPhone = substr($phone, 0, 4) . str_repeat('*', strlen($phone) - 6) . substr($phone, -2);
                    } else {
                        $maskedPhone = $phone ?: 'Pelanggan';
                    }
                    $customerName = $rating->order->customer_name ?? 'Pelanggan';
                    $productName = $rating->order->product->name ?? $rating->order->item_type_label;
                    $categoryName = $rating->order->product->category->name ?? '';
                @endphp
                <div class="glass rounded-2xl p-6 card-hover flex flex-col h-full">
                    @if($categoryName)
                        <div class="text-xs font-semibold text-brand-400 uppercase tracking-wider mb-3">
                            {{ $categoryName }}
                        </div>
                    @endif
                    
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-1">
                            @for($j = 1; $j <= 5; $j++)
                                <svg class="w-4 h-4 {{ $j <= $rating->stars ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <div class="text-xs text-gray-500">{{ $rating->created_at->format('d/m/Y') }}</div>
                    </div>

                    <div class="text-sm font-medium text-gray-300 mb-1 truncate" title="{{ $productName }}">
                        {{ $productName }}
                    </div>

                    @if($rating->review)
                        <p class="text-sm text-gray-400 mb-4 flex-grow leading-relaxed italic whitespace-normal mt-2">
                            "{{ $rating->review }}"
                        </p>
                    @else
                        <div class="flex-grow mb-4"></div>
                    @endif

                    <div class="flex items-center gap-3 pt-4 border-t border-white/5 mt-auto">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-500 to-accent-500 flex items-center justify-center text-xs font-bold shrink-0">
                            {{ strtoupper(substr($customerName, 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-sm font-medium text-white truncate">{{ $maskedPhone }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <p class="text-gray-400 text-lg">Belum ada ulasan saat ini.</p>
                </div>
            @endforelse
        </div>

        <div class="flex justify-center mt-8">
            {{ $ratings->links('pagination::tailwind') }}
        </div>
    </div>
</section>
@endsection
