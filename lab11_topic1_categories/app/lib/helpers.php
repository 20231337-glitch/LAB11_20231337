<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

function e(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(string $path = ''): string {
  return $path === '' ? '' : $path;
}

function redirect(string $to): void {
  header('Location: ' . $to);
  exit;
}

function flash_set(string $type, string $msg): void {
  $_SESSION['_flash'] = ['type' => $type, 'msg' => $msg];
}

function flash_get(): ?array {
  if (!isset($_SESSION['_flash'])) return null;
  $f = $_SESSION['_flash'];
  unset($_SESSION['_flash']);
  return $f;
}

/**
 * Ghi log lỗi để KHÔNG lộ lỗi SQL ra UI.
 * File log: /storage/logs/app.log
 */
function log_error(Throwable $ex): void {
  $root = defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 2);
  $logDir = $root . '/storage/logs';
  if (!is_dir($logDir)) @mkdir($logDir, 0777, true);

  $line = sprintf(
    "[%s] %s: %s | %s:%d\n",
    date('Y-m-d H:i:s'),
    get_class($ex),
    $ex->getMessage(),
    $ex->getFile(),
    $ex->getLine()
  );
  @file_put_contents($logDir . '/app.log', $line, FILE_APPEND);
}