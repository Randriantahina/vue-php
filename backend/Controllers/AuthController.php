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

  public function register(?array $authUser = null)
  {
    $data     = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $email    = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    echo json_encode($this->authService->register($username, $email, $password));
  }
}
