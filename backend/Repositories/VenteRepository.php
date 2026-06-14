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
    $stmt = $this->pdo->query("SELECT * FROM ventes");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  public function create(array $data): int
  {
    $stmt = $this->pdo->prepare("INSERT INTO ventes (user_id, product_number, price, quantity, design) VALUES (:user_id, :product_number, :price, :quantity, :design)");
    $stmt->execute([
      'user_id' => $data['user_id'] ?? null,
      'product_number' => $data['product_number'],
      'price' => $data['price'],
      'quantity' => $data['quantity'],
      'design' => $data['design']
    ]);

    return (int)$this->pdo->lastInsertId();
  }

  public function update(int $id, array $data): bool
  {
    $stmt = $this->pdo->prepare("UPDATE ventes SET user_id = :user_id, product_number = :product_number, price = :price, quantity = :quantity, design = :design WHERE id = :id");
    return $stmt->execute([
      'id' => $id,
      'user_id' => $data['user_id'] ?? null,
      'product_number' => $data['product_number'],
      'price' => $data['price'],
      'quantity' => $data['quantity'],
      'design' => $data['design']
    ]);
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare("DELETE FROM ventes WHERE id = :id");
    return $stmt->execute(['id' => $id]);
  }

  public function getBilan(): array
  {
    $stmt = $this->pdo->query("
            SELECT 
                MIN(prix * quantite) AS montant_min,
                MAX(prix * quantite) AS montant_max,
                SUM(prix * quantite) AS montant_total
            FROM vente
        ");
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
}
