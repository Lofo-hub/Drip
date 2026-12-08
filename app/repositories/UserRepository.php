<?php
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExists($email) {
    $st = $this->pdo->prepare("SELECT 1 FROM users WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function create($nom, $prenom, $email, $hash, $telephone) {
    $st = $this->pdo->prepare("
      INSERT INTO users(nom, prenom, email, password_hash, telephone)
      VALUES(?,?,?,?,?)
    ");
    $st->execute([(string)$nom, (string)$prenom, (string)$email, (string)$hash, (string)$telephone]);
    return $this->pdo->lastInsertId();
  }
    // Avec le hash : réservé à la connexion
  public function findByEmail($email) {
    $st = $this->pdo->prepare("SELECT * FROM users WHERE lower(email) = lower(?) LIMIT 1");
    $st->execute([(string)$email]);
    return $st->fetch() ?: null;
  }

  // Sans le hash : pour le reste de l'application
  public function findById($id) {
    $st = $this->pdo->prepare(
      "SELECT id, nom, prenom, email, telephone, role, created_at FROM users WHERE id = ?");
    $st->execute([(int)$id]);
    return $st->fetch() ?: null;
  }

  public function countRecentFailures($email, $ip) {
    $st = $this->pdo->prepare(
      "SELECT COUNT(*) FROM login_attempts
       WHERE email = ? AND ip = ? AND attempted_at > datetime('now', '-10 minutes')");
    $st->execute([strtolower((string)$email), (string)$ip]);
    return (int)$st->fetchColumn();
  }

  public function recordFailure($email, $ip) {
    $st = $this->pdo->prepare("INSERT INTO login_attempts(email, ip) VALUES(?, ?)");
    $st->execute([strtolower((string)$email), (string)$ip]);
  }

  public function clearFailures($email, $ip) {
    $st = $this->pdo->prepare("DELETE FROM login_attempts WHERE email = ? AND ip = ?");
    $st->execute([strtolower((string)$email), (string)$ip]);
  }
}
