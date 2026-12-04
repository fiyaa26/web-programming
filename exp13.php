
<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $number = $_POST['number'];
    $units = $_POST['units'];
    $category = $_POST['category'];

    // Calculate electricity bill
    if($category == "Domestic")
    {
        if($units <= 50)
            $bill = $units * 3.35;
        else if($units <= 100)
            $bill = 50 * 3.35 + ($units - 50) * 4.25;
        else
            $bill = 50 * 3.35 + 50 * 4.25 + ($units - 100) * 5.35;

        $fixed = 50;
    }
    else if($category == "LT-IV(A)")
    {
        $bill = $units * 5.90;
        $fixed = 140;
    }
    else
    {
        $bill = $units * 6.25;
        $fixed = 420;
    }

    $total = $bill + $fixed;

    $due = date("d-m-Y", strtotime("+15 days"));
    $disconnect = date("d-m-Y", strtotime("+25 days"));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill</title>
</head>

<body style="background-color:#f5f0e6; font-family:Arial;">

<div style="background:white; width:350px; margin:40px auto; padding:20px;">

<h2>Electricity Bill</h2>

<form method="POST">

Consumer Name:
<input type="text" name="name" required>
<br><br>

Consumer Number:
<input type="text" name="number" required>
<br><br>

Category:
<select name="category">
    <option value="Domestic">Domestic</option>
    <option value="LT-IV(A)">LT-IV(A)</option>
    <option value="HT-I(A)">HT-I(A)</option>
</select>
<br><br>

Units Consumed:
<input type="number" name="units" min="0" step="0.01" required>
<br><br>

<button type="submit" name="submit">
Generate Bill
</button>

</form>

<?php
if(isset($_POST['submit']))
{
?>

<hr>

<h3>Bill Details</h3>

Consumer Name: <?php echo htmlspecialchars($name); ?>
<br><br>

Consumer Number: <?php echo htmlspecialchars($number); ?>
<br><br>

Category: <?php echo htmlspecialchars($category); ?>
<br><br>

Units: <?php echo $units; ?>
<br><br>

Energy Charge: Rs. <?php echo number_format($bill,2); ?>
<br><br>

Fixed Charge: Rs. <?php echo number_format($fixed,2); ?>
<br><br>

<b>Total Bill: Rs. <?php echo number_format($total,2); ?></b>

<br><br>

Due Date: <?php echo $due; ?>
<br><br>

Disconnection Date: <?php echo $disconnect; ?>

<?php
}
?>

</div>
</body>
</html>

