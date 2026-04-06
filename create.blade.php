<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <style>
        body { font-family: Arial; margin: 20px; background-color: #f9f9f9; }
        .form-container { max-width: 500px; background-color: white; padding: 20px; border: 1px solid #ddd; margin: 0 auto; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ddd; box-sizing: border-box; }
        textarea { resize: vertical; min-height: 80px; }
        .btn { padding: 10px 20px; margin-top: 20px; border: none; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-submit { background-color: #4CAF50; color: white; }
        .btn-cancel { background-color: #ddd; color: black; }
        .error-list { color: red; margin-bottom: 15px; padding: 10px; background-color: #ffcccc; border: 1px solid #ff0000; list-style: none; }
        .preview { margin-top: 10px; max-width: 200px; display: none; border: 1px solid #ddd; }
        .preview-label { font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add New Product</h2>
        
        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf <label>Product Name *</label>
            <input type="text" name="product_name" value="{{ old('product_name') }}" required>

            <label>Product Type *</label>
            <select name="product_type_id" id="type_select" required onchange="filterBrands()">
                <option value="">--Select Type--</option>
                @foreach($product_types as $type)
                    <option value="{{ $type->id }}">{{ $type->type_name }}</option>
                @endforeach
            </select>

            <label>Brand *</label>
            <select name="brand_id" id="brand_select" required>
                <option value="">--Select Brand--</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" data-type="{{ $brand->product_type_id }}">
                        {{ $brand->brand_name }}
                    </option>
                @endforeach
            </select>

            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>

            <label>Product Image (Optional)</label>
            <input type="file" name="picture" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImage(this)">
            <div class="preview-label">Supported: JPEG, PNG, GIF, WebP (Max 5MB)</div>
            <img id="preview" class="preview">

            <div>
                <button type="submit" class="btn btn-submit">Add Product</button>
                <a href="{{ route('products.index') }}" class="btn btn-cancel">