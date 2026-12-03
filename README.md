# acerta/brand-assets (Laravel)

Logo, tokens de cor (`tokens.css`) e CSS de componentes compartilhados do
[Acerta Starter Kit](../../README.md), empacotados como pacote Composer com auto-discovery do
Laravel para uso com `vendor:publish`.

Ver [ADR 0001](../../docs/specs/adr/0001-kit-derivado-do-aresta.md) para a origem deste pacote (herdado do starter kit da Aresta).

## Instalação

Este pacote **não está no Packagist** — é referenciado direto do repositório espelho via
[VCS repository](https://getcomposer.org/doc/05-repositories.md#vcs) do Composer. Isso evita
depender de um serviço externo pra indexar o pacote, e funciona igual mesmo se o repositório
espelho for privado (só exige credencial de acesso a mais nesse caso).

Adicione o repositório no `composer.json` do projeto:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/acertars/acerta-brand-assets-php.git"
        }
    ]
}
```

E instale a versão fixa (suporta Laravel 10 a 13 — `illuminate/support` `^10.0|^11.0|^12.0|^13.0`):

```bash
composer require acerta/brand-assets:1.0.0
```

Publique os arquivos estáticos:

```bash
php artisan vendor:publish --tag=acerta-brand-assets
```

Os arquivos aparecem em `public/vendor/acerta-brand-assets/img/` e
`public/vendor/acerta-brand-assets/css/`.

## Versionamento

Este pacote **não** fixa versão no `composer.json` — como é publicado a partir de um monorepo
(ver "Nota sobre publicação" abaixo), a versão de cada release vem da tag do Git usada no
publish.

## Atualizar a versão num projeto existente

Nunca atualiza sozinho. Para subir de versão:

```bash
composer require acerta/brand-assets:<nova-versão>
php artisan vendor:publish --tag=acerta-brand-assets --force
```

Teste visualmente em homologação antes de aprovar para produção.

## Nota sobre publicação (monorepo)

Um pacote Composer referenciado via VCS precisa de um `composer.json` na raiz do repositório
apontado. Como este pacote vive numa subpasta do monorepo do kit (`packages/brand-assets-php/`),
a publicação passa por um repositório espelho, mantido automaticamente pelo workflow
[`.github/workflows/split-brand-assets-php.yml`](../../.github/workflows/split-brand-assets-php.yml):
toda vez que alguém cria a tag `brand-assets-php-vX.Y.Z` neste monorepo, o workflow divide
(`git subtree split`) só a subpasta `packages/brand-assets-php/` e publica o resultado — branch
`main` + tag de versão — no repositório espelho (`acertars/acerta-brand-assets-php`).

**Configuração única, feita por um colaborador com acesso (não é algo que a IA faz sozinha —
envolve criar recursos e credenciais):**

1. Criar o repositório espelho no GitHub (pode ser público ou privado — ver nota abaixo), vazio.
2. Gerar um token de deploy com permissão de push só nesse repositório espelho, e salvá-lo como
   secret `BRAND_ASSETS_PHP_MIRROR_TOKEN` nas configurações deste monorepo (Settings → Secrets
   and variables → Actions).
3. Salvar o caminho do espelho (ex: `acertars/acerta-brand-assets-php`) como variable
   `BRAND_ASSETS_PHP_MIRROR_REPO`, no mesmo lugar.

Depois desse setup único, publicar uma versão nova é só criar a tag `brand-assets-php-vX.Y.Z`
neste monorepo — o workflow cuida do resto. Enquanto o setup acima não for feito, o job falha
com uma mensagem clara avisando o que falta configurar (em vez de falhar silenciosamente).

**Se o repositório espelho for privado:** quem rodar `composer install`/`require` no projeto
consumidor precisa de acesso a esse repositório — via SSH (chave cadastrada na conta/organização)
ou um token do GitHub salvo no `auth.json` do Composer
(`composer config --global github-oauth.github.com <token>`). Não muda nada na estrutura deste
pacote, só a forma de autenticar.

Ainda não validado com a marca Acerta: antes da primeira tag, rode `composer require` (com o
`repositories` acima, ou um repositório `path` local) e `php artisan vendor:publish
--tag=acerta-brand-assets` num projeto `laravel/laravel` limpo e confira os arquivos em
`public/vendor/acerta-brand-assets/`.
