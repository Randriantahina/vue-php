<?php

require_once __DIR__ . '/../Database/Database.php';

class VenteRepository
{
  private $pdo;

  public function __construct()
  {
    $this->pdo = Database::getConnection();
  }

  public function findAll(): array
  {
    $stmt = $this->pdo->query("SELECT * FROM sales");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function create(array $data): int
  {
    $stmt = $this->pdo->prepare(
      "INSERT INTO sales (user_id, product_number, price, quantity, design)
       VALUES (:user_id, :product_number, :price, :quantity, :design)"
    );
    $stmt->execute([
      'user_id'        => $data['user_id'] ?? null,
      'product_number' => $data['product_number'],
      'price'          => $data['price'],
      'quantity'       => $data['quantity'],
      'design'         => $data['design'],
    ]);
    return (int) $this->pdo->lastInsertId();
  }

  public function update(int $id, array $data): bool
  {
    $stmt = $this->pdo->prepare(
      "UPDATE sales SET product_number = :product_number, price = :price,
       quantity = :quantity, design = :design WHERE id = :id"
    );
    return $stmt->execute([
      'id'             => $id,
      'product_number' => $data['product_number'],
      'price'          => $data['price'],
      'quantity'       => $data['quantity'],
      'design'         => $data['design'],
    ]);
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare("DELETE FROM sales WHERE id = :id");
    return $stmt->execute(['id' => $id]);
  }

  public function getBilan(): array
  {
    $summary = $this->pdo->query("
      SELECT
        MIN(price * quantity) AS min,
        MAX(price * quantity) AS max,
        SUM(price * quantity) AS total
      FROM sales
    ")->fetch(PDO::FETCH_ASSOC);

    $items = $this->pdo->query("
      SELECT design, (price * quantity) AS montant FROM sales
    ")->fetchAll(PDO::FETCH_ASSOC);

    return [
      'min'   => (float) $summary['min'],
      'max'   => (float) $summary['max'],
      'total' => (float) $summary['total'],
      'items' => $items,
    ];
  }
}
