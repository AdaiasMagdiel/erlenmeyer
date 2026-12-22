<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notes</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <?php if ($userId): ?>
        <form method="post" action="/logout">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <button>Sign out</button>
        </form>
    <?php endif ?>

    <?php if ($message): ?>
        <p class="message"><?= e($message) ?></p>
    <?php endif ?>

    <?= $content /* already rendered and escaped by the page template */ ?>
</body>
</html>
