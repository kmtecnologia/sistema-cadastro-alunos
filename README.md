# Sistema de Cadastro de Alunos

Sistema desenvolvido em **PHP puro** para realizar o cadastro, a listagem, a busca e o cálculo da média de alunos, utilizando **arrays separados** armazenados em **sessão**.

Este projeto foi criado para fins acadêmicos, com foco em praticar:

- formulários HTML
- manipulação de dados com PHP
- arrays paralelos
- estruturas de controle
- organização de arquivos
- navegação entre páginas

---

## 📌 Objetivo do sistema

O sistema permite cadastrar e manipular informações de até **10 alunos**, contendo os seguintes dados:

- **Nome do aluno**
- **Idade**
- **Curso**
- **Nota final**

Cada informação é armazenada em seu **próprio array**, conforme solicitado no enunciado da atividade.

---

## ⚙️ Tecnologias utilizadas

- **PHP**
- **HTML5**
- **CSS3**
- **Sessão (`$_SESSION`)** para manter os dados durante a navegação

> O projeto **não utiliza banco de dados** e **não utiliza frameworks**.

---

## 🧠 Como o sistema funciona

Como aplicações PHP em ambiente web recarregam os dados a cada requisição, os arrays são mantidos em **sessão** para que os alunos cadastrados continuem disponíveis durante o uso do sistema.

Os dados são organizados em **arrays paralelos**:

- `$_SESSION['nomes']`
- `$_SESSION['idades']`
- `$_SESSION['cursos']`
- `$_SESSION['notas']`

Todos os arrays usam o **mesmo índice** para representar um aluno.

### Exemplo lógico

```php
$_SESSION['nomes'][0] = "João";
$_SESSION['idades'][0] = 20;
$_SESSION['cursos'][0] = "ADS";
$_SESSION['notas'][0] = 8.50;
```

Nesse exemplo, o índice `0` representa um único aluno.

---

## ✅ Funcionalidades

### 1. Cadastrar aluno
Permite cadastrar um novo aluno com os campos:
- nome
- idade
- curso
- nota final

Regras aplicadas:
- todos os campos são obrigatórios
- idade deve ser inteira e maior que zero
- nota deve ser numérica e estar entre 0 e 10
- o sistema aceita no máximo **10 alunos**

### 2. Listar alunos
Exibe todos os alunos cadastrados em tabela, mostrando:
- nome
- idade
- curso
- nota final

### 3. Buscar aluno pelo nome
Permite pesquisar um aluno pelo nome.
Se encontrado, o sistema exibe todas as informações relacionadas ao aluno.

### 4. Calcular média da turma
Percorre todas as notas cadastradas e calcula a média da turma.

### 5. Sair
Finaliza a execução do sistema, limpa a sessão e reinicia os dados.

---

## 🗂️ Estrutura do projeto

```txt
sistema-cadastro-alunos/
│
├── index.php
├── menu.php
├── cadastrar.php
├── salvar_aluno.php
├── listar.php
├── buscar.php
├── resultado_busca.php
├── media_turma.php
├── sair.php
│
├── includes/
│   ├── inicializacao.php
│   ├── funcoes.php
│   ├── cabecalho.php
│   └── rodape.php
│
├── css/
│   └── style.css
│
└── README.md
```

---

## 📄 Descrição dos arquivos

### `index.php`
Redireciona o usuário para o menu principal.

### `menu.php`
Exibe as opções principais do sistema:
- cadastrar aluno
- listar alunos
- buscar aluno pelo nome
- calcular média da turma
- sair

### `cadastrar.php`
Mostra o formulário de cadastro do aluno.

### `salvar_aluno.php`
Recebe os dados enviados pelo formulário, valida as entradas e armazena as informações nos arrays da sessão.

### `listar.php`
Percorre os arrays e exibe todos os alunos cadastrados.

### `buscar.php`
Apresenta o formulário para busca de aluno pelo nome.

### `resultado_busca.php`
Processa a pesquisa e exibe o resultado encontrado.

### `media_turma.php`
Calcula e exibe a média da turma.

### `sair.php`
Limpa a sessão e exibe a mensagem de encerramento.

### `includes/inicializacao.php`
Inicia a sessão e cria os arrays vazios caso ainda não existam.

### `includes/funcoes.php`
Contém funções auxiliares, como:
- contar alunos
- verificar se há alunos cadastrados
- verificar se o limite foi atingido
- buscar aluno por nome
- calcular média da turma
- formatar nota

### `includes/cabecalho.php` e `includes/rodape.php`
Arquivos responsáveis pela estrutura visual comum das páginas.

### `css/style.css`
Arquivo de estilização do sistema.

---

## ▶️ Como executar o projeto

### Requisitos
- PHP instalado ou ambiente local como **XAMPP**, **Laragon** ou **WAMP**
- Navegador web

### Passo a passo com XAMPP

1. Baixe ou clone este repositório:

```bash
git clone <URL_DO_REPOSITORIO>
```

2. Coloque a pasta do projeto dentro de:

```txt
htdocs
```

Exemplo no Windows:

```txt
C:\xampp\htdocs\sistema-cadastro-alunos
```

3. Inicie o **Apache** no XAMPP.

4. Acesse no navegador:

```txt
http://localhost/sistema-cadastro-alunos
```

---

## 🔄 Fluxo de uso do sistema

1. O usuário acessa o menu principal.
2. O usuário escolhe uma das funcionalidades.
3. Ao cadastrar, os dados são enviados para processamento.
4. O sistema valida as informações.
5. Os dados são armazenados nos arrays da sessão.
6. As demais páginas utilizam esses arrays para listar, buscar e calcular a média.
7. Ao clicar em **Sair**, a sessão é destruída e os dados são apagados.

---

## 📐 Regras de negócio

- O sistema aceita **até 10 alunos**.
- Cada aluno ocupa o mesmo índice em todos os arrays.
- Idade deve ser **inteira e maior que zero**.
- Nota final deve ser **numérica e entre 0 e 10**.
- A média da turma só pode ser calculada se existir pelo menos 1 aluno cadastrado.

---

## 🎓 Contexto acadêmico

Este projeto foi desenvolvido como atividade prática para exercitar os conceitos básicos de programação web com PHP, especialmente:

- manipulação de formulários
- uso de arrays
- estruturas condicionais e de repetição
- organização modular de arquivos
- persistência temporária com sessão

---

## 🚀 Possíveis melhorias futuras

Algumas melhorias que podem ser adicionadas em versões futuras:

- edição de alunos
- exclusão de alunos
- busca parcial por nome
- validação mais avançada
- responsividade aprimorada
- migração para banco de dados MySQL
- sistema de login

---

## 👨‍💻 Autor

Desenvolvido por **ADRIEL KUHNEN MAICHE**.

Se desejar, você pode complementar esta seção com:
- link do GitHub
- curso
- instituição
- semestre

---

## 📃 Licença

Este projeto foi criado para fins educacionais.
