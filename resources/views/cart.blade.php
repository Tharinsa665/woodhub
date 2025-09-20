<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cart - WoodHub</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  <style>
    body {
      background-image: url('{{ asset('images/bloor.jpg') }}');
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-position: center;
    }

    .container {
      background-color: rgba(227, 214, 214, 0.9);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.4);
      width: 50%;
      height: 100%;
      
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  @include('layouts.navbar')

<!-- Cart Section -->
<div class="container my-5">
  <h2 class="mb-4">Your Cart</h2>

  <!-- Product Add Form -->
  <form id="add-form" class="row g-3 mb-4">
    <div class="col-md-4">
      <select class="form-select" id="product-name" required>
        <option value="" disabled selected>Select Product</option>
        
        <option value="Queen Size Upholstered Bed" data-price="90000">Queen Size Upholstered Bed</option>
        <option value="King size storage bed" data-price="95000">King size storage bed</option>
        <option value="Single Bed" data-price="60000">Single Bed</option>
        <option value="Canopy Bed" data-price="90000">Canopy Bed</option>
        <option value="Double Bed" data-price="80000">Double Bed</option>
        <option value="Classic wooden Bed" data-price="75000">Classic wooden Bed</option>
        <option value="Accent chair" data-price="1000">Accent chair</option>
        <option value="Rocking chair" data-price="80000">Rocking chair</option>
        <option value="Folding wooden chair" data-price="80000">Folding wooden chair</option>
        
      </select>
    </div>
    <div class="col-md-2">
      <input type="number" class="form-control" id="product-qty" placeholder="Qty" min="1" value="1" required>
    </div>
    <div class="col-md-2">
      <input type="text" class="form-control" id="product-price" placeholder="Price" readonly>
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-dark">Add to Cart</button>
    </div>
  </form>

  <!-- Cart Items -->
  <div class="cart-items" id="cart-items"></div>

  <!-- Total -->
  <div class="mt-4">
    <h4>Total Price: <span id="total" class="text-dark">LKR 0</span></h4>
  </div>

  <!-- Payment -->
  <div class="payment-section mt-4">
    <h4>Choose Payment Method</h4>
    <select id="payment-method" class="form-select w-50 mb-3">
      <option value="card">Credit/Debit Card</option>
      <option value="cash">Cash on Delivery</option>
      <option value="bank">Bank Transfer</option>
    </select>
    <button class="btn btn-dark">Proceed to Pay</button>
  </div>
</div>



<!-- External JS -->
<script src="{{ asset('js/cart.js') }}"></script>
</body>
</html>
