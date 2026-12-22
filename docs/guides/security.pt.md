# Segurança

O Erlenmeyer traz poucos padrões e não adivinha. Esta página lista o que **você** precisa fazer.

## O que o framework faz

- Esconde mensagens de erro, a menos que o `setDebug()` esteja ligado.
- Ignora o `X-Forwarded-For`, a menos que você informe os seus proxies.
- Recusa injeção de headers pelas conferências do próprio `header()` do PHP.
- Marca como `HttpOnly`, por padrão, os cookies criados com `withCookie()`.

Ele **não** escapa a saída, não valida entrada, não limita requisições e
não define headers de segurança. A proteção contra CSRF existe, mas fica desligada até você ligá-la.

## Cross-site scripting (XSS)

Escape todo valor ao imprimir, inclusive os do seu banco que um usuário digitou um dia:

```php
echo htmlspecialchars($comentario, ENT_QUOTES, 'UTF-8');
```

Veja [Templates](../concepts/templates.md#escape-everything).

## SQL injection

Use prepared statements. Nunca junte entrada no SQL:

```php
$consulta = $db->prepare('SELECT * FROM users WHERE email = ?');
$consulta->execute([$req->getFormDataParam('email')]);
```

Nomes de coluna e `ORDER BY` não aceitam `?`: escolha-os de uma lista escrita por você.

## Cross-site request forgery (CSRF) {#cross-site-request-forgery-csrf}

Necessário sempre que o navegador se autentica por cookie, o que inclui sessões. APIs que só
aceitam o header `Authorization` não precisam.

Ligue a proteção embutida e coloque o campo em todo formulário:

```php
use AdaiasMagdiel\Erlenmeyer\Csrf;

$app->addMiddleware(Csrf::middleware(['/webhooks/*', '/api/*']));
```

```html+php
<form method="post" action="/perfil">
    <?= \AdaiasMagdiel\Erlenmeyer\Csrf::field() ?>
    <button>Salvar</button>
</form>
```

O JavaScript envia o token no header `X-CSRF-Token`. Coloque como exceção só caminhos que não
dependem de cookies, como webhooks com assinatura própria. Chame `Csrf::regenerate()` depois de
entrar e de sair.

Defina também o `samesite` no [cookie de sessão](../concepts/sessions.md#cookie-settings), e nunca
altere dados em um `GET`.

## Senhas e sessões

- Grave o resultado de `password_hash()` e confira com `password_verify()`.
- Chame `Session::regenerate()` depois de entrar e de sair.
- Limite as tentativas de login, no servidor web ou em um middleware.

## Autorização

Estar logado não é ter permissão. Para todo registro acessado por ID, confira se este usuário pode
ver ou alterar. O [tutorial](../tutorial/notes.md#check-ownership-not-only-sign-in) mostra como.

## Arquivos e caminhos {#files-and-paths}

Um valor como `../../.env` nunca pode chegar a uma função de arquivo:

```php
$base = realpath(__DIR__ . '/../storage');
$caminho = realpath($base . '/' . basename($params->nome));

if ($caminho === false || !str_starts_with($caminho, $base . DIRECTORY_SEPARATOR)) {
    $res->setStatusCode(404)->withText('Não encontrado');
    return;
}
$res->withFile($caminho);
```

Para uploads, veja [Upload de arquivos](file-uploads.md).

## Headers de segurança

Um middleware global cobre todas as páginas:

```php
$app->addMiddleware(function ($req, $res, $next, $params) {
    $res->setHeader('X-Content-Type-Options', 'nosniff')
        ->setHeader('X-Frame-Options', 'DENY')
        ->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->setHeader('Content-Security-Policy', "default-src 'self'");
    $next($req, $res, $params);
});
```

Ajuste a política de conteúdo aos recursos que as suas páginas carregam.

## Segredos

Guarde senhas e chaves em variáveis de ambiente ou em um `.env` fora da pasta pública, e fora do
controle de versão.

## Lista de conferência {#checklist}

- [ ] Saída escapada, consultas preparadas
- [ ] Token CSRF em todo formulário
- [ ] Dono conferido em todo registro
- [ ] Só a pasta pública é servida, com HTTPS
- [ ] Cookie de sessão com `httponly`, `secure` e `samesite`
- [ ] `setDebug()` desligado, `display_errors = Off`
- [ ] `composer audit` executado e dependências atualizadas
