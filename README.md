# DegusRação

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?logo=sqlite&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?logo=docker&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)



> Site de avaliações de comidas para pets. Qualquer tipo de comida ou petisco. O tutor registra o que o seu pet achou da comida e esta avaliação fica visível para outros tutores.

Projeto da disciplina Desenvolvimento de Aplicações Backend com Framework (UTFPR).

## Motivação

Ter um leque de opções de fato catalogadas e testadas para alimentação de pets.

## Objetivos

Tornar a escolha de comidas e petiscos para pets mais concisa. Permitindo basear as escolhas de alimentação com base na espécie e avaliação que outras pessoas fizeram.

## Requisitos (módulos da disciplina) implementados

### Módulos aplicados

#### Módulo 4

Rotas e controllers: CRUD de pets, comidas e avaliações, com rotas nomeadas.

#### Módulo 5

Telas montadas com layout e componentes reutilizáveis.

- app (conforme a aula)
- headers

Componentes próprios
- x-datatable: tabelas (mas sem paginação)
- x-filters: filtros
- x-field: campo, form de texto
- x-icon-button: botão com ícone
- x-cut-text: cortar texto

#### Módulo 6

Todas as telas estilizadas com Tailwind.

#### Módulo 7

Validação com FormRequest e mensagens em português com repositório [lucascudo/laravel-pt-br-localization](https://github.com/lucascudo/laravel-pt-br-localization).

#### Módulo 8

Cadastro, login e logout feitos à mão. Sem utilização do Sanctum.

#### Módulo 9

Relacionamento de tabelas pelo model.

#### Módulo 10

Seeders e factories para popular o banco, teste de feature e testes unitários.

#### Módulo 11

Só o dono edita e exclui e atualiza. O front já esconde com can, mas é validado novamente no back.

#### Módulo 12

Foto opcional em pets e comidas, imagem pública, storage público.

#### Módulo 13

Testes de navegador com Selenium no Docker.

#### Módulo 14

Testes no GitHub.

### Fora dos módulos

- Docker com Makefile.

## Documentação

- [Especificação](docs/specification.md): glossário ubíquo, requisitos priorizados (MoSCoW) e cenários Given/When/Then.
- [Modelo do banco de dados](docs/database.dbml): código DBML do diagrama, para abrir no [dbdiagram.io](https://dbdiagram.io).
- [Casos de uso](docs/use-cases): código PlantUML dos casos de uso principais.
- [Wireframes](docs/wireframes): telas do protótipo no Figma.

## Diagrama do banco de dados

> Database gerado a partir de [dbdiagram.io](https://dbdiagram.io) com arquivo [/docs/database.dbml](/docs/database.dbml).

![Diagrama do banco de dados](docs/dbdiagram.svg)

## Casos de uso

> O código dos diagramas está em [docs/use-cases](docs/use-cases/).

![UC01 Cadastrar comida avaliada](docs/use-cases/imgs/uc01-cadastrar-comida-avaliada.svg)

![UC02 Avaliar comida existente](docs/use-cases/imgs/uc02-avaliar-comida-existente.svg)

![UC03 Consultar avaliações](docs/use-cases/imgs/uc03-consultar-avaliacoes.svg)

## Wireframes

> Wireframes salvos em [docs/wireframes/](docs/wireframes/)


## Print da melhor tela (requisito checkpoint final)

![Dashboard](docs/print/dashboard.png)

## O que preciso para rodar (requisito checkpoint final)

Muitos comandos aqui foram facilitados (alias) pelo arquivo [Makefile](/Makefile), que foi criado com base em um template.

### 1. Possuir o docker compose (Linux) ou docker desktop (Windows) 

- [Instruções de instalação da página oficial](https://docs.docker.com/engine/install/)

### 2. Clonar o repositório

```bash
git clone https://github.com/lightguardian/degusracao.git
cd degusracao
make dev-up
```


### 3. Popular o banco
O comando `dev-seed` popula o banco com um conjunto inicial de espécies, raças, pet e comidas.

```bash
make dev-seed
```

### 4. Criar o link do storage


```bash
make dev-artisan args="storage:link"
```
Ou entrar diretamente no container:

```bash
make dev-bash
php artisan storage:link
```

### 5. Navegar no site

O site ficará disponível pela URL:
```
http://localhost:8000
``` 

### 6. Usuário de demonstração
- E-mail: 
```
test@example.com
```
- Senha:
```
password
```

