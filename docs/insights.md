# Arquitetura e Padrões de Projeto

O coração do microsserviço será a neutralidade em relação aos e-commerces.

---

## Pattern Strategy & Adapter

- O sistema central lidará com uma interface genérica (ex: `MarketplaceIntegrationInterface`)
- Cada e-commerce (Mercado Livre, e futuros como OLX) terá seu próprio **Adapter** que implementa essa interface

---

## Decoupled Controllers

- Os controllers receberão dados genéricos de veículos
- A lógica de "como traduzir isso para o Mercado Livre" ficará restrita à camada de integração

---

## Service Layer

- Toda a regra de negócio de sincronização e validação de estoque residirá em Services
- Mantendo os Controllers limpos

---

## Resiliência e Estabilidade (Fault Tolerance)

Como integrações externas são pontos comuns de falha, o projeto adotará uma postura defensiva:

### Processamento Assíncrono

- Utilização de **Redis** para gerenciar filas
- Toda publicação ou atualização de estoque no Mercado Livre será processada em background

### Retries com Backoff Exponencial

- Em caso de erro 5xx ou timeout da API externa, o Laravel reprocessará o Job com intervalos crescentes
- Evitando sobrecarregar o serviço que já está instável

### Circuit Breaker

- Implementação de um mecanismo de "disjuntor" via Cache/Redis
- Se a API do Mercado Livre falhar consecutivamente X vezes, o sistema para de tentar novas chamadas por um período
- Protegendo a fila de processamento

---

## Autenticação e Gestão de Integrações

O projeto terá duas camadas distintas de segurança:

### API Interna (Sanctum)

- Aplicações terceiras se autenticarão no microsserviço via tokens do **Laravel Sanctum**
- O administrador gerencia esses tokens (emissão/revogação)

### Integração Externa (OAuth 2.0)

- Gestão completa do fluxo de autorização com o Mercado Livre
- **Token Lifecycle:** Armazenamento seguro de `access_token` e `refresh_token`
- **Scheduled Refresh:** Um serviço agendado (`Task Scheduling`) verificará tokens próximos da expiração para renová-los automaticamente, desde que a integração esteja marcada como "Ativa" no painel

---

## Padrões de Desenvolvimento (PHP 8.4 / Laravel 13)

Seguiremos as práticas mais modernas do framework, condizentes com o nível de formação acadêmica em **Análise e Desenvolvimento de Sistemas**:

### Form Requests

- Toda entrada de dados dos sistemas terceiros será validada em classes específicas
- Garantindo integridade antes de chegar ao Service

### Estrutura Enxuta

- Uso do novo esqueleto do Laravel 13, com configurações centralizadas no `bootstrap/app.php`
- Redução de arquivos de boilerplate

### Database & Seeders

- Uso de **Migrations** para a estrutura de Empresas, Veículos e Tokens
- O comando `php artisan migrate --seed` entregará o ambiente pronto com um usuário admin e token funcional

### Documentação

- Integração com **Scribe** para gerar a documentação técnica da API na rota `/api/docs`

---

## Próximos Passos

1. **Setup Inicial:** Configurar o Laravel 13 e o ambiente Docker (se houver) com Redis e MySQL.