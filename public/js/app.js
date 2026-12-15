const siteHeader = document.querySelector('[data-site-header]');
const menuToggle = document.querySelector('.menu-toggle');
const menuDialog = document.querySelector('#site-menu');
const searchToggles = document.querySelectorAll('[data-search-open]');
const searchDialog = document.querySelector('#site-search');
const searchInput = document.querySelector('#site-search-input');
const admissionsDrawer = document.querySelector('#admissions-drawer');

/* 1. Sticky Main Header Elevation Shadow on Scroll (No Layout Shift / No Shake) */
if (siteHeader) {
    let isCondensed = false;
    const syncHeaderState = () => {
        const shouldCondense = window.scrollY > 90;
        if (shouldCondense !== isCondensed) {
            isCondensed = shouldCondense;
            siteHeader.classList.toggle('is-condensed', isCondensed);
        }
    };

    syncHeaderState();
    window.addEventListener('scroll', syncHeaderState, { passive: true });
}

/* 2. RGU-Style Floating Centered Mega-Menu Panels (Hover + Click + Escape + Outside Click) */
const rguMegaItems = Array.from(document.querySelectorAll('[data-rgu-mega-item]'));
let megaCloseTimer = null;

const closeAllMegaMenus = (exceptItem = null) => {
    window.clearTimeout(megaCloseTimer);
    rguMegaItems.forEach((item) => {
        if (item === exceptItem) {
            return;
        }
        const trigger = item.querySelector('[data-rgu-mega-trigger]');
        const panel = item.querySelector('[data-rgu-mega-panel]');

        trigger?.setAttribute('aria-expanded', 'false');
        if (panel) {
            panel.hidden = true;
        }
    });
};

const openMegaMenu = (item) => {
    const trigger = item.querySelector('[data-rgu-mega-trigger]');
    const panel = item.querySelector('[data-rgu-mega-panel]');
    if (!trigger || !panel) {
        return;
    }

    closeAllMegaMenus(item);
    trigger.setAttribute('aria-expanded', 'true');
    panel.hidden = false;
};

rguMegaItems.forEach((item) => {
    const trigger = item.querySelector('[data-rgu-mega-trigger]');
    const panel = item.querySelector('[data-rgu-mega-panel]');
    const closeBtn = item.querySelector('[data-rgu-mega-close]');

    if (!trigger || !panel) {
        return;
    }

    item.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'mouse' || event.pointerType === 'pen') {
            window.clearTimeout(megaCloseTimer);
            openMegaMenu(item);
        }
    });

    item.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'mouse' || event.pointerType === 'pen') {
            window.clearTimeout(megaCloseTimer);
            megaCloseTimer = window.setTimeout(() => {
                trigger.setAttribute('aria-expanded', 'false');
                panel.hidden = true;
            }, 140);
        }
    });

    trigger.addEventListener('click', (event) => {
        if (trigger.tagName === 'A') {
            return;
        }
        event.stopPropagation();
        const isOpen = trigger.getAttribute('aria-expanded') === 'true';
        if (isOpen) {
            closeAllMegaMenus();
        } else {
            openMegaMenu(item);
        }
    });

    closeBtn?.addEventListener('click', (event) => {
        event.stopPropagation();
        closeAllMegaMenus();
        trigger.focus();
    });
});

document.addEventListener('click', (event) => {
    if (!event.target.closest('[data-rgu-mega-item]')) {
        closeAllMegaMenus();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeAllMegaMenus();
    }
});

/* 3. Responsive Scroll Regions for Imported Data Tables */
document.querySelectorAll('.source-content table').forEach((table, index) => {
    let scrollRegion = table.parentElement;

    if (!scrollRegion || getComputedStyle(scrollRegion).overflowX !== 'auto' || scrollRegion.children.length !== 1) {
        scrollRegion = document.createElement('div');
        table.before(scrollRegion);
        scrollRegion.append(table);
    }

    scrollRegion.classList.add('table-scroll');
    scrollRegion.setAttribute('tabindex', '0');
    scrollRegion.setAttribute('role', 'region');

    if (!scrollRegion.hasAttribute('aria-label')) {
        const caption = table.querySelector('caption');
        const label = caption?.textContent.trim()
            || `Data table ${index + 1}. Scroll horizontally to view all columns.`;

        scrollRegion.setAttribute('aria-label', label);
    }
});

/* 4. Mobile Menu Drawer */
if (menuToggle instanceof HTMLButtonElement && menuDialog instanceof HTMLDialogElement) {
    const navigation = menuDialog.querySelector('#primary-navigation');
    const closeMenu = () => {
        if (menuDialog.open) {
            menuDialog.close();
        }
    };

    menuToggle.addEventListener('click', () => {
        closeAllMegaMenus();
        if (!menuDialog.open) {
            menuDialog.showModal();
            menuToggle.setAttribute('aria-expanded', 'true');
            document.body.classList.add('has-site-menu');
        }
    });

    menuDialog.querySelectorAll('[data-menu-close]').forEach((button) => {
        button.addEventListener('click', closeMenu);
    });

    menuDialog.addEventListener('click', (event) => {
        if (event.target === menuDialog || event.target.closest('a')) {
            closeMenu();
        }
    });

    menuDialog.addEventListener('close', () => {
        menuToggle.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('has-site-menu');
        menuDialog.querySelectorAll('details[open]').forEach((group) => group.removeAttribute('open'));

        if (!admissionsDrawer?.open) {
            menuToggle.focus();
        }
    });

    menuDialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeMenu();
    });

    navigation?.querySelectorAll('details').forEach((group) => {
        group.addEventListener('toggle', () => {
            if (group.open) {
                navigation.querySelectorAll('details[open]').forEach((openGroup) => {
                    if (openGroup !== group) {
                        openGroup.removeAttribute('open');
                    }
                });
            }
        });
    });
}

/* 5. Global Search Modal & Hero Search Bar Integration */
let openSearchWithQuery = null;

if (searchDialog instanceof HTMLDialogElement && searchInput instanceof HTMLInputElement) {
    const searchItems = Array.from(searchDialog.querySelectorAll('[data-search-item]'));
    const searchStatus = searchDialog.querySelector('[data-search-status]');
    const emptyState = searchDialog.querySelector('[data-search-empty]');
    const defaultResultLimit = 8;
    const queryResultLimit = 16;
    let activeCategory = '';
    let searchTriggerToFocus = null;

    const updateSearchResults = () => {
        const query = searchInput.value.trim().toLocaleLowerCase();
        const matches = searchItems.filter((item) => {
            const category = (item.dataset.searchCategory || '').toLocaleLowerCase();
            const matchesCategory = !activeCategory || category === activeCategory;
            const matchesQuery = !query || item.textContent.toLocaleLowerCase().includes(query);

            return matchesCategory && matchesQuery;
        });

        const resultLimit = query || activeCategory ? queryResultLimit : defaultResultLimit;
        const visibleMatches = new Set(matches.slice(0, resultLimit));

        searchItems.forEach((item) => {
            item.hidden = !visibleMatches.has(item);
        });

        if (searchStatus) {
            if (query || activeCategory) {
                const suffix = activeCategory ? ` in ${activeCategory}` : '';
                searchStatus.textContent = `${matches.length} ${matches.length === 1 ? 'result' : 'results'}${suffix}${matches.length > resultLimit ? ` · showing ${resultLimit}` : ''}`;
            } else {
                searchStatus.textContent = 'Popular pages';
            }
        }

        if (emptyState) {
            emptyState.hidden = matches.length > 0;
        }
    };

    const closeSearch = () => {
        if (searchDialog.open) {
            searchDialog.close();
        }
    };

    openSearchWithQuery = (initialQuery = '', initialCategory = '', trigger = null) => {
        closeAllMegaMenus();
        searchTriggerToFocus = trigger;
        activeCategory = initialCategory.trim().toLocaleLowerCase();
        searchInput.value = initialQuery;
        updateSearchResults();

        if (!searchDialog.open) {
            searchDialog.showModal();
            document.body.classList.add('has-site-search');
        }

        window.requestAnimationFrame(() => searchInput.focus());
    };

    updateSearchResults();

    searchToggles.forEach((toggle) => {
        toggle.addEventListener('click', () => openSearchWithQuery('', '', toggle));
    });

    searchInput.addEventListener('input', () => {
        if (!searchInput.value.trim()) {
            activeCategory = '';
        }
        updateSearchResults();
    });

    searchDialog.querySelectorAll('[data-search-close]').forEach((button) => {
        button.addEventListener('click', closeSearch);
    });

    searchDialog.addEventListener('click', (event) => {
        if (event.target === searchDialog || event.target.closest('[data-search-item]')) {
            closeSearch();
        }
    });

    searchDialog.addEventListener('close', () => {
        document.body.classList.remove('has-site-search');
        activeCategory = '';

        if (!menuDialog?.open && !admissionsDrawer?.open) {
            searchTriggerToFocus?.focus();
        }
    });

    searchDialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeSearch();
    });
}

const heroSearchForm = document.querySelector('[data-hero-search]');

if (heroSearchForm instanceof HTMLFormElement && openSearchWithQuery) {
    heroSearchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const queryField = heroSearchForm.querySelector('#hero-search-query');
        const categoryField = heroSearchForm.querySelector('#hero-search-category');
        openSearchWithQuery(
            queryField instanceof HTMLInputElement ? queryField.value : '',
            categoryField instanceof HTMLSelectElement ? categoryField.value : '',
            heroSearchForm.querySelector('button[type="submit"]'),
        );
    });
}

/* 6. Split Admissions Enquiry Modal */
if (admissionsDrawer instanceof HTMLDialogElement) {
    let returnFocusTo = null;
    const releaseAdmissionsDrawer = () => {
        document.body.classList.remove('has-admissions-drawer');
        returnFocusTo?.focus();
        returnFocusTo = null;
    };

    document.querySelectorAll('[data-admissions-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            closeAllMegaMenus();
            returnFocusTo = menuDialog?.open && menuDialog.contains(trigger) ? menuToggle : trigger;

            if (menuDialog?.open) {
                menuDialog.close();
            }

            if (searchDialog?.open) {
                searchDialog.close();
            }

            const npfFrame = admissionsDrawer.querySelector('iframe[data-npf-src]');
            if (npfFrame instanceof HTMLIFrameElement && npfFrame.getAttribute('src') === 'about:blank') {
                npfFrame.src = npfFrame.dataset.npfSrc || 'about:blank';
            }

            document.body.classList.add('has-admissions-drawer');
            admissionsDrawer.showModal();
        });
    });

    admissionsDrawer.querySelectorAll('[data-admissions-close]').forEach((button) => {
        button.addEventListener('click', () => admissionsDrawer.close());
    });

    admissionsDrawer.addEventListener('click', (event) => {
        if (event.target === admissionsDrawer) {
            admissionsDrawer.close();
        }
    });

    admissionsDrawer.addEventListener('cancel', (event) => {
        event.preventDefault();
        admissionsDrawer.close();
    });

    admissionsDrawer.addEventListener('close', releaseAdmissionsDrawer);
}

/* Escape key global handler */
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    closeAllMegaMenus();

    const openDialog = [admissionsDrawer, searchDialog, menuDialog]
        .find((dialog) => dialog instanceof HTMLDialogElement && dialog.open);

    if (openDialog) {
        event.preventDefault();
        openDialog.close();
    }
});

/* 7. Hero Crossfade Slider (Autoplay Every 2 Seconds + Proper SVG Pause/Play) */
const pharmacySlider = document.querySelector('[data-pharmacy-slider]');

if (pharmacySlider) {
    const slides = Array.from(pharmacySlider.querySelectorAll('[data-slide]'));
    const indicators = Array.from(pharmacySlider.querySelectorAll('[data-slide-to]'));
    const previousButton = pharmacySlider.querySelector('[data-slide-prev]');
    const nextButton = pharmacySlider.querySelector('[data-slide-next]');
    const pauseButton = pharmacySlider.querySelector('[data-slide-toggle]');
    const pauseIcon = pauseButton?.querySelector('[data-icon-pause]');
    const playIcon = pauseButton?.querySelector('[data-icon-play]');
    const slideCount = pharmacySlider.querySelector('[data-slide-count]');
    const captionDisplay = pharmacySlider.querySelector('[data-slide-caption-display]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeIndex = 0;
    let timer = null;
    let userPaused = reducedMotion.matches;
    let interactionPaused = false;

    const syncPauseButton = () => {
        if (!pauseButton) {
            return;
        }
        pauseButton.setAttribute('aria-pressed', String(userPaused));
        pauseButton.setAttribute('aria-label', userPaused ? 'Resume slideshow' : 'Pause slideshow');
        pauseButton.classList.toggle('is-paused', userPaused);
        if (pauseIcon instanceof SVGElement) {
            if (userPaused) {
                pauseIcon.setAttribute('hidden', '');
            } else {
                pauseIcon.removeAttribute('hidden');
            }
        }
        if (playIcon instanceof SVGElement) {
            if (userPaused) {
                playIcon.removeAttribute('hidden');
            } else {
                playIcon.setAttribute('hidden', '');
            }
        }
    };

    const syncAutoplay = () => {
        window.clearInterval(timer);

        if (userPaused || reducedMotion.matches || interactionPaused || document.hidden || slides.length < 2) {
            return;
        }

        timer = window.setInterval(() => setActiveSlide(activeIndex + 1), 2000);
    };

    const setActiveSlide = (index) => {
        activeIndex = (index + slides.length) % slides.length;
        const activeSlide = slides[activeIndex];

        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === activeIndex;
            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-hidden', String(!isActive));
            slide.inert = !isActive;
        });

        indicators.forEach((indicator, indicatorIndex) => {
            if (indicatorIndex === activeIndex) {
                indicator.setAttribute('aria-current', 'true');
            } else {
                indicator.removeAttribute('aria-current');
            }
        });

        if (slideCount) {
            slideCount.innerHTML = `${String(activeIndex + 1).padStart(2, '0')} <span>/ ${String(slides.length).padStart(2, '0')}</span>`;
        }

        if (captionDisplay && activeSlide?.dataset.slideCaption) {
            captionDisplay.textContent = activeSlide.dataset.slideCaption;
        }

        syncAutoplay();
    };

    previousButton?.addEventListener('click', () => setActiveSlide(activeIndex - 1));
    nextButton?.addEventListener('click', () => setActiveSlide(activeIndex + 1));

    indicators.forEach((indicator) => {
        indicator.addEventListener('click', () => setActiveSlide(Number(indicator.dataset.slideTo)));
    });

    pauseButton?.addEventListener('click', () => {
        if (reducedMotion.matches) {
            return;
        }

        userPaused = !userPaused;
        syncPauseButton();
        syncAutoplay();
    });

    document.addEventListener('visibilitychange', syncAutoplay);

    pharmacySlider.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            setActiveSlide(activeIndex - 1);
        } else if (event.key === 'ArrowRight') {
            setActiveSlide(activeIndex + 1);
        }
    });

    syncPauseButton();
    setActiveSlide(0);
}

/* 8. Horizontal Expandable Department Accordion (Hover + Click + Keyboard) */
document.querySelectorAll('[data-school-accordion]').forEach((schoolAccordion) => {
    const pillars = Array.from(schoolAccordion.querySelectorAll('[data-pillar]'));

    const activatePillar = (target) => {
        if (target.classList.contains('is-active')) {
            return;
        }

        pillars.forEach((pillar) => {
            const isActive = pillar === target;
            pillar.classList.toggle('is-active', isActive);
            pillar.setAttribute('aria-expanded', String(isActive));
        });
    };

    pillars.forEach((pillar) => {
        pillar.addEventListener('pointerenter', (event) => {
            if (event.pointerType === 'mouse' || event.pointerType === 'pen') {
                activatePillar(pillar);
            }
        });

        pillar.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                return;
            }
            activatePillar(pillar);
        });

        pillar.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                activatePillar(pillar);
            }
        });
    });
});

/* 9. Life at Rathinam Segmented Tab Switcher */
const lifeTabsContainer = document.querySelector('[data-life-tabs]');

if (lifeTabsContainer) {
    const tabs = Array.from(lifeTabsContainer.querySelectorAll('[data-life-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-life-panel]'));

    const activateTab = (tabName) => {
        tabs.forEach((tab) => {
            const isSelected = tab.dataset.lifeTab === tabName;
            tab.classList.toggle('is-active', isSelected);
            tab.setAttribute('aria-selected', String(isSelected));
        });

        panels.forEach((panel) => {
            const isSelected = panel.dataset.lifePanel === tabName;
            panel.classList.toggle('is-active', isSelected);
            panel.hidden = !isSelected;
        });
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            if (tab.dataset.lifeTab) {
                activateTab(tab.dataset.lifeTab);
            }
        });
    });
}

/* 10. Filterable Directory Tables (Faculty Roster & FDP Register) */
document.querySelectorAll('[data-faculty-table-directory], [data-sortable-table]').forEach((container) => {
    const filterButtons = Array.from(container.querySelectorAll('[data-table-filter]'));
    const searchField = container.querySelector('[data-table-search]');
    const rows = Array.from(container.querySelectorAll('[data-table-row]'));
    const statusEl = container.querySelector('[data-table-status]');
    const emptyEl = container.querySelector('[data-table-empty]');
    const isFaculty = container.hasAttribute('data-faculty-table-directory');
    const unitLabel = container.dataset.unitLabel || (isFaculty ? 'faculty members' : 'records');

    let activeFilter = 'all';

    const applyFilter = () => {
        const query = searchField instanceof HTMLInputElement
            ? searchField.value.trim().toLocaleLowerCase()
            : '';

        let visibleCount = 0;

        rows.forEach((row) => {
            const filterVal = (row.dataset.filterValue || '').toLocaleLowerCase();
            const haystack = (row.dataset.search || '').toLocaleLowerCase();
            const matchesFilter = activeFilter === 'all' || filterVal === activeFilter;
            const matchesQuery = !query || haystack.includes(query);
            const isVisible = matchesFilter && matchesQuery;

            row.hidden = !isVisible;
            if (isVisible) {
                visibleCount++;
                const snoCell = row.querySelector('[data-table-sno]');
                if (snoCell) {
                    snoCell.textContent = String(visibleCount);
                }
            }
        });

        if (statusEl) {
            statusEl.textContent = visibleCount === rows.length
                ? `Showing all ${rows.length} ${unitLabel}`
                : `Showing ${visibleCount} of ${rows.length} ${unitLabel}`;
        }

        if (emptyEl) {
            emptyEl.hidden = visibleCount > 0;
        }
    };

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeFilter = (button.dataset.tableFilter || 'all').toLocaleLowerCase();

            filterButtons.forEach((btn) => {
                const isActive = btn === button;
                btn.classList.toggle('is-active', isActive);
                btn.setAttribute('aria-pressed', String(isActive));
            });

            applyFilter();
        });
    });

    searchField?.addEventListener('input', applyFilter);

    applyFilter();
});

/* 11. Active Underline Sync for Inner Page Section Sub-Nav */
document.querySelectorAll('[data-section-nav]').forEach((nav) => {
    const links = Array.from(nav.querySelectorAll('a[href^="#"]'));

    links.forEach((link) => {
        link.addEventListener('click', () => {
            links.forEach((item) => item.classList.toggle('is-active', item === link));
        });
    });
});

/* 12. Photo Lightbox Modal (For Posters & View Image Attachments) */
const imageLightbox = document.querySelector('#image-lightbox');

if (imageLightbox instanceof HTMLDialogElement) {
    const lightboxImg = imageLightbox.querySelector('[data-lightbox-img]');
    const lightboxTitle = imageLightbox.querySelector('[data-lightbox-title-el]');
    const prevBtn = imageLightbox.querySelector('[data-lightbox-prev]');
    const nextBtn = imageLightbox.querySelector('[data-lightbox-next]');
    let galleryItems = [];
    let currentIndex = 0;
    let triggerToFocus = null;

    const showLightboxItem = (index) => {
        if (!galleryItems.length) {
            return;
        }

        currentIndex = (index + galleryItems.length) % galleryItems.length;
        const item = galleryItems[currentIndex];

        if (lightboxImg instanceof HTMLImageElement) {
            lightboxImg.src = item.src;
            lightboxImg.alt = item.title;
        }

        if (lightboxTitle) {
            lightboxTitle.textContent = galleryItems.length > 1
                ? `${item.title} (${currentIndex + 1} / ${galleryItems.length})`
                : item.title;
        }

        const hasMultiple = galleryItems.length > 1;
        if (prevBtn) {
            prevBtn.hidden = !hasMultiple;
        }
        if (nextBtn) {
            nextBtn.hidden = !hasMultiple;
        }
    };

    const openLightbox = (items, startIndex, trigger) => {
        galleryItems = items;
        triggerToFocus = trigger;
        showLightboxItem(startIndex);
        document.body.classList.add('has-image-lightbox');

        if (!imageLightbox.open) {
            imageLightbox.showModal();
        }
    };

    const closeLightbox = () => {
        if (imageLightbox.open) {
            imageLightbox.close();
        }
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-lightbox-trigger], .roster-table a[href$=".jpeg"], .roster-table a[href$=".jpg"], .roster-table a[href$=".png"], .roster-table a[href$=".webp"]');

        if (!(trigger instanceof HTMLAnchorElement)) {
            return;
        }

        event.preventDefault();
        const src = trigger.dataset.lightboxSrc || trigger.getAttribute('href') || '';
        const title = trigger.dataset.lightboxTitle || trigger.closest('tr')?.querySelector('strong')?.textContent?.trim() || 'Photo Preview';
        const group = trigger.dataset.lightboxGroup;

        if (group) {
            const seen = new Set();
            const groupItems = [];

            document.querySelectorAll(`[data-lightbox-group="${group}"]`).forEach((el) => {
                if (!(el instanceof HTMLElement)) {
                    return;
                }
                const row = el.closest('[data-table-row]');
                if (row instanceof HTMLElement && row.hidden) {
                    return;
                }
                const itemSrc = el.dataset.lightboxSrc || el.getAttribute('href') || '';
                if (!itemSrc || seen.has(itemSrc)) {
                    return;
                }
                seen.add(itemSrc);
                groupItems.push({
                    src: itemSrc,
                    title: el.dataset.lightboxTitle || 'Photo Preview',
                });
            });

            const startIdx = Math.max(0, groupItems.findIndex((i) => i.src === src));
            openLightbox(groupItems, startIdx, trigger);
        } else {
            openLightbox([{ src, title }], 0, trigger);
        }
    });

    imageLightbox.querySelectorAll('[data-lightbox-close]').forEach((btn) => {
        btn.addEventListener('click', closeLightbox);
    });

    prevBtn?.addEventListener('click', () => showLightboxItem(currentIndex - 1));
    nextBtn?.addEventListener('click', () => showLightboxItem(currentIndex + 1));

    imageLightbox.addEventListener('click', (event) => {
        if (event.target === imageLightbox) {
            closeLightbox();
        }
    });

    imageLightbox.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' && galleryItems.length > 1) {
            showLightboxItem(currentIndex - 1);
        } else if (event.key === 'ArrowRight' && galleryItems.length > 1) {
            showLightboxItem(currentIndex + 1);
        }
    });

    imageLightbox.addEventListener('close', () => {
        document.body.classList.remove('has-image-lightbox');
        triggerToFocus?.focus();
        triggerToFocus = null;
    });
}

/* 13. Smooth Scroll-Reveal Animations Across Sections & Cards */
(() => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || typeof IntersectionObserver === 'undefined') {
        return;
    }

    const revealGroups = [
        '.section-bar',
        '.glance__intro',
        '.about-overview__copy',
        '.rgu-glance-card',
        '.leader-card',
        '.dept-bridge-card',
        '.contact-details',
        '.contact-map',
        '.contact-form-aside',
        '.contact-form-card',
        '.admissions-cta__content',
        '.university-banner',
        '.roster-table-wrap',
        '.help-card',
        '.accreditation-card',
        '.metric-item',
        '.bento-tile',
        '.bento-grid__cta',
        '.placement-board',
        '.placement-stat-card',
        '.achiever-card',
        '.impact__label',
        '.impact-stat-card',
        '.research-mini-card',
        '.study-area-card',
        '.career-prospect-item',
        '.thrust-card',
        '.other-dept-card',
        '.approval-card',
        '.about-pillar-card',
        '.research-portal-card',
        '.topper-card',
        '.information-card',
        '.contact-office-card',
        '.faq-entry',
    ];

    const targets = Array.from(document.querySelectorAll(revealGroups.join(', ')));
    if (!targets.length) {
        return;
    }

    document.body.classList.add('js-animate');

    const parentOffsets = new WeakMap();
    targets.forEach((el) => {
        el.setAttribute('data-reveal', '');
        const parent = el.parentElement;
        if (parent) {
            const index = parentOffsets.get(parent) || 0;
            parentOffsets.set(parent, index + 1);
            const delayMs = Math.min(index * 60, 360);
            el.style.setProperty('--reveal-delay', `${delayMs}ms`);
        }
    });

    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.08,
            rootMargin: '0px 0px -40px 0px',
        },
    );

    targets.forEach((el) => revealObserver.observe(el));
})();

/* 14. Prevent Page Reload When Clicking Logo or Home Link While Already on Home */
(() => {
    const normalizePath = (pathname) => pathname.replace(/\/+$/, '') || '/';
    const homeLinks = document.querySelectorAll('.brand, .site-footer__brand, .navigation-home');

    homeLinks.forEach((link) => {
        if (!(link instanceof HTMLAnchorElement)) {
            return;
        }

        link.addEventListener('click', (event) => {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
                return;
            }

            let isCurrentHome = link.getAttribute('aria-current') === 'page';

            if (!isCurrentHome) {
                try {
                    const targetUrl = new URL(link.href, window.location.origin);
                    isCurrentHome = targetUrl.origin === window.location.origin
                        && normalizePath(targetUrl.pathname) === normalizePath(window.location.pathname)
                        && !targetUrl.search;
                } catch {
                    isCurrentHome = false;
                }
            }

            if (!isCurrentHome) {
                return;
            }

            event.preventDefault();
            closeAllMegaMenus();

            if (menuDialog instanceof HTMLDialogElement && menuDialog.open) {
                menuDialog.close();
            }

            if (window.location.hash) {
                window.history.replaceState(null, '', window.location.pathname + window.location.search);
            }

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });
    });
})();

/* 15. Client-Side Inline Form Validation for Contact & Alumni Forms */
(() => {
    const forms = document.querySelectorAll('form[data-validate-form]');
    if (!forms.length) {
        return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const nameRegex = /^[A-Za-z\s.'-]+$/;
    const phoneAllowedRegex = /^[0-9+\-\s()]+$/;
    const enrollmentRegex = /^[A-Za-z0-9\/\-_\s]+$/;

    const getFieldError = (control) => {
        const value = control.value.trim();
        const isRequired = control.hasAttribute('required');
        const minLength = Number(control.getAttribute('minlength') || 0);
        const maxLength = Number(control.getAttribute('maxlength') || 0);
        const type = control.dataset.validateType || control.type;

        if (!value) {
            return isRequired ? 'This field is required.' : '';
        }

        if (minLength > 0 && value.length < minLength) {
            return `Please enter at least ${minLength} characters.`;
        }

        if (maxLength > 0 && value.length > maxLength) {
            return `Please keep this within ${maxLength} characters.`;
        }

        if (type === 'name' && !nameRegex.test(value)) {
            return 'Please enter a valid name using letters, spaces, dots, or hyphens only.';
        }

        if (type === 'email' && !emailRegex.test(value)) {
            return 'Please enter a valid email address (e.g., name@example.com).';
        }

        if (type === 'phone') {
            const digits = value.replace(/\D/g, '');
            if (!phoneAllowedRegex.test(value) || digits.length < 10 || digits.length > 15) {
                return 'Please enter a valid phone/mobile number with 10 to 15 digits.';
            }
        }

        if (type === 'enrollment' && !enrollmentRegex.test(value)) {
            return 'Enrollment number may only contain letters, numbers, slashes, hyphens, or underscores.';
        }

        if (type === 'year') {
            const yearNum = Number(value);
            if (!/^\d{4}$/.test(value) || yearNum < 2020 || yearNum > 2035) {
                return 'Please enter a valid 4-digit year between 2020 and 2035.';
            }
        }

        return '';
    };

    const setFieldState = (control, errorMessage) => {
        const wrapper = control.closest('.form-field');
        if (!wrapper) {
            return;
        }

        let errorEl = wrapper.querySelector('.form-field__error');

        if (errorMessage) {
            control.classList.add('is-invalid');
            control.classList.remove('is-valid');
            control.setAttribute('aria-invalid', 'true');

            if (!errorEl) {
                errorEl = document.createElement('p');
                errorEl.className = 'form-field__error';
                wrapper.appendChild(errorEl);
            }
            errorEl.textContent = errorMessage;
        } else {
            control.classList.remove('is-invalid');
            control.removeAttribute('aria-invalid');
            if (control.value.trim() !== '') {
                control.classList.add('is-valid');
            } else {
                control.classList.remove('is-valid');
            }
            errorEl?.remove();
        }
    };

    forms.forEach((form) => {
        const controls = Array.from(form.querySelectorAll('input:not([type="hidden"]), textarea'));

        controls.forEach((control) => {
            control.addEventListener('blur', () => {
                control.dataset.touched = 'true';
                setFieldState(control, getFieldError(control));
            });

            control.addEventListener('input', () => {
                if (control.dataset.touched === 'true' || control.classList.contains('is-invalid')) {
                    setFieldState(control, getFieldError(control));
                }
            });
        });

        form.addEventListener('submit', (event) => {
            let firstInvalid = null;

            controls.forEach((control) => {
                control.dataset.touched = 'true';
                const error = getFieldError(control);
                setFieldState(control, error);
                if (error && !firstInvalid) {
                    firstInvalid = control;
                }
            });

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn instanceof HTMLButtonElement) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Sending...';
            }
        });
    });
})();
