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
            <h1 data-aos="fade-up">Политика <span class="text-gradient">конфиденциальности</span></h1>

            <div class="pages__content" data-aos="fade-up" data-aos-delay="100">
                <p>
                    Политика конфиденциальности распространяется на персональные данные,
                    предоставляемые клиентами <strong><?= $domainTitle ?></strong>, как для оказания различного рода
                    услуг по консалтингу, так и для других взаимодействий в электронном
                    формате, а также при участии клиентов в экспертных программах и акциях.
                </p>

                <div class="info-block">
                    <p>
                        <strong><?= $domainTitle ?></strong> оставляет за собой право вносить изменения и дополнения
                        в действующие положения. Эти изменения будут иметь приоритет над текущими. Обратите внимание, 
                        что наши услуги могут содержать ссылки на ресурсы третьих лиц, имеющих собственные положения. 
                        Предоставляя свои данные, вы даете полное согласие на их обработку способами, предусмотренными настоящей Политикой.
                    </p>
                </div>

                <h2>Порядок сбора и хранения данных</h2>
                <p>
                    <strong><?= $domainTitle ?></strong> собирает данные только с согласия пользователя и исключительно для 
                    предоставления качественных услуг: доступа к платформе, участия в стратегических сессиях и внедрения инноваций.
                </p>

                

                <ul class="styled-list">
                    <li><strong>Безопасность:</strong> Мы используем полный комплекс мер, включая современные протоколы шифрования.</li>
                    <li><strong>Срок хранения:</strong> Максимальный срок составляет 75 лет с даты получения информации.</li>
                    <li><strong>Уничтожение:</strong> Обезличивание или блокирование данных осуществляется по достижении целей сбора или по запросу клиента.</li>
                </ul>

                <h2>Техническая информация</h2>
                <p>При посещении ресурса <strong><?= $fullDomain ?></strong> автоматически фиксируются:</p>
                <ul class="styled-list">
                    <li>Время доступа, IP-адрес и тип браузера;</li>
                    <li>Источники обращения и посещаемые страницы;</li>
                    <li>Просмотры информационных и рекламных блоков;</li>
                    <li>Номер телефона (при совершении звонка по контактам сайта).</li>
                </ul>

                <div class="warning-block">
                    <h3><i data-lucide="user-check"></i> Аутентификация и персонализация</h3>
                    <p>
                        При заполнении форм обратной связи мы собираем имя пользователя, e-mail и номер телефона. 
                        Это необходимо для оперативной связи и адаптации AI-инструментов под ваши задачи.
                    </p>
                </div>

                <h2>Цели обработки данных</h2>
                <ul class="styled-list">
                    <li>Предоставление консалтинговых услуг и доступа к аналитике;</li>
                    <li>Учет пожеланий при разработке новых технологических решений;</li>
                    <li>Информирование об акциях, скидках и новых материалах в блоге;</li>
                    <li>Обеспечение экспертной поддержки на всех этапах.</li>
                </ul>

                <h2>Передача данных третьим лицам</h2>
                <p><strong><?= $domainTitle ?></strong> не передает данные третьим лицам, за исключением:</p>
                <ul class="styled-list">
                    <li>Получения прямого согласия пользователя;</li>
                    <li>Требования компетентных органов Германии в соответствии с законом;</li>
                    <li>Случаев стратегического слияния или поглощения компании.</li>
                </ul>

                <div class="confirmation-banner">
                    <p>
                        <strong>Права пользователя (GDPR):</strong> Вы можете отредактировать свои данные или полностью 
                        прекратить их обработку. Для этого свяжитесь с нами: 
                        <a href="mailto:hello@<?= $fullDomain ?>" class="inline-link">hello@<?= $fullDomain ?></a>.
                    </p>
                </div>

                <div class="pages-footer">
                    <p>Проект <?= $domainTitle ?>. <br> Актуально на: Март 2026</p>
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