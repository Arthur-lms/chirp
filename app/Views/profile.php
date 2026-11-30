<section class="card profile">
  <h1><?= e($profile['name']) ?></h1>
  <p>@<?= e($profile['username']) ?></p>
  <p><strong><?= (int)$counts['following'] ?></strong> seguindo · <strong><?= (int)$counts['followers'] ?></strong> seguidores</p>
  <?php if (!$isMe): ?>
  <form method="post" action="/u/<?= e($profile['username']) ?>/<?= $following ? 'unfollow' : 'follow' ?>">
    <?= csrf_field() ?><button><?= $following ? 'Deixar de seguir' : 'Seguir' ?></button>
  </form>
  <?php endif ?>
</section>

<?php foreach ($tweets as $t) require __DIR__ . '/_tweet.php'; ?>
<?php if (!$tweets): ?><p class="empty">Nenhum tweet ainda.</p><?php endif ?>
<?= pagination($page, $pages, '/u/' . $profile['username']) ?>
