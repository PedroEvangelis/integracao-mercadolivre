# Importação de Anúncios - OLX

Última atualização: 04/03/2026

> **Referência:** [Documentação Oficial OLX](https://developers.olx.com.br/anuncio/api/import.html)

---

## Autenticação OAuth

Para utilizar a integração de anúncios via API, é necessário autenticar-se através do protocolo OAuth.

**Scope necessário:** `autoupload`

> Documentação: [docs OLX/OAuth2.0.md](./OAuth2.0.md)

---

## Visão Geral

O processo de integração de anúncios via API consiste no envio de um arquivo no formato JSON descrevendo um ou mais anúncios para **inserção**, **edição** ou **deleção**.

### Endpoint

```
PUT https://apps.olx.com.br/autoupload/import
```

### Headers

| Header | Valor |
|--------|-------|
| Content-Type | application/json |
| Accept | application/json |

### Limites

- Formato do JSON: UTF-8
- Tamanho máximo do payload: **1 MB**

---

## Parâmetros Básicos

| Parâmetro | Tipo | Obrigatório | Descrição |
|----------|------|-------------|-----------|
| `access_token` | string | Sim | Token de acesso |
| `id` | string | Sim | ID do anúncio (regex: `[A-Za-z0-9_-]{1,19}`) |
| `operation` | string | Sim | `insert` (inserir/editar) ou `delete` (despublicar) |
| `category` | integer | Sim | Categoria do anúncio |
| `subject` | string | Sim | Título (2-90 caracteres) |
| `body` | string | Sim | Descrição (2-6000 caracteres) |
| `phone` | integer | Sim | Telefone (10-11 dígitos, DDD + número sem caracteres especiais) |
| `type` | string | Sim | `s` = venda, `u` = aluguel |
| `price` | integer | Sim | Preço (não aceita centavos) |
| `zipcode` | string | Sim | CEP |
| `images` | array | Sim | Array de URLs (máximo 20) |
| `videos` | array | Não | URL do YouTube (máximo 1) |
| `phone_hidden` | boolean | Não | Ocultar telefone |
| `params` | object | Não | Parâmetros específicos da categoria |

> **Notas:**
> - A **primeira imagem** da lista será a imagem principal do anúncio
> - `price` e `images` são obrigatórios desde **05/08/2025**
> - `subject` para Carros é preenchido automaticamente

### Operações

| Operation | Descrição |
|-----------|-----------|
| `insert` | Inserir ou editar anúncio |
| `delete` | Despublicar anúncio |

---

## Inserção / Edição

### Exemplo de Payload

```json
{
    "access_token": "ca18abccaadd282490e75173f98b8ec6f0c1c6c8",
    "ad_list": [
        {
            "id": "5555555555",
            "operation": "insert",
            "category": 2020,
            "subject": "Carro Novo",
            "body": "Corpo do anúncio",
            "phone": 2155555555,
            "type": "s",
            "price": 10500,
            "zipcode": "24230090",
            "params": {
                "vehicle_brand": "3",
                "vehicle_model": "6",
                "vehicle_version": "2",
                "regdate": "1988",
                "mileage": 10000
            },
            "images": [
                "http://www.a.com/image1.png",
                "http://www.a.com/image2.png"
            ],
            "videos": [
                "https://www.youtube.com/watch?v=Vt28raiI1q5"
            ]
        }
    ]
}
```

### Observações sobre Vídeos

- URL aceita: apenas `https://www.youtube.com/`
- Formato recomendado: `https://www.youtube.com/watch?v=VIDEO_ID`
- máximo **1 vídeo** por anúncio (o primeiro será publicado)
- Para remover vídeo: enviar `"videos": []`

---

## Deleção de Anúncios

Para despublicar um anúncio, envie apenas o `id` e `operation: delete`.

### Exemplo

```json
{
    "access_token": "ca18abccaadd282490e75173f98b8ec6f0c1c6c8",
    "ad_list": [
        {
            "id": "444444444",
            "operation": "delete"
        }
    ]
}
```

> **Importante:** O anúncio permanecerá publicado **até** que uma operação de deleção seja enviada. Recomendamos atenção redobrada para evitar anúncios de produtos vendidos continuarem publicados.

---

## Retorno Esperado

### Estrutura da Resposta

```json
{
    "token": "06fb235e216f3095ba913654d10afee2f55eae35",
    "statusCode": 0,
    "statusMessage": "The ads were imported and will be processed",
    "errors": []
}
```

### Códigos de Retorno

| statusCode | statusMessage | Descrição |
|-----------|---------------|-----------|
| 0 | The ads were imported and will be processed | Anúncios validados (não garante publicação imediata - há validação assíncrona) |
| -1 | Unexpected error | Erro inesperado |
| -2 | The request was blocked | Usuário bloqueado temporariamente (excesso de requisições) |
| -3 | There is no ad to import | Nenhum anúncio para importar |
| -4 | An ad had problems on import | Algum anúncio falhou na validação |
| -5 | Import is down | Serviço desativado |
| -6 | Without permission | Sem permissão (plano incompatível) |
| -7 | Trying to import "n" ad(s), but user just have slot for "f" more | Limite de anúncios excedido |
| -8 | Only "f" were imported, others ignored | Limite tempo excedido |

### Códigos de Erro (statusCode: -4)

| Código | Descrição |
|--------|-----------|
| `UNDEFINED_AD_ID` | Anúncio enviado sem ID |
| `NO_IMAGE` | Anúncio sem imagens |
| `NO_REGION` | CEP inválido |
| `ERROR_FUEL_4_DEPRECATED` | Valor inválido no campo `fuel` |
| `ERROR_FINANCIAL_INVALID` | Valor inválido no `financial` |
| `ERROR_CAR_FEATURE_2_INVALID` | Valor 2 no `car_features` (usar `car_steering`) |
| `ERROR_CAR_TYPE_1_OR_4_INVALID` | Valor 1 ou 4 no `cartype` |
| `ERROR_VEHICLE_TAG_INVALID` | Placa inválida ou não enviada |
| `ERROR_VEHICLE_BRAND_INVALID` | Marca inválida |
| `ERROR_VEHICLE_MODEL_INVALID` | Modelo inválido |
| `ERROR_VEHICLE_VERSION_INVALID` | Versão inválida |
| `ERROR_VEHICLE_BRAND_MODEL_VERSION_INVALID` | Marca/Modelo/Versão não correspondem ao catálogo |
| `INVALID_PLATE` | Placa não encontrada ou validação indisponível |

---

## Exemplos de Resposta

### Sucesso

```json
{
    "token": "06fb235e216f3095ba913654d10afee2f55eae35",
    "statusCode": 0,
    "statusMessage": "The ads were imported and will be processed",
    "errors": []
}
```

### Erro de Validação

```json
{
    "token": null,
    "statusCode": -4,
    "statusMessage": "An ad had problems on import",
    "errors": [
        {
            "id": "78192371",
            "status": "error",
            "messages": [
                {
                    "category": "NO_REGION"
                }
            ]
        }
    ]
}
```

### Sem Permissão

```json
{
    "token": null,
    "statusCode": -6,
    "statusMessage": "Without permission",
    "errors": []
}
```

>Erro `-6`: Verifique se a conta OLX possui plano profissional ativo

---

## Validação de Placa (Autos)

Para anúncios de categoria **2020** (Carros), a importação pode ser bloqueada por validação de placa quando:

- Operacao = `insert`
- categoria = `2020`
- `vehicle_tag` informado

### Cenários de Falha

| Cenário | Descrição |
|--------|-----------|
| Placa não encontrada | Valor não existe no catálogo de autos |
| Indisponibilidade temporária | Serviço de validação indisponível |

### Tratamento

- Tratar retorno `-4` como bloqueante
- Corrigir dados da placa ou tentar novamente após resolução

---

## Categorias Suportadas

| Categoria | Subcategoria |
|-----------|---------------|
| 2020 | Carros, vans e utilitários |
| 2060 | Motos |
| 2050 | Ônibus |
| 2040 | Caminhões |
| 2080 | Barcos e aeronaves |
| Imóveis | Apartamentos, Casas, etc |

> Para parâmetros específicos de cada categoria, consulte:
> - [docs OLX/Categorias.Auto.md](./Categorias.Auto.md)

---

## Planos e Permissões

### Tipos de Planos ( Janeiro/2025)

| Tipo | Planos |
|------|--------|
| Autônomo | Essencial, Plus |
| Empresa | Essencial Empresa, Plus Empresa, Premium Empresa |

> **Importante:** Planos autônomos **não** permitem API de integração. Para usar a API, contrate um plano **Empresa**.

### Contato OLX

- Telefone: 0800 022 9800 (segunda à sexta, 09h-18h)
- [Central de Ajuda](https://ajuda.olx.com.br/fale-conosco)
- [Contratar planos Empresa](https://adquirir.olx.com.br/planos-veiculos-empresa)