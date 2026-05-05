import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

// ─── PRELOADER — animate bar and hide on load ─────────────────────────────────
(function () {
    const bar = document.getElementById('preloader-bar');
    const preloader = document.getElementById('preloader');
    if (bar && preloader) {
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 15 + 5;
            if (progress > 90) progress = 90;
            bar.style.width = progress + '%';
        }, 200);

        window.addEventListener('load', () => {
            clearInterval(interval);
            bar.style.width = '100%';
            setTimeout(() => {
                preloader.classList.add('loaded');
                setTimeout(() => {
                    window.dispatchEvent(new Event('preloader-done'));
                }, 500);
            }, 400);
        });
    }
})();

gsap.registerPlugin(ScrollTrigger);

// ─── Lenis smooth scroll ────────────────────────────────────────────────────
const lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    touchMultiplier: 1.5,
});

lenis.on('scroll', ScrollTrigger.update);
gsap.ticker.add((time) => lenis.raf(time * 1000));
gsap.ticker.lagSmoothing(0);

// ─── NAVBAR — hide on scroll down, show on scroll up ────────────────────────
const header = document.getElementById('main-header');
if (header) {
    let lastScroll = 0;
    lenis.on('scroll', ({ scroll }) => {
        if (scroll > 100) {
            header.style.transform = scroll > lastScroll ? 'translateY(-100%)' : 'translateY(0)';
        } else {
            header.style.transform = 'translateY(0)';
        }
        lastScroll = scroll;
    });
}

// ─── HERO — new carousel + entrance ────────────────────────────────────────
if (document.getElementById('hero')) {
    const TOTAL = window.__heroSlideCount || 3;
    const INTERVAL = 5000;
    let heroCurrent = 0;
    let heroTimer = null;

    function heroGoTo(idx) {
        document.getElementById('hero-slide-' + heroCurrent)?.classList.replace('opacity-100', 'opacity-0');
        heroStopProgress(heroCurrent);
        heroCurrent = idx;
        document.getElementById('hero-slide-' + heroCurrent)?.classList.replace('opacity-0', 'opacity-100');
        document.querySelectorAll('.hero-carousel-dot').forEach((d, i) => {
            d.style.width = i === heroCurrent ? '28px' : '14px';
        });
        const counter = document.getElementById('hero-slide-current');
        if (counter) counter.textContent = String(heroCurrent + 1).padStart(2, '0');
        heroStartProgress(heroCurrent);
        heroResetTimer();
    }

    function heroNext() { heroGoTo((heroCurrent + 1) % TOTAL); }
    function heroPrev() { heroGoTo((heroCurrent - 1 + TOTAL) % TOTAL); }

    function heroStartProgress(idx) {
        const bar = document.getElementById('hero-prog-' + idx);
        if (!bar) return;
        bar.classList.remove('hidden');
        bar.style.animation = 'none';
        bar.offsetHeight; // force reflow
        bar.style.animation = '';
        bar.classList.add('hero-prog-bar');
    }

    function heroStopProgress(idx) {
        const bar = document.getElementById('hero-prog-' + idx);
        if (!bar) return;
        bar.classList.add('hidden');
        bar.style.animation = 'none';
    }

    function heroResetTimer() {
        clearInterval(heroTimer);
        heroTimer = setInterval(heroNext, INTERVAL);
    }

    // Expose to onclick handlers in HTML
    window.heroGoTo = heroGoTo;
    window.heroNext = heroNext;
    window.heroPrev = heroPrev;

    // Entrance animations
    setTimeout(() => {
        document.getElementById('hero-left-content')?.classList.add('loaded');
        document.getElementById('hero-right-card')?.classList.add('loaded');
    }, 150);

    // Start carousel
    heroStartProgress(0);
    heroTimer = setInterval(heroNext, INTERVAL);

    // Pause on hover
    const heroSection = document.getElementById('hero');
    heroSection.addEventListener('mouseenter', () => clearInterval(heroTimer));
    heroSection.addEventListener('mouseleave', heroResetTimer);

    // Animated stat counters
    document.querySelectorAll('.stat-num').forEach((el) => {
        const target = parseInt(el.dataset.value);
        const obj = { val: 0 };
        gsap.to(obj, {
            val: target,
            duration: 2.5,
            delay: 0.8,
            ease: 'power1.out',
            onUpdate() {
                el.textContent = Math.round(obj.val).toLocaleString('en-US');
            },
        });
    });
}

// Scroll-down button
const scrollBtn = document.getElementById('scroll-down');
if (scrollBtn) {
    scrollBtn.addEventListener('click', (e) => {
        e.preventDefault();
        lenis.scrollTo('#servicios', { duration: 1.2 });
    });
}

// ─── Animaciones de scroll con GSAP ScrollTrigger ───────────────────────────
window.addEventListener('load', () => {
    requestAnimationFrame(() => {
        if (typeof window.mapa !== 'undefined' && window.mapa.invalidateSize) {
            window.mapa.invalidateSize();
        }
        ScrollTrigger.refresh();

        // ── SCROLL-DOWN BUTTON ───────────────────────────────────────────
        if (document.getElementById('scroll-down')) {
            ScrollTrigger.create({
                trigger: '#hero',
                start: 'bottom 80%',
                end: 'bottom 20%',
                onEnter: () => gsap.to('#scroll-down', { opacity: 0, y: 10, duration: 0.4, ease: 'power2.in', pointerEvents: 'none' }),
                onLeaveBack: () => gsap.to('#scroll-down', { opacity: 1, y: 0, duration: 0.5, ease: 'power2.out', pointerEvents: 'auto' }),
            });
        }

        // ── SVG DIVIDERS — draw-on animation ─────────────────────────────
        const dividers = [
            { lines: ['#svc-line-l', '#svc-line-r'], diamond: '#svc-diamond', trigger: '#servicios' },
            { lines: ['#elg-line-l', '#elg-line-r'], diamond: '#elg-diamond', trigger: '#elegirnos' },
            { lines: ['#pres-line-l', '#pres-line-r'], diamond: '#pres-diamond', trigger: '#presencia' },
        ];

        dividers.forEach(({ lines, diamond, trigger }) => {
            const lineEls = lines.map(s => document.querySelector(s)).filter(Boolean);
            const diamondEl = document.querySelector(diamond);
            if (!lineEls.length || !diamondEl) return;

            lineEls.forEach(line => {
                const len = line.getTotalLength();
                gsap.set(line, { strokeDasharray: len, strokeDashoffset: len });
            });
            gsap.set(diamondEl, { opacity: 0, scale: 0, transformOrigin: 'center' });

            ScrollTrigger.create({
                trigger,
                start: 'top 80%',
                once: true,
                onEnter: () => {
                    const tl = gsap.timeline();
                    tl.to(lineEls, { strokeDashoffset: 0, duration: 0.8, ease: 'power2.out', stagger: 0.1 })
                      .to(diamondEl, { opacity: 1, scale: 1, duration: 0.4, ease: 'back.out(2)' }, '-=0.3');
                },
            });
        });

        // ── SERVICIOS — cards stagger from bottom ────────────────────────
        const svcCards = gsap.utils.toArray('#servicios .grid > div');
        if (svcCards.length) {
            gsap.set(svcCards, { opacity: 0, y: 60 });
            ScrollTrigger.create({
                trigger: '#servicios .grid',
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    gsap.to(svcCards, {
                        opacity: 1, y: 0,
                        duration: 0.6, stagger: 0.08,
                        ease: 'power3.out',
                    });
                },
                onRefresh: (self) => {
                    if (self.progress === 1) gsap.set(svcCards, { opacity: 1, y: 0 });
                },
            });
        }

        // ── SERVICIOS — heading + CTA button ─────────────────────────────
        const svcHeading = gsap.utils.toArray('#servicios .mb-16, #servicios .mt-12');
        if (svcHeading.length) {
            gsap.set(svcHeading, { opacity: 0, y: 40 });
            ScrollTrigger.create({
                trigger: '#servicios',
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    gsap.to(svcHeading, { opacity: 1, y: 0, duration: 0.7, stagger: 0.15, ease: 'power3.out' });
                },
                onRefresh: (self) => {
                    if (self.progress === 1) gsap.set(svcHeading, { opacity: 1, y: 0 });
                },
            });
        }

        // ── ELEGIRNOS — heading ──────────────────────────────────────────
        const elgHeading = document.querySelector('#elegirnos .mb-16');
        if (elgHeading) {
            gsap.set(elgHeading, { opacity: 0, y: 40 });
            ScrollTrigger.create({
                trigger: '#elegirnos',
                start: 'top 85%',
                once: true,
                onEnter: () => gsap.to(elgHeading, { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }),
                onRefresh: (self) => { if (self.progress === 1) gsap.set(elgHeading, { opacity: 1, y: 0 }); },
            });
        }

        // ── ELEGIRNOS — cards slide in from left/right alternating ───────
        const elgCards = gsap.utils.toArray('#elegirnos .grid > div');
        if (elgCards.length) {
            elgCards.forEach((card, i) => {
                const fromX = i % 2 === 0 ? -60 : 60;
                gsap.set(card, { opacity: 0, x: fromX });
                ScrollTrigger.create({
                    trigger: card,
                    start: 'top 90%',
                    once: true,
                    onEnter: () => {
                        gsap.to(card, { opacity: 1, x: 0, duration: 0.7, ease: 'power3.out' });
                    },
                    onRefresh: (self) => {
                        if (self.progress === 1) gsap.set(card, { opacity: 1, x: 0 });
                    },
                });
            });
        }

        // ── ELEGIRNOS — logo cloud marquee fade in ───────────────────────
        const logoCloud = document.querySelector('#elegirnos .mt-16');
        if (logoCloud) {
            gsap.set(logoCloud, { opacity: 0, y: 30 });
            ScrollTrigger.create({
                trigger: logoCloud,
                start: 'top 92%',
                once: true,
                onEnter: () => gsap.to(logoCloud, { opacity: 1, y: 0, duration: 0.8, ease: 'power2.out' }),
                onRefresh: (self) => { if (self.progress === 1) gsap.set(logoCloud, { opacity: 1, y: 0 }); },
            });
        }

        // ── PERMISOS — heading + featured card + grid ────────────────────
        const permEls = gsap.utils.toArray('#permisos .mb-16, #permisos .rounded-2xl, #permisos .grid > div');
        if (permEls.length) {
            gsap.set(permEls, { opacity: 0, y: 50 });
            ScrollTrigger.create({
                trigger: '#permisos',
                start: 'top 80%',
                once: true,
                onEnter: () => {
                    gsap.to(permEls, { opacity: 1, y: 0, duration: 0.7, stagger: 0.1, ease: 'power3.out' });
                },
                onRefresh: (self) => {
                    if (self.progress === 1) gsap.set(permEls, { opacity: 1, y: 0 });
                },
            });
        }

        // ── PRESENCIA — heading ──────────────────────────────────────────
        const presHeading = document.querySelector('#presencia .mb-16');
        if (presHeading) {
            gsap.set(presHeading, { opacity: 0, y: 40 });
            ScrollTrigger.create({
                trigger: '#presencia',
                start: 'top 85%',
                once: true,
                onEnter: () => gsap.to(presHeading, { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }),
                onRefresh: (self) => { if (self.progress === 1) gsap.set(presHeading, { opacity: 1, y: 0 }); },
            });
        }

        // ── PRESENCIA — mapa scale up + zone cards slide in ──────────────
        const presMap = document.querySelector('#presencia .grid > :first-child');
        if (presMap) {
            gsap.set(presMap, { opacity: 0, scale: 0.9 });
            ScrollTrigger.create({
                trigger: presMap,
                start: 'top 85%',
                once: true,
                onEnter: () => gsap.to(presMap, { opacity: 1, scale: 1, duration: 0.9, ease: 'power2.out' }),
                onRefresh: (self) => { if (self.progress === 1) gsap.set(presMap, { opacity: 1, scale: 1 }); },
            });
        }

        const presZones = gsap.utils.toArray('#presencia .space-y-4 > div');
        if (presZones.length) {
            gsap.set(presZones, { opacity: 0, x: 80 });
            ScrollTrigger.create({
                trigger: '#presencia .space-y-4',
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    gsap.to(presZones, { opacity: 1, x: 0, duration: 0.6, stagger: 0.15, ease: 'power3.out' });
                },
                onRefresh: (self) => {
                    if (self.progress === 1) gsap.set(presZones, { opacity: 1, x: 0 });
                },
            });
        }

        // ── CTA FINAL — scale up from center ────────────────────────────
        const ctaContent = document.querySelector('#cta-final .relative.z-10');
        if (ctaContent) {
            gsap.set(ctaContent, { opacity: 0, y: 50, scale: 0.9 });
            ScrollTrigger.create({
                trigger: '#cta-final',
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    gsap.to(ctaContent, { opacity: 1, y: 0, scale: 1, duration: 0.8, ease: 'back.out(1.4)' });
                },
                onRefresh: (self) => {
                    if (self.progress === 1) gsap.set(ctaContent, { opacity: 1, y: 0, scale: 1 });
                },
            });
        }

        // ── NOSOTROS PAGE ANIMATIONS ────────────────────────────────────────

        // Nosotros hero — fade in heading
        const nosHero = document.querySelector('#nosotros-hero');
        if (nosHero) {
            const nosHeroContent = nosHero.querySelector('.text-center');
            if (nosHeroContent) {
                gsap.set(nosHeroContent, { opacity: 0, y: 40 });
                ScrollTrigger.create({
                    trigger: '#nosotros-hero',
                    start: 'top 85%',
                    once: true,
                    onEnter: () => gsap.to(nosHeroContent, { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' }),
                    onRefresh: (self) => { if (self.progress === 1) gsap.set(nosHeroContent, { opacity: 1, y: 0 }); },
                });
            }
        }

        // Nosotros stats — counter animation + stagger in
        const nosStats = document.querySelector('#nosotros-stats');
        if (nosStats) {
            const statItems = gsap.utils.toArray('#nosotros-stats .grid > div');
            if (statItems.length) {
                gsap.set(statItems, { opacity: 0, y: 40, scale: 0.9 });
                ScrollTrigger.create({
                    trigger: '#nosotros-stats',
                    start: 'top 85%',
                    once: true,
                    onEnter: () => {
                        gsap.to(statItems, { opacity: 1, y: 0, scale: 1, duration: 0.6, stagger: 0.12, ease: 'back.out(1.4)' });
                        // Counter animation for stat numbers
                        document.querySelectorAll('.nos-stat-num').forEach((el) => {
                            const target = parseInt(el.dataset.value);
                            const obj = { val: 0 };
                            gsap.to(obj, {
                                val: target,
                                duration: 2.5,
                                delay: 0.3,
                                ease: 'power1.out',
                                onUpdate() {
                                    el.textContent = Math.round(obj.val).toLocaleString('en-US');
                                },
                            });
                        });
                    },
                    onRefresh: (self) => {
                        if (self.progress === 1) {
                            gsap.set(statItems, { opacity: 1, y: 0, scale: 1 });
                            document.querySelectorAll('.nos-stat-num').forEach((el) => {
                                el.textContent = parseInt(el.dataset.value).toLocaleString('en-US');
                            });
                        }
                    },
                });
            }
        }

        // Nosotros mision/vision — cards slide in from sides
        const nosMision = document.querySelector('#nosotros-mision');
        if (nosMision) {
            const mvCards = gsap.utils.toArray('#nosotros-mision .grid > div');
            if (mvCards.length) {
                mvCards.forEach((card, i) => {
                    const fromX = i === 0 ? -60 : (i === 2 ? 60 : 0);
                    const fromY = i === 1 ? 60 : 0;
                    gsap.set(card, { opacity: 0, x: fromX, y: fromY });
                    ScrollTrigger.create({
                        trigger: card,
                        start: 'top 90%',
                        once: true,
                        onEnter: () => gsap.to(card, { opacity: 1, x: 0, y: 0, duration: 0.7, ease: 'power3.out' }),
                        onRefresh: (self) => { if (self.progress === 1) gsap.set(card, { opacity: 1, x: 0, y: 0 }); },
                    });
                });
            }
        }

        // Nosotros permisos — stagger from bottom
        const nosPermisos = document.querySelector('#nosotros-permisos');
        if (nosPermisos) {
            const permItems = gsap.utils.toArray('#nosotros-permisos .grid > div, #nosotros-permisos .space-y-4 > div');
            if (permItems.length) {
                gsap.set(permItems, { opacity: 0, y: 50 });
                ScrollTrigger.create({
                    trigger: '#nosotros-permisos',
                    start: 'top 80%',
                    once: true,
                    onEnter: () => gsap.to(permItems, { opacity: 1, y: 0, duration: 0.6, stagger: 0.1, ease: 'power3.out' }),
                    onRefresh: (self) => { if (self.progress === 1) gsap.set(permItems, { opacity: 1, y: 0 }); },
                });
            }
        }

        // Nosotros CTA — scale up
        const nosCta = document.querySelector('#nosotros-cta');
        if (nosCta) {
            const nosCtaContent = nosCta.querySelector('.max-w-3xl, .text-center, div');
            if (nosCtaContent) {
                gsap.set(nosCtaContent, { opacity: 0, y: 50, scale: 0.9 });
                ScrollTrigger.create({
                    trigger: '#nosotros-cta',
                    start: 'top 85%',
                    once: true,
                    onEnter: () => gsap.to(nosCtaContent, { opacity: 1, y: 0, scale: 1, duration: 0.8, ease: 'back.out(1.4)' }),
                    onRefresh: (self) => { if (self.progress === 1) gsap.set(nosCtaContent, { opacity: 1, y: 0, scale: 1 }); },
                });
            }
        }

        // ── SERVICIOS PAGE ANIMATIONS ───────────────────────────────────────

        // Servicios hero — fade in
        const svcHero = document.querySelector('#servicios-hero');
        if (svcHero) {
            const svcHeroContent = svcHero.querySelector('.text-center');
            if (svcHeroContent) {
                gsap.set(svcHeroContent, { opacity: 0, y: 40 });
                ScrollTrigger.create({
                    trigger: '#servicios-hero',
                    start: 'top 85%',
                    once: true,
                    onEnter: () => gsap.to(svcHeroContent, { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' }),
                    onRefresh: (self) => { if (self.progress === 1) gsap.set(svcHeroContent, { opacity: 1, y: 0 }); },
                });
            }
        }

        // Servicios grid — cards stagger from bottom
        const svcGrid = document.querySelector('#servicios-grid');
        if (svcGrid) {
            const gridCards = gsap.utils.toArray('#servicios-grid .grid > div');
            if (gridCards.length) {
                gsap.set(gridCards, { opacity: 0, y: 60 });
                ScrollTrigger.create({
                    trigger: '#servicios-grid .grid',
                    start: 'top 85%',
                    once: true,
                    onEnter: () => gsap.to(gridCards, { opacity: 1, y: 0, duration: 0.6, stagger: 0.08, ease: 'power3.out' }),
                    onRefresh: (self) => { if (self.progress === 1) gsap.set(gridCards, { opacity: 1, y: 0 }); },
                });
            }
        }

        // Servicios por-que — cards slide in from left/right
        const svcPorque = document.querySelector('#servicios-porque');
        if (svcPorque) {
            const porqueCards = gsap.utils.toArray('#servicios-porque .grid > div');
            if (porqueCards.length) {
                porqueCards.forEach((card, i) => {
                    const fromX = i % 2 === 0 ? -60 : 60;
                    gsap.set(card, { opacity: 0, x: fromX });
                    ScrollTrigger.create({
                        trigger: card,
                        start: 'top 90%',
                        once: true,
                        onEnter: () => gsap.to(card, { opacity: 1, x: 0, duration: 0.7, ease: 'power3.out' }),
                        onRefresh: (self) => { if (self.progress === 1) gsap.set(card, { opacity: 1, x: 0 }); },
                    });
                });
            }
        }

        // Servicios CTA — scale up
        const svcCtaSection = document.querySelector('#servicios-cta');
        if (svcCtaSection) {
            const svcCtaContent = svcCtaSection.querySelector('.relative.z-10, .text-center, div');
            if (svcCtaContent) {
                gsap.set(svcCtaContent, { opacity: 0, y: 50, scale: 0.9 });
                ScrollTrigger.create({
                    trigger: '#servicios-cta',
                    start: 'top 85%',
                    once: true,
                    onEnter: () => gsap.to(svcCtaContent, { opacity: 1, y: 0, scale: 1, duration: 0.8, ease: 'back.out(1.4)' }),
                    onRefresh: (self) => { if (self.progress === 1) gsap.set(svcCtaContent, { opacity: 1, y: 0, scale: 1 }); },
                });
            }
        }

        // ── CONTACTO PAGE ANIMATIONS ────────────────────────────────────────

        // Contacto form section — fade in from left (form) + right (info)
        const contactForm = document.querySelector('#contacto-form');
        if (contactForm) {
            const formGrid = contactForm.querySelector('.grid');
            if (formGrid) {
                const formCols = gsap.utils.toArray(formGrid.children);
                if (formCols.length >= 2) {
                    gsap.set(formCols[0], { opacity: 0, x: -60 });
                    gsap.set(formCols[1], { opacity: 0, x: 60 });
                    ScrollTrigger.create({
                        trigger: '#contacto-form',
                        start: 'top 80%',
                        once: true,
                        onEnter: () => {
                            gsap.to(formCols[0], { opacity: 1, x: 0, duration: 0.8, ease: 'power3.out' });
                            gsap.to(formCols[1], { opacity: 1, x: 0, duration: 0.8, delay: 0.2, ease: 'power3.out' });
                        },
                        onRefresh: (self) => {
                            if (self.progress === 1) {
                                gsap.set(formCols[0], { opacity: 1, x: 0 });
                                gsap.set(formCols[1], { opacity: 1, x: 0 });
                            }
                        },
                    });
                }
            }

            // Also animate the heading
            const contactHeading = contactForm.querySelector('.text-center');
            if (contactHeading) {
                gsap.set(contactHeading, { opacity: 0, y: 40 });
                ScrollTrigger.create({
                    trigger: '#contacto-form',
                    start: 'top 85%',
                    once: true,
                    onEnter: () => gsap.to(contactHeading, { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }),
                    onRefresh: (self) => { if (self.progress === 1) gsap.set(contactHeading, { opacity: 1, y: 0 }); },
                });
            }
        }

        // Contacto CTA — scale up
        const contactCta = document.querySelector('#contacto-cta');
        if (contactCta) {
            const contactCtaContent = contactCta.querySelector('.max-w-3xl, .text-center, div');
            if (contactCtaContent) {
                gsap.set(contactCtaContent, { opacity: 0, y: 50, scale: 0.9 });
                ScrollTrigger.create({
                    trigger: '#contacto-cta',
                    start: 'top 85%',
                    once: true,
                    onEnter: () => gsap.to(contactCtaContent, { opacity: 1, y: 0, scale: 1, duration: 0.8, ease: 'back.out(1.4)' }),
                    onRefresh: (self) => { if (self.progress === 1) gsap.set(contactCtaContent, { opacity: 1, y: 0, scale: 1 }); },
                });
            }
        }
    });
});
