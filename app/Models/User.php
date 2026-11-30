<?php
namespace App\Models;

use App\Core\Model;

class User extends Model
{
    public function create($name, $username, $email, $password)
    {
        $this->run(
            'INSERT INTO users (name, username, email, password_hash) VALUES (?, ?, ?, ?)',
            [$name, $username, $email, password_hash($password, PASSWORD_DEFAULT)]
        );
        return (int)$this->db->lastInsertId();
    }

    public function findByEmail($email)       { return $this->run('SELECT * FROM users WHERE email = ?', [$email])->fetch(); }
    public function findByUsername($username) { return $this->run('SELECT * FROM users WHERE username = ?', [$username])->fetch(); }

    public function exists($username, $email)
    {
        return (bool)$this->run('SELECT 1 FROM users WHERE username = ? OR email = ? LIMIT 1', [$username, $email])->fetch();
    }

    public function countOthers($me)
    {
        return (int)$this->run('SELECT COUNT(*) FROM users WHERE id <> ?', [$me])->fetchColumn();
    }

    public function others($me, $limit, $offset)
    {
        return $this->run(
            'SELECT u.id, u.name, u.username,
                    EXISTS(SELECT 1 FROM follows f WHERE f.follower_id = ? AND f.followed_id = u.id) AS following
             FROM users u WHERE u.id <> ? ORDER BY u.created_at DESC, u.id DESC LIMIT ? OFFSET ?',
            [$me, $me, $limit, $offset]
        )->fetchAll();
    }
}
