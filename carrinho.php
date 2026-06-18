<?php
include 'conexao.php';
include 'funcoes.php';
include 'header.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}


if (isset($_GET['acao']) && $_GET['acao'] == 'remover') {
    $id_remover = intval($_GET['id']);

    if (isset($_SESSION['carrinho'][$id_remover])) {
        unset($_SESSION['carrinho'][$id_remover]); 
    }

    header("Location: carrinho.php");
    exit();
}


if (isset($_GET['acao']) && $_GET['acao'] == 'limpar') {
    $_SESSION['carrinho'] = [];
    header("Location: carrinho.php");
    exit();
}

echo "<div class='d-flex justify-content-between align-items-center mb-4 border-bottom pb-3'>
        <h2 class='m-0'><i class='bi bi-cart-check'></i> Seu Carrinho</h2>
        <a href='index.php' class='btn btn-outline-primary'><i class='bi bi-arrow-left'></i> Continuar Comprando</a>
      </div>";

if (empty($_SESSION['carrinho'])) {
    echo "<div class='alert alert-warning text-center py-5'>
            <i class='bi bi-cart-x display-4 d-block mb-3'></i>
            <h4>Seu carrinho está vazio.</h4>
            <p>Bateu aquela fome? Dê uma olhada no nosso cardápio!</p>
            <a href='index.php' class='btn btn-danger mt-2'>Ver Cardápio</a>
          </div>";
} else {
    echo "<div class='table-responsive'>
            <table class='table table-hover bg-white shadow-sm align-middle'>
                <thead class='table-dark'>
                    <tr>
                        <th>Prato</th>
                        <th class='text-center'>Qtd</th>
                        <th>Preço Unit.</th>
                        <th>Subtotal</th>
                        <th class='text-center'>Ação</th> </tr>
                </thead>
                <tbody>";
    
    $totalPedido = 0;
    
    foreach ($_SESSION['carrinho'] as $id_prato => $quantidade) {
        $resultado = $conn->query("SELECT * FROM Pratos WHERE id_prato = $id_prato");
        $prato = $resultado->fetch_assoc();
        
        $precoFinal = aplicarDesconto($prato['preco'], 5); 
        $subtotal = $precoFinal * $quantidade;
        $totalPedido += $subtotal;
        
        echo "<tr>
                <td class='fw-bold d-flex align-items-center'>
                    <img src='{$prato['imagem_url']}' style='width: 45px; height: 45px; object-fit: cover; border-radius: 8px;' class='me-3 shadow-sm'>
                    {$prato['nome_prato']}
                </td>
                <td class='text-center'>{$quantidade}</td>
                <td>R$ " . number_format($precoFinal, 2, ',', '.') . "</td>
                <td class='fw-bold text-success'>R$ " . number_format($subtotal, 2, ',', '.') . "</td>
                <td class='text-center'>
                    <a href='carrinho.php?acao=remover&id={$id_prato}' class='btn btn-sm btn-outline-danger' title='Remover prato'>
                        <i class='bi bi-trash-fill'></i>
                    </a>
                </td>
              </tr>";
    }
    
    echo "  </tbody>
          </table>
          </div>";
          
    echo "<div class='d-flex justify-content-between align-items-center mt-4 bg-white p-4 shadow-sm rounded border-start border-5 border-danger'>
            <h3 class='text-dark m-0'>Total da Compra: <span class='text-danger'>R$ " . number_format($totalPedido, 2, ',', '.') . "</span></h3>
            <div>
                <a href='carrinho.php?acao=limpar' class='btn btn-outline-secondary me-2'><i class='bi bi-trash'></i> Limpar Tudo</a>
                <a href='finalizar.php' class='btn btn-success btn-lg fw-bold'><i class='bi bi-check-circle'></i> Finalizar Compra</a>
            </div>
          </div>";
}

include 'footer.php';
$conn->close();
?>