<h1>Edit note</h1>
<form method="post" action="/notes/<?= e($note['id']) ?>">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="_method" value="PUT">
    <textarea name="body" required><?= e($note['body']) ?></textarea>
    <button>Save</button>
</form>
