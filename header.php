<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Restaurante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand" href="index.php"> Restaurante </a>
            
            <a href="carrinho.php" class="btn btn-warning fw-bold">
                <i class="bi bi-cart-fill"></i> Meu Carrinho 
                <span class="badge bg-danger ms-1">
                    <?php echo isset($_SESSION['carrinho']) ? array_sum($_SESSION['carrinho']) : '0'; ?>
                </span>
            </a>
        </div>
    </nav>
    
    <div class="container flex-grow-1 mt-5 pt-4 mb-5">