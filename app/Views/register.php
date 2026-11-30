<h1>Criar conta</h1>
<form method="post" action="/register" class="card">
  <?= csrf_field() ?>
  <label>Nome <input name="name" required maxlength="60"></label>
  <label>Usuário <input name="username" required maxlength="20" pattern="[a-zA-Z0-9_]{3,20}"></label>
  <label>E-mail <input type="email" name="email" required></label>
  <label>Senha (mínimo 8 caracteres) <input type="password" name="password" required minlength="8"></label>
  <button>Cadastrar</button>
</form>
<p>Já tem conta? <a href="/login">Entrar</a></p>
