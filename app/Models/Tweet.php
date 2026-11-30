<?php
namespace App\Models;

use App\Core\Model;

class Tweet extends Model
{
    private const FEED = 't.user_id = ? OR t.user_id IN (SELECT followed_id FROM follows WHERE follower_id = ?)';

    public function create($userId, $body)
    {
        $this->run('INSERT INTO tweets (user_id, body) VALUES (?, ?)', [$userId, $body]);
    }

    public function delete($id, $userId)
    {
        $this->run('DELETE FROM tweets WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public function countTimeline($userId)
    {
        return (int)$this->run('SELECT COUNT(*) FROM tweets t WHERE ' . self::FEED, [$userId, $userId])->fetchColumn();
    }

    public function timeline($userId, $limit, $offset)
    {
        return $this->run(
            'SELECT t.id, t.user_id, t.body, t.created_at, u.name, u.username
             FROM tweets t JOIN users u ON u.id = t.user_id
             WHERE ' . self::FEED . ' ORDER BY t.created_at DESC, t.id DESC LIMIT ? OFFSET ?',
            [$userId, $userId, $limit, $offset]
        )->fetchAll();
    }

    public function countByUser($userId)
    {
        return (int)$this->run('SELECT COUNT(*) FROM tweets WHERE user_id = ?', [$userId])->fetchColumn();
    }

    public function byUser($userId, $limit, $offset)
    {
        return $this->run(
            'SELECT t.id, t.user_id, t.body, t.created_at, u.name, u.username
             FROM tweets t JOIN users u ON u.id = t.user_id
             WHERE t.user_id = ? ORDER BY t.created_at DESC, t.id DESC LIMIT ? OFFSET ?',
            [$userId, $limit, $offset]
        )->fetchAll();
    }
}
