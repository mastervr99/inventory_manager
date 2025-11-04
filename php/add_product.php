<?php
require 'config.php';
$message = "";

if ($_POST) {
    $id = $_POST['id'];
    $qte = (int)$_POST['qte'];

    $cmd = "CALL PGM(MYLIB/UPDSTOCK) PARM('$id' $qte)";
    system("QCMDEXC '$cmd' " . strlen($cmd));

    $message = "Stock mis à jour !";
}
?>
<!DOCTYPE html>
<html>
<head><title>Ajouter Stock</title></head>
<body>
    <h2>Ajouter du stock</h2>
    <p style="color:green"><?= $message ?></p>
    <form method="post">
        <label>ID Produit:</label>
        <input type="text" name="id" maxlength="10" required><br><br>
        <label>Quantité à ajouter:</label>
        <input type="number" name="qty" required><br><br>
        <button type="submit">Mettre à jour</button>
    </form>
    <a href="index.php">Retour</a>
</body>
</html>