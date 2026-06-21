<?php

require_once __DIR__ . '/../Repositories/AuthRepository.php';

class AuthService
{
  private AuthRepository $authRepo;

  public function __construct()
  {
    $this->authRepo = new AuthRepository();
  }

  public function login(string $email, string $password): ?array
  {
    $user = $this->authRepo->findByEmail($email);
    if (!$user) {
      return ['error' => 'Utilisateur introuvable'];
    }
    if (!password_verify($password, $user['password'])) {
      return ['error' => 'Mot de passe incorrect'];
    }

    $token = bin2hex(random_bytes(32));
    $this->authRepo->saveToken($user['id'], $token);

    return [
      'success'  => true,
      'token'    => $token,
      'username' => $user['username'],
      'email'    => $user['email'],
      'message'  => 'Connexion réussie',
    ];
  }

  public function register(string $username, string $email, string $password): array
  {
    if (empty($username) || empty($email) || empty($password)) {
      return ['error' => 'Tous les champs sont obligatoires'];
    }
    if ($this->authRepo->emailExists($email)) {
      return ['error' => 'Cet email est déjà utilisé'];
    }

    $this->authRepo->create($username, $email, password_hash($password, PASSWORD_BCRYPT));
    return ['success' => true, 'message' => 'Inscription réussie'];
  }
}
