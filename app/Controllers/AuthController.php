<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()    { $this->view('login'); }
    public function showRegister() { $this->view('register'); }

    public function login()
    {
        $this->checkCsrf();
        $u = (new User())->findByEmail(trim($_POST['email'] ?? ''));
        if (!$u || !password_verify($_POST['password'] ?? '', $u['password_hash'])) {
            $this->flash('error', 'E-mail ou senha incorretos.');
            $this->redirect('/login');
        }
        $this->signIn($u);
        $this->redirect('/');
    }

    public function register()
    {
        $this->checkCsrf();
        $name = trim($_POST['name'] ?? '');
        $username = strtolower(trim($_POST['username'] ?? ''));
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';

        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) $errors[] = 'O nome deve ter de 2 a 60 caracteres.';
        if (!preg_match('/^[a-z0-9_]{3,20}$/', $username))  $errors[] = 'Usuário: 3 a 20 letras minúsculas, números ou _.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = 'E-mail inválido.';
        if (strlen($pass) < 8)                              $errors[] = 'A senha deve ter pelo menos 8 caracteres.';

        $users = new User();
        if (!$errors && $users->exists($username, $email))  $errors[] = 'Usuário ou e-mail já cadastrado.';

        if ($errors) {
            foreach ($errors as $err) $this->flash('error', $err);
            $this->redirect('/register');
        }

        $id = $users->create($name, $username, $email, $pass);
        $this->signIn(['id' => $id, 'name' => $name, 'username' => $username]);
        $this->redirect('/');
    }

    public function logout()
    {
        $this->checkCsrf();
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        $this->redirect('/login');
    }

    private function signIn($u)
    {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'username' => $u['username']];
    }
}
