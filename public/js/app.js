/**
 * CodeSommet – Core JavaScript
 * Handles: mobile menu, scroll animations, header scroll behavior, Cal.com
 */

(function () {
    'use strict';

    var csT = window.csT || function (s, v) { if (v) { for (var k in v) { s = String(s).split('{' + k + '}').join(v[k]); } } return s; };
    /* ── Mobile Menu Toggle ───────────────────────────────────────────── */
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('mobile-icon-open');
    const iconClose = document.getElementById('mobile-icon-close');

    var menuHideTimer = null;

    function closeMobileMenu() {
        mobileMenu.classList.remove('is-open');
        document.body.style.overflow = '';
        menuToggle.setAttribute('aria-expanded', 'false');
        if (iconOpen) iconOpen.classList.remove('hidden');
        if (iconClose) iconClose.classList.add('hidden');
        // Let the close transition (panel slide/fade) finish before
        // display:none, so it doesn't just vanish.
        clearTimeout(menuHideTimer);
        menuHideTimer = setTimeout(function () {
            mobileMenu.classList.add('hidden');
        }, 340);
    }

    function openMobileMenu() {
        clearTimeout(menuHideTimer);
        mobileMenu.classList.remove('hidden');
        // .is-open one frame later so the transition runs from the
        // closed state instead of snapping.
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                mobileMenu.classList.add('is-open');
            });
        });
        document.body.style.overflow = 'hidden';
        menuToggle.setAttribute('aria-expanded', 'true');
        if (iconOpen) iconOpen.classList.add('hidden');
        if (iconClose) iconClose.classList.remove('hidden');
    }

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function () {
            var isOpen = mobileMenu.classList.contains('is-open');
            isOpen ? closeMobileMenu() : openMobileMenu();
        });

        // Close menu on link click
        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMobileMenu);
        });

        // Close on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                closeMobileMenu();
            }
        });

        // Close when clicking outside the panel
        mobileMenu.addEventListener('click', function (e) {
            if (e.target === mobileMenu) closeMobileMenu();
        });
    }

    /* ── Header scroll behavior ───────────────────────────────────────── */
    const desktopHeader = document.querySelector('header.hidden.lg\\:block');
    const mobileHeader = document.querySelector('header.lg\\:hidden');
    let lastScrollY = 0;

    function handleHeaderScroll() {
        const scrollY = window.scrollY;
        const scrollingDown = scrollY > lastScrollY && scrollY > 80;

        if (desktopHeader) {
            if (scrollingDown) {
                desktopHeader.style.transform = 'translateY(-100%)';
            } else {
                desktopHeader.style.transform = 'translateY(0)';
            }
        }

        lastScrollY = scrollY;
    }

    window.addEventListener('scroll', handleHeaderScroll, { passive: true });

    /* ── Hero image fade-in on page load ───────────────────────────────── */
    (function initHeroImageReveal() {
        // Target the desktop hero image container in the first section
        var hero = document.querySelector('section');
        if (!hero) return;
        // Pattern: hidden lg:flex container with an img inside the hero grid
        var imgContainers = hero.querySelectorAll('[class*="hidden"][class*="lg:flex"] img, [class*="hidden"][class*="lg:block"] img');
        imgContainers.forEach(function (img) {
            // Find the wrapper div (the one with h-[...] and hidden lg:flex)
            var wrapper = img.closest('[class*="hidden"][class*="lg:flex"], [class*="hidden"][class*="lg:block"]');
            if (wrapper && !wrapper.classList.contains('hero-img-reveal')) {
                wrapper.classList.add('hero-img-reveal');
            }
        });
    })();

    /* ── Scroll-driven entrance animations ─────────────────────────────── */
    /*
     * Auto-detects layout patterns across ALL pages and applies animations:
     *   • Section headings (h2/h3 blocks)  → fade up
     *   • Two-column layouts (text+image)  → text from left, image from right
     *   • Card grids                       → staggered fade up
     *   • CTA / standalone blocks          → fade up
     * Skips: hero, marquees, already-animated, continuously-animated elements
     */
    function initScrollAnimations() {
        var animated = [];
        var pending = [];

        // Is element inside a continuously animated container (marquee, logo scroll)?
        function isMarquee(el) {
            var p = el.parentElement;
            while (p && p !== document.body) {
                var s = window.getComputedStyle(p);
                if ((s.animationName || '') !== 'none' && s.animationIterationCount === 'infinite') return true;
                if (p.classList && p.classList.contains('logo-scroll-container')) return true;
                p = p.parentElement;
            }
            return false;
        }

        // Tag element for scroll animation. The classList/attribute writes are
        // DEFERRED to a single batch after the whole scan, so the geometry
        // reads below (offsetHeight, getBoundingClientRect) never hit an
        // invalidated layout — this scan used to be the page's main source
        // of forced reflows.
        function tag(el, cls, delay) {
            if (el._stag || isMarquee(el)) return;
            el._stag = true;
            el._stagCls = cls;
            pending.push([el, cls, delay]);
            animated.push(el);
        }

        // Deferred-write equivalent of el.closest('.scroll-fade') /
        // ('.scroll-fade-left'): matches classes already in the HTML AND
        // tags queued this run but not yet written to the DOM.
        function insideFade(el) {
            var p = el;
            while (p) {
                if (p._stagCls === 'scroll-fade' || p._stagCls === 'scroll-fade-left') return true;
                if (p.classList && (p.classList.contains('scroll-fade') || p.classList.contains('scroll-fade-left'))) return true;
                p = p.parentElement;
            }
            return false;
        }

        // Hero boundary — skip first section
        var heroBottom = 0;
        var hero = document.querySelector('section');
        if (hero) heroBottom = hero.getBoundingClientRect().bottom + window.scrollY;

        function belowHero(el) {
            return (el.getBoundingClientRect().top + window.scrollY) > (heroBottom - 50);
        }

        // ── 1. Section headings ─────────────────────────────────────────────
        document.querySelectorAll('section').forEach(function (sec) {
            if (!belowHero(sec)) return;
            // Centered headings
            sec.querySelectorAll('.text-center').forEach(function (el) {
                if (el.querySelector('h2, h3, .hd-2, .hd-3') && el.children.length < 8 && !el._stag) {
                    tag(el, 'scroll-fade');
                }
            });
            // Left-aligned headings inside space-y containers
            var directHeadings = sec.querySelectorAll(':scope > div > div > h2, :scope > div > h2');
            directHeadings.forEach(function (h) {
                var wrap = h.parentElement;
                if (wrap && !wrap._stag && !wrap.classList.contains('text-center') && belowHero(wrap)) {
                    // Don't tag if parent is already a two-col child (handled later)
                    var gridParent = wrap.parentElement;
                    if (gridParent && gridParent.className && gridParent.className.indexOf('grid-cols') !== -1) return;
                    tag(wrap, 'scroll-fade');
                }
            });
        });

        // ── 2. Two-column layouts: directional fades ────────────────────────
        document.querySelectorAll('[class*="grid-cols-2"], [class*="grid-cols-[1"]').forEach(function (grid) {
            if (!belowHero(grid)) return;
            var kids = [];
            for (var k = 0; k < grid.children.length; k++) {
                if (grid.children[k].offsetHeight > 30) kids.push(grid.children[k]);
            }
            if (kids.length !== 2) return;
            // Skip if this looks like a card grid (both children are cards in a list)
            if (grid.closest('[class*="grid-cols-3"]') || grid.closest('[class*="grid-cols-4"]')) return;

            var a = kids[0], b = kids[1];
            var aImg = a.querySelector('img, video, canvas, [class*="h-["]');
            var bImg = b.querySelector('img, video, canvas, [class*="h-["]');
            var aText = a.querySelector('h1, h2, h3, .hd-2, .hd-3');
            var bText = b.querySelector('h1, h2, h3, .hd-2, .hd-3');

            if (aText && bImg) {
                tag(a, 'scroll-fade-left');
                tag(b, 'scroll-fade-right');
            } else if (aImg && bText) {
                tag(a, 'scroll-fade-left');
                tag(b, 'scroll-fade-right');
            } else {
                // Both similar content — staggered fade up
                tag(a, 'scroll-fade', '1');
                tag(b, 'scroll-fade', '2');
            }
        });

        // ── 3. Card grids: staggered fade up ────────────────────────────────
        document.querySelectorAll('[class*="grid-cols"]').forEach(function (grid) {
            if (!belowHero(grid)) return;
            var kids = grid.children;
            if (kids.length < 2) return;

            for (var i = 0; i < kids.length; i++) {
                var child = kids[i];
                if (child.offsetHeight > 50 && !child._stag) {
                    tag(child, 'scroll-fade', Math.min(i + 1, 6));
                }
            }
        });

        // ── 4. Standalone CTA / content blocks ─────────────────────────────
        document.querySelectorAll('section').forEach(function (sec) {
            if (!belowHero(sec)) return;
            // Large rounded blocks with buttons (CTA)
            sec.querySelectorAll('[class*="rounded-2xl"], [class*="rounded-3xl"]').forEach(function (el) {
                if (el.offsetHeight > 100 && el.querySelector('a, button') &&
                    !el._stag && !el.closest('[class*="grid-cols"]') &&
                    !insideFade(el)) {
                    tag(el, 'scroll-fade');
                }
            });
        });

        // ── 5. Legacy: inline style opacity:0 (from earlier edits) ─────────
        document.querySelectorAll('[style*="opacity:0"]').forEach(function (el) {
            if (!el._stag) {
                el._stag = true;
                animated.push(el);
            }
        });

        // Apply every queued class/attribute in one batch — the scan above
        // was pure reads, so this is the first (and only) layout invalidation.
        pending.forEach(function (t) {
            t[0].classList.add(t[1]);
            if (t[2]) t[0].setAttribute('data-delay', String(t[2]));
        });

        if (!animated.length) return;

        // ── IntersectionObserver: reveal on scroll ──────────────────────────
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

            animated.forEach(function (el) { observer.observe(el); });
        } else {
            animated.forEach(function (el) { el.classList.add('is-visible'); });
        }
    }

    // Run once the browser is idle: the scan only tags BELOW-fold elements
    // for scroll-reveal (hero excluded by design), so nothing visible depends
    // on it at first paint — running it during load showed up as the page's
    // largest style/layout task in traces.
    function scheduleScrollAnimations() {
        if ('requestIdleCallback' in window) {
            requestIdleCallback(initScrollAnimations, { timeout: 1500 });
        } else {
            setTimeout(initScrollAnimations, 200);
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', scheduleScrollAnimations);
    } else {
        scheduleScrollAnimations();
    }

    /* ── Fake cursor aiming (process cards) ───────────────────────────── */
    // Arrow tip of the shared cursor SVG, in its 24×23 viewBox units
    var CURSOR_TIP_X = 8.6, CURSOR_TIP_Y = 6.8;

    // left/top that put the cursor's arrow tip on the center of `target`.
    // offsetLeft/Top ignore CSS transforms, so the rotated cards stay exact.
    function cursorPointAt(cursor, target, container) {
        var x = target.offsetWidth / 2, y = target.offsetHeight / 2, el = target;
        while (el && el !== container) { x += el.offsetLeft; y += el.offsetTop; el = el.offsetParent; }
        // The cursor lives inside a space-y-* list, which gives it a margin-top
        // that would push the arrow below the target
        cursor.style.margin = '0';
        var svg = cursor.querySelector('svg');
        // Inline SVGs sit on the text baseline — pin to the box top
        if (svg) svg.style.display = 'block';
        var w = svg ? parseFloat(svg.getAttribute('width')) || 24 : 24;
        var h = svg ? parseFloat(svg.getAttribute('height')) || 23 : 23;
        return { x: x - CURSOR_TIP_X * w / 24, y: y - CURSOR_TIP_Y * h / 23 };
    }

    // Short press on the arrow (shrinks toward its tip) to sell the "click"
    function cursorClick(cursor) {
        var svg = cursor.querySelector('svg');
        if (!svg) return;
        svg.style.transformOrigin = (CURSOR_TIP_X / 24 * 100) + '% ' + (CURSOR_TIP_Y / 23 * 100) + '%';
        svg.style.transition = 'transform 0.12s ease-out';
        svg.style.transform = 'scale(0.8)';
        setTimeout(function() { svg.style.transform = ''; }, 140);
    }

    /* ── Process steps interactive cards ──────────────────────────────── */
    (function initProcessSteps() {
        var steps = document.querySelectorAll('.process-step');
        var cards = [
            document.getElementById('process-card-1'),
            document.getElementById('process-card-2'),
            document.getElementById('process-card-3')
        ];

        if (!steps.length || !cards[0]) return;

        var currentStep = 1;
        var isHovering = false;
        var autoTimer = null;
        var checkTimers = [];

        function setActiveStep(stepNum) {
            currentStep = stepNum;
            // Clear any running check animations
            checkTimers.forEach(clearTimeout);
            checkTimers = [];

            // Update step styling
            steps.forEach(function(s) {
                var num = parseInt(s.getAttribute('data-step'));
                var badge = s.querySelector('.process-step-badge');
                var title = s.querySelector('.process-step-title');
                var desc = s.querySelector('.process-step-desc');
                var bar = s.querySelector('.process-step-bar');

                if (num === stepNum) {
                    s.classList.remove('bg-gray-50');
                    s.classList.add('bg-white', 'shadow-lg');
                    s.style.transform = 'scale(1.02)';
                    if (badge) { badge.classList.remove('bg-gray-200', 'text-gray-600'); badge.classList.add('bg-[var(--text-primary)]', 'text-white'); }
                    if (title) { title.classList.remove('text-gray-700'); title.classList.add('text-[var(--text-primary)]'); }
                    if (desc) { desc.classList.remove('text-gray-500'); desc.classList.add('text-gray-600'); }
                    if (bar) bar.style.opacity = '1';
                } else {
                    s.classList.remove('bg-white', 'shadow-lg');
                    s.classList.add('bg-gray-50');
                    s.style.transform = 'scale(1)';
                    if (badge) { badge.classList.remove('bg-[var(--text-primary)]', 'text-white'); badge.classList.add('bg-gray-200', 'text-gray-600'); }
                    if (title) { title.classList.remove('text-[var(--text-primary)]'); title.classList.add('text-gray-700'); }
                    if (desc) { desc.classList.remove('text-gray-600'); desc.classList.add('text-gray-500'); }
                    if (bar) bar.style.opacity = '0';
                }
            });

            // Swap card states
            cards.forEach(function(card, i) {
                if (!card) return;
                if (i + 1 === stepNum) {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                    card.classList.remove('pointer-events-none');
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(30px)';
                    card.classList.add('pointer-events-none');
                }
            });

            // Reset backlog items when leaving step 2
            var backlogItems = document.querySelectorAll('.backlog-item');
            backlogItems.forEach(function(item) {
                item.style.transition = 'none';
                item.style.transform = 'translateY(0)';
                item.style.zIndex = '1';
                item.style.boxShadow = '';
            });

            // Run animations per step
            if (stepNum === 1) { animatePlanCards(); }
            if (stepNum === 2) { animateBacklogCursor(); }
            if (stepNum === 3) { animateChecklist(); }
        }

        // Step 1: cards enter → cursor clicks "Book" → transition to "done" state
        function animatePlanCards() {
            var retainer = document.getElementById('plan-card-retainer');
            var website = document.getElementById('plan-card-website');
            var planDetails = document.getElementById('plan-details');
            var planDone = document.getElementById('plan-done');
            var planCursor = document.getElementById('plan-cursor');
            var bookBtn = document.getElementById('plan-book-btn');
            if (!retainer || !website) return;

            // Reset everything
            retainer.style.transition = 'none';
            website.style.transition = 'none';
            retainer.style.transform = 'translateX(-50%) translateY(-50%) rotate(0deg) scale(0.9)';
            retainer.style.opacity = '0';
            website.style.transform = 'translateX(-50%) translateY(-50%) scale(0.9)';
            website.style.opacity = '0';
            if (planDetails) { planDetails.style.transition = 'none'; planDetails.style.opacity = '1'; }
            if (planDone) { planDone.style.transition = 'none'; planDone.style.opacity = '0'; planDone.classList.add('pointer-events-none'); }
            // Cursor starts up-right of the button, then lands with its tip on the button center
            var planTarget = planCursor && bookBtn ? cursorPointAt(planCursor, bookBtn, website) : null;
            if (planCursor) {
                planCursor.style.transition = 'none'; planCursor.style.opacity = '0';
                planCursor.style.bottom = 'auto'; planCursor.style.right = 'auto';
                if (planTarget) { planCursor.style.left = (planTarget.x + 40) + 'px'; planCursor.style.top = (planTarget.y - 18) + 'px'; }
            }
            if (bookBtn) { bookBtn.style.background = '#fff'; }

            // 1. Cards entrance
            checkTimers.push(setTimeout(function() {
                retainer.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
                retainer.style.transform = 'translateX(-90%) translateY(-35%) rotate(-8deg) scale(1)';
                retainer.style.opacity = '1';
            }, 200));
            checkTimers.push(setTimeout(function() {
                website.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
                website.style.transform = 'translateX(-50%) translateY(-50%) scale(1)';
                website.style.opacity = '1';
            }, 450));

            // 2. Show cursor moving toward "Book your Slot"
            checkTimers.push(setTimeout(function() {
                if (planCursor && planTarget) {
                    planCursor.style.transition = 'opacity 0.4s, left 0.8s ease-in-out, top 0.8s ease-in-out';
                    planCursor.style.opacity = '1';
                    planCursor.style.left = planTarget.x + 'px';
                    planCursor.style.top = planTarget.y + 'px';
                }
            }, 2500));

            // 3. Cursor "clicks" — button highlights
            checkTimers.push(setTimeout(function() {
                if (planCursor) { cursorClick(planCursor); }
                if (bookBtn) { bookBtn.style.transition = 'background 0.15s'; bookBtn.style.background = '#e5e5e5'; }
            }, 3400));
            checkTimers.push(setTimeout(function() {
                if (bookBtn) { bookBtn.style.background = '#fff'; }
            }, 3600));

            // 4. Fade cursor, transition to "done" state
            checkTimers.push(setTimeout(function() {
                if (planCursor) { planCursor.style.opacity = '0'; }
                if (planDetails) { planDetails.style.transition = 'opacity 0.5s'; planDetails.style.opacity = '0'; }
            }, 3800));
            checkTimers.push(setTimeout(function() {
                if (planDone) { planDone.style.transition = 'opacity 0.5s'; planDone.style.opacity = '1'; planDone.classList.remove('pointer-events-none'); }
            }, 4200));
        }

        // Step 2: cursor grabs the Urgent item and drags it to the top
        function animateBacklogCursor() {
            var cursor = document.getElementById('backlog-cursor');
            var listEl = document.querySelector('.backlog-list');
            if (!cursor || !listEl) return;
            var items = Array.prototype.slice.call(listEl.querySelectorAll('.backlog-item'));
            if (items.length < 3) return;

            // Find the urgent item (index 2 = "Add a contact page")
            var urgentItem = items[2];
            var urgentIdx = 2;

            // Reset all items to normal position
            items.forEach(function(item) {
                item.style.transition = 'none';
                item.style.transform = 'translateY(0)';
                item.style.zIndex = '1';
                item.style.opacity = '1';
                item.style.boxShadow = '';
            });

            cursor.style.transition = 'none';
            cursor.style.opacity = '0';

            checkTimers.push(setTimeout(function() {
                // Use offsetTop — unaffected by CSS rotate transform
                var itemRects = items.map(function(item) {
                    return { top: item.offsetTop, height: item.offsetHeight };
                });

                // Cursor position: tip on the urgent item's checkbox
                var grab = cursorPointAt(cursor, urgentItem.querySelector('.flex-shrink-0') || urgentItem, listEl);
                var cursorStartY = grab.y;

                // 1. Show cursor at the urgent item
                cursor.style.left = grab.x + 'px';
                cursor.style.top = cursorStartY + 'px';
                cursor.style.transition = 'left 0.5s ease-in-out, top 0.6s ease-in-out, opacity 0.3s';
                cursor.style.opacity = '1';

                // 2. Start dragging: lift the urgent item
                checkTimers.push(setTimeout(function() {
                    urgentItem.style.transition = 'transform 0.6s ease-in-out, box-shadow 0.3s';
                    urgentItem.style.zIndex = '10';
                    urgentItem.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
                    urgentItem.style.transform = 'scale(1.03)';
                }, 500));

                // 3. Move urgent item up to position 0, push items 0 and 1 down by exactly one item slot
                var moveDistance = itemRects[urgentIdx].top - itemRects[0].top;
                // Gap between items = difference between item 1 top and (item 0 top + item 0 height)
                var gap = itemRects[1].top - (itemRects[0].top + itemRects[0].height);
                var oneSlot = itemRects[urgentIdx].height + gap;

                checkTimers.push(setTimeout(function() {
                    // Move urgent item to top
                    urgentItem.style.transform = 'translateY(-' + moveDistance + 'px) scale(1.03)';
                    cursor.style.top = (cursorStartY - moveDistance) + 'px';

                    // Push items 0 and 1 down by one slot each
                    items[0].style.transition = 'transform 0.6s ease-in-out';
                    items[0].style.transform = 'translateY(' + oneSlot + 'px)';
                    items[1].style.transition = 'transform 0.6s ease-in-out';
                    items[1].style.transform = 'translateY(' + oneSlot + 'px)';
                }, 1200));

                // 4. Drop: remove scale, settle
                checkTimers.push(setTimeout(function() {
                    urgentItem.style.transform = 'translateY(-' + moveDistance + 'px) scale(1)';
                    urgentItem.style.boxShadow = '';
                }, 2000));

                // 5. Fade cursor
                checkTimers.push(setTimeout(function() {
                    cursor.style.opacity = '0';
                }, 2400));

            }, 600));
        }

        // Step 3: cursor visits each checkbox sequentially and checks it
        function animateChecklist() {
            var card3 = document.getElementById('process-card-3');
            if (!card3) return;
            var items = card3.querySelectorAll('.checklist-item');
            var progressBar = document.getElementById('checklist-progress');
            var cursor = document.getElementById('checklist-cursor');
            var listEl = card3.querySelector('.checklist-list');

            // Reset all checkboxes
            items.forEach(function(item) {
                var check = item.querySelector('.checklist-check');
                var text = item.querySelector('.checklist-text');
                var box = item.querySelector('.checklist-box');
                if (check) { check.style.transition = 'none'; check.style.opacity = '0'; check.style.transform = 'scale(0)'; }
                if (text) { text.classList.remove('line-through', 'text-gray-400'); text.classList.add('text-gray-700', 'font-medium'); }
                if (box) { box.classList.remove('bg-[var(--color-primary-orange)]', 'border-[var(--color-primary-orange)]'); box.classList.add('border-gray-300'); }
            });
            if (progressBar) { progressBar.style.transition = 'none'; progressBar.style.width = '0%'; }
            if (cursor) { cursor.style.transition = 'none'; cursor.style.opacity = '0'; }

            // Use offsetTop (not getBoundingClientRect) — unaffected by CSS rotate transform
            checkTimers.push(setTimeout(function() {
                if (!listEl || !cursor || !items.length) return;

                // Tip of the cursor on the center of each checkbox
                var pos = [];
                items.forEach(function(item) {
                    pos.push(cursorPointAt(cursor, item.querySelector('.checklist-box') || item, listEl));
                });
                if (!pos.length) return;

                // Glide in onto the first checkbox
                cursor.style.left = (pos[0].x + 24) + 'px';
                cursor.style.top = (pos[0].y + 18) + 'px';
                void cursor.offsetWidth;
                cursor.style.transition = 'left 0.4s ease-in-out, top 0.4s ease-in-out, opacity 0.3s';
                cursor.style.left = pos[0].x + 'px';
                cursor.style.top = pos[0].y + 'px';
                cursor.style.opacity = '1';

                // Schedule: for each item, check it then move cursor to next
                var stepTime = 1000;
                for (var i = 0; i < items.length; i++) {
                    (function(idx) {
                        // Check item
                        checkTimers.push(setTimeout(function() {
                            var item = items[idx];
                            var check = item.querySelector('.checklist-check');
                            var text = item.querySelector('.checklist-text');
                            var box = item.querySelector('.checklist-box');
                            cursorClick(cursor);
                            if (box) { box.classList.remove('border-gray-300'); box.classList.add('bg-[var(--color-primary-orange)]', 'border-[var(--color-primary-orange)]'); }
                            if (check) { check.style.transition = 'all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)'; check.style.opacity = '1'; check.style.transform = 'scale(1)'; }
                            if (text) { text.classList.add('line-through', 'text-gray-400'); text.classList.remove('text-gray-700', 'font-medium'); }
                            if (progressBar) { progressBar.style.transition = 'width 0.5s ease-out'; progressBar.style.width = ((idx + 1) / items.length * 100) + '%'; }
                        }, stepTime * idx + 400));

                        // Move cursor to NEXT item
                        if (idx < items.length - 1) {
                            checkTimers.push(setTimeout(function() {
                                cursor.style.left = pos[idx + 1].x + 'px';
                                cursor.style.top = pos[idx + 1].y + 'px';
                            }, stepTime * idx + 750));
                        }
                    })(i);
                }

                // Hide cursor after all done
                checkTimers.push(setTimeout(function() {
                    cursor.style.opacity = '0';
                }, stepTime * items.length + 300));
            }, 600));
        }

        // Hover/click handlers
        steps.forEach(function(step) {
            step.addEventListener('mouseenter', function() {
                isHovering = true;
                if (autoTimer) clearInterval(autoTimer);
                setActiveStep(parseInt(step.getAttribute('data-step')));
            });
            step.addEventListener('mouseleave', function() {
                isHovering = false;
                startAutoRotate();
            });
            step.addEventListener('click', function() {
                setActiveStep(parseInt(step.getAttribute('data-step')));
            });
        });

        // Auto-rotate every 5s
        function startAutoRotate() {
            if (autoTimer) clearInterval(autoTimer);
            autoTimer = setInterval(function() {
                if (!isHovering) {
                    currentStep = currentStep % 3 + 1;
                    setActiveStep(currentStep);
                }
            }, 5000);
        }
        startAutoRotate();
    })();

    /* ── Mobile Process Steps Animations (looping) ─────────────────────── */
    (function initMobileProcessAnimations() {
        // Only run on mobile (when the mobile section is visible)
        var mobStep1 = document.getElementById('mob-step1');
        if (!mobStep1) return;
        // Check if mobile section is actually visible
        if (window.getComputedStyle(mobStep1.parentElement).display === 'none') return;

        var timers = [];

        function clearAllTimers() {
            timers.forEach(clearTimeout);
            timers = [];
        }

        // ── Step 1: Card entrance → cursor clicks Book → "done" state ──
        function animateMobStep1(onComplete) {
            var retainer = document.getElementById('mob-retainer');
            var website = document.getElementById('mob-website');
            var details = document.getElementById('mob-plan-details');
            var done = document.getElementById('mob-plan-done');
            var cursor = document.getElementById('mob-plan-cursor');
            var bookBtn = document.getElementById('mob-book-btn');
            if (!retainer || !website) { if (onComplete) onComplete(); return; }

            // Reset
            retainer.style.transition = 'none';
            website.style.transition = 'none';
            retainer.style.transform = 'translateX(-50%) translateY(-50%) rotate(0deg) scale(0.9)';
            retainer.style.opacity = '0';
            website.style.transform = 'translateX(-50%) translateY(-50%) scale(0.9)';
            website.style.opacity = '0';
            if (details) { details.style.transition = 'none'; details.style.opacity = '1'; }
            if (done) { done.style.transition = 'none'; done.style.opacity = '0'; }
            // Cursor starts up-right of the button, then lands with its tip on the button center
            var target = cursor && bookBtn ? cursorPointAt(cursor, bookBtn, website) : null;
            if (cursor) {
                cursor.style.transition = 'none'; cursor.style.opacity = '0';
                cursor.style.bottom = 'auto'; cursor.style.right = 'auto';
                if (target) { cursor.style.left = (target.x + 30) + 'px'; cursor.style.top = (target.y - 12) + 'px'; }
            }
            if (bookBtn) { bookBtn.style.background = '#fff'; }

            // 1. Cards entrance
            timers.push(setTimeout(function() {
                retainer.style.transition = 'all 0.5s cubic-bezier(0.34,1.56,0.64,1)';
                retainer.style.transform = 'translateX(-58%) translateY(-45%) rotate(-8deg) scale(1)';
                retainer.style.opacity = '1';
            }, 200));
            timers.push(setTimeout(function() {
                website.style.transition = 'all 0.5s cubic-bezier(0.34,1.56,0.64,1)';
                website.style.transform = 'translateX(-50%) translateY(-50%) scale(1)';
                website.style.opacity = '1';
            }, 400));

            // 2. Show cursor moving toward Book button
            timers.push(setTimeout(function() {
                if (cursor && target) {
                    cursor.style.transition = 'opacity 0.3s, left 0.6s ease-in-out, top 0.6s ease-in-out';
                    cursor.style.opacity = '1';
                    cursor.style.left = target.x + 'px';
                    cursor.style.top = target.y + 'px';
                }
            }, 1800));

            // 3. Cursor clicks — button flash
            timers.push(setTimeout(function() {
                if (cursor) { cursorClick(cursor); }
                if (bookBtn) { bookBtn.style.transition = 'background 0.15s'; bookBtn.style.background = '#e5e5e5'; }
            }, 2500));
            timers.push(setTimeout(function() {
                if (bookBtn) { bookBtn.style.background = '#fff'; }
            }, 2700));

            // 4. Fade cursor, transition to done state
            timers.push(setTimeout(function() {
                if (cursor) { cursor.style.opacity = '0'; }
                if (details) { details.style.transition = 'opacity 0.4s'; details.style.opacity = '0'; }
            }, 2900));
            timers.push(setTimeout(function() {
                if (done) { done.style.transition = 'opacity 0.4s'; done.style.opacity = '1'; }
            }, 3300));

            // Complete after 5s
            timers.push(setTimeout(function() {
                if (onComplete) onComplete();
            }, 5000));
        }

        // ── Step 2: Cursor drags Urgent item to top ──
        function animateMobStep2(onComplete) {
            var cursor = document.getElementById('mob-backlog-cursor');
            var listEl = document.getElementById('mob-backlog-list');
            if (!cursor || !listEl) { if (onComplete) onComplete(); return; }
            var items = Array.prototype.slice.call(listEl.querySelectorAll('.mob-backlog-item'));
            if (items.length < 3) { if (onComplete) onComplete(); return; }

            var urgentItem = items[2]; // "Add a contact page" is 3rd (index 2)

            // Reset positions
            items.forEach(function(item) {
                item.style.transition = 'none';
                item.style.transform = 'translateY(0)';
                item.style.zIndex = '1';
                item.style.boxShadow = '';
            });
            cursor.style.transition = 'none';
            cursor.style.opacity = '0';

            timers.push(setTimeout(function() {
                var itemRects = items.map(function(item) {
                    return { top: item.offsetTop, height: item.offsetHeight };
                });
                var grab = cursorPointAt(cursor, urgentItem.querySelector('.flex-shrink-0') || urgentItem, listEl);
                var cursorStartY = grab.y;

                // Show cursor at urgent item's checkbox
                cursor.style.left = grab.x + 'px';
                cursor.style.top = cursorStartY + 'px';
                cursor.style.transition = 'left 0.4s ease-in-out, top 0.5s ease-in-out, opacity 0.3s';
                cursor.style.opacity = '1';

                // Lift urgent item
                timers.push(setTimeout(function() {
                    urgentItem.style.transition = 'transform 0.5s ease-in-out, box-shadow 0.3s';
                    urgentItem.style.zIndex = '10';
                    urgentItem.style.boxShadow = '0 6px 20px rgba(0,0,0,0.15)';
                    urgentItem.style.transform = 'scale(1.03)';
                }, 500));

                // Drag to top
                var moveDistance = itemRects[2].top - itemRects[0].top;
                var gap = itemRects[1].top - (itemRects[0].top + itemRects[0].height);
                var oneSlot = itemRects[2].height + gap;

                timers.push(setTimeout(function() {
                    urgentItem.style.transform = 'translateY(-' + moveDistance + 'px) scale(1.03)';
                    cursor.style.top = (cursorStartY - moveDistance) + 'px';
                    items[0].style.transition = 'transform 0.5s ease-in-out';
                    items[0].style.transform = 'translateY(' + oneSlot + 'px)';
                    items[1].style.transition = 'transform 0.5s ease-in-out';
                    items[1].style.transform = 'translateY(' + oneSlot + 'px)';
                }, 1200));

                // Drop
                timers.push(setTimeout(function() {
                    urgentItem.style.transform = 'translateY(-' + moveDistance + 'px) scale(1)';
                    urgentItem.style.boxShadow = '';
                }, 1900));

                // Fade cursor
                timers.push(setTimeout(function() {
                    cursor.style.opacity = '0';
                }, 2300));
            }, 400));

            // Complete after 5s
            timers.push(setTimeout(function() {
                if (onComplete) onComplete();
            }, 5000));
        }

        // ── Step 3: Cursor checks each item sequentially ──
        function animateMobStep3(onComplete) {
            var listEl = document.getElementById('mob-checklist-list');
            var cursor = document.getElementById('mob-checklist-cursor');
            var progressBar = document.getElementById('mob-progress-bar');
            var progressCount = document.getElementById('mob-progress-count');
            if (!listEl || !cursor) { if (onComplete) onComplete(); return; }
            var items = listEl.querySelectorAll('.mob-checklist-item');

            // Reset all checkboxes
            items.forEach(function(item) {
                var icon = item.querySelector('.mob-check-icon');
                var text = item.querySelector('.mob-check-text');
                var box = item.querySelector('.mob-check-box');
                if (icon) { icon.style.transition = 'none'; icon.style.opacity = '0'; icon.style.transform = 'scale(0)'; }
                if (text) { text.classList.remove('line-through', 'text-gray-400'); text.classList.add('text-gray-700'); }
                if (box) { box.style.transition = 'none'; box.className = box.className.replace(/bg-\[var\(--color-primary-orange\)\]/g, '').replace(/border-\[var\(--color-primary-orange\)\]/g, ''); box.classList.add('border-gray-300'); box.style.backgroundColor = ''; box.style.borderColor = ''; }
            });
            if (progressBar) { progressBar.style.transition = 'none'; progressBar.style.width = '0%'; }
            if (progressCount) { progressCount.textContent = '0/4'; }
            cursor.style.transition = 'none';
            cursor.style.opacity = '0';

            timers.push(setTimeout(function() {
                // Tip of the cursor on the center of each checkbox
                var pos = [];
                items.forEach(function(item) {
                    pos.push(cursorPointAt(cursor, item.querySelector('.mob-check-box') || item, listEl));
                });
                if (!pos.length) return;

                // Glide in onto the first checkbox
                cursor.style.left = (pos[0].x + 20) + 'px';
                cursor.style.top = (pos[0].y + 16) + 'px';
                void cursor.offsetWidth;
                cursor.style.transition = 'left 0.3s ease-in-out, top 0.3s ease-in-out, opacity 0.3s';
                cursor.style.left = pos[0].x + 'px';
                cursor.style.top = pos[0].y + 'px';
                cursor.style.opacity = '1';

                var stepTime = 900;
                for (var i = 0; i < items.length; i++) {
                    (function(idx) {
                        // Check item
                        timers.push(setTimeout(function() {
                            var item = items[idx];
                            var icon = item.querySelector('.mob-check-icon');
                            var text = item.querySelector('.mob-check-text');
                            var box = item.querySelector('.mob-check-box');
                            cursorClick(cursor);
                            if (box) { box.style.transition = 'all 0.3s'; box.style.backgroundColor = 'var(--color-primary-orange)'; box.style.borderColor = 'var(--color-primary-orange)'; }
                            if (icon) { icon.style.transition = 'all 0.3s cubic-bezier(0.34,1.56,0.64,1)'; icon.style.opacity = '1'; icon.style.transform = 'scale(1)'; }
                            if (text) { text.classList.add('line-through', 'text-gray-400'); text.classList.remove('text-gray-700'); }
                            if (progressBar) { progressBar.style.transition = 'width 0.4s ease-out'; progressBar.style.width = ((idx + 1) / items.length * 100) + '%'; }
                            if (progressCount) { progressCount.textContent = (idx + 1) + '/4'; }
                        }, stepTime * idx + 400));

                        // Move cursor to next
                        if (idx < items.length - 1) {
                            timers.push(setTimeout(function() {
                                cursor.style.left = pos[idx + 1].x + 'px';
                                cursor.style.top = pos[idx + 1].y + 'px';
                            }, stepTime * idx + 650));
                        }
                    })(i);
                }

                // Fade cursor
                timers.push(setTimeout(function() {
                    cursor.style.opacity = '0';
                }, stepTime * items.length + 300));
            }, 400));

            // Complete after 5s
            timers.push(setTimeout(function() {
                if (onComplete) onComplete();
            }, 5000));
        }

        // ── Intersection Observer: start loop when section is in view ──
        var loopRunning = false;

        function runLoop() {
            if (!loopRunning) return;
            clearAllTimers();
            animateMobStep1(function() {
                if (!loopRunning) return;
                // Step 2 starts after 2s pause
                timers.push(setTimeout(function() {
                    if (!loopRunning) return;
                    animateMobStep2(function() {
                        if (!loopRunning) return;
                        // Step 3 starts after 2s pause
                        timers.push(setTimeout(function() {
                            if (!loopRunning) return;
                            animateMobStep3(function() {
                                if (!loopRunning) return;
                                // Restart loop after 2s pause
                                timers.push(setTimeout(function() {
                                    runLoop();
                                }, 2000));
                            });
                        }, 2000));
                    });
                }, 2000));
            });
        }

        var processSection = document.getElementById('process');
        if (!processSection) return;

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting && !loopRunning) {
                        loopRunning = true;
                        runLoop();
                    } else if (!entry.isIntersecting && loopRunning) {
                        loopRunning = false;
                        clearAllTimers();
                    }
                });
            }, { threshold: 0.2 });
            observer.observe(processSection);
        } else {
            // Fallback: just start
            loopRunning = true;
            runLoop();
        }
    })();

    /* ── Fun Fact auto-rotate (About page) ──────────────────────────────── */
    (function initFunFacts() {
        var textEl = document.getElementById('fun-fact-text');
        var btn    = document.getElementById('fun-fact-btn');
        if (!textEl || !btn) return;

        var facts = [
            "We deliver websites in 2-5 days while most agencies take 8-12 weeks! \u26A1",
            "Our AI-assisted development process is 3x faster than traditional coding! \uD83E\uDD16",
            "We\u2019ve delivered 95+ successful projects across 15+ countries worldwide! \uD83C\uDF0D",
            "Every website we build is conversion-optimized from day one - not just pretty! \uD83D\uDCC8",
            "Our team operates across 3 continents: Dubai, USA, and Morocco! \uD83C\uDF0F",
            "We provide unlimited revisions on retainer plans - yes, truly unlimited! \uD83D\uDD04",
            "Our average client sees their first lead within 48 hours of launch! \uD83C\uDFAF",
            "We use the latest AI tools to deliver enterprise-quality at startup speed! \u2728",
            "48-hour task delivery on retainer - we\u2019re obsessed with speed without compromising quality! \u23F1\uFE0F",
            "Every project includes professional content writing and SEO optimization built-in! \uD83D\uDCDD",
            "We\u2019ve helped businesses across education, healthcare, SaaS, and e-commerce sectors! \uD83D\uDCBC",
            "Our websites are built mobile-first because 70% of your visitors are on phones! \uD83D\uDCF1"
        ];

        var currentIdx = 0;
        var autoTimer  = null;

        function pickNext() {
            var next = (currentIdx + 1) % facts.length;
            currentIdx = next;
            return facts[next];
        }

        function animateTo(newText) {
            textEl.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            textEl.style.opacity = '0';
            textEl.style.transform = 'translateY(-20px)';
            setTimeout(function() {
                textEl.textContent = newText;
                textEl.style.transform = 'translateY(20px)';
                // Force reflow
                void textEl.offsetWidth;
                textEl.style.opacity = '1';
                textEl.style.transform = 'translateY(0)';
            }, 300);
        }

        function rotateFact() {
            animateTo(pickNext());
        }

        function startAuto() {
            if (autoTimer) clearInterval(autoTimer);
            autoTimer = setInterval(rotateFact, 4000);
        }

        btn.addEventListener('click', function() {
            rotateFact();
            // Reset timer so it doesn't fire right after manual click
            startAuto();
        });

        startAuto();
    })();

    /* ── Flip card tap-to-flip (mobile) ────────────────────────────────── */
    document.querySelectorAll('.flip-card').forEach(function (card) {
        card.addEventListener('click', function () {
            if (window.innerWidth < 768) {
                card.classList.toggle('flipped');
            }
        });
    });

    /* ── Hero rotating text (every 5s) ────────────────────────────────── */
    (function () {
        var phrases = [
            'DES RÉSULTATS',
            'DE LA CROISSANCE',
            'DES CONVERSIONS',
            'PLUS DE PROSPECTS',
            'PLUS DE VENTES',
            'UNE IMAGE DE MARQUE FORTE'
        ];
        var idx = 0;
        var textEl = document.getElementById('hero-rotating-text');
        var wrapperEl = document.getElementById('hero-rotating-wrapper');
        var borderEl = textEl ? textEl.previousElementSibling : null;
        if (!textEl || !wrapperEl) return;

        // The phrase is in normal flow (whitespace-nowrap), so the wrapper
        // auto-sizes to each phrase in the heading's real font context —
        // no offscreen measurement, and a stale width can never make the
        // phrase wrap and overlap the heading. The 0.3s width ease between
        // phrases is done FLIP-style: lock the old width, swap the text,
        // read the new natural width, ease between the two, then release
        // back to auto so font loads and breakpoint changes stay snug.
        wrapperEl.addEventListener('transitionend', function (e) {
            if (e.target === wrapperEl && e.propertyName === 'width') {
                wrapperEl.style.transition = 'none';
                wrapperEl.style.width = '';
            }
        });

        setInterval(function () {
            idx = (idx + 1) % phrases.length;

            // Fade out
            textEl.style.animation = 'none';
            textEl.style.opacity = '0';
            if (borderEl) {
                borderEl.style.animation = 'none';
            }

            var oldWidth = wrapperEl.offsetWidth;
            textEl.textContent = csT(phrases[idx]);
            wrapperEl.style.transition = 'none';
            wrapperEl.style.width = '';
            var newWidth = wrapperEl.offsetWidth;
            if (newWidth !== oldWidth) {
                wrapperEl.style.width = oldWidth + 'px';
                void wrapperEl.offsetWidth;
                wrapperEl.style.transition = 'width 0.3s ease-in-out';
                wrapperEl.style.width = newWidth + 'px';
            }

            // Replay animations
            textEl.style.opacity = '';
            textEl.style.animation = 'textFadeIn 0.3s ease-in-out, textReveal 1.2s cubic-bezier(0.22, 1, 0.36, 1)';
            if (borderEl) {
                borderEl.style.animation = 'scaleIn 0.3s ease-out';
            }
        }, 5000);
    })();

    /* ── Testimonials marquee: clone the track client-side ──────────────
       The CSS @keyframes testimonialScroll animation moves the track from
       translateX(0) to translateX(-50%), which requires the track to be
       exactly double-width so the loop is seamless. The server renders the
       testimonials once (real, unique, crawlable text); here we duplicate
       that single track via cloneNode so the required second half exists
       for the animation without shipping the quotes twice in the HTML
       response. ────────────────────────────────────────────────────────── */
    (function () {
        var track = document.getElementById('testimonial-scroll-container');
        if (!track) return;

        var cards = Array.prototype.slice.call(track.children);
        cards.forEach(function (card) {
            var clone = card.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            track.appendChild(clone);
        });

        /* :hover can't pause the marquee on touch devices, so a finger
           tapping a card to read it gets swept away mid-scroll. Pause on
           touch and resume shortly after release. */
        var resumeTimer;
        track.addEventListener('touchstart', function () {
            clearTimeout(resumeTimer);
            track.classList.add('is-paused');
        }, { passive: true });
        track.addEventListener('touchend', function () {
            resumeTimer = setTimeout(function () {
                track.classList.remove('is-paused');
            }, 2500);
        }, { passive: true });
    })();

    /* ── Cal.com is now handled by the official embed script in cal-modal partial ── */

    // Premium Features hover tooltip
    (function() {
        var featureDescriptions = {
            'AI Chatbots': '24/7 intelligent customer support and lead qualification with AI-powered conversations that understand context and provide personalized responses',
            'Booking Systems': 'Automated appointment scheduling with calendar sync, payment integration, and automated reminders for seamless client booking experience',
            'Payment Gateway': 'Secure Stripe, PayPal, and Razorpay integration for instant online payments with subscription management and recurring billing',
            'WhatsApp Business': 'Direct WhatsApp integration for instant lead capture, customer engagement, and automated responses through official WhatsApp Business API',
            'User Dashboards': 'Custom client portals with real-time analytics, interactive data visualization, account management, and personalized user experiences',
            'SEO Optimization': 'Technical SEO, schema markup, Core Web Vitals optimization, and strategic content optimization for top Google rankings and organic traffic',
            'Analytics & Heatmaps': 'Google Analytics 4 integration, user behavior heatmaps, conversion tracking, and data-driven insights for optimization decisions',
            'CRM Integration': 'Seamless sync with HubSpot, Salesforce, and Zoho for automated lead management, pipeline tracking, and customer relationship nurturing',
            'API Integration': 'Custom API development, third-party service integrations via webhooks, REST and GraphQL endpoints for seamless data exchange',
            'E-commerce': 'Full e-commerce platforms with product catalogs, inventory management, secure cart systems, and optimized checkout flows',
            'Authentication': 'Secure login/signup systems with OAuth, Single Sign-On (SSO), multi-factor authentication, and role-based access control',
            'Push Notifications': 'Real-time push notifications via email, SMS, browser alerts, and mobile apps for instant user engagement and updates',
            'Email Automation': 'Automated email campaigns, drip sequences, transactional emails, and personalized newsletters with open rate tracking and A/B testing',
            'Multi-language': 'International websites supporting Arabic, English, and 10+ languages with RTL support, locale detection, and cultural customization',
            'Mobile PWA': 'Progressive Web Apps that work offline, install like native mobile apps, send push notifications, and provide app-like experiences',
            'AI Automation': 'Intelligent workflow automation with AI-powered task execution, predictive scheduling, and smart process optimization',
            'Smart Search': 'AI-powered search with natural language processing, semantic understanding, auto-suggestions, and personalized search results',
            'Global CDN': 'Lightning-fast content delivery with worldwide CDN infrastructure, edge caching, and optimized performance across all continents',
            // French labels
            'Chatbots IA': 'Support client intelligent 24/7 et qualification de leads avec des conversations alimentées par l\'IA qui comprennent le contexte et fournissent des réponses personnalisées',
            'Systèmes de Réservation': 'Planification automatisée de rendez-vous avec synchronisation de calendrier, intégration de paiement et rappels automatisés pour une expérience de réservation fluide',
            'Passerelle de Paiement': 'Intégration sécurisée de Stripe, PayPal et Razorpay pour des paiements en ligne instantanés avec gestion des abonnements et facturation récurrente',
            'Tableaux de Bord Utilisateur': 'Portails clients personnalisés avec analyses en temps réel, visualisation interactive des données, gestion de compte et expériences utilisateur personnalisées',
            'Optimisation SEO': 'SEO technique, balisage schema, optimisation Core Web Vitals et optimisation stratégique du contenu pour un classement Google optimal et du trafic organique',
            'Analytiques & Cartes de Chaleur': 'Intégration Google Analytics 4, cartes de chaleur comportementales, suivi des conversions et insights basés sur les données pour des décisions d\'optimisation',
            'Intégration CRM': 'Synchronisation transparente avec HubSpot, Salesforce et Zoho pour la gestion automatisée des leads, le suivi du pipeline et la fidélisation client',
            'Intégration API': 'Développement d\'API personnalisées, intégrations de services tiers via webhooks, endpoints REST et GraphQL pour un échange de données fluide',
            'E-commerce': 'Plateformes e-commerce complètes avec catalogues de produits, gestion des stocks, systèmes de panier sécurisés et flux de paiement optimisés',
            'Authentification': 'Systèmes de connexion/inscription sécurisés avec OAuth, Single Sign-On (SSO), authentification multifacteur et contrôle d\'accès basé sur les rôles',
            'Notifications Push': 'Notifications push en temps réel par email, SMS, alertes navigateur et applications mobiles pour un engagement utilisateur instantané',
            'Automatisation Email': 'Campagnes email automatisées, séquences drip, emails transactionnels et newsletters personnalisées avec suivi du taux d\'ouverture et tests A/B',
            'Multilingue': 'Sites web internationaux supportant l\'arabe, l\'anglais et plus de 10 langues avec support RTL, détection de la locale et personnalisation culturelle',
            'PWA Mobile': 'Progressive Web Apps fonctionnant hors ligne, s\'installant comme des applications natives, envoyant des notifications push et offrant des expériences similaires aux apps',
            'Automatisation IA': 'Automatisation intelligente des workflows avec exécution de tâches alimentée par l\'IA, planification prédictive et optimisation intelligente des processus',
            'Recherche Intelligente': 'Recherche alimentée par l\'IA avec traitement du langage naturel, compréhension sémantique, suggestions automatiques et résultats de recherche personnalisés',
            'CDN Mondial': 'Livraison de contenu ultra-rapide avec infrastructure CDN mondiale, mise en cache en périphérie et performances optimisées sur tous les continents'
        };

        // Create tooltip element
        var tooltip = document.createElement('div');
        tooltip.id = 'feature-tooltip';
        tooltip.innerHTML = '<div class="feature-tooltip-inner">' +
            '<div class="feature-tooltip-bg"></div>' +
            '<div class="feature-tooltip-dots"></div>' +
            '<div class="feature-tooltip-shine"></div>' +
            '<div class="feature-tooltip-content">' +
            '<div class="feature-tooltip-header">' +
            '<div class="feature-tooltip-icon"></div>' +
            // Libellé d'infobulle au survol, pas un titre de section : un <div>
            // évite d'injecter un H3 vide dans le plan de titres de la page.
            // role/aria-level conservent l'annonce pour les lecteurs d'écran.
            '<div class="feature-tooltip-title" role="heading" aria-level="3"></div>' +
            '</div>' +
            '<p class="feature-tooltip-desc"></p>' +
            '<div class="feature-tooltip-line"></div>' +
            '</div></div>';
        document.body.appendChild(tooltip);

        var isMobile = window.innerWidth < 768;
        window.addEventListener('resize', function() { isMobile = window.innerWidth < 768; });

        // Find all feature pills in the premium features section
        var premiumSection = null;
        document.querySelectorAll('h2').forEach(function(h2) {
            if (h2.textContent.indexOf('18 Premium Features') !== -1 || h2.textContent.indexOf('18 Fonctionnalit') !== -1) {
                var spaceEl = h2.closest('.space-y-4');
                premiumSection = h2.closest('section') || (spaceEl ? spaceEl.parentElement : null);
            }
        });
        if (!premiumSection) return;

        var pills = premiumSection.querySelectorAll('.group.relative.inline-block');
        var hideTimeout = null;
        var activePill = null;

        function hideTooltip() {
            tooltip.classList.remove('visible');
            if (activePill) {
                var inner = activePill.querySelector('[class*="px-5"]');
                if (inner) inner.style.opacity = '1';
                activePill = null;
            }
        }

        function showTooltip(pill, label, desc, iconSvg) {
            clearTimeout(hideTimeout);

            // If switching pills, instantly reset (no transition) before showing new content
            if (activePill && activePill !== pill) {
                var oldInner = activePill.querySelector('[class*="px-5"]');
                if (oldInner) oldInner.style.opacity = '1';
                // Kill transition for instant content swap
                tooltip.style.transition = 'none';
                tooltip.classList.remove('visible');
                // Force reflow so the removal takes effect before re-adding
                void tooltip.offsetHeight;
                tooltip.style.transition = '';
            }

            activePill = pill;

            var rect = pill.getBoundingClientRect();
            var tooltipIcon = tooltip.querySelector('.feature-tooltip-icon');
            var tooltipTitle = tooltip.querySelector('.feature-tooltip-title');
            var tooltipDesc = tooltip.querySelector('.feature-tooltip-desc');

            tooltipTitle.textContent = label;
            tooltipDesc.textContent = desc;
            if (iconSvg) {
                tooltipIcon.innerHTML = '';
                var cloned = iconSvg.cloneNode(true);
                cloned.setAttribute('class', 'w-6 h-6 text-white');
                cloned.setAttribute('stroke-width', '2');
                tooltipIcon.appendChild(cloned);
            }

            // Measure tooltip height to position above the pill
            tooltip.style.left = '-9999px';
            tooltip.style.top = '0';
            tooltip.style.display = 'block';
            tooltip.classList.add('visible');
            var tooltipHeight = tooltip.offsetHeight;

            // Position: centered horizontally on the pill, above it
            var x = Math.min(Math.max(20, rect.left + rect.width / 2 - 160), window.innerWidth - 340);
            var y = Math.max(20, rect.top - tooltipHeight - 12);

            tooltip.style.left = x + 'px';
            tooltip.style.top = y + 'px';

            // Dim the hovered pill slightly
            var inner = pill.querySelector('[class*="px-5"]');
            if (inner) inner.style.opacity = '0.7';
        }

        pills.forEach(function(pill) {
            var span = pill.querySelector('span');
            if (!span) return;
            var label = span.textContent.replace(/\s+/g, ' ').trim();
            var desc = featureDescriptions[label];
            if (!desc) return;

            var iconSvg = pill.querySelector('svg');

            pill.addEventListener('mouseenter', function() {
                if (isMobile) return;
                showTooltip(pill, label, desc, iconSvg);
            });

            pill.addEventListener('mouseleave', function() {
                if (isMobile) return;
                clearTimeout(hideTimeout);
                hideTimeout = setTimeout(hideTooltip, 80);
            });
        });

        // Also pause scrolling when hovering the section rows
        var rows = premiumSection.querySelectorAll('.relative.w-full');
        rows.forEach(function(row) {
            row.addEventListener('mouseenter', function() {
                var scrollDiv = row.querySelector('[style*="animation"]');
                if (scrollDiv) scrollDiv.style.animationPlayState = 'paused';
            });
            row.addEventListener('mouseleave', function() {
                var scrollDiv = row.querySelector('[style*="animation"]');
                if (scrollDiv) scrollDiv.style.animationPlayState = 'running';
            });
        });
    })();


    /* ── Testimonials Carousel (location pages) ──────────────────────── */
    (function () {
        var sections = document.querySelectorAll('section');
        sections.forEach(function (section) {
            var heading = section.querySelector('h2');
            if (!heading || document.documentElement.lang === 'en' || heading.textContent.indexOf('Clients Say') === -1) return; // EN : titres traduits (« What Our … Clients Say ») ; ces carrousels ne s'activent sur aucune page FR (carrousels inline dans les vues) — même comportement en EN.

            var grid = section.querySelector('.grid.grid-cols-1.lg\\:grid-cols-2');
            if (!grid) return;

            var cards = grid.children;
            if (cards.length < 2) return;

            var prevBtn = section.querySelector('button[aria-label="Previous testimonials"]') || section.querySelector('button[aria-label="Précédent testimonials"]');
            var nextBtn = section.querySelector('button[aria-label="Next testimonials"]') || section.querySelector('button[aria-label="Suivant testimonials"]');
            var dotsContainer = section.querySelector('.flex.justify-center.items-center.gap-3');
            var dots = dotsContainer ? dotsContainer.querySelectorAll('button') : [];

            var currentPage = 0;
            var totalPages = dots.length || 1;

            // Build card groups - each page shows 2 cards on desktop, 1 on mobile
            var allCards = Array.prototype.slice.call(cards);

            function isMobileView() {
                return window.innerWidth < 1024;
            }

            function getCardsPerPage() {
                return isMobileView() ? 1 : 2;
            }

            function getTotalPages() {
                var perPage = getCardsPerPage();
                return Math.ceil(allCards.length / perPage);
            }

            function showPage(page) {
                var perPage = getCardsPerPage();
                var total = getTotalPages();
                if (page < 0) page = total - 1;
                if (page >= total) page = 0;
                currentPage = page;

                allCards.forEach(function (card, i) {
                    var start = page * perPage;
                    var end = start + perPage;
                    if (i >= start && i < end) {
                        card.style.display = '';
                        card.style.opacity = '0';
                        card.style.transform = 'translateX(20px)';
                        setTimeout(function () {
                            card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                            card.style.opacity = '1';
                            card.style.transform = 'translateX(0)';
                        }, 50);
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Update dots
                dots.forEach(function (dot, i) {
                    if (i < total) {
                        dot.style.display = '';
                        if (i === currentPage) {
                            dot.className = 'transition-all duration-300 rounded-full w-3 h-3 bg-[#00AEEF] scale-125';
                        } else {
                            dot.className = 'transition-all duration-300 rounded-full w-2.5 h-2.5 bg-[#0F0F0F]/20 hover:bg-[#0F0F0F]/40';
                        }
                    } else {
                        dot.style.display = 'none';
                    }
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    showPage(currentPage - 1);
                });
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    showPage(currentPage + 1);
                });
            }
            dots.forEach(function (dot, i) {
                dot.addEventListener('click', function () {
                    showPage(i);
                });
            });

            // Initialize
            showPage(0);

            // Auto-rotate every 6 seconds
            var autoRotate = setInterval(function () {
                showPage(currentPage + 1);
            }, 6000);

            section.addEventListener('mouseenter', function () { clearInterval(autoRotate); });
            section.addEventListener('mouseleave', function () {
                autoRotate = setInterval(function () { showPage(currentPage + 1); }, 6000);
            });

            // Handle resize
            window.addEventListener('resize', function () { showPage(currentPage); });
        });
    })();


    /* ── FAQ Accordion (location pages) ──────────────────────────────── */
    (function () {
        if (/^\/(en\/)?services\//.test(window.location.pathname)) return;

        // Accent-insensitive matching (same approach as the services FAQ block):
        // questions are French (sometimes half-English), so match normalized
        // French fragments first with English fallbacks.
        function normalizeText(value) {
            return (value || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[̀-ͯ]/g, '')
                .replace(/[^a-z0-9]+/g, ' ')
                .trim();
        }

        // Answers are server-rendered (lang faq_a* keys); JS only drives the accordion.
        var faqContainers = document.querySelectorAll('.max-w-4xl.mx-auto.bg-white.rounded-2xl.border');
        faqContainers.forEach(function (container) {
            var faqItems = container.querySelectorAll('.border-b');
            faqItems.forEach(function (item) {
                var btn = item.querySelector('button');
                if (!btn) return;

                // Bind each FAQ button only once (shared marker with the other
                // FAQ initializer to prevent double-binding / desynced state).
                if (btn.dataset.faqBound === 'true') return;

                var questionEl = btn.querySelector('h3');
                if (!questionEl) return;

                btn.dataset.faqBound = 'true';

                var chevron = btn.querySelector('svg');
                var answerDiv = item.querySelector('.faq-answer');
                if (!answerDiv) return;
                btn.setAttribute('aria-expanded', 'false');

                var isOpen = false;

                btn.addEventListener('click', function () {
                    isOpen = !isOpen;
                    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

                    if (isOpen) {
                        answerDiv.style.maxHeight = answerDiv.scrollHeight + 'px';
                        if (chevron) {
                            chevron.style.transition = 'transform 0.3s ease';
                            chevron.style.transform = 'rotate(180deg)';
                        }
                        btn.style.backgroundColor = 'rgba(0, 174, 239, 0.05)';
                    } else {
                        answerDiv.style.maxHeight = '0';
                        if (chevron) {
                            chevron.style.transform = 'rotate(0deg)';
                        }
                        btn.style.backgroundColor = '';
                    }
                });
            });
        });
    })();


    /* ── FAQ Accordion (tool pages) ──────────────────────────────────── */
    /* Services Testimonials Carousel */
    (function () {
        if (!/^\/(en\/)?services\//.test(window.location.pathname)) return;

        var sections = document.querySelectorAll('section');
        sections.forEach(function (section) {
            var heading = section.querySelector('h2');
            if (!heading || document.documentElement.lang === 'en' || heading.textContent.indexOf('Les Clients Disent de Nous') === -1) return;

            var grid = section.querySelector('.grid.grid-cols-1.lg\\:grid-cols-2');
            var prevBtn = section.querySelector('button[aria-label="Previous testimonials"]') || section.querySelector('button[aria-label="Precedent testimonials"]') || section.querySelector('button[aria-label="Précédent testimonials"]');
            var nextBtn = section.querySelector('button[aria-label="Next testimonials"]') || section.querySelector('button[aria-label="Suivant testimonials"]');
            var dotsContainer = section.querySelector('.flex.justify-center.items-center.gap-3');
            var cards = grid ? Array.prototype.slice.call(grid.children) : [];
            var currentPage = 0;
            var autoRotate = null;
            var dots = [];

            if (!grid || !prevBtn || !nextBtn || cards.length < 2) return;

            function getCardsPerPage() {
                return Math.min(2, cards.length);
            }

            function getTotalPages() {
                return Math.ceil(cards.length / getCardsPerPage());
            }

            function stopAutoRotate() {
                if (autoRotate) {
                    clearInterval(autoRotate);
                    autoRotate = null;
                }
            }

            function startAutoRotate() {
                stopAutoRotate();
                autoRotate = setInterval(function () {
                    showPage(currentPage + 1);
                }, 6000);
            }

            function buildDots() {
                if (!dotsContainer) return;

                var totalPages = getTotalPages();
                dotsContainer.innerHTML = '';

                for (var i = 0; i < totalPages; i += 1) {
                    var dot = document.createElement('button');
                    dot.type = 'button';
                    dot.setAttribute('aria-label', csT('Aller à la page de témoignages {n}', { n: (i + 1) }));
                    dot.addEventListener('click', (function (pageIndex) {
                        return function () {
                            stopAutoRotate();
                            showPage(pageIndex);
                            startAutoRotate();
                        };
                    })(i));
                    dotsContainer.appendChild(dot);
                }

                dots = Array.prototype.slice.call(dotsContainer.querySelectorAll('button'));
            }

            function updateDots() {
                dots.forEach(function (dot, index) {
                    dot.className = index === currentPage
                        ? 'transition-all duration-300 rounded-full w-3 h-3 bg-[#00AEEF] scale-125'
                        : 'transition-all duration-300 rounded-full w-2.5 h-2.5 bg-[#0F0F0F]/20 hover:bg-[#0F0F0F]/40';
                });
            }

            function showPage(page) {
                var perPage = getCardsPerPage();
                var totalPages = getTotalPages();

                if (page < 0) page = totalPages - 1;
                if (page >= totalPages) page = 0;
                currentPage = page;

                cards.forEach(function (card, index) {
                    var start = page * perPage;
                    var end = start + perPage;
                    var isVisible = index >= start && index < end;

                    card.style.display = isVisible ? '' : 'none';
                    card.setAttribute('aria-hidden', isVisible ? 'false' : 'true');

                    if (!isVisible) return;

                    card.style.opacity = '0';
                    card.style.transform = 'translateX(20px)';
                    setTimeout(function () {
                        card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                        card.style.opacity = '1';
                        card.style.transform = 'translateX(0)';
                    }, 30);
                });

                updateDots();
            }

            if (section.dataset.serviceTestimonialsBound !== 'true') {
                prevBtn.addEventListener('click', function () {
                    stopAutoRotate();
                    showPage(currentPage - 1);
                    startAutoRotate();
                });

                nextBtn.addEventListener('click', function () {
                    stopAutoRotate();
                    showPage(currentPage + 1);
                    startAutoRotate();
                });

                section.addEventListener('mouseenter', stopAutoRotate);
                section.addEventListener('mouseleave', startAutoRotate);
                section.dataset.serviceTestimonialsBound = 'true';
            }

            buildDots();
            showPage(0);
            startAutoRotate();
        });
    })();


    /* Services FAQ Accordion */
    (function () {
        if (!/^\/(en\/)?services\//.test(window.location.pathname)) return;

        function normalizeText(value) {
            return (value || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, ' ')
                .trim();
        }

        function matchesQuestion(questionText, fragments) {
            return fragments.every(function (fragment) {
                return questionText.indexOf(fragment) !== -1;
            });
        }

        // Answers are server-rendered (lang faq_a* keys); JS only drives the accordion.

        function closeItem(item, button, chevron, answerDiv) {
            item.dataset.open = 'false';
            answerDiv.style.maxHeight = '0';
            if (chevron) {
                chevron.style.transition = 'transform 0.3s ease';
                chevron.style.transform = 'rotate(0deg)';
            }
            button.style.backgroundColor = '';
            button.setAttribute('aria-expanded', 'false');
        }

        function openItem(item, button, chevron, answerDiv) {
            item.dataset.open = 'true';
            button.setAttribute('aria-expanded', 'true');
            answerDiv.style.maxHeight = answerDiv.scrollHeight + 'px';
            if (chevron) {
                chevron.style.transition = 'transform 0.3s ease';
                chevron.style.transform = 'rotate(180deg)';
            }
            button.style.backgroundColor = 'rgba(0, 174, 239, 0.05)';
        }

        var faqContainers = document.querySelectorAll('.max-w-4xl.mx-auto.bg-white.rounded-2xl.border');
        faqContainers.forEach(function (container) {
            var faqItems = container.querySelectorAll('.border-b');

            faqItems.forEach(function (item) {
                var btn = item.querySelector('button');
                if (!btn || btn.dataset.faqBound === 'true') return;

                var questionEl = btn.querySelector('h3');
                if (!questionEl) return;

                var chevron = btn.querySelector('svg');
                var answerDiv = item.querySelector('.faq-answer');

                if (!answerDiv) return;

                closeItem(item, btn, chevron, answerDiv);
                btn.dataset.faqBound = 'true';

                btn.addEventListener('click', function () {
                    var shouldOpen = item.dataset.open !== 'true';

                    faqItems.forEach(function (otherItem) {
                        var otherBtn = otherItem.querySelector('button');
                        var otherChevron = otherBtn ? otherBtn.querySelector('svg') : null;
                        var otherAnswerDiv = otherItem.querySelector('.faq-answer');
                        if (!otherBtn || !otherAnswerDiv) return;
                        closeItem(otherItem, otherBtn, otherChevron, otherAnswerDiv);
                    });

                    if (shouldOpen) {
                        openItem(item, btn, chevron, answerDiv);
                    }
                });
            });
        });
    })();


    /* Tool FAQ Accordion */
    (function () {
        if (!/^\/(en\/tools|outils)\//.test(window.location.pathname)) return;

        var faqAnswers = document.querySelectorAll('.faq-answer');
        if (!faqAnswers.length) return;

        faqAnswers.forEach(function (answer, index) {
            var btn = answer.previousElementSibling;
            if (!btn || btn.tagName !== 'BUTTON') return;

            var chevron = btn.querySelector('svg');

            // Expose the accordion state to assistive technologies (same contract as
            // the service / city FAQ accordion): aria-controls + aria-expanded.
            if (!answer.id) answer.id = 'tool-faq-answer-' + (index + 1);
            btn.setAttribute('aria-controls', answer.id);
            btn.setAttribute('aria-expanded', answer.classList.contains('hidden') ? 'false' : 'true');

            btn.addEventListener('click', function () {
                var isHidden = answer.classList.contains('hidden');
                btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');

                if (isHidden) {
                    answer.classList.remove('hidden');
                    if (chevron) {
                        chevron.style.transition = 'transform 0.3s ease';
                        chevron.style.transform = 'rotate(180deg)';
                    }
                    btn.style.backgroundColor = 'rgba(0, 174, 239, 0.05)';
                } else {
                    answer.classList.add('hidden');
                    if (chevron) {
                        chevron.style.transform = 'rotate(0deg)';
                    }
                    btn.style.backgroundColor = '';
                }
            });
        });
    })();


    /* ── Case-study screenshot tabs (our-work pages) ─────────────────── */
    /* The per-tab screenshot assets from the original site were not exported,
     * so the tabs only reflect the active selection state. */
    (function () {
        if (!/^\/(en\/our-work|realisations)\//.test(window.location.pathname)) return;

        var containers = document.querySelectorAll('div.flex.justify-center.gap-2.mb-8.flex-wrap');
        containers.forEach(function (container) {
            var btns = container.querySelectorAll('button');
            if (btns.length < 2) return;

            btns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    btns.forEach(function (b) {
                        b.classList.remove('bg-[#00AEEF]', 'text-white', 'shadow-md');
                        b.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
                    });
                    btn.classList.add('bg-[#00AEEF]', 'text-white', 'shadow-md');
                    btn.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
                });
            });
        });
    })();


    /* ── Retainer Social Media Toggle (location pages) ───────────────── */
    (function () {
        // Find retainer toggle button by text content (FR or EN)
        var allButtons = document.querySelectorAll('button');
        var toggleBtn = null;
        // 'social' = original retainer add-on; 'local' = /services/seo-maroc,
        // whose label was rewritten to « Inclure le Référencement Local » and
        // therefore never bound (dead toggle).
        var variant = 'social';
        allButtons.forEach(function (btn) {
            if (btn.id) return;
            // Case/accent-insensitive: city pages say « Inclut les Réseaux
            // Sociaux » or « Inclure les réseaux sociaux », which the old exact
            // match missed (dead toggle on 15 city pages).
            var txt = btn.textContent.toLowerCase().normalize('NFD')
                .replace(/[̀-ͯ]/g, '').replace(/\s+/g, ' ').trim();
            if (txt.length > 60) return;
            var inc = txt.indexOf('inclu') !== -1;
            if (txt.indexOf('include social media') !== -1 || (inc && txt.indexOf('reseaux sociaux') !== -1)) {
                toggleBtn = btn;
                variant = 'social';
            } else if (inc && txt.indexOf('referencement local') !== -1) {
                toggleBtn = btn;
                variant = 'local';
            }
        });
        if (!toggleBtn) return;

        // Find the retainer card container
        var retainerCard = toggleBtn.closest('.relative.bg-white.rounded-\\[32px\\]') || toggleBtn.closest('[class*="bg-white"][class*="rounded-[32px]"]');
        if (!retainerCard) {
            // Try finding by walking up
            var el = toggleBtn.parentElement;
            while (el) {
                if (el.classList.contains('bg-white') && el.className.indexOf('rounded-[32px]') !== -1) {
                    retainerCard = el;
                    break;
                }
                el = el.parentElement;
            }
        }
        if (!retainerCard) return;

        var innerCard = retainerCard.querySelector('[class*="rounded-[20px]"]');
        var toggleTrack = toggleBtn.querySelector('[class*="rounded-full"][class*="bg-black/20"]') ||
                          toggleBtn.querySelector('div.relative.rounded-full');
        var toggleDot = toggleTrack ? toggleTrack.querySelector('.absolute.rounded-full.bg-white') : null;
        var toggleText = toggleBtn.querySelector('span');
        var infinityIcon = retainerCard.querySelector('.lucide-infinity') ||
                          retainerCard.querySelector('svg path[d*="M6 16c5 0 7-8"]');
        if (infinityIcon && infinityIcon.tagName !== 'svg') infinityIcon = infinityIcon.closest('svg');
        var iconWrap = infinityIcon ? infinityIcon.parentElement : null;
        var titleH3 = retainerCard.querySelector('h3, .hd-3');
        var descP = retainerCard.querySelector('.text-black\\/70, p.text-black\\/70') ||
                    retainerCard.querySelector('p[class*="text-black/70"]');
        if (!descP) {
            var allP = retainerCard.querySelectorAll('p');
            allP.forEach(function(p) {
                if (p.textContent.indexOf('Perfect for businesses') !== -1 || p.textContent.indexOf('Parfait pour les entreprises') !== -1) descP = p;
            });
        }

        var featuresContainer = innerCard ? innerCard.querySelector('.divide-y') : null;

        var isActive = false;

        // Social features HTML to inject
        var socialFeaturesHTML = '<div class="retainer-social-features" style="display:none">' +
            '<div class="flex items-start gap-3 py-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-share2 w-5 h-5 text-[var(--color-primary-orange)] mt-0.5 flex-shrink-0"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"></line><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"></line></svg><span class="text-[var(--color-primary-orange)]">' + csT('Gestion professionnelle des réseaux sociaux') + '</span></div>' +
            '<div class="flex items-start gap-3 py-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sparkles w-5 h-5 text-[var(--color-primary-orange)] mt-0.5 flex-shrink-0"><path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path><path d="M20 2v4"></path><path d="M22 4h-4"></path><circle cx="4" cy="20" r="2"></circle></svg><span class="text-[var(--color-primary-orange)]">' + csT('Création de contenu pour toutes les plateformes') + '</span></div>' +
            '<div class="flex items-start gap-3 py-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar w-5 h-5 text-[var(--color-primary-orange)] mt-0.5 flex-shrink-0"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg><span class="text-[var(--color-primary-orange)]">' + csT('Publication stratégique & planification') + '</span></div>' +
            '<div class="flex items-start gap-3 py-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-column w-5 h-5 text-[var(--color-primary-orange)] mt-0.5 flex-shrink-0"><path d="M3 3v16a2 2 0 0 0 2 2h16"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg><span class="text-[var(--color-primary-orange)]">' + csT('Rapports mensuels d\'analytique & croissance') + '</span></div>' +
            '</div>';

        var variantCopy = {
            social: { badge: '+Social', descOn: 'Transformation digitale complète avec gestion des réseaux sociaux et stratégie de contenu.' },
            local: { badge: '+Local', descOn: 'Accompagnement SEO complet avec référencement local : Google Business Profile, pages villes, avis et suivi des positions locales.' }
        }[variant];
        if (variant === 'local') {
            socialFeaturesHTML = '<div class="retainer-social-features" style="display:none">' +
                '<div class="flex items-start gap-3 py-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[var(--color-primary-orange)] mt-0.5 flex-shrink-0"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg><span class="text-[var(--color-primary-orange)]">' + csT('Pages locales « service + ville » optimisées') + '</span></div>' +
                '<div class="flex items-start gap-3 py-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[var(--color-primary-orange)] mt-0.5 flex-shrink-0"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20"></path></svg><span class="text-[var(--color-primary-orange)]">' + csT('Citations et cohérence NAP dans les annuaires marocains') + '</span></div>' +
                '<div class="flex items-start gap-3 py-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[var(--color-primary-orange)] mt-0.5 flex-shrink-0"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path></svg><span class="text-[var(--color-primary-orange)]">' + csT('Collecte et gestion des avis Google') + '</span></div>' +
                '<div class="flex items-start gap-3 py-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-[var(--color-primary-orange)] mt-0.5 flex-shrink-0"><path d="M3 3v16a2 2 0 0 0 2 2h16"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg><span class="text-[var(--color-primary-orange)]">' + csT('Suivi des positions dans le pack local Google Maps') + '</span></div>' +
                '</div>';
        }
        // Original description, restored when the add-on is switched off.
        var descOff = descP ? descP.textContent : '';

        // Inject social features at the top of the features container
        if (featuresContainer && !featuresContainer.querySelector('.retainer-social-features')) {
            featuresContainer.insertAdjacentHTML('afterbegin', socialFeaturesHTML);
        }

        var socialFeatures = featuresContainer ? featuresContainer.querySelector('.retainer-social-features') : null;

        // Fix toggle button styling to match home page
        toggleBtn.className = 'flex items-center rounded-full transition-all duration-400 ease-out gap-0 p-0 bg-transparent';
        toggleBtn.style.marginTop = '9px';
        if (toggleTrack) {
            toggleTrack.className = 'relative rounded-full transition-all duration-400 ease-out w-14 h-7 bg-black/20';
        }
        if (toggleDot) {
            toggleDot.className = 'absolute top-0.5 w-6 h-6 rounded-full bg-white transition-all duration-400 ease-out left-0.5';
        }
        if (toggleText) {
            toggleText.className = 'text-sm whitespace-nowrap overflow-hidden transition-all duration-400 ease-out ml-2';
        }

        toggleBtn.addEventListener('click', function () {
            isActive = !isActive;

            if (isActive) {
                // Activate social
                if (innerCard) {
                    innerCard.style.borderColor = 'var(--color-primary-orange)';
                    innerCard.style.borderWidth = '2px';
                }
                if (toggleTrack) {
                    toggleTrack.classList.remove('bg-black/20');
                    toggleTrack.classList.add('bg-[var(--color-primary-orange)]');
                    toggleTrack.style.boxShadow = 'rgba(0, 174, 239, 0.4) 0px 0px 12px, rgba(0, 174, 239, 0.2) 0px 0px 24px';
                    // Force the orange background via inline style as fallback
                    toggleTrack.style.backgroundColor = 'var(--color-primary-orange)';
                }
                if (toggleDot) {
                    toggleDot.classList.remove('left-0.5');
                    toggleDot.classList.add('left-7');
                }
                if (toggleText) {
                    toggleText.style.opacity = '0';
                    toggleText.style.width = '0';
                    toggleText.style.marginLeft = '0';
                }
                if (titleH3) {
                    if (!titleH3.querySelector('.retainer-social-badge')) {
                        titleH3.insertAdjacentHTML('beforeend', ' <span class="retainer-social-badge text-[var(--color-primary-orange)]">' + variantCopy.badge + '</span>');
                    }
                }
                if (descP) {
                    descP.textContent = csT(variantCopy.descOn);
                }
                if (socialFeatures) {
                    socialFeatures.style.display = '';
                }
            } else {
                // Deactivate social
                if (innerCard) {
                    innerCard.style.borderColor = 'transparent';
                }
                if (toggleTrack) {
                    toggleTrack.classList.add('bg-black/20');
                    toggleTrack.classList.remove('bg-[var(--color-primary-orange)]');
                    toggleTrack.style.boxShadow = 'none';
                    toggleTrack.style.backgroundColor = '';
                }
                if (toggleDot) {
                    toggleDot.classList.add('left-0.5');
                    toggleDot.classList.remove('left-7');
                }
                if (toggleText) {
                    toggleText.style.opacity = '1';
                    toggleText.style.width = 'auto';
                    toggleText.style.marginLeft = '';
                    toggleText.classList.add('ml-2');
                }
                var badge = titleH3 ? titleH3.querySelector('.retainer-social-badge') : null;
                if (badge) badge.remove();
                if (descP) {
                    descP.textContent = descOff || csT('Parfait pour les entreprises ayant besoin de fonctionnalités IA continues, de tableaux de bord et d\'améliorations de site web.');
                }
                if (socialFeatures) {
                    socialFeatures.style.display = 'none';
                }
            }
        });
    })();


    /* ── Count-Up Animation for .count-up elements (service hero stats) ── */
    (function () {
        var countEls = document.querySelectorAll('.count-up[data-target]');
        if (!countEls.length) return;

        function animateCountUp(el, target) {
            var duration = 2000;
            var suffix = el.getAttribute('data-suffix') || '+';
            var increment = target / (duration / 16);
            var current = 0;
            var timer = setInterval(function () {
                current += increment;
                if (current >= target) {
                    el.textContent = target + suffix;
                    clearInterval(timer);
                } else {
                    el.textContent = Math.floor(current) + suffix;
                }
            }, 16);
        }

        if ('IntersectionObserver' in window) {
            countEls.forEach(function (el) {
                var animated = false;
                var obs = new IntersectionObserver(function (entries) {
                    if (entries[0].isIntersecting && !animated) {
                        animated = true;
                        animateCountUp(el, parseInt(el.getAttribute('data-target'), 10));
                        obs.disconnect();
                    }
                }, {threshold: 0.1});
                obs.observe(el);
            });
        } else {
            countEls.forEach(function (el) {
                el.textContent = el.getAttribute('data-target') + (el.getAttribute('data-suffix') || '+');
            });
        }
    })();

    /* ── Count-Up Animation (location + service pages) ───────────────── */
    (function () {
        // Find all spans that contain "0" and are followed by "+ Leads" or "+ Clients"
        var statSpans = document.querySelectorAll('span.font-semibold');

        statSpans.forEach(function (parentSpan) {
            var innerSpan = parentSpan.querySelector('span');
            if (!innerSpan) return;

            var text = parentSpan.textContent.trim();
            var isLeads = text.indexOf('+ Leads') !== -1;
            var isClients = text.indexOf('+ Clients') !== -1;

            if (!isLeads && !isClients) return;
            if (innerSpan.textContent.trim() !== '0') return;

            // Determine target value from page slug
            var slug = window.location.pathname.replace(/^\//, '').replace(/\/$/, '');
            var targetValue = 0;

            // Location page metrics (leads: 150-500, clients: 25-50)
            var cityMetrics = {
                'web-development/abudhabi': {leads: 180, clients: 28},
                'web-development/amsterdam': {leads: 220, clients: 32},
                'web-development/austin': {leads: 250, clients: 35},
                'web-development/barcelona': {leads: 200, clients: 30},
                'web-development/berlin': {leads: 230, clients: 33},
                'web-development/boston': {leads: 240, clients: 34},
                'web-development/brussels': {leads: 190, clients: 29},
                'web-development/cairo': {leads: 170, clients: 27},
                'web-development/casablanca': {leads: 200, clients: 30},
                'web-development/chicago': {leads: 260, clients: 36},
                'web-development/copenhagen': {leads: 210, clients: 31},
                'web-development/denver': {leads: 230, clients: 33},
                'web-development/dubai': {leads: 280, clients: 38},
                'web-development/dublin': {leads: 200, clients: 30},
                'web-development/lagos': {leads: 180, clients: 27},
                'web-development/lisbon': {leads: 190, clients: 29},
                'web-development/london': {leads: 300, clients: 40},
                'web-development/los-angeles': {leads: 320, clients: 42},
                'web-development/madrid': {leads: 210, clients: 31},
                'web-development/marrakech': {leads: 160, clients: 26},
                'web-development/milan': {leads: 210, clients: 31},
                'web-development/new-york': {leads: 350, clients: 45},
                'web-development/paris': {leads: 270, clients: 37},
                'web-development/rabat': {leads: 160, clients: 26},
                'web-development/rome': {leads: 200, clients: 30},
                'web-development/san-francisco': {leads: 290, clients: 39},
                'web-development/seattle': {leads: 250, clients: 35},
                'web-development/stockholm': {leads: 210, clients: 31},
                'web-development/tangier': {leads: 150, clients: 25},
                'web-development/tel-aviv': {leads: 240, clients: 34},
                'web-development/toronto': {leads: 260, clients: 36},
                'web-development/tunis': {leads: 160, clients: 26},
                'web-development/vancouver': {leads: 230, clients: 33},
                'web-development/worldwide': {leads: 500, clients: 50},
                'web-development/zurich': {leads: 220, clients: 32}
            };

            // Service page metrics (leads: 200-600, clients: 25-45)
            var serviceMetrics = {
                'services/ecommerce-website-development': {leads: 450, clients: 38},
                'services/edtech-platform-development': {leads: 380, clients: 35},
                'services/education-website-development': {leads: 420, clients: 37},
                'services/fintech-platform-development': {leads: 350, clients: 32},
                'services/fintech-website-development': {leads: 340, clients: 30},
                'services/healthcare-website-development': {leads: 360, clients: 33},
                'services/immigration-consultancy-website-development': {leads: 280, clients: 28},
                'services/language-school-website-development': {leads: 300, clients: 30},
                'services/online-course-platform-development': {leads: 400, clients: 36},
                'services/real-estate-website-development': {leads: 320, clients: 32},
                'services/saas-platform-development': {leads: 500, clients: 40},
                'services/study-abroad-website-development': {leads: 380, clients: 35},
                'services/telemedicine-website-development': {leads: 340, clients: 31},
                'services/university-website-development': {leads: 440, clients: 38}
            };

            var metrics = cityMetrics[slug] || serviceMetrics[slug];
            if (!metrics) {
                // Fallback: try matching partial slug
                for (var key in cityMetrics) {
                    if (slug.indexOf(key.split('/')[1]) !== -1) {
                        metrics = cityMetrics[key];
                        break;
                    }
                }
                if (!metrics) {
                    for (var key2 in serviceMetrics) {
                        if (slug.indexOf(key2.split('/')[1]) !== -1) {
                            metrics = serviceMetrics[key2];
                            break;
                        }
                    }
                }
            }

            if (!metrics) {
                // Default fallback
                metrics = {leads: 250, clients: 30};
            }

            targetValue = isLeads ? metrics.leads : metrics.clients;

            // Animate on scroll into view
            var animated = false;
            var observer = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting && !animated) {
                    animated = true;
                    animateCount(innerSpan, targetValue);
                    observer.disconnect();
                }
            }, {threshold: 0.1});

            observer.observe(parentSpan);
        });

        function animateCount(el, target) {
            var duration = 2000;
            var increment = target / (duration / 16);
            var current = 0;
            var timer = setInterval(function () {
                current += increment;
                if (current >= target) {
                    el.textContent = target.toLocaleString();
                    clearInterval(timer);
                } else {
                    el.textContent = Math.floor(current).toLocaleString();
                }
            }, 16);
        }
    })();

    /* ── Count-Up Animation for static trust stats (location pages) ──── */
    (function () {
        // Matches spans like "50+ Projets Livrés", "100+ Prospects", "35+ Clients"
        var trustStatSpans = document.querySelectorAll('span.font-semibold.whitespace-nowrap');
        if (!trustStatSpans.length) return;

        var statPattern = /^(\d+)\+\s+(.+)$/;

        trustStatSpans.forEach(function (span) {
            var text = span.textContent.trim();
            var match = text.match(statPattern);
            if (!match) return;

            var target = parseInt(match[1], 10);
            var label = match[2];

            // Set initial state
            span.textContent = '0+ ' + label;

            var animated = false;
            var observer = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting && !animated) {
                    animated = true;
                    var duration = 2000;
                    var increment = target / (duration / 16);
                    var current = 0;
                    var timer = setInterval(function () {
                        current += increment;
                        if (current >= target) {
                            span.textContent = target + '+ ' + label;
                            clearInterval(timer);
                        } else {
                            span.textContent = Math.floor(current) + '+ ' + label;
                        }
                    }, 16);
                    observer.disconnect();
                }
            }, {threshold: 0.1});

            observer.observe(span);
        });
    })();

    // CTA marquee pause/play (partials/cta-marquee): toggles .is-paused on the
    // wrapper, which sets animation-play-state on the pill tracks and logo glow.
    document.querySelectorAll('[data-cta-marquee-toggle]').forEach(function (btn) {
        var root = btn.closest('[data-cta-marquee]');
        if (!root) return;
        btn.addEventListener('click', function () {
            var paused = root.classList.toggle('is-paused');
            btn.setAttribute('aria-label', btn.getAttribute(paused ? 'data-label-play' : 'data-label-pause'));
        });
    });

    // Project card play/pause (our-work grid): the round button over each
    // video mirrors its real state (pause icon while playing) and toggles it.
    document.querySelectorAll('[data-video-toggle]').forEach(function (btn) {
        var video = btn.parentElement.querySelector('video');
        if (!video) return;
        function sync() {
            var playing = !video.paused && !video.ended;
            btn.classList.toggle('is-playing', playing);
            btn.setAttribute('aria-label', btn.getAttribute(playing ? 'data-label-pause' : 'data-label-play'));
        }
        video.addEventListener('play', sync);
        video.addEventListener('pause', sync);
        sync();
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (video.paused) {
                video.removeAttribute('data-user-paused');
                if (!video.getAttribute('src') && video.getAttribute('data-src')) {
                    video.src = video.getAttribute('data-src');
                }
                video.muted = true;
                var attempt = video.play();
                if (attempt && typeof attempt.catch === 'function') attempt.catch(function () {});
            } else {
                video.setAttribute('data-user-paused', '');
                video.pause();
            }
        });
    });

    // Showcase video autoplay
    // The muted attribute alone is not always enough for Chrome/Safari to grant
    // autoplay, so set the property explicitly and play once the video is in view.
    // Videos ship with data-src + preload="none": the MP4 (0.7–1.8 MB each) is only
    // requested when the video approaches the viewport, instead of at page load.
    // prefers-reduced-motion: the first frame is shown with native controls, no autoplay.
    (function () {
        var videos = document.querySelectorAll('video[autoplay]');
        if (!videos.length) return;

        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function load(video) {
            var src = video.getAttribute('data-src');
            if (!src || video.getAttribute('src')) return;
            if (reduceMotion) {
                video.removeAttribute('autoplay');
                video.autoplay = false;
                video.preload = 'metadata';
                video.controls = true;
            } else {
                video.preload = 'auto';
            }
            video.src = src;
        }

        function play(video) {
            // data-user-paused: set by the card play/pause button — don't
            // restart a video the visitor stopped when it scrolls back in.
            if (reduceMotion || video.hasAttribute('data-user-paused')) return;
            video.muted = true;
            video.defaultMuted = true;
            var attempt = video.play();
            if (attempt && typeof attempt.catch === 'function') {
                attempt.catch(function () {});
            }
        }

        if (!('IntersectionObserver' in window)) {
            Array.prototype.forEach.call(videos, function (video) {
                load(video);
                play(video);
            });
            return;
        }

        var loader = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    load(entry.target);
                    loader.unobserve(entry.target);
                }
            });
        }, {rootMargin: '300px 0px'});

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    load(entry.target);
                    play(entry.target);
                } else {
                    entry.target.pause();
                }
            });
        }, {threshold: 0.25});

        Array.prototype.forEach.call(videos, function (video) {
            video.muted = true;
            video.defaultMuted = true;
            loader.observe(video);
            observer.observe(video);
        });
    })();

})();

/* ═══════════════════════════════════════════════════════════════════════
   Floating actions — WhatsApp bubble + back-to-top
   ───────────────────────────────────────────────────────────────────────
   Markup: resources/views/frontoffice/partials/floating-actions.blade.php
   Styles: public/css/components.css → "Floating action buttons"

   The back-to-top button reveals itself past one viewport of scrolling and
   draws a progress ring showing how far down the page the reader is.
   ═══════════════════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    function init() {
        var stack = document.querySelector('.fab-stack');
        if (!stack) { return; }

        var btn = document.getElementById('backToTop');
        var wa = stack.querySelector('.fab--whatsapp');
        var bar = stack.querySelector('.fab-progress__bar');
        var RING = 125.66; // 2πr, r=20 — matches stroke-dasharray in the CSS

        // Stagger the WhatsApp entrance slightly so it reads as deliberate.
        if (wa) {
            setTimeout(function () { wa.classList.add('is-ready'); }, 450);
        }

        if (!btn) { return; }

        var reduce = window.matchMedia &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var ticking = false;
        var shown = false;

        function update() {
            ticking = false;

            var y = window.pageYOffset || document.documentElement.scrollTop || 0;
            var docH = Math.max(
                document.body.scrollHeight, document.documentElement.scrollHeight,
                document.body.offsetHeight, document.documentElement.offsetHeight
            );
            var scrollable = docH - window.innerHeight;

            // Reveal after roughly one screen of scrolling.
            var should = y > Math.min(window.innerHeight * 0.7, 600);
            if (should !== shown) {
                shown = should;
                btn.classList.toggle('is-visible', shown);
            }

            if (bar) {
                var pct = scrollable > 0 ? Math.min(1, Math.max(0, y / scrollable)) : 0;
                bar.style.strokeDashoffset = (RING * (1 - pct)).toFixed(2);
            }
        }

        function onScroll() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });
        update();

        btn.addEventListener('click', function () {
            // html{scroll-behavior:smooth} is already set globally, but pass the
            // behaviour explicitly so this works if that rule ever changes.
            window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });

            // Move focus to the top of the document for keyboard/screen-reader
            // users — scrolling alone leaves focus stranded down the page.
            var target = document.querySelector('main') || document.body;
            var hadTabIndex = target.hasAttribute('tabindex');
            if (!hadTabIndex) { target.setAttribute('tabindex', '-1'); }
            target.focus({ preventScroll: true });
            if (!hadTabIndex) {
                target.addEventListener('blur', function handler() {
                    target.removeAttribute('tabindex');
                    target.removeEventListener('blur', handler);
                });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

/* ═══════════════════════════════════════════════════════════════════════
   Promo ads — offer countdown + sticky bottom bar
   ───────────────────────────────────────────────────────────────────────
   Markup: frontoffice/partials/promo-offer.blade.php
           frontoffice/partials/promo-sticky-bar.blade.php
   Styles: public/css/components.css → "Offer / promo ads"

   The deadline comes from the server (end of the current month) via
   data-promo-deadline. It is NOT regenerated client-side — when it passes,
   the countdown stops at zero rather than resetting to manufacture urgency.
   ═══════════════════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    var DISMISS_KEY = 'cs_promo_bar_dismissed_until';

    function pad(n) {
        return (n < 10 ? '0' : '') + n;
    }

    /* ── Countdown on the hero offer strip ──────────────────────────── */
    function initCountdown() {
        var root = document.querySelector('[data-promo-deadline]');
        if (!root) { return; }

        var end = Date.parse(root.getAttribute('data-promo-deadline'));
        if (isNaN(end)) { return; }

        var elD = root.querySelector('[data-promo-days]');
        var elH = root.querySelector('[data-promo-hours]');
        var elM = root.querySelector('[data-promo-mins]');
        var elS = root.querySelector('[data-promo-secs]');
        if (!elD || !elH || !elM || !elS) { return; }

        var timer = null;

        function tick() {
            var left = end - Date.now();

            if (left <= 0) {
                elD.textContent = elH.textContent = elM.textContent = elS.textContent = '00';
                if (timer) { clearInterval(timer); }
                return;
            }

            var s = Math.floor(left / 1000);
            elD.textContent = pad(Math.floor(s / 86400));
            elH.textContent = pad(Math.floor(s % 86400 / 3600));
            elM.textContent = pad(Math.floor(s % 3600 / 60));
            elS.textContent = pad(s % 60);
        }

        tick();
        timer = setInterval(tick, 1000);
    }

    /* ── Sticky bottom bar ──────────────────────────────────────────── */
    function initBar() {
        var bar = document.getElementById('promoBar');
        if (!bar) { return; }

        // Respect an earlier dismissal.
        try {
            var until = parseInt(window.localStorage.getItem(DISMISS_KEY) || '0', 10);
            if (until && Date.now() < until) { return; }
        } catch (e) { /* localStorage unavailable (private mode) — show the bar */ }

        bar.hidden = false;

        var shown = false;
        var ticking = false;

        function update() {
            ticking = false;
            if (shown) { return; }

            var y = window.pageYOffset || document.documentElement.scrollTop || 0;
            if (y > Math.min(window.innerHeight * 0.6, 520)) {
                shown = true;
                bar.classList.add('is-visible');
                // Lift the floating buttons so the bar never covers them.
                document.body.classList.add('has-promo-bar');
                window.removeEventListener('scroll', onScroll);
            }
        }

        function onScroll() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        update();

        var close = document.getElementById('promoBarClose');
        if (close) {
            close.addEventListener('click', function () {
                bar.classList.remove('is-visible');
                document.body.classList.remove('has-promo-bar');
                window.removeEventListener('scroll', onScroll);

                // Remember for a week so it does not nag on every visit.
                try {
                    window.localStorage.setItem(
                        DISMISS_KEY, String(Date.now() + 7 * 24 * 60 * 60 * 1000)
                    );
                } catch (e) { /* ignore */ }

                setTimeout(function () { bar.hidden = true; }, 500);
            });
        }
    }

    /* ── Offer pop-up (Temu-style) ──────────────────────────────────────
       Shown after a short delay. Once the visitor closes it, it stays gone
       until they have navigated PAGES_BEFORE_REOPEN more pages — the counter
       lives in sessionStorage, so it also resets when the tab is closed.
       ─────────────────────────────────────────────────────────────────── */
    function initPopup() {
        var modal = document.getElementById('promoModal');
        if (!modal) { return; }

        var PAGES_KEY = 'cs_promo_modal_pages';   // pages viewed since dismissal
        var CLOSED_KEY = 'cs_promo_modal_closed'; // '1' while suppressed
        var PAGES_BEFORE_REOPEN = 5;
        var OPEN_DELAY = 1200;

        var store = null;
        try { store = window.sessionStorage; } catch (e) { /* private mode */ }

        function get(key) {
            try { return store ? store.getItem(key) : null; } catch (e) { return null; }
        }
        function set(key, val) {
            try { if (store) { store.setItem(key, val); } } catch (e) { /* ignore */ }
        }

        /* Count this page view and decide whether the pop-up may open. */
        function isSuppressed() {
            if (get(CLOSED_KEY) !== '1') { return false; }

            var seen = parseInt(get(PAGES_KEY) || '0', 10) + 1;

            if (seen >= PAGES_BEFORE_REOPEN) {
                // Quota reached — clear the block so the offer shows again.
                set(CLOSED_KEY, '0');
                set(PAGES_KEY, '0');
                return false;
            }

            set(PAGES_KEY, String(seen));
            return true;
        }

        if (isSuppressed()) { return; }

        var lastFocus = null;

        function open() {
            lastFocus = document.activeElement;
            modal.hidden = false;
            // Two rAFs: the browser lays out the un-hidden modal on its own
            // schedule, then the class writes land on the NEXT frame — the
            // transition still starts from the hidden state, without the old
            // `void offsetWidth` forced synchronous reflow (~117 ms on this
            // DOM). Focus follows one more frame later, against clean layout.
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    modal.classList.add('is-visible');
                    document.body.classList.add('has-promo-modal');
                    // Focus the dialog itself rather than the CTA: screen
                    // readers announce its title, and the CTA no longer opens
                    // with a keyboard focus ring. Tab moves into the controls.
                    requestAnimationFrame(function () {
                        var dlg = modal.querySelector('.promo-modal__dialog');
                        if (dlg) { dlg.focus({ preventScroll: true }); }
                    });
                });
            });

            document.addEventListener('keydown', onKeydown);
        }

        function close() {
            modal.classList.remove('is-visible');
            document.body.classList.remove('has-promo-modal');
            document.removeEventListener('keydown', onKeydown);

            // Suppress until PAGES_BEFORE_REOPEN more pages have been viewed.
            set(CLOSED_KEY, '1');
            set(PAGES_KEY, '0');

            if (lastFocus && typeof lastFocus.focus === 'function') { lastFocus.focus(); }

            setTimeout(function () { modal.hidden = true; }, 400);
        }

        function onKeydown(e) {
            if (e.key === 'Escape' || e.keyCode === 27) { close(); return; }
            // aria-modal="true" promises that focus stays in the dialog: keep Tab /
            // Shift+Tab cycling between its focusable elements.
            if (e.key === 'Tab' || e.keyCode === 9) {
                var focusables = Array.prototype.filter.call(
                    modal.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])'),
                    function (el) { return el.offsetParent !== null; }
                );
                if (!focusables.length) { e.preventDefault(); return; }
                var first = focusables[0], last = focusables[focusables.length - 1];
                var active = document.activeElement;
                if (e.shiftKey && (active === first || !modal.contains(active))) {
                    e.preventDefault(); last.focus();
                } else if (!e.shiftKey && (active === last || !modal.contains(active))) {
                    e.preventDefault(); first.focus();
                }
            }
        }

        var closers = modal.querySelectorAll('[data-promo-close]');
        for (var i = 0; i < closers.length; i++) {
            closers[i].addEventListener('click', close);
        }

        // Following the CTA counts as a dismissal — don't re-nag on the
        // quote page.
        // The project-type "slots" lead to the same quote page.
        var ctaLinks = modal.querySelectorAll('.promo-modal__cta, .promo-modal__slot');
        for (var j = 0; j < ctaLinks.length; j++) {
            ctaLinks[j].addEventListener('click', function () {
                set(CLOSED_KEY, '1');
                set(PAGES_KEY, '0');
            });
        }

        // Arm the OPEN_DELAY timer on the FIRST user interaction instead of
        // unconditionally: a full-viewport repaint ~1.2 s into an idle load
        // was dominating Speed Index and LCP in lab traces, where no
        // interaction ever happens. Real visitors move/scroll within seconds,
        // so the popup timing feels unchanged.
        var armed = false;
        var ARM_EVENTS = ['pointerdown', 'touchstart', 'keydown', 'scroll', 'mousemove'];

        function arm() {
            if (armed) { return; }
            armed = true;
            ARM_EVENTS.forEach(function (ev) { window.removeEventListener(ev, arm, true); });
            setTimeout(open, OPEN_DELAY);
        }
        ARM_EVENTS.forEach(function (ev) {
            window.addEventListener(ev, arm, { passive: true, capture: true });
        });
    }

    function init() {
        initCountdown();
        initPopup();
        initBar();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

/* Link cards: the title's .stretched-link::after covers the card, but inner
   layers with their own z-index (relative z-10 wrappers) sit above it. */
document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0) { return; }
    var card = e.target.closest && e.target.closest('.card-link');
    if (!card || e.target.closest('a, button, input, select, textarea, label')) { return; }
    var link = card.querySelector('a.stretched-link');
    if (!link) { return; }
    if (e.ctrlKey || e.metaKey) { window.open(link.href, '_blank'); return; }
    link.click();
});
