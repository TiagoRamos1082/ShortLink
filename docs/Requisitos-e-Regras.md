# Requisitos funcionais

- **RF01:** Criar links curtos a partir de URLs originais.
- **RF02:** Consultar os detalhes de um link curto pelo código público.
- **RF03:** Listar os links cadastrados. O repository e o caso de uso estão implementados; o endpoint HTTP está planejado.
- **RF04:** Excluir um link curto pelo código público.
- **RF05:** Permitir a edição da URL de destino de um link, preservando seu código público. O repository e o caso de uso estão implementados; a rota HTTP está planejada.
- **RF06:** Disponibilizar as operações por HTTP e redirecionar acessos ao link curto. A camada HTTP está planejada.

# Requisitos não funcionais

- **RNF01:** Manter separação em camadas para facilitar manutenção e evolução.
- **RNF02:** Persistir links curtos em PostgreSQL.
- **RNF03:** Cobrir os casos de uso e o acesso a dados com testes PHPUnit.

# Regras de negócio

- **RN01:** O código curto é criado junto com o registro e permanece estável quando a URL de destino é editada.
- **RN02:** Futuramente, cada usuário poderá criar no máximo cinco links curtos.
- **RN03:** O código curto deve ser único; a tabela possui uma restrição de unicidade e o banco gera o valor por `gerar_codigo_unico()`.
