# 📝 CRUD de Notícias com Markdown em PHP + MySQL

Este projeto é um **CRUD simples** feito em **PHP puro** com **MySQL**, permitindo cadastrar, listar, editar e excluir notícias usando **Markdown simplificado**.  
O parser suporta: **negrito**, **itálico**, **imagens**, **quebras de linha** e **parágrafos**.

---

## 🚀 Funcionalidades

- 📄 Listar notícias cadastradas
- ➕ Cadastrar novas notícias
- ✏️ Editar notícias existentes
- 🗑️ Excluir notícias
- 🔗 Visualizar notícia em **nova aba**
- Suporte a Markdown básico com:
  - Negrito (`**texto**`)
  - Itálico (`*texto*`)
  - Imagens (`![alt](url)`)
  - Quebra de linha e parágrafos

---

## 📂 Estrutura de Arquivos

```
projeto/
│── db.php          -> Conexão com o banco de dados
│── index.php       -> Lista e gerencia notícias (CRUD)
│── create.php      -> Formulário para criar nova notícia
│── edit.php        -> Formulário para editar notícia existente
│── view.php        -> Exibe a notícia renderizada em nova aba
│── README.md       -> Este arquivo
```

---

## 🛠️ Configuração do Banco de Dados

1. Crie o banco de dados:

```sql
CREATE DATABASE richtext;
USE richtext;
```

2. Crie a tabela de notícias:

```sql
CREATE TABLE textos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    conteudo TEXT NOT NULL
);
```

3. Configure a conexão em `db.php`:

```php
<?php
$host = "localhost";
$user = "root";      // seu usuário do MySQL
$pass = "";          // sua senha do MySQL
$db   = "richtext";  // nome do banco
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
```

---

## ▶️ Como Rodar o Projeto

1. Coloque os arquivos na pasta `htdocs` (XAMPP) ou em outro servidor PHP local.
2. Inicie o Apache e o MySQL.
3. Acesse no navegador:

```
http://localhost/projeto/index.php
```

4. Teste criar, editar, visualizar e excluir notícias.

---

## 💡 Melhorias Futuras

- Adicionar editor WYSIWYG ou `contenteditable` para ver o preview em tempo real.
- Melhorar parser para mais sintaxes Markdown (listas, links, cabeçalhos).

---

## 📜 Licença

Este projeto é livre para estudos, testes e modificações.
