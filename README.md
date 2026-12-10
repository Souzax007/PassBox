# PassBox

Aplicação simples em PHP para guardar senhas, com cadastro, edição e exclusão. Os registros ficam salvos num arquivo JSON, sem banco de dados.

> **Projeto de estudo.** Não use para guardar senhas reais em produção: ele não tem a segurança de ferramentas como Passbolt ou KeePass.

## Estrutura

| Arquivo | O que faz |
|---|---|
| index.php | Lista e formulário principal |
| salvar.php | Cadastra um novo registro |
| editar.php | Edita um registro existente |
| delete.php | Exclui um registro |
| passwords.json | Onde os registros ficam salvos |
| assets/ | Estilos e recursos visuais |

## Tecnologias

PHP, HTML, CSS e JSON.

## Como rodar

~~~bash
git clone https://github.com/Souzax007/PassBox.git
cd PassBox
php -S localhost:8000
~~~

Depois acesse http://localhost:8000 no navegador.

---

Feito por [Marcos Souza](https://github.com/Souzax007) · [souzax.site.je](https://souzax.site.je/)
