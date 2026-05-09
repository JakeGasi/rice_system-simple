<!DOCTYPE html>
<html>
<head>
    <title>Edit Rice</title>
</head>
<body>

<h1>Edit Rice</h1>

<form action="{{ route('rices.update', $rice->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Rice Name:</label><br>
    <input type="text" name="name" value="{{ $rice->name }}"><br><br>

    <label>Price Per Kg:</label><br>
    <input type="number" step="0.01" name="price_per_kg" value="{{ $rice->price_per_kg }}"><br><br>

    <label>Stock Quantity:</label><br>
    <input type="number" name="stock_quantity" value="{{ $rice->stock_quantity }}"><br><br>

    <label>Description:</label><br>
    <textarea name="description">{{ $rice->description }}</textarea><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="{{ route('rices.index') }}">Back</a>

</body>
</html>
