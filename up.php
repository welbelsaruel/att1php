<?php
function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function upload_foto(string $campo, string $dir = 'uploads'): ?string {

    if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    
    if ($_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $temp = $_FILES[$campo]['tmp_name'];
    $nome_original = basename($_FILES[$campo]['name']);
    $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));
    
    $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($extensao, $extensoes_permitidas)) {
        return null;
    }
    
    $novo_nome = $dir . '/' . uniqid('img_', true) . '.' . $extensao;
    
    if (move_uploaded_file($temp, $novo_nome)) {
        return $novo_nome;
    }
    
    return null;
}
?>