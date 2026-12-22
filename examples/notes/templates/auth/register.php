<h1>Create account</h1>
<?php if (isset($error)): ?><p class="message"><?= e($error) ?></p><?php endif ?>
<form method="post" action="/register">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>E-mail <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" minlength="8" required></label>
    <button>Create</button>
</form>
<p><a href="/login">I already have an account</a></p>
