<?php
namespace App\Core;

abstract class Controller
{
    protected function view($name, array $data = [])
    {
        extract($data);
        ob_start();
        require ROOT . "/app/Views/$name.php";
        $content = ob_get_clean();
        require ROOT . '/app/Views/layout.php';
    }

    protected function redirect($to) { header('Location: ' . $to); exit; }

    protected function user() { return $_SESSION['user'] ?? null; }

    protected function requireAuth()
    {
        if (!$this->user()) $this->redirect('/login');
    }

    protected function checkCsrf()
    {
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            http_response_code(419);
            exit('Sessão expirada. Volte e tente de novo.');
        }
    }

    protected function flash($type, $msg) { $_SESSION['flash'][] = [$type, $msg]; }

    protected function perPage()
    {
        $c = require ROOT . '/config/config.php';
        return (int)$c['per_page'];
    }

    protected function page() { return max(1, (int)($_GET['page'] ?? 1)); }

    protected function pageInfo($total)
    {
        $per = $this->perPage();
        $pages = max(1, (int)ceil($total / $per));
        $page = min($this->page(), $pages);
        return [$page, $pages, $per, ($page - 1) * $per];
    }

    protected function abort($code, $msg)
    {
        http_response_code($code);
        exit($msg);
    }
}
