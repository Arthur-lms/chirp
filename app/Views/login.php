<h1>Entrar</h1>
<form method="post" action="/login" class="card">
  <?= csrf_field() ?>
  <label>E-mail <input type="email" name="email" required autofocus></label>
  <label>Senha <input type="password" name="password" required></label>
  <button>Entrar</button>
</form>
<p>Ainda não tem conta? <a href="/register">Cadastre-se</a></p>
