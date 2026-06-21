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

  public function emailExists(string $email): bool
  {
    $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    return (bool) $stmt->fetch();
  }

  public function create(string $username, string $email, string $hashedPassword): int
  {
    $stmt = $this->pdo->prepare(
      "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)"
    );
    $stmt->execute(['username' => $username, 'email' => $email, 'password' => $hashedPassword]);
    return (int) $this->pdo->lastInsertId();
  }
}
