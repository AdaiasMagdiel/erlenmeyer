<h1>Your notes</h1>
<form method="post" action="/notes">
    <?= \AdaiasMagdiel\Erlenmeyer\Csrf::field() ?>
    <textarea name="body" required></textarea>
    <button>Add</button>
</form>

<?php foreach ($notes as $note): ?>
    <article>
        <p><?= nl2br(e($note['body'])) ?></p>
        <a href="/notes/<?= e($note['id']) ?>/edit">Edit</a>
        <form method="post" action="/notes/<?= e($note['id']) ?>">
            <?= \AdaiasMagdiel\Erlenmeyer\Csrf::field() ?>
            <input type="hidden" name="_method" value="DELETE">
            <button>Delete</button>
        </form>
    </article>
<?php endforeach ?>
