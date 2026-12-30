@extends('layouts.litus')

@section('title', 'LITUS Automobiles - Motorcycles, Scooters & Ijara Ownership Plans in the Maldives')

@section('content')
@php
    $showProductPrices = \App\Models\SiteSetting::showProductPrices();
    $promoMotorcycles = $promoMotorcycles ?? collect();
    $promoCampaigns = $promoCampaigns ?? collect();
    $topRides = $topRides ?? [];
    $galleryImages = $galleryImages ?? [];
    $campaignCount = $promoCampaigns->count();

    $whyLitus = [
        [
            'icon' => 'file-text', 'acc' => 'acc-blue',
            'title' => 'Application made easy',
            'text' => 'We removed the bureaucracy from motorcycle leasing. Most applications need fewer documents and less waiting than customers expect.',
        ],
        [
            'icon' => 'shield', 'acc' => 'acc-teal',
            'title' => 'Genuine parts only',
            'text' => 'Every part we fit is genuine and traceable. It protects your warranty, your resale value and - with brakes and tyres - your safety.',
        ],
        [
            'icon' => 'wrench', 'acc' => 'acc-amber',
            'title' => 'Service you can reach',
            'text' => 'Full service centres in Malé, Hithadhoo and Fuvahmulah, with technicians trained on the specific engines we sell.',
        ],
        [
            'icon' => 'users', 'acc' => 'acc-violet',
            'title' => 'People who tell you straight',
            'text' => 'If a bike is wrong for how you ride, our team will say so. We would rather sell you the right one than the expensive one.',
        ],
    ];

    $showrooms = $showrooms ?? [];
    $showroomCount = count($showrooms);
    $testimonials = [
        [
            'quote' => 'I had been putting off buying a bike for two years because I could not pay it all at once. The Ijara plan was explained properly, the figure never changed, and I have been riding since March.',
            'name' => 'Ahmed I.',
            'location' => 'Malé',
        ],
        [
            'quote' => 'Bought a Scoopy from the Hithadhoo showroom. What I appreciated most was being told the smaller bike was the right one for me instead of being pushed to the expensive one.',
            'name' => 'Fathimath R.',
            'location' => 'Addu City',
        ],
        [
            'quote' => 'Service centre found a worn brake pad I had not noticed and showed me the old part. That is the kind of thing that keeps me coming back.',
            'name' => 'Ibrahim S.',
            'location' => 'Fuvahmulah',
        ],
        [
            'quote' => 'My Ijara term ended early because I could suddenly afford to settle the balance. The team recalculated the payoff amount on the spot and there were no hidden fees.',
            'name' => 'Mariyam N.',
            'location' => 'Hulhumalé',
        ],
        [
            'quote' => 'I called three shops looking for a side mirror for my PCX. LITUS had it in stock and fitted it while I waited.',
            'name' => 'Hassan A.',
            'location' => 'Kulhudhuffushi',
        ],
        [
            'quote' => 'I am not mechanically minded, so I appreciated that the service advisor explained what needed doing and what could wait, instead of just handing me a big bill.',
            'name' => 'Aishath H.',
            'location' => 'Malé',
        ],
    ];

    $hero = \App\Models\PageSetting::heroForRoute('home');
    $heroBg = $hero['desktop'];
    $heroBgMobile = $hero['mobile'];
    $heroVideo = \App\Models\PageSetting::heroVideoForRoute('home');
@endphp

<div class="font-sans" data-home-page>

    <x-litus-header active="Home" />

    {{-- HERO — desktop (original layout, unchanged) --}}
    <section class="relative hidden overflow-hidden bg-litus-ink text-white min-[961px]:block hero-stage min-h-[min(38vw,820px)]">
        <img src="{{ $heroBg }}"
             alt=""
             class="absolute inset-x-0 top-0 h-auto w-full max-w-none [-webkit-mask-image:linear-gradient(to_bottom,#000_80%,transparent_100%)] [mask-image:linear-gradient(to_bottom,#000_80%,transparent_100%)]"
             aria-hidden="true">
        @if ($heroVideo)
            {{-- Desktop-only video over the image. The source is attached by the script below only at
                 961px+, so mobile never downloads it; the image stays visible until the video plays. --}}
            <x-litus-bg-video :video="$heroVideo" media="(min-width: 961px)" :poster="$heroBg" video-class="object-[center_right]"
                              class="[-webkit-mask-image:linear-gradient(to_bottom,#000_80%,transparent_100%)] [mask-image:linear-gradient(to_bottom,#000_80%,transparent_100%)]" />
        @endif
        {{-- The image can be taller than the section, so fade the section's own bottom edge into the page colour. --}}
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[220px] bg-gradient-to-b from-transparent to-litus-ink"></div>
        <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(90deg,rgba(7,19,43,0.96)_0%,rgba(7,19,43,0.88)_34%,rgba(7,19,43,0.55)_62%,rgba(7,19,43,0.35)_100%)]"></div>
        <div class="pointer-events-none absolute inset-0"
             style="background:
                radial-gradient(900px 520px at 82% 6%, rgba(46,116,238,.28), transparent 62%),
                radial-gradient(680px 460px at 2% 96%, rgba(90,184,255,.12), transparent 60%),
                linear-gradient(180deg, transparent 40%, rgba(7,19,43,.55) 100%);"></div>
        <div class="litus-orb -right-24 top-10 h-[360px] w-[360px] bg-[#2E74EE]/40"></div>
        <div class="litus-orb left-[38%] bottom-24 h-[260px] w-[260px] bg-[#14b8a6]/25" style="animation-delay:-4s"></div>
        <div class="pointer-events-none absolute inset-0 opacity-[0.28]"
             style="background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px); background-size: 76px 76px; mask-image: radial-gradient(700px 500px at 30% 30%, #000, transparent 78%);"></div>

        <div class="relative z-[3] litus-container py-[clamp(40px,5vw,72px)] pb-[104px]">
            <div class="max-w-[640px]">
                <span class="mb-[22px] inline-flex w-fit max-w-full items-center gap-2.5 rounded-full border border-white/16 bg-white/[0.08] px-4 py-2 text-[12.5px] font-semibold">
                    <span class="litus-live-dot h-[7px] w-[7px] shrink-0 rounded-full bg-[#3DDC84] shadow-[0_0_0_0_rgba(61,220,132,0.7)]" aria-hidden="true"></span>
                    {{ $campaignCount }} campaign{{ $campaignCount === 1 ? '' : 's' }} running now · Updated {{ now()->format('j M Y') }}
                </span>
                <h1 class="font-display text-[clamp(40px,min(6.2vw,8.5vh),78px)] font-extrabold leading-[1.08] tracking-[-0.035em]">
                    Ride your own.<br>
                    <span class="litus-text-gradient">From MVR 1,340</span><br>
                    a month.
                </h1>
                <p class="mt-[22px] max-w-[520px] text-[clamp(16.5px,1.5vw,19px)] leading-[1.66] text-white/[0.72]">
                    Honda and Yamaha scooters, genuine parts and expert service - across five showrooms in the Maldives. Buy outright, or own it on a Shariah-compliant Ijara plan.
                </p>
                <div class="litus-cta-row mt-8">
                    <a href="#offers"
                       class="inline-flex items-center justify-center gap-2 rounded-lg bg-litus-primary px-8 py-[17px] text-[15.5px] font-semibold text-white transition hover:-translate-y-0.5 hover:bg-litus-primary-hover">
                        See This Month’s Campaigns
                        <x-litus-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('ownership-plans') }}"
                       class="inline-flex items-center justify-center rounded-lg border-[1.5px] border-white/32 px-8 py-[17px] text-[15.5px] font-semibold text-white transition hover:-translate-y-0.5 hover:border-white hover:bg-white/10">
                        How Ijara Works
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- HERO — mobile & tablet (optimised layout) --}}
    <section class="overflow-hidden bg-litus-ink min-[961px]:hidden">
        <div class="relative w-full overflow-hidden bg-litus-ink text-white">
            <div class="relative w-full h-[clamp(320px,62vh,520px)] overflow-hidden sm:mx-auto sm:max-w-[720px]">
                <img src="{{ $heroBgMobile }}"
                     alt=""
                     class="absolute inset-0 h-full w-full object-cover object-[center_42%]"
                     aria-hidden="true"
                     fetchpriority="high">
                <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(180deg,rgba(7,19,43,0.62)_0%,rgba(7,19,43,0.28)_38%,rgba(7,19,43,0.72)_72%,rgba(7,19,43,0.92)_100%)]"></div>
                <div class="pointer-events-none absolute inset-0 opacity-[0.14]"
                     style="background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px); background-size: 76px 76px;"></div>

                <div class="relative z-[3] flex h-full flex-col justify-end litus-container pt-[clamp(32px,9vh,64px)] pb-9">
                    <div class="max-w-[36rem]">
                        <span class="hidden">
                            <span class="litus-live-dot h-[6px] w-[6px] shrink-0 rounded-full bg-[#3DDC84]" aria-hidden="true"></span>
                            <span class="truncate">{{ $campaignCount }} live campaign{{ $campaignCount === 1 ? '' : 's' }} · {{ now()->format('j M Y') }}</span>
                        </span>

                        <h1 class="max-w-[14ch] font-display text-[clamp(1.85rem,7.2vw,2.25rem)] font-extrabold leading-[1.1] tracking-[-0.035em] drop-shadow-[0_4px_16px_rgba(0,0,0,0.45)]">
                            Ride your own.<br>
                            <span class="litus-text-gradient">From MVR 1,340</span> a month.
                        </h1>

                        <p class="mt-3 line-clamp-3 max-w-[34ch] text-[14px] leading-[1.62] text-white/[0.82] drop-shadow-[0_2px_10px_rgba(0,0,0,0.35)]">
                            Honda and Yamaha scooters, genuine parts and expert service across the Maldives. Buy outright or on a Shariah-compliant Ijara plan.
                        </p>

                        <div class="mt-5 flex flex-row gap-2">
                            <a href="#offers"
                               class="inline-flex min-h-11 flex-1 items-center justify-center gap-1.5 rounded-xl bg-litus-primary px-3 text-[13px] font-semibold text-white shadow-[0_8px_22px_rgba(18,87,214,0.3)] transition hover:bg-litus-primary-hover">
                                Campaigns
                                <x-litus-icon name="arrow-right" class="h-3.5 w-3.5 shrink-0" />
                            </a>
                            <a href="{{ route('ownership-plans') }}"
                               class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl border-[1.5px] border-white/32 bg-black/20 px-3 text-[13px] font-semibold text-white backdrop-blur-[2px] transition hover:border-white hover:bg-white/10">
                                Ijara Plans
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-litus-paper-3 px-4 py-6">
            <div class="litus-container !px-0">
                <div class="rounded-[20px] border border-litus-line bg-white p-5 shadow-[0_2px_8px_rgba(9,17,32,0.06)]">
                    <x-home-quick-find-form variant="light" :brands="$brands" />
                </div>
            </div>
        </div>
    </section>

    {{-- ONGOING PROMOTIONS --}}
    <section id="offers" class="litus-sec scroll-mt-24 bg-[linear-gradient(180deg,#eef4ff_0%,#fff_38%)]">
        <div class="litus-container">
            {{-- FIND YOUR RIDE — overlapping filter bar (desktop). Lives here (not as a standalone sibling)
                 so its negative margin is always painted by the hero above or this section's own
                 background below - no gap of bare page background in between. --}}
            {{-- Overlaps the hero by exactly 56px at every width: the section padding (litus-sec) is
                 cancelled out, and the hero keeps 104px of bottom padding for it. --}}
            <div class="relative z-[6] mb-10 hidden -mt-[calc(clamp(48px,7.5vw,116px)+56px)] min-[961px]:block">
                <x-home-quick-find-form variant="bar" :brands="$brands" />
            </div>
        </div>

        {{-- Section heading (not pinned) --}}
        <div class="litus-container">
            <div class="mb-[38px] flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-[660px]">
                    <span class="litus-eyebrow">Ongoing Promotions</span>
                    <h2 class="font-display text-[clamp(26px,3.4vw,40px)] font-bold tracking-[-0.028em] text-litus-text">Live campaigns, with <span class="litus-text-gradient-blue">real end dates</span></h2>
                    <p class="mt-4 text-[clamp(16.5px,1.5vw,19px)] leading-[1.66] text-litus-text-2">
                        Each campaign covers selected motorcycles. {{ $showProductPrices ? 'Open one to see the model details and the price of each.' : 'Open one to see the models and offer details.' }}
                    </p>
                </div>
                <a href="{{ route('promotions') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg border-[1.5px] border-litus-line-2 bg-white px-6 py-3.5 text-[14.5px] font-semibold text-litus-ink transition hover:-translate-y-0.5 hover:border-litus-primary-light hover:text-litus-primary">
                    All {{ $campaignCount }} Campaign{{ $campaignCount === 1 ? '' : 's' }}
                    <x-litus-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>

        @forelse ($promoCampaigns as $promo)
            @php
                $promoModels = $promo->liveMotorcycles;
                $promoModelTotal = $promoModels->count();
            @endphp

            {{-- One block per campaign. Pinned horizontal slider (md+): while pinned, vertical
                 scroll moves the cards sideways - only when the cards overflow. Phones keep the
                 native swipe slider. Driven by initCampaignHScroll() in home.js. --}}
            <div data-campaign-hscroll @class(['mt-10 sm:mt-14' => ! $loop->first])>
                <div data-campaign-hscroll-pin class="md:sticky md:top-[72px] md:overflow-x-clip md:py-6">
                    <div class="litus-container">
                        <div class="mb-5 flex flex-wrap items-end justify-between gap-x-6 gap-y-3 border-l-4 border-litus-primary pl-4 sm:mb-6 sm:pl-5">
                            <div class="min-w-0">
                                <div class="mb-1.5 flex flex-wrap items-center gap-2">
                                    <span class="inline-block rounded-md bg-[#FDECEC] px-2.5 py-1 text-[10.5px] font-extrabold uppercase tracking-[0.08em] text-[#C81E1E]">{{ $promo->badgeText() }}</span>
                                    @if ($promo->is_featured)
                                        <span class="inline-block rounded-md bg-[#F2ECFF] px-2.5 py-1 text-[10.5px] font-extrabold uppercase tracking-[0.08em] text-[#6941C6]">★ Campaign of the Month</span>
                                    @endif
                                </div>
                                <h3 class="font-display text-[clamp(20px,2.4vw,28px)] font-bold tracking-[-0.025em] text-litus-text">{{ $promo->title }}</h3>
                                <p class="mt-1 text-[13.5px] text-litus-text-2 sm:text-[14.5px]">
                                    {{ $promoModelTotal }} model{{ $promoModelTotal === 1 ? '' : 's' }}
                                    · save up to <b class="font-semibold text-litus-text">{{ $promo->formattedMaxDiscount() }}</b>
                                    @if ($promo->formattedValidUntil())
                                        · ends <b class="font-semibold text-litus-text">{{ $promo->formattedValidUntil() }}</b>
                                    @endif
                                </p>
                            </div>
                            <a href="{{ route('promotions', ['campaign' => $promo->id]) }}#offers"
                               class="inline-flex items-center gap-1.5 text-[14px] font-semibold text-litus-primary transition hover:gap-2.5">
                                View campaign
                                <x-litus-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>

                        <div data-home-card-slider-wrap class="campaign-peek">
                            <div
                                data-home-card-slider
                                data-campaign-hscroll-track
                                data-interval="4000"
                                class="flex gap-4 max-md:-mx-4 max-md:snap-x max-md:snap-mandatory max-md:overflow-x-auto max-md:scroll-smooth max-md:px-4 max-md:pb-1 max-md:[scrollbar-width:none] max-md:[&::-webkit-scrollbar]:hidden md:gap-6 md:will-change-transform">
                                @foreach ($promoModels as $motorcycle)
                                    <div data-home-card-slide class="h-auto shrink-0 max-md:w-[min(88%,340px)] max-md:snap-center md:w-[calc((100%_-_24px)/2)] xl:w-[calc((100%_-_48px)/3)]">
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

                                {{-- Desktop progress (shown by JS only when the slider actually overflows) --}}
                                <div class="mt-8 hidden items-center gap-4 max-md:!hidden" data-campaign-hscroll-progress aria-hidden="true">
                                    <div class="h-1 flex-1 overflow-hidden rounded-full bg-litus-line">
                                        <div class="h-full w-full origin-left scale-x-0 rounded-full bg-litus-primary" data-campaign-hscroll-bar></div>
                                    </div>
                                    <span class="text-[13px] font-semibold tabular-nums text-litus-text-2"><span data-campaign-hscroll-count>1</span> / {{ $promoModelTotal }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="litus-container">
                <div class="w-full rounded-[20px] border border-dashed border-litus-primary-light/40 bg-white/70 px-6 py-14 text-center text-litus-text-2 shadow-[0_1px_2px_rgba(9,17,32,0.04)]"><div class="mx-auto mb-4 grid h-12 w-12 place-items-center rounded-full bg-gradient-to-br from-litus-primary-light to-litus-primary text-white shadow-[0_8px_20px_rgba(18,87,214,0.3)]"><x-litus-icon name="zap" class="h-5 w-5" /></div>
                    <p class="font-semibold text-litus-text">No active campaigns at the moment.</p>
                    <p class="mt-1 text-sm">Check back soon or browse our full motorcycle range.</p>
                </div>
            </div>
        @endforelse
    </section>

    {{-- TOP SELLING RIDES --}}
    <section class="litus-sec litus-sec-tint">
        <div class="litus-container">
            <div class="mb-[38px] flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-[660px]">
                    <span class="litus-eyebrow">The Range</span>
                    <h2 class="font-display text-[clamp(26px,3.4vw,40px)] font-bold tracking-[-0.028em] text-litus-text">Top selling <span class="litus-text-gradient-blue">rides</span></h2>
                    <p class="mt-4 text-[clamp(16.5px,1.5vw,19px)] leading-[1.66] text-litus-text-2">
                        The models Maldivian riders buy most, from 110cc city scooters to 160cc commuters.
                    </p>
                </div>
                <a href="{{ route('motorcycles') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg border-[1.5px] border-litus-line-2 bg-white px-6 py-3.5 text-[14.5px] font-semibold text-litus-ink transition hover:-translate-y-0.5 hover:border-litus-primary-light hover:text-litus-primary">
                    View All Models
                    <x-litus-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="grid grid-cols-1 gap-4 min-[400px]:grid-cols-2 sm:gap-[22px] xl:grid-cols-4">
                @foreach ($topRides as $ride)
                    <x-card.litus-ride-card
                        :model="$ride['model']"
                        :slug="$ride['slug']"
                        :cc="$ride['cc']"
                        :capacity="$ride['capacity']"
                        :img="$ride['img']"
                        :brand="$ride['brand'] ?? null"
                        :price="$ride['price'] ?? null"
                        :salePrice="$ride['salePrice'] ?? null"
                        :discount="$ride['discount'] ?? null"
                        :hasPromotion="$ride['hasPromotion'] ?? false"
                        :monthly="$ride['monthly'] ?? null"
                        :badge="$ride['badge'] ?? null"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- IJARA BAND --}}
    <x-litus-ijara-band />

    {{-- WHY LITUS --}}
    <section class="litus-sec litus-sec-navy">
        <div class="litus-container">
            <div class="mx-auto mb-6 max-w-[660px] text-center max-md:mb-5 sm:mb-[clamp(34px,4vw,54px)]">
                <span class="litus-eyebrow litus-eyebrow-light litus-eyebrow-center">Why LITUS</span>
                <h2 class="font-display text-[clamp(22px,5.5vw,40px)] font-bold tracking-[-0.028em] text-white">Twelve years of getting people <span class="litus-text-gradient">riding</span></h2>
                <p class="mt-3 text-[15px] leading-[1.66] text-white/70 sm:mt-4 sm:text-[clamp(16.5px,1.5vw,19px)]">
                    We are not the only place to buy a scooter in the Maldives. These are the reasons people choose us.
                </p>
            </div>

            <div data-home-card-slider-wrap>
                <div data-home-card-slider
                     data-interval="4000"
                     class="min-w-0 flex flex-col gap-3 max-md:-mx-4 max-md:flex-row max-md:gap-3 max-md:snap-x max-md:snap-mandatory max-md:overflow-x-auto max-md:scroll-smooth max-md:px-4 max-md:pb-1 max-md:[scrollbar-width:none] max-md:[&::-webkit-scrollbar]:hidden md:grid md:grid-cols-2 md:gap-[22px] xl:grid-cols-4">
                    @foreach ($whyLitus as $item)
                        <article data-home-card-slide
                                 class="litus-feature {{ $item['acc'] }} group flex items-start gap-3.5 rounded-2xl border border-white/12 bg-white/[0.05] p-4 backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:border-white/30 hover:bg-white/[0.09] md:flex-col md:items-stretch md:rounded-[20px] md:px-[26px] md:py-[30px] max-md:w-[82%] max-md:shrink-0 max-md:snap-center">
                            <div class="grid h-11 w-11 shrink-0 place-items-center acc-tile relative z-[1] rounded-xl md:mb-[18px] md:h-[46px] md:w-[46px] md:rounded-[13px]">
                                <x-litus-icon :name="$item['icon']" class="h-[17px] w-[17px]" />
                            </div>
                            <div class="min-w-0 flex-1 md:flex-none">
                                <h4 class="mb-1 text-[15px] font-bold leading-snug text-white md:mb-2 md:text-lg">{{ $item['title'] }}</h4>
                                <p class="text-[13px] leading-relaxed text-white/65 md:text-[14.5px] md:leading-normal">{{ $item['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if (count($whyLitus) > 1)
                    <div class="mt-4 hidden items-center justify-center gap-1.5 max-md:flex" data-home-card-dots aria-hidden="true">
                        @foreach ($whyLitus as $index => $item)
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
    </section>

    {{-- GALLERY --}}
    <section class="litus-sec" data-home-gallery>
        <div class="litus-container">
            <div class="mb-[clamp(28px,3.5vw,42px)] flex flex-col items-start justify-between gap-5 min-[651px]:flex-row min-[651px]:items-end">
                <div class="mx-auto max-w-[660px] text-center min-[651px]:mx-0 min-[651px]:text-left">
                    <span class="litus-eyebrow">Our Gallery</span>
                    <h2 class="font-display text-[clamp(26px,3.4vw,40px)] font-bold tracking-[-0.028em] text-litus-text">Ride the <span class="litus-text-gradient-blue">visual journey</span></h2>
                    <p class="mt-4 text-[clamp(16.5px,1.5vw,19px)] leading-[1.66] text-litus-text-2">
                        Explore motorcycle rides and lifestyle moments from across LITUS.
                    </p>
                </div>
                <a href="{{ route('gallery') }}"
                   class="inline-flex items-center gap-2 text-[15px] font-semibold text-litus-primary transition hover:gap-3">
                    View Gallery
                    <x-litus-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="relative" data-home-gallery-stage>
                <button type="button"
                        data-home-gallery-prev
                        class="absolute -left-3 top-1/2 z-[5] hidden h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-litus-line bg-white text-litus-text shadow-[0_8px_20px_rgba(7,21,47,0.12)] transition duration-300 hover:border-litus-primary hover:bg-litus-primary hover:text-white max-md:left-2 max-md:flex max-md:h-10 max-md:w-10 max-md:bg-white/90 min-[1101px]:-left-5 min-[1101px]:flex"
                        aria-label="Previous gallery images">
                    <x-litus-icon name="chevron-left" class="h-5 w-5" />
                </button>
                <button type="button"
                        data-home-gallery-next
                        class="absolute -right-3 top-1/2 z-[5] hidden h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-litus-line bg-white text-litus-text shadow-[0_8px_20px_rgba(7,21,47,0.12)] transition duration-300 hover:border-litus-primary hover:bg-litus-primary hover:text-white max-md:right-2 max-md:flex max-md:h-10 max-md:w-10 max-md:bg-white/90 min-[1101px]:-right-5 min-[1101px]:flex"
                        aria-label="Next gallery images">
                    <x-litus-icon name="chevron-right" class="h-5 w-5" />
                </button>

                <div class="relative hidden h-[290px] overflow-hidden rounded-[18px] max-md:block"
                     data-home-gallery-fade>
                    @forelse ($galleryImages as $index => $image)
                        <a href="{{ route('gallery') }}"
                           data-home-gallery-fade-slide
                           @class([
                               'home-gallery-fade-slide group absolute inset-0 overflow-hidden rounded-[18px] bg-litus-ink',
                               'is-active' => $index === 0,
                           ])>
                            <img src="{{ $image['src'] }}"
                                 alt="{{ $image['alt'] }}"
                                 class="absolute inset-0 h-full w-full object-cover"
                                 loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-litus-ink/60 via-transparent to-transparent"></div>
                            <span class="pointer-events-none absolute bottom-3 left-3.5 right-3.5 text-[12px] font-bold text-white">
                                View in gallery
                            </span>
                        </a>
                    @empty
                        <div class="flex h-full w-full items-center justify-center rounded-[18px] border border-dashed border-litus-line-2 bg-white text-sm font-semibold text-litus-text-2">
                            Gallery images coming soon.
                        </div>
                    @endforelse
                </div>

                @if (count($galleryImages) > 1)
                    <div class="mt-3.5 hidden items-center justify-center gap-1.5 max-md:flex" data-home-gallery-dots aria-hidden="true">
                        @foreach ($galleryImages as $index => $image)
                            <button type="button"
                                    data-home-gallery-dot="{{ $index }}"
                                    @class([
                                        'h-1.5 rounded-full transition-all duration-300',
                                        'w-5 bg-litus-primary' => $index === 0,
                                        'w-1.5 bg-[#c5ccd6]' => $index !== 0,
                                    ])
                                    aria-label="Go to gallery image {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                @endif

                <div class="-mx-1 hidden gap-3 overflow-x-auto px-1 pb-2 scroll-smooth snap-x snap-mandatory [scrollbar-width:none] [&::-webkit-scrollbar]:hidden min-[651px]:flex min-[1101px]:gap-4"
                     data-home-gallery-track>
                    @forelse ($galleryImages as $image)
                        <a href="{{ route('gallery') }}"
                           class="group relative aspect-square w-[46%] shrink-0 snap-start overflow-hidden rounded-[18px] bg-litus-ink shadow-[0_14px_36px_rgba(7,21,47,0.14)] transition-transform duration-300 hover:-translate-y-1 min-[1101px]:w-[calc((100%-3rem)/4)]">
                            <img src="{{ $image['src'] }}"
                                 alt="{{ $image['alt'] }}"
                                 class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                 loading="lazy">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-litus-ink/55 via-transparent to-transparent opacity-70 transition-opacity duration-300 group-hover:opacity-90"></div>
                            <span class="pointer-events-none absolute bottom-4 left-4 right-4 translate-y-1 text-[13px] font-bold text-white opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                                View in gallery
                            </span>
                        </a>
                    @empty
                        <div class="flex h-[290px] w-full items-center justify-center rounded-[18px] border border-dashed border-litus-line-2 bg-white text-sm font-semibold text-litus-text-2">
                            Gallery images coming soon.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- SHOWROOMS --}}
    <section id="showrooms" class="litus-sec litus-sec-tint scroll-mt-24">
        <div class="litus-container">
            <div class="mx-auto mb-8 max-w-[660px] text-center max-md:mb-6 sm:mb-[clamp(34px,4vw,54px)]">
                <span class="litus-eyebrow litus-eyebrow-center">Our Locations</span>
                <h2 class="font-display text-[clamp(22px,5.5vw,40px)] font-bold tracking-[-0.028em] text-litus-text">Our Showrooms &amp; Service Centers</h2>
                <p class="mt-3 text-[15px] leading-[1.66] text-litus-text-2 sm:mt-4 sm:text-[clamp(16.5px,1.5vw,19px)]">
                    Visit our showrooms and service centers across the Maldives for motorcycles, genuine parts, and trusted support.
                </p>
            </div>

            @php
                $homeShowrooms = collect($showrooms)->take(6);
            @endphp

            <div data-home-card-slider-wrap>
                <div
                    data-home-card-slider
                    data-interval="4500"
                    class="grid grid-cols-1 gap-6 max-md:-mx-4 max-md:flex max-md:gap-4 max-md:snap-x max-md:snap-mandatory max-md:overflow-x-auto max-md:scroll-smooth max-md:px-4 max-md:pb-1 max-md:[scrollbar-width:none] max-md:[&::-webkit-scrollbar]:hidden md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($homeShowrooms as $showroom)
                        @php
                            $imageCollection = collect($showroom['images'] ?? [])->filter()->values();
                            if ($imageCollection->count() > 1) {
                                $imageCollection = $imageCollection->shuffle()->values();
                            }
                            $images = $imageCollection->all();
                            $coverImage = $images[0] ?? ($showroom['img'] ?? null);
                            $hasSlider = count($images) > 1;
                        @endphp
                        <div data-home-card-slide class="max-md:w-[min(88%,340px)] max-md:shrink-0 max-md:snap-center">
                            <article class="group flex h-full flex-col overflow-hidden rounded-[16px] border border-litus-line bg-white transition duration-200 max-md:shadow-[0_2px_8px_rgba(9,17,32,0.06)] sm:rounded-[18px] md:hover:-translate-y-1 md:hover:border-litus-primary-light/50 md:hover:shadow-[0_2px_6px_rgba(9,17,32,0.06),0_22px_44px_rgba(18,87,214,0.14)]">
                                <div class="relative h-[200px] overflow-hidden bg-litus-paper-3 sm:h-[240px] md:h-[280px]"
                                     @if ($hasSlider) data-showroom-slider data-interval="4000" @endif>
                                    @if ($hasSlider)
                                        @foreach ($images as $index => $image)
                                            <img src="{{ $image }}"
                                                 alt="{{ $showroom['name'] }}"
                                                 data-showroom-slide
                                                 @class([
                                                     'absolute inset-0 h-full w-full object-cover transition-opacity duration-700',
                                                     'z-[1] opacity-100' => $index === 0,
                                                     'z-0 opacity-0' => $index !== 0,
                                                 ])
                                                 loading="lazy">
                                        @endforeach
                                        <div class="absolute bottom-2.5 left-1/2 z-[2] flex -translate-x-1/2 gap-1.5">
                                            @foreach ($images as $index => $image)
                                                <span data-showroom-dot
                                                      @class([
                                                          'h-1.5 rounded-full bg-white/50 transition-all duration-300',
                                                          'w-5 bg-white' => $index === 0,
                                                          'w-1.5' => $index !== 0,
                                                      ])></span>
                                            @endforeach
                                        </div>
                                    @elseif ($coverImage)
                                        <img src="{{ $coverImage }}"
                                             alt="{{ $showroom['name'] }}"
                                             class="h-full w-full object-cover transition-transform duration-500 md:group-hover:scale-[1.04]"
                                             loading="lazy">
                                    @else
                                        <div class="grid h-full place-items-center text-litus-primary">
                                            <x-litus-icon name="map-pin" class="h-8 w-8" />
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-1 flex-col px-4 pb-4 pt-4 sm:px-[26px] sm:pb-[26px] sm:pt-5">
                                    <h4 @class([
                                        'text-[17px] font-bold leading-snug text-litus-text sm:text-lg',
                                        'mb-1.5 sm:mb-2' => filled($showroom['address']),
                                        'mb-4 sm:mb-5' => blank($showroom['address']),
                                    ])>{{ $showroom['name'] }}</h4>
                                    @if (filled($showroom['address']))
                                        <p class="mb-4 flex-1 text-[13.5px] leading-relaxed text-litus-text-2 sm:mb-5 sm:text-[14.5px]">{{ $showroom['address'] }}</p>
                                    @endif
                                    <a href="{{ $showroom['map_url'] }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="mt-auto inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border-[1.5px] border-litus-line-2 bg-white px-4 py-2.5 text-[13.5px] font-semibold text-litus-ink transition hover:border-litus-primary-light hover:text-litus-primary">
                                        <x-litus-icon name="map-pin" class="h-4 w-4 shrink-0" />
                                        View Location
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                @if ($homeShowrooms->count() > 1)
                    <div class="mt-4 hidden items-center justify-center gap-1.5 max-md:flex" data-home-card-dots aria-hidden="true">
                        @foreach ($homeShowrooms as $index => $showroom)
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

            @if ($showroomCount > 6)
                <div class="mt-6 text-center sm:mt-8">
                    <a href="{{ route('about') }}#locations"
                       class="inline-flex items-center justify-center gap-2 text-[15px] font-semibold text-litus-primary transition hover:gap-3">
                        More Showrooms
                        <x-litus-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section class="litus-sec">
        <div class="litus-container">
            <div class="mx-auto mb-6 max-w-[660px] text-center max-md:mb-5 sm:mb-[clamp(34px,4vw,54px)]">
                <span class="litus-eyebrow litus-eyebrow-center">From Our Riders</span>
                <h2 class="font-display text-[clamp(22px,5.5vw,40px)] font-bold tracking-[-0.028em] text-litus-text">What <span class="litus-text-gradient-blue">customers</span> say</h2>
            </div>

            <div data-testi-slider data-interval="5000">
                <div class="overflow-hidden">
                    <div data-testi-track class="grid grid-cols-1 gap-6 md:grid-cols-3">
                        @foreach ($testimonials as $index => $item)
                            @php $tAcc = ['acc-blue', 'acc-teal', 'acc-violet'][$index % 3]; @endphp
                            <div data-testi-card @class(['hidden' => $index >= 3])>
                                <article class="{{ $tAcc }} litus-card-lift relative flex h-full flex-col overflow-hidden rounded-2xl border border-litus-line bg-gradient-to-b from-white to-[#F3F7FF] px-4 py-5 shadow-[0_1px_2px_rgba(9,17,32,0.04)] sm:rounded-[20px] sm:px-[28px] sm:py-[32px]"><span class="pointer-events-none absolute right-5 top-1 font-display text-[88px] font-extrabold leading-none acc-text opacity-25" aria-hidden="true">&rdquo;</span>
                                    <div class="mb-3 flex gap-0.5 text-[#F5A524] sm:mb-3.5">
                                        @for ($i = 0; $i < 5; $i++)
                                            <x-litus-icon name="star" class="h-3.5 w-3.5 fill-current" fill="currentColor" />
                                        @endfor
                                    </div>
                                    <p class="mb-4 flex-1 text-[14px] leading-relaxed text-litus-text sm:mb-[18px] sm:text-[15px] sm:leading-normal">“{{ $item['quote'] }}”</p>
                                    <div class="flex items-center gap-3 border-t border-litus-line pt-4 sm:border-0 sm:pt-0">
                                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full acc-tile text-sm font-bold text-white sm:h-[38px] sm:w-[38px]">
                                            {{ mb_substr($item['name'], 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <b class="block text-sm text-litus-text">{{ $item['name'] }}</b>
                                            <span class="text-xs text-litus-text-2">{{ $item['location'] }}</span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if (count($testimonials) > 1)
                    <div class="mt-6 flex items-center justify-center gap-1.5" data-testi-dots aria-hidden="true"></div>
                @endif
            </div>
        </div>
    </section>

    {{-- SERVICE + PARTS --}}
    <section class="litus-sec-tight litus-sec-tint">
        <div class="litus-container grid grid-cols-2 gap-3 sm:gap-6">
            <article class="litus-card-lift acc-sky relative flex min-w-0 flex-col overflow-hidden rounded-2xl border border-white/10 px-3.5 py-4 text-white shadow-[0_18px_44px_rgba(9,17,32,0.18)] sm:rounded-[22px] sm:px-8 sm:py-9" style="background: linear-gradient(135deg, #0a1a3a, #07132B);">
                <div class="mb-3 grid h-10 w-10 place-items-center acc-tile rounded-xl sm:mb-[18px] sm:h-[46px] sm:w-[46px] sm:rounded-[13px]">
                    <x-litus-icon name="wrench" class="h-4 w-4 sm:h-[17px] sm:w-[17px]" />
                </div>
                <h4 class="mb-2 font-display text-[15px] font-semibold leading-snug tracking-[-0.02em] text-white sm:mb-2.5 sm:text-[clamp(20px,2.2vw,26px)]">Service Centre</h4>
                <p class="mb-3 flex-1 text-[11.5px] leading-snug text-white/70 sm:mb-[22px] sm:text-[14.5px] sm:leading-normal">
                    Periodic maintenance, accident repairs, engine overhaul and pick-and-drop. Book online and we confirm within 24 hours.
                </p>
                <a href="{{ route('service-center') }}"
                   class="inline-flex min-h-10 w-full items-center justify-center gap-1.5 rounded-lg bg-white px-2.5 py-2.5 text-[11.5px] font-bold text-litus-ink shadow-[0_8px_22px_rgba(0,0,0,0.25)] transition hover:-translate-y-0.5 hover:bg-white/90 sm:min-h-0 sm:w-auto sm:gap-2 sm:px-6 sm:py-3.5 sm:text-[14.5px]">
                    <span class="sm:hidden">Book</span>
                    <span class="hidden sm:inline">Book an Appointment</span>
                    <x-litus-icon name="arrow-right" class="h-3.5 w-3.5 shrink-0 sm:h-4 sm:w-4" />
                </a>
            </article>
            <article class="litus-card-lift acc-teal relative flex min-w-0 flex-col overflow-hidden rounded-2xl border border-white/10 px-3.5 py-4 text-white shadow-[0_18px_44px_rgba(9,17,32,0.18)] sm:rounded-[22px] sm:px-8 sm:py-9" style="background: linear-gradient(135deg, #0a1a3a, #07132B);">
                <div class="mb-3 grid h-10 w-10 place-items-center acc-tile rounded-xl sm:mb-[18px] sm:h-[46px] sm:w-[46px] sm:rounded-[13px]">
                    <x-litus-icon name="zap" class="h-4 w-4 sm:h-[17px] sm:w-[17px]" />
                </div>
                <h4 class="mb-2 font-display text-[15px] font-semibold leading-snug tracking-[-0.02em] text-white sm:mb-2.5 sm:text-[clamp(20px,2.2vw,26px)]">Genuine Parts</h4>
                <p class="mb-3 flex-1 text-[11.5px] leading-snug text-white/70 sm:mb-[22px] sm:text-[14.5px] sm:leading-normal">
                    Body, engine, braking, electrical, chassis and wheels. Tell us your model and we will confirm the exact part you need.
                </p>
                <a href="{{ route('parts') }}"
                   class="inline-flex min-h-10 w-full items-center justify-center gap-1.5 rounded-lg bg-white px-2.5 py-2.5 text-[11.5px] font-bold text-litus-ink shadow-[0_8px_22px_rgba(0,0,0,0.25)] transition hover:-translate-y-0.5 hover:bg-white/90 sm:min-h-0 sm:w-auto sm:gap-2 sm:px-6 sm:py-3.5 sm:text-[14.5px]">
                    <span class="sm:hidden">Request</span>
                    <span class="hidden sm:inline">Request a Part</span>
                    <x-litus-icon name="arrow-right" class="h-3.5 w-3.5 shrink-0 sm:h-4 sm:w-4" />
                </a>
            </article>
        </div>
    </section>

    {{-- CTA BAND — hidden on mobile (footer has call/WhatsApp actions) --}}
    <section class="litus-sec-tight litus-sec-vivid max-md:hidden">
        <div class="litus-container flex flex-wrap items-center justify-between gap-7">
            <div class="max-w-[560px]">
                <h3 class="font-display text-[clamp(26px,3.4vw,40px)] font-bold tracking-[-0.028em]">Not sure which bike or plan is right?</h3>
                <p class="mt-3 text-[clamp(16.5px,1.5vw,19px)] leading-[1.66] text-white/[0.72]">
                    Tell our team your budget and how you want to pay. We will tell you honestly which option gets you the most for it.
                </p>
            </div>
            <div class="litus-cta-row">
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-white px-8 py-[17px] text-[15.5px] font-bold text-litus-primary shadow-[0_10px_28px_rgba(7,19,43,0.3)] transition hover:-translate-y-0.5 hover:bg-white/90">
                    Talk to Our Team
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
