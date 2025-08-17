<?php
// File: models.php
require_once 'constant.php';

class UserModel {
    private $mysqli;
    public function __construct($mysqli) { $this->mysqli = $mysqli; }

    public function findByUsername($username) {
        $stmt = $this->mysqli->prepare("SELECT userId, username, Full_Name, Password, UserType, email, phone_Number, Address FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }

    public function findById(int $id) {
        $stmt = $this->mysqli->prepare("SELECT * FROM users WHERE userId = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }

    public function create(array $data) {
        $stmt = $this->mysqli->prepare("
            INSERT INTO users (username, Password, Full_Name, email, phone_Number, UserType, Address)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssssss", 
            $data['username'],
            $data['Password'],
            $data['Full_Name'],
            $data['email'],
            $data['phone_Number'],
            $data['UserType'],
            $data['Address']
        );
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function update(int $id, array $data) {
        $sql = "UPDATE users SET Full_Name = ?, email = ?, phone_Number = ?, Address = ?";
        $params = [
            $data['Full_Name'],
            $data['email'],
            $data['phone_Number'],
            $data['Address']
        ];
        $types = "ssss";
        if (!empty($data['Password'])) {
            $sql .= ", Password = ?";
            $params[] = $data['Password'];
            $types .= "s";
        }
        $sql .= " WHERE userId = ?";
        $params[] = $id;
        $types .= "i";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function delete(int $id) {
        $stmt = $this->mysqli->prepare("DELETE FROM users WHERE userId = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function all($userType = null): array {
        if ($userType === 'Author') {
            $stmt = $this->mysqli->prepare("SELECT * FROM users WHERE UserType = ? ORDER BY userId DESC");
            $stmt->bind_param("s", $userType);
            $stmt->execute();
            $result = $stmt->get_result();
            $users = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            $result = $this->mysqli->query("SELECT * FROM users ORDER BY userId DESC");
            $users = $result->fetch_all(MYSQLI_ASSOC);
        }
        return $users;
    }
}

class ArticleModel {
    private $mysqli;
    public function __construct($mysqli) { $this->mysqli = $mysqli; }

    public function create(array $data) {
        $stmt = $this->mysqli->prepare("
            INSERT INTO articles (authorId, article_title, article_full_text, article_display, article_order)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("isssi", 
            $data['authorId'],
            $data['article_title'],
            $data['article_full_text'],
            $data['article_display'] ?? 'Yes',
            $data['article_order'] ?? 0
        );
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function update(int $id, array $data) {
        $stmt = $this->mysqli->prepare("
            UPDATE articles SET article_title = ?, article_full_text = ?, 
                article_last_update = NOW(), article_display = ?, article_order = ?
            WHERE articleId = ?
        ");
        $stmt->bind_param("sssi", 
            $data['article_title'],
            $data['article_full_text'],
            $data['article_display'] ?? 'Yes',
            $data['article_order'] ?? 0,
            $id
        );
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function delete(int $id) {
        $stmt = $this->mysqli->prepare("DELETE FROM articles WHERE articleId = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function get(int $id) {
        $stmt = $this->mysqli->prepare("SELECT * FROM articles WHERE articleId = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $article = $result->fetch_assoc();
        $stmt->close();
        return $article;
    }

    public function all(int $limit = 0) {
        if ($limit > 0) {
            $stmt = $this->mysqli->prepare("SELECT * FROM articles WHERE article_display = 'Yes' ORDER BY article_created_date DESC LIMIT ?");
            $stmt->bind_param("i", $limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $articles = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            $result = $this->mysqli->query("SELECT * FROM articles WHERE article_display = 'Yes' ORDER BY article_created_date DESC");
            $articles = $result->fetch_all(MYSQLI_ASSOC);
        }
        return $articles;
    }

    public function byAuthor(int $authorId) {
        $stmt = $this->mysqli->prepare("SELECT * FROM articles WHERE authorId = ? ORDER BY article_created_date DESC");
        $stmt->bind_param("i", $authorId);
        $stmt->execute();
        $result = $stmt->get_result();
        $articles = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $articles;
    }
}
?>