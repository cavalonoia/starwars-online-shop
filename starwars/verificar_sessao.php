<?php
session_start();
header('Content-Type: application/json');

echo json_encode([
    'session_id' => session_id(),
    'usuario_logado' => isset($_SESSION['user_id']),
    'user_id' => $_SESSION['user_id'] ?? null,
    'todas_sessoes' => $_SESSION
]);
?>