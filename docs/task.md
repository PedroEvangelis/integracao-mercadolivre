# Teste de Desenvolvimento

![DigitalOne](https://gitlab.com/-/project/64626990/uploads/e9a2e0fc052730f832c83839cbf4e8ad/image.png)

---

## Projeto


Deverá ser desenvolvido um microsserviço que armazene produtos (veículos) enviados de um sistema de terceiros, permitindo que sejam publicados no Mercado Livre, mantendo-os com estoque sincronizado. Tal microsserviço deve ser arquiteturado de modo que seja integrado em sistemas terceiros.

Um detalhe importante é que o sistema terceiro não deve lidar com especificidades dos e-commerces integrados (Mercado Livre, nesse caso). O microsserviço deve possuir uma API genérica o suficiente que o permita anunciar veículos em todas as integrações.

## Tecnologias

- [PHP](https://www.php.net/) >= 8.4
- [Laravel 13](https://laravel.com/)
- MySQL/MariaDB
- [Scribe](https://scribe.knuckles.wtf/laravel) (documentação)

## Foco

Este teste avaliará questões relacionadas a análise de software e organização do projeto,
com uma especial atenção para escalabilidade, por haver oportunidades futuras de integração com outros e-commerces.

## Requisitos

### Arquiteturais

- Back-end para armazenamento de estoque e integração com e-commerces;
- (opcional) front-end para teste do microsserviço.

### De Negócio

- Empresas;
- Gerenciamento de tokens de acesso;
- Sincronização do estoque;
- Integração com Mercado Livre;
- Documentação.

### Descrição

#### Empresas

Cada empresa possuirá dados básicos de identificação (gerenciados pelo administrador), e configurações dos acessos às integrações (gerenciadas pela aplicação terceira).

#### Gerenciamento de tokens de acesso

Como o microsserviço será acessado por aplicações terceiras, não por usuários finais, não há a existência de login de usuário, mas sim tokens de autenticação.

Tais tokens precisam ser gerenciados (emitidos, cancelados, removidos, configurados) por um administrador.

#### Sincronização do estoque

As aplicações deverão sincronizar seus estoques com o microsserviço. Tais dados serão usados para alimentar os e-commerces integrados. A publicação no e-commerce é de escolha da aplicação terceira.

> Se atente à possibilidade de chamadas ao sistema sendo integrado falharem.

#### Integração com Mercado Livre

Possibilidade de publicar anúncios de veículos do estoque diretamente na página do e-commerce conectada à empresa.

> O Mercado Livre permite criar anúncios de veículos gratuitamente. O pagamento é necessário apenas para ativar o anúncio, que não é possível automatizar pela API, e nem necessário para esse teste.

#### Documentação

Os endpoints da API devem ser documentados utilizando a biblioteca Scribe, expostos na rota `/api/docs`.

### Organização

Devem ser seguidos os padrões de projeto impostos pelo framework Laravel.

- [Model](https://laravel.com/docs/13.x/eloquent), [Service](https://laravel.com/docs/13.x/providers), [Controller](https://laravel.com/docs/13.x/controllers);
- [Migrations](https://laravel.com/docs/13.x/migrations);
- [Queues](https://laravel.com/docs/13.x/queues).

### Entrega

O código deve estar disponível nesta mesma plataforma de versionamento de código, contendo no README todas as instruções necessárias para colocar o projeto em execução.

Na primeira execução ao menos uma empresa com token administrativo deve ser criada automaticamente, com credenciais documentadas no READM