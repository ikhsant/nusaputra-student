<!-- 4. Collaboration & Live Media Section -->
<section id="collaboration" class="bg-white border-t border-border-hairline py-16 sm:py-20">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]" id="news">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-8 border-b border-border-hairline">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">Nusa Putra Media</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-dark-text mt-1">{{ __('student.nav.news') }}</h2>
            </div>
            <a href="{{ portal_url('media', 'news') }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-brand-maroon hover:text-brand-maroon-dark transition-colors">
                {{ __('student.nav.news') }} &rarr;
            </a>
        </div>

        @if(!empty($latestNews))
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-8">
                @foreach($latestNews as $article)
                    <article class="space-y-3 border-b md:border-b-0 pb-6 md:pb-0 border-border-hairline">
                        @if(!empty($article['image']))
                            <img src="{{ $article['image'] }}" alt="{{ $article['title'] ?? '' }}" class="w-full h-48 object-cover rounded-premium border border-border-hairline">
                        @endif
                        <h3 class="text-lg font-serif font-bold text-dark-text leading-snug">
                            <a href="{{ $article['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-maroon transition-colors">
                                {{ $article['title'] ?? '' }}
                            </a>
                        </h3>
                        @if(!empty($article['excerpt']))
                            <p class="text-sm text-muted-text line-clamp-3">{{ $article['excerpt'] }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @else
            <div class="py-10 text-sm text-muted-text">
                <a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-brand-maroon hover:underline">
                    Nusa Putra Media &rarr;
                </a>
            </div>
        @endif
    </div>
</section>
