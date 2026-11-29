<?php
declare(strict_types=1);
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

$busqueda = trim((string) ($_GET['q'] ?? ''));
$desarrolladoraFiltro = filter_input(INPUT_GET, 'desarrolladora', FILTER_VALIDATE_INT) ?: null;
$desarrolladoras = $pdo->query('SELECT id_desarrolladora, nombre FROM desarrolladoras ORDER BY nombre')->fetchAll();

$sql = <<<'SQL'
SELECT v.id_videojuego, v.titulo, v.fecha_lanzamiento, v.precio,
       v.clasificacion_edad, d.nombre AS desarrolladora,
       COUNT(DISTINCT vg.id_genero) AS cantidad_generos,
       COUNT(DISTINCT vp.id_plataforma) AS cantidad_plataformas
FROM videojuegos v
LEFT JOIN desarrolladoras d ON d.id_desarrolladora = v.id_desarrolladora
LEFT JOIN videojuego_genero vg ON vg.id_videojuego = v.id_videojuego
LEFT JOIN videojuego_plataforma vp ON vp.id_videojuego = v.id_videojuego
SQL;
$condiciones = [];
$parametros = [];
if ($busqueda !== '') {
    $condiciones[] = 'v.titulo LIKE :busqueda';
    $parametros['busqueda'] = '%' . $busqueda . '%';
}
if ($desarrolladoraFiltro !== null) {
    $condiciones[] = 'v.id_desarrolladora = :desarrolladora';
    $parametros['desarrolladora'] = $desarrolladoraFiltro;
}
if ($condiciones) {
    $sql .= ' WHERE ' . implode(' AND ', $condiciones);
}
$sql .= ' GROUP BY v.id_videojuego, v.titulo, v.fecha_lanzamiento, v.precio, v.clasificacion_edad, d.nombre ORDER BY v.titulo';
$consulta = $pdo->prepare($sql);
$consulta->execute($parametros);
$videojuegos = $consulta->fetchAll();
$mensaje = obtener_flash();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo de videojuegos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/estilos.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark barra">
    <div class="container"><a class="navbar-brand fw-semibold" href="index.php">🎮 Catálogo de videojuegos</a>
        <a class="btn btn-warning" href="formulario.php">Agregar videojuego</a>
    </div>
</nav>
<main class="container py-4 py-lg-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><p class="text-uppercase text-primary fw-semibold small mb-1">Administración del catálogo</p>
            <h1 class="h2 mb-1">Videojuegos</h1><p class="text-secondary mb-0">Consultá y gestioná los títulos registrados.</p></div>
        <span class="badge text-bg-light border fs-6"><?= count($videojuegos) ?> resultados</span>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= e($mensaje['tipo']) ?> alert-dismissible fade show" role="status">
            <?= e($mensaje['texto']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <form class="card card-body filtro mb-4" method="get">
        <div class="row g-3 align-items-end">
            <div class="col-md-6"><label class="form-label" for="q">Buscar por título</label>
                <input class="form-control" id="q" name="q" value="<?= e($busqueda) ?>" placeholder="Ej.: Elden Ring"></div>
            <div class="col-md-4"><label class="form-label" for="desarrolladora">Desarrolladora</label>
                <select class="form-select" id="desarrolladora" name="desarrolladora"><option value="">Todas</option>
                    <?php foreach ($desarrolladoras as $desarrolladora): ?>
                        <option value="<?= (int) $desarrolladora['id_desarrolladora'] ?>" <?= $desarrolladoraFiltro === (int) $desarrolladora['id_desarrolladora'] ? 'selected' : '' ?>><?= e($desarrolladora['nombre']) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Buscar</button>
                <a class="btn btn-outline-secondary" href="index.php" aria-label="Limpiar filtros">×</a></div>
        </div>
    </form>

    <div class="card tabla-card"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th scope="col">Título</th><th scope="col">Desarrolladora</th><th scope="col">Lanzamiento</th><th scope="col">Precio</th><th scope="col">Edad</th><th scope="col">Relaciones</th><th scope="col" class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php if (!$videojuegos): ?>
                <tr><td class="text-center text-secondary py-5" colspan="7">No se encontraron videojuegos con esos filtros.</td></tr>
            <?php else: foreach ($videojuegos as $juego): ?>
                <tr>
                    <td class="fw-semibold"><?= e($juego['titulo']) ?></td>
                    <td><?= e($juego['desarrolladora'] ?? 'Sin asignar') ?></td>
                    <td><?= e($juego['fecha_lanzamiento'] ? date('d/m/Y', strtotime($juego['fecha_lanzamiento'])) : '—') ?></td>
                    <td>$<?= number_format((float) $juego['precio'], 2, ',', '.') ?></td>
                    <td><span class="badge edad"><?= e($juego['clasificacion_edad'] ?? '—') ?></span></td>
                    <td class="text-secondary small"><?= (int) $juego['cantidad_generos'] ?> géneros · <?= (int) $juego['cantidad_plataformas'] ?> plataformas</td>
                    <td><div class="d-flex justify-content-end gap-2">
                        <a class="btn btn-sm btn-outline-primary" href="formulario.php?id=<?= (int) $juego['id_videojuego'] ?>">Editar</a>
                        <form method="post" action="eliminar.php" onsubmit="return confirm('¿Eliminar este videojuego? También se borrarán sus relaciones y reseñas.');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $juego['id_videojuego'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div></div>
    <p class="small text-secondary mt-3 mb-0">Los géneros y las plataformas se conservan en sus tablas relacionadas.</p>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
