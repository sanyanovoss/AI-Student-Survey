<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Опитування — AI Study Pulse';
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) $errors[] = 'Сесія форми завершилася. Оновіть сторінку та спробуйте ще раз.';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $usage = $_POST['usage'] ?? '';
    $purpose = $_POST['purpose'] ?? '';
    $frequency = $_POST['frequency'] ?? '';
    $trust = $_POST['trust'] ?? '';
    $impact = $_POST['impact'] ?? '';
    if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Вкажіть ім’я (до 100 символів).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Вкажіть коректну електронну пошту.';
    $allowed = [
      'usage' => ['Так, регулярно','Іноді','Пробував(-ла) кілька разів','Ще не використовував(-ла)'],
      'purpose' => ['Пояснення складних тем','Пошук інформації та ідей','Написання коду / виконання завдань','Підготовка текстів і презентацій','Інше'],
      'frequency' => ['Щодня','Кілька разів на тиждень','Кілька разів на місяць','Рідко або ніколи'],
      'trust' => ['Зазвичай довіряю, але перевіряю','Довіряю частково','Майже завжди перевіряю','Не довіряю без перевірки'],
      'impact' => ['Допомагає краще зрозуміти матеріал','Економить час','Може знижувати самостійність','Поки не бачу значного впливу']
    ];
    foreach ($allowed as $key => $options) if (!in_array($_POST[$key] ?? '', $options, true)) $errors[] = 'Оберіть допустимий варіант у кожному питанні.';
    if (!$errors) {
        $submittedAt = date('Y-m-d H:i:s');
        $entry = ['name'=>$name,'email'=>$email,'answers'=>['usage'=>$usage,'purpose'=>$purpose,'frequency'=>$frequency,'trust'=>$trust,'impact'=>$impact],'submitted_at'=>$submittedAt];
        $filename = 'response_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.json';
        $saved = file_put_contents(__DIR__ . '/survey/' . $filename, json_encode($entry, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE), LOCK_EX);
        if ($saved === false) $errors[] = 'Не вдалося зберегти відповідь. Перевірте права доступу до папки survey.';
        else $success = true;
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="form-page">
  <div class="form-intro"><span class="eyebrow">STUDENT SURVEY / 02 MIN</span><h1>Твій досвід.<br><span class="gradient">Твоя думка.</span></h1><p>Заповни коротку анкету про використання штучного інтелекту в навчанні. Усі поля обов’язкові.</p><div class="progress-note">● 5 запитань <span>● Навчальне дослідження</span></div></div>
  <div class="form-card">
  <?php if ($success): ?>
    <div class="success-state"><div class="success-icon">✓</div><span class="eyebrow">RESPONSE RECEIVED</span><h2>Дякуємо за участь!</h2><p>Вашу відповідь успішно збережено.</p><div class="submitted-time">Дата та час: <strong><?= h($submittedAt) ?></strong></div><a class="btn primary" href="index.php">На головну ↗</a></div>
  <?php else: ?>
    <div class="form-card-head"><div><span class="eyebrow">YOUR INPUT</span><h2>Анкета студента</h2></div><span class="step-badge">01 — 05</span></div>
    <?php if ($errors): ?><div class="alert"><?php foreach ($errors as $error): ?><p><?= h($error) ?></p><?php endforeach; ?></div><?php endif; ?>
    <form method="POST" action="survey.php">
      <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
      <div class="field-grid"><label>Ім’я респондента<input name="name" required maxlength="100" placeholder="Наприклад, Олександр" value="<?= h($_POST['name'] ?? '') ?>"></label><label>Email респондента<input type="email" name="email" required placeholder="student@example.com" value="<?= h($_POST['email'] ?? '') ?>"></label></div>
      <fieldset><legend><span>01</span> Чи використовуєш ти ШІ під час навчання?</legend><?php radio_options('usage',['Так, регулярно','Іноді','Пробував(-ла) кілька разів','Ще не використовував(-ла)']); ?></fieldset>
      <fieldset><legend><span>02</span> Для чого найчастіше використовуєш ШІ?</legend><?php radio_options('purpose',['Пояснення складних тем','Пошук інформації та ідей','Написання коду / виконання завдань','Підготовка текстів і презентацій','Інше']); ?></fieldset>
      <fieldset><legend><span>03</span> Як часто ти користуєшся ШІ?</legend><?php radio_options('frequency',['Щодня','Кілька разів на тиждень','Кілька разів на місяць','Рідко або ніколи']); ?></fieldset>
      <fieldset><legend><span>04</span> Наскільки довіряєш відповідям ШІ?</legend><?php radio_options('trust',['Зазвичай довіряю, але перевіряю','Довіряю частково','Майже завжди перевіряю','Не довіряю без перевірки']); ?></fieldset>
      <fieldset><legend><span>05</span> Який найбільший вплив ШІ має на твоє навчання?</legend><?php radio_options('impact',['Допомагає краще зрозуміти матеріал','Економить час','Може знижувати самостійність','Поки не бачу значного впливу']); ?></fieldset>
      <div class="form-bottom"><p>Надсилаючи форму, ти погоджуєшся на використання відповіді в межах навчального дослідження.</p><button class="btn primary submit-btn" type="submit">Надіслати відповіді <span>↗</span></button></div>
    </form>
  <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
