<?php
$archivo = "avisos.txt";

// Publicar un aviso
if (isset($_POST['tema']) && isset($_POST['texto'])) {
    $tema  = trim($_POST['tema']);
    $texto = trim($_POST['texto']);

    if ($tema != "" && $texto != "") {
        $linea = date("d/m/Y H:i") . " | " . $tema . " | " . $texto . PHP_EOL;
        file_put_contents($archivo, $linea, FILE_APPEND);
    }
}

// Leer los avisos
$avisos = array();
if (file_exists($archivo)) {
    $avisos = file($archivo, FILE_IGNORE_NEW_LINES);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Avisos</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 20px; }
        .bloque { background: #fff; max-width: 700px; margin: auto; padding: 20px; }
        h2 { color: #1b6b3a; }
        .aviso { border-left: 5px solid #1b6b3a; background: #fafafa; padding: 10px 14px; margin-bottom: 10px; }
        input, select, textarea { width: 100%; padding: 6px; margin: 4px 0 10px; box-sizing: border-box; }
        button { background: #1b6b3a; color: #fff; border: 0; padding: 10px 18px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="bloque">
        <h2>Publicar aviso</h2>
        <form method="post">
            <label>Tema:</label>
            <select name="tema">
                <option value="Maestros">Maestros</option>
                <option value="Equipo dañado">Equipo dañado</option>
            </select>

            <label>Texto del aviso:</label>
            <textarea name="texto" rows="3"></textarea>

            <button type="submit">Publicar</button>
        </form>

        <h2>Avisos publicados</h2>
        <?php if (count($avisos) == 0) { ?>
            <p>Todavía no hay avisos.</p>
        <?php } else { ?>
            <?php foreach ($avisos as $a) { ?>
                <div class="aviso"><?php echo htmlspecialchars($a); ?></div>
            <?php } ?>
        <?php } ?>
    </div>
</body>
</html>