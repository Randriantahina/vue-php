<?php

class Database
{
  private static $pdo;

  public static function getConnection()
  {
    if (!self::$pdo) {
      $host = $_ENV['DB_HOST'];
      $db = $_ENV['DB_NAME'];
      $username = $_ENV['DB_USERNAME'];
      $password = $_ENV['DB_PASSWORD'];

      try {
        self::$pdo = new PDO("mysql:host=$host;dbname=$db", $username, $password);
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        self::$pdo->setAttribute(PDO::ATTR_STRINGIFY_FETCHES, false);
      } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
      }
    }

    return self::$pdo;
  }
}
