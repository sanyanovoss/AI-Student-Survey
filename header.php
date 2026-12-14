<?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($pageTitle ?? 'AI Study Pulse') ?></title>
<link rel="stylesheet" href="assets/style.css">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
</head><body><div class="site-shell"><header class="nav"><a class="brand" href="index.php"><span class="brand-mark">✦</span> AI<span>StudyPulse</span></a><nav><a href="index.php">Головна</a><a href="about.php">Про проєкт</a><a href="survey.php">Опитування</a></nav><a class="nav-cta" href="survey.php">Долучитися <span>↗</span></a><button class="menu-toggle" aria-label="Відкрити меню" onclick="document.querySelector('nav').classList.toggle('open')">☰</button></header><main>
