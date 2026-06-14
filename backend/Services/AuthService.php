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
      return ['error' => 'User not found'];
    }
    if (!password_verify($password, $user['password'])) {
      return ['error' => 'Invalid password'];
    }

    $token = bin2hex(random_bytes(32));
    $this->authRepo->saveToken($user['id'], $token);

    return [
      'success'  => true,
      'token'    => $token,
      'username' => $user['username'],
      'email'    => $user['email'],
      'message'  => 'Connexion réussie'
    ];
  }
}
