<?php
$servidor = "sqlXXX.infinityfree.com";   
$banco    = "if0_XXXXXXXX_petshop";      
$usuario  = "if0_XXXXXXXX";              
$senha    = "SUA_SENHA_AQUI";            


try {
    $db = new PDO("mysql:host=" . $servidor . ";dbname=" . $banco . ";charset=utf8mb4", $usuario, $senha);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $ex) {
    exit("Erro ao conectar ao banco: " . $ex->getMessage());
}



function h($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
}

function fmt($valor) {
    if ($valor === null || $valor === "") {
        return '<em class="text-muted">não informado</em>';
    }
    return h($valor);
}

function so_numeros($texto) {
    return preg_replace("/[^0-9]/", "", $texto);
}

function vazio_para_null($valor) {
    if ($valor === "") {
        return null;
    }
    return $valor;
}
?>
