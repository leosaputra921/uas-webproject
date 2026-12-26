<?php
class Auth {
    public function __construct(private Database $db) {}

    public function login(string $username, string $password): bool {
        $u = $this->db->query('SELECT * FROM users WHERE username = ?', [$username])->fetch();
        if (!$u || !password_verify($password, $u['password'])) return false;
        session_regenerate_id(true);
        $_SESSION['user'] = ['username' => $u['username'], 'role' => $u['role']];
        return true;
    }

    public function check(): bool { return isset($_SESSION['user']); }
    public function role(): string { return $_SESSION['user']['role'] ?? ''; }
    public function isAdmin(): bool { return $this->role() === 'admin'; }
}
