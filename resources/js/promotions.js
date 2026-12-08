/**
 * Promotions page - campaign chips, brand + sort selects, featured countdown.
 */

function initPromoCountdown() {
    const root = document.querySelector('[data-promo-countdown]');
    if (!root) return;

    const endsAt = Date.parse(root.dataset.endsAt || '');
    if (!Number.isFinite(endsAt)) return;

    const cells = [...root.querySelectorAll('[data-cd]')];

    function tick() {
        const diff = Math.max(0, endsAt - Date.now());
        const totalSecs = Math.floor(diff / 1000);
        const days = Math.floor(totalSecs / 86400);
        const hours = Math.floor((totalSecs % 86400) / 3600);
        const mins = Math.floor((totalSecs % 3600) / 60);
        const secs = totalSecs % 60;
        const values = [days, hours, mins, secs];

        cells.forEach((cell) => {
            const index = Number(cell.dataset.cd);
            if (!Number.isFinite(index)) return;
            cell.textContent = String(values[index]).padStart(2, '0');
        });
    }

    tick();
    window.setInterval(tick, 1000);
}

function initPromotionsFilter() {
    const root = document.querySelector('[data-promotions-page]');
    if (!root) return;

    const campaignButtons = [...root.querySelectorAll('[data-promo-campaign-filter]')];
    const brandSelect = root.querySelector('[data-promo-brand-select]');
    const showCampaignLinks = [...root.querySelectorAll('[data-promo-show-campaign]')];
    const sortSelect = root.querySelector('[data-promo-sort]');
    const blocks = [...root.querySelectorAll('[data-promo-campaign-block]')];
    const countEl = root.querySelector('[data-promo-count]');
    const countSuffix = root.querySelector('[data-promo-count-suffix]');
    const emptyState = root.querySelector('[data-promo-empty]');
    const resetBtn = root.querySelector('[data-promo-reset]');

    let activeCampaign = 'all';

    const activeBrand = () => brandSelect?.value || 'all';

    function setCampaignUI(campaign) {
        // Fall back to "all" when the campaign has no chip (single-campaign pages).
        const exists = campaignButtons.some((button) => button.dataset.promoCampaignFilter === campaign);
        activeCampaign = exists ? campaign : 'all';

        campaignButtons.forEach((button) => {
            const isActive = button.dataset.promoCampaignFilter === activeCampaign;
            button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            button.classList.toggle('border-litus-ink', isActive);
            button.classList.toggle('bg-litus-ink', isActive);
            button.classList.toggle('text-white', isActive);
            button.classList.toggle('border-litus-line-2', !isActive);
            button.classList.toggle('bg-white', !isActive);
            button.classList.toggle('text-litus-text-2', !isActive);

            const badge = button.querySelector('span');
            if (!badge) return;
            badge.classList.toggle('bg-white/20', isActive);
            badge.classList.toggle('text-white', isActive);
            badge.classList.toggle('bg-litus-paper-3', !isActive);
            badge.classList.toggle('text-litus-text-2', !isActive);
        });
    }

    function hasActiveFilters() {
        return activeCampaign !== 'all' || activeBrand() !== 'all' || (sortSelect?.value && sortSelect.value !== 'saving');
    }

    function sortCards(grid, visibleCards) {
        const sort = sortSelect?.value || 'saving';

        visibleCards.sort((a, b) => {
            const savingA = Number(a.dataset.saving || 0);
            const savingB = Number(b.dataset.saving || 0);
            const priceA = Number(a.dataset.price || 0);
            const priceB = Number(b.dataset.price || 0);
            const sortA = Number(a.dataset.sort || 0);
            const sortB = Number(b.dataset.sort || 0);
            const idA = Number(a.dataset.id || 0);
            const idB = Number(b.dataset.id || 0);

            if (sort === 'price') {
                return priceA - priceB || sortA - sortB || idA - idB;
            }

            if (sort === 'latest') {
                return sortA - sortB || idB - idA;
            }

            return savingB - savingA || sortA - sortB || idA - idB;
        });

        visibleCards.forEach((card) => grid.appendChild(card));
    }

    function syncSliderDots(block, allCardsList, visibleCards) {
        const dotsRoot = block.querySelector('[data-home-card-dots]');
        if (!dotsRoot) return;

        const dots = [...dotsRoot.querySelectorAll('[data-home-card-dot]')];
        dots.forEach((dot, index) => {
            const card = allCardsList[index];
            dot.classList.toggle('hidden', !(card && visibleCards.includes(card)));
        });

        dotsRoot.classList.toggle('hidden', visibleCards.length <= 1);
        dotsRoot.classList.toggle('max-md:flex', visibleCards.length > 1);
    }

    function filter() {
        const brandFilter = activeBrand();
        let total = 0;

        blocks.forEach((block) => {
            const grid = block.querySelector('[data-promo-grid]');
            const allCardsList = [...block.querySelectorAll('[data-promo-card]')];
            const campaignMatch = activeCampaign === 'all' || block.dataset.promoCampaignBlock === activeCampaign;
            const visible = [];

            allCardsList.forEach((card) => {
                const show = campaignMatch && (brandFilter === 'all' || (card.dataset.brand || '') === brandFilter);
                card.classList.toggle('hidden', !show);
                if (show) visible.push(card);
            });

            if (grid) sortCards(grid, visible);
            syncSliderDots(block, allCardsList, visible);

            const blockCount = block.querySelector('[data-promo-block-count]');
            const blockSuffix = block.querySelector('[data-promo-block-count-suffix]');
            if (blockCount) blockCount.textContent = String(visible.length);
            if (blockSuffix) blockSuffix.textContent = visible.length === 1 ? '' : 's';

            block.classList.toggle('hidden', visible.length === 0);
            total += visible.length;
        });

        if (countEl) countEl.textContent = String(total);
        if (countSuffix) countSuffix.textContent = total === 1 ? '' : 's';
        if (emptyState) emptyState.classList.toggle('hidden', total > 0 || blocks.length === 0);
        if (resetBtn) {
            const showReset = hasActiveFilters();
            resetBtn.classList.toggle('hidden', !showReset);
            resetBtn.classList.toggle('inline-flex', showReset);
        }
    }

    function clearFilters() {
        setCampaignUI('all');
        if (brandSelect) brandSelect.value = 'all';
        if (sortSelect) sortSelect.value = 'saving';
        filter();
    }

    campaignButtons.forEach((button) => {
        button.addEventListener('click', () => {
            setCampaignUI(button.dataset.promoCampaignFilter || 'all');
            filter();
        });
    });

    // "See all models" in Campaign of the Month: show only that campaign's block.
    showCampaignLinks.forEach((link) => {
        link.addEventListener('click', () => {
            setCampaignUI(link.dataset.promoShowCampaign || 'all');
            if (brandSelect) brandSelect.value = 'all';
            filter();
        });
    });

    brandSelect?.addEventListener('change', filter);
    sortSelect?.addEventListener('change', filter);
    resetBtn?.addEventListener('click', clearFilters);

    // Deep link from the home page: /promotions?campaign=ID#offers
    const linkedCampaign = new URLSearchParams(window.location.search).get('campaign');
    if (linkedCampaign) setCampaignUI(linkedCampaign);

    filter();
}

function initPromoCampaignSlider() {
    const page = document.querySelector('[data-promotions-page]');
    const slider = page?.querySelector('[data-promo-campaign-slider]');
    if (!page || !slider) return;

    const slides = [...slider.querySelectorAll('[data-promo-campaign-slide]')];
    if (!slides.length) return;

    const dots = [...slider.querySelectorAll('[data-promo-campaign-dot]')];
    const chips = [...page.querySelectorAll('[data-promo-campaign-chip]')];
    const titleEl = page.querySelector('[data-promo-campaign-title]');
    const noteEl = page.querySelector('[data-promo-campaign-note]');
    const savingEl = page.querySelector('[data-promo-campaign-saving]');
    const posterSavingEl = page.querySelector('[data-promo-campaign-poster-saving]');
    const posterSaleEl = page.querySelector('[data-promo-campaign-poster-sale]');
    const nameEl = page.querySelector('[data-promo-campaign-slide-name]');
    const waEl = page.querySelector('[data-promo-campaign-wa]');
    const intervalMs = Number(slider.dataset.interval) || 4000;

    let activeIndex = 0;
    let timer = null;

    // Model chips: a sideways strip showing 3 at a time, with prev/next arrows.
    const chipStrip = page.querySelector('[data-promo-campaign-chips]');
    const chipPrev = page.querySelector('[data-promo-chip-prev]');
    const chipNext = page.querySelector('[data-promo-chip-next]');

    const syncChipArrows = () => {
        if (!chipStrip) return;
        const max = chipStrip.scrollWidth - chipStrip.clientWidth - 2;
        if (chipPrev) chipPrev.disabled = chipStrip.scrollLeft <= 2;
        if (chipNext) chipNext.disabled = chipStrip.scrollLeft >= max;
    };

    // Horizontal only: scrollIntoView would also scroll the page to this section.
    const revealChip = (chip) => {
        if (!chipStrip) return;
        const left = chip.offsetLeft - chipStrip.offsetLeft;
        const right = left + chip.offsetWidth;
        const viewLeft = chipStrip.scrollLeft;
        if (left >= viewLeft && right <= viewLeft + chipStrip.clientWidth) return;
        chipStrip.scrollTo({ left: left < viewLeft ? left : right - chipStrip.clientWidth });
    };

    const pageChips = (direction) => {
        if (!chipStrip) return;
        const gap = parseFloat(getComputedStyle(chipStrip).columnGap) || 0;
        chipStrip.scrollBy({ left: direction * (chipStrip.clientWidth + gap) });
    };

    chipPrev?.addEventListener('click', () => pageChips(-1));
    chipNext?.addEventListener('click', () => pageChips(1));
    chipStrip?.addEventListener('scroll', syncChipArrows, { passive: true });
    window.addEventListener('resize', syncChipArrows);

    const readIndex = (value) => {
        const index = Number(value);
        return Number.isFinite(index) ? index : 0;
    };

    const setActive = (index) => {
        activeIndex = ((index % slides.length) + slides.length) % slides.length;
        const slide = slides[activeIndex];
        const chip = chips[activeIndex];

        slides.forEach((item, i) => {
            const isActive = i === activeIndex;
            item.classList.toggle('opacity-100', isActive);
            item.classList.toggle('opacity-0', !isActive);
            item.classList.toggle('z-[1]', isActive);
            item.classList.toggle('z-0', !isActive);
        });

        dots.forEach((dot, i) => {
            const isActive = i === activeIndex;
            dot.classList.toggle('w-5', isActive);
            dot.classList.toggle('w-1.5', !isActive);
            dot.classList.toggle('bg-white', isActive);
            dot.classList.toggle('bg-white/50', !isActive);
        });

        chips.forEach((item, i) => {
            const isActive = i === activeIndex;
            item.classList.toggle('bg-white', isActive);
            item.classList.toggle('text-litus-ink', isActive);
            item.classList.toggle('bg-white/12', !isActive);
            item.classList.toggle('text-white/88', !isActive);
            item.classList.toggle('hover:bg-white/20', !isActive);
            item.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
        if (chip) revealChip(chip);

        const name = slide.dataset.name || chip?.dataset.name || '';
        const note = slide.dataset.note || chip?.dataset.note || '';
        const discount = slide.dataset.discount || chip?.dataset.discount || '';
        const sale = slide.dataset.sale || chip?.dataset.sale || '';

        if (titleEl && name) titleEl.textContent = name;
        if (nameEl && name) nameEl.textContent = name;
        if (noteEl && note) noteEl.textContent = note;
        if (savingEl && discount) savingEl.textContent = `Save ${discount}`;
        if (posterSavingEl && discount) posterSavingEl.textContent = discount;
        if (posterSaleEl && sale) posterSaleEl.textContent = sale;
        if (waEl && name) {
            waEl.href = `https://wa.me/9607797442?text=${encodeURIComponent(`Hi LITUS, I want to reserve the ${name} campaign offer.`)}`;
        }
    };

    const start = () => {
        stop();
        if (slides.length < 2) return;
        timer = window.setInterval(() => setActive(activeIndex + 1), intervalMs);
    };

    const stop = () => {
        if (timer) {
            window.clearInterval(timer);
            timer = null;
        }
    };

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            setActive(readIndex(dot.dataset.promoCampaignDot));
            start();
        });
    });

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            setActive(readIndex(chip.dataset.promoCampaignChip));
            start();
        });
    });

    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);

    syncChipArrows();

    const featuredName = titleEl?.textContent?.trim() || '';
    const featuredIndex = slides.findIndex((slide) => slide.dataset.name === featuredName);
    setActive(featuredIndex >= 0 ? featuredIndex : 0);
    start();
}

/**
 * Promotions hero: campaign tabs, bike slides with thumbnails + autoplay progress,
 * live countdown, count-up saving, and a cursor tilt/spotlight on the card.
 */
function initPromoHeroSlider() {
    const page = document.querySelector('[data-promotions-page]');
    const hero = page?.querySelector('[data-promo-hero]');
    const card = hero?.querySelector('[data-promo-hero-slider]');
    if (!hero || !card) return;

    const slides = [...card.querySelectorAll('[data-promo-hero-slide]')];
    if (!slides.length) return;

    const $ = (sel) => card.querySelector(sel);
    const thumbs = [...card.querySelectorAll('[data-promo-hero-thumb]')];
    const tabs = [...hero.querySelectorAll('[data-promo-hero-tab]')];
    const stage = $('[data-promo-hero-stage]');
    const tilt = $('[data-promo-hero-tilt]');
    const el = {
        name: $('[data-promo-hero-name]'),
        sale: $('[data-promo-hero-sale]'),
        original: $('[data-promo-hero-original]'),
        saving: $('[data-promo-hero-saving]'),
        percent: $('[data-promo-hero-percent]'),
        campaign: $('[data-promo-hero-campaign]'),
        badge: $('[data-promo-hero-badge]'),
        countdown: $('[data-promo-hero-countdown]'),
        countdownText: $('[data-promo-hero-countdown-text]'),
        link: $('[data-promo-hero-link]'),
        wa: $('[data-promo-hero-wa]'),
    };

    const intervalMs = Number(card.dataset.interval) || 5000;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    let pool = slides.map((_, i) => i);
    let activeIndex = 0;
    let shownSaving = Number(slides[0].dataset.saving) || 0;

    // ---------- Autoplay with a pausable progress bar ----------
    let timer = null;
    let startedAt = 0;
    let remaining = intervalMs;
    let paused = false;

    const progressOf = (index) => thumbs.find((t) => Number(t.dataset.promoHeroThumb) === index)
        ?.querySelector('[data-promo-hero-progress]');

    const runProgress = (ms) => {
        const bar = progressOf(activeIndex);
        if (!bar) return;
        bar.style.transition = `width ${ms}ms linear`;
        bar.style.width = '100%';
    };

    const resetProgress = () => {
        thumbs.forEach((thumb) => {
            const bar = thumb.querySelector('[data-promo-hero-progress]');
            if (!bar) return;
            bar.style.transition = 'none';
            bar.style.width = '0';
        });
    };

    const clearTimer = () => {
        if (timer) window.clearTimeout(timer);
        timer = null;
    };

    const schedule = (ms = intervalMs) => {
        clearTimer();
        if (pool.length < 2 || paused) return;
        remaining = ms;
        startedAt = performance.now();
        // Next frame so the 0-width reset paints before the bar starts growing.
        window.requestAnimationFrame(() => runProgress(ms));
        timer = window.setTimeout(() => {
            const pos = pool.indexOf(activeIndex);
            show(pool[(pos + 1) % pool.length]);
        }, ms);
    };

    const pause = () => {
        if (paused) return;
        paused = true;
        if (!timer) return;
        clearTimer();
        remaining = Math.max(0, remaining - (performance.now() - startedAt));
        const bar = progressOf(activeIndex);
        if (bar) {
            bar.style.width = getComputedStyle(bar).width;
            bar.style.transition = 'none';
        }
    };

    const resume = () => {
        if (!paused) return;
        paused = false;
        schedule(remaining || intervalMs);
    };

    // ---------- Text helpers ----------
    const swapText = (node, text) => {
        if (!node || node.textContent === text) return;
        if (reduceMotion) {
            node.textContent = text;
            return;
        }
        node.classList.add('opacity-0', 'translate-y-1');
        window.setTimeout(() => {
            node.textContent = text;
            node.classList.remove('opacity-0', 'translate-y-1');
        }, 160);
    };

    let countFrame = null;
    const countTo = (target) => {
        if (!el.saving) return;
        const format = (n) => `MVR ${Math.round(n).toLocaleString('en-US')}`;
        window.cancelAnimationFrame(countFrame);
        if (reduceMotion) {
            shownSaving = target;
            el.saving.textContent = format(target);
            return;
        }
        const from = shownSaving;
        const start = performance.now();
        const step = (now) => {
            const t = Math.min(1, (now - start) / 650);
            const eased = 1 - Math.pow(1 - t, 3);
            shownSaving = from + (target - from) * eased;
            el.saving.textContent = format(shownSaving);
            if (t < 1) countFrame = window.requestAnimationFrame(step);
        };
        countFrame = window.requestAnimationFrame(step);
    };

    // ---------- Countdown for the active campaign ----------
    let endsAt = NaN;
    let endsLabel = '';
    const pad = (n) => String(n).padStart(2, '0');
    const renderCountdown = () => {
        if (!el.countdown || !el.countdownText) return;
        el.countdown.classList.toggle('hidden', !Number.isFinite(endsAt) && !endsLabel);
        if (!Number.isFinite(endsAt)) return;

        const diff = endsAt - Date.now();
        if (diff <= 0) {
            el.countdownText.textContent = 'Ending now';
            return;
        }
        const s = Math.floor(diff / 1000);
        const d = Math.floor(s / 86400);
        const h = Math.floor((s % 86400) / 3600);
        const m = Math.floor((s % 3600) / 60);
        el.countdownText.textContent = d > 0
            ? `Ends in ${d}d ${pad(h)}h ${pad(m)}m`
            : `Ends in ${pad(h)}:${pad(m)}:${pad(s % 60)}`;
    };
    window.setInterval(renderCountdown, 1000);

    // Scroll only the thumbnail strip sideways. (scrollIntoView would also scroll
    // the whole page back up to the hero every time the slide auto-advances.)
    const thumbStrip = card.querySelector('[data-promo-hero-thumbs]');
    const revealThumb = (thumb) => {
        if (!thumbStrip) return;
        const left = thumb.offsetLeft - thumbStrip.offsetLeft;
        const right = left + thumb.offsetWidth;
        const viewLeft = thumbStrip.scrollLeft;
        const viewRight = viewLeft + thumbStrip.clientWidth;
        if (left >= viewLeft && right <= viewRight) return;
        thumbStrip.scrollTo({
            left: left < viewLeft ? left : right - thumbStrip.clientWidth,
            behavior: reduceMotion ? 'auto' : 'smooth',
        });
    };

    // ---------- Show a slide ----------
    function show(index) {
        activeIndex = index;
        const slide = slides[index];
        const data = slide.dataset;

        slides.forEach((item, i) => {
            const isActive = i === index;
            item.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            item.classList.toggle('opacity-100', isActive);
            item.classList.toggle('translate-x-0', isActive);
            item.classList.toggle('scale-100', isActive);
            item.classList.toggle('opacity-0', !isActive);
            item.classList.toggle('translate-x-10', !isActive);
            item.classList.toggle('scale-95', !isActive);
            item.classList.toggle('pointer-events-none', !isActive);
        });

        resetProgress();
        thumbs.forEach((thumb) => {
            const i = Number(thumb.dataset.promoHeroThumb);
            const isActive = i === index;
            thumb.classList.toggle('hidden', !pool.includes(i));
            thumb.classList.toggle('border-white/70', isActive);
            thumb.classList.toggle('bg-white/[0.12]', isActive);
            thumb.classList.toggle('border-white/12', !isActive);
            if (isActive) revealThumb(thumb);
        });

        swapText(el.name, data.name || '');
        if (el.sale) el.sale.textContent = data.sale || '';
        if (el.original) el.original.textContent = data.original || '';
        if (el.percent) el.percent.textContent = `−${data.percent || 0}%`;
        if (el.campaign) el.campaign.textContent = data.campaign || '';
        if (el.badge) el.badge.textContent = data.badge || '';
        if (el.link && data.url) el.link.href = data.url;
        if (el.wa && data.wa) el.wa.href = data.wa;
        countTo(Number(data.saving) || 0);

        endsAt = Date.parse(data.endsAt || '');
        endsLabel = data.endsLabel || '';
        renderCountdown();

        schedule();
    }

    // ---------- Campaign tabs ----------
    const setTabUI = (campaignId) => {
        tabs.forEach((tab) => {
            const isActive = tab.dataset.promoHeroTab === campaignId;
            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            tab.tabIndex = isActive ? 0 : -1;
            tab.classList.toggle('bg-white', isActive);
            tab.classList.toggle('text-litus-ink', isActive);
            tab.classList.toggle('shadow-[0_6px_18px_rgba(0,0,0,.25)]', isActive);
            tab.classList.toggle('text-white/75', !isActive);
            tab.classList.toggle('hover:bg-white/10', !isActive);
            tab.classList.toggle('hover:text-white', !isActive);

            const count = tab.querySelector('[data-promo-hero-tab-count]');
            if (!count) return;
            count.classList.toggle('bg-litus-ink/10', isActive);
            count.classList.toggle('text-litus-ink', isActive);
            count.classList.toggle('bg-white/12', !isActive);
            count.classList.toggle('text-white/80', !isActive);
        });
    };

    const selectCampaign = (campaignId) => {
        const ids = slides
            .map((slide, i) => (slide.dataset.campaignId === campaignId ? i : -1))
            .filter((i) => i >= 0);
        if (!ids.length) return;
        pool = ids;
        setTabUI(campaignId);
        show(ids[0]);
    };

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => selectCampaign(tab.dataset.promoHeroTab || ''));
        tab.addEventListener('keydown', (event) => {
            const delta = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
            if (!delta) return;
            event.preventDefault();
            const nextTab = tabs[(i + delta + tabs.length) % tabs.length];
            nextTab.focus();
            selectCampaign(nextTab.dataset.promoHeroTab || '');
        });
    });

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const index = Number(thumb.dataset.promoHeroThumb);
            if (Number.isFinite(index) && pool.includes(index) && index !== activeIndex) show(index);
        });
    });

    // ---------- Pause on hover / focus; tilt + spotlight follow the cursor ----------
    card.addEventListener('mouseenter', pause);
    card.addEventListener('mouseleave', () => {
        resume();
        if (tilt) tilt.style.transform = '';
    });
    card.addEventListener('focusin', pause);
    card.addEventListener('focusout', (event) => {
        if (!card.contains(event.relatedTarget)) resume();
    });

    if (canHover && !reduceMotion) {
        card.addEventListener('mousemove', (event) => {
            const rect = card.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width;
            const y = (event.clientY - rect.top) / rect.height;
            card.style.setProperty('--mx', `${(x * 100).toFixed(1)}%`);
            card.style.setProperty('--my', `${(y * 100).toFixed(1)}%`);
            if (tilt && stage?.contains(event.target)) {
                tilt.style.transform = `rotateY(${((x - 0.5) * 12).toFixed(2)}deg) rotateX(${((0.5 - y) * 9).toFixed(2)}deg)`;
            } else if (tilt) {
                tilt.style.transform = '';
            }
        });
    }

    // Don't advance while the tab is hidden.
    document.addEventListener('visibilitychange', () => (document.hidden ? pause() : resume()));

    const initialTab = tabs.find((tab) => tab.getAttribute('aria-selected') === 'true');
    selectCampaign(initialTab?.dataset.promoHeroTab || slides[0].dataset.campaignId || '');
}

function initPromotionsPage() {
    initPromotionsFilter();
    initPromoCountdown();
    initPromoHeroSlider();
    initPromoCampaignSlider();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPromotionsPage);
} else {
    initPromotionsPage();
}
