<form method="post" action="/tweets" class="card">
  <?= csrf_field() ?>
  <textarea name="body" maxlength="280" rows="3" placeholder="O que está acontecendo?" required></textarea>
  <button>Publicar</button>
</form>

<?php foreach ($tweets as $t) require __DIR__ . '/_tweet.php'; ?>
<?php if (!$tweets): ?>
  <p class="empty">Nada por aqui ainda. Publique algo ou <a href="/people">siga outras pessoas</a>.</p>
<?php endif ?>
<?= pagination($page, $pages, '/') ?>
