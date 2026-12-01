# 🐱‍🍳 FalaChef — Catálogo de Receitas e Chefs

![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-InnoDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Figma](https://img.shields.io/badge/Figma-Design-F24E1E?style=for-the-badge&logo=figma&logoColor=white)

> Plataforma web desenvolvida como projeto acadêmico (TCC / Trabalho Final de Semestre) para centralizar, organizar e compartilhar receitas e perfis de chefs renomados em um ambiente intuitivo, seguro e responsivo.

---

## 📋 Índice

- [Sobre o Projeto](#-sobre-o-projeto)
- [Funcionalidades](#-funcionalidades)
- [Identidade Visual](#-identidade-visual)
- [Tecnologias Utilizadas](#-tecnologias-utilizadas)
- [Estrutura do Projeto](#-estrutura-do-projeto)
- [Banco de Dados](#-banco-de-dados)
- [Como Executar Localmente](#-como-executar-localmente)
- [Acesso Padrão (Demonstração)](#-acesso-padrão-demonstração)
- [Equipe de Desenvolvimento](#-equipe-de-desenvolvimento)

---

## 🎯 Sobre o Projeto

A ausência de uma plataforma centralizada dificulta a consulta, organização e atualização de receitas e informações de profissionais da gastronomia. O **FalaChef** resolve esse problema reunindo, em uma única aplicação web:

- Catálogo completo de **chefs** com biografia, país de origem e foto;
- Biblioteca de **receitas** com descrição, ingredientes, modo de preparo passo a passo e imagens;
- Sistema de **busca dinâmica** por título, ingrediente, chef ou categoria;
- Painéis administrativos para **cadastrar, editar e excluir** tanto chefs quanto receitas diretamente pelo navegador.

---

## ✨ Funcionalidades

- **Autenticação e Segurança:**
  - Tela unificada de **Login** e **Cadastro de Usuários** (`login.php`);
  - Controle de sessão no servidor (`includes/auth.php`) protegendo todas as rotas internas;
  - Senhas armazenadas com criptografia forte (`password_hash` / `bcrypt`);
  - Consultas SQL protegidas contra SQL Injection via **PDO Prepared Statements**.
- **Página Inicial (`home.php`):**
  - Banner de destaque com acesso rápido ao gerenciamento de chefs;
  - Seção **Receita da Semana** com player incorporado do YouTube.
- **Catálogo e Detalhes de Receitas (`receitas.php` e `receita.php`):**
  - Listagem em cards com busca por nome da receita;
  - Página dedicada de visualização completa com ingredientes em lista, modo de preparo numerado e foto do prato.
- **Catálogo de Chefs (`chefs.php`):**
  - Listagem dos chefs cadastrados com filtro por nome e atalho para suas receitas.
- **Busca Avançada (`buscar.php`):**
  - Pesquisa por palavra-chave (receita, ingrediente ou chef) e navegação por 8 categorias visuais (*Chefs*, *Ingredientes*, *Em alta*, *Sobremesas*, *Salgados*, *Rápido*, *Premiados* e *Postados recentemente*).
- **CRUD Completo de Receitas e Chefs (`postar-receita.php` e `gerenciar-chef.php`):**
  - Cadastro, edição e exclusão com confirmação;
  - Upload validado de imagens (`JPG`, `PNG` ou `WEBP` de até `2 MB`) com pré-visualização instantânea.
- **Área do Usuário e Páginas Institucionais:**
  - Perfil do usuário (`perfil.php`), Central de Ajuda (`ajuda.php`), Sobre Nós (`sobre.php`) e Política do App (`politica.php`).

---

## 🎨 Identidade Visual

Inspirada na estética artesanal e acolhedora da confeitaria caseira, combinando tipografia cursiva com o mascote do gatinho chef:

| Cor | Hexadecimal | Aplicação |
| :--- | :--- | :--- |
| **Creme** | `#FDFBF2` / `#F2EBDC` | Fundo principal das telas |
| **Vinho** | `#8B262B` / `#731921` | Logotipo, títulos, bordas e destaques |
| **Azul Ardósia** | `#435061` / `#B3C0D1` | Botões secundários e faixas decorativas |

---

## 🛠 Tecnologias Utilizadas

- **Front-end:** HTML5, CSS3 (Grid, Flexbox e design responsivo) e JavaScript (pré-visualização de uploads).
- **Back-end:** PHP 8+ (Sessões, PDO, validação de arquivos e arquitetura modular).
- **Banco de Dados:** MySQL / MariaDB (`utf8mb4`, engine `InnoDB`).
- **Prototipação:** Figma.

---

## 📂 Estrutura do Projeto

```text
FalaChef/
├── css/
│   └── style.css             # Folha de estilos unificada e responsiva
├── fonts/
│   └── jsMath-cmti10/        # Fontes tipográficas do projeto
├── IMG/                      # Fotos dos chefs, pratos, avatar e uploads
├── includes/
│   ├── auth.php              # Autenticação, cadastro e proteção de sessão
│   ├── funcoes.php           # Operações CRUD (chefs, receitas, busca e upload)
│   └── header.php            # Cabeçalho e menu de navegação unificado
├── ajuda.php                 # Central de ajuda (FAQ)
├── bd.sql                    # Script de criação e povoamento do banco MySQL
├── buscar.php                # Pesquisa por texto e filtro por categorias
├── chefs.php                 # Listagem de chefs cadastrados
├── conexao.php               # Configuração de conexão PDO com o MySQL
├── gerenciar-chef.php        # Cadastro, edição e exclusão de chefs
├── home.php                  # Página inicial (Banner e Receita da Semana)
├── login.php                 # Tela de login e cadastro de usuários
├── perfil.php                # Menu da conta e logout
├── politica.php              # Política de uso e privacidade do app
├── postar-receita.php        # Cadastro, edição e exclusão de receitas
├── receita.php               # Visualização detalhada da receita
├── receitas.php              # Catálogo principal ("Escolha sua Receita")
└── sobre.php                 # Informações institucionais do projeto
```

---

## 🗄 Banco de Dados

O banco `falachef` é composto por **4 tabelas relacionais**:

1. **`usuarios`**: `id`, `usuario`, `email`, `senha` (hash `bcrypt`), `criado_em`.
2. **`chefs`**: `id`, `nome`, `primeiro_nome`, `sobrenome`, `genero`, `pais`, `descricao`, `imagem`, `criado_em`.
3. **`categorias`**: `id`, `nome` (*Em alta*, *Sobremesas*, *Salgados*, *Rapido*, *Premiados*, *Postados recentemente*, *Ingredientes*).
4. **`receitas`**: `id`, `titulo`, `chef_id` (FK), `categoria_id` (FK), `usuario_id` (FK), `descricao`, `ingredientes`, `modo_preparo`, `imagem`, `criado_em`.

---

## 🚀 Como Executar Localmente

### Pré-requisitos
- Servidor local com **PHP 8.0+** e **MySQL / MariaDB** (ex.: [XAMPP](https://www.apachefriends.org/), WAMP ou Laragon).

### Passo a passo

1. **Clone este repositório** dentro da pasta pública do seu servidor (ex.: `htdocs`):
   ```bash
   git clone https://github.com/seu-usuario/falachef.git
   ```

2. **Crie e importe o banco de dados:**
   - Inicie os serviços **Apache** e **MySQL** no painel do XAMPP.
   - Acesse `http://localhost/phpmyadmin`.
   - Clique na aba **Importar**, selecione o arquivo `bd.sql` localizado na raiz do projeto e clique em **Executar**.

3. **Verifique a conexão com o banco (`conexao.php`):**
   - Ajuste `DB_USER` e `DB_PASS` caso o seu MySQL utilize credenciais diferentes do padrão local:
   ```php
   define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
   define('DB_PORT', getenv('DB_PORT') ?: '3306');
   define('DB_NAME', getenv('DB_NAME') ?: 'falachef');
   define('DB_USER', getenv('DB_USER') ?: 'root');
   define('DB_PASS', getenv('DB_PASS') ?: '');
   ```

4. **Acesse no navegador:**
   ```text
   http://localhost/FalaChef/login.php
   ```

---

## 🔑 Acesso Padrão (Demonstração)

Para testar imediatamente sem precisar criar uma nova conta:

- **Usuário:** `chef`
- **Senha:** `123`

*(Você também pode clicar em **cadastrar** na própria tela de login para criar um novo usuário.)*

---

## 👥 Equipe de Desenvolvimento

Projeto desenvolvido em equipe por:

- **Isabela**
- **Lara**
- **Luigi**
- **Mariana**
- **Nicolly**

---

<p align="center">
  Feito com 🐱 e dedicação — <strong>FalaChef</strong>
</p>
