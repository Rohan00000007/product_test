<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }
        img {
            width: 60px;
        }
    </style>
</head>
<body>

<h2>All Products</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Price</th>
            <th>Category</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    <img src="{{ $product->image }}" alt="">
                </td>
                <td>{{ $product->title }}</td>
                <td>₹ {{ $product->price }}</td>
                <td>{{ $product->category }}</td>
                <td>
                    {{ $product->status ? 'Active' : 'Inactive' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No products found</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
