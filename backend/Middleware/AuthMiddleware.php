<?php

require_once __DIR__ . '/../Repositories/AuthRepository.php';

class AuthMiddleware
{
  public static function handle(): array
  {
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

    if (!str_starts_with($header, 'Bearer ')) {
      http_response_code(401);
      echo json_encode(['error' => 'Token manquant']);
      exit;
    }

    $token = substr($header, 7);
    $repo  = new AuthRepository();
    $user  = $repo->findByToken($token);

    if (!$user) {
      http_response_code(401);
      echo json_encode(['error' => 'Token invalide']);
      exit;
    }

    return $user;
  }
}
