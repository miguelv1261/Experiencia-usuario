<?php

$id = $_GET['id'] ?? '';

$pedido = null;
$detalles = [];

/* =========================
   BUSCAR PEDIDO
========================= */

if (($handle = fopen("pedidos.csv", "r")) !== FALSE) {

    $header = fgetcsv($handle);

    while (($data = fgetcsv($handle)) !== FALSE) {

        $row = array_combine($header, $data);

        if ($row['id'] == $id) {

            $pedido = $row;

            break;
        }
    }

    fclose($handle);
}

/* =========================
   DETALLE PRODUCTOS
========================= */

if (($handle = fopen("detalle_pedidos.csv", "r")) !== FALSE) {

    $header = fgetcsv($handle);

    while (($data = fgetcsv($handle)) !== FALSE) {

        $row = array_combine($header, $data);

        if ($row['pedido_id'] == $id) {

            $detalles[] = $row;
        }
    }

    fclose($handle);
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Detalle Pedido</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="detail-container">

    <!-- HEADER -->

    <div class="detail-header">

        <div>

            <h1>
                Pedido #<?= $pedido['id'] ?>
            </h1>

            <p>
                <?= $pedido['fecha'] ?>
                -
                <?= $pedido['hora'] ?>
            </p>

        </div>

        <a
            class="secondary-btn"
            href="index.php"
        >
            Volver
        </a>

    </div>

    <!-- GRID -->

    <div class="detail-grid">

        <!-- CLIENTE -->

        <div class="detail-card">

            <h3>
                Cliente
            </h3>

            <p>

                <strong>
                    <?= $pedido['cliente'] ?>
                </strong>

            </p>

            <p>
                <?= $pedido['telefono'] ?>
            </p>

            <p>
                <?= $pedido['direccion'] ?>
            </p>

        </div>

        <!-- ENTREGA -->

        <div class="detail-card">

            <h3>
                Información entrega
            </h3>

            <p>

                <strong>
                    Repartidor:
                </strong>

                <?= $pedido['repartidor'] ?>

            </p>

            <p>

                <strong>
                    Estado:
                </strong>

                <span class="badge <?= $pedido['estado'] ?>">

                    <?= str_replace('_', ' ', ucfirst($pedido['estado'])) ?>

                </span>

            </p>

            <p>

                <strong>
                    Método pago:
                </strong>

                <?= ucfirst($pedido['metodo_pago']) ?>

            </p>

            <?php if($pedido['estado'] == 'cancelado'): ?>

                <p>

                    <strong>
                        Motivo:
                    </strong>

                    <?= $pedido['motivo_cancelacion'] ?>

                </p>

            <?php endif; ?>

        </div>

    </div>

    <!-- PRODUCTOS -->

    <div class="detail-card products-card">

        <h3>
            Productos del pedido
        </h3>

        <table>

            <thead>

                <tr>

                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Total</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach($detalles as $item): ?>

                <tr>

                    <td>
                        <?= $item['producto'] ?>
                    </td>

                    <td>
                        <?= $item['cantidad'] ?>
                    </td>

                    <td>
                        $<?= $item['precio_unitario'] ?>
                    </td>

                    <td>
                        $<?= $item['total_producto'] ?>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

        <!-- TOTALS -->

        <div class="totals">

            <p>

                Subtotal:
                <strong>
                    $<?= $pedido['subtotal'] ?>
                </strong>

            </p>

            <p>

                Delivery:
                <strong>
                    $<?= $pedido['delivery'] ?>
                </strong>

            </p>

            <h2>

                Total:
                $<?= $pedido['total'] ?>

            </h2>

        </div>

    </div>

</div>

</body>
</html>