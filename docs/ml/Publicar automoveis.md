# Publicação de Automóveis

Última atualização: 04/03/2026

> **Referência:** [Documentação Oficial Mercado Livre](https://developers.mercadolivre.com.br/pt_br/publicacao-de-automoveis)

---

## 1. Visão Geral

Os automóveis constituem o único tipo de publicação que permite aos usuários mostrar suas informações de contato ao público. Quando os usuários buscam automóveis para alugar ou comprar e se interessam, podem entrar em contato imediatamente com o vendedor.

Nos produtos classificados, **nenhum tipo de transação é realizado diretamente na plataforma**.

### Características das Publicações Classificadas

| Característica | Valor |
|--------------|-------|
| `buying_mode` | `classified` (obrigatório) |
| Estoque | Não há - cada anúncio representa um veículo único |
| Transação | Contato direto entre comprador e vendedor |

---

## 2. Requisitos de Imagens (Regra 2026)

> **IMPORTANTE:** A partir de **27 de fevereiro de 2026**, a criação de anúncios dos tipos **gold, gold_special, gold_premium** que tenham `requires_picture: true` retornará **HTTP 400** caso não sejam incluídas imagens.

### Cronograma

| Listing Type | Data Obrigatória | Erro se Não Incluir |
|------------|---------------|-------------------|
| Silver | 23/02/2026 | HTTP 400 (erro 173) |
| gold, gold_special, gold_premium | 27/02/2026 | HTTP 400 (erro 173) |

### Detalhes da Regra

- As solicitações sem imagens serão rejeitadas com o código de erro **173 (LTP_PICTURE_REQUIRED)**
- Não será mais possível criar o anúncio primeiro para incluir imagens depois
- Recomenda-se não usar servidores lentos para hospedar as imagens

### Formato do Array de Imagens

```json
{
  "pictures": [
    {"source": "http://seu-servidor/caminho/imagem1.jpg"},
    {"source": "http://seu-servidor/caminho/imagem2.png"}
  ]
}
```

---

## 3. Como Consultar um Automóvel

### Endpoint

```
GET /items/{item_id}
```

### Exemplo de Requisição

```bash
curl -X GET -H 'Authorization: Bearer $ACCESS_TOKEN' \
  https://api.mercadolibre.com/items/MLB4277151191
```

### Estrutura da Resposta

```json
{
  "id": "MLB4277151191",
  "site_id": "MLB",
  "title": "Anuncio Teste Carro",
  "category_id": "MLB1744",
  "price": 150000,
  "currency_id": "BRL",
  "buying_mode": "classified",
  "listing_type_id": "silver",
  "condition": "used",
  "permalink": "https://carro.mercadolivre.com.br/MLB-4277151191-...",
  "pictures": [...],
  "location": {
    "address_line": "Avenida Juruce, 436",
    "zip_code": "04080011",
    "city": {"id": "BR-SP-56", "name": "Atibaia"},
    "state": {"id": "BR-SP", "name": "São Paulo"},
    "latitude": -23.6091774,
    "longitude": -46.6618734
  },
  "attributes": [
    {"id": "BRAND", "name": "Marca", "value_name": "Kia"},
    {"id": "MODEL", "name": "Modelo", "value_name": "Soul"},
    {"id": "VEHICLE_YEAR", "name": "Ano", "value_name": "2012"},
    {"id": "KILOMETERS", "name": "Quilômetros", "value_name": "92000 km"},
    {"id": "FUEL_TYPE", "name": "Tipo de combustível", "value_name": "Gasolina"},
    {"id": "TRANSMISSION", "name": "Transmissão", "value_name": "Automática"}
  ],
  "status": "active"
}
```

---

## 4. Categorias e Atributos

### Categorias Disponíveis

As categorias são pré-definidas e devem ser obtidas via API de categorização.

Recomenda-se usar o **preditor de categorias** para obter a categoria apropriada.

### Fluxo de Publicação

1. Selecionar a categoria (2 níveis disponíveis)
2. Informar marca e modelo (atualmente atributos obrigatórios)

### Consulta de Atributos por Categoria

```
GET /categories/{category_id}/attributes
```

---

## 5. Criando uma Publicação

### Endpoint

```
POST /items
```

### Payload Completo

```json
{
  "title": "ANUNCIO TESTE CARRO - NAO COMPRAR",
  "description": "Veículo em ótimo estado",
  "channels": ["marketplace"],
  "pictures": [
    {"source": "https://cdn.exemplo.com/carro1.png"},
    {"source": "https://cdn.exemplo.com/carro2.png"}
  ],
  "video_id": "sJLCxVgshzY",
  "category_id": "MLB76395",
  "price": "100000",
  "currency_id": "BRL",
  "listing_type_id": "silver",
  "available_quantity": "1",
  "location": {
    "address_line": "Avenida Juruce, 436",
    "zip_code": "04080011",
    "city": {"id": "BR-SP-56"}
  },
  "attributes": [
    {"id": "BRAND", "value_name": "Kia"},
    {"id": "MODEL", "value_name": "Soul"},
    {"id": "VEHICLE_YEAR", "value_name": "2012"},
    {"id": "DOORS", "value_name": "4"},
    {"id": "KILOMETERS", "value_name": "92000km"},
    {"id": "FUEL_TYPE", "value_name": "Gasolina"},
    {"id": "COLOR", "value_name": "Preto"},
    {"id": "STEERING", "value_name": "Elétrica"},
    {"id": "TRANSMISSION", "value_name": "Automática"},
    {"id": "ITEM_CONDITION", "value_name": "Novo"},
    {"id": "LICENSE_PLATE", "value_name": "EWP5306"},
    {"id": "VIN_LAST_DIGITS", "value_name": "ABC123"}
  ]
}
```

### Adicionando Descrição

Para adicionar a descrição, você deve **primeiro criar a publicação sem uma descrição** e, em seguida, enviá-la por um POST para o recurso:

```
POST /items/{item_id}/description
```

> **Nota:** A descrição deve ser em texto sem formato. Não envie informações de contato como telefone, endereço ou site no campo de descrição.

---

## 6. Atributos Obrigatórios

### Atributos Essenciais

| Atributo | Descrição |
|---------|----------|
| `BRAND` | Marca do veículo (obrigatório) |
| `MODEL` | Modelo do veículo (obrigatório) |
| `VEHICLE_YEAR` | Ano do veículo |
| `price` | Preço (obrigatório) |
| `currency_id` | Moeda (obrigatório) |
| `category_id` | Categoria (obrigatório) |
| `listing_type_id` | Tipo de anúncio (obrigatório) |
| `buying_mode` | Deve ser "classified" (obrigatório) |
| `available_quantity` | Deve ser "1" |

### Atributos Obrigatórios para Brasil (MLB) e Argentina (MLA)

Desde outubro 2024, os seguintes atributos são obrigatórios:

| Atributo | Descrição |
|---------|----------|
| `LICENSE_PLATE` | Placa do veículo |
| `VIN_LAST_DIGITS` | Últimos 6 dígitos do chassi (VIN) |

### Formatos de Placa por País

**Brasil:**
- `AAAnnnn` - formato antigo (7 caracteres)
- `AAA-nnnn` - formato antigo com hífen (8 caracteres)
- `AAAnAnn` - formato Mercosul

**Argentina:**
- `AA-nnn-nn` - formato atual (7 caracteres com hífen)

**Chile:**
- `AAAAnn` ou `AAnnnn` - formato atual (6 caracteres)

### Substituição de Campo

O campo **condition** foi substituído pelo atributo **ITEM_CONDITION**. Os valores permitidos dependem da categoria.

---

## 7. Campos Importantes

### Location (Localização)

Obrigatório para anúncios classificados. A localização possui 4 níveis:

```json
"location": {
  "address_line": "Avenida Juruce, 436",
  "zip_code": "04080011",
  "neighborhood": {"id": "TUxBQklORHduMDB0"},
  "city": {"id": "BR-SP-56"},
  "state": {"id": "BR-SP"},
  "country": {"id": "BR"},
  "latitude": -23.6091774,
  "longitude": -46.6618734
}
```

> **Nota:** O campo `address_line` deve ter o número do logradouro como última informação.

### Seller Contact (Contatos do Vendedor)

Opcional. Se não informados, o Mercado Livre usará os dados da conta do vendedor.

```json
"seller_contact": {
  "contact": "Nome Contato Teste",
  "area_code": "11",
  "phone": "4444-5555",
  "area_code2": "21",
  "phone2": "1111-3333",
  "email": "contato@exemplo.com"
}
```

> **Nota:** Os campos `country_code2`, `area_code2`, `phone2` podem ser usados para contato via WhatsApp.

### Available Quantity

Deve ser sempre **1**. Anúncios classificados não trabalham com estoque.

### Listing Type (Tipo de Anúncio)

Basicamente é o plano contratado. Diferentes tipos de publicação estão disponíveis para cada site.

Consulte os recursos de `listing_types` para saber os tipos aceitos:

```
GET /sites/{site_id}/listing_types
```

---

## 8. Erros Comuns e Códigos de Erro

### Erro 173 - LTP_PICTURE_REQUIRED

**Descrição:** Imagem obrigatória

**Causa:** A partir de 23/02/2026 (Silver) e 27/02/2026 (gold/gold_special/gold_premium), é obrigatória a inclusão de ao menos uma imagem no array `pictures`.

### Erro de buying_mode

**Descrição:** Erro ao não informar o `buying_mode`

**Solução:** Enviar `buying_mode: "classified"` é obrigatório para publicações de classificados. Caso não seja informado corretamente, será retornado um erro solicitando o preenchimento do campo `family_name`.

### Anúncios Duplicados

Cada publicação deve ser incluída uma única vez. O Mercado Livre possui mecanismos para identificar possíveis anúncios duplicados.

Caso uma publicação seja considerada duplicada, ela será incluída via API, mas ficará no status "under review".

### Itens Penalizados

Itens penalizados podem ter duas tags:

| Tag | Descrição |
|-----|----------|
| `misplaced_personal_data` | Item penalizado por dados pessoais em campos não indicados |
| `moderation_penalty` | Item penalizado (necessário buscar o motivo no recurso `/infractions`) |

### Busca de Itens Penalizados

```bash
curl -X GET -H 'Authorization: Bearer $ACCESS_TOKEN' \
  'https://api.mercadolibre.com/users/{user_id}/search?tags=misplaced_personal_data'
```

---

## 9. Opções de Financiamento (Apenas Argentina - MLA)

### Disponibilidade de Financiamento

O atributo `WITH_FINANCING_OPTIONS` permite ao vendedor indicar a disposição para negociar condições alternativas de pagamento.

```json
"sale_terms": [
  {
    "id": "WITH_FINANCING_OPTIONS",
    "value_id": "242085",
    "value_name": "Sim"
  }
]
```

### Financiamento com Entrada (Apenas MLA)

O atributo `INITIAL_PAYMENT_AMOUNT` permite informar o valor da entrada:

```json
"sale_terms": [
  {
    "id": "WITH_FINANCING_OPTIONS",
    "value_id": "242085",
    "value_name": "Sim"
  },
  {
    "id": "INITIAL_PAYMENT_AMOUNT",
    "value_name": "8000000 ARS",
    "value_struct": {
      "unit": "ARS"
    }
  }
]
```

> **Importante:** O atributo `INITIAL_PAYMENT_AMOUNT` é condicional - só pode ser enviado se `WITH_FINANCING_OPTIONS` estiver definido como "Sim".

---

## Referências Rápidas

| Recurso | Endpoint |
|---------|----------|
| Criar item | `POST /items` |
| Consultar item | `GET /items/{item_id}` |
| Adicionar descrição | `POST /items/{item_id}/description` |
| Consultar descrição | `GET /items/{item_id}/description` |
| Categorias e atributos | `/categories/{category_id}/attributes` |
| Tipos de publicação | `/sites/{site_id}/listing_types` |