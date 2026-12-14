const menuToggle = document.querySelector('[data-menu-toggle]');
const siteNavigation = document.querySelector('[data-site-nav]');
const megaMenuItems = siteNavigation ? [...siteNavigation.querySelectorAll('[data-mega-item]')] : [];

const closeMegaMenus = (except = null) => {
    megaMenuItems.forEach((item) => {
        if (item === except) {
            return;
        }

        item.classList.remove('is-open');
        item.querySelector('[data-menu-trigger]')?.setAttribute('aria-expanded', 'false');
    });
};

const openMegaMenu = (item) => {
    closeMegaMenus(item);
    item.classList.add('is-open');
    item.querySelector('[data-menu-trigger]')?.setAttribute('aria-expanded', 'true');
};

if (menuToggle && siteNavigation) {
    const closeMenu = () => {
        closeMegaMenus();
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Abrir menu');
        siteNavigation.classList.remove('is-open');
    };

    menuToggle.addEventListener('click', () => {
        const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';

        if (isExpanded) {
            closeMegaMenus();
        }

        menuToggle.setAttribute('aria-expanded', String(!isExpanded));
        menuToggle.setAttribute('aria-label', isExpanded ? 'Abrir menu' : 'Fechar menu');
        siteNavigation.classList.toggle('is-open', !isExpanded);
    });

    megaMenuItems.forEach((item) => {
        const trigger = item.querySelector('[data-menu-trigger]');

        item.addEventListener('mouseenter', () => {
            if (window.matchMedia('(min-width: 1200px)').matches) {
                openMegaMenu(item);
            }
        });

        item.addEventListener('mouseleave', () => {
            if (window.matchMedia('(min-width: 1200px)').matches && !item.contains(document.activeElement)) {
                closeMegaMenus();
            }
        });

        item.addEventListener('focusin', () => {
            openMegaMenu(item);
        });

        item.addEventListener('focusout', (event) => {
            if (!item.contains(event.relatedTarget)) {
                item.classList.remove('is-open');
                trigger?.setAttribute('aria-expanded', 'false');
            }
        });

        trigger?.addEventListener('click', () => {
            if (window.matchMedia('(min-width: 1200px)').matches) {
                openMegaMenu(item);
                return;
            }

            const isExpanded = trigger.getAttribute('aria-expanded') === 'true';

            if (isExpanded) {
                closeMegaMenus();
            } else {
                openMegaMenu(item);
            }
        });
    });

    siteNavigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });

    document.addEventListener('click', (event) => {
        if (!siteNavigation.contains(event.target) && !menuToggle.contains(event.target)) {
            closeMenu();
        }
    });
}

const heroSlider = document.querySelector('[data-hero-slider]');

if (heroSlider) {
    const slides = [...heroSlider.querySelectorAll('[data-hero-slide]')];
    const carousel = heroSlider.closest('[data-hero-carousel]');
    const dots = [...carousel.querySelectorAll('[data-hero-dot]')];
    const pauseButton = carousel.querySelector('[data-hero-toggle]');
    const pauseIcon = carousel.querySelector('[data-hero-toggle-icon]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let activeSlide = 0;
    let isPaused = reduceMotion;
    let autoplayTimer;

    const showSlide = (requestedSlide) => {
        activeSlide = (requestedSlide + slides.length) % slides.length;

        slides.forEach((slide, index) => {
            const isActive = index === activeSlide;

            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-hidden', String(!isActive));
        });

        dots.forEach((dot, index) => {
            const isActive = index === activeSlide;

            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-current', String(isActive));
        });
    };

    const updatePauseButton = () => {
        pauseButton.setAttribute('aria-pressed', String(isPaused));
        pauseButton.setAttribute('aria-label', isPaused ? 'Retomar apresentação' : 'Pausar apresentação');
        pauseIcon.textContent = isPaused ? '▶' : 'Ⅱ';
    };

    const stopAutoplay = () => {
        window.clearInterval(autoplayTimer);
        autoplayTimer = undefined;
    };

    const startAutoplay = () => {
        stopAutoplay();

        if (!isPaused && !document.hidden && slides.length > 1) {
            autoplayTimer = window.setInterval(() => showSlide(activeSlide + 1), 6000);
        }
    };

    carousel.querySelector('[data-hero-previous]')?.addEventListener('click', () => {
        showSlide(activeSlide - 1);
        startAutoplay();
    });

    carousel.querySelector('[data-hero-next]')?.addEventListener('click', () => {
        showSlide(activeSlide + 1);
        startAutoplay();
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            showSlide(Number(dot.dataset.heroDot));
            startAutoplay();
        });
    });

    pauseButton.addEventListener('click', () => {
        isPaused = !isPaused;
        updatePauseButton();
        startAutoplay();
    });

    document.addEventListener('visibilitychange', startAutoplay);
    updatePauseButton();
    startAutoplay();
}

const partnerMarquee = document.querySelector('[data-partner-marquee]');
const partnerToggle = document.querySelector('[data-partner-toggle]');
const partnerToggleLabel = document.querySelector('[data-partner-toggle-label]');

if (partnerMarquee && partnerToggle && partnerToggleLabel) {
    partnerToggle.addEventListener('click', () => {
        const isPaused = partnerToggle.getAttribute('aria-pressed') === 'true';

        partnerToggle.setAttribute('aria-pressed', String(!isPaused));
        partnerToggleLabel.textContent = isPaused ? 'Pausar carrossel' : 'Retomar carrossel';
        partnerMarquee.classList.toggle('is-paused', !isPaused);
    });
}

const courseSelect = document.querySelector('#contact-course');
const programInterest = document.querySelector('[data-program-interest]');

if (courseSelect) {
    document.querySelectorAll('[data-course-select]').forEach((link) => {
        link.addEventListener('click', () => {
            courseSelect.value = link.dataset.courseSelect;

            if (programInterest) {
                programInterest.value = link.dataset.programSelect ?? '';
            }
        });
    });

    courseSelect.addEventListener('change', () => {
        if (programInterest) {
            programInterest.value = '';
        }
    });
}

const contactForm = document.querySelector('[data-contact-form]');
const whatsappMessage = document.querySelector('[data-whatsapp-message]');

if (contactForm && whatsappMessage) {
    contactForm.addEventListener('submit', () => {
        const formData = new FormData(contactForm);
        const name = String(formData.get('name') ?? '').trim();
        const email = String(formData.get('email') ?? '').trim();
        const course = String(formData.get('course') ?? '').trim();
        const program = String(formData.get('program') ?? '').trim();

        whatsappMessage.value = [
            `Olá! Meu nome é ${name}.`,
            `Meu e-mail é ${email}.`,
            program ? `Tenho interesse em ${course}: ${program}.` : `Tenho interesse em ${course}.`,
            'Gostaria de receber informações sobre os cursos da Educanorte.',
        ].join('\n');
    });
}
