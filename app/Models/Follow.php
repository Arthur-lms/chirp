<?php
namespace App\Models;

use App\Core\Model;

class Follow extends Model
{
    public function follow($follower, $followed)
    {
        $this->run('INSERT IGNORE INTO follows (follower_id, followed_id) VALUES (?, ?)', [$follower, $followed]);
    }

    public function unfollow($follower, $followed)
    {
        $this->run('DELETE FROM follows WHERE follower_id = ? AND followed_id = ?', [$follower, $followed]);
    }

    public function isFollowing($follower, $followed)
    {
        return (bool)$this->run('SELECT 1 FROM follows WHERE follower_id = ? AND followed_id = ?', [$follower, $followed])->fetch();
    }

    public function counts($userId)
    {
        return $this->run(
            'SELECT (SELECT COUNT(*) FROM follows WHERE followed_id = ?) AS followers,
                    (SELECT COUNT(*) FROM follows WHERE follower_id = ?) AS following',
            [$userId, $userId]
        )->fetch();
    }
}
