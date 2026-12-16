# Loja Alpha · Black Skull

Loja virtual de produtos fitness (roupas, acessórios e suplementos) da marca Black Skull. O projeto foi desenvolvido como Projeto Integrador envolvendo matérias como Programação Web e Banco de Dados. Foi utilizado linguagens como PHP, MySQL (mysqli nativo), HTML, CSS e JavaScript.

#  Funcionalidades

*   Catálogo: Vitrine com 15 produtos, filtro por categoria e busca dinâmica (com AJAX).
*   Carrinho: Adição/remoção de itens, alteração de quantidade e badge animado (via AJAX).
*   Checkout: Finalização de compra com simulação de pagamento (Pix, Crédito, Débito) e registro no banco.
*   Usuários: Cadastro, Login, Logout e Recuperação de senha (via PHPMailer).
*   Histórico: Página "Minhas Compras" listando os pedidos do usuário logado.
*   Painel Administrativo: CRUD completo de produtos (cadastrar, listar, editar e excluir) com upload de imagem.
*   Controle de Acesso: Apenas usuários com a coluna `Admin = 1` no banco podem acessar o painel.

#  Tecnologias Utilizadas

*   PHP 8+ 
*   MySQL (via XAMPP, porta 3306)
*   HTML5 / CSS3 
*   JavaScript (AJAX com fetch)
*   PHPMailer (para envio de e-mail de recuperação de senha)

#  Pré-requisitos

*   XAMPP instalado (Apache e MySQL rodando).
*   Composer instalado (para o PHPMailer).
*   Navegador atualizado.

#  Instalação

*  Clone o repositório para a pasta `htdocs` do XAMPP:
*  git clone https://github.com/remy073/Loja-Alpha.git

  [![Architecture diagram of remy073/loja-alpha](https://gitdiagram.com/remy073/loja-alpha/diagram.png)](https://gitdiagram.com/remy073/loja-alpha?utm_source=readme&utm_medium=picture)
