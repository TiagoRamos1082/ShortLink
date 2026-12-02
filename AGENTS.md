# Instruções para trabalhar neste projeto

## Antes de alterar código

Leia a documentação nesta ordem:

1. `README.md` — objetivo, funcionalidades e estado geral do projeto.
2. `docs/Arquitetura.md` — camadas e organização do código.
3. `docs/Requisitos-e-Regras.md` — requisitos e regras de negócio.
4. `docs/Classes.md` — modelo de domínio.
5. `docs/database.md` — estrutura e convenções do banco.
6. `docs/UserCases.md` — operações da aplicação e seus retornos.
7. `docs/Routes.md` — contrato HTTP planejado.

Compare sempre os documentos com o código e o schema PostgreSQL atuais. Se houver divergência, descreva-a e proponha uma correção antes de editar a documentação ou implementar comportamento baseado nela.

## Fluxo de desenvolvimento

1. Apresente o escopo, os arquivos que pretende alterar e os critérios de aceite.
2. Aguarde a aprovação do usuário antes de iniciar uma feature.
3. Trabalhe em uma branch `feat/<nome>` para cada feature, criada a partir da branch de integração acordada.
4. Implemente a mudança em camadas e mantenha os testes espelhados: código em `src/...` deve ter testes correspondentes em `tests/...`.
5. Execute primeiro os testes focados e depois a suíte completa. Informe claramente qualquer dependência externa necessária, como PostgreSQL.
6. Revise e apresente o diff e os resultados dos testes.
7. Após a aprovação e validação, crie um commit descritivo, envie a branch e abra ou atualize o pull request.

## Convenções do projeto

- Use PHP, Composer, PHPUnit e PostgreSQL, conforme a configuração existente.
- Preserve a separação entre `Domain`, `Application`, `Infrastructure` e `Http`.
- Use os contratos em `src/Application/Repositories` na camada de aplicação; mantenha SQL e PDO na infraestrutura.
- Siga os nomes e assinaturas existentes, mas sinalize inconsistências antes de ampliar uma interface.
- Não implemente funcionalidades fora do escopo aprovado. Em particular, confirme as regras de negócio antes de permitir edição de links.
- Não leia nem exiba valores de `.env`; use `.env_example` para consultar nomes de variáveis.
