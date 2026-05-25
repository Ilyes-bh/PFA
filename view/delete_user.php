<?php
// view/delete_user.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$allowed_roles = ['admin', 'super_admin'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: index.php");
    exit;
}

include("../config/database.php");

$id_to_delete = $_GET['id'] ?? null;

if (!$id_to_delete || $id_to_delete == $_SESSION['user_id']) {
    header("Location: admin_dashboard.php?page=users&error=invalid");
    exit;
}

try {
    $cnx->beginTransaction();

    // 💥 SALA7NA HNA: player1 et player2 direct kima fil structure database mte3ek exactly!
    $stmtMatches = $cnx->prepare("DELETE FROM matches WHERE player1 = ? OR player2 = ?");
    $stmtMatches->execute([$id_to_delete, $id_to_delete]);

    // 2. Supprimer l'utilisateur mel table users
    $stmtUser = $cnx->prepare("DELETE FROM users WHERE id = ?");
    $stmtUser->execute([$id_to_delete]);

    $cnx->commit();
    header("Location: admin_dashboard.php?page=users&success=deleted");
    exit;
} catch (Exception $e) {
    $cnx->rollBack();
    // Debug option line ken t7eb tchouf l'erreur exact: die($e->getMessage());
    header("Location: admin_dashboard.php?page=users&error=db_error");
    exit;
}