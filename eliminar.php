<?php
declare(strict_types=1);
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
validar_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    guardar_flash('No se recibió un videojuego válido.', 'warning');
    header('Location: index.php'); exit;
}
try {
    $consulta = $pdo->prepare('DELETE FROM videojuegos WHERE id_videojuego = ?');
    $consulta->execute([$id]);
    guardar_flash($consulta->rowCount() ? 'El videojuego se eliminó correctamente.' : 'El videojuego ya no existe.', $consulta->rowCount() ? 'success' : 'warning');
} catch (PDOException $error) {
    guardar_flash('No se pudo eliminar el videojuego.', 'danger');
}
header('Location: index.php');
