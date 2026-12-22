# File uploads

An upload is the most dangerous input you accept: a `.php` file saved inside the public folder
runs on your server.

## The form

```html
<form method="post" action="/photos" enctype="multipart/form-data">
    <input type="file" name="photo" accept="image/png,image/jpeg">
    <button>Send</button>
</form>
```

Without `enctype`, no file is sent.

## Receiving it

```php
$app->post('/photos', function ($req, $res) {
    $file = $req->getFile('photo');

    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $res->withError(400, 'No file received');
        return;
    }

    if ($file['size'] > 2_000_000) {
        $res->withError(413, 'The limit is 2 MB');
        return;
    }

    // Decide the type from the content. The client chooses the name and type it sends.
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    $type = mime_content_type($file['tmp_name']);

    if (!isset($extensions[$type])) {
        $res->withError(415, 'Only JPEG and PNG images');
        return;
    }

    $name = bin2hex(random_bytes(16)) . '.' . $extensions[$type];

    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../storage/' . $name)) {
        $res->withError(500, 'Could not save the file');
        return;
    }

    $res->setStatusCode(201)->withJson(['name' => $name]);
});
```

## The rules behind it

- Generate the file name. Keep the original only as text in your database.
- Store files **outside** the public folder and serve them through a route that checks
  permission, as in [Security](security.md#files-and-paths).
- Allow a list of types; do not try to block a list.

## Limits

PHP has its own limits, checked before your code. Raise them in `php.ini` if needed:

```ini
upload_max_filesize = 10M
post_max_size = 12M
```

When a request exceeds `post_max_size`, PHP delivers **no** form data and no files.

## Several files

With `<input type="file" name="photos[]" multiple>`, loop by index:

```php
for ($i = 0; ($file = $req->getFile('photos', $i)) !== null; $i++) {
    // validate each one as above
}
```

## Testing

Pass `files` to [`ErlenClient`](testing.md). Note that `move_uploaded_file()` refuses files that
did not arrive over HTTP, so put it behind a function you can replace in tests.
