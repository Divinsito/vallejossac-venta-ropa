<nav class="navbar navbar-expand-lg" style="background-color:#C7FAFF;">
  <div class="container-fluid">
    <a class="navbar-brand" href=<?= $route ?>>Inicio</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="<?= $route ?>/categoria"><i class="fas fa-shopping-bag"></i> Categoria</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $route ?>/cliente"><i class="fas fa-shopping-basket"></i> Clientes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $route ?>/producto"><i class="fas fa-briefcase"></i> Productos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $route ?>/talla"><i class="fas fa-shopping-basket"></i> Tallas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $route ?>/inventario"><i class="fas fa-shopping-basket"></i> Inventario</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $route ?>/pedido"><i class="fas fa-shopping-basket"></i> Pedidos </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $route ?>/detallepedido"><i class="fas fa-shopping-basket"></i> Detalle Pedido</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $route ?>/proveedor"><i class="fas fa-shopping-basket"></i> Proveedores </a>
        <li class="nav-item">
          <a class="nav-link" href="<?=$route?>/pages/view/contacto/formulario.php">
            <i class="fas fa-envelope"></i> Contacto
          </a>
        </li>
        </li>
      </ul>
    </div>
  </div>
</nav>