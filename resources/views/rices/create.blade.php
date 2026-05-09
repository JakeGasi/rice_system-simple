<!DOCTYPE html>
<html>
<head>
    <title>Add Rice</title>
</head>
<body>

<h1>Add Rice</h1>

<form action="{{ route('rices.store') }}" method="POST">
    @csrf

    <label>Rice Name:</label><br>
    <input type="text" name="name"><br><br>

    <label>Price Per Kg:</label><br>
    <input type="number" step="0.01" name="price_per_kg"><br><br>

    <label>Stock Quantity:</label><br>
    <input type="number" name="stock_quantity"><br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Save</button>
</form>

<br>
<a href="{{ route('rices.index') }}">Back</a>

</body>
</html>
