<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function pagination($page, $pages, $base) {
    if ($pages <= 1) return '';
    $sep = strpos($base, '?') === false ? '?' : '&';
    $h = '<nav class="pager">';
    if ($page > 1) $h .= '<a href="' . e($base . $sep . 'page=' . ($page - 1)) . '">&laquo; Anterior</a>';
    $h .= '<span>' . $page . ' / ' . $pages . '</span>';
    if ($page < $pages) $h .= '<a href="' . e($base . $sep . 'page=' . ($page + 1)) . '">Próxima &raquo;</a>';
    return $h . '</nav>';
}

function fmt_date($ts) { return date('d/m/Y H:i', strtotime($ts)); }
