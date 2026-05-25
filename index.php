<?php

$pedidos = [];

if (($handle = fopen("pedidos.csv", "r")) !== FALSE) {

    $header = fgetcsv($handle);

    while (($data = fgetcsv($handle)) !== FALSE) {

        $pedidos[] = array_combine($header, $data);
    }

    fclose($handle);
}

/* =========================
   FILTROS
========================= */

$busqueda = $_GET['busqueda'] ?? '';
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';
$estado = $_GET['estado'] ?? '';
$repartidor = $_GET['repartidor'] ?? '';
$metodo_pago = $_GET['metodo_pago'] ?? '';
$monto_min = $_GET['monto_min'] ?? '';
$monto_max = $_GET['monto_max'] ?? '';

/* =========================
   FILTRAR
========================= */

$filtrados = array_filter($pedidos, function ($pedido) use ($busqueda, $fecha_inicio, $fecha_fin, $estado, $repartidor, $metodo_pago, $monto_min, $monto_max) {

    if ($busqueda) {

        $texto = strtolower(
            $pedido['id'] . ' ' .
            $pedido['cliente'] . ' ' .
            $pedido['telefono']
        );

        if (strpos($texto, strtolower($busqueda)) === false) {
            return false;
        }
    }

    if ($fecha_inicio && $pedido['fecha'] < $fecha_inicio) {
        return false;
    }

    if ($fecha_fin && $pedido['fecha'] > $fecha_fin) {
        return false;
    }

    if ($estado && $pedido['estado'] !== $estado) {
        return false;
    }

    if ($repartidor && $pedido['repartidor'] !== $repartidor) {
        return false;
    }

    if ($metodo_pago && $pedido['metodo_pago'] !== $metodo_pago) {
        return false;
    }

    if ($monto_min && $pedido['total'] < $monto_min) {
        return false;
    }

    if ($monto_max && $pedido['total'] > $monto_max) {
        return false;
    }

    return true;
});

/* =========================
   STATS
========================= */

$totalPedidos = count($filtrados);

$totalVentas = array_sum(
    array_column($filtrados, 'total')
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Restaurante</title>

    <link rel="stylesheet" href="./style.css">

</head>

<body>

    <div class="layout">

        <!-- SIDEBAR -->

        <aside class="sidebar">

            <div class="logo">

                <h2>
                    Food Admin
                </h2>

                <span>
                    Restaurant Dashboard
                </span>

            </div>

            <nav>

                <a class="active">
                    Pedidos
                </a>

                <a>
                    Histórico
                </a>

                <a>
                    Ventas
                </a>

                <a>
                    Clientes
                </a>

                <a>
                    Repartidores
                </a>

            </nav>

            <!-- FILTROS GUARDADOS -->

            <div class="saved-filters">

                <h3>
                    ⭐ Favoritos
                </h3>

                <div id="favoritos-lista">

                </div>

            </div>

        </aside>

        <!-- CONTENT -->

        <main class="content">

            <!-- TOPBAR -->

            <div class="topbar">

                <div class="page-title">

                    <h1>
                        Historial de Pedidos
                    </h1>

                    <p>
                        Consulta, analiza y administra pedidos históricos del restaurante
                    </p>

                </div>

            </div>

            <!-- FILTROS RAPIDOS -->

            <section class="quick-filters">

                <a href="?estado=entregado" class="quick-btn">
                    Entregados
                </a>

                <a href="?estado=cancelado" class="quick-btn">
                    Cancelados
                </a>

                <a href="?metodo_pago=qr" class="quick-btn">
                    Pagos QR
                </a>

                <a href="?monto_min=40" class="quick-btn">
                    + $40
                </a>

                <a href="index.php" class="quick-btn secondary">
                    Limpiar
                </a>

            </section>

            <!-- STATS -->

            <section class="stats-grid">

                <div class="stat-card">

                    <span>Total pedidos</span>

                    <h3>
                        <?= $totalPedidos ?>
                    </h3>

                </div>

                <div class="stat-card">

                    <span>Total ventas</span>

                    <h3>
                        $<?= number_format($totalVentas, 2) ?>
                    </h3>

                </div>

            </section>

            <!-- FILTROS ACTIVOS -->

            <section class="active-filters">

                <?php if ($estado): ?>
                    <span class="chip">
                        Estado: <?= $estado ?>
                    </span>
                <?php endif; ?>

                <?php if ($repartidor): ?>
                    <span class="chip">
                        <?= $repartidor ?>
                    </span>
                <?php endif; ?>

                <?php if ($metodo_pago): ?>
                    <span class="chip">
                        <?= $metodo_pago ?>
                    </span>
                <?php endif; ?>

                <?php if ($monto_min): ?>
                    <span class="chip">
                        Min $<?= $monto_min ?>
                    </span>
                <?php endif; ?>

            </section>

            <!-- FILTROS -->

            <section class="filters-card">

                <div class="filters-header">

                    <h3>
                        Filtros avanzados
                    </h3>

                    <button class="toggle-btn" onclick="toggleFiltros()">
                        Mostrar/Ocultar
                    </button>

                </div>

                <form method="GET" class="filters-grid" id="filters-container">

                    <div class="filter-group search-group">

                        <label>
                            Buscar
                        </label>

                        <input type="text" name="busqueda" placeholder="Pedido, cliente o teléfono"
                            value="<?= htmlspecialchars($busqueda) ?>">

                    </div>

                    <div class="filter-group">

                        <label>
                            Fecha inicio
                        </label>

                        <input type="date" name="fecha_inicio" value="<?= $fecha_inicio ?>">

                    </div>

                    <div class="filter-group">

                        <label>
                            Fecha fin
                        </label>

                        <input type="date" name="fecha_fin" value="<?= $fecha_fin ?>">

                    </div>

                    <div class="filter-group">

                        <label>
                            Estado
                        </label>

                        <select name="estado">

                            <option value="">
                                Todos
                            </option>

                            <option value="entregado">
                                Entregado
                            </option>

                            <option value="cancelado">
                                Cancelado
                            </option>

                            <option value="preparando">
                                Preparando
                            </option>

                            <option value="en_camino">
                                En camino
                            </option>

                        </select>

                    </div>

                    <div class="filter-group">

                        <label>
                            Repartidor
                        </label>

                        <select name="repartidor">

                            <option value="">
                                Todos
                            </option>

                            <option value="Juan Perez">
                                Juan Perez
                            </option>

                            <option value="Pedro Gomez">
                                Pedro Gomez
                            </option>

                            <option value="Sofia Lara">
                                Sofia Lara
                            </option>

                            <option value="Kevin Torres">
                                Kevin Torres
                            </option>

                        </select>

                    </div>

                    <div class="filter-group">

                        <label>
                            Método pago
                        </label>

                        <select name="metodo_pago">

                            <option value="">
                                Todos
                            </option>

                            <option value="efectivo">
                                Efectivo
                            </option>

                            <option value="tarjeta">
                                Tarjeta
                            </option>

                            <option value="transferencia">
                                Transferencia
                            </option>

                            <option value="qr">
                                QR
                            </option>

                        </select>

                    </div>

                    <div class="filter-group">

                        <label>
                            Monto mínimo
                        </label>

                        <input type="number" step="0.01" name="monto_min" value="<?= $monto_min ?>">

                    </div>

                    <div class="filter-group">

                        <label>
                            Monto máximo
                        </label>

                        <input type="number" step="0.01" name="monto_max" value="<?= $monto_max ?>">

                    </div>

                    <div class="actions">

                        <button class="primary-btn" type="submit">
                            Buscar
                        </button>

                        <button type="button" class="secondary-btn" onclick="guardarFavorito()">
                            Guardar
                        </button>

                    </div>

                </form>

            </section>

            <!-- RESULTADOS -->

            <div class="results-count">

                Mostrando
                <strong><?= $totalPedidos ?></strong>
                pedidos

            </div>

            <!-- TABLA -->

            <section class="table-card">
                <div class="table-scroll">
                    <table>

                        <thead>

                            <tr>

                                <th>Pedido</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Pago</th>
                                <th>Estado</th>
                                <th>Repartidor</th>
                                <th>Acción</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($filtrados as $pedido): ?>

                                <tr>

                                    <td>
                                        #<?= $pedido['id'] ?>
                                    </td>

                                    <td>

                                        <div class="client-info">

                                            <strong>
                                                <?= $pedido['cliente'] ?>
                                            </strong>

                                            <span>
                                                <?= $pedido['telefono'] ?>
                                            </span>

                                        </div>

                                    </td>

                                    <td>
                                        <?= $pedido['fecha'] ?>
                                    </td>

                                    <td>
                                        $<?= $pedido['total'] ?>
                                    </td>

                                    <td>
                                        <?= ucfirst($pedido['metodo_pago']) ?>
                                    </td>

                                    <td>

                                        <span class="badge <?= $pedido['estado'] ?>">

                                            <?= str_replace('_', ' ', ucfirst($pedido['estado'])) ?>

                                        </span>

                                    </td>

                                    <td>
                                        <?= $pedido['repartidor'] ?>
                                    </td>

                                    <td>

                                        <a class="view-btn" href="detalle.php?id=<?= $pedido['id'] ?>">
                                            Ver detalle
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>
                </div>
            </section>

        </main>

    </div>

    <script src="./script.js"></script>

</body>

</html>