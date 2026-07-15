<?php

//! Require de mi CatalogoProductos
require_once './classes/CatalogoProductos.php';

//? Hago un session status para saber si se hizo un SessionStart, si no lo tengo lo llamo en esta instancia
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//? Seteo estas variables, el carrito deberia de estar limpio ya que el cliente tiene el propio a medida que suma cosas, al igual que el total
$catalogo = new CatalogoProductos();
$carrito = $_SESSION['carrito'] ?? [];
$total = 0;
?>

<main class="container my-5">
    <h1>Tu carrito</h1>
    <?php
    //? Uso un phpIf para ver si el cliente tiene algo, si no tiene le muestro que no agrego nada y lo invito a que compre, caso contrario le muestro
    ?>
    <?php if (empty($carrito)): ?>
        <p>Todavía no agregaste <strong>ningún producto</strong> a tu carrito.</p>
        <a href="index.php?sec=products" class="btn btn-primary">Ver productos</a>
    <?php else: ?>
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                //? Hago un phpForeach para mostrar los productos del carrito en una tabla
                ?>
                <?php foreach ($carrito as $productId => $cantidad):
                    $producto = $catalogo->getProductoPorId($productId);
                    //? Si no encuentro mi producto en mi BBDD, no sumo valores de $$ porque no hay tal producto. En caso de que si se agrega esa informacion
                    if (!$producto) continue;
                    $subtotal = $producto->getPrecio() * $cantidad;
                    $total += $subtotal;
                ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="assets/products/<?php echo htmlspecialchars($producto->getImg()); ?>"
                                    alt="<?php echo htmlspecialchars($producto->getName()); ?>"
                                    style="width:60px; height:60px; object-fit:cover; margin-right:10px;">
                                <span><?php echo htmlspecialchars($producto->getName()); ?></span>
                            </div>
                        </td>
                        <td>$<?php echo number_format($producto->getPrecio(), 2, ',', '.'); ?></td>
                        <td>
                            <form action="actions/modificar_carrito.php" method="post" class="d-flex align-items-center gap-2">
                                <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                                <input type="number" name="cantidad" value="<?php echo $cantidad; ?>" min="1" class="form-control form-control-sm" style="width:70px;">
                                <button type="submit" class="btn btn-outline-secondary btn-sm">Actualizar</button>
                            </form>
                        </td>
                        <td>$<?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                        <td>
                            <a href="actions/eliminar_del_carrito.php?product_id=<?php echo $productId; ?>" class="btn btn-outline-danger btn-sm">Quitar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total</th>
                    <th colspan="2">$<?php echo number_format($total, 2, ',', '.'); ?></th>
                </tr>
            </tfoot>
        </table>
        <a href="index.php?sec=products" class="btn btn-outline-primary">Seguir comprando</a>
    <?php endif; ?>
</main>