# Gerenciamento de Pacotes de Veículos

Última atualização em 24/11/2025

> **Referência:** [Documentação Oficial Mercado Livre](https://developers.mercadolivre.com.br/pt_br/automovel-gerenciamento-de-pacotes)

---

## Visão Geral

Em veículos, para publicar um anúncio, o vendedor precisa ter um pacote de publicação contratado com o Mercado Livre. Esta contratação é feita diretamente com a equipe comercial.

Os pacotes de anúncios servem para mostrar os veículos. Eles têm uma duração mensal, trimestral, semestral e anual, além de renovação automática, ou seja, são renovados a cada período para os anúncios estarem sempre visíveis.

Com o pacote alocado, tanto o vendedor quanto o integrador já estão prontos para publicar, seja via API, ou pela plataforma do Mercado Livre.

O tipo de pacote é representado pelo campo `listing_type` do anúncio.

> **IMPORTANTE:** A partir de **20 de janeiro de 2026**, será obrigatório o envio de pelo menos uma imagem para todas as publicações criadas com Listing Type Silver.
>
> As requisições de criação de publicações com Listing Type Silver que não contenham o array de imagens (`pictures`) serão rejeitadas.
>
> Recomendamos que ajustem seus desenvolvimentos para incluir o campo `pictures` no payload da requisição POST `/items` antes da data limite.

---

## Tipos de Pacotes

### Pacote de Publicação

- **Obrigatório** para o vendedor publicar anúncios
- Este pacote é o **prata** (silver), ou seja, `listing_type = silver`

### Pacote de Destaque

- **Opcional**
- O vendedor utiliza este pacote para aumentar a exposição dos seus anúncios
- Pode ser o **ouro** (`gold`) ou o **diamante** (`gold_premium`)

---

## Funcionamento

Ambos os pacotes contém quotas que são consumidas:

- **Pacote de publicação:** a cada publicação de anúncio
- **Pacote de destaque:** a cada upgrade/destaque

O `listing_type` usado para publicar um anúncio será sempre o mais baixo ("prata"), e se quiser destacar o anúncio, deverá atualizar o anúncio com o `listing_type` desejado (consumindo uma quota no pacote de destaque).

---

## Parâmetros da API

### Parâmetro: `package_content`

| Parâmetro | Valor Padrão | Tipo    | Valores Possíveis                          |
|-----------|--------------|---------|--------------------------------------------|
| package_content | publications | String  | publications, upgrades, ALL               |

**Descrição dos valores:**

- `publications` - pacotes de publicação
- `upgrades` - pacotes de destaque
- `ALL` - retorna todos os pacotes disponíveis

> **Observação:** Um cliente, obrigatoriamente, deve ter um pacote de publicação para anunciar, mas os pacotes de destaque são opcionais. O cliente também pode ter mais de um pacote ativo ao mesmo tempo. Cada pacote ativo tem suas próprias quotas, datas de vencimento, etc.

---

## Consultas da API

### Pesquisar Pacotes por Categoria

Para consultar os pacotes disponíveis para as categorias de classificados, deve-se primeiramente saber qual a categoria a ser utilizada, de qual site.

**Exemplo para Brasil (categoria de veículos: MLB1744)**

```bash
curl -X GET -H 'Authorization: Bearer $ACCESS_TOKEN' \
  'https://api.mercadolibre.com/categories/MLB1743/classifieds_promotion_packs'
```

**Resposta:**

```json
[
  {
    "id": "PUS30FREE",
    "category_id": "MLB1459",
    "brand": "MLRCARDEALER",
    "description": "Todo o seu estoque",
    "price": 0,
    "package_type": "unlimited",
    "package_content": "publications",
    "duration": 30,
    "status": "active",
    "charge_type_id": "free",
    "max_upgrades": 0,
    "quota_type": "reusable",
    "listing_details": [
      {
        "listing_type_id": "silver",
        "available_listings": 100000
      }
    ]
  }
]
```

---

### Pesquisar Pacotes de Anúncios Contratados

Esta consulta é importante para saber quais os pacotes um cliente tem e qual a quantidade de anúncios disponíveis em cada um.

```bash
curl -X GET -H 'Authorization: Bearer $ACCESS_TOKEN' \
  'https://api.mercadolibre.com/users/{user_id}/classifieds_promotion_packs?package_content=ALL'
```

**Resposta:**

```json
[
  {
    "id": 754985,
    "user_id": "135146148",
    "promotion_pack_id": "MPAB",
    "category_id": "MLU1743",
    "description": "Paquete 15 Básico",
    "package_type": "rotary",
    "package_content": "publications",
    "status": "active",
    "date_created": "2013-05-23T15:34:48.498-04:00",
    "date_start": "2013-05-23T15:34:47.544-04:00",
    "date_expires": "2013-06-22T15:34:47.544-04:00",
    "date_stopped": null,
    "last_updated": "2013-05-23T15:35:48.211-04:00",
    "engagement_type": "none",
    "charge_id": 822129921,
    "remaining_listings": 15,
    "used_listings": 0,
    "listing_details": [
      {
        "listing_type_id": "silver",
        "available_listings": 15,
        "used_listings": 0,
        "remaining_listings": 15
      }
    ]
  }
]
```

---

### Conferir se um Usuário Tem um Listing Type Específico

Esta é uma maneira mais rápida para saber se o usuário possui um `listing_type` específico.

```bash
curl -X GET -H 'Authorization: Bearer $ACCESS_TOKEN' \
  'https://api.mercadolibre.com/users/{user_id}/classifieds_promotion_packs/silver'
```

---

## Descrição de Recursos

| Atributo | Descrição |
|---------|-----------|
| `id` | Identificador exclusivo do pacote |
| `user_id` | ID exclusivo do usuário contratante do pacote |
| `category_id` | Categoria do pacote |
| `description` | Nome do pacote |
| `package_type` | Detalhes do pacote |
| `status` | Status do pacote: `active` (pode usar), `pending` (não ativo), `finished` (expirado) |
| `date_created` | Data de criação do pacote |
| `date_start` | Data de ativação do pacote |
| `date_expires` | Data de expiração do pacote |
| `date_stopped` | Data de finalização do pacote |
| `last_updated` | Última atualização do pacote |
| `engagement_type` | Tipo de engajamento: `none` (contratado uma vez), `recontratação` (renovação automática) |
| `charge_id` | ID exclusivo da cobrança gerada durante a contratação do pacote |
| `listing_details` | Informação detalhada sobre tipos de publicações e disponibilidade |
| `listing_type_id` | listing_type associado ao pacote |
| `available_listings` | Quantidade de publicações obtidas pelo usuário com o pacote |
| `used_listings` | Publicações já enviadas |
| `remaining_listings` | Publicações restantes disponíveis |

---

## Realizar o Upgrade de um Anúncio (Destacar)

Para destacar um anúncio, você deverá realizar a postagem abaixo. Lembre que, para poder realizar esta ação, o usuário deve ter contratado previamente um pacote de destaque.

```bash
curl -X POST -H 'Authorization: Bearer $ACCESS_TOKEN' \
  'https://api.mercadolibre.com/items/{item_id}/listing_type' \
  -d '{"id":"gold_premium"}'
```

> **Notas:**
>
> - Não é gerado nenhum tipo de cobrança ao realizar esta chamada
> - Caso o upgrade seja desfeito, a quota de destaque volta a ficar disponível
> - Não é possível destacar uma publicação sem a contratação de pelo menos um pacote de destaque

---

## Tempo de Validade da Publicação

> **IMPORTANTE:** Esta condição se aplica a carros e motos, publicada por usuários profissionais (`user_type: car_dealer`)

Há um tempo de ciclo de vida máximo para o item. Para que um item seja publicado, ele dependerá de duas condições principais:

1. Que tenha uma cota ativa do pacote de publicação correspondente
2. Que está dentro do ciclo de vida esperado

Para carros para venda e motocicletas para venda, a API finalizará o item após X dias da publicação.

### Parâmetros de Tempo de Ciclo de Vida

| Parâmetro | Descrição |
|-----------|-----------|
| `start_time` | A API define no momento de criar o item |
| `stop_time` | A API define no momento de criar o item seguindo a categoria |
| `expiration_time` | A API define de acordo com a duração do pacote de promoção |

### Comportamento

- Quando o item atingir o `stop_time`, a API encerrará o item
- O status do item mudará de `active` para `closed` com o sub status `expired`
- Quando o pacote está ativo e o item é descartado por `closed/sub_status: expired`, pode ser porque o ciclo de vida do item chegou ao fim

### Exemplo

Um carro para venda (categoria MLC157522) que foi publicado com:

- `start_time`: 2022-01-01T00:06:15.000Z
- `stop_time`: 01/06/2022T00:06:15.000Z
- `expiration_time`: 2022-02-01T00:06:15.000Z (vencimento do pacote de publicações mensais)

Foi publicado em 01/01/2022 e permanecerá ativo enquanto o pacote de publicação estiver ativo e dentro do ciclo de vida (ciclo de vida de 180 dias por ser uma venda). Em 01/06/2022, o item será encerrado.

---

## Regras para Renovação Automática de Pacotes

Os pacotes realizam uma série de validações para renovar um pacote com `engagement-type` "re-engagement":

1. O pacote não deve estar pausado
2. O usuário deve estar habilitado para publicar (verificar `status.list.allow=true`)
3. O usuário não deve ter dívidas (verificar se em `status.list.codes` e `status.list.immediate_payment.reasons` está definido como "has_debt")

---

## Cancelamento da Renovação Automática de Destaques

> Este cancelamento no momento não é realizado via API.

O usuário vendedor/loja deverá:

1. Ir até a sua conta do Mercado Livre
2. Clicar na seção **Resumo**
3. Desmarcar a opção de renovação do pacote
4. Confirmar

Pronto!