<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <style>
        body { font-family: Arial; margin: 20px; background-color: #f9f9f9; }
        .form-container { max-width: 500px; background-color: white; padding: 20px; border: 1px solid #ddd; margin: 0 auto; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ddd; box-sizing: border-box; }
        textarea { resize: vertical; min-height: 80px; }
        .btn { padding: 10px 20px; margin-top: 20px; border: none; cursor: pointer; text-decoration: none; display: inline-block; border-radius: 4px; }
        .btn-submit { background-color: #2196F3; color: white; }
        .btn-cancel { background-color: #ddd; color: black; }
        .error-list { color: red; margin-bottom: 15px; padding: 10px; background-color: #ffcccc; border: 1px solid #ff0000; list-style: none; }
        .current-img { margin-top: 10px; max-width: 150px; border: 1px solid #ccc; display: block; }
        .preview { margin-top: 10px; max-width: 200px; display: none; border: 1px solid #ddd; }
        .img-label { font-size: 13px; color: #555; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Product</h2>
        
        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <label>Product Name *</label>
            <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}" required>

            <label>Product Type *</label>
            <select name="product_type_id" id="type_select" required onchange="filterBrands()">
                <option value="">--Select Type--</option>
                @foreach($product_types as $type)
                    <option value="{{ $type->id }}" {{ $product->product_type_id == $type->id ? 'selected' : '' }}>
                        {{ $type->type_name }}
                    </option>
                @endforeach
            </select>

            <label>Brand *</label>
            <select name="brand_id" id="brand_select" required>
                <option value="">--Select Brand--</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" data-type="{{ $brand->product_type_id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                        {{ $brand->brand_name }}
                    </option>
                @endforeach
            </select>

            <label>Description</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>

            <label>Current Image</label>
            @if($product->picture)
                <img src="data:image/jpeg;base64,{{ base64_encode($product->picture) }}" class="current-img">
                <div class="img-label">Kasalukuyang litrato sa database</div>
            @else
                <div class="img-label" style="color: red;">Walang litratong naka-save.</div>
            @endif

            <label>Change Image (Optional)</label>
            <input type="file" name="picture" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImage(this)">
            <img id="preview" class="preview">

            <div>
                <button type="submit" class="btn btn-submit">Update Product</button>
                <a href="{{ route('products.index') }}" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        // Pinapatakbo ito pagka-load ng page para ma-filter ang brands base sa saved Type
        window.onload = function() {
            filterBrands(false); // false para hindi ma-reset ang selected brand sa simula
        };

        function filterBrands(resetSelection = true) {
            const typeId = document.getElementById('type_select').value;
            const options = document.getElementById('brand_select').getElementsByTagName('option');
            
            for (let i = 0; i < options.length; i++) {
                const brandType = options[i].getAttribute('data-type');
                if (brandType === typeId || options[i].value === "") {
                    options[i].style.display = 'block';
                } else {
                    options[i].style.display = 'none';
                }
            }

            if(resetSelection) {
                document.getElementById('brand_select').value = "";
            }
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.getElementById('preview');
                    img.src = e.target.result;
                    img.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>