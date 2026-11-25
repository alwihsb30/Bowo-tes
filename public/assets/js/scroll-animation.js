/**
 * BOWO - Dynamic Scroll Animation Engine
 * IntersectionObserver based animation, scroll progress bar, back-to-top, and number counters.
 */
document.addEventListener('DOMContentLoaded', function () {
    // 1. Inisialisasi Smooth Scroll Progress Bar di bagian paling atas
    initScrollProgressBar();

    // 2. Inisialisasi Tombol Floating "Back to Top"
    initBackToTopButton();

    // 3. Inisialisasi Observer untuk Animasi on Scroll ([data-aos])
    initAosObserver();

    // 4. Inisialisasi Animated Number Counters ([data-count-to])
    initNumberCounters();

    // 5. Inisialisasi Scroll Spy untuk Navbar (Menu aktif otomatis saat scroll)
    initScrollSpy();
});

/**
 * 1. Progress Bar di paling atas halaman
 */
function initScrollProgressBar() {
    let progressBar = document.getElementById('scroll-progress');
    if (!progressBar) {
        progressBar = document.createElement('div');
        progressBar.id = 'scroll-progress';
        progressBar.className = 'scroll-progress-bar';
        document.body.prepend(progressBar);
    }

    const mainEl = document.querySelector('main.overflow-y-auto');

    function updateProgress() {
        if (mainEl && mainEl.scrollHeight > mainEl.clientHeight) {
            const scrolled = (mainEl.scrollTop / (mainEl.scrollHeight - mainEl.clientHeight)) * 100;
            progressBar.style.width = Math.min(100, Math.max(0, scrolled)) + '%';
        } else {
            const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = height > 0 ? (winScroll / height) * 100 : 0;
            progressBar.style.width = Math.min(100, Math.max(0, scrolled)) + '%';
        }
    }

    window.addEventListener('scroll', updateProgress, { passive: true });
    if (mainEl) {
        mainEl.addEventListener('scroll', updateProgress, { passive: true });
    }
}

/**
 * 2. Tombol Floating "Back to Top"
 */
function initBackToTopButton() {
    let backBtn = document.getElementById('back-to-top');
    if (!backBtn) {
        backBtn = document.createElement('button');
        backBtn.id = 'back-to-top';
        backBtn.className = 'back-to-top';
        backBtn.setAttribute('aria-label', 'Kembali ke atas');
        backBtn.innerHTML = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
            </svg>
        `;
        document.body.appendChild(backBtn);
    }

    const mainEl = document.querySelector('main.overflow-y-auto');

    function checkScroll() {
        const scrolled = mainEl ? (mainEl.scrollTop || window.scrollY) : window.scrollY;
        if (scrolled > 300) {
            backBtn.classList.add('visible');
        } else {
            backBtn.classList.remove('visible');
        }
    }

    window.addEventListener('scroll', checkScroll, { passive: true });
    if (mainEl) {
        mainEl.addEventListener('scroll', checkScroll, { passive: true });
    }

    backBtn.addEventListener('click', function () {
        if (mainEl && mainEl.scrollTop > 0) {
            mainEl.scrollTo({ top: 0, behavior: 'smooth' });
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/**
 * 3. Dynamic AOS (Animation On Scroll) dengan IntersectionObserver
 */
function initAosObserver() {
    const animatedElements = document.querySelectorAll('[data-aos]');
    if (!animatedElements.length) return;

    // Periksa preferensi reduce motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        animatedElements.forEach(el => el.classList.add('aos-animate'));
        return;
    }

    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -40px 0px',
        threshold: 0.12
    };

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const delay = el.getAttribute('data-aos-delay');
                
                if (delay) {
                    el.style.transitionDelay = `${parseInt(delay, 10)}ms`;
                }

                el.classList.add('aos-animate');

                // Jika data-aos-once tidak diatur false, lepas pengamatan agar performa maksimal
                const once = el.getAttribute('data-aos-once') !== 'false';
                if (once) {
                    obs.unobserve(el);
                }
            } else {
                const once = entry.target.getAttribute('data-aos-once') !== 'false';
                if (!once) {
                    entry.target.classList.remove('aos-animate');
                }
            }
        });
    }, observerOptions);

    animatedElements.forEach(el => observer.observe(el));
}

/**
 * 4. Animated Number Counters on Scroll
 */
function initNumberCounters() {
    const counterElements = document.querySelectorAll('[data-count-to]');
    if (!counterElements.length) return;

    const counterObserver = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const targetVal = parseFloat(el.getAttribute('data-count-to')) || 0;
                const suffix = el.getAttribute('data-count-suffix') || '';
                const prefix = el.getAttribute('data-count-prefix') || '';
                const decimals = parseInt(el.getAttribute('data-count-decimals') || '0', 10);
                const duration = parseInt(el.getAttribute('data-count-duration') || '1400', 10);

                animateNumber(el, targetVal, duration, prefix, suffix, decimals);
                obs.unobserve(el);
            }
        });
    }, { threshold: 0.2 });

    counterElements.forEach(el => counterObserver.observe(el));
}

function animateNumber(element, target, duration, prefix, suffix, decimals) {
    let startTimestamp = null;
    const startValue = 0;

    function step(timestamp) {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        
        // Easing: easeOutCubic
        const easeProgress = 1 - Math.pow(1 - progress, 3);
        const current = startValue + (target - startValue) * easeProgress;

        let formatted = decimals > 0 
            ? current.toFixed(decimals).replace('.', ',')
            : Math.round(current).toLocaleString('id-ID');

        element.textContent = `${prefix}${formatted}${suffix}`;

        if (progress < 1) {
            window.requestAnimationFrame(step);
        } else {
            let finalFormatted = decimals > 0 
                ? target.toFixed(decimals).replace('.', ',')
                : target.toLocaleString('id-ID');
            element.textContent = `${prefix}${finalFormatted}${suffix}`;
        }
    }

    window.requestAnimationFrame(step);
}

/**
 * 5. Scroll Spy untuk Navigasi Menu Landing Page
 */
function initScrollSpy() {
    const navLinks = document.querySelectorAll('nav a[href^="#"]');
    if (!navLinks.length) return;

    const sections = [];
    navLinks.forEach(link => {
        const id = link.getAttribute('href');
        if (id && id !== '#') {
            const sec = document.querySelector(id);
            if (sec) sections.push({ link, sec, id });
        }
    });

    if (!sections.length) return;

    window.addEventListener('scroll', function () {
        const scrollPos = window.scrollY + 120;

        sections.forEach(({ link, sec }) => {
            const top = sec.offsetTop;
            const height = sec.offsetHeight;

            if (scrollPos >= top && scrollPos < top + height) {
                link.classList.add('text-emerald-600', 'font-bold');
            } else {
                link.classList.remove('text-emerald-600', 'font-bold');
            }
        });
    }, { passive: true });
}
