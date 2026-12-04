# ShortLink

## Sobre o projeto

O ShortLink encurta URLs para facilitar o compartilhamento. O projeto está em desenvolvimento e também serve para praticar arquitetura em camadas, persistência e testes automatizados.

A ideia surgiu quando links compartilhados em mensagens ficaram longos e difíceis de organizar. O objetivo é oferecer uma forma simples de encurtá-los e facilitar o compartilhamento.

## Funcionalidades

Em desenvolvimento:

- Criar um link curto a partir de uma URL.
- Consultar um link pelo código curto.
- Listar links cadastrados.
- Atualizar a URL de destino pelo código curto, preservando esse código.
- Excluir um link pelo código curto.

Planejadas:

- Disponibilizar os casos de uso por rotas HTTP e redirecionar acessos ao link curto.
- Cadastrar usuários e futuramente limitar a criação a cinco links por usuário.

## Arquitetura

O código é separado em `Domain`, `Application`, `Infrastructure` e `Http`. Veja [docs/Arquitetura.md](docs/Arquitetura.md) para os diretórios e responsabilidades. As regras e contratos estão descritos em `docs/`.

## Tecnologias

- PHP e Composer
- Slim Framework 4 e Slim PSR-7 para a camada HTTP
- PHPUnit
- PostgreSQL com PDO

## Estado do projeto

🚧 Em desenvolvimento. Os casos de uso e rotas são implementados gradualmente; consulte `docs/UserCases.md` e `docs/Routes.md` para distinguir o que está em desenvolvimento do que está planejado.

## Objetivo de aprendizado

O projeto também permite praticar desenvolvimento de software, arquitetura em camadas e persistência de dados.
