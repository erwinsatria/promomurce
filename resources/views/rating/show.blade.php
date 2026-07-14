@extends('layouts.app')

@section('title', 'Berikan Rating — PromoTix')

@section('content')
<div class="mx-auto max-w-lg px-4 sm:px-6 lg:px-8 py-16" x-data="ratingForm()">

    {{-- Order Info --}}
    <div class="glass rounded-2xl p-6 mb-8">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-500/20 to-accent-500/20 flex items-center justify-center">
                <svg class="w-6 h-6 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-400">Pesanan</p>
                <p class="font-bold text-white">{{ $order->order_number }}</p>
            </div>
        </div>
    </div>

    {{-- Rating Form --}}
    <div class="glass rounded-3xl p-8">
        <div class="text-center mb-8">
            <div class="text-5xl mb-4">⭐</div>
            <h1 class="text-2xl font-bold mb-2">Bagaimana Pengalaman Anda?</h1>
            <p class="text-sm text-gray-400">Ulasan Anda sangat berarti untuk meningkatkan layanan kami</p>
        </div>

        <form action="{{ route('rating.store', $ratingToken->token) }}" method="POST" class="space-y-6">
            @csrf

            {{-- Star Rating --}}
            <div class="flex justify-center gap-2">
                <template x-for="star in 5" :key="star">
                    <button type="button" @click="rating = star" @mouseenter="hover = star" @mouseleave="hover = 0"
                        class="focus:outline-none transition-transform hover:scale-125 active:scale-95">
                        <svg class="w-12 h-12 transition-colors" :class="(hover || rating) >= star ? 'text-yellow-400' : 'text-gray-600'" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </button>
                </template>
            </div>

            <input type="hidden" name="stars" x-model="rating">

            <div class="text-center text-sm font-medium" :class="ratingLabel.color">
                <span x-text="ratingLabel.text"></span>
            </div>

            {{-- Review Text --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Komentar (opsional)</label>
                <textarea name="review" rows="4" placeholder="Ceritakan pengalaman Anda..."
                    class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all resize-none"></textarea>
            </div>

            @if($errors->any())
                <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Submit --}}
            <button type="submit" :disabled="!rating"
                class="w-full flex items-center justify-center gap-2 px-8 py-4 rounded-2xl bg-gradient-to-r from-brand-500 to-accent-500 text-white font-semibold text-lg shadow-lg transition-all hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Kirim Ulasan
            </button>
        </form>
    </div>
</div>

<script>
function ratingForm() {
    return {
        rating: 0,
        hover: 0,
        get ratingLabel() {
            const r = this.hover || this.rating;
            const labels = {
                0: { text: 'Pilih rating', color: 'text-gray-500' },
                1: { text: 'Sangat Buruk 😞', color: 'text-red-400' },
                2: { text: 'Buruk 😕', color: 'text-orange-400' },
                3: { text: 'Cukup 😐', color: 'text-yellow-400' },
                4: { text: 'Bagus 😊', color: 'text-green-400' },
                5: { text: 'Sangat Bagus! 🤩', color: 'text-brand-400' },
            };
            return labels[r] || labels[0];
        }
    }
}
</script>
@endsection
