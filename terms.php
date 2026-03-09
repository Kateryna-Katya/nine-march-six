<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $domainTitle ?> — Практический ИИ для жизни
    </title>

<link rel="icon" type="image/svg+xml"
    href="data:image/svg+xml,%3Csvg width='32' height='32' viewBox='0 0 32 32' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Crect x='4' y='4' width='24' height='24' rx='6' stroke='%236366f1' stroke-width='2.5'/%3E%3Cpath d='M12 16H20M16 12V20' stroke='%2310b981' stroke-width='2.5' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='16' r='2' fill='%236366f1'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Syne:wght@700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__dot"></span>
                <span class="logo__text">
                    <?= $domainTitle ?>
                </span>
            </a>

            <nav class="nav" id="nav-menu">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#features" class="nav__link">Возможности</a></li>
                    <li><a href="./#practice" class="nav__link">Практика</a></li>
                    <li><a href="./#education" class="nav__link">Обучение</a></li>
                    <li><a href="./#faq" class="nav__link">FAQ</a></li>
                </ul>
            </nav>

            <a href="./#contact" class="btn btn--outline header__btn">
                <span>Связаться</span>
                <i data-lucide="arrow-up-right"></i>
            </a>

            <button class="burger" id="burger-menu">
                <span></span>
            </button>
        </div>
    </header>
<main>
    <section class="pages">
        <div class="container">
            <h1 data-aos="fade-up">Условия <span class="text-gradient">использования</span></h1>

            <div class="pages__content" data-aos="fade-up" data-aos-delay="100">
                <p>
                    Добро пожаловать на сайт <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                    (далее — «Условия») представляют собой юридически
                    обязывающий договор между вами (далее — «Пользователь») и <strong><?= $domainTitle ?></strong>. 
                    Используя наш сайт и любые связанные с ним услуги, вы подтверждаете свое полное и безоговорочное согласие с
                    данными Условиями.
                </p>

                <div class="info-block">
                    <h2>1. Предмет Соглашения</h2>
                    <p>
                        Компания предоставляет Пользователю доступ к использованию сайта
                        <strong><?= $fullDomain ?></strong> и его функционала, включая доступ к
                        инновационным материалам, статьям в блоге, экспертным консультациям и другим инструментам 
                        развития. Настоящее Соглашение регулирует все аспекты взаимодействия Пользователя с платформой.
                    </p>
                </div>

                <h2>2. Обязанности и права Пользователя</h2>
                <p>
                    Вы обязуетесь использовать сайт исключительно в законных и личных
                    некоммерческих целях. При использовании платформы <strong><?= $domainTitle ?></strong>
                    <strong>запрещается</strong>:
                </p>
                <ul class="styled-list">
                    <li>Публиковать или передавать информацию, нарушающую авторские права или законодательство ЕС.</li>
                    <li>Предпринимать действия, нарушающие работу цифровой инфраструктуры <strong><?= $domainTitle ?></strong>.</li>
                    <li>Использовать автоматизированные скрипты (ботов) без предварительного разрешения.</li>
                    <li>Предоставлять недостоверную информацию о себе при регистрации на консультацию.</li>
                </ul>

                <div class="text-card">
                    <h2>3. Интеллектуальная собственность</h2>
                    <p>
                        Весь контент, включая тексты, графику, изображения и программный код, является объектом интеллектуальной
                        собственности Компании. Вам предоставляется ограниченная лицензия на доступ к Контенту в личных целях. 
                        Любое копирование или распространение без письменного разрешения строго запрещено.
                    </p>
                </div>

                <div class="warning-block">
                    <h3><i data-lucide="alert-octagon"></i> 4. Ограничение ответственности</h3>
                    <p>
                        Услуги предоставляются по принципу «как есть» (as is). Мы не даем гарантий, что сайт будет работать бесперебойно 
                        в контексте динамически меняющегося рынка в Германии и странах ЕС. Компания не несет ответственности за прямые 
                        или косвенные убытки, возникшие в результате использования платформы <strong><?= $domainTitle ?></strong>.
                    </p>
                </div>

                <h2>5. Изменения в Условиях</h2>
                <p>
                    Мы оставляем за собой право изменять Условия в любое время. Все изменения вступают в силу с момента их публикации на 
                    странице <strong><?= $fullDomain ?></strong>. Ваше дальнейшее использование сайта означает автоматическое согласие с новой редакцией.
                </p>

                <div class="confirmation-banner">
                    <h2>6. Разрешение споров</h2>
                    <p>
                        Все споры стороны будут стремиться разрешить путем конструктивных переговоров. 
                        В случае если согласие не будет достигнуто, спор подлежит рассмотрению в соответствии 
                        с законодательством по месту регистрации Компании в <strong>Берлине, Германия</strong>.
                    </p>
                </div>

                <div class="contact-footer">
                    <h2>Контактная информация</h2>
                    <p>По вопросам, связанным с настоящими Условиями, пожалуйста, свяжитесь с нами:</p>
                    <ul class="contact-footer__list">
                        <li><strong>Email:</strong> <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a></li>
                        <li><strong>Телефон:</strong> <a href="tel:+493066515098">+49 30 66515098</a></li>
                        <li><strong>Адрес:</strong> Friedrichstraße 176, 10117 Berlin, Germany</li>
                    </ul>
                </div>

                <div class="pages-footer">
                    <p>Редакция <?= $domainTitle ?>. <br> Последнее обновление: Март 2026</p>
                </div>
            </div>
        </div>
    </section>
</main>

    <footer class="footer">
        <div class="footer__shape"></div>
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#hero" class="logo logo--footer">
                        <span class="logo__dot"></span>
                        <span class="logo__text">
                            <?= $domainTitle ?>
                        </span>
                    </a>
                    <p class="footer__description">
                        Переосмыслите подход к развитию. Технологии нового поколения, доступные каждому.
                    </p>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__links">
                        <li><a href="./#hero">Главная</a></li>
                        <li><a href="./#features">Возможности</a></li>
                        <li><a href="./#practice">Практика</a></li>
                        <li><a href="./#education">Обучение</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Документы</h4>
                    <ul class="footer__links">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contacts">
                        <li>
                            <i data-lucide="phone"></i>
                            <a href="tel:+493066515098">+49 30 66515098</a>
                        </li>
                        <li>
                            <i data-lucide="mail"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@
                                <?= $fullDomain ?>
                            </a>
                        </li>
                        <li>
                            <i data-lucide="map-pin"></i>
                            <span>Friedrichstraße 176, 10117 Berlin, Germany</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy; 2026
                    <?= $domainTitle ?>. Все права защищены. Платформа года в Европе.
                </p>
            </div>
        </div>
    </footer>
<div id="cookie-popup" class="cookie-popup">
    <div class="cookie-popup__content">
        <div class="cookie-popup__icon">
            <i data-lucide="cookie"></i>
        </div>
        <p class="cookie-popup__text">
            Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie
                политике</a>.
        </p>
        <button id="accept-cookies" class="btn btn--primary btn--sm">Принять</button>
    </div>
</div>

<div class="mobile-menu" id="mobile-overlay">
    <div class="mobile-menu__content">
        <ul class="mobile-menu__list">
            <li><a href="./#hero">Главная</a></li>
            <li><a href="./#features">Возможности</a></li>
            <li><a href="./#practice">Практика</a></li>
            <li><a href="./#education">Обучение</a></li>
            <li><a href="./#faq">FAQ</a></li>
            <li><a href="./#contact" class="btn btn--primary">Начать сейчас</a></li>
        </ul>
    </div>
</div>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="script.js"></script>
</body>

</html>