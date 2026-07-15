<?php
require_once './classes/CatalogoProductos.php';

function colorPorType($type)
{
    switch (strtolower($type)) {
        case 'ballpoint':
            return 'bg-success';
            break;
        case 'pen marker':
            return 'bg-success';
            break;
        case 'inkpen':
            return 'bg-success';
            break;
        case 'eraser':
            return 'bg-primary';
            break;
        case 'grid':
            return 'bg-danger';
            break;
        case 'ruled':
            return 'bg-danger';
            break;
        case 'blank':
            return 'bg-danger';
            break;
        default:
            return 'bg-secondary';
            break;
    }
}

$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    $catalogo = new CatalogoProductos();
    $producto = $catalogo->getProductoPorId((int)$id);
    if (isset($_GET['status']) && $_GET['status'] === 'agregado') {
        echo '<div class="container mt-3"><div class="alert alert-success">Producto agregado al carrito correctamente.</div></div>';
    }
    if ($producto) {
        echo '<main>';
        echo '<div class="container my-5 d-flex justify-content-center">';
        echo '<div class="card width24">';
        echo '<img src="assets/products/' . $producto->getImg() . '" class="card-img-top" alt="' . $producto->getName() . '">';
        echo '<div class="card-body">';
        echo '<h1 class="card-title">' . $producto->getName() . '</h1>';
        echo '<p class="card-subtitle mb-2 text-muted"><strong>Marca:</strong> ' . $producto->getMarca() . '</p>';

        echo '<p class="card-text"><strong>Tamaño:</strong> ';
        $sizes = explode(', ', $producto->getSize() ?? '');
        foreach ($sizes as $size) {
            echo '<span class="badge bg-secondary me-1">' . $size . '</span>';
        }
        echo '</p>';

        echo '<p class="card-text"><strong>Tipo:</strong> ';
        $types = explode(', ', $producto->getType() ?? '');
        foreach ($types as $type) {
            $colorClase = colorPorType($type);
            echo '<span class="badge ' . $colorClase . ' text-dark me-1">' . $type . '</span>';
        }
        echo '</p>';

        echo '<p class="card-text"><strong>Descripción:</strong> ' . $producto->getDescripcion() . '</p>';
        echo '<p class="card-text"><strong>Precio:</strong> $' . number_format($producto->getPrecio(), 2, ',', '.') . '</p>';

        echo '<a href="index.php?sec=products" class="btn btn-outline-primary">Volver al listado</a>';

        echo '<form action="actions/agregar_al_carrito.php" method="post" class="d-flex align-items-center gap-2 mb-3">';
        echo '<input type="hidden" name="product_id" value="' . $producto->getIdProducto() . '">';
        echo '<label for="cantidad" class="mb-0"><strong>Cantidad:</strong></label>';
        echo '<input type="number" name="cantidad" id="cantidad" value="1" min="1" class="form-control" style="width:80px;">';
        echo '<button type="submit" class="btn btn-success">Agregar al carrito</button>';
        echo '</form>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</main>';

    } else {
        echo "<p>Producto no encontrado</p>";
        echo '<a href="index.php?sec=products" class="btn btn-outline-primary">Volver al listado</a>';
    }
} else {
    echo "<p>ID no especificado</p>";
    echo '<a href="index.php?sec=products" class="btn btn-outline-primary">Volver al listado</a>';
}
