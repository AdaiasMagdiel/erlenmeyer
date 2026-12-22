# 6. Testes e próximos passos

O [`ErlenClient`](../guides/testing.md) envia requisições direto para a aplicação, sem servidor.
Estes são os testes reais do tutorial, escritos com [Pest](https://pestphp.com):

```php
--8<-- "tests/Feature/TutorialAppTest.php"
```

O mais valioso é o último: ele prova que um usuário não alcança a nota de outro. Escreva esse
tipo de teste para todo recurso que tem dono.

## Antes de ir para produção

- Sirva apenas `public/`, com HTTPS. Veja [Deploy](../guides/deployment.md).
- Acrescente `'secure' => true` ao cookie de sessão.
- Deixe o `setDebug()` desligado.
- Limite as tentativas de login, no servidor web ou em um middleware.
- Passe pela [lista de segurança](../guides/security.md#checklist).

## Ideias para praticar

Pagine a lista, acrescente uma busca com `getQueryParam()`, anexe um arquivo a uma nota seguindo
[Upload de arquivos](../guides/file-uploads.md), ou ofereça as notas como uma
[API JSON](../guides/building-an-api.md).
