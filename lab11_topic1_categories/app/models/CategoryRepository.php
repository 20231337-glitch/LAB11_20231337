<?php
declare(strict_types=1);

require_once APP_PATH . '/config/db.php';

final class CategoryRepository
{
  public function search(string $kw = ''): array
  {
    $pdo = db();
    if ($kw !== '') {
      $sql = "SELECT id, name, slug, status, created_at
              FROM categories
              WHERE name LIKE :kw OR slug LIKE :kw
              ORDER BY id DESC
              LIMIT 200";
      $st = $pdo->prepare($sql);
      $st->execute([':kw' => '%' . $kw . '%']);
      return $st->fetchAll();
    }

    $st = $pdo->query("SELECT id, name, slug, status, created_at FROM categories ORDER BY id DESC LIMIT 200");
    return $st->fetchAll();
  }

  public function findById(int $id): ?array
  {
    $pdo = db();
    $st = $pdo->prepare("SELECT id, name, slug, status FROM categories WHERE id = :id");
    $st->execute([':id' => $id]);
    $row = $st->fetch();
    return $row ?: null;
  }

  /**
   * Kiểm tra slug đã tồn tại hay chưa.
   * - Khi create: excludeId = null
   * - Khi edit: excludeId = id hiện tại (để không tính chính nó)
   */
  public function existsSlug(string $slug, ?int $excludeId = null): bool
  {
    $pdo = db();
    if ($excludeId !== null && $excludeId > 0) {
      $st = $pdo->prepare("SELECT 1 FROM categories WHERE slug = :slug AND id <> :id LIMIT 1");
      $st->execute([':slug' => $slug, ':id' => $excludeId]);
      return (bool)$st->fetchColumn();
    }

    $st = $pdo->prepare("SELECT 1 FROM categories WHERE slug = :slug LIMIT 1");
    $st->execute([':slug' => $slug]);
    return (bool)$st->fetchColumn();
  }

  public function create(string $name, string $slug, int $status): int
  {
    $pdo = db();
    $st = $pdo->prepare("INSERT INTO categories (name, slug, status) VALUES (:name, :slug, :status)");
    $st->execute([
      ':name' => $name,
      ':slug' => $slug,
      ':status' => $status
    ]);
    return (int)$pdo->lastInsertId();
  }

  public function update(int $id, string $name, string $slug, int $status): void
  {
    $pdo = db();
    $st = $pdo->prepare("UPDATE categories SET name=:name, slug=:slug, status=:status WHERE id=:id");
    $st->execute([
      ':id' => $id,
      ':name' => $name,
      ':slug' => $slug,
      ':status' => $status
    ]);
  }

  public function delete(int $id): void
  {
    $pdo = db();
    $st = $pdo->prepare("DELETE FROM categories WHERE id = :id");
    $st->execute([':id' => $id]);
  }
}