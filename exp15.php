<?php
$players = array(
    "Adrian Luna" => 80000000,
    "Amrinder Singh" => 50000000,
    "Andre Jay Green" => 60000000,
    "Momo Yansane" => 55000000,
    "James Bolton" => 45000000,
    "Mohammad Yasir" => 35000000,
    "Sahil Tavora" => 30000000,
    "Mohammed Sanan" => 25000000,
    "Korou Singh" => 20000000,
    "Nebojsa Kosovic" => 40000000
);

// Sort salary in descending order
arsort($players);
?>

<html>
<head>
<title>Kerala Blasters Players</title>

<style>
body {
    background: linear-gradient(to right, #ffe082, #ffcc80);
    font-family: Arial;
}

h2 {
    text-align: center;
    color: #ff6f00;
    margin-top: 40px;
}

table {
    background: white;
    margin: 30px auto;
    border-collapse: collapse;
    width: 60%;
    box-shadow: 0px 4px 12px gray;
}

th {
    background: #ff6f00;
    color: white;
    padding: 15px;
}

td {
    padding: 12px;
    text-align: center;
}

tr:nth-child(even) {
    background: #fff3e0;
}

tr:hover {
    background: #ffe0b2;
}
</style>
</head>

<body>

<h2>⚽ Kerala Blasters FC Players Salary</h2>

<table border="1">

<tr>
<th>Sl No</th>
<th>Player Name</th>
<th>Salary (Rs.)</th>
</tr>

<?php
$i = 1;

foreach($players as $name => $salary)
{
?>

<tr>
<td><?php echo $i; ?></td>
<td><?php echo htmlspecialchars($name); ?></td>
<td><?php echo number_format($salary); ?></td>
</tr>

<?php
$i++;
}
?>

</table>

</body>
</html>

