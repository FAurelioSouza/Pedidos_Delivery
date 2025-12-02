# Sistema de Delivery Express

Sistema completo de delivery desenvolvido em **CodeIgniter 4** com **Bootstrap 5** e **MySQL**.

## Funcionalidades

### **Loja Pública**
- Catálogo de produtos por categoria
- Carrinho de compras com localStorage
- Finalização de pedidos com dados do cliente
- Interface responsiva e moderna

### **Painel Administrativo**
- Gestão completa de categorias e produtos
- Controle de pedidos com alteração de status
- Dashboard com estatísticas em tempo real
- Sistema de autenticação seguro

## Requisitos do Sistema

### **Obrigatório:**
- **XAMPP** (Apache + MySQL + PHP 8.1+)
- **Navegador** moderno (Chrome, Firefox, Edge)

### **Extensões PHP necessárias:**
- `intl` (Internacionalização)
- `mbstring` (Manipulação de strings)
- `mysqlnd` (Driver MySQL)
- `json` (Manipulação JSON)

## Instalação Rápida

### **1. Preparar Ambiente**
```bash
# Baixar e instalar XAMPP
# Iniciar Apache e MySQL no painel do XAMPP
```

### **2. Configurar Banco de Dados**
1. Acesse `http://localhost/phpmyadmin`
2. Clique em **"SQL"** no topo
3. Cole todo o conteúdo do arquivo `database_setup.sql`
4. Clique em **"Executar"**

### **3. Configurar Projeto**
1. Coloque este projeto na pasta `htdocs` do XAMPP
2. Certifique-se que as configurações do banco estão corretas em:
   - `app/Config/Database.php`

### **4. Iniciar Servidor**
```bash
# Abra o terminal na pasta do projeto
cd c:\xampp\htdocs\Pedidos_Delivery

# Inicie o servidor de desenvolvimento
php spark serve
```

## Acessos do Sistema

### **Loja Pública:**
```
http://localhost:8080
```

### **Painel Admin:**
```
http://localhost:8080/admin/login
Usuário: admin
Senha: admin123
```

## Estrutura do Projeto

```
Pedidos_Delivery/
├── app/
│   ├── Controllers/          # Controladores MVC
│   ├── Models/              # Modelos de dados
│   ├── Views/               # Templates HTML
│   └── Config/              # Configurações
├── public/                  # Arquivos públicos
├── database_setup.sql       # Script de instalação do banco
├── reset_admin_password.sql # Script para resetar senha admin
└── README.md               # Este arquivo
```

## Tecnologias Utilizadas

- **Backend:** CodeIgniter 4.5.3
- **Frontend:** Bootstrap 5.3.0 + Bootstrap Icons
- **Banco de Dados:** MySQL 8.0+
- **JavaScript:** Vanilla JS (localStorage para carrinho)
- **CSS:** Bootstrap + CSS customizado
