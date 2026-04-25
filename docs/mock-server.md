# Mock Server para Testes de Integração

Este documento descreve como configurar e usar o mock server para testar integrações com Mercado Livre e OLX.

## Visão Geral

O mock server permite testar o fluxo completo da aplicação sem precisar de credenciais reais dos serviços externos. Ele simula os endpoints da API do Mercado Livre e OLX em ambiente local.

## Quando Usar

- Testes de integração automatizados
- Desenvolvimento manual sem credenciais reais
- Debug de payloads enviados aos e-commerces

## Configuração

### Variáveis de Ambiente

Adicione no seu `.env.development`:

```bash
MOCK_SERVER_ENABLED=true
MOCK_SERVER_URL=http://localhost:8001

MERCADO_LIVRE_BASE_URL=http://localhost:8001/ml
OLX_BASE_URL=http://localhost:8001/olx
```

### Configuração de Serviços

O arquivo `config/services.php` já está configurado com as URLs base:

```php
'services' => [
    'mock_server' => [
        'url' => env('MOCK_SERVER_URL', 'http://localhost:8001'),
        'enabled' => env('MOCK_SERVER_ENABLED', false),
    ],
    'mercado_livre' => [
        'base_url' => env('MERCADO_LIVRE_BASE_URL', 'https://api.mercadolibre.com'),
    ],
    'olx' => [
        'base_url' => env('OLX_BASE_URL', 'https://apps.olx.com.br/autoupload'),
    ],
]
```

## Endpoints do Mock Server

### Mercado Livre

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | `/ml/items` | Criar anúncio |
| PUT | `/ml/items/{id}` | Atualizar anúncio |
| PUT | `/ml/items/{id}/close` | Fechar anúncio |

### OLX

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | `/olx/ads` | Criar anúncio |
| PUT | `/olx/ads/{id}` | Atualizar anúncio |
| DELETE | `/olx/ads/{id}` | Excluir anúncio |

## Arquivos Criados

### 1. Rotas do Mock Server (`tests/routes_mock.php`)

Define as rotas que simulam os endpoints externos com logging e validação.

### 2. Trait MockServerManager (`tests/Traits/MockServerManager.php`)

Gerencia o servidor mock com métodos auxiliares:

```php
use Tests\Traits\MockServerManager;

class MyTest extends TestCase
{
    use MockServerManager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->startMockServer();
    }
}
```

### 3. Testes de Integração (`tests/Integration/MarketplaceIntegrationTest.php`)

Testes que verificam:
- Payload enviado está correto
- Resposta esperada é processada
- Integração habilitada funciona
- Fluxo completo veículo → publicação

## Executando os Testes

```bash
# Todos os testes de integração
docker-compose exec app ./vendor/bin/phpunit tests/Integration/

# Teste específico
docker-compose exec app ./vendor/bin/phpunit tests/Integration/MarketplaceIntegrationTest.php

# Com coverage
docker-compose exec app ./vendor/bin/phpunit tests/Integration/ --coverage-text
```

## Verificando os Payloads

Os payloads enviados são logados no canal `test_mock`. Para ver os logs:

```bash
docker-compose exec app tail -f storage/logs/test_mock.log
```

## Estrutura de Arquivos

```
tests/
├── routes_mock.php              # Rotas do mock server
├── Integration/
│   └── MarketplaceIntegrationTest.php  # Testes de integração
└── Traits/
    └── MockServerManager.php    # Gerenciador do servidor mock
```

## Diferença entre Testes Unitários e Integração

| Aspecto | Unitário | Integração |
|---------|---------|-----------|
| Mock | `Http::fake()` | `Http::fake()` + URL real |
| Escopo | Método isolado | Fluxo completo |
| Dependências externas | Simuladas | Simuladas pelo mock server |
| Velocidade | Rápido | Moderado |

## Exemplos de Payload

### Mercado Livre

```json
{
  "title": "Honda Civic 2020",
  "category_id": "MLB76395",
  "price": 85000,
  "currency_id": "BRL",
  "buying_mode": "classified",
  "listing_type_id": "silver",
  "available_quantity": 1,
  "location": {
    "zip_code": "01201-000"
  },
  "pictures": [
    {"source": "https://example.com/img1.jpg"}
  ],
  "attributes": [
    {"id": "BRAND", "value_name": "Honda"},
    {"id": "MODEL", "value_name": "Civic"}
  ]
}
```

### OLX

```json
{
  "title": "Toyota Corolla 2021",
  "category": "carros",
  "price": 95000,
  "currency": "BRL",
  "zipcode": "01310-000",
  "phone": "11988888888",
  "description": "Carro novo",
  "images": [
    {"url": "https://example.com/img2.jpg"}
  ]
}
```

## Solução de Problemas

### Erro: connection refused

O mock server deve estar rodando na porta 8001. Verifique se a porta está disponível.

### Erro: 404 no endpoint

Verifique se as URLs no `.env.development` estão pointing para o mock server:
```
MERCADO_LIVRE_BASE_URL=http://localhost:8001/ml
```

### Testes falhando

Verifique os logs do mock server:
```bash
docker-compose exec app cat storage/logs/test_mock.log
```