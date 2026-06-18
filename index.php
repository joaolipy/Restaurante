<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'add') {
    $id_prato = intval($_POST['id_prato']);
    $quantidade = intval($_POST['quantidade']);

    if (!isset($_SESSION['carrinho'])) { $_SESSION['carrinho'] = []; }


    if (isset($_SESSION['carrinho'][$id_prato])) {
        $_SESSION['carrinho'][$id_prato] += $quantidade;
    } else {
        $_SESSION['carrinho'][$id_prato] = $quantidade;
    }


    header("Location: index.php?adicionado=1");
    exit();
}

include 'conexao.php';
include 'funcoes.php';
include 'header.php'; // Topo do site

$resultado = $conn->query("SELECT * FROM Pratos");
$cardapioPrincipal = [];
if ($resultado->num_rows > 0) {
    while($linha = $resultado->fetch_assoc()) { $cardapioPrincipal[] = $linha; }
}


if (isset($_GET['adicionado']) && $_GET['adicionado'] == 1) {
    echo "<div class='alert alert-success alert-dismissible fade show mt-4' role='alert'>
            <i class='bi bi-check-circle-fill'></i> Item adicionado ao seu carrinho!
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
          </div>";
}

if (!validarCardapio($cardapioPrincipal)) {
    echo "<div class='alert alert-danger mt-4'>Erro crítico: Cardápio vazio ou inválido!</div>";
} else {

    echo "
    <div class='mt-5 d-flex justify-content-between align-items-center mb-4 border-bottom pb-3'>
        <h3 class='text-dark m-0'> 🗒️ Cardápio</h3>
        
        <div class='btn-group' role='group'>
            <button type='button' class='btn btn-outline-danger btn-filtro active' onclick=\"filtrarJS('Todos')\">Todos</button>
            <button type='button' class='btn btn-outline-danger btn-filtro' onclick=\"filtrarJS('Pizzas')\">Pizzas</button>
            <button type='button' class='btn btn-outline-danger btn-filtro' onclick=\"filtrarJS('Lanches')\">Lanches</button>
            <button type='button' class='btn btn-outline-danger btn-filtro' onclick=\"filtrarJS('Bebidas')\">Bebidas</button>
            <button type='button' class='btn btn-outline-danger btn-filtro' onclick=\"filtrarJS('Sobremesas')\">Sobremesas</button>
        </div>
    </div>";

    echo "<div class='row' id='lista-pratos'>";

    $cardapioFiltrado = filtrarPratos($cardapioPrincipal, 300.00);

    foreach ($cardapioFiltrado as $prato) {
        $precoFinal = aplicarDesconto($prato['preco'], 5); 
        
        $imagemDoPrato = $prato['imagem_url'];
        
        echo "
        <div class='col-md-3 mb-4 item-prato' data-categoria='{$prato['categoria']}'>
            <div class='card h-100 shadow-sm border-0 rounded-3'>
                <img src='{$imagemDoPrato}' class='card-img-top' style='height: 150px; object-fit: cover;' alt='{$prato['nome_prato']}'>
                <div class='card-body d-flex flex-column'>
                    <div class='mb-2'>
                        <span class='badge bg-warning text-dark px-2 py-1'>{$prato['categoria']}</span>
                    </div>
                    <h6 class='card-title fw-bold'>{$prato['nome_prato']}</h6>
                    
                    <div class='mt-auto pt-3 border-top'>
                        <h5 class='text-success fw-bold mb-3'>R$ " . number_format($precoFinal, 2, ',', '.') . "</h5>
                        
                        <div id='bloco-add-{$prato['id_prato']}'>
                            <button type='button' class='btn btn-sm btn-danger w-100 fw-bold' onclick='mostrarConfirmacao({$prato['id_prato']})'>
                                <i class='bi bi-cart-plus'></i> Adicionar
                            </button>
                        </div>

                        <div id='bloco-confirmar-{$prato['id_prato']}' style='display: none;'>
                            <form action='index.php' method='POST' class='d-flex align-items-center'>
                                <input type='hidden' name='acao' value='add'>
                                <input type='hidden' name='id_prato' value='{$prato['id_prato']}'>
                                
                                <input type='number' name='quantidade' class='form-control form-control-sm me-2' value='1' min='1' style='width: 65px;' title='Quantidade'>
                                
                                <button type='submit' class='btn btn-sm btn-success fw-bold flex-grow-1'>
                                    <i class='bi bi-check-lg'></i> OK
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>";
    }
    echo "</div>";
}
?>

<script>

function filtrarJS(categoriaEscolhida) {
    let pratos = document.querySelectorAll('.item-prato');
    pratos.forEach(function(prato) {
        let categoriaDoPrato = prato.getAttribute('data-categoria');
        if (categoriaEscolhida === 'Todos' || categoriaDoPrato === categoriaEscolhida) {
            prato.style.display = 'block';
        } else {
            prato.style.display = 'none';
        }
    });

    let botoes = document.querySelectorAll('.btn-filtro');
    botoes.forEach(function(btn) {
        btn.classList.remove('active');
        if (btn.innerText === categoriaEscolhida) {
            btn.classList.add('active');
        }
    });
}


function mostrarConfirmacao(id) {
    document.getElementById('bloco-add-' + id).style.display = 'none';
    document.getElementById('bloco-confirmar-' + id).style.display = 'block';
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php
include 'footer.php';
$conn->close();
?>