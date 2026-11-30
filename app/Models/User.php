<?php
// app/Models/User.php
namespace App\Models;
use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->db->fetch("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ?", [$email]);
    }

    public function findWithRole(int $id): ?array
    {
        return $this->db->fetch("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?", [$id]);
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public function getStats(): array
    {
        return [
            'total'    => $this->count(),
            'students' => $this->count('role_id = 3'),
            'teachers' => $this->count('role_id = 2'),
            'admins'   => $this->count('role_id = 1'),
            'active'   => $this->count('is_active = 1'),
        ];
    }

    public function getAll(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $sql = "SELECT u.*, r.name as role_name FROM users u JOIN roles r ON r.id = u.role_id";
        $params = [];
        if ($search) {
            $sql .= " WHERE (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
            $params = ["%$search%", "%$search%", "%$search%"];
        }
        $sql .= " ORDER BY u.created_at DESC";
        return $this->paginate($sql, $params, $page, $perPage);
    }
}
