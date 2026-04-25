# Autenticação OAuth 2.0

Última atualização em 24/11/2025

---

## Conceitos Fundamentais

### Autenticação

O processo de autenticação é utilizado para verificar a identidade de uma pessoa em função de um ou vários fatores, garantindo que os dados de quem os enviou sejam corretos.

No Mercado Livre, utilizamos o método baseado em senhas.

### Autorização

A autorização é o processo por meio do qual permitimos acessar recursos privados. Nesse processo deverá ser definido que recursos e operações podem ser realizados ("só leitura" ou "leitura e escrita").

---

## Protocolo OAuth 2.0

A autorização é obtida por meio do Protocolo OAuth 2.0, um dos mais utilizados em plataformas abertas (Twitter, Facebook, etc.) e método seguro para trabalhar com recursos privados.

### Benefícios

| Benefício | Descrição |
|-----------|-----------|
| **Confidencialidade** | O usuário nunca deverá revelar sua senha |
| **Integridade** | Apenas poderão ver dados privados os aplicativos que tiverem permissão para fazê-lo |
| **Disponibilidade** | Os dados sempre serão disponibilizados no momento em que forem necessários |

O protocolo de operação é chamado de **Grant Types**, e o utilizado é o **The Authorisation Code Grant Type (Server Side)**.

---

## Fluxo Server Side

O fluxo Server side é o mais adequado para os aplicativos que executam código do lado do server. Por exemplo, aplicativos desenvolvidos em linguagens como Java, Grails, Go, etc.

### Resumo do Processo

1. Redireciona o aplicativo para Mercado Livre
2. Não se preocupe com a autenticação dos usuários no Mercado Livre, nossa plataforma tomará conta disso!
3. Página de autorização
4. POST para alterar o código de autorização por um access token
5. O API do Mercado Livre altera o código de autorização por um token
6. Já pode utilizar o access token para realizar chamadas ao nosso API e acessar os dados privados do usuário

---

## Passo a Passo

### 1. Realizando Autorização

#### 1.1. Conecte-se com seu usuário de Mercado Livre

> **Notas:**
>
> - Você pode usar um usuário de teste
> - Lembre que o usuário que inicie sessão deve ser administrador, para que o access token obtido tenha as permissões suficientes para realizar as consultas
> - Se o usuário for operador/colaborador, o grant será inválido e vai receber o erro `invalid_operator_user_id`
>
> Os eventos a seguir podem invalidar um access token antes do tempo de expiração:
>
> - Alteração da senha pelo usuário
> - Atualização do Client Secret por um aplicativo
> - Revogação de permissões para seu aplicativo pelo usuário
> - Se não utilizar a aplicação com alguma chamada em `https://api.mercadolibre.com/` durante 4 meses

> **IMPORTANTE:** A `redirect_uri` deve corresponder exatamente ao que está registrado nas configurações do seu aplicativo para evitar erros de acesso; a url não pode conter informações variáveis.

#### 1.2. URL de Autorização

Cole o seguinte URL na janela de seu navegador para obter a autorização:

```
https://auth.mercadolivre.com.br/authorization?response_type=code&client_id=$APP_ID&redirect_uri=$YOUR_URL&code_challenge=$CODE_CHALLENGE&code_challenge_method=$CODE_METHOD
```

| Parâmetro | Descrição |
|-----------|-----------|
| `response_type` | Enviando o valor "code" será obtido um access token que permitirá ao aplicativo interagir com Mercado Livre |
| `redirect_uri` | Deve ser exatamente igual ao que você configurou e não pode ter informações variáveis |
| `client_id` | Uma vez criado o aplicativo, será identificado como APP ID |
| `state` | Para aumentar a segurança, recomendamos que você inclua o parâmetro de estado na URL de autorização para garantir que a resposta pertença a uma solicitação iniciada por seu aplicativo |

#### Parâmetro State

Para aumentar a segurança, recomenda-se incluir o parâmetro `state` na URL de autorização.

Caso não tenha um identificador aleatório seguro, você pode criá-lo usando `SecureRandom` e deve ser exclusivo para cada tentativa de chamada.

**Exemplo de URL com state:**

```
https://auth.mercadolivre.com.br/authorization?response_type=code&client_id=1620218256833906&redirect_uri=https://localhost.com/redirect&state=$12345
```

> Um uso adequado para o parâmetro `state` é enviar um estado que você precisará saber quando a URL definida no `redirect_uri` é chamada. Lembre-se que o `redirect_uri` deve ser uma URL estática então se você está pensando em enviar parâmetros nesta URL use o parâmetro `state` para enviar esta informação, caso contrário a requisição irá falhar pois o `redirect_uri` não corresponde exatamente ao configurado em sua aplicação.

#### Parâmetros PKCE (Proof Key for Code Exchange)

Os parâmetros a seguir são **opcionais** e só se aplicam se o aplicativo tiver o fluxo de PKCE habilitado. Ao ser ativada esta opção, o envio do campo se torna **obrigatório**.

| Parâmetro | Descrição |
|-----------|-----------|
| `code_challenge` | Código de verificação gerado a partir de `code_verifier` e cifrado com `code_challenge_method` |
| `code_challenge_method` | Método usado para gerar o code challenge |

Valores suportados para `code_challenge_method`:

- `S256` - Especifica que o `code_challenge` znajdu-se usando o algoritmo de ciframento SHA-256
- `plain` - O mesmo `code_verifier` é enviado como `code_challenge`. Por razões de segurança, **não é recomendado** usar este método

> **IMPORTANTE:** O `redirect_uri` tem que corresponder exatamente ao inserido quando o aplicativo foi criado para evitar o erro:
> `Descrição: your client callback has to match with the redirect_uri param.`

#### 1.3. Autorização do Usuário

Como último passo do usuário, ele será redirecionado para a tela seguinte, onde lhe será requerido que autorize o aplicativo à sua conta.

Conferindo a URL, pode-se observar que o parâmetro CODE foi adicionado:

```
https://YOUR_REDIRECT_URI?code=$SERVER_GENERATED_AUTHORIZATION_CODE&state=$RANDOM_ID
```

**Exemplo:**

```
https://localhost.com/redirect?code=TG-61828b7fffcc9a001b4bc890-314029626&state=ABC1234
```

Este CODE será utilizado para gerar um access token.

---

### 2. Trocando o Code por um Token

Para que o código de autorização seja trocado por um access token, você deve realizar um POST enviando os parâmetros por BODY:

```bash
curl -X POST \
  -H 'accept: application/json' \
  -H 'content-type: application/x-www-form-urlencoded' \
  'https://api.mercadolibre.com/oauth/token' \
  -d 'grant_type=authorization_code' \
  -d 'client_id=$APP_ID' \
  -d 'client_secret=$SECRET_KEY' \
  -d 'code=$SERVER_GENERATED_AUTHORIZATION_CODE' \
  -d 'redirect_uri=$REDIRECT_URI' \
  -d 'code_verifier=$CODE_VERIFIER'
```

| Parâmetro | Descrição |
|-----------|-----------|
| `grant_type` | `authorization_code` indica que a operação desejada é mudar o "code" por um access token |
| `client_id` | É o APP ID do aplicativo que foi criado |
| `client_secret` | É a Secret Key que foi gerada ao criar o aplicativo |
| `code` | O código de autorização obtido no passo anterior |
| `redirect_uri` | O redirect URI configurado para seu aplicativo, não pode conter informações variáveis |
| `code_verifier` | (Opcional) Sequência de caracteres aleatória com a qual o `code_challenge` foi gerado |

**Resposta:**

```json
{
    "access_token": "APP_USR-123456-090515-8cc4448aac10d5105474e1351-1234567",
    "token_type": "bearer",
    "expires_in": 21600,
    "scope": "offline_access read write",
    "user_id": 1234567,
    "refresh_token": "TG-5b9032b4e23464aed1f959f-1234567"
}
```

> Pronto! Você já pode usar o access token para fazer chamadas a nossa API e acessar os recursos privados do usuário.

---

### 3. Refresh Token

Considere que o access token gerado expirará após **6 horas**, desde solicitado. Por isso, para garantir que possa trabalhar por um tempo prolongado e não seja necessário solicitar constantemente ao usuário que volte a se logar para gerar um token novo, oferecemos a solução de trabalhar com um refresh token.

> Lembre-se de que o `refresh_token` é de utilização única e que será devolvido um novo refresh_token em cada processo de atualização executado.

Cada vez que fizer a chamada que muda o code por um access token, também terá o dado de um `refresh_token`, que deverá guardar para trocá-lo por um access token quando expirado.

**Chamada pararenewar o access token:**

```bash
curl -X POST \
  -H 'accept: application/json' \
  -H 'content-type: application/x-www-form-urlencoded' \
  'https://api.mercadolibre.com/oauth/token' \
  -d 'grant_type=refresh_token' \
  -d 'client_id=$APP_ID' \
  -d 'client_secret=$SECRET_KEY' \
  -d 'refresh_token=$REFRESH_TOKEN'
```

| Parâmetro | Descrição |
|-----------|-----------|
| `grant_type` | `refresh_token` indica que a operação desejada é atualizar um token |
| `refresh_token` | O refresh token do passo de aprovação guardado previamente |
| `client_id` | É o APP ID do aplicativo que foi criado |
| `client_secret` | É o APP ID do aplicativo que foi criado |

**Resposta:**

```json
{
    "access_token": "APP_USR-5387223166827464-090515-b0ad156bce700509ef81b273466faa15-8035443",
    "token_type": "bearer",
    "expires_in": 21600,
    "scope": "offline_access read write",
    "user_id": 8035443,
    "refresh_token": "TG-5b9032b4e4b0714aed1f959f-8035443"
}
```

> **Notas:**
>
> - Permitimos usar apenas o último REFRESH_TOKEN gerado para fazer o intercâmbio
> - O REFRESH_TOKEN só pode ser usado uma vez e somente pelo `client_id` ao qual está associado, depois de ser usado ele se tornará inválido
> - Para otimizar os processos de seu desenvolvimento, sugerimos que renove seu access token somente quando perder validade

---

## Referência de Códigos de Erro

| Código | Descrição |
|--------|-----------|
| `invalid_client` | O `client_id` e/ou `client_secret` do seu aplicativo fornecido é inválido |
| `invalid_grant` | Pode ser porque o authorization_code ou refresh_token são inválidos, expiraram ou foram revogados, foram enviados em um fluxo incorreto, pertencem a outro cliente ou o `redirect_uri` usado no fluxo de autorização não corresponde ao que tem configurado seu aplicativo, ou o usuário (vendedor) possui a pendencia de incluir dados e/ou documentos |
| `invalid_scope` | O alcance solicitado é inválido, desconhecido ou foi criado no formato errado. Os valores permitidos para o parâmetro alcance são: `"offline_access"`, `"write"` e `"read"` |
| `invalid_request` | A solicitação não inclui um parâmetro obrigatório, inclui um parâmetro ou valor de parâmetro não suportado, tem algum valor dobrado ou está mal formado |
| `unsupported_grant_type` | Os valores permitidos para `grant_type` são `"authorization_code"` ou `"refresh_token"` |
| `forbidden` (403) | A chamada não autoriza o acesso, possivelmente está sendo usado o token de outro usuário, ou o IP está bloqueado ou faltam scopes. Para o caso de grant o usuário não tem acesso à URL de Mercado Livre de seu país (.ar, .br, .mx, etc) e deve verificar que sua conexão ou navegador funcione corretamente para os domínios do MELI |
| `local_rate_limited` (429) | Por excessivas requisições, são bloqueadas temporariamente as chamadas. Volte a tentar em alguns segundos |
| `unauthorized_client` | A aplicação não tem grant com o usuário ou as permissões (scopes) que tem o aplicativo com esse usuário não permitem criar um token |
| `unauthorized_application` | A aplicação está bloqueada, e por isso não poderá operar até resolver o problema |

---

## Erro Invalid Grant

Durante o fluxo obter o refresh token ou authorization code, é possível obter o erro `invalid_grant` com a mensagem:

> "Error validating grant. Your authorization code or refresh token may be expired or it was already used"

```json
{
  "error_description": "Error validating grant. Your authorization code or refresh token may be expired or it was already used",
  "error": "invalid_grant",
  "status": 400,
  "cause": []
}
```

Essa mensagem indica que o `authorization_code` ou `refresh_token` não existem, ou foram excluídos.

### Possíveis Motivos

| Motivo | Descrição |
|-------|-----------|
| **Tempo de Expiração** | Passado o tempo de duração do refresh_token (6 meses), vai expirar automaticamente e será necessário fazer de novo o fluxo para obter um novo refresh_token |
| **Revogação da autorização** | Ao revogar a autorização entre a conta do seller e seu aplicativo (seja por parte do integrador ou do vendedor), os access_token e refresh_token serão invalidados. É possível verificar os usuários que não tem grant com sua aplicação desde a opção "Administrar Permissões" (no painel Meus Aplicativos), ou utilizando a chamada para acessar aos usuários que outorgaram permissões ao seu aplicativo |
| **Revogação interna** | Existem alguns fluxos internos que causam a exclusão das credenciais dos usuários, impedindo que os integradores possam continuar trabalhando em nome dos vendedores; nesses casos, é necessário completar de novo o fluxo de autorização/autenticação. Esses fluxos são disparados principalmente por exclusão das seções dos usuários. Os motivos são vários, mas os mais comuns são alteração de senha, desvinculação de dispositivos ou fraude |

> **IMPORTANTE:** Considere que para esse último fluxo, apenas detalhamos alguns exemplos, não todos os casos disponíveis.