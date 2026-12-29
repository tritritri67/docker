<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Docker Lab</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 400px; }
        th, td { border: 1px solid #ccc; padding: 10px; }
        th { background: #eeeeee; }
    </style>
</head>
<body>

<h1>Docker Compose Lab</h1>

<h2>MySQL</h2>

<?php
$mysql = mysqli_connect('db', 'user', 'test', 'myDb');
$result = mysqli_query($mysql, "SELECT * FROM Person");

echo '<table><tr><th>ID</th><th>Name</th></tr>';

while ($row = mysqli_fetch_row($result)) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($row[0]) . '</td>';
    echo '<td>' . htmlspecialchars($row[1]) . '</td>';
    echo '</tr>';
}

echo '</table>';
mysqli_close($mysql);
?>

<h2>PostgreSQL</h2>

<?php
$pg = pg_connect("host=postgresql port=5432 dbname=pgdb user=pguser password=pgtest");
$result = pg_query($pg, "SELECT * FROM person");

echo '<table><tr><th>ID</th><th>Name</th></tr>';

while ($row = pg_fetch_assoc($result)) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($row['id']) . '</td>';
    echo '<td>' . htmlspecialchars($row['name']) . '</td>';
    echo '</tr>';
}

echo '</table>';
pg_close($pg);
?>

</body>
</html>
