<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shop-PawsnPalms</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="icon" href="logo.jpg" type="image/x-icon" />
  <style>
    body {
      background-color: #f8f9fa;
    }

    .card-title {
      font-size: 1.1rem;
    }

    footer {
      font-size: 0.9rem;
      background-color: #001f3f;
      color: white;
      padding: 20px 0;
    }

    /* Header Styles (Navy + Mint Theme) */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #001f3f; /* Navy */
      color: white;
      padding: 20px;
    }
    .logo {
      display: flex;
      align-items: center;
    }
    .logo img {
      height: 50px;
      margin-right: 10px;
    }
    .logo h1 {
      margin: 0;
      font-size: 1.5em;
      color: #a8ffdf; /* Mint */
    }
    .search-bar {
      display: flex;
      align-items: center;
      background-color: #004080;
      padding: 5px 10px;
      border-radius: 5px;
    }
    .search-bar input {
      border: none;
      padding: 5px;
      outline: none;
      border-radius: 5px;
    }
    .search-bar button {
      background-color: #a8ffdf; /* Mint */
      border: none;
      color: #001f3f;
      padding: 5px 10px;
      margin-left: 10px;
      cursor: pointer;
      border-radius: 5px;
      transition: background-color 0.3s;
    }
    .search-bar button:hover {
      background-color: #7fe0c4;
    }

    /* Category Section */
    .category-section {
      background-color: #f0f8ff;
      padding: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .category-section h4 {
      color: #001f3f;
    }
    .category-section ul {
      padding-left: 20px;
    }
    .category-section ul li {
      margin-bottom: 10px;
    }

    /* Star Rating Styles */
    .star-rating {
      display: inline-block;
      color: #ffb600;
    }
    .star-rating .star {
      font-size: 1.2rem;
    }
  </style>
</head>
<body>

  <!-- Custom Header -->
  <header>
    <div class="logo">
      <img src="https://t3.ftcdn.net/jpg/02/05/89/66/360_F_205896606_nC9eGQdJaZZcfVfwe5adzjEeLEJ9RTk5.jpg" alt="Library Logo">
      <h1>Paws n Palms</h1>
    </div>
    <a>A one stop shop for all your pet care needs...</a>
    <div class="search-bar">
      <input type="text" placeholder="Search...">
      <button>Go</button>
    </div>
  </header>

  <!-- Navigation Bar -->

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
     
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="cart.php">Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="aboutus.php">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="signup.php">Sign Up</a>
          </li>
        </ul>
      </div>
      
    </div>
  </nav>


  <div class="container mt-4">
    <div class="row">

      <!-- Products Section -->
      <div class="col-lg-8">
        <h2 class="mb-4">Our Products</h2>
        <div class="row g-4">

          <!-- Sample Product 1: Premium Dog Food -->
          <div class="col-md-6 col-lg-4">
            <div class="card h-100">
              <img src="https://media.istockphoto.com/id/539071535/photo/bowl-of-dog-food.jpg?s=612x612&w=0&k=20&c=48jSoNa5Vod-1inwbhpSQWKv5eEIhnWr8YAfhKI823M=" class="card-img-top" alt="Dog Food">
              <div class="card-body">
                <h5 class="card-title">Premium Dog Food</h5>
                <p class="card-text">₹499</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
                <br><br>
                <!-- Rating Section -->
                <div class="star-rating">
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9734;</span>
                  <p>3.5 out of 5 stars</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Sample Product 2: Clumping Cat Litter -->
          <div class="col-md-6 col-lg-4">
            <div class="card h-100">
              <img src="https://m.media-amazon.com/images/I/71SRGLxq8xL.jpg" class="card-img-top" alt="Cat Litter">
              <div class="card-body">
                <h5 class="card-title">Clumping Cat Litter</h5>
                <p class="card-text">₹599</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
                <br><br>
                <!-- Rating Section -->
                <div class="star-rating">
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9734;</span>
                  <p>4.0 out of 5 stars</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Sample Product 3: Aloe Pet Shampoo -->
          <div class="col-md-6 col-lg-4">
            <div class="card h-100">
              <img src="https://www.all4pets.in/wp-content/uploads/2020/06/Pet-Herbal-Shampoo_aLOEVERA.jpg" class="card-img-top" alt="Pet Shampoo">
              <div class="card-body">
                <h5 class="card-title">Aloe Pet Shampoo</h5>
                <p class="card-text">₹350</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
                <br><br>
                <!-- Rating Section -->
                <div class="star-rating">
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9734;</span>
                  <span class="star">&#9734;</span>
                  <p>3.0 out of 5 stars</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Sample Product 4: Pet Leash -->
          <div class="col-md-6 col-lg-4">
            <div class="card h-100">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR7ZO7JbWrNilIC4ekUMUWjdsJD_zloX7_H2g&s" class="card-img-top" alt="Pet Leash">
              <div class="card-body">
                <h5 class="card-title">Pet Leash</h5>
                <p class="card-text">₹450</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
                <br><br>
                <!-- Rating Section -->
                <div class="star-rating">
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9734;</span>
                  <p>4.0 out of 5 stars</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Sample Product 5: Bird Food -->
          <div class="col-md-6 col-lg-4">
            <div class="card h-100">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTSso9HOo4hKReUI8ta6LOOHrHmF0Fwjy524Q&s" class="card-img-top" alt="Bird Food">
              <div class="card-body">
                <h5 class="card-title">Bird Food</h5>
                <p class="card-text">₹399</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
                <br><br>
                <!-- Rating Section -->
                <div class="star-rating">
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9734;</span>
                  <span class="star">&#9734;</span>
                  <p>3.0 out of 5 stars</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card h-100">
              <img src="https://m.media-amazon.com/images/I/71wz6+xZtML._AC_UF1000,1000_QL80_.jpg" class="card-img-top" alt="Pet Shampoo">
              <div class="card-body">
                <h5 class="card-title">Training Kit</h5>
                <p class="card-text">₹999</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
                <br><br>
                <!-- Rating Section -->
                <div class="star-rating">
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9734;</span>
                  <span class="star">&#9734;</span>
                  <p>3.0 out of 5 stars</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card h-100">
              <img src="https://cdn11.bigcommerce.com/s-qaf2yg6x1o/products/2819/images/12685/f027def2-8451-5439-93a7-c1de49d98c4a__64397.1704285016.386.513.jpg?c=1" class="card-img-top" alt="Pet Shampoo">
              <div class="card-body">
                <h5 class="card-title">Grooming kit Combo</h5>
                <p class="card-text">₹799</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
            <br><br>
                <!-- Rating Section -->
                <div class="star-rating">
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9734;</span>
                  <p>3.5 out of 5 stars</p>
                </div>  
            </div>
            </div>
          </div>
          
          <div class="col-md-6 col-lg-4">
            <div class="card h-100">
              <img src="https://m.media-amazon.com/images/I/71pbIsrfnhL._AC_UF1000,1000_QL80_.jpg" class="card-img-top" alt="Pet Shampoo">
              <div class="card-body">
                <h5 class="card-title">Bird Travel Carrier</h5>
                <p class="card-text">₹399</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
            <br><br>
                <!-- Rating Section -->
                <div class="star-rating">
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9734;</span>
                  <p>4.0 out of 5 stars</p>
                </div>  
            </div>
            </div>
          </div>
          
          <div class="col-md-6 col-lg-4">
            <div class="card h-100">
              <img src="https://m.media-amazon.com/images/I/51sGL7rVHNL.jpg" class="card-img-top" alt="Pet Shampoo">
              <div class="card-body">
                <h5 class="card-title">Pet Beds</h5>
                <p class="card-text">₹650</p>
                <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
            <br><br>
                <!-- Rating Section -->
                <div class="star-rating">
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9733;</span>
                  <span class="star">&#9734;</span>
                  <p>4.0 out of 5 stars</p>
                </div> 
            </div>
            </div>
          </div>
          <!-- More products -->
        </div>
      </div>

      <!-- Categories Section -->
      <div class="col-lg-4">
        <div class="category-section">
          <h4>Categories</h4>
          <ul class="list-unstyled">
            <li><a href="#" class="text-decoration-none text-dark">Dog Products</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Cat Products</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Bird Supplies</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Pet Grooming</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Training & Accessories</a></li>
          </ul>
        </div>
      </div>

    </div>
  </div>

  <footer class="text-center mt-5">
    <div class="container">
      <p class="mb-1">&copy; 2025 Pet Essentials. All rights reserved.</p>
      <p class="mb-0">Contact us at: support@petessentials.com | +1 (800) 123-4567</p>
      <p class="mb-0">123 Pet Street, Animal City, PA 54321</p>
    </div>
  </footer>

</body>
</html>