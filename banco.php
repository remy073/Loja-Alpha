<?php
session_start();
include "app/cons.php";
require_once "app/DLL.php";

extract($_POST);

// CADASTRO
if(isset($Cadastrar)){
    $consulta = "INSERT INTO usuarios (Id, Nome, Email, Senha, Estado, Cidade, Bairro, Rua, Numero) 
                 VALUES (NULL, '$nome', '$email', '$senha', '$estado', '$cidade', '$bairro', '$rua', '$numero')";
    banco($server, $user, $password, $db, $consulta);
    header("Location: login.php");
    exit();
}

// LOGIN
if(isset($Entrar)){
    $consulta = "SELECT * FROM usuarios WHERE Email = '$email' and Senha = '$senha'";
    $resultado = banco($server, $user, $password, $db, $consulta);

    if($linha = $resultado->fetch_assoc()){
        $_SESSION['email'] = $linha['Email'];
        $_SESSION['senha'] = $linha['Senha'];
        $_SESSION['login'] = "ok";
        header("Location: finalizar.php");
        exit();
    }else{
        header("Location: login.php");
        exit();
    }
}

// FINALIZAR VENDA
if(isset($Finalizar)){
    $sessao = "nao";
    if(isset($_SESSION['login']))
    $sessao = $_SESSION['login'];
    teste_login($sessao);

    $email = $_SESSION['email'];
    $total = 0;
    $produtos_texto = "";
    $pagamento = isset($pagamento) ? $pagamento : 'pix';

    // 1. Calcula o total e monta a string de produtos
    if(isset($_SESSION['carrinho'])){
        foreach($_SESSION['carrinho'] as $value){
            $subtotal = $value['quantidade'] * $value['preco'];
            $total = $total + $subtotal;
            $produtos_texto .= $value['nome']." | Quantidade: ".$value['quantidade']." | Preco: R$ ".$subtotal.",00; ";
        }
    }

    // 2. Adiciona na tabela VENDAS
    $consulta_venda = "INSERT INTO vendas (Id, Email, Estado, Cidade, Bairro, Rua, Numero, Produtos, Total, Pagamento) 
                 VALUES (NULL, '$email', '$estado', '$cidade', '$bairro', '$rua', '$numero', '$produtos_texto', '$total', '$pagamento')";
    banco($server, $user, $password, $db, $consulta_venda);

    // 3. Pega o ID da venda que acabou de ser criada
    $res_id = banco($server, $user, $password, $db, "SELECT Id FROM vendas WHERE Email = '$email' ORDER BY Id DESC LIMIT 1");
    $linha_id = $res_id->fetch_assoc();
    $id_venda = $linha_id['Id'];

    // 4. Adiciona na tabela ITENS_VENDA 
    if(isset($_SESSION['carrinho'])){
        foreach($_SESSION['carrinho'] as $key => $value){
            $id_produto = (int)$key;
            $quantidade = (int)$value['quantidade'];
            $preco = (float)$value['preco'];
            $subtotal = $quantidade * $preco;

            $consulta_item = "INSERT INTO itens_venda (Id, Id_Venda, Id_Produto, Quantidade, Preco_Unitario, Subtotal) 
                              VALUES (NULL, $id_venda, $id_produto, $quantidade, $preco, $subtotal)";
            banco($server, $user, $password, $db, $consulta_item);
        }
    }

    // 5. Limpa o carrinho e finaliza
    unset($_SESSION['carrinho']);
    header("Location: compraFinalizada.php");
    exit();
}
?>