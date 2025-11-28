# Sistema de Locação de Móveis

Projeto reorganizado e estruturado profissionalmente.

## Estrutura

```
/src                → Código PHP
/public/assets/css  → Arquivos CSS
/public/assets/js   → Arquivos JS
/database           → Script SQL do banco
```

## Como executar
1. Importe o arquivo SQL localizado em `/database`
2. Configure `config.php` em `/src`
3. Execute em um servidor local (XAMPP, WAMP, Laragon etc.)
```


---

## Documentação e Fluxograma

A documentação complementar está em `docs/documentacao.md` e o fluxograma do sistema está em `docs/fluxograma_sistema_locacao_moveis.png`.

### Como rodar (resumo)
1. Configure o arquivo `src/config.php` com as credenciais do seu banco MySQL.
2. Importe `database/lojamoveisn2.sql` no seu servidor MySQL.
3. Coloque o conteúdo da pasta `public` no diretório público do servidor (ex.: htdocs para XAMPP).
4. Acesse `src/index.php` pelo navegador (ex.: http://localhost/Sistema-de-locacao-de-moveis/src/index.php).

---

### Sugestão de título do repositório (para submissão)
`Projeto Final - [Seu Nome] _ Técnicas de Desenvolvimento de Algoritmos`

### Observações
- Comentei os arquivos principais do código para facilitar a leitura (ver comentários nas páginas PHP).
- Caso queira, posso gerar um arquivo PDF contendo o fluxograma e a documentação.
