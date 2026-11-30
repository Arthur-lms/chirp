<h1>Pessoas</h1>
<?php foreach ($people as $p): ?>
<div class="card person">
  <a href="/u/<?= e($p['username']) ?>"><strong><?= e($p['name']) ?></strong> @<?= e($p['username']) ?></a>
  <form method="post" action="/u/<?= e($p['username']) ?>/<?= $p['following'] ? 'unfollow' : 'follow' ?>">
    <?= csrf_field() ?><button><?= $p['following'] ? 'Seguindo' : 'Seguir' ?></button>
  </form>
</div>
<?php endforeach; ?>
<?php if (!$people): ?><p class="empty">Ninguém além de você por enquanto.</p><?php endif ?>
<?= pagination($page, $pages, '/people') ?>
