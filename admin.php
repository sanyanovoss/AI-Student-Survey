<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Адміністратор — AI Study Pulse';
$adminUser = 'admin';
$adminPass = 'AIpulse2026!'; // Навчальний пароль. Змініть перед публікацією.
if (isset($_POST['logout'])) { session_destroy(); header('Location: admin.php'); exit; }
if (!isset($_SESSION['admin'])) {
  $loginError = '';
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['username'] ?? '') === $adminUser && ($_POST['password'] ?? '') === $adminPass) { $_SESSION['admin'] = true; header('Location: admin.php'); exit; }
    $loginError = 'Неправильний логін або пароль.';
  }
  include __DIR__ . '/includes/header.php'; ?>
  <section class="login-wrap"><div class="login-card"><span class="eyebrow">RESTRICTED ACCESS</span><h1>Admin <span class="gradient">portal</span></h1><p>Увійдіть для перегляду збережених відповідей.</p><?php if ($loginError): ?><div class="alert"><?= h($loginError) ?></div><?php endif; ?><form method="POST"><label>Логін<input name="username" required autocomplete="username"></label><label>Пароль<input type="password" name="password" required autocomplete="current-password"></label><button class="btn primary" type="submit">Увійти ↗</button></form><small>Навчальний доступ: admin / AIpulse2026!</small></div></section>
  <?php include __DIR__ . '/includes/footer.php'; exit;
}
$responses = load_responses();
if (isset($_GET['export'])) { header('Content-Type: application/json; charset=utf-8'); header('Content-Disposition: attachment; filename="survey_export.json"'); echo json_encode($responses, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE); exit; }
include __DIR__ . '/includes/header.php';
?>
<section class="admin-page"><div class="admin-head"><div><span class="eyebrow">PRIVATE DASHBOARD</span><h1>Survey <span class="gradient">responses</span></h1><p>Усі відповіді, збережені у папці survey.</p></div><div class="admin-actions"><a class="btn ghost" href="admin.php?export=1">Експорт JSON ↓</a><form method="POST"><button class="btn ghost" name="logout" value="1">Вийти</button></form></div></div><div class="metric-card"><span>Загальна кількість відповідей</span><strong><?= count($responses) ?></strong><small>AI STUDY PULSE / DATASET</small></div>
<?php if (!$responses): ?><div class="empty-state">Поки немає відповідей. Заповніть анкету для тестування.</div><?php else: ?><div class="response-list"><?php foreach (array_reverse($responses) as $r): ?><article class="response-card"><div class="response-title"><div><strong><?= h($r['name'] ?? '—') ?></strong><span><?= h($r['email'] ?? '—') ?></span></div><time><?= h($r['submitted_at'] ?? '—') ?></time></div><dl><?php foreach (($r['answers'] ?? []) as $key=>$answer): ?><div><dt><?= h(question_label($key)) ?></dt><dd><?= h($answer) ?></dd></div><?php endforeach; ?></dl></article><?php endforeach; ?></div><?php endif; ?></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
