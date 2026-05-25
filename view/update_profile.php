<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['user_id'])) { exit; }

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_nom = htmlspecialchars($_POST['nom']);
    
    $photo_name = $_POST['old_photo'];
    
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['avatar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $photo_name = "user_" . $user_id . "_" . time() . "." . $ext;
            $destination = "../assets/players/" . $photo_name;
            
            move_uploaded_file($_FILES['avatar']['tmp_name'], $destination);
        }
    }

    $stmt = $cnx->prepare("UPDATE users SET nom = ?, photo = ? WHERE id = ?");
    if ($stmt->execute([$new_nom, $photo_name, $user_id])) {
        $_SESSION['user_nom'] = $new_nom;
        header("Location: profile.php?success=1");
    } else {
        header("Location: profile.php?error=1");
    }
}