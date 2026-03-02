<!DOCTYPE html>
<html>
<head>
    <title>Add Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Transaction</h2>

<form method="post" action="create.php">
    Item: <input type="text" name="item" required><br>
    Price: <input type="number" step="0.01" name="price" required><br>
    Quantity: <input type="number" name="qty" required><br>
    <button type="submit">Save</button>
</form>

<a href="Read.php">View Transactions</a>
</body>
</html>