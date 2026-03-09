/**
 * Project: <?= $domainTitle ?> — AI for humans
 * Script: Main Interactive Logic
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Инициализация внешних библиотек
    // ---------------------------------------------------------
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50
        });
    }

    // 2. Навигация и Мобильное меню
    // ---------------------------------------------------------
    const initNavigation = () => {
        const burger = document.getElementById('burger-menu');
        const mobileMenu = document.getElementById('mobile-overlay');
        const navLinks = document.querySelectorAll('a[href^="#"]');
        const header = document.querySelector('.header');

        // Плавный скролл
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    // Закрываем мобильное меню если оно открыто
                    burger.classList.remove('active');
                    mobileMenu.classList.remove('active');
                    document.body.style.overflow = '';

                    const headerOffset = 80;
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Бургер-меню
        if (burger && mobileMenu) {
            burger.addEventListener('click', () => {
                burger.classList.toggle('active');
                mobileMenu.classList.toggle('active');
                document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
            });
        }

        // Эффект шапки при скролле
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.style.padding = '12px 0';
                header.style.background = 'rgba(5, 5, 5, 0.9)';
            } else {
                header.style.padding = '20px 0';
                header.style.background = 'transparent';
            }
        });
    };

    // 3. Секция Hero: Анимация Ядра ИИ (Anime.js)
    // ---------------------------------------------------------
    const initHeroAnimation = () => {
        const coreLayer = document.querySelector('.core-layer');
        if (!coreLayer) return;

        // Генерация частиц в SVG
        const particlesContainer = document.querySelector('.core-particles');
        if (particlesContainer) {
            for (let i = 0; i < 25; i++) {
                const circle = document.createElementNS("http://www.w3.org/2000/svg", "circle");
                circle.setAttribute("r", Math.random() * 1.5 + 0.5);
                circle.setAttribute("fill", "#6366f1");
                circle.classList.add("particle");
                particlesContainer.appendChild(circle);
            }
        }

        // Анимация морфинга
        anime({
            targets: '.core-layer',
            d: [
                { value: 'M44.7,-76.4C58.1,-69.2,69.2,-58.1,77.3,-44.7C85.4,-31.3,90.5,-15.7,90.1,-0.2C89.7,15.2,83.9,30.4,75.1,44.2C66.3,58,54.5,70.3,40.4,77.2C26.3,84.1,9.9,85.5,-6,84.5C-21.9,83.4,-37.4,79.9,-51,72.6C-64.6,65.3,-76.4,54.3,-83.4,40.7C-90.4,27.1,-92.7,10.9,-90.4,-4.6C-88.1,-20.1,-81.1,-34.9,-71.3,-47.5C-61.5,-60.1,-48.9,-70.5,-35.1,-77.4C-21.3,-84.3,-6.2,-87.7,8.8,-86.2C23.8,-84.7,31.3,-83.6,44.7,-76.4Z' },
                { value: 'M40.3,-68.2C52.4,-61.1,62.5,-50.2,71.1,-37.9C79.7,-25.5,86.8,-11.8,87.4,2.2C88.1,16.2,82.3,30.4,73.1,42.5C63.9,54.6,51.3,64.6,37.3,71.4C23.3,78.2,7.9,81.8,-7.4,80.5C-22.8,79.2,-38.2,73,-51.1,63.4C-64,53.8,-74.5,40.8,-80.7,26C-86.8,11.3,-88.6,-5.2,-84.9,-20.2C-81.2,-35.3,-71.9,-48.8,-59.5,-57.1C-47.1,-65.4,-31.6,-68.4,-17.5,-71.3C-3.4,-74.2,9.3,-77,24.8,-75.4C40.3,-73.8,40.3,-75.3,40.3,-68.2Z' }
            ],
            easing: 'easeInOutSine',
            duration: 6000,
            direction: 'alternate',
            loop: true
        });

        // Анимация частиц
        anime({
            targets: '.particle',
            translateX: () => [0, anime.random(-100, 100)],
            translateY: () => [0, anime.random(-100, 100)],
            opacity: [0, 0.6, 0],
            scale: () => [0, Math.random() * 2],
            delay: anime.stagger(100),
            duration: () => anime.random(4000, 7000),
            loop: true,
            easing: 'easeInOutQuad'
        });

        // Логотип
        anime({
            targets: '.logo__dot',
            scale: [0, 1],
            rotate: '1turn',
            duration: 1500,
            easing: 'easeInOutElastic(1, .6)'
        });
    };

    // 4. Секция Обучение: Анимация таймлайна
    // ---------------------------------------------------------
    const initTimeline = () => {
        const timeline = document.querySelector('.timeline');
        const line = document.querySelector('.timeline__line');
        if (!timeline || !line) return;

        const updateTimeline = () => {
            const rect = timeline.getBoundingClientRect();
            const viewHeight = window.innerHeight;
            
            if (rect.top < viewHeight && rect.bottom > 0) {
                const totalHeight = rect.height;
                const progress = (viewHeight - rect.top) / (totalHeight + viewHeight * 0.2);
                const scaleY = Math.min(Math.max(progress, 0), 1);
                
                line.style.transformOrigin = 'top';
                line.style.transform = `translateX(-50%) scaleY(${scaleY})`;
            }
        };

        window.addEventListener('scroll', updateTimeline);
        updateTimeline();
    };

    // 5. FAQ: Аккордеон
    // ---------------------------------------------------------
    const initFaq = () => {
        const faqItems = document.querySelectorAll('.faq__item');
        faqItems.forEach(item => {
            const trigger = item.querySelector('.faq__trigger');
            trigger.addEventListener('click', () => {
                const isActive = item.classList.contains('active');
                faqItems.forEach(i => i.classList.remove('active'));
                if (!isActive) item.classList.add('active');
            });
        });
    };

    // 6. Форма Контактов и Капча
    // ---------------------------------------------------------
    const initContactForm = () => {
        const form = document.getElementById('ai-contact-form');
        if (!form) return;

        const phoneInput = document.getElementById('phone-input');
        const captchaQ = document.getElementById('captcha-question');
        const captchaA = document.getElementById('captcha-answer');
        const successMsg = document.getElementById('form-success');

        // Генерация капчи
        const n1 = Math.floor(Math.random() * 10) + 1;
        const n2 = Math.floor(Math.random() * 10) + 1;
        const result = n1 + n2;
        if (captchaQ) captchaQ.innerText = `${n1} + ${n2} = `;

        // Валидация телефона
        phoneInput?.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^0-9+]/g, '');
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            if (parseInt(captchaA.value) !== result) {
                captchaA.style.borderColor = '#ff4d4d';
                return;
            }

            const btn = form.querySelector('button');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span>Отправка...</span>';

            // Имитация AJAX
            setTimeout(() => {
                form.style.opacity = '0';
                setTimeout(() => {
                    form.style.display = 'none';
                    successMsg.style.display = 'block';
                    anime({
                        targets: successMsg,
                        translateY: [20, 0],
                        opacity: [0, 1],
                        easing: 'easeOutExpo'
                    });
                }, 400);
            }, 1500);
        });
    };

    // 7. Cookie Popup
    // ---------------------------------------------------------
    const initCookies = () => {
        const popup = document.getElementById('cookie-popup');
        const acceptBtn = document.getElementById('accept-cookies');

        if (!localStorage.getItem('cookies-accepted') && popup) {
            setTimeout(() => popup.classList.add('active'), 2500);
        }

        acceptBtn?.addEventListener('click', () => {
            localStorage.setItem('cookies-accepted', 'true');
            popup.classList.remove('active');
        });
    };

    // 8. Эффект слежения за курсором для карточек
    // ---------------------------------------------------------
    const initCardEffects = () => {
        const cards = document.querySelectorAll('.feature-card');
        cards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);
            });
        });
    };

    // Запуск всех модулей
    initNavigation();
    initHeroAnimation();
    initTimeline();
    initFaq();
    initContactForm();
    initCookies();
    initCardEffects();
});