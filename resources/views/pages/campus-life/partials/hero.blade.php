{{-- Campus Life shared hero. Params: $title, $subtitle, $image (webp name), $crumb (optional) --}}
<section class="relative bg-hero-dark text-white border-b-4 border-brand-gold overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center opacity-75"
         style="background-image: url('{{ asset('assets/img/campus-life/'.($image ?? 'hero-students').'.webp') }}')"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/55 to-brand-maroon/30 pointer-events-none"></div>

    <div class="relative z-10 max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px] pt-36 sm:pt-40 lg:pt-44 pb-14 sm:pb-16">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-medium text-white/70 mb-5">
            <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">{{ __('student.nav.home') }}</a>
            <span aria-hidden="true">/</span>
            @if(! empty($crumb))
                <a href="{{ route('campus-life.index') }}" class="hover:text-brand-gold transition-colors">{{ __('student.nav.campus_life') }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-brand-gold font-semibold">{{ $crumb }}</span>
            @else
                <span class="text-brand-gold font-semibold">{{ __('student.nav.campus_life') }}</span>
            @endif
        </nav>

        <div class="max-w-3xl space-y-4">
            <span class="inline-block text-xs font-bold uppercase tracking-[0.2em] text-brand-gold">
                {{ $ui['eyebrow'] }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-serif font-black leading-tight tracking-tight text-white">
                {{ $title }}
            </h1>
            @if(! empty($subtitle))
                <p class="text-base sm:text-lg text-slate-200 font-light leading-relaxed">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
</section>

{{-- Compact sub-navigation across all Campus Life pages --}}
<nav aria-label="{{ __('student.nav.campus_life') }}" class="bg-white border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]">
        <div class="flex gap-1.5 overflow-x-auto py-3 text-xs font-bold uppercase tracking-wider whitespace-nowrap">
            @foreach([
                'campus-life.index' => 'overview',
                'campus-life.study' => 'study',
                'campus-life.explore' => 'explore',
                'campus-life.sukabumi' => 'sukabumi',
                'campus-life.stories' => 'stories',
                'campus-life.faq' => 'faq',
            ] as $routeName => $key)
                @php($active = request()->routeIs($routeName) || ($key === 'stories' && request()->routeIs('campus-life.story')))
                <a href="{{ route($routeName) }}"
                   @if($active) aria-current="page" @endif
                   class="px-3.5 py-2 rounded-full transition-colors {{ $active ? 'bg-brand-maroon text-white' : 'text-slate-600 hover:bg-brand-maroon/5 hover:text-brand-maroon' }}">
                    {{ __('student.nav.campus_life_menu.'.$key) }}
                </a>
            @endforeach
        </div>
    </div>
</nav>
