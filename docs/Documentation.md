# Documentação da API

## Quick Start

```bash
# Gerar documentação
docker-compose exec app php artisan scribe:generate

# Copiar OpenAPI para arquivo estático (workaround)
docker-compose exec app cp storage/app/private/scribe/openapi.yaml storage/app/public/openapi.yaml
```

## Acessar

- **http://localhost/docs/** - Documentação com tema Scalar

## Configuração

Editar `config/scribe.php`:

| Opção | Valores |
|------|----------|
| `type` | `static`, `laravel`, `external_laravel` |
| `theme` | (conforme tipo - ver abaixo) |

### Tipos de output

| type | tema disponível |
|------|-----------------|
| `static` ou `laravel` | `default`, `elements` |
| `external_laravel` | `scalar`, `elements`, `rapidoc` |

### Temas recomendados

- **Scalar** (`external_laravel`): UI moderna, recomendado para API reference
- **Elements** (`static` ou `laravel`): UI estilo Stoplight

## Resolver problemas

### Problema: /docs.openapi retorna 500

Causa: Response calls tentam testar endpoints e falham.

Solução em `config/scribe.php`:

```php
'responses' => [],  // Desabilita response calls
```

### Problema: Scalar não carrega conteúdo

Solução: Usar arquivo OpenAPI estático:

```php
// resources/views/scribe/index.blade.php
data-url="/openapi.yaml"
```

## Arquivos relevantes

- `config/scribe.php` - Configuração
- `resources/views/scribe/` - Views
- `storage/app/private/scribe/` - OpenAPI gerado
- `public/docs/` - Arquivos estáticos (se type=static)