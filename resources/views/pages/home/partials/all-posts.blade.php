<!-- Standalone Section: All Posts (Excluding SCAU Department) -->
<section id="all-posts" class="bg-slate-bg py-16 sm:py-24 scroll-mt-24">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] space-y-10">
        <!-- Editorial Section Header -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-5 border-b border-border-hairline">
            <div class="space-y-1.5 max-w-2xl">
                <span class="text-xs font-bold text-brand-maroon uppercase tracking-[0.2em] block">
                    {{ __('student.info.sections.all_posts.eyebrow') }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-serif font-black text-dark-text tracking-tight">
                    {{ __('student.info.sections.all_posts.title') }}
                </h2>
                <p class="text-sm text-muted-text font-light leading-relaxed">
                    {{ __('student.info.sections.all_posts.subtitle') }}
                </p>
            </div>

            <a href="{{ portal_url('media') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:underline shrink-0 group">
                <span>{{ __('student.info.sections.all_posts.cta') }}</span>
                <span aria-hidden="true" class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
            </a>
        </div>

        @if(!empty($allPosts))
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-7 gap-y-10">
                @foreach($allPosts as $post)
                    <article class="group flex flex-col justify-between space-y-3.5 pb-6 border-b border-border-hairline">
                        <div class="space-y-3">
                            <a href="{{ $post['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                               class="block aspect-[16/10] overflow-hidden rounded-xl bg-slate-100">
                                <img src="{{ $post['image'] ?? asset('assets/img/placeholder_npu.png') }}"
                                     alt="{{ $post['title'] ?? '' }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>

                            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                @if(!empty($post['category']))
                                    <span class="font-bold uppercase tracking-wider text-brand-maroon">
                                        {{ $post['category'] }}
                                    </span>
                                @endif
                                @if(!empty($post['published_at_formatted']))
                                    <span class="text-muted-text">&middot; {{ $post['published_at_formatted'] }}</span>
                                @endif
                            </div>

                            <h3 class="text-base font-serif font-bold text-dark-text group-hover:text-brand-maroon transition-colors line-clamp-2 leading-snug">
                                <a href="{{ $post['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer">
                                    {{ $post['title'] ?? '' }}
                                </a>
                            </h3>

                            @if(!empty($post['excerpt']))
                                <p class="text-xs sm:text-sm text-muted-text leading-relaxed line-clamp-2 font-light">
                                    {{ $post['excerpt'] }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <span class="text-muted-text truncate max-w-[55%]">{{ $post['byline'] ?? 'Nusa Putra Media' }}</span>
                            <a href="{{ $post['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                               class="font-bold text-brand-maroon hover:underline shrink-0">
                                {{ __('student.news_page.read_more') }} &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="text-sm text-muted-text italic border-l-2 border-border-hairline pl-4">
                {{ __('student.info.sections.all_posts.empty') }}
            </p>
        @endif
    </div>
</section>
