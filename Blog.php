<?php
session_start();

class Blog {
    private $db;

    public function __construct() {
        $this->db = new mysqli("localhost", "root", "", "blog_db");
        if ($this->db->connect_error) {
            die("Կապի սխալ: " . $this->db->connect_error);
        }
    }

    public function register($user, $pass) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $user, $hash);
        return $stmt->execute();
    }

    public function login($user, $pass) {
        $stmt = $this->db->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result && password_verify($pass, $result['password'])) {
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['username'] = $user;
            return true;
        }
        return false;
    }

    public function addNews($title, $content) {
        $stmt = $this->db->prepare("INSERT INTO news (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $content, $_SESSION['user_id']);
        return $stmt->execute();
    }

    public function getNews() {
        return $this->db->query("SELECT news.*, users.username FROM news JOIN users ON news.user_id = users.id ORDER BY created_at DESC");
    }
}
?>