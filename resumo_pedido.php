<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumo do Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj69FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <?php
    session_start();
    $pagina_atual_sanduiche = 'resumo';
    include 'menu_sanduiche.php';
    ?>
    <div class="container mt-4">
        <h1>Resumo do Seu Pedido</h1>
        <?php if (isset($_SESSION['pedido_sanduiche']) && !empty($_SESSION['pedido_sanduiche'])): ?>
            <?php $pedido = $_SESSION['pedido_sanduiche']; ?>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Detalhes do Sanduíche</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Local:</strong> <?php echo htmlspecialchars($pedido['local']); ?></li>
                        <li class="list-group-item"><strong>Pão:</strong> <?php echo htmlspecialchars($pedido['pao']); ?></li>
                        <li class="list-group-item"><strong>Proteína:</strong> <?php echo htmlspecialchars($pedido['proteina']); ?></li>
                        <li class="list-group-item"><strong>Queijo:</strong> <?php echo htmlspecialchars($pedido['queijo']); ?></li>
                        <li class="list-group-item">
                            <strong>Vegetais:</strong> 
                            <?php echo !empty($pedido['vegetais']) ? htmlspecialchars(implode(', ', $pedido['vegetais'])) : 'Nenhum'; ?>
                        </li>
                        <li class="list-group-item">
                            <strong>Molhos:</strong> 
                            <?php echo !empty($pedido['molhos']) ? htmlspecialchars(implode(', ', $pedido['molhos'])) : 'Nenhum'; ?>
                        </li>
                        <li class="list-group-item"><strong>Pagamento:</strong> <?php echo htmlspecialchars($pedido['pagamento']); ?></li>
                    </ul>
                </div>
            </div>
            <div class="mt-3">
                <a href="pedido_form.php" class="btn btn-primary">Fazer Novo Pedido</a>
                <a href="sair_sanduiche.php" class="btn btn-danger">Limpar Pedido Atual</a>
            </div>
        <?php else: ?>
            <div class="alert alert-info" role="alert">
                Nenhum pedido encontrado na sessão. Por favor, <a href="pedido_form.php">faça um pedido</a>.
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>