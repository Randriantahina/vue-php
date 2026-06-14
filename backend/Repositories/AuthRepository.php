<?php

require_once __DIR__ . '/../Database/Database.php';

class AuthRepository
{
  private $pdo;

  public function __construct()
  {
    $this->pdo = Database::getConnection();
  }

  public function findByEmail(string $email): ?array
  {
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
  }

  public function saveToken(int $userId, string $token): void
  {
    $stmt = $this->pdo->prepare("UPDATE users SET token = :token WHERE id = :id");
    $stmt->execute(['token' => $token, 'id' => $userId]);
  }

  public function findByToken(string $token): ?array
  {
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE token = :token");
    $stmt->execute(['token' => $token]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
  }
}
