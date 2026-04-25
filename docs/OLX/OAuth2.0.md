# Autenticação OAuth 2.0 - OLX

Última atualização: 04/03/2026

> **Referência:** [Documentação Oficial OLX](https://developers.olx.com.br/anuncio/api/oauth.html)

---

## Conceitos Fundamentais

Este documento descreve como utilizar o protocolo OAuth 2.0 como forma de autenticação na API olx.com.br por meio de aplicação web.

### Fluxo de Autenticação

1. Registrar sua aplicação no OLX
2. A aplicação solicita uma chave de acesso ao servidor de autenticação do OLX
3. Utilizar a chave para receber as informações de um recurso da API OLX

---

## Registro da Aplicação

Antes de iniciar o protocolo de autenticação, o cliente deverá registrar sua aplicação, fornecendo os seguintes dados para **suporteintegrador@olxbr.com**:

| Dados Required | Descrição |
|--------------|-----------|
| Nome do cliente | Razão social ou nome do integrador |
| Nome da aplicação | Nome identificar do app |
| Descrição da aplicação | Funcionalidade resumida |
| Website | URL principal da aplicação |
| Telefone | Contato telefônico |
| E-mail | Email de contato |
| URIs de redirecionamento | URLs que receberão o callback (mínimo 1, máximo 3) |

Após receber os dados, a OLX fornecerá:

| Credencial | Descrição |
|-----------|-----------|
| `client_id` | Identificação do cliente |
| `client_secret` | Chave de segurança |

---

## Sequência de Autorização

A sequência de autorização tem início quando a aplicação redireciona o navegador para a URL de autenticação da OLX.

### Fluxo Resumido

1. Redirect para o servidor de autenticação OLX
2. Usuário autentica-se com credenciais OLX
3. Usuário aprova permissões solicitadas
4. OLX retorna código de autorização
5. Aplicação troca código por access_token
6. Access_token usado para acessar a API

---

## 1. Obtenção do Código de Autorização

### URL de Autenticação

```
https://auth.olx.com.br/oauth
```

### Parâmetros da Requisição

| Parâmetro | Valores | Obrigatório | Descrição |
|-----------|---------|-------------|-----------|
| `response_type` | `code` | Sim | Determina que o valor esperado será um código de autorização |
| `client_id` | ID fornecido pela OLX | Sim | Identifica o cliente que está enviando a requisição |
| `redirect_uri` | URI cadastrada | Sim (se múltiplas URIs) | Determina para qual servidor a resposta será enviada |
| `scope` | Lista de permissões | Sim | Tipo de acesso à API solicitado |
| `state` | Qualquer valor | Não | Valor para validar a resposta |

### Exemplo de URL

```
https://auth.olx.com.br/oauth?client_id=1055d3e698d289f2af8663725127bd4b&redirect_uri=https://yourserver.com/token&response_type=code&scope=autoupload&state=/profile
```

---

## Permissões (Scopes)

O parâmetro `scope` é expressado como uma lista de valores separados por espaços (case sensitive).

> O servidor de autorização pode ignorar parcial ou totalmente as permissões solicitadas.

### Lista de Permissões

| Valor | Descrição |
|-------|-----------|
| `basic_user_info` | Permite acesso as informações básicas do usuário (nome completo e email) |
| `autoupload` | Permite acesso ao sistema de autouploads (envio de anúncios automáticos) |
| `autoservice` | Permite fazer alterações de configuração do usuário e recebimento de leads/webhooks |
| `chat` | Permite acesso a configuração de chat e recebimento de mensagens |

---

## 2. Resposta da Autorização

### Resposta de Sucesso

Se o usuário aprovar o acesso, a resposta conterá:

| Parâmetro | Descrição |
|-----------|-----------|
| `code` | Código de autorização (expira em 10 minutos) |
| `state` | Mesmo valor enviado pelo cliente (se presente) |

**Exemplo:**

```
https://yourserver.com/token?state=/profile&code=4gP7q7W91aoMsCeLvIaQm6bTrgtp7
```

### Códigos de Erro

Se o usuário não aprovar ou a requisição falhar:

| Erro | Descrição |
|------|-----------|
| `invalid_request` | Parâmetro obrigatório faltando ou inválido |
| `unauthorized_client` | Cliente não autorizado a requisitar código |
| `access_denied` | Usuário ou servidor negou a requisição |
| `unsupported_response_type` | Método não suportado |
| `invalid_scope` | Permissão solicitada inválida |
| `temporarily_unavailable` | Servidor indisponível (manutenção) |
| `server_error` | Erro inesperado no servidor |

**Exemplo de erro:**

```
https://yourserver.com/token?error=access_denied&state=/profile
```

---

## 3. Troca do Código por Access Token

### URL do Token

```
POST https://auth.olx.com.br/oauth/token
```

### Parâmetros

| Parâmetro | Descrição |
|-----------|-----------|
| `code` | Código de autorização recebido |
| `client_id` | ID fornecido pela OLX |
| `client_secret` | Chave de segurança |
| `redirect_uri` | URI usada na autorização |
| `grant_type` | Valor: `authorization_code` |

### Exemplo de Requisição

```
POST /oauth/token HTTP/1.1
Host: auth.olx.com.br
Content-Type: application/x-www-form-urlencoded

code=4/P7q7W91aoMsCeLvIaQm6bTrgtp7&client_id=1055d3e698d289f2af8663725127bd4b&client_secret={sua_chave_de_segurança}&redirect_uri=https://yourserver.com/token&grant_type=authorization_code
```

### Resposta de Sucesso

```json
{
    "access_token": "1/fFAGRNJru1FTz70BzhT3Zg",
    "token_type": "Bearer"
}
```

### Erros de Token

| Erro | Descrição |
|------|-----------|
| `invalid_request` | Parâmetro obrigatório faltando |
| `invalid_client` | Falha na autorização do cliente |
| `invalid_grant` | Código expirado, inválido ou revogado |
| `unauthorized_client` | Cliente não autorizado para este grant_type |
| `unsupported_grant_type` | Tipo de autorização não suportado |
| `invalid_scope` | Permissão solicitada inválida |

---

## 4. Acesso à API

### Headers Necessários

```
POST /oauth_api/{recurso} HTTPS/1.1 
Host: apps.olx.com.br
Content-Type: application/json;charset=UTF-8
```

### Exemplo de Requisição

```bash
curl -X POST https://apps.olx.com.br/oauth_api/basic_user_info \
  --data '{"access_token":"387266f574068c83f74942fe255e82261708f960"}' \
  -H 'User-Agent: Mozilla/5.0'
```

---

## Recursos Disponíveis

### basic_user_info

Retorna informações básicas do usuário.

**Requisição:**

```json
{
  "access_token": "1/fFAGRNJru1FTz70BzhT3Zg"
}
```

**Resposta:**

```json
{
  "user_name": "José da Silva",
  "user_email": "jose.silva@sample.com"
}
```

### autoupload

Sistema de envio de anúncios de forma automática.

> Para mais informações, consultar o manual de Autoupload.

---

## Diferenças OLX vs Mercado Livre

| Aspecto | OLX | Mercado Livre |
|--------|-----|---------------|
| **URL Auth** | `auth.olx.com.br/oauth` | `auth.mercadolivre.com.br/authorization` |
| **URL Token** | `auth.olx.com.br/oauth/token` | `api.mercadolivre.com/oauth/token` |
| **URL API** | `apps.olx.com.br/oauth_api/` | `api.mercadolibre.com/` |
| **client_id** | Fornecido via email | Obtido no painel Dev |
| **client_secret** | Fornecido via email | Gerado no painel Dev |
| **Scopes** | `basic_user_info`, `autoupload`, `autoservice`, `chat` | `offline_access`, `read`, `write` |
| **Expira code** | 10 minutos | Não especificado |
| **Token refresh** | Não mencionado | Sim, 6 meses |
| **PKCE** | Não suportado | Suportado |

---

## Exemplo Completo em Python

```python
from fastapi import FastAPI
from fastapi.responses import RedirectResponse
import httpx

app = FastAPI()

CLIENT_ID = "563247ed31d2044ee725dedcf5b0076ac14a3caf"
CLIENT_SECRET = "e90f41c9ba21794c14305b5849daf03c"
REDIRECT_URI = "http://127.0.0.1:8000/oauth"
AUTH_HOST = "auth.olx.com.br"

@app.get("/")
async def home():
    url = f"https://{AUTH_HOST}/oauth?client_id={CLIENT_ID}&response_type=code&scope=basic_user_info&redirect_uri={REDIRECT_URI}&state=test"
    return RedirectResponse(url)

@app.get("/oauth")
async def oauth(code: str):
    async with httpx.AsyncClient() as client:
        payload = {
            "code": code,
            "client_id": CLIENT_ID,
            "client_secret": CLIENT_SECRET,
            "redirect_uri": REDIRECT_URI,
            "grant_type": "authorization_code",
        }
        headers = {"Content-Type": "application/x-www-form-urlencoded"}
        
        response = await client.post(
            f"https://{AUTH_HOST}/oauth/token", 
            data=payload, 
            headers=headers
        )
        data = response.json()
    
    return {"access_token": data["access_token"]}
```

---

## Referências

- [RFC6749] - The OAuth 2.0 Authorization Framework
- [Google OAuth 2.0 for Web Server Applications](https://developers.google.com/accounts/docs/OAuth2WebServer?hl=pt-BR)