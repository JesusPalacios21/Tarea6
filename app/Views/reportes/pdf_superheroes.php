<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2><?= esc($titulo) ?></h2>
    <table>
        <thead>
            <tr>
                <th>Superhéroe</th>
                <th>Nombre real</th>
                <th>Género</th>
                <th>Editorial</th>
                <th>Raza</th>
                <th>Altura (cm)</th>
                <th>Peso (kg)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($heroes as $h): ?>
                <tr>
                    <td><?= esc($h['superhero_name']) ?></td>
                    <td><?= esc($h['full_name']) ?></td>
                    <td><?= esc($h['gender']) ?></td>
                    <td><?= esc($h['publisher_name']) ?></td>
                    <td><?= esc($h['race']) ?></td>
                    <td><?= esc($h['height_cm']) ?></td>
                    <td><?= esc($h['weight_kg']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
