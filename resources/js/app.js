import './bootstrap';
import '../css/homepage-premium.css';
import '../css/stanza.css';


// The homepage search is now part of the advanced-search form and submits natively with Enter.

// The shared advanced-search sidebar is available on every public page.
document.addEventListener('DOMContentLoaded', () => {
    const poetSelect = document.getElementById('global-poet-id');
    const bookSelect = document.getElementById('global-book-id');
    const poetSearch = document.getElementById('global-poet-q');

    if (!poetSelect || !bookSelect) return;

    const bookOptions = Array.from(bookSelect.options)
        .filter((option) => option.value !== '')
        .map((option) => option.cloneNode(true));

    const filterBooks = (preserveSelection = true) => {
        const poetId = poetSelect.value;
        const selectedBook = preserveSelection ? bookSelect.value : '';

        bookSelect.replaceChildren();

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = poetId ? 'اس شاعر کا تمام کلام' : 'پہلے شاعر منتخب کریں';
        bookSelect.appendChild(placeholder);

        bookOptions.forEach((option) => {
            if (poetId && option.dataset.poetId === poetId) {
                bookSelect.appendChild(option.cloneNode(true));
            }
        });

        bookSelect.disabled = !poetId;
        if (selectedBook && Array.from(bookSelect.options).some((option) => option.value === selectedBook)) {
            bookSelect.value = selectedBook;
        }
    };

    poetSelect.addEventListener('change', () => filterBooks(false));

    poetSearch?.addEventListener('input', () => {
        const term = poetSearch.value.trim().toLocaleLowerCase();
        Array.from(poetSelect.options).forEach((option, index) => {
            if (index === 0) return;
            option.hidden = term !== '' && !option.textContent.toLocaleLowerCase().includes(term);
        });
    });

    filterBooks(true);
});

// Premium homepage interactions: advanced-search hover cue and featured-poetry carousel.
document.addEventListener('DOMContentLoaded', () => {
    const advancedTrigger = document.querySelector('.hero-advanced-trigger');
    const advancedLink = advancedTrigger?.querySelector('.hero-link');
    const advancedSearch = document.getElementById('selection');

    if (advancedTrigger) {
        advancedTrigger.addEventListener('mouseenter', () => {
            advancedTrigger.classList.add('is-open');
        });

        advancedTrigger.addEventListener('mouseleave', () => {
            advancedTrigger.classList.remove('is-open');
        });

        advancedTrigger.addEventListener('focusin', () => {
            advancedTrigger.classList.add('is-open');
        });

        advancedTrigger.addEventListener('focusout', (event) => {
            if (!advancedTrigger.contains(event.relatedTarget)) {
                advancedTrigger.classList.remove('is-open');
            }
        });
    }

    advancedLink?.addEventListener('click', () => {
        window.setTimeout(() => {
            const firstField = advancedSearch?.querySelector('input, select');
            firstField?.focus({ preventScroll: true });
        }, 450);
    });

    document.querySelectorAll('[data-featured-carousel]').forEach((carousel) => {
        const slides = Array.from(carousel.querySelectorAll('[data-featured-slide]'));
        const previous = carousel.querySelector('[data-featured-prev]');
        const next = carousel.querySelector('[data-featured-next]');
        const counter = carousel.querySelector('[data-featured-counter]');

        if (slides.length < 2) return;

        let activeIndex = 0;

        const showSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === activeIndex;
                slide.hidden = !isActive;
                slide.setAttribute('aria-hidden', String(!isActive));
            });

            if (counter) {
                counter.textContent = `${activeIndex + 1} / ${slides.length}`;
            }
        };

        previous?.addEventListener('click', () => showSlide(activeIndex - 1));
        next?.addEventListener('click', () => showSlide(activeIndex + 1));
        showSlide(0);

        if (carousel.hasAttribute('data-autoplay-carousel')) {
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!reducedMotion) {
                let timer = window.setInterval(() => showSlide(activeIndex + 1), 7000);
                const pause = () => {
                    window.clearInterval(timer);
                    timer = null;
                };
                const resume = () => {
                    if (!timer && !document.hidden) {
                        timer = window.setInterval(() => showSlide(activeIndex + 1), 7000);
                    }
                };

                carousel.addEventListener('mouseenter', pause);
                carousel.addEventListener('mouseleave', resume);
                carousel.addEventListener('focusin', pause);
                carousel.addEventListener('focusout', (event) => {
                    if (!carousel.contains(event.relatedTarget)) resume();
                });
                document.addEventListener('visibilitychange', () => {
                    if (document.hidden) pause();
                    else resume();
                });
            }
        }
    });
});
