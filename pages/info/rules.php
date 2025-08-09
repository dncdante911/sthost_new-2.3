<?php
define('SECURE_ACCESS', true);
$pageTitle = "Правила надання послуг | StormHosting UA";
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/pages/rules.css">

<section class="rules-hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>📜 Правила надання послуг</h1>
            <p>Виберіть категорію нижче, щоб переглянути PDF-документ з актуальними правилами StormHosting UA.</p>
        </div>
    </div>
</section>

<div class="container rules-container">
    <div class="rules-tabs">
        <button class="tab-link active" data-pdf="/rules/ДОГОВІР ПУБЛІЧНОЇ ОФЕРТИ.pdf">Загальні</button>
        <button class="tab-link" data-pdf="/rules/hosting.pdf">Хостинг</button>
        <button class="tab-link" data-pdf="/rules/vps.pdf">VPS / VDS</button>
        <button class="tab-link" data-pdf="/rules/domain.pdf">Домени</button>
    </div>

    <div id="rules-content" class="rules-content">
        <iframe id="rules-pdf-viewer" src="/rules/general.pdf" width="100%" height="600px" style="border:none;"></iframe>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const pdfViewer = document.getElementById("rules-pdf-viewer");
    const tabs = document.querySelectorAll(".tab-link");

    tabs.forEach(tab => {
        tab.addEventListener("click", () => {
            tabs.forEach(t => t.classList.remove("active"));
            tab.classList.add("active");
            pdfViewer.src = tab.dataset.pdf;
        });
    });
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
