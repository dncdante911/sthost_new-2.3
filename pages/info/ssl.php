<?php
define('SECURE_ACCESS', true);
$pageTitle = "SSL сертифікати | StormHosting UA";
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/pages/ssl.css">

<style>
.ssl-hero {
    background: linear-gradient(135deg, #4a6cf7, #00c2a8);
    color: white;
    padding: 50px 0;
    text-align: center;
}
.ssl-hero svg {
    max-width: 80px;
    margin-bottom: 15px;
}
.ssl-features {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 40px auto;
    flex-wrap: wrap;
}
.ssl-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    padding: 20px;
    flex: 1 1 300px;
    text-align: center;
}
.ssl-card h3 {
    margin-top: 10px;
    font-size: 18px;
}
.ssl-tabs {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin: 30px auto;
}
.ssl-tabs button {
    background: #f2f2f2;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
}
.ssl-tabs button.active {
    background: #4a6cf7;
    color: white;
}
.ssl-pricing {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 20px auto 40px;
}
.ssl-price-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    padding: 20px;
    text-align: center;
}
.ssl-price-card h4 {
    font-size: 18px;
    margin-bottom: 10px;
}
.ssl-price-card p {
    font-size: 14px;
    color: #555;
}
.ssl-price {
    font-size: 20px;
    font-weight: bold;
    margin: 10px 0;
}
</style>

<!-- ===== HERO SECTION ===== -->
<section class="ssl-hero">
    <svg xmlns="http://www.w3.org/2000/svg" fill="#fff" viewBox="0 0 24 24">
        <path d="M17 8h-1V6a4 4 0 0 0-8 0v2H7c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h10c1.1 
                 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-5 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm3-9H9V6a3 3 0 
                 0 1 6 0v2z"/>
    </svg>
    <h1>SSL Сертифікати</h1>
    <p>Надійний захист та підвищення довіри до вашого сайту</p>
</section>

<div class="container">
    <div class="ssl-features">
        <div class="ssl-card">
            <h3>🔒 Захист даних</h3>
            <p>Шифрування трафіку між сервером та користувачем.</p>
        </div>
        <div class="ssl-card">
            <h3>🤝 Довіра клієнтів</h3>
            <p>SSL підвищує репутацію та довіру до сайту.</p>
        </div>
        <div class="ssl-card">
            <h3>📈 SEO-переваги</h3>
            <p>Пошукові системи вище ранжують сайти з SSL.</p>
        </div>
    </div>

    <div class="ssl-tabs">
        <button class="active" onclick="showTab('dv')">DV Сертифікати</button>
        <button onclick="showTab('ov')">OV Сертифікати</button>
        <button onclick="showTab('ev')">EV Сертифікати</button>
        <button onclick="showTab('wildcard')">Wildcard Сертифікати</button>
    </div>

    <div id="dv" class="ssl-pricing tab-content">
        <div class="ssl-price-card">
            <h4>Let’s Encrypt</h4>
            <p>Безкоштовний базовий сертифікат.</p>
            <div class="ssl-price">0 ₴ / рік</div>
            <a href="#" class="btn btn-primary">Замовити</a>
        </div>
        <div class="ssl-price-card">
            <h4>Comodo PositiveSSL</h4>
            <p>Простий та доступний сертифікат.</p>
            <div class="ssl-price">250 ₴ / рік</div>
            <a href="#" class="btn btn-primary">Замовити</a>
        </div>
    </div>

    <div id="ov" class="ssl-pricing tab-content" style="display:none;">
        <div class="ssl-price-card">
            <h4>Comodo OV SSL</h4>
            <p>Підтвердження організації для більшої довіри.</p>
            <div class="ssl-price">1200 ₴ / рік</div>
            <a href="#" class="btn btn-primary">Замовити</a>
        </div>
    </div>

    <div id="ev" class="ssl-pricing tab-content" style="display:none;">
        <div class="ssl-price-card">
            <h4>Comodo EV SSL</h4>
            <p>Найвищий рівень перевірки та безпеки.</p>
            <div class="ssl-price">2500 ₴ / рік</div>
            <a href="#" class="btn btn-primary">Замовити</a>
        </div>
    </div>

    <div id="wildcard" class="ssl-pricing tab-content" style="display:none;">
        <div class="ssl-price-card">
            <h4>Comodo Wildcard SSL</h4>
            <p>Захист для всіх піддоменів вашого сайту.</p>
            <div class="ssl-price">3500 ₴ / рік</div>
            <a href="#" class="btn btn-primary">Замовити</a>
        </div>
    </div>
</div>

<script>
function showTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
    document.querySelectorAll('.ssl-tabs button').forEach(btn => btn.classList.remove('active'));
    document.getElementById(tabId).style.display = 'grid';
    event.target.classList.add('active');
}
</script>

<script src="/assets/js/ssl-tabs.js"></script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
