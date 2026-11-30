<article class="tweet">
  <div class="meta">
    <a href="/u/<?= e($t['username']) ?>"><strong><?= e($t['name']) ?></strong> @<?= e($t['username']) ?></a>
    <time><?= e(fmt_date($t['created_at'])) ?></time>
  </div>
  <p><?= nl2br(e($t['body'])) ?></p>
  <?php if ((int)$t['user_id'] === $_SESSION['user']['id']): ?>
  <form method="post" action="/tweets/<?= (int)$t['id'] ?>/delete" onsubmit="return confirm('Apagar este tweet?')">
    <?= csrf_field() ?><button class="link danger">Apagar</button>
  </form>
  <?php endif ?>
</article>
