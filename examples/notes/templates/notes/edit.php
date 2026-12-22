<h1>Edit note</h1>
<form method="post" action="/notes/<?= e($note['id']) ?>">
    <?= \AdaiasMagdiel\Erlenmeyer\Csrf::field() ?>
    <input type="hidden" name="_method" value="PUT">
    <textarea name="body" required><?= e($note['body']) ?></textarea>
    <button>Save</button>
</form>
