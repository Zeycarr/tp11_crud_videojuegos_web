<?php
declare(strict_types=1);
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
validar_csrf();
$accion = (string) ($_POST['accion'] ?? '');
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;
$titulo = trim((string) ($_POST['titulo'] ?? ''));
$fecha = trim((string) ($_POST['fecha_lanzamiento'] ?? ''));
$precio = str_replace(',', '.', trim((string) ($_POST['precio'] ?? '')));
$edad = trim((string) ($_POST['clasificacion_edad'] ?? ''));
$idDesarrolladora = filter_input(INPUT_POST, 'id_desarrolladora', FILTER_VALIDATE_INT) ?: null;
$formulario = $accion === 'editar' && $id ? 'formulario.php?id=' . $id : 'formulario.php';

$fallar = static function (string $mensaje) use ($formulario): never {
    $_SESSION['form_error'] = $mensaje;
    $_SESSION['old'] = [
        'titulo' => trim((string) ($_POST['titulo'] ?? '')),
        'fecha_lanzamiento' => trim((string) ($_POST['fecha_lanzamiento'] ?? '')),
        'precio' => trim((string) ($_POST['precio'] ?? '')),
        'clasificacion_edad' => trim((string) ($_POST['clasificacion_edad'] ?? '')),
        'id_desarrolladora' => trim((string) ($_POST['id_desarrolladora'] ?? '')),
    ];
    header('Location: ' . $formulario); exit;
};

if (!in_array($accion, ['crear', 'editar'], true) || ($accion === 'editar' && !$id)) { $fallar('La operación solicitada no es válida.'); }
if ($titulo === '' || mb_strlen($titulo) > 150) { $fallar('El título es obligatorio y admite hasta 150 caracteres.'); }
if (!preg_match('/^\d{1,6}(?:\.\d{1,2})?$/', $precio)) { $fallar('Ingresá un precio válido de hasta 999.999,99.'); }
if ($edad !== '' && mb_strlen($edad) > 10) { $fallar('La clasificación admite hasta 10 caracteres.'); }
if ($fecha !== '') {
    $fechaValida = DateTime::createFromFormat('!Y-m-d', $fecha);
    if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha) { $fallar('La fecha de lanzamiento no es válida.'); }
}
if ($idDesarrolladora !== null) {
    $comprobar = $pdo->prepare('SELECT 1 FROM desarrolladoras WHERE id_desarrolladora = ?');
    $comprobar->execute([$idDesarrolladora]);
    if (!$comprobar->fetchColumn()) { $fallar('La desarrolladora seleccionada no existe.'); }
}

try {
    $datos = [$titulo, $fecha ?: null, $precio, $edad ?: null, $idDesarrolladora];
    if ($accion === 'crear') {
        $consulta = $pdo->prepare('INSERT INTO videojuegos (titulo, fecha_lanzamiento, precio, clasificacion_edad, id_desarrolladora) VALUES (?, ?, ?, ?, ?)');
        $consulta->execute($datos);
        guardar_flash('El videojuego se agregó correctamente.');
    } else {
        $consulta = $pdo->prepare('UPDATE videojuegos SET titulo = ?, fecha_lanzamiento = ?, precio = ?, clasificacion_edad = ?, id_desarrolladora = ? WHERE id_videojuego = ?');
        $consulta->execute([...$datos, $id]);
        guardar_flash('Los cambios se guardaron correctamente.');
    }
} catch (PDOException $error) {
    $fallar('No se pudo guardar el videojuego. Revisá los datos e intentá nuevamente.');
}
header('Location: index.php');
