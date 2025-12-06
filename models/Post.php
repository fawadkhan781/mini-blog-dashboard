<?php
    class Post {
        private $pdo;
        public function __construct(PDO $pdo) { $this->pdo = $pdo; }
        public function getAll() {
            $stmt = $this->pdo->query("SELECT id, title, body, created_at FROM posts ORDER BY created_at DESC");
            return $stmt->fetchAll();
        }
        public function create($title, $body) {
            $stmt = $this->pdo->prepare("INSERT INTO posts (title, body) VALUES (:title, :body)");
            $stmt->execute([':title'=>$title, ':body'=>$body]);
            return (int)$this->pdo->lastInsertId();
        }
        public function delete($id) {
            $stmt = $this->pdo->prepare("DELETE FROM posts WHERE id=:id");
            $stmt->execute([':id'=>$id]);
            return $stmt->rowCount();
        }
    }
