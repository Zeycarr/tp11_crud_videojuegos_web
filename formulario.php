<?php
declare(strict_types=1);
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$juego = ['titulo' => '', 'fecha_lanzamiento' => '', 'precio' => '', 'clasificacion_edad' => '', 'id_desarrolladora' => ''];
if ($id !== null) {
    $consulta = $pdo->prepare('SELECT * FROM videojuegos WHERE id_videojuego = ?');
    $consulta->execute([$id]);
    $encontrado = $consulta->fetch();
    if (!$encontrado) {
        guardar_flash('El videojuego solicitado no existe.', 'warning');
        header('Location: index.php'); exit;
    }
    $juego = $encontrado;
}
$error = $_SESSION['form_error'] ?? null;
unset($_SESSION['form_error']);
if (!empty($_SESSION['old'])) {
    $juego = array_merge($juego, $_SESSION['old']);
    unset($_SESSION['old']);
}
$desarrolladoras = $pdo->query('SELECT id_desarrolladora, nombre FROM desarrolladoras ORDER BY nombre')->fetchAll();
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id ? 'Editar' : 'Agregar' ?> videojuego · Catálogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/estilos.css" rel="stylesheet"></head>
<body><nav class="navbar navbar-dark barra"><div class="container"><a class="navbar-brand fw-semibold" href="index.php">🎮 Catálogo de videojuegos</a></div></nav>
<main class="container py-4 py-lg-5" style="max-width: 850px"><a href="index.php" class="text-decoration-none">← Volver al catálogo</a>
    <div class="mt-4 mb-4"><p class="text-uppercase text-primary fw-semibold small mb-1">Ficha del catálogo</p><h1 class="h2"><?= $id ? 'Editar videojuego' : 'Agregar videojuego' ?></h1></div>
    <form class="card card-body filtro p-4 p-lg-5" method="post" action="guardar.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="accion" value="<?= $id ? 'editar' : 'crear' ?>">
        <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
        <div class="row g-3">
            <div class="col-12"><label class="form-label" for="titulo">Título <span class="text-danger">*</span></label><input class="form-control" id="titulo" name="titulo" maxlength="150" required value="<?= e($juego['titulo']) ?>"></div>
            <div class="col-md-6"><label class="form-label" for="id_desarrolladora">Desarrolladora</label><select class="form-select" id="id_desarrolladora" name="id_desarrolladora"><option value="">Sin asignar</option><?php foreach ($desarrolladoras as $d): ?><option value="<?= (int) $d['id_desarrolladora'] ?>" <?= (string) ($juego['id_desarrolladora'] ?? '') === (string) $d['id_desarrolladora'] ? 'selected' : '' ?>><?= e($d['nombre']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label" for="fecha_lanzamiento">Fecha de lanzamiento</label><input class="form-control" type="date" id="fecha_lanzamiento" name="fecha_lanzamiento" value="<?= e($juego['fecha_lanzamiento'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label" for="precio">Precio (ARS o moneda configurada) <span class="text-danger">*</span></label><input class="form-control" inputmode="decimal" id="precio" name="precio" required value="<?= e($juego['precio']) ?>" placeholder="0,00"><div class="form-text">Ingresá un valor entre 0 y 999.999,99.</div></div>
            <div class="col-md-6"><label class="form-label" for="clasificacion_edad">Clasificación por edad</label><select class="form-select" id="clasificacion_edad" name="clasificacion_edad"><option value="">Sin especificar</option><?php foreach (['ATP', '3+', '7+', '10+', '12+', '13+', '16+', '18+'] as $edad): ?><option value="<?= e($edad) ?>" <?= ($juego['clasificacion_edad'] ?? '') === $edad ? 'selected' : '' ?>><?= e($edad) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4"><a href="index.php" class="btn btn-outline-secondary">Cancelar</a><button class="btn btn-primary px-4" type="submit">Guardar videojuego</button></div>
    </form>
    <p class="small text-secondary mt-3">Los géneros, plataformas y reseñas se administran desde sus tablas relacionadas.</p>
</main></body></html>
