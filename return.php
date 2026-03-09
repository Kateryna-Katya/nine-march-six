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
            <h1 data-aos="fade-up">Политика <span class="text-gradient">возврата средств</span></h1>
            
            <div class="pages__content" data-aos="fade-up" data-aos-delay="100">
                <div class="info-block">
                    <h2>Условия для оформления возврата</h2>
                    <p>
                        Мы ценим ваше доверие к <strong><?= $domainTitle ?></strong>. Вы можете претендовать на полный или частичный возврат средств в рамках нашей программы экспертной поддержки в следующих ситуациях:
                    </p>
                    <ul class="styled-list">
                        <li>
                            <strong>Несоответствие программы описанию:</strong> Если содержание
                            предоставленной консультации или экспертного материала существенно отличается от программы,
                            заявленной на сайте на момент покупки.
                        </li>
                        <li>
                            <strong>Технические неисправности:</strong> При возникновении критических проблем на платформе
                            <strong><?= $fullDomain ?></strong>, которые делают доступ к AI-инструментам невозможным и не были
                            устранены в течение 48 часов.
                        </li>
                        <li>
                            <strong>«Период охлаждения»:</strong> Согласно законодательству <strong>Германии и ЕС</strong>, вы
                            имеете право отказаться от участия в течение 14 календарных
                            дней, если еще не получили доступ к основному объему материалов.
                        </li>
                    </ul>
                </div>

                <h2>Процедура запроса на возврат</h2>
                <p>
                    Чтобы инициировать процедуру возврата в рамках <strong>платформы года</strong>, пожалуйста, выполните
                    следующие шаги:
                </p>
                <div class="text-card">
                    <ol class="custom-list">
                        <li>
                            Составьте письмо и отправьте его на наш официальный email:
                            <a href="mailto:support@<?= $fullDomain ?>" class="inline-link">support@<?= $fullDomain ?></a>.
                        </li>
                        <li>
                            В теме письма укажите: <strong>«Запрос на возврат средств: <?= $domainTitle ?>»</strong>.
                        </li>
                        <li>
                            Укажите ваши данные, использованные при регистрации, и точное название выбранной практики или курса.
                        </li>
                        <li>
                            Опишите причину запроса — это поможет нам переосмыслить подход к развитию сервиса.
                        </li>
                        <li>
                            Наша экспертная поддержка рассмотрит запрос и свяжется с вами в течение 3-х рабочих дней.
                        </li>
                    </ol>
                </div>

                <h2>Сроки и способ возврата</h2>
                <p>
                    После одобрения запроса возврат денежных средств будет
                    произведен в течение 7–14 рабочих дней тем же способом, которым была совершена оплата. 
                    Фактический срок зачисления зависит от регламента работы вашего финансового учреждения в <strong>Германии</strong> или стране ЕС.
                </p>

                <div class="warning-block">
                    <h3><i data-lucide="alert-circle"></i> Исключения и ограничения</h3>
                    <ul class="styled-list">
                        <li>Запрос подан по истечении 14 календарных дней с момента оплаты.</li>
                        <li>Изучено или скачано более 50% материалов выбранной программы.</li>
                        <li>Проблема вызвана техническими неисправностями на стороне пользователя (ПО, интернет-соединение).</li>
                        <li>Нарушение Пользовательского соглашения <strong><?= $domainTitle ?></strong>.</li>
                    </ul>
                </div>

                <div class="contact-footer">
                    <h2>Свяжитесь с нами</h2>
                    <p>По всем вопросам, связанным с возвратом или условиями консультаций, обращайтесь:</p>
                    <ul class="contact-footer__list">
                        <li><strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a></li>
                        <li><strong>Телефон:</strong> <a href="tel:+493066515098">+49 30 66515098</a></li>
                        <li><strong>Адрес:</strong> Friedrichstraße 176, 10117 Berlin, Germany</li>
                    </ul>
                </div>

                <div class="pages-footer">
                    <p>Обновлено: Март 2026. <br> Платформа <?= $domainTitle ?> работает по стандартам безопасности ЕС.</p>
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