<?php
declare(strict_types=1);

session_cache_limiter('');
session_start();
date_default_timezone_set('Europe/Moscow');

$businessName = 'Хозяин морей';
$rating = '4,9';
$ratingCount = 884;
$reviewCount = 366;
$address = 'Московская область, городской округ Мытищи, деревня Пирогово, Центральная ул., с1А';
$shortAddress = 'Центральная ул., с1А, д. Пирогово';
$mapUrl = 'https://yandex.ru/maps/-/CPXXyOMB';
$mapEmbedUrl = 'https://yandex.ru/map-widget/v1/?ll=37.720797%2C55.972967&mode=search&oid=226452222238&ol=biz&z=17';
$hours = 'Ежедневно 09:00-21:00';
$visualAssets = [
    'diagnostics' => [
        'src' => 'assets/images/industrial-diagnostics.jpg',
        'alt' => 'Диагностический пост автосервиса с инструментом и рабочим светом',
    ],
    'tires' => [
        'src' => 'assets/images/industrial-tires.jpg',
        'alt' => 'Зона шиномонтажа с колесами и оборудованием',
    ],
];

$phones = [
    ['label' => 'Автосервис', 'phone' => '+7 (965) 195-04-72'],
    ['label' => 'Шиномонтаж', 'phone' => '+7 (495) 109-72-94'],
    ['label' => 'Запись и консультация', 'phone' => '+7 (916) 885-89-71'],
    ['label' => 'Дополнительный номер', 'phone' => '+7 (903) 126-40-35'],
];

$serviceGroups = [
    'maintenance' => [
        'label' => 'ТО',
        'items' => [
            [
                'name' => 'Замена масла ДВС',
                'price' => 'от 1 500 ₽',
                'description' => 'Слив старого моторного масла, залив нового и обязательная замена масляного фильтра.',
                'tags' => ['масло', 'фильтр', 'регламент'],
            ],
            [
                'name' => 'Замена свечей зажигания',
                'price' => 'от 2 000 ₽',
                'description' => 'Регламентная процедура для стабильного воспламенения топливно-воздушной смеси и ровной работы двигателя.',
                'tags' => ['двигатель', 'ТО'],
            ],
            [
                'name' => 'Замена ремня ГРМ',
                'price' => 'от 12 000 ₽',
                'description' => 'Работа с комплектом ГРМ: ремень, ролики и при необходимости насос охлаждения, если он приводится ремнем.',
                'tags' => ['ГРМ', 'двигатель'],
            ],
        ],
    ],
    'diagnostics' => [
        'label' => 'Диагностика',
        'items' => [
            [
                'name' => 'Компьютерная диагностика Launch x431 Pro',
                'price' => 'от 1 000 ₽',
                'description' => 'Мультимарочный сканер для проверки электронных систем управления европейских, азиатских и американских авто.',
                'tags' => ['сканер', 'ЭБУ'],
            ],
            [
                'name' => 'Компьютерная диагностика AUTEL MaxiSys 908 Pro',
                'price' => 'от 2 000 ₽',
                'description' => 'Диагностика электронных блоков, датчиков, индикаторов и модулей с функциональностью дилерского уровня.',
                'tags' => ['AUTEL', 'электроника'],
            ],
            [
                'name' => 'Комплексная диагностика автомобиля',
                'price' => 'от 2 000 ₽',
                'description' => 'Проверка ошибок, ДВС, АКБ, ходовой, тормозной, рулевой, выхлопной систем и технических жидкостей.',
                'tags' => ['ходовая', 'тормоза', 'АКБ'],
            ],
        ],
    ],
    'repair' => [
        'label' => 'Ремонт',
        'items' => [
            [
                'name' => 'Замена сцепления',
                'price' => 'от 12 000 ₽',
                'description' => 'Демонтаж коробки передач и замена изношенных элементов: диска, корзины и выжимного подшипника.',
                'tags' => ['КПП', 'сцепление'],
            ],
            [
                'name' => 'Сход-развал HANTER, технология 3D',
                'price' => 'от 1 000 ₽',
                'description' => 'Регулировка углов установки колес. Диагностика подвески стоит 1 000 ₽ и важна для гарантии на УУК.',
                'tags' => ['3D', 'подвеска'],
            ],
        ],
    ],
    'tires' => [
        'label' => 'Шиномонтаж',
        'items' => [
            [
                'name' => 'Шиномонтаж легковых авто',
                'price' => 'от 2 200 ₽',
                'description' => 'Стоимость по радиусам: R12-R15 - 2 200 ₽, R16 - 2 400 ₽, R17 - 2 700 ₽, R18 - 3 100 ₽, R19 - 3 500 ₽, R20 - 4 000 ₽, R21 - 4 700 ₽, R22 - 5 500 ₽.',
                'tags' => ['легковые', 'R12-R22'],
            ],
            [
                'name' => 'Шиномонтаж джипов, кроссоверов и минивэнов',
                'price' => 'от 2 500 ₽',
                'description' => 'Стоимость по радиусам: R15 - 2 500 ₽, R16 - 2 800 ₽, R17 - 3 200 ₽, R18 - 3 700 ₽, R19 - 4 200 ₽, R20 - 4 700 ₽, R21 - 5 400 ₽, R22 - 6 100 ₽.',
                'tags' => ['кроссоверы', 'R15-R22'],
            ],
        ],
    ],
];

$additionalWorks = [
    'Полное сервисное обслуживание',
    'Заправка и ремонт автокондиционера',
    'Ремонт дисков',
    'Ремонт системы охлаждения',
    'Ремонт гидроусилителя руля',
    'Ремонт выхлопной системы',
    'Ремонт ходовой части',
    'Ремонт форсунок',
    'Ремонт стартеров',
    'Ремонт рулевых реек',
    'Промывка инжектора',
    'Ремонт карданных валов',
    'Ремонт топливной системы',
    'Удаление катализаторов',
    'Ремонт тормозной системы',
    'Эндоскопия двигателя',
    'Ремонт генераторов',
    'Ремонт турбокомпрессора',
    'Ремонт катализаторов',
    'Ремонт двигателя',
];

$carBrands = [
    'Audi', 'BMW', 'Mercedes-Benz', 'Volkswagen', 'Skoda', 'Toyota', 'Lexus', 'Nissan',
    'Hyundai', 'Kia', 'Mitsubishi', 'Mazda', 'Honda', 'Ford', 'Chevrolet', 'Renault',
    'Volvo', 'Subaru', 'Suzuki', 'Peugeot', 'Opel', 'Citroen', 'Chery', 'Geely',
    'Haval', 'Jetour', 'Omoda', 'TANK', 'Changan',
];

$reviewHighlights = [
    [
        'theme' => 'Честная диагностика',
        'text' => 'Все по сути, все по делу. Приговаривают только то, что нужно менять.',
        'author' => 'Сергей Р.',
    ],
    [
        'theme' => 'Быстро в сложной ситуации',
        'text' => 'Сделали диагностику, все оперативно поменяли, сами все запчасти заказали.',
        'author' => 'Светлана Г.',
    ],
    [
        'theme' => 'Без лишнего давления',
        'text' => 'По ушам не ездят, если сами не делают - объяснят и подскажут.',
        'author' => 'Евгений И.',
    ],
    [
        'theme' => 'Сроки и аккуратность',
        'text' => 'Все культурно, делается все в срок. Ценник приемлемый.',
        'author' => 'Максим Масловский',
    ],
    [
        'theme' => 'Шиномонтаж',
        'text' => 'Поменяли колеса за 12 минут. Никаких очередей.',
        'author' => 'Татьяна К.',
    ],
    [
        'theme' => 'Запчасти',
        'text' => 'Запчасти доставляют в день обращения, всегда посоветуют.',
        'author' => 'Сергей Рыльский',
    ],
];

$errors = [];
$formStatus = null;
$formMessage = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function posted(string $key, string $default = ''): string
{
    return e((string)($_POST[$key] ?? $default));
}

function tel_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', $phone);
}

function truncate_text(string $value, int $limit): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $limit, 'UTF-8');
    }

    return substr($value, 0, $limit);
}

function normalize_text(string $value, int $limit): string
{
    $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    return truncate_text($value, $limit);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string)($_POST['csrf_token'] ?? '');
    $honeypot = trim((string)($_POST['company_site'] ?? ''));
    $name = normalize_text((string)($_POST['name'] ?? ''), 80);
    $phone = normalize_text((string)($_POST['phone'] ?? ''), 40);
    $service = normalize_text((string)($_POST['service'] ?? ''), 80);
    $visitTime = normalize_text((string)($_POST['visit_time'] ?? ''), 80);
    $comment = normalize_text((string)($_POST['comment'] ?? ''), 700);
    $consent = isset($_POST['consent']);
    $phoneDigits = preg_replace('/\D+/', '', $phone) ?? '';

    if ($honeypot !== '') {
        $formStatus = 'success';
        $formMessage = 'Заявка принята. Мы свяжемся с вами в рабочее время.';
    } else {
        if (!hash_equals($_SESSION['csrf_token'], $token)) {
            $errors['form'] = 'Сессия формы устарела. Обновите страницу и отправьте заявку еще раз.';
        }

        if (strlen($phoneDigits) < 10) {
            $errors['phone'] = 'Укажите телефон, по которому можно подтвердить запись.';
        }

        if (!$consent) {
            $errors['consent'] = 'Чтобы отправить заявку, нужно согласие на обработку контактных данных.';
        }

        if ($errors === []) {
            $lead = [
                'created_at' => date(DATE_ATOM),
                'name' => $name,
                'phone' => $phone,
                'service' => $service,
                'visit_time' => $visitTime,
                'comment' => $comment,
                'source' => 'landing',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            ];

            $dataDir = __DIR__ . '/data';
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }

            $saved = file_put_contents(
                $dataDir . '/leads.jsonl',
                json_encode($lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL,
                FILE_APPEND | LOCK_EX
            );

            if ($saved === false) {
                $errors['form'] = 'Не удалось сохранить заявку. Позвоните по телефону автосервиса или попробуйте позже.';
            } else {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $_POST = [];
                $formStatus = 'success';
                $formMessage = 'Заявка принята. Администратор уточнит автомобиль, услугу и ближайшее время записи.';
            }
        }
    }
}

$allServices = [];
foreach ($serviceGroups as $groupId => $group) {
    foreach ($group['items'] as $item) {
        $item['category'] = $groupId;
        $item['categoryLabel'] = $group['label'];
        $allServices[] = $item;
    }
}

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'AutoRepair',
    'name' => $businessName,
    'description' => 'Автосервис и шиномонтаж в Пирогово: ТО, диагностика, сход-развал 3D, слесарный ремонт, шиномонтаж и заказ запчастей.',
    'url' => $mapUrl,
    'telephone' => array_map(static fn(array $phone): string => $phone['phone'], $phones),
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Пирогово',
        'addressRegion' => 'Московская область',
        'streetAddress' => 'Центральная улица, с1А',
        'addressCountry' => 'RU',
    ],
    'openingHoursSpecification' => array_map(static fn(string $day): array => [
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => $day,
        'opens' => '09:00',
        'closes' => '21:00',
    ], ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']),
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => '4.9',
        'ratingCount' => $ratingCount,
        'reviewCount' => $reviewCount,
    ],
    'paymentAccepted' => ['Cash', 'Credit Card', 'QR code'],
    'sameAs' => [$mapUrl],
    'hasOfferCatalog' => [
        '@type' => 'OfferCatalog',
        'name' => 'Услуги автосервиса',
        'itemListElement' => array_map(static fn(array $service): array => [
            '@type' => 'Offer',
            'name' => $service['name'],
            'priceSpecification' => [
                '@type' => 'PriceSpecification',
                'priceCurrency' => 'RUB',
                'description' => $service['price'],
            ],
        ], $allServices),
    ],
];
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Автосервис Хозяин морей в Пирогово - ТО, ремонт, сход-развал и шиномонтаж</title>
  <meta name="description" content="Хозяин морей: автосервис и шиномонтаж в Пирогово. Рейтинг 4,9, 884 оценки. ТО, диагностика, сход-развал 3D, слесарный ремонт, шиномонтаж. Ежедневно 09:00-21:00.">
  <meta name="robots" content="index, follow">
  <meta property="og:type" content="website">
  <meta property="og:title" content="Хозяин морей - автосервис и шиномонтаж в Пирогово">
  <meta property="og:description" content="Понятные услуги и цены от: ТО, диагностика, сход-развал 3D, ремонт, шиномонтаж. Запись по телефону или через форму.">
  <meta property="og:locale" content="ru_RU">
  <meta name="theme-color" content="#080a0c">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;750;800;900&family=Unbounded:wght@600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
  <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?></script>
</head>
<body>
  <a class="skip-link" href="#main">Перейти к содержимому</a>

  <header class="site-header" aria-label="Шапка сайта">
    <div class="container header-inner">
      <a class="brand" href="#top" aria-label="Хозяин морей, наверх">
        <span class="brand-name"><?= e($businessName) ?></span>
        <span class="brand-meta">Автосервис и шиномонтаж</span>
      </a>
      <nav class="site-nav" aria-label="Основная навигация">
        <ul class="nav-list">
          <li><a href="#services" data-scroll>Услуги</a></li>
          <li><a href="#process" data-scroll>Как работаем</a></li>
          <li><a href="#reviews" data-scroll>Отзывы</a></li>
          <li><a href="#contacts" data-scroll>Контакты</a></li>
        </ul>
      </nav>
      <div class="header-actions">
        <a class="phone-link" href="<?= e(tel_href($phones[0]['phone'])) ?>"><?= e($phones[0]['phone']) ?></a>
        <a class="button button-primary" href="#lead" data-scroll>Записаться</a>
      </div>
    </div>
  </header>

  <main id="main">
    <section class="hero" id="top" aria-labelledby="hero-title">
      <div class="container hero-shell">
        <div class="hero-copy">
          <div class="hero-badges" aria-label="Ключевая информация">
            <p class="eyebrow"><span class="status-dot" aria-hidden="true"></span><?= e($hours) ?></p>
            <p class="eyebrow eyebrow-map"><?= e($shortAddress) ?></p>
          </div>
          <h1 id="hero-title" class="hero-title">
            <span class="hero-title-mark">Хозяин морей</span>
            <span>автосервис</span>
            <span class="hero-title-place">в Пирогово</span>
          </h1>
          <p class="hero-lead">ТО, диагностика, сход-развал 3D, слесарный ремонт и шиномонтаж. Сначала объясняют работы, стоимость и срок, потом берутся за автомобиль.</p>

          <div class="hero-actions">
            <a class="button button-primary" href="#lead" data-scroll>Оставить заявку на запись</a>
            <a class="button button-secondary" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Открыть Яндекс.Карты</a>
          </div>

          <div class="trust-row hero-metrics" aria-label="Доверие по данным Яндекс.Карт">
            <div class="trust-item">
              <span class="trust-value"><?= e($rating) ?></span>
              <span class="trust-label">рейтинг на Яндекс.Картах</span>
            </div>
            <div class="trust-item">
              <span class="trust-value"><?= e((string)$ratingCount) ?></span>
              <span class="trust-label">оценки клиентов</span>
            </div>
            <div class="trust-item">
              <span class="trust-value"><?= e((string)$reviewCount) ?></span>
              <span class="trust-label">отзывов в карточке</span>
            </div>
          </div>
        </div>

        <aside class="hero-command-panel" aria-labelledby="quick-booking-title">
          <div class="hero-panel-top">
            <div>
              <span class="panel-label">Прием автомобилей</span>
              <h2 id="quick-booking-title">Запись без лишних звонков</h2>
            </div>
            <strong>09:00-21:00</strong>
          </div>

          <div class="hero-service-board" aria-label="Популярные сценарии">
            <span>ТО</span>
            <span>Диагностика</span>
            <span>Сход-развал 3D</span>
            <span>Шиномонтаж</span>
          </div>

          <div class="hero-phone-grid">
            <?php foreach ($phones as $phone): ?>
              <a class="hero-phone-tile" href="<?= e(tel_href($phone['phone'])) ?>">
                <span><?= e($phone['label']) ?></span>
                <strong><?= e($phone['phone']) ?></strong>
              </a>
            <?php endforeach; ?>
          </div>

          <div class="hero-flow" aria-label="Порядок обращения">
            <div>
              <span>01</span>
              <strong>Заявка</strong>
            </div>
            <div>
              <span>02</span>
              <strong>Осмотр</strong>
            </div>
            <div>
              <span>03</span>
              <strong>Смета</strong>
            </div>
            <div>
              <span>04</span>
              <strong>Ремонт</strong>
            </div>
          </div>

          <div class="mini-note">Перед началом работ уточните итоговую стоимость, список запчастей и срок. Это самый короткий путь избежать неожиданной суммы.</div>
        </aside>
      </div>
    </section>

    <section class="section" aria-labelledby="risk-title">
      <div class="container">
        <div class="section-heading section-heading-composed">
          <h2 id="risk-title">Что здесь закрывает главные страхи клиента</h2>
          <p>Блоки сайта построены вокруг решений, которые чаще всего нужны перед визитом в автосервис: цена, доверие, сроки, запись и понятный маршрут.</p>
        </div>
        <div class="risk-grid">
          <article class="risk-card">
            <h3>Не переплатить</h3>
            <p>Цены показаны как «от», а спорные места вынесены отдельно: радиус колес, сложность регулировки, диагностика подвески для сход-развала.</p>
          </article>
          <article class="risk-card">
            <h3>Понять объем работ</h3>
            <p>Услуги сгруппированы по задачам: ТО, диагностика, ремонт, шиномонтаж. Клиенту не нужно разбирать длинный прайс.</p>
          </article>
          <article class="risk-card">
            <h3>Доверять качеству</h3>
            <p>Рейтинг 4,9, 884 оценки и отзывы показывают повторные обращения, аккуратность, скорость и отсутствие навязывания лишнего.</p>
          </article>
          <article class="risk-card">
            <h3>Быстро записаться</h3>
            <p>Телефон доступен в шапке, в мобильной нижней панели и в форме. На телефоне основные действия остаются в зоне большого пальца.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="services" aria-labelledby="services-title">
      <div class="container">
        <div class="section-heading">
          <h2 id="services-title">Услуги и ориентиры по стоимости</h2>
          <p>Цены из карточки бизнеса. Итоговая сумма зависит от автомобиля, состояния узлов, радиуса колес, выбранных запчастей и объема работ.</p>
        </div>

        <div class="service-toolbar" aria-label="Фильтр услуг">
          <button class="filter-button is-active" type="button" data-filter="all" aria-pressed="true">Все</button>
          <?php foreach ($serviceGroups as $groupId => $group): ?>
            <button class="filter-button" type="button" data-filter="<?= e($groupId) ?>" aria-pressed="false"><?= e($group['label']) ?></button>
          <?php endforeach; ?>
        </div>

        <div class="service-grid" aria-live="polite">
          <?php foreach ($allServices as $service): ?>
            <article class="service-card" data-service-card data-category="<?= e($service['category']) ?>">
              <div class="service-top">
                <h3><?= e($service['name']) ?></h3>
                <span class="service-price"><?= e($service['price']) ?></span>
              </div>
              <p><?= e($service['description']) ?></p>
              <div class="service-meta" aria-label="Метки услуги">
                <span class="chip"><?= e($service['categoryLabel']) ?></span>
                <?php foreach ($service['tags'] as $tag): ?>
                  <span class="chip"><?= e($tag) ?></span>
                <?php endforeach; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="price-note">
          Сход-развал: ниже в карточке указаны ориентировочные цены, они могут меняться в зависимости от особенностей регулировки автомобиля. Диагностика подвески - 1 000 ₽ и важна для гарантии на углы установки колес.
        </div>

        <details class="details-panel">
          <summary>Показать другие виды работ и марки автомобилей</summary>
          <div class="details-content">
            <p>По данным карточки сервиса доступны и другие работы:</p>
            <ul class="compact-list" aria-label="Другие виды работ">
              <?php foreach ($additionalWorks as $work): ?>
                <li class="chip"><?= e($work) ?></li>
              <?php endforeach; ?>
            </ul>
            <p>Марки и типы авто из карточки:</p>
            <ul class="compact-list" aria-label="Марки автомобилей">
              <?php foreach ($carBrands as $brand): ?>
                <li class="chip"><?= e($brand) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </details>
      </div>
    </section>

    <section class="section" id="process" aria-labelledby="process-title">
      <div class="container">
        <div class="section-heading">
          <h2 id="process-title">Как проходит обращение</h2>
          <p>Сценарий сделан коротким: клиент быстро понимает следующий шаг и не остается один на один с непонятной сметой.</p>
        </div>
        <div class="steps-grid">
          <article class="step-card">
            <span class="step-number">1</span>
            <h3>Заявка или звонок</h3>
            <p>Вы называете автомобиль, задачу и удобное время. Для шиномонтажа и сезонной записи лучше не приезжать без предупреждения.</p>
          </article>
          <article class="step-card">
            <span class="step-number">2</span>
            <h3>Осмотр или диагностика</h3>
            <p>При непонятной причине сначала проверяют систему: электронику, ходовую, тормоза, рулевое, жидкости или другой нужный узел.</p>
          </article>
          <article class="step-card">
            <span class="step-number">3</span>
            <h3>Согласование</h3>
            <p>До ремонта важно согласовать работы, запчасти, ориентир по стоимости и срок. Это снижает риск переплаты и недопонимания.</p>
          </article>
          <article class="step-card">
            <span class="step-number">4</span>
            <h3>Ремонт и выдача</h3>
            <p>После работ уточните рекомендации по текущему состоянию автомобиля и сохраните информацию для следующего ТО.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="features-title">
      <div class="container">
        <div class="section-heading">
          <h2 id="features-title">Условия, которые влияют на удобство визита</h2>
          <p>Здесь только то, что помогает клиенту принять решение до поездки.</p>
        </div>
        <div class="visual-proof-grid" aria-label="Рабочие зоны автосервиса">
          <figure class="industrial-photo proof-photo proof-photo-wide">
            <img src="<?= e($visualAssets['diagnostics']['src']) ?>" alt="<?= e($visualAssets['diagnostics']['alt']) ?>" width="1200" height="760" loading="lazy">
            <figcaption>
              <span>Диагностика</span>
              <strong>Сначала причина и объем работ, затем ремонт</strong>
            </figcaption>
          </figure>
          <figure class="industrial-photo proof-photo">
            <img src="<?= e($visualAssets['tires']['src']) ?>" alt="<?= e($visualAssets['tires']['alt']) ?>" width="900" height="760" loading="lazy">
            <figcaption>
              <span>Шиномонтаж</span>
              <strong>Отдельный быстрый сценарий для сезонного визита</strong>
            </figcaption>
          </figure>
        </div>
        <div class="feature-grid">
          <article class="feature-item">
            <h3>Оплата</h3>
            <p>Картой, QR-кодом или наличными.</p>
          </article>
          <article class="feature-item">
            <h3>На месте</h3>
            <p>Парковка, туалет, предварительная запись, частичная доступность помещения на инвалидной коляске и пандус.</p>
          </article>
          <article class="feature-item">
            <h3>Гарантия</h3>
            <p>В карточке указана гарантия. По сход-развалу отдельно отмечена диагностика подвески для предоставления гарантии.</p>
          </article>
          <article class="feature-item">
            <h3>Шиномонтаж рядом</h3>
            <p>В отзывах часто выделяют скорость шиномонтажа и возможность сезонного хранения шин.</p>
          </article>
          <article class="feature-item">
            <h3>Запчасти</h3>
            <p>Клиенты в отзывах отмечают быстрый заказ и подбор запчастей. Стоимость лучше согласовать до начала работ.</p>
          </article>
          <article class="feature-item">
            <h3>Посещение с животными</h3>
            <p>В карточке указано, что посещение разрешено с кошками и собаками.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="reviews" aria-labelledby="reviews-title">
      <div class="container">
        <div class="reviews-head">
          <div class="section-heading">
            <h2 id="reviews-title">Что повторяется в отзывах</h2>
            <p>Отзывы не перегружают страницу: они показывают ключевые причины доверия и реальные ожидания клиента.</p>
          </div>
          <div class="rating-badge" aria-label="Рейтинг 4,9 на основе 884 оценок">
            <strong><?= e($rating) ?></strong>
            <span><?= e((string)$ratingCount) ?> оценки, <?= e((string)$reviewCount) ?> отзывов</span>
          </div>
        </div>
        <div class="review-grid">
          <?php foreach ($reviewHighlights as $review): ?>
            <article class="review-card">
              <span class="review-theme"><?= e($review['theme']) ?></span>
              <blockquote><?= e($review['text']) ?></blockquote>
              <cite><?= e($review['author']) ?></cite>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="warning-strip">
          В отзывах также встречаются претензии к ожиданию, согласованию цены и сход-развалу. Поэтому на лендинге отдельно указаны предварительная запись, диагностика подвески для гарантии на УУК и рекомендация согласовать работы и запчасти до ремонта.
        </div>
      </div>
    </section>

    <section class="lead-section" id="lead" aria-labelledby="lead-title">
      <div class="container lead-grid">
        <div class="lead-copy">
          <h2 id="lead-title">Записаться или уточнить стоимость</h2>
          <p>Оставьте телефон и задачу. Чем точнее описание, тем быстрее администратор сможет подобрать ближайшее время и передать мастеру контекст.</p>
          <ul class="lead-checks">
            <li>Для ТО укажите марку, модель, двигатель и нужные расходники.</li>
            <li>Для диагностики опишите симптом: звук, ошибка, течь, поведение автомобиля.</li>
            <li>Для шиномонтажа укажите радиус колес и тип автомобиля.</li>
          </ul>
        </div>

        <form class="lead-form" id="lead-form" method="post" action="#lead" novalidate>
          <?php if ($formStatus === 'success'): ?>
            <div class="form-alert form-alert-success" role="status"><?= e($formMessage) ?></div>
          <?php endif; ?>
          <?php if ($errors !== []): ?>
            <div class="form-alert form-alert-error" role="alert"><?= e($errors['form'] ?? 'Проверьте поля формы и отправьте заявку еще раз.') ?></div>
          <?php endif; ?>

          <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
          <div class="honeypot" aria-hidden="true">
            <label for="company_site">Сайт компании</label>
            <input id="company_site" name="company_site" type="text" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-grid">
            <div class="field">
              <label for="name">Имя</label>
              <input id="name" name="name" type="text" autocomplete="name" value="<?= posted('name') ?>" placeholder="Как к вам обращаться">
            </div>

            <div class="field">
              <label for="phone">Телефон для связи</label>
              <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" value="<?= posted('phone') ?>" placeholder="+7..." aria-describedby="phone-help <?= isset($errors['phone']) ? 'phone-error' : '' ?>" required>
              <small id="phone-help">Номер нужен только для подтверждения записи.</small>
              <?php if (isset($errors['phone'])): ?>
                <span class="field-error" id="phone-error"><?= e($errors['phone']) ?></span>
              <?php endif; ?>
            </div>

            <div class="field">
              <label for="service">Что нужно сделать</label>
              <select id="service" name="service">
                <option value="">Пока не знаю, нужна консультация</option>
                <?php foreach ($allServices as $service): ?>
                  <?php $selected = (($_POST['service'] ?? '') === $service['name']) ? 'selected' : ''; ?>
                  <option value="<?= e($service['name']) ?>" <?= $selected ?>><?= e($service['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="field">
              <label for="visit_time">Когда удобно</label>
              <select id="visit_time" name="visit_time">
                <?php
                $timeOptions = ['Сегодня', 'Завтра', 'В ближайшие дни', 'Нужна консультация по времени'];
                foreach ($timeOptions as $option):
                    $selected = (($_POST['visit_time'] ?? '') === $option) ? 'selected' : '';
                ?>
                  <option value="<?= e($option) ?>" <?= $selected ?>><?= e($option) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="field">
              <label for="comment">Автомобиль и задача</label>
              <textarea id="comment" name="comment" placeholder="Например: Toyota Camry, замена масла; или тянет вправо после ремонта подвески"><?= posted('comment') ?></textarea>
            </div>

            <label class="checkbox-line" for="consent">
              <input id="consent" name="consent" type="checkbox" value="1" <?= isset($_POST['consent']) ? 'checked' : '' ?> aria-describedby="<?= isset($errors['consent']) ? 'consent-error' : 'consent-help' ?>" required>
              <span>Согласен на обработку контактных данных для ответа на заявку, принимаю <a href="consent.php" target="_blank" rel="noopener">согласие на обработку персональных данных</a> и <a href="privacy.php" target="_blank" rel="noopener">политику обработки персональных данных</a>.</span>
            </label>
            <?php if (isset($errors['consent'])): ?>
              <span class="field-error" id="consent-error"><?= e($errors['consent']) ?></span>
            <?php else: ?>
              <span class="form-hint" id="consent-help">Данные сохраняются в файле заявок на сервере и не публикуются на сайте.</span>
            <?php endif; ?>

            <button class="button button-primary" type="submit" data-submit>Отправить заявку</button>
          </div>
          <p class="form-hint">Срочно? Позвоните: <a href="<?= e(tel_href($phones[0]['phone'])) ?>"><?= e($phones[0]['phone']) ?></a>.</p>
        </form>
      </div>
    </section>

    <section class="section" id="contacts" aria-labelledby="contacts-title">
      <div class="container">
        <div class="section-heading">
          <h2 id="contacts-title">Контакты и маршрут</h2>
          <p>Адрес, график и телефоны вынесены в конец и продублированы в шапке, чтобы клиент мог вернуться к ним в любой момент.</p>
        </div>
        <div class="contact-grid">
          <article class="contact-card">
            <ul class="contact-list">
              <li>
                <span class="contact-label">Адрес</span>
                <span class="contact-value"><?= e($address) ?></span>
              </li>
              <li>
                <span class="contact-label">График</span>
                <span class="contact-value"><?= e($hours) ?></span>
              </li>
              <li>
                <span class="contact-label">Телефоны</span>
                <span class="contact-value phone-stack">
                  <?php foreach ($phones as $phone): ?>
                    <a href="<?= e(tel_href($phone['phone'])) ?>"><?= e($phone['label']) ?>: <?= e($phone['phone']) ?></a>
                  <?php endforeach; ?>
                </span>
              </li>
              <li>
                <span class="contact-label">Карточка</span>
                <span class="contact-value"><a href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Посмотреть на Яндекс.Картах</a></span>
              </li>
            </ul>
            <div class="map-actions">
              <a class="button button-primary" href="#lead" data-scroll>Записаться</a>
              <a class="button button-secondary" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Построить маршрут</a>
            </div>
          </article>
          <div class="map-visual" aria-label="Интерактивная Яндекс Карта с точным адресом автосервиса">
            <iframe
              title="Яндекс Карта: Хозяин морей, Центральная улица, с1А, деревня Пирогово"
              src="<?= e($mapEmbedUrl) ?>"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              allowfullscreen>
            </iframe>
            <div class="map-glass-caption">
              <span>Точный адрес</span>
              <strong><?= e($shortAddress) ?></strong>
              <a href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Открыть карточку в Яндекс.Картах</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="faq-title">
      <div class="container">
        <div class="section-heading">
          <h2 id="faq-title">Короткие ответы перед визитом</h2>
          <p>FAQ закрывает вопросы, которые чаще всего мешают записаться прямо сейчас.</p>
        </div>
        <div class="faq-list">
          <details class="faq-item">
            <summary>Почему цены указаны «от»?</summary>
            <p>Потому что итог зависит от автомобиля, состояния узлов, радиуса колес, доступа к деталям и выбранных запчастей. Перед ремонтом лучше согласовать смету.</p>
          </details>
          <details class="faq-item">
            <summary>Можно ли приехать без записи?</summary>
            <p>В отзывах есть примеры, когда приняли без записи, но также часто отмечают плотную запись. Чтобы не ждать, лучше заранее позвонить или оставить заявку.</p>
          </details>
          <details class="faq-item">
            <summary>Что важно знать про сход-развал?</summary>
            <p>В карточке отдельно указано: диагностика подвески стоит 1 000 ₽ и важна для гарантии на углы установки колес. Цены могут меняться из-за особенностей регулировки автомобиля.</p>
          </details>
          <details class="faq-item">
            <summary>Какие способы оплаты доступны?</summary>
            <p>Картой, QR-кодом или наличными.</p>
          </details>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand-block">
        <a class="brand footer-brand" href="#top" aria-label="Хозяин морей, наверх">
          <span class="brand-name"><?= e($businessName) ?></span>
          <span class="brand-meta">Автосервис и шиномонтаж</span>
        </a>
        <p>ТО, диагностика, сход-развал 3D, ремонт и шиномонтаж в Пирогово. Ежедневно с 09:00 до 21:00.</p>
      </div>

      <div class="footer-column">
        <h2>Разделы</h2>
        <ul>
          <li><a href="#services" data-scroll>Услуги</a></li>
          <li><a href="#process" data-scroll>Как работаем</a></li>
          <li><a href="#reviews" data-scroll>Отзывы</a></li>
          <li><a href="#contacts" data-scroll>Контакты</a></li>
          <li><a href="#lead" data-scroll>Записаться</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h2>Контакты</h2>
        <ul>
          <li><?= e($shortAddress) ?></li>
          <li><?= e($hours) ?></li>
          <li><a href="<?= e(tel_href($phones[0]['phone'])) ?>"><?= e($phones[0]['phone']) ?></a></li>
          <li><a href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Яндекс.Карты</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h2>Документы</h2>
        <ul>
          <li><a href="privacy.php">Политика обработки персональных данных</a></li>
          <li><a href="consent.php">Согласие на обработку персональных данных</a></li>
          <li><a href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Карточка организации</a></li>
        </ul>
      </div>

      <div class="footer-bottom">
        <span>© <?= date('Y') ?> <?= e($businessName) ?>.</span>
        <span><?= e($address) ?></span>
        <span class="photo-credit">Фото: Shixart1985 / CC BY 2.0; Visitor7 / CC BY-SA 3.0, Wikimedia Commons.</span>
      </div>
    </div>
  </footer>

  <div class="mobile-cta" aria-label="Быстрые действия">
    <a class="button button-secondary" href="<?= e(tel_href($phones[0]['phone'])) ?>">Позвонить</a>
    <a class="button button-primary" href="#lead" data-scroll>Записаться</a>
  </div>

  <script src="assets/script.js" defer></script>
</body>
</html>
