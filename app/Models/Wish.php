<?php
namespace App\Models;
use App\Core\Database;

class Wish {
    public static function all(): array {
        $stmt = Database::connection()->query(
            "SELECT nickname, message, created_at FROM wishes WHERE status = 'visible' ORDER BY created_at DESC LIMIT 100"
        );
        return $stmt->fetchAll();
    }
    public static function create(string $nickname, string $message): void {
        $stmt = Database::connection()->prepare(
            "INSERT INTO wishes (nickname, message, status, created_at) VALUES (:nickname, :message, 'visible', NOW())"
        );
        $stmt->execute(['nickname' => $nickname, 'message' => $message]);
    }
}
