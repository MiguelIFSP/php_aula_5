<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Sanduicheria</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?php echo (isset($pagina_atual_sanduiche) && $pagina_atual_sanduiche == 'pedido' ? 'active' : ''); ?>" href="pedido_form.php">Fazer Pedido</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo (isset($pagina_atual_sanduiche) && $pagina_atual_sanduiche == 'resumo' ? 'active' : ''); ?>" href="resumo_pedido.php">Ver Resumo</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo (isset($pagina_atual_sanduiche) && $pagina_atual_sanduiche == 'sair' ? 'active' : ''); ?>" href="sair_sanduiche.php">Limpar Pedido</a>
        </li>
      </ul>
    </div>
  </div>
</nav>