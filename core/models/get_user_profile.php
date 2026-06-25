<?php
// Devuelve en $profile los datos del usuario autenticado.
// Requiere que la sesión y la conexión ($con) ya estén disponibles.

$profile = [
    'nombre_completo' => $_SESSION['nombre_completo'] ?? null,
    'nombre_usuario' => $_SESSION['username'] ?? null,
    'rol' => $_SESSION['rol'] ?? null,
    'departamento' => $_SESSION['departamento'] ?? null,
    'fecha_creacion' => $_SESSION['fecha_creacion'] ?? null,
];

$user_id = $_SESSION['user_id'] ?? null;
if ($user_id && (empty($profile['nombre_completo']) || empty($profile['rol']) || empty($profile['fecha_creacion']) || empty($profile['departamento']))) {
    $stmt = $con->prepare("SELECT u.nombre_completo, u.nombre_usuario, u.fecha_creacion, r.nombre_rol, d.nombre_departamento FROM usuarios u LEFT JOIN roles r ON u.id_rol = r.id_rol LEFT JOIN departamentos d ON u.id_departamento = d.id_departamento WHERE u.id_usuario = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) {
            $row = $res->fetch_assoc();
            $profile['nombre_completo'] = $row['nombre_completo'] ?? $profile['nombre_completo'];
            $profile['nombre_usuario'] = $row['nombre_usuario'] ?? $profile['nombre_usuario'];
            $profile['rol'] = $row['nombre_rol'] ?? $profile['rol'];
            $profile['departamento'] = $row['nombre_departamento'] ?? $profile['departamento'];
            $profile['fecha_creacion'] = $row['fecha_creacion'] ?? $profile['fecha_creacion'];

            // Actualizar sesión para evitar futuras consultas
            $_SESSION['nombre_completo'] = $profile['nombre_completo'];
            $_SESSION['username'] = $profile['nombre_usuario'];
            $_SESSION['rol'] = $profile['rol'];
            $_SESSION['departamento'] = $profile['departamento'];
            $_SESSION['fecha_creacion'] = $profile['fecha_creacion'];
        }
        $stmt->close();
    }
}
