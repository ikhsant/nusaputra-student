@php
    $orgVision = $org['vision'][$loc] ?? $org['vision']['id'] ?? '';
    $orgVisionItems = is_array($orgVision) ? $orgVision : ($orgVision !== '' ? [$orgVision] : []);
    $orgMissions = $org['mission'][$loc] ?? $org['mission']['id'] ?? [];
@endphp

<!-- ORMAWA Profile, Vision & Mission (Always Show Section Titles) -->
<section class="bg-white py-16 sm:py-24 border-b border-border-hairline">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 xl:px-[100px] 2xl:px-[160px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <!-- Left Editorial Column: Organization Profile -->
            <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-28">
                <div class="space-y-2.5">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.ormawa_page.profile_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-dark-text tracking-tight leading-tight">
                        {{ __('student.ormawa_page.profile_title') }}
                    </h2>
                </div>

                @if(!empty($org['motto']))
                    <p class="text-sm font-serif font-bold text-brand-maroon border-l-2 border-brand-gold pl-4">
                        {{ $org['motto'] }}
                    </p>
                @endif

                @if($orgOverview !== '')
                    <p class="text-sm sm:text-base text-muted-text leading-relaxed">
                        {{ $orgOverview }}
                    </p>
                @else
                    <p class="text-sm text-muted-text italic border-l-2 border-border-hairline pl-4">
                        {{ __('student.ormawa_page.coming_soon_section') }}
                    </p>
                @endif

                <div class="pt-4 border-t border-border-hairline flex flex-wrap items-center gap-4">
                    <a href="{{ route('units.scau') }}"
                       class="btn-premium-primary px-5 py-2.5 text-xs font-bold uppercase tracking-wider">
                        <span>{{ __('student.ormawa_page.back_to_scau') }}</span>
                    </a>
                </div>
            </div>

            <!-- Right Editorial Column: Vision & Mission -->
            <div class="lg:col-span-7 space-y-10">
                <div class="space-y-4 pb-8 border-b border-border-hairline">
                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.ormawa_page.vision_title') }}
                    </h3>
                    @if(!empty($orgVisionItems))
                        <div class="space-y-4">
                            @foreach($orgVisionItems as $visionItem)
                                <p class="text-base sm:text-lg font-serif text-dark-text leading-relaxed border-l-2 border-brand-maroon pl-5">
                                    {{ $visionItem }}
                                </p>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-muted-text italic border-l-2 border-border-hairline pl-4">
                            {{ __('student.ormawa_page.coming_soon_section') }}
                        </p>
                    @endif
                </div>

                <div class="space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-brand-maroon">
                        {{ __('student.ormawa_page.mission_title') }}
                    </h3>
                    @if(!empty($orgMissions))
                        <div class="divide-y divide-border-hairline border-t border-border-hairline">
                            @foreach($orgMissions as $mission)
                                <div class="py-4">
                                    <p class="border-l-2 border-brand-gold pl-5 text-sm sm:text-base text-dark-text leading-relaxed">
                                        {{ $mission }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-muted-text italic border-l-2 border-border-hairline pl-4">
                            {{ __('student.ormawa_page.coming_soon_section') }}
                        </p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>
