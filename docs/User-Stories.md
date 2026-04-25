# User Stories

> **Nota:** Companies (clientes) são criadas exclusivamente pelo administrador via API. Não existe endpoint público de registro.

## Administrador

### AS-001: Listar Companies
**Como** administrador do sistema
**Eu quero** visualizar todas as empresas cadastradas
**Para** gerenciar os clientes da plataforma

**Endpoints:**
- `GET /api/admin/companies` - Listar todas (paginado)
- `GET /api/admin/companies/{id}` - Detalhes

---

### AS-002: Criar Company
**Como** administrador do sistema
**Eu quero** cadastrar uma nova empresa
**Para** permitir que clientes utilizem a plataforma

**Endpoints:**
- `POST /api/admin/companies` - Criar nova company

**Validações:**
- name: obrigatório, max:255
- email: obrigatório, email único

---

### AS-003: Atualizar Company
**Como** administrador do sistema
**Eu quero** atualizar os dados de uma empresa
**Para** corrigir informações incorretas

**Endpoints:**
- `PATCH /api/admin/companies/{id}` - Atualizar dados

---

### AS-004: Resetar Credenciais
**Como** administrador do sistema
**Eu quero** resetar a chave de API de uma empresa
**Para** forçar a regeneração de credenciais de acesso

**Endpoints:**
- `POST /api/admin/companies/{id}/reset-token` - Regenerar api_token

---

### AS-005: Bloquear/Desbloquear Acesso
**Como** administrador do sistema
**Eu quero** bloquear ou desbloquear o acesso de uma empresa
**Para** suspender temporariamente o acesso de clientes inadimplentes ou infratores

**Endpoints:**
- `PATCH /api/admin/companies/{id}/block` - Bloquear acesso (is_active = false)
- `PATCH /api/admin/companies/{id}/unblock` - Desbloquear acesso (is_active = true)

---

### AS-006: Deletar Company
**Como** administrador do sistema
**Eu quero** excluir uma empresa do sistema
**Para** remover clientes que solicitarem cancelamento

**Endpoints:**
- `DELETE /api/admin/companies/{id}` - Deletar company (soft delete opcional)

---

## Usuário (Company)

### US-001: Gerenciar Integrações
**Como** usuário logado
**Eu quero** ativar ou desativar minhas integrações
**Para** controlar quais marketplaces estão ativos para meus anúncios

**Endpoints:**
- `GET /api/integrations` - Listar minhas integrações
- `POST /api/integrations` - Criar nova integração
- `GET /api/integrations/{id}` - Ver detalhes
- `PATCH /api/integrations/{id}` - Ativar/Desativar integração
- `DELETE /api/integrations/{id}` - Remover integração

---

### US-002: Gerenciar Meus Dados
**Como** usuário logado
**Eu quero** visualizar e atualizar meus dados cadastrais
**Para** manter minhas informações atualizadas

**Endpoints:**
- `GET /api/companies/me` - Ver meus dados
- `PATCH /api/companies/me` - Atualizar meus dados

---

### US-003: Listar Meus Veículos
**Como** usuário logado
**Eu quero** listar todos os meus veículos
**Para** gerenciar meus anúncios

**Endpoints:**
- `GET /api/vehicles` - Listar veículos
- `POST /api/vehicles` - Criar veículo
- `GET /api/vehicles/{id}` - Ver veículo
- `PUT /api/vehicles/{id}` - Atualizar veículo
- `DELETE /api/vehicles/{id}` - Deletar veículo

---

### US-004: Publicar Veículo
**Como** usuário logado
**Eu quero** publicar um veículo em uma integração
**Para** anunciar meu veículo no marketplace

**Endpoints:**
- `POST /api/vehicles/{id}/publish` - Publicar veículo

---

### US-005: Autenticar
**Como** usuário do sistema
**Eu quero** fazer login para acessar a API
**Para** gerenciar minhas empresas e veículos

**Endpoints:**
- `POST /api/auth/token` - Login (email + password)

---

## Fluxo de Trabalho

### Admin Actions
```
1. Admin cria company → POST /api/admin/companies
2. Admin reseta token → POST /api/admin/companies/{id}/reset-token
3. Admin bloqueia → PATCH /api/admin/companies/{id}/block
4. Admin desbloqueia → PATCH /api/admin/companies/{id}/unblock
5. Admin deleta → DELETE /api/admin/companies/{id}
```

### User Actions
```
1. User faz login → POST /api/auth/token
2. User vê seus dados → GET /api/companies/me
3. User atualiza dados → PATCH /api/companies/me
4. User cria integração → POST /api/integrations
5. User ativa/desativa → PATCH /api/integrations/{id}
6. User lista veículos → GET /api/vehicles
7. User publica → POST /api/vehicles/{id}/publish
```
