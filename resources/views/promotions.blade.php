@extends('layouts.litus')

@section('title', 'Promotions - LITUS Automobiles')

@section('content')
@php
    $showProductPrices = \App\Models\SiteSetting::showProductPrices();
    $promotions = $promotions ?? collect();
    $brands = $brands ?? collect();
    $featured = $featured ?? null;
    $stats = $stats ?? [
        'campaignCount' => 0,
        'maxSave' => 0,
        'minPrice' => 0,
        'formattedMaxSave' => 'MVR 0',
        'formattedMinPrice' => 'MVR 0',
    ];
    $campaigns = $campaigns ?? collect();
    $campaignModels = $campaignModels ?? collect();
    $count = $promotions->count();
    $campaignCount = $campaigns->count();
    $campaignModelCount = $campaignModels->count();

    $heroFeatures = [
        ['icon' => 'clock', 'title' => 'Dated & Verified', 'desc' => 'Every campaign shows its saving clearly'],
        ['icon' => 'map-pin', 'title' => 'By Showroom', 'desc' => 'Ask us where stock is available'],
        ['icon' => 'shield', 'title' => 'Ijara Eligible', 'desc' => 'Most campaigns work on a plan'],
        ['icon' => 'file-text', 'title' => 'No Fine Print', 'desc' => 'Terms written in plain language'],
    ];

    $steps = [
        ['title' => 'Pick your campaign and model', 'text' => 'Open any live campaign, check the motorcycle it covers, and note the offer details. That tells our team exactly which promotion you mean.'],
        ['title' => 'Talk to our team', 'text' => 'Call, WhatsApp or send the form. If you are buying on an Ijara plan we confirm the documents you need and start your approval the same day.'],
        ['title' => 'Collect at your showroom', 'text' => 'Complete payment or sign your plan, and collect from whichever showroom has the stock for that model.'],
    ];

    $faqs = [
        [
            'q' => 'General campaign terms',
            'a' => '<ul class="mt-2 grid list-disc gap-2 pl-5"><li>All campaign prices are in Maldivian Rufiyaa and include applicable taxes unless stated otherwise.</li><li>Campaigns run while stock lasts, or until the offer is withdrawn and published on this page.</li><li>A campaign applies only to the motorcycles listed with an active promotion.</li><li>One campaign applies per motorcycle. Campaigns cannot be combined unless stated.</li><li>Registration, insurance and accessories are not included unless listed as part of the offer.</li></ul>',
            'open' => true,
        ],
        [
            'q' => 'Terms for Ijara ownership offers',
            'a' => '<ul class="mt-2 grid list-disc gap-2 pl-5"><li>Ijara Plans are structured to Islamic leasing standards. The total lease price is fixed and agreed in writing before you sign.</li><li>Promotional prices reduce the amount your plan is calculated from.</li><li>All applications are subject to assessment and the supporting documents required for your chosen plan.</li><li>Figures shown on this site, including the monthly estimator, are illustrations rather than quotations.</li><li>Early settlement is available on all plans at no additional charge.</li></ul>',
        ],
        [
            'q' => 'Can I use a campaign with an Ijara plan?',
            'a' => '<p>Yes on most campaigns. A price campaign reduces the amount your plan is calculated from, so your monthly amount drops too. If something is cash-only, our sales team will tell you before you commit.</p>',
        ],
        [
            'q' => 'Is the campaign available at my island’s showroom?',
            'a' => '<p>Stock is allocated separately across our showrooms. Contact us with the model you want and we will confirm where it is available. If a transfer is needed, we will tell you the timing and any cost upfront.</p>',
        ],
        [
            'q' => 'Can I reserve a motorcycle before a campaign ends?',
            'a' => '<p>Yes. Contact the sales team with the model you want and we can hold the unit for a short period while your payment or plan application is completed. Reservation terms are confirmed by the team at the time.</p>',
        ],
    ];
@endphp

<div class="font-sans" data-promotions-page>

    <x-litus-header active="Promotions" />

    {{-- HERO --}}
    <section class="relative overflow-hidden bg-litus-ink text-white">
        <div class="pointer-events-none absolute inset-0"
             style="background:
                radial-gradient(900px 520px at 82% 6%, rgba(46,116,238,.34), transparent 62%),
                radial-gradient(680px 460px at 2% 96%, rgba(90,184,255,.16), transparent 60%),
                linear-gradient(180deg, transparent 40%, rgba(7,19,43,.9) 100%);"></div>
        <div class="pointer-events-none absolute inset-0 opacity-[0.42]"
             style="background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px); background-size: 76px 76px; mask-image: radial-gradient(700px 500px at 30% 30%, #000, transparent 78%);"></div>

        <div class="relative z-[3] litus-container py-[clamp(56px,7vw,96px)] pb-[clamp(48px,5.5vw,76px)] max-[960px]:pt-12 max-[960px]:pb-6">
            <div class="grid items-stretch gap-10 max-[960px]:grid-cols-1 max-[960px]:gap-6 min-[961px]:min-h-[540px] min-[961px]:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] xl:grid-cols-[minmax(0,1.06fr)_minmax(0,0.94fr)]">
                <div class="flex min-w-0 flex-col justify-center max-[960px]:order-1">
                    <span class="mb-3 inline-flex max-w-full items-center gap-2 rounded-full border border-white/16 bg-white/[0.08] px-3 py-1.5 text-[10.5px] font-semibold leading-snug min-[961px]:mb-4 min-[961px]:w-fit min-[961px]:gap-2.5 min-[961px]:px-4 min-[961px]:py-2 min-[961px]:text-[12.5px]">
                        <span class="litus-live-dot h-[6px] w-[6px] shrink-0 rounded-full bg-[#3DDC84] min-[961px]:h-[7px] min-[961px]:w-[7px]" aria-hidden="true"></span>
                        <span class="truncate">{{ $campaignCount }} live campaign{{ $campaignCount === 1 ? '' : 's' }} · {{ $count }} model{{ $count === 1 ? '' : 's' }} · {{ now()->format('j M Y') }}</span>
                    </span>
                    <span class="mb-3 block text-[11.5px] font-bold uppercase tracking-[0.19em] text-litus-sky">Ongoing Promotions</span>
                    <h1 class="font-display text-[clamp(1.85rem,7vw,50px)] font-extrabold leading-[1.1] tracking-[-0.032em] min-[961px]:font-bold min-[961px]:leading-[1.08]">
                        Real offers.<br class="max-[960px]:hidden"> Real savings. <span class="text-litus-sky">Right now.</span>
                    </h1>
                    <p class="mt-3 max-w-[540px] text-[14px] leading-[1.62] text-white/[0.72] min-[961px]:mt-4 min-[961px]:text-[clamp(16px,1.4vw,18px)] min-[961px]:leading-[1.66]">
                        Every live campaign from LITUS in one place. {{ $showProductPrices ? 'Open a model to see the campaign price, how much you save, and how to reserve it.' : 'Open a model to see the offer details and how to reserve it.' }}
                    </p>

                    <div class="litus-cta-row mt-6 hidden min-[961px]:flex">
                        <a href="#offers"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-litus-primary px-7 py-[15px] text-[15px] font-semibold text-white shadow-[0_8px_22px_rgba(18,87,214,0.3)] transition hover:-translate-y-0.5 hover:bg-litus-primary-hover">
                            Browse All Campaigns
                            <x-litus-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="#alerts"
                           class="inline-flex items-center justify-center rounded-lg border-[1.5px] border-white/32 px-7 py-[15px] text-[15px] font-semibold text-white transition hover:-translate-y-0.5 hover:border-white hover:bg-white/10">
                            Get Alerts on WhatsApp
                        </a>
                    </div>

                    @if ($count > 0)
                        @php
                            $endingSoon = $campaigns->filter(fn ($promo) => $promo->ends_at)->sortBy('ends_at')->first();
                        @endphp
                        <dl class="mt-8 hidden max-w-[560px] {{ $showProductPrices ? 'grid-cols-3' : 'grid-cols-2' }} divide-x divide-white/12 rounded-2xl border border-white/12 bg-white/[0.04] backdrop-blur-[6px] min-[961px]:grid">
                            <div class="min-w-0 px-3.5 py-3.5 xl:px-4">
                                <dt class="whitespace-nowrap text-[10px] font-semibold uppercase tracking-[0.1em] text-white/50">Biggest saving</dt>
                                <dd class="mt-1 whitespace-nowrap font-display text-[clamp(15px,1.4vw,19px)] font-extrabold tracking-[-0.02em] text-[#3DDC84]">{{ $stats['formattedMaxSave'] }}</dd>
                            </div>
                            @if ($showProductPrices)
                                <div class="min-w-0 px-3.5 py-3.5 xl:px-4">
                                    <dt class="whitespace-nowrap text-[10px] font-semibold uppercase tracking-[0.1em] text-white/50">Prices from</dt>
                                    <dd class="mt-1 whitespace-nowrap font-display text-[clamp(15px,1.4vw,19px)] font-extrabold tracking-[-0.02em]">{{ $stats['formattedMinPrice'] }}</dd>
                                </div>
                            @endif
                            <div class="min-w-0 px-3.5 py-3.5 xl:px-4">
                                <dt class="whitespace-nowrap text-[10px] font-semibold uppercase tracking-[0.1em] text-white/50">Next to end</dt>
                                <dd class="mt-1 whitespace-nowrap font-display text-[clamp(15px,1.4vw,19px)] font-extrabold tracking-[-0.02em]">{{ $endingSoon?->ends_at?->format('j M') ?? 'Open' }}</dd>
                            </div>
                        </dl>
                    @endif
                </div>

                @if ($count > 0)
                    @php
                        // Slides grouped by campaign; the tabs switch which campaign's slides play.
                        // Campaigns are sorted newest first, so the hero opens on the latest one.
                        $heroSlides = $campaigns->flatMap(fn ($promo) => $promo->liveMotorcycles
                            ->map(fn ($model) => ['model' => $model, 'promo' => $promo]))->values();
                        $heroCampaignId = $heroSlides->first()['promo']->id;
                        $heroFirst = $heroSlides->first();
                        $heroModel = $heroFirst['model'];
                        $heroPromo = $heroFirst['promo'];
                        $heroPercent = fn ($model) => (float) $model->original_price > 0
                            ? (int) round($model->discountAmount() / (float) $model->original_price * 100)
                            : 0;
                    @endphp

                    <div class="flex min-w-0 flex-col gap-4 max-[960px]:order-2" data-promo-hero>
                        <div class="group/hero relative flex min-h-[440px] flex-1 flex-col overflow-hidden rounded-[24px] border border-white/14 shadow-[0_4px_10px_rgba(9,17,32,.08),0_34px_70px_rgba(9,17,32,.22)] min-[961px]:min-h-[560px]"
                             style="background: linear-gradient(155deg, #061029 0%, #0E2A64 48%, #1B49B8 100%); --mx: 65%; --my: 30%;"
                             data-promo-hero-slider
                             data-interval="5000">
                            {{-- Ambient light + cursor spotlight --}}
                            <div class="pointer-events-none absolute inset-0"
                                 style="background: radial-gradient(480px 300px at 72% 20%, rgba(90,184,255,.30), transparent 62%);"></div>
                            <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-500 group-hover/hero:opacity-100"
                                 style="background: radial-gradient(340px 260px at var(--mx) var(--my), rgba(125,200,255,.22), transparent 70%);"></div>
                            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#050d1f] via-[#061029]/80 to-transparent"></div>

                            {{-- Top bar: campaign ribbon + live countdown --}}
                            <div class="relative z-[6] flex items-start justify-between gap-3 px-5 pt-5 min-[961px]:px-6 min-[961px]:pt-6">
                                <span class="block min-w-0 max-w-[60%] truncate rounded-full bg-[#E11D2E] px-3 py-1.5 text-[10.5px] font-extrabold uppercase italic tracking-[0.06em] text-white shadow-[0_8px_20px_rgba(225,29,46,.35)]"
                                      data-promo-hero-badge>{{ $heroPromo->badgeText() }}</span>

                                <span @class([
                                          'inline-flex items-center gap-1.5 rounded-full border border-white/16 bg-black/30 px-3 py-1.5 text-[11px] font-semibold tabular-nums text-white/90 backdrop-blur-[6px]',
                                          'hidden' => ! $heroPromo->ends_at,
                                      ])
                                      data-promo-hero-countdown
                                      data-ends-at="{{ $heroPromo->ends_at?->toIso8601String() }}">
                                    <span class="litus-live-dot h-[6px] w-[6px] shrink-0 rounded-full bg-[#3DDC84]" aria-hidden="true"></span>
                                    <span data-promo-hero-countdown-text>Ends {{ $heroPromo->formattedValidUntil() }}</span>
                                </span>
                            </div>

                            {{-- Bike stage (tilts toward the cursor) --}}
                            <div class="relative z-[3] -mt-6 flex min-h-[230px] flex-1 [perspective:1000px] min-[961px]:min-h-[300px]"
                                 data-promo-hero-stage>
                                <div class="relative flex-1 transition-transform duration-300 ease-out [transform-style:preserve-3d]"
                                     data-promo-hero-tilt>
                                    @foreach ($heroSlides as $index => $slide)
                                        @php $model = $slide['model']; $promo = $slide['promo']; @endphp
                                        <div data-promo-hero-slide
                                             data-campaign-id="{{ $promo->id }}"
                                             data-campaign="{{ $promo->title }}"
                                             data-badge="{{ $promo->badgeText() }}"
                                             data-ends-at="{{ $promo->ends_at?->toIso8601String() }}"
                                             data-ends-label="{{ $promo->formattedValidUntil() }}"
                                             data-name="{{ $model->name }}"
                                             @if ($showProductPrices)
                                                 data-sale="{{ $model->formattedSalePrice() }}"
                                                 data-original="{{ $model->formattedOriginalPrice() }}"
                                             @endif
                                             data-saving="{{ (int) round($model->discountAmount()) }}"
                                             data-percent="{{ $heroPercent($model) }}"
                                             data-url="{{ route('motorcycle.show', $model->slug) }}"
                                             data-wa="https://wa.me/9607797442?text={{ urlencode('Hi LITUS, I am interested in the '.$model->name.' offer ('.$promo->title.').') }}"
                                             aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                                             @class([
                                                 'absolute inset-0 flex items-center justify-center px-6 transition-[opacity,transform] duration-700 ease-[cubic-bezier(.2,.8,.2,1)]',
                                                 'opacity-100 translate-x-0 scale-100' => $index === 0,
                                                 'pointer-events-none opacity-0 translate-x-10 scale-95' => $index !== 0,
                                             ])>
                                            <img src="{{ $model->listImageUrl() }}"
                                                 alt="{{ $model->name }}"
                                                 class="max-h-[250px] w-auto max-w-[92%] object-contain drop-shadow-[0_30px_34px_rgba(0,0,0,0.5)] [transform:translateZ(40px)] min-[961px]:max-h-[340px]"
                                                 loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Info panel --}}
                            <div class="relative z-[6] px-5 pb-5 min-[961px]:px-6 min-[961px]:pb-6">
                                <span class="block truncate text-[11px] font-bold uppercase tracking-[0.16em] text-litus-sky"
                                      data-promo-hero-campaign>{{ $heroPromo->title }}</span>

                                <div class="mt-2 flex items-end justify-between gap-4">
                                    <div class="min-w-0" aria-live="polite">
                                        <p class="truncate font-display text-[clamp(22px,2.4vw,30px)] font-extrabold leading-none tracking-[-0.03em] transition-[opacity,transform] duration-300"
                                           data-promo-hero-name>{{ $heroModel->name }}</p>
                                        @if ($showProductPrices)
                                            <p class="mt-2 flex flex-wrap items-baseline gap-x-2 text-[13px] font-semibold text-white/75">
                                                <span data-promo-hero-sale>{{ $heroModel->formattedSalePrice() }}</span>
                                                <s class="text-[12px] font-medium text-white/40" data-promo-hero-original>{{ $heroModel->formattedOriginalPrice() }}</s>
                                            </p>
                                        @endif
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="flex items-center justify-end gap-1.5 text-[10.5px] font-semibold uppercase tracking-[0.12em] text-white/55">
                                            You save
                                            <span class="rounded-full bg-gradient-to-br from-[#fbbf24] to-[#f59e0b] px-1.5 py-0.5 text-[10px] font-extrabold tracking-normal text-[#1b1206]"
                                                  data-promo-hero-percent>−{{ $heroPercent($heroModel) }}%</span>
                                        </span>
                                        <span class="mt-1 block font-display text-[clamp(24px,2.6vw,34px)] font-extrabold leading-none tracking-[-0.03em] tabular-nums"
                                              data-promo-hero-saving>{{ $heroModel->formattedDiscount() }}</span>
                                    </div>
                                </div>

                                <div class="mt-4 flex gap-2.5">
                                    <a href="{{ route('motorcycle.show', $heroModel->slug) }}"
                                       data-promo-hero-link
                                       class="group/btn inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-litus-primary px-4 text-[13.5px] font-semibold text-white shadow-[0_8px_22px_rgba(18,87,214,0.4)] transition hover:-translate-y-0.5 hover:bg-litus-primary-hover">
                                        View details
                                        <x-litus-icon name="arrow-right" class="h-3.5 w-3.5 transition group-hover/btn:translate-x-0.5" />
                                    </a>
                                    <a href="https://wa.me/9607797442?text={{ urlencode('Hi LITUS, I am interested in the '.$heroModel->name.' offer ('.$heroPromo->title.').') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       data-promo-hero-wa
                                       class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border-[1.5px] border-white/25 bg-white/[0.04] px-4 text-[13.5px] font-semibold text-white transition hover:-translate-y-0.5 hover:border-[#25D366] hover:bg-[#25D366]/10">
                                        <x-litus-icon name="message-circle" class="h-4 w-4" />
                                        <span class="max-[420px]:hidden">WhatsApp</span>
                                    </a>
                                </div>

                                {{-- Thumbnails of this campaign's bikes, with autoplay progress --}}
                                @if ($heroSlides->count() > 1)
                                    <div class="mt-4 flex gap-2 overflow-x-auto border-t border-white/12 pt-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                                         data-promo-hero-thumbs>
                                        @foreach ($heroSlides as $index => $slide)
                                            <button type="button"
                                                    data-promo-hero-thumb="{{ $index }}"
                                                    aria-label="Show {{ $slide['model']->name }}"
                                                    @class([
                                                        'relative h-14 w-[76px] shrink-0 overflow-hidden rounded-xl border bg-white/[0.06] p-1.5 transition hover:border-white/50',
                                                        'border-white/70 bg-white/[0.12]' => $index === 0,
                                                        'border-white/12' => $index !== 0,
                                                        'hidden' => $slide['promo']->id !== $heroCampaignId,
                                                    ])>
                                                <img src="{{ $slide['model']->listImageUrl() }}" alt="" class="h-full w-full object-contain" loading="lazy">
                                                <span class="absolute inset-x-0 bottom-0 h-[3px] bg-white/10">
                                                    <span class="block h-full w-0 bg-litus-sky" data-promo-hero-progress></span>
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Campaign switcher --}}
                        @if ($campaignCount > 1)
                            <div class="flex justify-center">
                                <div class="flex max-w-full gap-1 overflow-x-auto rounded-full border border-white/12 bg-white/[0.06] p-1 backdrop-blur-[8px] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                                     role="tablist"
                                     aria-label="Campaigns">
                                    @foreach ($campaigns as $promo)
                                        @php $isActiveTab = $promo->id === $heroCampaignId; @endphp
                                        <button type="button"
                                                role="tab"
                                                data-promo-hero-tab="{{ $promo->id }}"
                                                data-count="{{ $promo->liveMotorcycles->count() }}"
                                                aria-selected="{{ $isActiveTab ? 'true' : 'false' }}"
                                                tabindex="{{ $isActiveTab ? '0' : '-1' }}"
                                                @class([
                                                    'inline-flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-[13px] font-semibold transition-all duration-300',
                                                    'bg-white text-litus-ink shadow-[0_6px_18px_rgba(0,0,0,.25)]' => $isActiveTab,
                                                    'text-white/75 hover:bg-white/10 hover:text-white' => ! $isActiveTab,
                                                ])>
                                            {{ $promo->title }}
                                            <span @class([
                                                      'rounded-full px-1.5 py-px text-[10.5px] font-bold',
                                                      'bg-litus-ink/10 text-litus-ink' => $isActiveTab,
                                                      'bg-white/12 text-white/80' => ! $isActiveTab,
                                                  ])
                                                  data-promo-hero-tab-count>{{ $promo->liveMotorcycles->count() }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="relative flex min-h-[360px] h-full flex-col justify-end overflow-hidden rounded-[22px] border border-white/14 p-6 shadow-[0_4px_10px_rgba(9,17,32,.08),0_34px_70px_rgba(9,17,32,.16)] min-[961px]:p-7"
                         style="background: linear-gradient(155deg, #061029 0%, #0E2A64 48%, #1B49B8 100%);">
                        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(420px_260px_at_68%_18%,rgba(90,184,255,.34),transparent_66%)]"></div>
                        <div class="relative z-[2]">
                            <div class="font-display text-[13px] font-bold tracking-[0.24em] text-white">LITUS<span class="mt-[-2px] block text-[7px] font-medium tracking-[0.36em] text-white/60">AUTOMOBILES</span></div>
                            <span class="mt-5 block text-[11.5px] font-bold uppercase tracking-[0.16em] text-litus-sky">Limited time campaign</span>
                            <div class="mt-2.5 font-display text-[clamp(26px,2.8vw,36px)] font-extrabold leading-[1.05] tracking-[-0.03em]">
                                Live offers<br>this month
                            </div>
                            <p class="mt-2.5 text-sm text-white/70">Check back soon for new campaigns</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-4 flex flex-row gap-2 min-[961px]:hidden">
                <a href="#offers"
                   class="inline-flex min-h-11 flex-1 items-center justify-center gap-1.5 rounded-xl bg-litus-primary px-3 text-[13px] font-semibold text-white shadow-[0_8px_22px_rgba(18,87,214,0.3)] transition hover:bg-litus-primary-hover">
                    Campaigns
                    <x-litus-icon name="arrow-right" class="h-3.5 w-3.5 shrink-0" />
                </a>
                <a href="#alerts"
                   class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl border-[1.5px] border-white/32 px-3 text-[13px] font-semibold text-white transition hover:border-white hover:bg-white/10">
                    WhatsApp
                </a>
            </div>
        </div>

        <div class="relative z-[3] border-t border-white/11 bg-black/26 hidden min-[961px]:block">
            <div class="litus-container grid grid-cols-2 gap-4 py-[22px] lg:grid-cols-4 lg:gap-2.5">
                @foreach ($heroFeatures as $item)
                    <div class="flex items-center gap-[13px]">
                        <div class="grid h-[38px] w-[38px] shrink-0 place-items-center rounded-[10px] bg-[rgba(90,184,255,0.15)] text-litus-sky">
                            <x-litus-icon :name="$item['icon']" class="h-4 w-4" />
                        </div>
                        <div>
                            <b class="block text-sm font-semibold leading-snug text-white">{{ $item['title'] }}</b>
                            <span class="block text-[12.5px] leading-snug text-white/60">{{ $item['desc'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="relative z-[3] min-[961px]:hidden">
            <x-litus-hero-features :features="$heroFeatures" />
        </div>
    </section>

    {{-- ABOUT + GLANCE --}}
    <section class="litus-sec max-md:!py-12">
        <div class="litus-container grid grid-cols-1 gap-8 min-[1000px]:grid-cols-[1.35fr_0.65fr] min-[1000px]:gap-14">
            <div>
                <span class="mb-3 block text-[11.5px] font-bold uppercase tracking-[0.19em] text-litus-primary sm:mb-3.5">About Our Promotions</span>
                <h2 class="mb-5 font-display text-[clamp(22px,5.5vw,40px)] font-bold tracking-[-0.028em] text-litus-text sm:mb-6">
                    How our campaigns work, and why we tell you when they end
                </h2>
                <div class="max-w-[720px] text-[15px] leading-[1.72] text-[#26324A] sm:text-[16.5px] sm:leading-[1.78]">
                    <p class="mb-[17px]">
                        <strong class="font-semibold text-litus-text">We do not run promotions on single motorcycles. We run named campaigns, and each campaign covers a group of bikes.</strong>
                        The 2 Payment Plan covers six models. The August Price Drop covers five. Some campaigns, like our Ijara advance reduction, cover every motorcycle we have in stock.
                    </p>
                    <p class="mb-[17px]">
                        That means the question is never just “is this bike on offer?” but “which campaign is it in, and what does that campaign give me?” Every campaign page on this site answers both: it lists the exact motorcycles included, the price of each one under that campaign, and precisely how the campaign works - the payment structure, whether a guarantor is needed, what is waived, and what is not.
                    </p>

                    <h3 class="mb-3 mt-6 font-display text-[19px] font-bold tracking-[-0.028em] text-litus-text sm:mt-8 sm:text-[23px]">Why every campaign carries a real end date</h3>
                    <p class="mb-[17px]">
                        A “limited offer” badge that never expires is not a limited offer, and after a few months customers stop believing it. So every campaign we publish carries a real closing date. When that date passes, the campaign comes down and prices return to normal. We do not quietly extend a campaign and re-run it the following month under a new name.
                    </p>
                    <p class="mb-[17px]">
                        Our campaigns come from three places: stock that has arrived ahead of schedule, model-year changeovers where we would rather clear the outgoing units, and seasonal campaigns around Ramadan, Eid and the school year. We will always tell you which kind you are looking at.
                    </p>

                    <h3 class="mb-3 mt-6 font-display text-[19px] font-bold tracking-[-0.028em] text-litus-text sm:mt-8 sm:text-[23px]">Campaigns and Ijara plans work together</h3>
                    <p class="mb-[17px]">
                        A price campaign reduces the amount your ownership plan is calculated from - so if you buy on an Ijara plan, the saving reaches you as a lower monthly amount rather than a lower lump sum. You are not penalised for paying monthly. Our plan campaigns work the other way round: they change the terms rather than the price, and most of them stack with a price campaign on the same bike.
                    </p>

                    <h3 class="mb-3 mt-6 font-display text-[19px] font-bold tracking-[-0.028em] text-litus-text sm:mt-8 sm:text-[23px]">One campaign per motorcycle</h3>
                    <p class="mb-[17px]">
                        A motorcycle can appear in several campaigns at once, but only one applies to your purchase. Where you have a choice, our team will work out which leaves you better off on the model you want - and tell you, even when it is the one that earns us less.
                    </p>

                    <h3 class="mb-3 mt-6 font-display text-[19px] font-bold tracking-[-0.028em] text-litus-text sm:mt-8 sm:text-[23px]">Campaigns differ by showroom</h3>
                    <p>
                        We hold stock separately at Malé, Hulhumalé, Hithadhoo, Fuvahmulah and L. Fonadhoo, and a campaign only applies where the stock actually is. Use the showroom filter below to see what you can act on near you. If something you want is on another island, contact us - a transfer is usually possible, and we will tell you the cost and timing upfront rather than after you have committed.
                    </p>
                </div>
            </div>

            <aside class="min-[1000px]:sticky min-[1000px]:top-[96px] min-[1000px]:self-start">
                <div class="rounded-2xl border border-litus-line bg-white p-5 shadow-[0_2px_8px_rgba(9,17,32,0.06)] sm:rounded-[26px] sm:p-[26px] sm:shadow-[0_1px_2px_rgba(9,17,32,.05),0_6px_16px_rgba(9,17,32,.05)]">
                    <h4 class="mb-4 font-display text-[clamp(20px,2.2vw,26px)] font-semibold tracking-[-0.02em] text-litus-text">This month at a glance</h4>
                    <div class="divide-y divide-litus-line text-[14.5px]">
                        <div class="flex justify-between gap-4 py-3.5"><span class="text-litus-text-2">Live campaigns</span><b class="text-litus-text">{{ $stats['campaignCount'] }}</b></div>
                        <div class="flex justify-between gap-4 py-3.5"><span class="text-litus-text-2">Motorcycles on offer</span><b class="text-litus-text">{{ $count }}</b></div>
                        <div class="flex justify-between gap-4 py-3.5"><span class="text-litus-text-2">Biggest saving</span><b class="text-litus-green">{{ $stats['formattedMaxSave'] }}</b></div>
                        @if ($showProductPrices)
                            <div class="flex justify-between gap-4 py-3.5"><span class="text-litus-text-2">Campaign prices from</span><b class="text-litus-text">{{ $stats['formattedMinPrice'] }}</b></div>
                        @endif
                        <div class="flex justify-between gap-4 py-3.5"><span class="text-litus-text-2">Ijara eligible</span><b class="text-litus-text">Most models</b></div>
                    </div>
                    <a href="#offers"
                       class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-litus-ink px-6 py-3.5 text-[14.5px] font-semibold text-white transition hover:-translate-y-0.5 hover:bg-litus-ink-700">
                        Jump to Campaigns
                        <x-litus-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
                <div class="mt-5 rounded-r-[12px] border-l-4 border-litus-teal bg-[#E6F6F3] px-4 py-4 sm:mt-[22px] sm:px-6 sm:py-5">
                    <b class="mb-1.5 block text-[14.5px] text-litus-text">Prices you can trust</b>
                    <p class="m-0 text-[14.5px] text-[#2A3548]">
                        Every “was” price on this page is the price we were genuinely selling at before the promotion. We do not inflate a price in order to advertise a bigger discount.
                    </p>
                </div>
            </aside>
        </div>
    </section>

    {{-- FEATURED --}}
    @if ($campaign && $featured && $campaignModelCount > 0)
        @php
            $campaignStarts = $campaign?->starts_at ?? $campaign?->created_at ?? now();
            $campaignEnds = $campaign?->ends_at;
        @endphp
        <section class="litus-sec-tight bg-litus-paper-2 max-md:hidden">
            <div class="litus-container">
                <div class="relative grid overflow-hidden rounded-[22px] text-white shadow-[0_4px_10px_rgba(9,17,32,.08),0_34px_70px_rgba(9,17,32,.16)] max-[940px]:grid-cols-1 min-[941px]:grid-cols-[1.08fr_0.92fr] sm:rounded-[34px]"
                     style="background: linear-gradient(115deg, #0B1526, #1B3260 58%, #1D4CBB);">
                    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(600px_340px_at_76%_6%,rgba(90,184,255,.3),transparent_62%)]"></div>

                    <div class="relative z-[3] p-[clamp(20px,4vw,52px)]"
                         data-promo-campaign-copy>
                        <span class="inline-block rounded-md bg-[#F2ECFF] px-[11px] py-1.5 text-[10.5px] font-extrabold uppercase tracking-[0.08em] text-[#6941C6]">★ Campaign of the Month</span>
                        <p class="mt-4 text-[12px] font-bold uppercase tracking-[0.16em] text-litus-sky">{{ $campaign->title }}</p>
                        <h3 class="mt-1.5 font-display text-[clamp(20px,2.6vw,30px)] font-bold tracking-[-0.028em]"
                            data-promo-campaign-title>{{ $featured->name }}</h3>
                        <p class="mt-3 max-w-[520px] text-[clamp(15.5px,1.5vw,19px)] leading-[1.66] text-white/[0.76]"
                           data-promo-campaign-note>
                            {{ $featured->offerNote() }}
                        </p>

                        <div class="mt-6 flex flex-wrap items-baseline gap-3.5">
                            <span class="font-display text-[clamp(29px,6vw,48px)] font-extrabold tracking-[-0.035em]"
                                  data-promo-campaign-saving>
                                Save {{ $featured->formattedDiscount() }}
                            </span>
                        </div>

                        {{-- Models in this campaign: 3 at a time, slides sideways --}}
                        <div class="mb-1.5 mt-3 flex max-w-[560px] items-center gap-2" data-promo-chip-slider>
                            @if ($campaignModelCount > 3)
                                <button type="button"
                                        data-promo-chip-prev
                                        aria-label="Previous models"
                                        class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-white/20 bg-white/[0.06] text-white transition hover:border-white/50 hover:bg-white/15 disabled:pointer-events-none disabled:opacity-30">
                                    <x-litus-icon name="arrow-right" class="h-3.5 w-3.5 rotate-180" />
                                </button>
                            @endif

                            <div class="flex min-w-0 flex-1 snap-x snap-mandatory gap-2 overflow-x-auto scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                                 data-promo-campaign-chips>
                                @foreach ($campaignModels as $index => $model)
                                    <button type="button"
                                            data-promo-campaign-chip="{{ $index }}"
                                            data-name="{{ $model->name }}"
                                            data-note="{{ $model->offerNote() }}"
                                            data-discount="{{ $model->formattedDiscount() }}"
                                            @if ($showProductPrices) data-sale="{{ $model->formattedSalePrice() }}" @endif
                                            title="{{ $model->name }}"
                                            class="w-[calc((100%-1rem)/3)] shrink-0 snap-start truncate rounded-lg px-2.5 py-2 text-center text-[12px] font-semibold transition {{ $index === 0 ? 'bg-white text-litus-ink' : 'bg-white/12 text-white/88 hover:bg-white/20' }}">
                                        {{ $model->name }}
                                    </button>
                                @endforeach
                            </div>

                            @if ($campaignModelCount > 3)
                                <button type="button"
                                        data-promo-chip-next
                                        aria-label="Next models"
                                        class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-white/20 bg-white/[0.06] text-white transition hover:border-white/50 hover:bg-white/15 disabled:pointer-events-none disabled:opacity-30">
                                    <x-litus-icon name="arrow-right" class="h-3.5 w-3.5" />
                                </button>
                            @endif
                        </div>

                        <p class="mt-2.5 text-[15px] font-semibold text-litus-sky">
                            {{ $campaignModelCount }} motorcycle{{ $campaignModelCount === 1 ? '' : 's' }} included
                            @if ($showProductPrices)
                                · campaign prices from {{ $stats['formattedCampaignMinPrice'] }}
                            @endif
                        </p>

                        @if ($campaignEnds)
                            <div class="my-6 grid max-w-[340px] grid-cols-4 gap-2 sm:my-[26px] sm:flex sm:max-w-none sm:flex-wrap sm:gap-[11px]"
                                 data-promo-countdown
                                 data-ends-at="{{ $campaignEnds->toIso8601String() }}">
                                @foreach (['Days', 'Hours', 'Mins', 'Secs'] as $i => $label)
                                    <div class="rounded-xl border border-white/17 bg-white/10 px-1 py-2.5 text-center sm:min-w-[70px] sm:px-1.5 sm:py-[11px]">
                                        <b class="block font-display text-[21px] font-bold leading-none sm:text-[25px]" data-cd="{{ $i }}">--</b>
                                        <span class="text-[9px] uppercase tracking-[0.1em] text-white/60 sm:text-[9.5px] sm:tracking-[0.13em]">{{ $label }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="litus-cta-row">
                            <a href="#offers"
                               data-promo-show-campaign="{{ $campaign->id }}"
                               class="inline-flex items-center justify-center gap-2 rounded-lg bg-litus-primary px-8 py-[17px] text-[15.5px] font-semibold text-white shadow-[0_8px_22px_rgba(18,87,214,0.3)] transition hover:-translate-y-0.5 hover:bg-litus-primary-hover">
                                See {{ $campaignModelCount === 1 ? 'the Model' : 'All '.$campaignModelCount.' Models' }}
                                <x-litus-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                            <a href="https://wa.me/9607797442?text={{ urlencode('Hi LITUS, I want to reserve the '.$featured->name.' campaign offer.') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               data-promo-campaign-wa
                               class="inline-flex items-center justify-center gap-2 rounded-lg border-[1.5px] border-white/32 px-8 py-[17px] text-[15.5px] font-semibold text-white transition hover:-translate-y-0.5 hover:border-white hover:bg-white/10">
                                <x-litus-icon name="message-circle" class="h-4 w-4" />
                                Reserve on WhatsApp
                            </a>
                        </div>
                        <p class="mt-[18px] text-xs text-white/50">
                            @if ($campaignEnds)
                                Campaign valid {{ $campaignStarts->format('j M Y') }} to {{ $campaignEnds->format('j M Y') }}. Subject to assessment and stock.
                            @else
                                Campaign started {{ $campaignStarts->format('j M Y') }}. Subject to assessment and stock.
                            @endif
                        </p>
                    </div>

                    <div class="relative z-[3] flex min-h-[480px] flex-col justify-end overflow-hidden bg-black/[0.22] max-[940px]:order-first max-[940px]:min-h-[400px]"
                         data-promo-campaign-slider
                         data-interval="4000">
                        <div class="pointer-events-none absolute inset-0"
                             style="background:
                                radial-gradient(520px 340px at 70% 18%, rgba(90,184,255,.28), transparent 62%),
                                linear-gradient(180deg, rgba(6,16,41,.15) 0%, rgba(6,16,41,.55) 48%, rgba(6,16,41,.92) 100%);"></div>

                        <div class="relative z-[2] flex min-h-[240px] flex-1 items-center justify-center overflow-hidden px-1 pt-6 max-[940px]:min-h-[220px] min-[941px]:min-h-[320px] min-[941px]:px-2">
                            @foreach ($campaignModels as $index => $model)
                                <img src="{{ $model->listImageUrl() }}"
                                     alt="{{ $model->name }}"
                                     data-promo-campaign-slide
                                     data-name="{{ $model->name }}"
                                     data-note="{{ $model->offerNote() }}"
                                     data-discount="{{ $model->formattedDiscount() }}"
                                     @if ($showProductPrices) data-sale="{{ $model->formattedSalePrice() }}" @endif
                                     @class([
                                         'absolute left-1/2 top-1/2 max-h-[280px] max-w-[96%] -translate-x-1/2 -translate-y-1/2 object-contain object-center drop-shadow-[0_28px_30px_rgba(0,0,0,0.45)] transition-opacity duration-700 max-[940px]:max-h-[240px] min-[941px]:max-h-[420px] min-[941px]:max-w-full',
                                         'z-[1] opacity-100' => $index === 0,
                                         'z-0 opacity-0' => $index !== 0,
                                     ])
                                     loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                            @endforeach
                        </div>

                        <div class="relative z-[10] shrink-0 bg-gradient-to-t from-[#050d1f] via-[#061029] to-[#061029]/75 px-[clamp(22px,3vw,36px)] pb-[clamp(22px,3vw,34px)] pt-3">
                            <div class="mb-3 flex items-end justify-between gap-3">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-litus-sky">{{ $campaign->badgeText() }}</span>
                                    <p class="mt-1.5 font-display text-[clamp(22px,2.2vw,28px)] font-extrabold leading-none tracking-[-0.03em]"
                                       data-promo-campaign-slide-name>{{ $featured->name }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="block text-[10.5px] font-semibold uppercase tracking-[0.12em] text-white/55">You save</span>
                                    <span class="font-display text-[clamp(20px,2vw,26px)] font-extrabold tracking-[-0.03em]"
                                          data-promo-campaign-poster-saving>{{ $featured->formattedDiscount() }}</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-white/16 pt-3.5">
                                @if ($showProductPrices)
                                    <p class="text-[13px] font-semibold text-white/80">
                                        From <span data-promo-campaign-poster-sale>{{ $featured->formattedSalePrice() }}</span>
                                    </p>
                                @endif

                                @if ($campaignModelCount > 1)
                                    <div class="flex gap-1.5">
                                        @foreach ($campaignModels as $index => $model)
                                            <button type="button"
                                                    data-promo-campaign-dot="{{ $index }}"
                                                    aria-label="Show {{ $model->name }}"
                                                    @class([
                                                        'h-1.5 rounded-full transition-all duration-300',
                                                        'w-5 bg-white' => $index === 0,
                                                        'w-1.5 bg-white/50' => $index !== 0,
                                                    ])></button>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-[11px] tracking-[0.06em] text-white/55">
                                        {{ $campaignModelCount }} model · All showrooms
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- FILTERS + GRID --}}
    <section class="litus-sec-tight scroll-mt-24 pb-0" id="offers">
        <div class="litus-container">
            <div class="mx-auto mb-6 max-w-[660px] text-center max-md:mb-5 sm:mb-[clamp(28px,3vw,42px)]">
                <span class="mb-3 block text-[11.5px] font-bold uppercase tracking-[0.19em] text-litus-primary sm:mb-3.5">All Live Campaigns</span>
                <h2 class="font-display text-[clamp(22px,5.5vw,40px)] font-bold tracking-[-0.028em] text-litus-text">Find the campaign that fits you</h2>
                <p class="mt-3 text-[15px] leading-[1.66] text-litus-text-2 sm:mt-4 sm:text-[clamp(16.5px,1.5vw,19px)]">
                    {{ $showProductPrices ? 'Filter by campaign or brand, or sort by saving. Each card shows its campaign, the campaign price and how much you save.' : 'Filter by campaign or brand, or sort by saving. Each card shows its campaign and how much you save.' }}
                </p>
            </div>
        </div>
    </section>

    <section class="sticky top-[72px] z-[100] border-b border-litus-line bg-white/[0.97] py-3 backdrop-blur-[12px] sm:py-[15px]">
        <div class="litus-container flex flex-wrap items-center gap-3 sm:gap-3.5">
            <div class="flex w-full gap-2 overflow-x-auto pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:w-auto sm:flex-1 sm:flex-wrap sm:overflow-visible sm:pb-0">
                <button type="button"
                        data-promo-campaign-filter="all"
                        aria-pressed="true"
                        class="inline-flex shrink-0 items-center gap-2 rounded-full border-[1.5px] border-litus-ink bg-litus-ink px-3.5 py-2 text-[13px] font-semibold text-white transition sm:px-4 sm:text-[13.5px]">
                    All Campaigns
                    <span class="rounded-full bg-white/20 px-1.5 py-px text-[11px] font-bold">{{ $count }}</span>
                </button>
                @if ($campaignCount > 1)
                    @foreach ($campaigns as $promo)
                        <button type="button"
                                data-promo-campaign-filter="{{ $promo->id }}"
                                aria-pressed="false"
                                class="inline-flex shrink-0 items-center gap-2 rounded-full border-[1.5px] border-litus-line-2 bg-white px-3.5 py-2 text-[13px] font-semibold text-litus-text-2 transition hover:border-litus-primary-light hover:text-litus-primary sm:px-4 sm:text-[13.5px]">
                            {{ $promo->title }}
                            <span class="rounded-full bg-litus-paper-3 px-1.5 py-px text-[11px] font-bold text-litus-text-2">
                                {{ $promo->liveMotorcycles->count() }}
                            </span>
                        </button>
                    @endforeach
                @endif
            </div>

            <div class="flex w-full gap-2.5 sm:ml-auto sm:w-auto">
                @if ($brands->count() > 1)
                    <div class="litus-select-wrap flex-1 sm:flex-none">
                        <select data-promo-brand-select
                                aria-label="Filter by brand"
                                class="litus-select w-full cursor-pointer rounded-[9px] border-[1.5px] border-litus-line-2 bg-white py-2.5 pl-3 pr-10 text-[13px] font-medium text-litus-text outline-none transition focus:border-litus-primary-light focus:shadow-[0_0_0_3px_rgba(46,116,238,0.14)] sm:pl-3.5 sm:text-[13.5px] sm:min-w-[160px]">
                            <option value="all">All brands</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand }}">{{ $brand }} ({{ $promotions->where('brand', $brand)->count() }})</option>
                            @endforeach
                        </select>
                        <x-litus-icon name="chevron-down" class="litus-select-chevron h-4 w-4 text-litus-text-3" />
                    </div>
                @endif
                <div class="litus-select-wrap flex-1 sm:flex-none">
                    <select data-promo-sort
                            class="litus-select w-full cursor-pointer rounded-[9px] border-[1.5px] border-litus-line-2 bg-white py-2.5 pl-3 pr-10 text-[13px] font-medium text-litus-text outline-none transition focus:border-litus-primary-light focus:shadow-[0_0_0_3px_rgba(46,116,238,0.14)] sm:pl-3.5 sm:text-[13.5px] sm:min-w-[190px]">
                        <option value="saving">Sort: Biggest Saving</option>
                        <option value="price">Sort: Lowest Price</option>
                        <option value="latest">Sort: Latest</option>
                    </select>
                    <x-litus-icon name="chevron-down" class="litus-select-chevron h-4 w-4 text-litus-text-3" />
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white pb-[clamp(48px,7.5vw,116px)] pt-0">
        <div class="litus-container">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-1 pt-4 sm:pt-[26px]">
                <b class="text-[14px] text-litus-text sm:text-[15px]">
                    Showing <span data-promo-count>{{ $count }}</span> offer<span data-promo-count-suffix>{{ $count === 1 ? '' : 's' }}</span>
                </b>
                <button type="button"
                        data-promo-reset
                        class="hidden items-center gap-2 rounded-full border-[1.5px] border-litus-line-2 bg-white px-4 py-2 text-[13.5px] font-semibold text-litus-text-2 transition hover:border-litus-primary-light hover:text-litus-primary">
                    ✕ Clear filters
                </button>
            </div>

            {{-- One block per campaign. Campaign chips show/hide whole blocks; brand and sort
                 work inside each block (resources/js/promotions.js). --}}
            @forelse ($campaigns as $promo)
                @php
                    $promoModels = $promo->liveMotorcycles;
                    $promoModelTotal = $promoModels->count();
                @endphp
                <div data-promo-campaign-block="{{ $promo->id }}"
                     id="campaign-{{ $promo->id }}"
                     class="mt-6 scroll-mt-[150px] sm:mt-8">
                    <div class="mb-5 flex flex-wrap items-end justify-between gap-x-6 gap-y-3 border-l-4 border-litus-primary pl-4 sm:pl-5">
                        <div class="min-w-0">
                            <div class="mb-1.5 flex flex-wrap items-center gap-2">
                                <span class="inline-block rounded-md bg-[#FDECEC] px-2.5 py-1 text-[10.5px] font-extrabold uppercase tracking-[0.08em] text-[#C81E1E]">{{ $promo->badgeText() }}</span>
                                @if ($campaign && $promo->is($campaign))
                                    <span class="inline-block rounded-md bg-[#F2ECFF] px-2.5 py-1 text-[10.5px] font-extrabold uppercase tracking-[0.08em] text-[#6941C6]">★ Campaign of the Month</span>
                                @endif
                            </div>
                            <h3 class="font-display text-[clamp(20px,2.4vw,28px)] font-bold tracking-[-0.025em] text-litus-text">{{ $promo->title }}</h3>
                            <p class="mt-1 text-[13.5px] text-litus-text-2 sm:text-[14.5px]">
                                <span data-promo-block-count>{{ $promoModelTotal }}</span> model<span data-promo-block-count-suffix>{{ $promoModelTotal === 1 ? '' : 's' }}</span>
                                · save up to <b class="font-semibold text-litus-text">{{ $promo->formattedMaxDiscount() }}</b>
                                @if ($promo->formattedValidUntil())
                                    · ends <b class="font-semibold text-litus-text">{{ $promo->formattedValidUntil() }}</b>
                                @endif
                            </p>
                        </div>
                        <a href="https://wa.me/9607797442?text={{ urlencode('Hi LITUS, I am interested in the '.$promo->title.' campaign.') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-[14px] font-semibold text-litus-primary transition hover:gap-2.5">
                            <x-litus-icon name="message-circle" class="h-4 w-4" />
                            Ask about this campaign
                        </a>
                    </div>

                    <div data-home-card-slider-wrap>
                        <div
                            data-home-card-slider
                            data-interval="4500"
                            class="grid grid-cols-1 gap-6 max-md:-mx-4 max-md:flex max-md:gap-4 max-md:snap-x max-md:snap-mandatory max-md:overflow-x-auto max-md:scroll-smooth max-md:px-4 max-md:pb-1 max-md:[scrollbar-width:none] max-md:[&::-webkit-scrollbar]:hidden md:grid-cols-2 xl:grid-cols-3"
                            data-promo-grid>
                            @foreach ($promoModels as $motorcycle)
                                <div data-home-card-slide
                                     class="h-full max-md:w-[min(88%,340px)] max-md:shrink-0 max-md:snap-center"
                                     data-promo-card
                                     data-brand="{{ $motorcycle->brand }}"
                                     data-campaign="{{ $promo->id }}"
                                     data-price="{{ $motorcycle->promotionalSalePrice() }}"
                                     data-saving="{{ $motorcycle->discountAmount() }}"
                                     data-sort="{{ (int) $motorcycle->sort_order }}"
                                     data-id="{{ $motorcycle->id }}">
                                    <x-card.promotion-card :motorcycle="$motorcycle" />
                                </div>
                            @endforeach
                        </div>

                        @if ($promoModelTotal > 1)
                            <div class="mt-4 hidden items-center justify-center gap-1.5 max-md:flex" data-home-card-dots aria-hidden="true">
                                @foreach ($promoModels as $index => $motorcycle)
                                    <span @class([
                                        'h-1.5 rounded-full transition-all duration-300',
                                        'w-5 bg-litus-primary' => $index === 0,
                                        'w-1.5 bg-litus-line-2' => $index !== 0,
                                    ])
                                          data-home-card-dot></span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="mt-6 rounded-[18px] border border-dashed border-litus-line-2 px-6 py-16 text-center text-litus-text-2">
                    <p class="font-semibold text-litus-text">No active campaigns at the moment.</p>
                    <p class="mt-1 text-sm">Check back soon or browse our full motorcycle range.</p>
                    <a href="{{ route('motorcycles') }}"
                       class="mt-5 inline-flex items-center justify-center gap-2 rounded-lg bg-litus-primary px-6 py-3 text-[14.5px] font-semibold text-white">
                        Browse Motorcycles
                        <x-litus-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            @endforelse

            <div class="mt-6 hidden rounded-[18px] border-[1.5px] border-dashed border-litus-line-2 px-6 py-16 text-center text-litus-text-2"
                 data-promo-empty>
                <p class="font-semibold text-litus-text">No campaigns match these filters</p>
                <p class="mt-1 text-sm">Try another brand or clear filters.</p>
            </div>
        </div>
    </section>

    <x-litus-ijara-band />

    {{-- HOW TO JOIN --}}
    <section class="litus-sec bg-litus-paper-2 max-md:!py-12">
        <div class="litus-container">
            <div class="mx-auto mb-6 max-w-[660px] text-center max-md:mb-5 sm:mb-[clamp(34px,4vw,54px)]">
                <span class="mb-3 block text-[11.5px] font-bold uppercase tracking-[0.19em] text-litus-primary sm:mb-3.5">Simple Process</span>
                <h2 class="font-display text-[clamp(22px,5.5vw,40px)] font-bold tracking-[-0.028em] text-litus-text">How to join a campaign</h2>
                <p class="mt-3 text-[15px] leading-[1.66] text-litus-text-2 sm:mt-4 sm:text-[clamp(16.5px,1.5vw,19px)]">
                    Three steps from the campaign you see here to the keys in your hand.
                </p>
            </div>

            <div data-home-card-slider-wrap>
                <div
                    data-home-card-slider
                    data-interval="5000"
                    class="grid grid-cols-1 gap-6 max-md:-mx-4 max-md:flex max-md:gap-4 max-md:snap-x max-md:snap-mandatory max-md:overflow-x-auto max-md:scroll-smooth max-md:px-4 max-md:pb-1 max-md:[scrollbar-width:none] max-md:[&::-webkit-scrollbar]:hidden md:grid-cols-3">
                    @foreach ($steps as $index => $step)
                        <div data-home-card-slide class="max-md:w-[min(88%,340px)] max-md:shrink-0 max-md:snap-center">
                            <article class="h-full rounded-2xl border border-litus-line bg-white px-4 py-5 shadow-[0_1px_2px_rgba(9,17,32,0.04)] sm:rounded-[18px] sm:px-[26px] sm:py-[30px] sm:shadow-none">
                                <div class="mb-3 grid h-10 w-10 place-items-center rounded-[12px] bg-litus-ink font-display text-[16px] font-bold text-white sm:mb-[18px] sm:h-[42px] sm:w-[42px] sm:text-[17px]">
                                    {{ $index + 1 }}
                                </div>
                                <h4 class="mb-2 text-[16px] font-bold text-litus-text sm:text-lg">{{ $step['title'] }}</h4>
                                <p class="text-[14px] leading-relaxed text-litus-text-2 sm:text-[14.5px] sm:leading-normal">{{ $step['text'] }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>

                @if (count($steps) > 1)
                    <div class="mt-4 hidden items-center justify-center gap-1.5 max-md:flex" data-home-card-dots aria-hidden="true">
                        @foreach ($steps as $index => $step)
                            <span @class([
                                'h-1.5 rounded-full transition-all duration-300',
                                'w-5 bg-litus-primary' => $index === 0,
                                'w-1.5 bg-litus-line-2' => $index !== 0,
                            ])
                                  data-home-card-dot></span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-6 text-center sm:mt-9">
                <a href="{{ route('contact') }}"
                   class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-litus-primary px-6 py-3 text-[14.5px] font-semibold text-white shadow-[0_8px_22px_rgba(18,87,214,0.3)] transition hover:-translate-y-0.5 hover:bg-litus-primary-hover sm:px-8 sm:py-[17px] sm:text-[15.5px]">
                    Talk to Sales Team
                    <x-litus-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="litus-sec max-md:!py-12">
        <div class="litus-container">
            <div class="mx-auto mb-6 max-w-[660px] text-center max-md:mb-5 sm:mb-[clamp(34px,4vw,54px)]">
                <span class="mb-3 block text-[11.5px] font-bold uppercase tracking-[0.19em] text-litus-primary sm:mb-3.5">Good to Know</span>
                <h2 class="font-display text-[clamp(22px,5.5vw,40px)] font-bold tracking-[-0.028em] text-litus-text">Campaign terms and common questions</h2>
                <p class="mt-3 text-[15px] leading-[1.66] text-litus-text-2 sm:mt-4 sm:text-[clamp(16.5px,1.5vw,19px)]">
                    The details that stop surprises at the showroom counter.
                </p>
            </div>

            <div class="mx-auto max-w-[860px] overflow-hidden rounded-2xl border border-litus-line bg-white sm:rounded-[18px]">
                @foreach ($faqs as $faq)
                    <details class="group border-b border-litus-paper-3 last:border-b-0" @if (! empty($faq['open'])) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-4 text-[14.5px] font-semibold text-litus-text marker:content-none sm:gap-[18px] sm:px-6 sm:py-[19px] sm:text-[15.5px] [&::-webkit-details-marker]:hidden group-open:text-litus-primary">
                            <span>{{ $faq['q'] }}</span>
                            <span class="shrink-0 text-[20px] font-light leading-none text-litus-primary group-open:hidden sm:text-[23px]">+</span>
                            <span class="hidden shrink-0 text-[20px] font-light leading-none text-litus-primary group-open:inline sm:text-[23px]">-</span>
                        </summary>
                        <div class="px-4 pb-4 text-[14px] leading-relaxed text-litus-text-2 sm:px-6 sm:pb-[22px] sm:text-[14.5px] sm:leading-normal">
                            {!! $faq['a'] !!}
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ALERTS --}}
    <section id="alerts" class="litus-sec-tight scroll-mt-24 bg-litus-paper-2 max-md:!py-10">
        <div class="litus-container">
            <div class="relative grid items-center gap-6 overflow-hidden rounded-[22px] bg-litus-ink p-[clamp(20px,4vw,50px)] text-white max-[860px]:grid-cols-1 min-[861px]:grid-cols-[1.15fr_0.85fr] min-[861px]:gap-9 sm:rounded-[34px]">
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(560px_300px_at_88%_18%,rgba(31,168,85,.26),transparent_62%)]"></div>
                <div class="relative z-[2]">
                    <span class="mb-3 block text-[11.5px] font-bold uppercase tracking-[0.19em] text-litus-sky sm:mb-3.5">Never Miss an Offer</span>
                    <h3 class="font-display text-[clamp(22px,5.5vw,40px)] font-bold tracking-[-0.028em]">Popular models sell out before the campaign ends.</h3>
                    <p class="mt-3 text-[15px] leading-[1.66] text-white/[0.74] sm:text-[clamp(16.5px,1.5vw,19px)]">
                        Most LITUS campaigns run for a limited period, and the popular models inside them go early. Join our WhatsApp broadcast and you will hear about each new campaign the morning it goes live.
                    </p>
                </div>
                <div class="relative z-[2] flex flex-row gap-2 min-[861px]:flex min-[861px]:flex-wrap min-[861px]:justify-end min-[861px]:gap-3">
                    <a href="https://wa.me/9607797442?text={{ urlencode('Hi LITUS, please add me to campaign WhatsApp alerts.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex min-h-11 flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#1FA855] px-3 text-[13px] font-semibold text-white transition hover:bg-[#178443] min-[861px]:flex-none min-[861px]:gap-2 min-[861px]:px-8 min-[861px]:py-[17px] min-[861px]:text-[15.5px] min-[861px]:hover:-translate-y-0.5">
                        <x-litus-icon name="message-circle" class="h-3.5 w-3.5 shrink-0 min-[861px]:h-4 min-[861px]:w-4" />
                        WhatsApp
                    </a>
                    <a href="#"
                       class="inline-flex min-h-11 flex-1 items-center justify-center rounded-lg border-[1.5px] border-white/32 px-3 text-[13px] font-semibold text-white transition hover:border-white hover:bg-white/10 min-[861px]:flex-none min-[861px]:px-8 min-[861px]:py-[17px] min-[861px]:text-[15.5px] min-[861px]:hover:-translate-y-0.5">
                        Facebook
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="litus-sec-tight bg-litus-ink text-white max-md:hidden">
        <div class="litus-container flex flex-wrap items-center justify-between gap-7">
            <div class="max-w-[560px]">
                <h3 class="font-display text-[clamp(26px,3.4vw,40px)] font-bold tracking-[-0.028em]">Not sure which campaign is best for you?</h3>
                <p class="mt-3 text-[clamp(16.5px,1.5vw,19px)] leading-[1.66] text-white/[0.72]">
                    Tell our team your budget and how you want to pay. We will tell you honestly which campaign gets you the most bike for it.
                </p>
            </div>
            <div class="litus-cta-row">
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-litus-primary px-8 py-[17px] text-[15.5px] font-semibold text-white shadow-[0_8px_22px_rgba(18,87,214,0.3)] transition hover:-translate-y-0.5 hover:bg-litus-primary-hover">
                    Contact Sales Team
                </a>
                <a href="tel:+9607797442"
                   class="inline-flex items-center justify-center rounded-lg border-[1.5px] border-white/32 px-8 py-[17px] text-[15.5px] font-semibold text-white transition hover:-translate-y-0.5 hover:border-white hover:bg-white/10">
                    Call 779 7442
                </a>
            </div>
        </div>
    </section>

    <x-litus-footer />
</div>
@endsection
