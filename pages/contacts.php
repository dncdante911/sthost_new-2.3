<?php
define('SECURE_ACCESS', true);
$pageTitle = "Контакти | StormHosting UA";
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/pages/contacts.css">
<script src="/assets/js/contacts.js" defer></script>

<section class="contacts-hero">
    <div class="container">
        <h1>📞 Контакти StormHosting UA</h1>
        <p>Зв’яжіться з нами будь-яким зручним способом або залиште повідомлення через форму.</p>
    </div>
</section>

<section class="contacts-info container">
    <div class="contact-card">
        <h3>📧 Email</h3>
        <p><a href="mailto:support@sthost.pro">support@sthost.pro</a></p>
    </div>
    <div class="contact-card">
        <h3>📱 Телефон</h3>
        <p><a href="tel:+380996239637">+38 (099) 623-96-37</a></p>
    </div>
    <div class="contact-card">
        <h3>📍 Адреса</h3>
        <p>Україна, м. Дніпро</p>
    </div>
    <div class="contact-card">
        <h3>🕒 Графік роботи</h3>
        <p>Пн-Пт: 09:00 – 18:00</p>
    </div>
</section>

<section class="contact-form-section container">
    <h2>Форма зворотного зв’язку</h2>
    <form id="contactForm">
        <label for="name">Ім’я *</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Повідомлення *</label>
        <textarea id="message" name="message" rows="4" required></textarea>

        <button type="submit" class="btn btn-primary">Надіслати</button>
        <div id="formStatus" class="form-status"></div>
    </form>
</section>

<section class="server-status container">
    <h2>Статус серверів</h2>
    <div class="server-cards">
        <div class="server-card" data-location="dnipro">
            <h3>Дніпро</h3>
            <div class="status-indicator offline"></div>
            <p class="status-text">Перевірка...</p>
        </div>
        <div class="server-card" data-location="kyiv">
            <h3>Київ</h3>
            <div class="status-indicator offline"></div>
            <p class="status-text">Перевірка...</p>
        </div>
    </div>
</section>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
