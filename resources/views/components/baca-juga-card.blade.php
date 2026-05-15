<a href="{{ route('landing.post', $post->slug) }}" class="group my-8 block overflow-hidden rounded-xl border border-blue-100 bg-blue-50/50 transition hover:bg-blue-50 hover:shadow-md no-underline">
    <div class="flex items-center gap-4 sm:gap-6">
        <div class="relative h-24 w-32 shrink-0 sm:h-32 sm:w-48">
            <img src="{{ asset($post->featured_image ? 'storage/' . $post->featured_image : 'images/landing/news-card.jpg') }}" alt="{{ $post->title }}" class="absolute inset-0 h-full w-full object-cover transition group-hover:scale-105">
            <div class="absolute inset-0 bg-[#073f87]/10 group-hover:bg-transparent transition"></div>
        </div>
        <div class="py-3 pr-4 sm:py-5 sm:pr-6">
            <p class="mb-1 text-[12px] font-bold tracking-wider text-[#073f87] sm:text-[13px] uppercase">BACA JUGA :</p>
            <h3 class="m-0 line-clamp-2 text-[15px] font-bold leading-snug text-[#0b326f] sm:text-[18px] group-hover:underline">{{ $post->title }}</h3>
        </div>
    </div>
</a>
