<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wood Hub</title>
    <!-- Bootstrap CSS & Boxicons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
      
      
    </style>
</head>
<body class="contactus">
  <body style="background-image: url('{{ asset('images/wooden2.jpg') }}'); background-size: cover; background-repeat: no-repeat;">

  
  <!-- Navbar -->
  @include('layouts.navbar')

<h1 style="text-align: center;color:white"> Contact Us</h1>

        <p style="font-size: 20px;text-align: center;color:white">Have questions or need help with your order? We're here to assist you! Reach out to us anytime via phone or email your satisfaction is our priority.</p>
        
        <p style="text-align: center;color:white"><i class='bx bx-phone'></i> <strong>Call Us </strong><a href="tel:+944642328">(+94)774642328</a></p>
        
        <p style="text-align: center;color:white"><i class='bx bx-envelope'></i><strong>E-mail: </strong><a href="mailto:WoodHub@gmail.com">WoodHub@gmail.com</a></p>
        <p style="text-align: center;color:white"><i class='bx bx-envelope'></i><strong>Address:</strong> No657/A,Mahara,Kadawatha.</p>

        <div class="location-section">
  <p style="text-align: center; color: white;"><strong>Our Shop Location</strong></p>
  
  <div class="container my-4">
    <div class="p-2 border rounded shadow-sm bg-dark text-white mx-auto" style="width: 30%;">
      <div style="width: 100%; height: 200px;">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d38654.56767638597!2d79.94837307090187!3d7.006175318176277!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2f86bd75870f7%3A0xee362e29dbc079a6!2sKadawatha!5e0!3m2!1sen!2slk!4v1750311620067!5m2!1sen!2slk"  
          width="100%" 
          height="100%" 
          style="border:0;" 
          allowfullscreen="" 
          loading="lazy" 
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </div>
</div>



<!-- === FOOTER === -->
<footer class="bg-dark text-light py-5">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 mb-4">
        <h5><a class="footer" href="#"><img src="{{ asset('images/Logo.jpg') }}" style="width:40px;" class="rounded-pill" alt="Logo"></a> </i>Woodhub</h5>
        <p>Where Your Dream Home Begins.</p>
        <div class="mt-3">
          <a href="#" class="text-light me-3"><i class="bi bi-facebook fs-5"></i></a>
          <a href="#" class="text-light me-3"><i class="bi bi-instagram fs-5"></i></a>
          <a href="#" class="text-light me-3"><i class="bi bi-twitter fs-5"></i></a>
          <a href="#" class="text-light"><i class="bi bi-pinterest fs-5"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-md-6 mb-4">
        <h5>Shop</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="{{ url('/products') }}" class="text-light">All Products</a></li>
          <li class="mb-2"><a href ="#" class="text-light">Sale Items</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-6 mb-4">
        <h5>Company</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="{{ url('/about') }}" class="text-light">About Us</a></li>
          <li class="mb-2"><a href="#" class="text-light">Our Story</a></li>
          
          
        </ul>
      </div>
      <div class="col-lg-4 mb-4">
        <h5>Stay Updated</h5>
        <p>Subscribe to our newsletter for the latest products and offers</p>
        
        <p><i class="bi bi-envelope me-2"></i>Woodhub@gmail.com</p>
        <p><i class="bi bi-telephone me-2"></i>+94 77 328 5934</p>
      </div>
    </div>
    <hr class="my-4">
    <div class="row">
      <div class="col-md-6 text-center text-md-start">
        <p>&copy; 2025 Woodhub. All rights reserved.</p>
      </div>
      <div class="col-md-6 text-center text-md-end">
        <a href="#" class="text-light me-3">Privacy Policy</a>
        <a href="#" class="text-light me-3">Terms of Service</a>
        
      </div>
    </div>
  </div>
</footer> 

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>