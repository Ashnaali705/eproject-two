<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop Page</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
    }
    .filter-buttons {
      text-align: center;
      margin-bottom: 20px;
    }
    .filter-buttons button {
      margin: 5px;
      padding: 10px 20px;
      border: none;
      background: #444;
      color: #fff;
      cursor: pointer;
      border-radius: 5px;
      transition: 0.3s;
    }
    .filter-buttons button:hover {
      background: #ff6600;
    }
    .product-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }
    .product-card {
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      position: relative;
      transition: 0.3s;
    }
    .product-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .product-card h3 {
      margin: 10px;
      font-size: 18px;
    }
    .add-to-cart {
      position: absolute;
      bottom: -50px;
      left: 0;
      width: 100%;
      background: #ff6600;
      color: white;
      text-align: center;
      padding: 10px;
      cursor: pointer;
      transition: 0.3s;
    }
    .product-card:hover .add-to-cart {
      bottom: 0;
    }
  </style>
</head>
<body>

  <h1>Shop Page</h1>

  <!-- Category Buttons -->
  <div class="filter-buttons">
    <button onclick="filterProducts('all')">All</button>
    <button onclick="filterProducts('art')">Art Supplies</button>
    <button onclick="filterProducts('beauty')">Beauty Products</button>
    <button onclick="filterProducts('stationery')">Stationery</button>
    <button onclick="filterProducts('gifts')">Gifts</button>
    <button onclick="filterProducts('handbags')">Handbags</button>
    <button onclick="filterProducts('wallets')">Wallets</button>
  </div>

  <!-- Product Cards -->
  <div class="product-container" id="products">
    <!-- Art Supplies -->
    <div class="product-card art"><img src="art1.jpg"><h3>Paint Brush Set</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card art"><img src="art2.jpg"><h3>Sketchbook</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card art"><img src="art3.jpg"><h3>Acrylic Colors</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card art"><img src="art4.jpg"><h3>Drawing Pencils</h3><div class="add-to-cart">Add to Cart</div></div>

    <!-- Beauty Products -->
    <div class="product-card beauty"><img src="beauty1.jpg"><h3>Perfume</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card beauty"><img src="beauty2.jpg"><h3>Face Cream</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card beauty"><img src="beauty3.jpg"><h3>Lipstick</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card beauty"><img src="beauty4.jpg"><h3>Serum</h3><div class="add-to-cart">Add to Cart</div></div>

    <!-- Stationery -->
    <div class="product-card stationery"><img src="stationery1.jpg"><h3>Notebook</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card stationery"><img src="stationery2.jpg"><h3>Pen Set</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card stationery"><img src="stationery3.jpg"><h3>File Folder</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card stationery"><img src="stationery4.jpg"><h3>Stapler</h3><div class="add-to-cart">Add to Cart</div></div>

    <!-- Gifts -->
    <div class="product-card gifts"><img src="gift1.jpg"><h3>Gift Box</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card gifts"><img src="gift2.jpg"><h3>Teddy Bear</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card gifts"><img src="gift3.jpg"><h3>Greeting Card</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card gifts"><img src="gift4.jpg"><h3>Flower Bouquet</h3><div class="add-to-cart">Add to Cart</div></div>

    <!-- Handbags -->
    <div class="product-card handbags"><img src="handbag1.jpg"><h3>Leather Bag</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card handbags"><img src="handbag2.jpg"><h3>Party Bag</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card handbags"><img src="handbag3.jpg"><h3>Clutch</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card handbags"><img src="handbag4.jpg"><h3>Tote Bag</h3><div class="add-to-cart">Add to Cart</div></div>

    <!-- Wallets -->
    <div class="product-card wallets"><img src="wallet1.jpg"><h3>Classic Wallet</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card wallets"><img src="wallet2.jpg"><h3>Brown Wallet</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card wallets"><img src="wallet3.jpg"><h3>Black Wallet</h3><div class="add-to-cart">Add to Cart</div></div>
    <div class="product-card wallets"><img src="wallet4.jpg"><h3>Travel Wallet</h3><div class="add-to-cart">Add to Cart</div></div>
  </div>

  <script>
    function filterProducts(category) {
      let products = document.querySelectorAll('.product-card');
      products.forEach(product => {
        if (category === 'all' || product.classList.contains(category)) {
          product.style.display = "block";
        } else {
          product.style.display = "none";
        }
      });
    }
  </script>

</body>
</html>
