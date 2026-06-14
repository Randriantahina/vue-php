<?php

require_once __DIR__ . '/../Services/AuthService.php';

class AuthController
{
  private AuthService $authService;

  public function __construct()
  {
    $this->authService = new AuthService();
  }

  public function login(?array $authUser = null)
  {
    $data     = json_decode(file_get_contents('php://input'), true);
    $email    = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    echo json_encode($this->authService->login($email, $password));
  }
}
