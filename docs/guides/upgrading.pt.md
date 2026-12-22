# Atualizando

## Da 7.0 para a 7.1

Nada precisa ser reescrito, mas confira:

- Um caminho que existe para outro método agora responde 405 em vez de 404.
- O cookie de sessão é `HttpOnly` e `SameSite=Lax` por padrão. Se outro site precisa enviar um
  formulário de volta ao seu usando a sessão, como o retorno de um pagamento ou de um login único,
  inicie a sessão você mesmo com `'cookie_samesite' => 'None'` e `'cookie_secure' => true`.
- O `ErlenClient` guarda cookies e transforma warnings em erros, então um teste pode passar a
  falhar onde a aplicação real também falharia.
- `setCORS()` não envia mais credenciais com a origem `'*'`.

## Da 6.x para a 7.0

Atualize a restrição no `composer.json`:

```bash
composer require adaiasmagdiel/erlenmeyer:^7.0
```

Depois confira cada mudança.

| Mudança | O que fazer |
| ------- | ----------- |
| O `App` não inicia mais a sessão | Use a classe `Session`, ou chame `session_start()` antes de ler `$_SESSION`. |
| Páginas de erro escondem a mensagem | Leia o log, ou use `setDebug()` em desenvolvimento. |
| Parâmetros de rota aceitam tudo menos `/`, decodificados | Valide no handler e escape a saída. |
| Texto fora de `[param]` é literal | Troque expressões regulares escritas nas rotas. |
| `getUri()` não é mais filtrado | Escape ao imprimir. |
| Rotas `GET` respondem `HEAD` | Normalmente nada. |
| `getIp()` atrás de proxies | Liste **todos** os proxies em `setTrustedProxies()`. |
| `setCORS()` com várias origens devolve uma | Passe `$req->getHeader('Origin')` nos testes. |
| Cookies usam `rawurlencode()` | Nada, a menos que outro programa os leia. |
| `Session::set()` recusa chaves numéricas | Use uma chave de texto, como `"user_42"`. |

## Da 5.x ou anterior

`composer update` sozinho não muda de versão principal. A versão 6 exige PHP 8.2. Leia o
[changelog](https://github.com/AdaiasMagdiel/erlenmeyer/blob/main/CHANGELOG.md) de cada versão
principal que você pular.
