# Sessões

Uma sessão guarda dados de um visitante entre requisições: quem está logado, um carrinho, uma
mensagem para mostrar depois de um redirecionamento. `Session` é uma camada fina sobre as sessões
nativas do PHP.

```php
use AdaiasMagdiel\Erlenmeyer\Session;

Session::set('user_id', 42);
Session::get('user_id');             // 42
Session::get('tema', 'claro');       // padrão quando não existe
Session::has('user_id');             // true
Session::remove('user_id');
```

A sessão começa na primeira chamada a essa classe, então quem não a usa não recebe cookie. Faça
essa primeira chamada antes de qualquer saída: a sessão não começa depois que os headers foram
enviados.

As chaves não podem ser números, porque o PHP não os grava.

## Mensagens flash

Uma mensagem que sobrevive até ser lida uma vez, normalmente atravessando um redirecionamento:

```php
$app->post('/perfil', function ($req, $res) {
    Session::flash('mensagem', 'Perfil salvo');
    $res->redirect('/perfil');
});

$app->get('/perfil', function ($req, $res) {
    $mensagem = Session::getFlash('mensagem', '');   // removida agora
    $res->withText($mensagem);
});
```

`hasFlash()` confere sem remover. Uma mensagem não lida fica até alguém lê-la.

## Entrando e saindo

```php
Session::regenerate();               // novo ID: impede fixação de sessão
Session::set('user_id', $id);
```

Para sair, remova os dados e regenere de novo:

```php
Session::remove('user_id');
Session::regenerate();
```

Ou apague a sessão inteira de uma vez, o que também gera um novo ID. Ainda dá para registrar uma
mensagem depois:

```php
Session::destroy();
Session::flash('mensagem', 'Você saiu');
```

## Configuração do cookie {#cookie-settings}

O cookie de sessão sai como `HttpOnly` e `SameSite=Lax`, a menos que você configure valores mais
restritos. Acrescente `secure` quando o site usar HTTPS. Configure antes de a sessão começar,
normalmente no topo do `index.php`:

```php
session_set_cookie_params([
    'httponly' => true,     // o JavaScript não lê
    'secure' => true,       // só em HTTPS
    'samesite' => 'Lax',    // não vai em envios de formulário de outros sites
]);
```

Para não usar esses padrões, por exemplo quando outro site precisa devolver o cookie ao seu,
chame `session_start()` com as suas opções antes de usar `Session`.

## Trava

O PHP trava a sessão enquanto uma requisição a usa, então requisições paralelas do mesmo
visitante fazem fila. Antes de um trabalho demorado, libere:

```php
Session::set('visto_em', time());
Session::close();
```

Uma chamada posterior a `Session` a reabre.

## Quando não usar sessões

Em APIs usadas por programas ou aplicativos, envie um token no header `Authorization`. Veja
[CORS e autenticação](../guides/handling-cors-and-auth.md).

## Veja também

[Tutorial: contas](../tutorial/accounts.md) · [Segurança](../guides/security.md) ·
[Referência do Session](../reference/Session.md)
