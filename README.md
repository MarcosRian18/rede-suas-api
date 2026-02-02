# 🏛️ Rede SUAS - API Back-End

API RESTful desenvolvida em Laravel para o sistema Rede SUAS do Ministério do Desenvolvimento e Assistência Social, Familia e Combate à Fome.

## 📋 Sobre o Projeto

Este projeto foi desenvolvido como parte do teste prático para vaga no MDS. A API fornece endpoints para autenticação, registro de usuários e listagem, seguindo as melhores práticas de desenvolvimento Laravel.

---

## 🏗️ Arquitetura

O projeto segue uma arquitetura em camadas para garantir código limpo, testável e manutenível:

```
app/
├── Http/
│   ├── Controllers/        # Controladores da API
│   │   ├── AuthController.php
│   │   └── UserController.php
│   ├── Requests/           # Form Requests (validações)
│   │   ├── LoginRequest.php
│   │   └── RegisterRequest.php
│   └── Middleware/         # Middlewares customizados
│       └── AuthSimulate.php
├── Services/               # Camada de lógica de negócio
│   ├── AuthService.php
│   └── UserService.php
└── Repositories/           # Camada de acesso a dados (mockado)
    └── UserRepository.php
```

### Camadas:

- **Controllers**: Recebem requisições HTTP e retornam respostas JSON
- **Form Requests**: Validam dados de entrada com mensagens customizadas
- **Services**: Contêm lógica de negócio da aplicação
- **Repositories**: Gerenciam dados mockados (em produção seria banco real)
- **Middleware**: Processamento de requisições (autenticação simulada)

---

## 🚀 Tecnologias

- **Laravel 12.x**
- **PHP 8.2+**
- **Composer**

---

## 📦 Instalação

### Pré-requisitos

- PHP 8.2 ou superior
- Composer
- Git

### Passo a passo

**1. Clone o repositório**
```bash
git clone <url-do-repositorio>
cd rede-suas-api
```

**2. Instale as dependências**
```bash
composer install
```

**3. Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Inicie o servidor**
```bash
php artisan serve
```

A API estará disponível em: `http://localhost:8000`

---

## 📡 Endpoints

### Base URL
```
http://localhost:8000/api/v1
```

### 1. Acessar (Login)

**Endpoint:** `POST /acessar`

**Body (form-data):**
```
email: admin@mds.gov.br
password: senha123
```

**Resposta de Sucesso (200):**
```json
{
    "success": true,
    "message": "Login realizado com sucesso!",
    "data": {
        "email": "admin@mds.gov.br",
        "authenticated_at": "2026-02-01 10:30:00"
    }
}
```

**Resposta de Erro (401):**
```json
{
    "success": false,
    "message": "E-mail ou senha inválidos.",
    "data": null
}
```

---

### 2. Registrar

**Endpoint:** `POST /registrar`

**Body (form-data):**
```
email: novo.usuario@mds.gov.br
dt_nascimento: 1995-03-15
password: minhasenha
```

**Validações:**
- E-mail deve ser válido e único
- Data de nascimento no formato `YYYY-MM-DD`
- Usuário deve ter 18 anos ou mais
- Senha mínimo 6 caracteres

**Resposta de Sucesso (201):**
```json
{
    "success": true,
    "message": "Usuário registrado com sucesso!",
    "data": {
        "id": 4,
        "email": "novo.usuario@mds.gov.br",
        "dt_nascimento": "1995-03-15",
        "created_at": "2026-02-01 10:35:00"
    }
}
```

**Resposta de Erro (400):**
```json
{
    "success": false,
    "message": "Este e-mail já está cadastrado no sistema.",
    "data": null
}
```

---

### 3. Listagem de Usuários

**Endpoint:** `GET /listagem-usuarios`

**Headers Obrigatórios:**
```
X-User-Email: admin@mds.gov.br
```

**Resposta de Sucesso (200):**
```json
{
    "success": true,
    "message": "Usuários recuperados com sucesso.",
    "data": {
        "total": 3,
        "usuarios": [
            {
                "id": 1,
                "email": "admin@mds.gov.br",
                "dt_nascimento": "1990-05-15",
                "idade": 35,
                "created_at": "2024-01-15 10:30:00"
            }
        ]
    }
}
```

**Resposta Não Autorizado (401):**
```json
{
    "success": false,
    "message": "Não autorizado. Faça login primeiro.",
    "data": null
}
```

---

## 🔐 Autenticação Simulada

Este projeto utiliza autenticação simulada através do header `X-User-Email`.

### Como funciona:

1. Usuário faz login via `/acessar`
2. Front-end salva o e-mail retornado
3. Front-end envia o e-mail no header `X-User-Email` nas próximas requisições
4. Middleware valida a presença do header

---

## 🗃️ Dados Mockados

O sistema utiliza dados em memória para simular um banco de dados.

### Usuários pré-cadastrados:

| E-mail | Senha | Nascimento |
|--------|-------|------------|
| admin@mds.gov.br | senha123 | 1990-05-15 |
| usuario@suas.gov.br | senha123 | 1985-03-22 |
| coordenador@redesuas.gov.br | senha123 | 1988-11-08 |

### ⚠️ Observação sobre Persistência

Como os dados são mockados em memória, eles **não persistem** entre reinícios do servidor. Novos registros serão perdidos ao reiniciar o `php artisan serve`.

---

## 🧪 Testando a API

### Via cURL

**Login:**
```bash
curl -X POST http://localhost:8000/api/v1/acessar \
  -F "email=admin@mds.gov.br" \
  -F "password=senha123"
```

**Registro:**
```bash
curl -X POST http://localhost:8000/api/v1/registrar \
  -F "email=teste@mds.gov.br" \
  -F "dt_nascimento=1995-06-20" \
  -F "password=minhasenha"
```

**Listagem:**
```bash
curl -X GET http://localhost:8000/api/v1/listagem-usuarios \
  -H "X-User-Email: admin@mds.gov.br"
```

### Via Postman/Insomnia

1. Importe a collection disponível em `postman_collection.json` (se existir)
2. Configure a base URL: `http://localhost:8000/api/v1`
3. Execute as requisições

---

## 🎯 Boas Práticas Implementadas

✅ **Separação de Responsabilidades** (Controllers, Services, Repositories)  
✅ **Validação de Dados** via Form Requests  
✅ **Respostas Padronizadas** JSON  
✅ **Tratamento de Erros** consistente  
✅ **Middleware** para autenticação  

---

## 🔄 Integração com Front-End

O front-end deve:

1. Enviar dados via `FormData` ou JSON
2. Armazenar o e-mail retornado no login (localStorage/context)
3. Incluir header `X-User-Email` em requisições autenticadas
4. Tratar respostas pelo campo `success`
5. Exibir mensagens do campo `message`

### Exemplo de integração React:

```javascript
// Login
const response = await fetch('http://localhost:8000/api/v1/acessar', {
  method: 'POST',
  body: formData
});

const data = await response.json();
if (data.success) {
  localStorage.setItem('userEmail', data.data.email);
  // Redirecionar para painel
}

// Requisição autenticada
const email = localStorage.getItem('userEmail');
const response = await fetch('http://localhost:8000/api/v1/listagem-usuarios', {
  headers: {
    'X-User-Email': email
  }
});
```
---

## 🔧 Resolução de Problemas

### Erro: Class not found
```bash
composer dump-autoload
```

### Erro: CSRF
O arquivo `bootstrap/app.php` já está configurado com:
```php
$middleware->validateCsrfTokens(except: ['api/*']);
```

### Servidor não inicia
```bash
php artisan config:clear
php artisan cache:clear
php artisan serve
```

### Postman não conecta
Certifique-se que o servidor está rodando em `localhost:8000`

---

## 👨‍💻 Desenvolvedor

Desenvolvido para o Teste Prático MDS - Rede SUAS

---

## 📄 Licença

Este projeto foi desenvolvido para fins de teste técnico.

---

**Ministério do Desenvolvimento e Assistência Social, Família e Combate à Fome**  
**Secretaria Nacional de Assistência Social**  
**Coordenação-Geral da Rede SUAS**