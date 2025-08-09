<?php
define('SECURE_ACCESS', true);
$pageTitle = "База знань | StormHosting UA";
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/pages/faq-cards.css">

<section class="faq-hero">
    <div class="container hero-inner">
        <h1>📚 База знань StormHosting UA</h1>
        <p>Відповіді на найпопулярніші запитання та інструкції по роботі з нашими послугами</p>
        <input type="text" id="faqSearch" placeholder="Пошук по базі знань..." />
    </div>
</section>

<div class="container faq-grid">
<?php
$faqCategories = [
    [
        "icon" => "🌐",
        "title" => "Веб-хостинг",
        "desc" => "Інформація про тарифи, налаштування та керування хостингом.",
        "links" => [
            ["title" => "Що таке віртуальний хостинг?", "url" => "#"],
            ["title" => "Як завантажити сайт через FTP?", "url" => "/wiki/ftp-upload.php"],
            ["title" => "Налаштування PHP-версії", "url" => "#"]
        ]
    ],
    [
        "icon" => "💻",
        "title" => "VPS / VDS",
        "desc" => "Налаштування, адміністрування та безпека VPS серверів.",
        "links" => [
            ["title" => "Підключення по SSH", "url" => "#"],
            ["title" => "Налаштування брандмауера", "url" => "#"],
            ["title" => "Автоматичні бекапи", "url" => "#"]
        ]
    ],
    [
        "icon" => "🔑",
        "title" => "Домени",
        "desc" => "Реєстрація, перенесення та налаштування доменних імен.",
        "links" => [
            ["title" => "Як зареєструвати домен?", "url" => "#"],
            ["title" => "Зміна NS-серверів", "url" => "#"],
            ["title" => "Продовження домену", "url" => "#"]
        ]
    ],
    [
        "icon" => "🔒",
        "title" => "SSL сертифікати",
        "desc" => "Встановлення, налаштування та оновлення SSL.",
        "links" => [
            ["title" => "Безкоштовний Let’s Encrypt", "url" => "#"],
            ["title" => "Встановлення платного SSL", "url" => "#"],
            ["title" => "Перевірка роботи SSL", "url" => "#"]
        ]
    ],
    [
        "icon" => "👤",
        "title" => "Особистий кабінет та послуги",
        "desc" => "Керування акаунтом, тарифами та оплатами.",
        "links" => [
            ["title" => "Вхід та відновлення паролю", "url" => "#"],
            ["title" => "Замовлення нової послуги", "url" => "#"],
            ["title" => "Перегляд історії оплат", "url" => "#"]
        ]
    ],
    [
        "icon" => "🖧",
        "title" => "Доменні імена та DNS",
        "desc" => "Керування зонами DNS та налаштування записів.",
        "links" => [
            ["title" => "Додавання A-запису", "url" => "#"],
            ["title" => "Налаштування MX-записів", "url" => "#"],
            ["title" => "Перевірка DNS", "url" => "#"]
        ]
    ],
    [
        "icon" => "⚙️",
        "title" => "Панель ISPmanager 6.2",
        "desc" => "Інструкції по роботі з панеллю керування ISPmanager.",
        "links" => [
            ["title" => "Створення нового сайту", "url" => "#"],
            ["title" => "Управління базами даних", "url" => "#"],
            ["title" => "Налаштування резервних копій", "url" => "#"]
        ]
    ],
    [
        "icon" => "🔧",
        "title" => "Технології та сторонні додатки",
        "desc" => "Робота з CMS, модулями та іншими додатками.",
        "links" => [
            ["title" => "Встановлення WordPress", "url" => "#"],
            ["title" => "Оптимізація під Joomla", "url" => "#"],
            ["title" => "Інтеграція з Cloudflare", "url" => "#"]
        ]
    ]
];

foreach ($faqCategories as $cat) {
    echo "<div class='faq-card'>";
    echo "<div class='faq-icon'>{$cat['icon']}</div>";
    echo "<h3>{$cat['title']}</h3>";
    echo "<p>{$cat['desc']}</p>";
    echo "<ul>";
    foreach ($cat['links'] as $link) {
        echo "<li><a href='{$link['url']}'>{$link['title']}</a></li>";
    }
    echo "</ul>";
    echo "</div>";
}
?>
</div>

<section class="faq-hero">
    <div class="container hero-inner">
        <h1>📚 База знань StormHosting UA</h1>
        <p>Відповіді на найпопулярніші запитання та інструкції по роботі з нашими послугами</p>
        <input type="text" id="faqSearch" placeholder="Пошук по базі знань..." />
    </div>
</section>

<script src="/assets/js/faq-cards.js"></script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
