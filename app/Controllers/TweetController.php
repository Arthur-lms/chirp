<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Tweet;

class TweetController extends Controller
{
    public function timeline()
    {
        $this->requireAuth();
        $model = new Tweet();
        $me = $this->user()['id'];
        [$page, $pages, $per, $offset] = $this->pageInfo($model->countTimeline($me));
        $tweets = $model->timeline($me, $per, $offset);
        $this->view('timeline', compact('tweets', 'page', 'pages'));
    }

    public function store()
    {
        $this->requireAuth();
        $this->checkCsrf();
        $body = trim($_POST['body'] ?? '');
        if ($body === '' || mb_strlen($body) > 280) {
            $this->flash('error', 'O tweet deve ter de 1 a 280 caracteres.');
        } else {
            (new Tweet())->create($this->user()['id'], $body);
        }
        $this->redirect('/');
    }

    public function destroy($id)
    {
        $this->requireAuth();
        $this->checkCsrf();
        (new Tweet())->delete((int)$id, $this->user()['id']);
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
    }
}
