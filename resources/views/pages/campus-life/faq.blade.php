@extends('layouts.app')

@php($wrap = 'max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]')

@include('pages.campus-life.partials.seo', [
    'seoTitle' => $page['title'].' | '.__('student.nav.campus_life'),
    'seoDescription' => $page['subtitle'],
    'canonical' => route('campus-life.faq'),
    'crumb' => $page['title'],
])

@section('content')
    @include('pages.campus-life.partials.hero', ['title' => $page['title'], 'subtitle' => $page['subtitle'], 'image' => 'campus-aerial', 'crumb' => $page['title']])

    {{-- 01 · FAQ: ruled accordion --}}
    <section id="faq" class="py-20 sm:py-28 bg-white scroll-mt-28">
        <div class="{{ $wrap }} grid lg:grid-cols-12 gap-12 lg:gap-20">
            <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-32 self-start">
                @include('pages.campus-life.partials.kicker', ['no' => '01', 'label' => 'FAQ'])
                <h2 class="text-3xl sm:text-4xl font-serif font-black text-slate-900 leading-[1.1]">{{ $page['faq_title'] }}</h2>
                <p class="text-slate-600 leading-relaxed">{{ $page['faq_intro'] }}</p>
                <a href="{{ portal_url('admission') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-3 bg-brand-maroon px-7 py-3.5 text-xs font-bold uppercase tracking-[0.2em] text-white hover:bg-brand-maroon-dark transition-colors">
                    {{ $page['admission_cta'] }} <span aria-hidden="true">→</span>
                </a>
            </div>
            <div class="lg:col-span-8 border-t border-slate-900">
                @foreach($page['items'] as $item)
                    <details class="group border-b border-border-hairline" @if($loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-start gap-6 py-6 text-slate-900 hover:text-brand-maroon transition-colors">
                            <span class="font-serif text-lg font-bold text-brand-gold w-8 flex-none">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="flex-1 font-serif text-lg sm:text-xl font-bold leading-snug">{{ $item['q'] }}</span>
                            <span class="text-2xl font-light leading-none text-brand-gold transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <div class="pl-14 pr-8 pb-8 space-y-4 text-slate-600 leading-relaxed">
                            @if(! empty($item['text']))
                                <p>{!! preg_replace(
                                    ['~(https?://[^\s<]+)~', '~([\w.+-]+@nusaputra\.ac\.id)~'],
                                    ['<a href="$1" target="_blank" rel="noopener" class="text-brand-maroon underline break-all">$1</a>', '<a href="mailto:$1" class="text-brand-maroon underline">$1</a>'],
                                    e($item['text'])
                                ) !!}</p>
                            @endif
                            @if(! empty($item['steps']))
                                <ol class="list-decimal pl-5 space-y-1.5 marker:font-bold marker:text-brand-maroon">
                                    @foreach($item['steps'] as $step)
                                        <li>{{ $step }}</li>
                                    @endforeach
                                </ol>
                            @endif
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 02 · Contact & location --}}
    <section id="contact" class="py-20 sm:py-28 bg-stone-50 border-t border-border-hairline scroll-mt-28">
        <div class="{{ $wrap }} grid lg:grid-cols-12 gap-12 lg:gap-20">
            <div class="lg:col-span-4 space-y-6">
                @include('pages.campus-life.partials.kicker', ['no' => '02', 'label' => app()->getLocale() === 'en' ? 'Contact' : 'Kontak'])
                <h2 class="text-3xl sm:text-4xl font-serif font-black text-slate-900 leading-[1.1]">{{ $page['contact_title'] }}</h2>
                <p class="text-slate-600 leading-relaxed">{{ $page['contact_intro'] }}</p>
            </div>
            <div class="lg:col-span-8 space-y-14">
                <dl class="grid sm:grid-cols-2 border-t border-slate-900">
                    <div class="py-7 sm:pr-10 border-b border-border-hairline">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">{{ $page['labels']['address'] }}</dt>
                        <dd class="mt-2 text-slate-800 leading-relaxed">{{ $page['address'] }}</dd>
                    </div>
                    <div class="py-7 sm:pl-10 border-b border-border-hairline sm:border-l">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">{{ $page['labels']['email'] }}</dt>
                        <dd class="mt-2"><a href="mailto:{{ $page['email'] }}" class="font-semibold text-brand-maroon hover:underline">{{ $page['email'] }}</a></dd>
                        <dd><a href="mailto:{{ $page['admission_email'] }}" class="font-semibold text-brand-maroon hover:underline">{{ $page['admission_email'] }}</a></dd>
                    </div>
                    <div class="py-7 sm:pr-10 border-b border-border-hairline">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">{{ $page['labels']['phone'] }}</dt>
                        @foreach($page['phones'] as $phone)
                            <dd class="mt-2"><a href="tel:{{ preg_replace('/[^0-9+]/', '', explode(' (', $phone)[0]) }}" class="font-semibold text-brand-maroon hover:underline">{{ $phone }}</a></dd>
                        @endforeach
                    </div>
                    <div class="py-7 sm:pl-10 border-b border-border-hairline sm:border-l">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-gold">{{ $page['labels']['hours'] }}</dt>
                        <dd class="mt-2 text-slate-800 leading-relaxed">{{ $page['hours'] }}</dd>
                    </div>
                </dl>

                <div id="locations" class="space-y-5 scroll-mt-28">
                    <h3 class="font-serif text-2xl font-bold text-slate-900">{{ $page['location_title'] }}</h3>
                    <div class="border-l-2 border-brand-maroon pl-6 space-y-1">
                        <p class="font-bold text-slate-900">{{ $page['campus_name'] }}</p>
                        <p class="text-slate-600">{{ $page['address'] }}</p>
                    </div>
                    <a href="{{ $page['maps'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 border-b-2 border-brand-maroon pb-1 text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon hover:text-slate-900 hover:border-slate-900 transition-colors">
                        {{ $page['labels']['map'] }} <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
