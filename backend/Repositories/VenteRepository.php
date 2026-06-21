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
    $stmt = $this->pdo->query("SELECT * FROM materiels");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function create(array $data): int
  {
    $stmt = $this->pdo->prepare(
      "INSERT INTO materiels (user_id, numero_materiel, design, etat, quantite)
       VALUES (:user_id, :numero_materiel, :design, :etat, :quantite)"
    );
    $stmt->execute([
      'user_id'         => $data['user_id'] ?? null,
      'numero_materiel' => $data['numero_materiel'],
      'design'          => $data['design'],
      'etat'            => $data['etat'],
      'quantite'        => $data['quantite'],
    ]);
    return (int) $this->pdo->lastInsertId();
  }

  public function update(int $id, array $data): bool
  {
    $stmt = $this->pdo->prepare(
      "UPDATE materiels SET numero_materiel = :numero_materiel, design = :design,
       etat = :etat, quantite = :quantite WHERE id = :id"
    );
    return $stmt->execute([
      'id'              => $id,
      'numero_materiel' => $data['numero_materiel'],
      'design'          => $data['design'],
      'etat'            => $data['etat'],
      'quantite'        => $data['quantite'],
    ]);
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare("DELETE FROM materiels WHERE id = :id");
    return $stmt->execute(['id' => $id]);
  }

  public function getBilan(): array
  {
    $total = $this->pdo->query("SELECT COALESCE(SUM(quantite), 0) AS total_quantite FROM materiels")
      ->fetch(PDO::FETCH_ASSOC);

    $byEtat = $this->pdo->query("
      SELECT etat, COALESCE(SUM(quantite), 0) AS nb
      FROM materiels
      GROUP BY etat
    ")->fetchAll(PDO::FETCH_ASSOC);

    $counts = ['Mauvais' => 0, 'Bon' => 0, 'Abîmé' => 0];
    foreach ($byEtat as $row) {
      if (isset($counts[$row['etat']])) {
        $counts[$row['etat']] = (int) $row['nb'];
      }
    }

    return [
      'total_quantite' => (int) $total['total_quantite'],
      'nb_mauvais'     => $counts['Mauvais'],
      'nb_bon'         => $counts['Bon'],
      'nb_abime'       => $counts['Abîmé'],
    ];
  }
}
