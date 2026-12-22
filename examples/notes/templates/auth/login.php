<h1>Sign in</h1>
<?php if (isset($error)): ?><p class="message"><?= e($error) ?></p><?php endif ?>
<form method="post" action="/login">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>E-mail <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button>Sign in</button>
</form>
<p><a href="/register">Create an account</a></p>
