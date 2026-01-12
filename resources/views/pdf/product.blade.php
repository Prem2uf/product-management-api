<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Product Details - {{ $product->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 28px;
        }
        .product-info {
            margin-bottom: 30px;
        }
        .product-info h2 {
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .product-description {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .brands-section {
            margin-bottom: 30px;
        }
        .brands-section h3 {
            color: #007bff;
            margin-bottom: 20px;
        }
        .brand-item {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fff;
        }
        .brand-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .brand-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        .brand-price {
            font-size: 16px;
            font-weight: bold;
            color: #28a745;
        }
        .brand-detail {
            color: #666;
            line-height: 1.5;
        }
        .brand-image {
            margin-top: 10px;
        }
        .brand-image img {
            max-width: 100px;
            max-height: 100px;
            border-radius: 5px;
        }
        .total-section {
            background-color: #007bff;
            color: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .total-section h3 {
            margin: 0;
            font-size: 24px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Product Details</h1>
        <p>Generated on {{ date('F j, Y, g:i a') }}</p>
    </div>

    <div class="product-info">
        <h2>{{ $product->name }}</h2>
        <div class="product-description">
            <strong>Description:</strong><br>
            {{ $product->description }}
        </div>
    </div>

    <div class="brands-section">
        <h3>Brand Details ({{ $brands->count() }} {{ $brands->count() == 1 ? 'Brand' : 'Brands' }})</h3>
        
        <table>
            <thead>
                <tr>
                    <th>Brand Name</th>
                    <th>Detail</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($brands as $brand)
                <tr>
                    <td><strong>{{ $brand->name }}</strong></td>
                    <td>{{ $brand->detail }}</td>
                    <td>${{ number_format($brand->price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @foreach($brands as $brand)
        <div class="brand-item">
            <div class="brand-header">
                <div class="brand-name">{{ $brand->name }}</div>
                <div class="brand-price">${{ number_format($brand->price, 2) }}</div>
            </div>
            <div class="brand-detail">
                <strong>Detail:</strong> {{ $brand->detail }}
            </div>
            @if($brand->image)
            <div class="brand-image">
                <strong>Image:</strong> {{ $brand->image }}
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <div class="total-section">
        <h3>Total Price: ${{ number_format($total_price, 2) }}</h3>
        <p>Sum of all brand prices</p>
    </div>

    <div class="footer">
        <p>This document was generated automatically by the Product Management System</p>
        <p>Product ID: {{ $product->id }} | Generated at {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>