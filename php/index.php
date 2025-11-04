<?php require 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventaire - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Gestion de Stock</h1>
    <a href="ajouter.php">+ Ajouter du stock</a>
    <table border="1">
        <tr><th>ID</th><th>Produit</th><th>Qté</th><th>Prix</th><th>Dernière MAJ</th></tr>
        <?php
        $result = odbc_exec($conn, "SELECT * FROM MYLIB.INVENTORY ORDER BY NAME");
        while ($row = odbc_fetch_array($result)) {
            echo "<tr>
                <td>{$row['IDPROD']}</td>
                <td>{$row['NAME']}</td>
                <td>{$row['QUANTITY']}</td>
                <td>" . number_format($row['PRICE'], 2) . " €</td>
                <td>{$row['DATEMAJ']}</td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>