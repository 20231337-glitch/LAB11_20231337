<?php
declare(strict_types=1);

/**
 * GIAI ĐOẠN 1: chỉ tạo khung.
 * GIAI ĐOẠN 2: bạn sẽ điền DB_NAME + tạo database.sql + test_db.php.
 */

const DB_HOST = '127.0.0.1';
const DB_NAME = '$dbname';      // TODO: giai đoạn 2
const DB_USER = 'root';              // TODO: khuyến nghị tạo user riêng (nếu yêu cầu)
const DB_PASS = '';                  // TODO

function db(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;

  $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
  $opt = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
  ];
  $pdo = new PDO($dsn, DB_USER, DB_PASS, $opt);
  return $pdo;
}