<?php
$podlozky = [
    [
        "nazev"     => "f",
        "autor"     => "autor",
        "rok"       => 123,
        "kategorie" => "komedie"
    ],
    [
        "nazev"     => "v",
        "autor"     => "qppqpqpqpqpqpq",
        "rok"       => 456,
        "kategorie" => "neco"
    ],
    [
        "nazev"     => "w",
        "autor"     => "autor",
        "rok"       => 789,
        "kategorie" => "komedie"
    ],
    [
        "nazev"     => "a",
        "autor"     => "lylylylylylyl",
        "rok"       => 16,
        "kategorie" => "komedie"
    ],
    [
        "nazev"     => "h",
        "autor"     => "rllrlrlrlr",
        "rok"       => 489,
        "kategorie" => "neco"
    ],
];

$hledani = isset($_GET["hledani"]) ? $_GET["hledani"] : "";
$kategorie = isset($_GET["kategorie"]) ? $_GET["kategorie"] : "";

if (isset($_POST["formik"])) {

    $novy = [
        "nazev" => $_POST["nazev"] ?? "",
        "autor" => $_POST["autor"] ?? "",
        "rok" => (int)($_POST["rok"] ?? 0),
        "kategorie" => $_POST["kategorie"] ?? ""
    ];

    $podlozky[] = $novy;
}
?>

<!doctype html>
<html lang="cs">
<head>
  <meta charset="utf-8">
  <title>phphphphphphp</title>
</head>
<body>
    <form method="$_GET">
    hledat:
    <input type="text" name="hledani" value="<?php echo htmlspecialchars($hledani); ?>">
    kategorie:
    <select name="kategorie">
        <option value="">vsechno</option>
        <option value="komedie"<?php if ($kategorie === "komedie"); ?>>komedie</option>
        <option value="neco"<?php if ($kategorie === "neco"); ?>>neco</option>
    </select>
    <button type="submit">hledat</button>
    </form>

    <form method="post">
    nazev: <input type="text" name="nazev" required>
    autor: <input type="text" name="autor" required>
    rok: <input type="number" name="rok" min="0" required>
    kategorie:
    <select name="kategorie">
        <option value="komedie">komedie</option>
        <option value="neco">neco</option>
    </select>
    <button type="submit" name="formik">pridat</button>
</form>

  <table>
    <tr>
        <th>Název</th>
        <th>Autor</th>
        <th>Rok</th>
        <th>Kategorie</th>
    </tr>
    <?php foreach ($podlozky as $podlozka): ?>
        <?php 
        if(
        ($hledani == "" || 
        (strpos(strtolower($podlozka["autor"]),strtolower($hledani))!== false) ||
        (strpos(strtolower($podlozka["nazev"]),strtolower($hledani))!== false) )&&
        (
        $kategorie == "" || 
        (strpos(strtolower($podlozka["kategorie"]),strtolower($kategorie))!== false)
        )
        ):
        ?>
    <tr>
      <td><?= $podlozka["nazev"];?></td>
      <td><?= $podlozka["autor"];?></td>
      <td><?= $podlozka["rok"];?></td>
      <td><?= $podlozka["kategorie"];?></td>
    </tr>
    <?php endif ?>
    <?php endforeach; ?>
  </table>

  <style>
    table {
    font-family: Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 100%;
    }

    td, th {
    border: 1px solid #ddd;
    padding: 8px;
    }

    tr:nth-child(even){background-color: #f2f2f2;}

    tr:hover {background-color: #ddd;}

    th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #04AA6D;
    color: white;
    }

    form {
    border-radius: 5px;
    background-color: #f2f2f2;
    padding: 20px;
    width: 50%;
    }

    input, select{
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    }

    button{
    width: 100%;
    background-color: #4CAF50;
    color: white;
    padding: 14px;
    margin: 8px 0;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    }

    button:hover {
    background-color: #45a049;
    }
</style>
</body>
</html>
