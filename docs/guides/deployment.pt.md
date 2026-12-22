# Deploy em produção

O Erlenmeyer não tem um passo de deploy próprio: é PHP puro atrás de um front controller. O que
importa é o servidor web mandar toda requisição para um único ponto de entrada (`index.php` ou
`public/index.php`) e, se ele estiver atrás de um proxy ou balanceador, informar ao Erlenmeyer em
qual confiar.

Este guia cobre **Apache**, **Nginx**, **Caddy** e **Traefik**.

---

## O padrão front controller

Toda requisição, seja qual for a URL, deve chegar ao mesmo arquivo PHP, que monta o `App` e deixa
o roteador decidir o que executar:

```php
<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';

$app = new App();
// ... rotas ...
$app->run();
```

Arquivos estáticos (CSS, JS, imagens) devem ser entregues direto pelo servidor web, a partir de uma
pasta pública, nunca pelo PHP. Para downloads com controle de acesso, veja
[`Response::withFile()`](../reference/Response.md).

---

## Apache

Use o `mod_rewrite` para mandar tudo o que não for arquivo real para o `index.php`. Este é o
`.htaccess` para colocar na pasta pública:

```apache
RewriteEngine On

Options -Indexes
Options +FollowSymLinks

Header always unset X-Powered-By

# Libera arquivos estáticos
RewriteRule ^(assets|public)/.* - [L]

# Bloqueia acesso direto a PHP, menos o index.php
RewriteCond %{REQUEST_URI} !/index\.php$ [NC]
RewriteCond %{REQUEST_URI} \.php$ [NC]
RewriteRule ^ - [R=404,L]

# Manda todo o resto para o index.php
RewriteRule ^ index.php [L]
```

O `.htaccess` é prático, mas é lido em toda requisição. Em um VirtualHost de produção, mova as
mesmas regras para `<Directory>` e use `AllowOverride None`.

---

## Nginx

O Nginx não executa PHP: ele repassa ao PHP-FPM por FastCGI. Um bloco típico:

```nginx
server {
    listen 80;
    server_name example.com;
    root /var/www/example.com/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Nega acesso a arquivos ocultos (.env, .git, etc.)
    location ~ /\. {
        deny all;
    }
}
```

Se o Nginx terminar o TLS na frente do PHP-FPM, acrescente `fastcgi_param HTTPS on;` no bloco PHP.
Sem isso, `Request::isSecure()` enxerga HTTP e devolve `false`.

---

## Caddy

O HTTPS automático e a integração em uma linha fazem do Caddy a opção com menos configuração:

```caddyfile
example.com {
    root * /var/www/example.com/public
    php_fastcgi unix//run/php/php8.3-fpm.sock
    file_server
}
```

O `php_fastcgi` já direciona o que não é arquivo para o `index.php` e define o `HTTPS`
corretamente.

---

## Traefik

O Traefik é um proxy reverso, não um runtime PHP: fica na frente de um Nginx, Caddy ou contêiner
PHP-FPM. Um exemplo com Docker Compose:

```yaml
services:
  app:
    build: .
    labels:
      - "traefik.enable=true"
      - "traefik.http.routers.app.rule=Host(`example.com`)"
      - "traefik.http.routers.app.tls.certresolver=letsencrypt"
      - "traefik.http.services.app.loadbalancer.server.port=80"

  traefik:
    image: traefik:v3
    command:
      - "--providers.docker=true"
      - "--entrypoints.websecure.address=:443"
      - "--certificatesresolvers.letsencrypt.acme.httpchallenge=true"
    ports:
      - "443:443"
    volumes:
      - /var/run/docker.sock:/var/run/docker.sock
```

Como o Traefik termina o TLS e repassa HTTP puro, trate-o como qualquer proxy reverso nos dois
pontos abaixo.

---

## Atrás de um proxy reverso: IP e HTTPS {#behind-a-reverse-proxy-trusted-ips-and-https-detection}

**IP do cliente.** Por padrão `Request::getIp()` devolve `REMOTE_ADDR`, que atrás de um proxy é o
IP do *proxy*. Informe que o proxy é confiável para o IP real ser lido do `X-Forwarded-For`:

```php
$app->setTrustedProxies(['172.18.0.1']); // IP do seu proxy ou balanceador
```

Nunca confie em um IP que você não controla. Veja
[Requisições](../concepts/requests.md#behind-a-proxy).

**Detecção de HTTPS.** `Request::isSecure()` lê o `X-Forwarded-Proto` de um proxy confiável, então
a linha acima basta se o seu proxy enviar esse header. Caso contrário, confere
`$_SERVER['HTTPS']` e a porta; com FastCGI atrás de um proxy que termina o TLS, use
`fastcgi_param HTTPS on;`.

---

## Lista de conferência de produção

- Instale sem dependências de desenvolvimento e com o autoloader otimizado:
  ```bash
  composer install --no-dev --optimize-autoloader
  ```
- Ative o OPcache no `php.ini` (`opcache.enable=1`).
- Defina `display_errors = Off`. O tratador padrão já devolve uma página 500 genérica, mas erros
  que acontecem antes de a aplicação rodar obedecem ao `display_errors`.
- Nunca chame `$app->setDebug()` em produção.
- Garanta que o usuário do PHP pode escrever no `session.save_path`.
- Aponte a raiz do servidor para `public/`, para `vendor/`, `.env` e `composer.json` nunca serem
  entregues.

---

## Veja também

- [Instalação](../installation.md)
- [Segurança](security.md)
- [Referência do App](../reference/App.md)
