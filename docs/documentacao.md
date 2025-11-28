# Documentação Complementar

Este arquivo contém o pseudocódigo, a descrição em linguagem algorítmica e o fluxograma do **Sistema de Locação de Móveis**.

---

## 1) Visão geral do sistema
O sistema permite o gerenciamento de clientes, móveis (itens) e locações. Possui operações CRUD para cada entidade:
- **Cliente**: cadastro, edição, listagem e exclusão.
- **Móvel**: cadastro, edição, listagem e exclusão.
- **Locação**: criar locação (associando cliente e móvel), listar locações, editar e finalizar.

---

## 2) Pseudocódigo (versão resumida)

### 2.1 CRUD Cliente (pseudocódigo)
```
procedure cadastrarCliente(nome, cpf, telefone, endereco)
    abrirConexaoBD()
    sql <- "INSERT INTO cliente (nome, cpf, telefone, endereco) VALUES (...)"
    executar(sql)
    fecharConexaoBD()
end procedure

procedure listarClientes()
    abrirConexaoBD()
    sql <- "SELECT * FROM cliente ORDER BY nome"
    resultado <- executarQuery(sql)
    mostrar(resultado)
    fecharConexaoBD()
end procedure

procedure editarCliente(id, nome, cpf, telefone, endereco)
    abrirConexaoBD()
    sql <- "UPDATE cliente SET nome=..., cpf=..., telefone=..., endereco=... WHERE id = id"
    executar(sql)
    fecharConexaoBD()
end procedure

procedure excluirCliente(id)
    abrirConexaoBD()
    sql <- "DELETE FROM cliente WHERE id = id"
    executar(sql)
    fecharConexaoBD()
end procedure
```

### 2.2 CRUD Móvel (pseudocódigo)
```
procedure cadastrarMovel(nome, descricao, preco, quantidade)
    abrirConexaoBD()
    sql <- "INSERT INTO movel (nome, descricao, preco, quantidade) VALUES (...)"
    executar(sql)
    fecharConexaoBD()
end procedure

procedure listarMoveis()
    abrirConexaoBD()
    sql <- "SELECT * FROM movel ORDER BY nome"
    resultado <- executarQuery(sql)
    mostrar(resultado)
    fecharConexaoBD()
end procedure

procedure editarMovel(id, nome, descricao, preco, quantidade)
    abrirConexaoBD()
    sql <- "UPDATE movel SET ... WHERE id = id"
    executar(sql)
    fecharConexaoBD()
end procedure

procedure excluirMovel(id)
    abrirConexaoBD()
    sql <- "DELETE FROM movel WHERE id = id"
    executar(sql)
    fecharConexaoBD()
end procedure
```

### 2.3 CRUD Locação (pseudocódigo)
```
procedure cadastrarLocacao(cliente_id, movel_id, data_inicio, data_fim, valor)
    abrirConexaoBD()
    verificarDisponibilidade(movel_id)
    if disponivel then
        sql <- "INSERT INTO locacao (cliente_id, movel_id, data_inicio, data_fim, valor, status) VALUES (...)"
        executar(sql)
        atualizarQuantidadeMovel(movel_id, -1)
    else
        mostrar("Móvel indisponível")
    end if
    fecharConexaoBD()
end procedure

procedure finalizarLocacao(locacao_id)
    abrirConexaoBD()
    sql <- "UPDATE locacao SET status='finalizada' WHERE id = locacao_id"
    executar(sql)
    recuperarMovelDaLocacao(locacao_id) -> movel_id
    atualizarQuantidadeMovel(movel_id, +1)
    fecharConexaoBD()
end procedure
```

---

## 3) Descrição em linguagem algorítmica (resumida)

1. **Início**: Usuário acessa o sistema (index.php) e escolhe uma opção no menu: Gerenciar Clientes, Móveis ou Locações.
2. **Fluxo Cliente**: Ao escolher Clientes, é exibida a listagem; o usuário pode clicar em 'Cadastrar' para abrir o formulário, preencher os dados e salvar. Ao salvar, o sistema valida os campos e insere no banco. Para editar, o sistema carrega os dados e atualiza a tabela após confirmação.
3. **Fluxo Móvel**: Similar ao fluxo de clientes. Controle de quantidade é atualizado nas locações.
4. **Fluxo Locações**: Ao cadastrar uma locação, o sistema verifica se o móvel está disponível e registra a locação, atualizando o estoque. Ao finalizar, atualiza o status e devolve o móvel ao estoque.
5. **Fim**: Operação encerrada, usuário retorna ao menu.

---

## 4) Fluxograma
O fluxograma está disponível na pasta `docs/` como imagem:

`docs/fluxograma_sistema_locacao_moveis.png`

Incluído também no README principal para visualização rápida.
