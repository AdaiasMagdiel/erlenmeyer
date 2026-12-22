# Upload de arquivos

Um upload é a entrada mais perigosa que você aceita: um arquivo `.php` salvo na pasta pública é
executado no seu servidor.

## O formulário

```html
<form method="post" action="/fotos" enctype="multipart/form-data">
    <input type="file" name="foto" accept="image/png,image/jpeg">
    <button>Enviar</button>
</form>
```

Sem o `enctype`, nenhum arquivo é enviado.

## Recebendo

```php
$app->post('/fotos', function ($req, $res) {
    $arquivo = $req->getFile('foto');

    if (!$arquivo || $arquivo['error'] !== UPLOAD_ERR_OK) {
        $res->withError(400, 'Nenhum arquivo recebido');
        return;
    }

    if ($arquivo['size'] > 2_000_000) {
        $res->withError(413, 'O limite é 2 MB');
        return;
    }

    // Decida o tipo pelo conteúdo. O nome e o tipo enviados são escolhidos pelo cliente.
    $extensoes = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    $tipo = mime_content_type($arquivo['tmp_name']);

    if (!isset($extensoes[$tipo])) {
        $res->withError(415, 'Somente imagens JPEG e PNG');
        return;
    }

    $nome = bin2hex(random_bytes(16)) . '.' . $extensoes[$tipo];

    if (!move_uploaded_file($arquivo['tmp_name'], __DIR__ . '/../storage/' . $nome)) {
        $res->withError(500, 'Não foi possível salvar o arquivo');
        return;
    }

    $res->setStatusCode(201)->withJson(['nome' => $nome]);
});
```

## As regras por trás

- Gere o nome do arquivo. Guarde o original só como texto no banco.
- Armazene **fora** da pasta pública e sirva por uma rota que confere a permissão, como em
  [Segurança](security.md#files-and-paths).
- Permita uma lista de tipos; não tente bloquear uma lista.

## Limites

O PHP tem limites próprios, conferidos antes do seu código. Aumente no `php.ini` se precisar:

```ini
upload_max_filesize = 10M
post_max_size = 12M
```

Quando a requisição passa do `post_max_size`, o PHP entrega **nenhum** dado de formulário e
nenhum arquivo.

## Vários arquivos

Com `<input type="file" name="fotos[]" multiple>`, percorra por índice:

```php
for ($i = 0; ($arquivo = $req->getFile('fotos', $i)) !== null; $i++) {
    // valide cada um como acima
}
```

## Testando

Passe `files` ao [`ErlenClient`](testing.md). O `move_uploaded_file()` recusa arquivos que não
chegaram por HTTP, então coloque-o atrás de uma função que você possa trocar nos testes.
