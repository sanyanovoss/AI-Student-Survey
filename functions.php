<?php
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token() { if (session_status() !== PHP_SESSION_ACTIVE) session_start(); if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf($token) { if (session_status() !== PHP_SESSION_ACTIVE) session_start(); return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$token); }
function radio_options($name, $options) {
  $selected = $_POST[$name] ?? '';
  foreach ($options as $option) {
    echo '<label class="radio-option"><input type="radio" name="'.h($name).'" value="'.h($option).'" required '.($selected === $option ? 'checked' : '').'><span class="radio-custom"></span><span>'.h($option).'</span></label>';
  }
}
function load_responses() {
  $items = [];
  foreach (glob(__DIR__ . '/../survey/*.json') ?: [] as $file) {
    $data = json_decode(file_get_contents($file), true);
    if (is_array($data)) $items[] = $data;
  }
  return $items;
}
function question_label($key) {
  $labels = ['usage'=>'Чи використовуєш ШІ?','purpose'=>'Для чого використовуєш?','frequency'=>'Частота використання','trust'=>'Довіра до відповідей','impact'=>'Вплив на навчання'];
  return $labels[$key] ?? $key;
}
