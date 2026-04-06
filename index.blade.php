<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        .header {
            background-color: white;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            padding: 8px 15px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-add {
            background-color: #4CAF50;
            color: white;
        }
        .btn-edit {
            background-color: #2196F3;
            color: white;
            margin-right: 5px;
        }
        .btn-delete {
            background-color: #f44336;
            color: white;
            border: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th {
            background-color: #f2f2f2;
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        td {
            padding: 12px;
            border: 1px solid #ddd;
            vertical-align: middle;
        }
        .img-small {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #eee;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Product Management System</h1>
        <a href="{{ route('products.create') }}" class="btn btn-add">Add Product</a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Type</th>
                <th>Brand</th>
                <th>Description</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>
                        @if($product->picture)
                            <img src="data:image/jpeg;base64,{{ base64_encode($product->picture) }}" class="img-small" alt="Product Image">
                        @else
                            <span style="color: #999;">No Image</span>
                        @endif
                    </td>
                    <td><strong>{{ $product->product_name }}</strong></td>
                    <td>{{ $product->type->type_name ?? 'N/A' }}</td>
                    <td>{{ $product->brand->brand_name ?? 'N/A' }}</td>
                    <td>{{ Str::limit($product->description, 50) }}</td>
                    <td>{{ $product->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="display: flex;">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-edit">Edit</a>

                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">No products found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>