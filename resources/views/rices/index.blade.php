<!DOCTYPE html>
<html>
<head>
    <title>Rice Management System</title>
    <style>
        body {
            font-family: Arial;
            background: #f3f4f6;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 90%;
            margin: auto;
        }

        h1 {
            color: #1f2937;
        }

        a, button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .add {
            background: #16a34a;
            color: white;
        }

        .edit {
            background: #2563eb;
            color: white;
        }

        .delete {
            background: #dc2626;
            color: white;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th {
            background: #111827;
            color: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .success {
            color: green;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Rice Management System</h1>

    <a href="{{ route('rices.create') }}" class="add">Add Rice</a>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <th>Rice Name</th>
            <th>Price Per Kg</th>
            <th>Stock Quantity</th>
            <th>Description</th>
            <th>Action</th>
        </tr>

        @foreach($rices as $rice)
        <tr>
            <td>{{ $rice->id }}</td>
            <td>{{ $rice->name }}</td>
            <td>₱{{ $rice->price_per_kg }}</td>
            <td>{{ $rice->stock_quantity }} kg</td>
            <td>{{ $rice->description }}</td>
            <td>
                <a href="{{ route('rices.edit', $rice->id) }}" class="edit">Edit</a>

                <form action="{{ route('rices.destroy', $rice->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="delete" onclick="return confirm('Delete this rice?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
