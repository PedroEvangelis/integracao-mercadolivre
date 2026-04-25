# Estrutura de Veículos - Decisão de Arquitetura

## Contexto

O microsserviço deve suportar múltiplas integrações (Mercado Livre, OLX, e futuras). Cada plataforma tem suas próprias regras de validação e estrutura de dados.

### Objetivo

Definir uma estrutura de veículo **genérica** que funcione para todas as plataformas, mas que seja validada contra a.platforma mais restritiva (**OLX**) antes do envio.

---

## Estrutura Base (Seguindo OLX)

A estrutura interna do microsserviço segue os campos da OLX, por ser a mais rígida:

### Campos Obrigatórios

| Campo | Tipo | Obrigatório | Descrição |
|-------|------|------------|-----------|
| `category` | integer | Sim | Categoria do veículo (2020=Carros, 2060=Motos, etc) |
| `vehicle_brand` | string | Sim | ID da marca (conforme API OLX car_info) |
| `vehicle_model` | string | Sim | ID do modelo |
| `vehicle_version` | string | Sim | ID da versão |
| `regdate` | string | Sim | Ano do veículo |
| `mileage` | integer | Sim | Quilometragem |
| `vehicle_tag` | string | Condicional | Placa (obrigatório para usados) |
| `price` | integer | Sim | Preço |
| `subject` | string | Sim | Título |
| `body` | string | Sim | Descrição |
| `zipcode` | string | Sim | CEP |
| `images` | array | Sim | Array de URLs (máx 20) |

### Campos Opcionais

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `gearbox` | string | Câmbio (1=Manual, 2=Automático, 3=Semi, 4=Automatizado) |
| `fuel` | string | Combustível (1=Gasolina, 2=Álcool, 3=Flex, 5=Diesel, 6=Híbrido, 7=Elétrico) |
| `car_steering` | string | Direção (1=Hidráulica, 2=Elétrica, 3=Mecânica, 5=Eletro-Hidráulica) |
| `cartype` | string | Tipo (2=Conversível, 3=Pick-up, 5=SUV, 7=Van, 8=Sedã, 9=Hatch, etc) |
| `carcolor` | string | Cor (1=Preto, 2=Branco, 3=Prata, 4=Vermelho, etc) |
| `car_features` | array | Opcionais (1=Ar-condicionado, 5=Airbag, 10=Blindado, etc) |
| `doors` | string | Portas (1=2, 2=4, 3=3) |
| `motorpower` | string | Potência (1-12) |
| `financial_status` | string | Status financeiro (1=Quitado, 2=Financiado) |
| `vehicle_history` | string | Histórico veicular (1=Aplicar HV, 2=Não aplicar) |
| `owner` | string | Único dono (1=Sim, 2=Não) |
| `zero_km` | string | Zero KM (1=Sim, 0=Não) |
| `renavam` | string | Renavam (obrigatório se vehicle_history=1) |
| `cpf_cnpj` | string | CPF/CNPJ (obrigatório se vehicle_history=1) |
| `chassi` | string | Chassi |

---

## Catálogo Local (Marcas/Modelos)

O sistema mantém um **catálogo local** com as marcas, modelos e versões válidas de cada plataforma.

### Tabela: VehicleCatalog

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | UUID | ID único |
| `provider` | enum | olx, ml |
| `category` | integer | Categoria OLX |
| `brand_id` | string | ID da marca no provider |
| `brand_name` | string | Nome da marca |
| `model_id` | string | ID do modelo |
| `model_name` | string | Nome do modelo |
| `version_id` | string | ID da versão |
| `version_name` | string | Nome da versão |

### Fluxo de Sincronização

1. **Sincronização periódica** - Job que busca IDs via API de cada provider
2. **Cache local** - Evita consulta repetida à API externa
3. **Validação no cadastro** - Usuário escolhe do catálogo local

---

## Adaptação por Plataforma

### Mercado Livre

ML aceita `value_name` (nome direto), então o mapeamento é **aditivo**:

```
Base (OLX)    →    ML Adapter    →    ML Payload
─────────────────────────────────────────────
brand_id      →    adiciona        value_name
model_id     →    value_name     → (aceita nome)
```

**Exemplo ML:**

```json
{
  "category_id": "MLB1744",
  "attributes": [
    {
      "id": "BRAND",
      "value_name": "Kia"           // pode usar nome
    },
    {
      "id": "MODEL",
      "value_name": "Soul"          // pode usar nome
    }
  ]
}
```

### OLX

OLX **exige IDs** - envia direto:

```
Base (OLX)    →    OLX Adapter    →    OLX Payload
─────────────────────────────────────────────
brand_id      →    (envia direto)   → vehicle_brand: "6"
model_id     →    (envia direto)   → vehicle_model: "3"
version_id   →    (envia direto)   → vehicle_version: "1"
```

---

## Fluxo de Publicação

```
┌──────────────┐     ┌─────────────┐     ┌──────────────┐
│ Veículo     │ ──▶ │  Validar   │ ──▶ │  Adapter   │
│ (usuário)   │     │ catálogo   │     │  (ML/OLX)  │
└──────────────┘     └─────────────┘     └──────────────┘
                           │
                           ▼  (se inválido)
                    ┌─────────────┐
                    │  ERRO      │
                    │/Rejeitar   │
                    └─────────────┘
```

### Validação de Catálogo

Ao publicar para **OLX**:
1. Verificar se `vehicle_brand` existe no catálogo OLX
2. Verificar se `vehicle_model` pertence à marca
3. Verificar se `vehicle_version` pertence ao modelo
4. Se any → erro de validação

Ao publicar para **ML**:
1. ML aceita nomes → não precisa de catálogo
2. Campos são opcionais → não bloqueia

---

## Códigos de Erro por Validação

| Erro | Causa | Ação |
|------|-------|-----|
| `BRAND_NOT_FOUND` | Marca não existe na OLX | Rejeitar |
| `MODEL_NOT_FOUND` | Modelo não existe na OLX | Rejeitar |
| `VERSION_NOT_FOUND` | Versão não existe na OLX | Rejeitar |
| `INVALID_COMBINATION` | Combinação inválida (brand+model+version) | Rejeitar |
| `PLATE_REQUIRED` | Placa obrigatória para usados | Rejeitar |
| `HV_DATA_MISSING` | Renavam/CPF necessários para HV | Rejeitar |

---

## Referências

### Documentações por Provider

- **OLX:**
  - [OAuth2.0](./OLX/OAuth2.0.md)
  - [Categorias](./OLX/Categorias.Auto.md)
  - [Modelos](./OLX/Modelos.Carros.md)
  - [Importação](./OLX/Importacao.Anuncios.md)

- **Mercado Livre:**
  - [OAuth2.0](./mercado%20livre/OAuth2.0.md)
  - [Publicação](./mercado%20livre/Publicar%20automoveis.md)
  - [Pacotes](./mercado%20livre/Gerenciamento%20de%acotes%20de%20veículos.md)