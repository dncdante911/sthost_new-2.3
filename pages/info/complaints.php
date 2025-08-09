<?php
define('SECURE_ACCESS', true);
$pageTitle = "Книга скарг та пропозицій | StormHosting UA";
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/pages/complaints.css">
<script src="/assets/js/complaints.js" defer></script>

<section class="complaints-hero">
    <div class="container">
        <h1>📖 Книга скарг та пропозицій</h1>
        <p>Ми цінуємо ваші відгуки! Залиште скаргу, пропозицію або інше повідомлення — ми обов’язково розглянемо його.</p>
    </div>
</section>

<section class="complaints-form container">
    <form id="complaintForm">
        <label for="name">Ім’я *</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required>

        <label for="type">Тип повідомлення *</label>
        <select id="type" name="type" required>
            <option value="">Оберіть тип</option>
            <option value="Скарга">Скарга</option>
            <option value="Пропозиція">Пропозиція</option>
            <option value="Інше">Інше</option>
        </select>

        <label for="subject">Тема *</label>
        <input type="text" id="subject" name="subject" required>

        <label for="message">Текст повідомлення *</label>
        <textarea id="message" name="message" rows="5" required></textarea>

        <button type="submit" class="btn btn-primary">Надіслати</button>
        <div id="formStatus" class="form-status"></div>
    </form>
</section>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
