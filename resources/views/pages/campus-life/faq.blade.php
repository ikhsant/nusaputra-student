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

    <section id="faq" class="py-16 sm:py-20 bg-white scroll-mt-28">
        <div class="{{ $wrap }} grid lg:grid-cols-3 gap-10">
            <div class="space-y-4">
                <h2 class="text-2xl sm:text-3xl font-serif font-black text-slate-900">{{ $page['faq_title'] }}</h2>
                <p class="text-slate-600">{{ $page['faq_intro'] }}</p>
                <a href="{{ portal_url('admission') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full bg-brand-maroon px-6 py-3 text-xs font-bold uppercase tracking-wider text-white hover:bg-brand-maroon/90 transition-colors">
                    {{ $page['admission_cta'] }} <span aria-hidden="true">→</span>
                </a>
            </div>
            <div class="lg:col-span-2 space-y-3">
                @foreach($page['items'] as $item)
                    <details class="group rounded-2xl border border-border-hairline bg-slate-50 p-5 open:bg-white open:shadow-md" @if($loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 font-bold text-slate-900">
                            {{ $item['q'] }}
                            <span class="text-brand-gold text-xl transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <div class="mt-3 space-y-3 text-sm text-slate-600 leading-relaxed">
                            @if(! empty($item['text']))
                                <p>{!! preg_replace(
                                    ['~(https?://[^\s<]+)~', '~([\w.+-]+@nusaputra\.ac\.id)~'],
                                    ['<a href="$1" target="_blank" rel="noopener" class="text-brand-maroon underline break-all">$1</a>', '<a href="mailto:$1" class="text-brand-maroon underline">$1</a>'],
                                    e($item['text'])
                                ) !!}</p>
                            @endif
                            @if(! empty($item['steps']))
                                <ol class="list-decimal pl-5 space-y-1">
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

    <section id="contact" class="py-16 sm:py-20 bg-slate-50 border-t border-border-hairline scroll-mt-28">
        <div class="{{ $wrap }} grid lg:grid-cols-2 gap-10">
            <div class="space-y-6">
                <div class="space-y-3">
                    <h2 class="text-2xl sm:text-3xl font-serif font-black text-slate-900">{{ $page['contact_title'] }}</h2>
                    <p class="text-slate-600">{{ $page['contact_intro'] }}</p>
                </div>
                <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div class="rounded-2xl bg-white border border-border-hairline p-5">
                        <dt class="text-xs font-bold uppercase tracking-wider text-brand-gold">{{ $page['labels']['address'] }}</dt>
                        <dd class="mt-1 text-slate-700">{{ $page['address'] }}</dd>
                    </div>
                    <div class="rounded-2xl bg-white border border-border-hairline p-5">
                        <dt class="text-xs font-bold uppercase tracking-wider text-brand-gold">{{ $page['labels']['email'] }}</dt>
                        <dd class="mt-1"><a href="mailto:{{ $page['email'] }}" class="text-brand-maroon font-semibold hover:underline">{{ $page['email'] }}</a></dd>
                        <dd><a href="mailto:{{ $page['admission_email'] }}" class="text-brand-maroon font-semibold hover:underline">{{ $page['admission_email'] }}</a></dd>
                    </div>
                    <div class="rounded-2xl bg-white border border-border-hairline p-5">
                        <dt class="text-xs font-bold uppercase tracking-wider text-brand-gold">{{ $page['labels']['phone'] }}</dt>
                        @foreach($page['phones'] as $phone)
                            <dd class="mt-1"><a href="tel:{{ preg_replace('/[^0-9+]/', '', explode(' (', $phone)[0]) }}" class="text-brand-maroon font-semibold hover:underline">{{ $phone }}</a></dd>
                        @endforeach
                    </div>
                    <div class="rounded-2xl bg-white border border-border-hairline p-5">
                        <dt class="text-xs font-bold uppercase tracking-wider text-brand-gold">{{ $page['labels']['hours'] }}</dt>
                        <dd class="mt-1 text-slate-700">{{ $page['hours'] }}</dd>
                    </div>
                </dl>
            </div>

            <div id="locations" class="space-y-4 scroll-mt-28">
                <h2 class="text-2xl sm:text-3xl font-serif font-black text-slate-900">{{ $page['location_title'] }}</h2>
                <div class="flex items-start gap-3 rounded-2xl bg-white border border-border-hairline p-4">
                    <span class="mt-1 h-3 w-3 flex-none rounded-full bg-brand-maroon"></span>
                    <div>
                        <p class="font-bold text-slate-900">{{ $page['campus_name'] }}</p>
                        <p class="text-sm text-slate-600">{{ $page['address'] }}</p>
                    </div>
                </div>
                <a href="{{ $page['maps'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-brand-maroon px-6 py-3 text-xs font-bold uppercase tracking-wider text-brand-maroon hover:bg-brand-maroon hover:text-white transition-colors">
                    {{ $page['labels']['map'] }} <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>
@endsection
