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

    const featuredName = titleEl?.textContent?.trim() || '';
    const featuredIndex = slides.findIndex((slide) => slide.dataset.name === featuredName);
    setActive(featuredIndex >= 0 ? featuredIndex : 0);
    start();
}

function initPromoHeroSlider() {
    const page = document.querySelector('[data-promotions-page]');
    const slider = page?.querySelector('[data-promo-hero-slider]');
    if (!page || !slider) return;

    const slides = [...slider.querySelectorAll('[data-promo-hero-slide]')];
    if (!slides.length) return;

    const dots = [...slider.querySelectorAll('[data-promo-hero-dot]')];
    const tabs = [...page.querySelectorAll('[data-promo-hero-tab]')];
    const savingEl = slider.querySelector('[data-promo-hero-saving]');
    const nameEl = slider.querySelector('[data-promo-hero-name]');
    const saleEl = slider.querySelector('[data-promo-hero-sale]');
    const campaignEl = slider.querySelector('[data-promo-hero-campaign]');
    const metaEl = slider.querySelector('[data-promo-hero-meta]');
    const intervalMs = Number(slider.dataset.interval) || 4200;

    // Indexes (into slides) of the campaign currently selected by the tabs.
    let pool = slides.map((_, i) => i);
    let activeIndex = 0;
    let timer = null;

    const show = (index) => {
        activeIndex = index;
        const slide = slides[activeIndex];

        slides.forEach((item, i) => {
            const isActive = i === activeIndex;
            item.classList.toggle('opacity-100', isActive);
            item.classList.toggle('opacity-0', !isActive);
            item.classList.toggle('z-[1]', isActive);
            item.classList.toggle('z-0', !isActive);
        });

        dots.forEach((dot) => {
            const i = Number(dot.dataset.promoHeroDot);
            const isActive = i === activeIndex;
            dot.classList.toggle('hidden', !pool.includes(i));
            dot.classList.toggle('w-5', isActive);
            dot.classList.toggle('w-1.5', !isActive);
            dot.classList.toggle('bg-white', isActive);
            dot.classList.toggle('bg-white/50', !isActive);
        });

        if (savingEl && slide.dataset.discount) savingEl.textContent = slide.dataset.discount;
        if (nameEl && slide.dataset.name) nameEl.textContent = slide.dataset.name;
        if (saleEl && slide.dataset.sale) saleEl.textContent = slide.dataset.sale;
        if (campaignEl && slide.dataset.campaign) campaignEl.textContent = slide.dataset.campaign;
    };

    const next = () => {
        const pos = pool.indexOf(activeIndex);
        show(pool[(pos + 1) % pool.length]);
    };

    const stop = () => {
        if (timer) {
            window.clearInterval(timer);
            timer = null;
        }
    };

    const start = () => {
        stop();
        if (pool.length < 2) return;
        timer = window.setInterval(next, intervalMs);
    };

    const selectCampaign = (campaignId) => {
        const ids = slides
            .map((slide, i) => (slide.dataset.campaignId === campaignId ? i : -1))
            .filter((i) => i >= 0);
        if (!ids.length) return;

        pool = ids;

        tabs.forEach((tab) => {
            const isActive = tab.dataset.promoHeroTab === campaignId;
            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            tab.classList.toggle('border-white', isActive);
            tab.classList.toggle('bg-white', isActive);
            tab.classList.toggle('text-litus-ink', isActive);
            tab.classList.toggle('border-white/25', !isActive);
            tab.classList.toggle('bg-white/10', !isActive);
            tab.classList.toggle('text-white/85', !isActive);
            tab.classList.toggle('hover:bg-white/20', !isActive);

            if (isActive && metaEl) {
                const n = Number(tab.dataset.count) || ids.length;
                metaEl.textContent = `${n} model${n === 1 ? '' : 's'} in this campaign`;
            }
        });

        show(ids[0]);
        start();
    };

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const index = Number(dot.dataset.promoHeroDot);
            if (!Number.isFinite(index) || !pool.includes(index)) return;
            show(index);
            start();
        });
    });

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => selectCampaign(tab.dataset.promoHeroTab || ''));
    });

    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);

    // Start on the tab the server marked active (Campaign of the Month), or play everything.
    const initialTab = tabs.find((tab) => tab.getAttribute('aria-selected') === 'true');
    const initialId = initialTab?.dataset.promoHeroTab || slides[0].dataset.campaignId || '';
    selectCampaign(initialId);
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
