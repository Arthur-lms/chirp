<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Tweet;
use App\Models\Follow;

class UserController extends Controller
{
    public function profile($username)
    {
        $this->requireAuth();
        $profile = (new User())->findByUsername($username);
        if (!$profile) $this->abort(404, 'Usuário não encontrado');

        $tweetsModel = new Tweet();
        [$page, $pages, $per, $offset] = $this->pageInfo($tweetsModel->countByUser($profile['id']));
        $tweets = $tweetsModel->byUser($profile['id'], $per, $offset);

        $follow = new Follow();
        $counts = $follow->counts($profile['id']);
        $me = $this->user()['id'];
        $isMe = $me === (int)$profile['id'];
        $following = !$isMe && $follow->isFollowing($me, $profile['id']);

        $this->view('profile', compact('profile', 'tweets', 'page', 'pages', 'counts', 'isMe', 'following'));
    }

    public function follow($username)   { $this->toggle($username, true); }
    public function unfollow($username) { $this->toggle($username, false); }

    private function toggle($username, $follow)
    {
        $this->requireAuth();
        $this->checkCsrf();
        $target = (new User())->findByUsername($username);
        if (!$target) $this->abort(404, 'Usuário não encontrado');
        $me = $this->user()['id'];
        if ($me !== (int)$target['id']) {
            $m = new Follow();
            $follow ? $m->follow($me, (int)$target['id']) : $m->unfollow($me, (int)$target['id']);
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/u/' . $username);
    }

    public function people()
    {
        $this->requireAuth();
        $users = new User();
        $me = $this->user()['id'];
        [$page, $pages, $per, $offset] = $this->pageInfo($users->countOthers($me));
        $people = $users->others($me, $per, $offset);
        $this->view('people', compact('people', 'page', 'pages'));
    }
}
