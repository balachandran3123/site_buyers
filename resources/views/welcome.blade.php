<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
        <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />



    <style>

.productSwiper {
  padding: 20px;
}

.product-card {
  background: #fff;
  border-radius: 10px;
  padding: 15px;
  text-align: center;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.product-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 8px;
}

.product-card h3 {
  font-size: 16px;
  margin: 10px 0;
}

.product-card p {
  font-weight: bold;
  color: green;
}

.product-card button {
  background: #000;
  color: #fff;
  padding: 8px 12px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}
</style>


</head>
<body>
    <div class="swiper productSwiper">
  <div class="swiper-wrapper">

    <!-- Product 1 -->
    <div class="swiper-slide">
      <div class="product-card">
        <img src="https://via.placeholder.com/200" alt="">
        <h3>Product 1</h3>
        <p>₹999</p>
        <button>Buy Now</button>
      </div>
    </div>

    <!-- Product 2 -->
    <div class="swiper-slide">
      <div class="product-card">
        <img src="https://via.placeholder.com/200" alt="">
        <h3>Product 2</h3>
        <p>₹1299</p>
        <button>Buy Now</button>
      </div>
    </div>

    <!-- Product 3 -->
    <div class="swiper-slide">
      <div class="product-card">
        <img src="https://via.placeholder.com/200" alt="">
        <h3>Product 3</h3>
        <p>₹899</p>
        <button>Buy Now</button>
      </div>
    </div>

    <!-- Product 4 -->
    <div class="swiper-slide">
      <div class="product-card">
        <img src="https://via.placeholder.com/200" alt="">
        <h3>Product 4</h3>
        <p>₹1599</p>
        <button>Buy Now</button>
      </div>
    </div>

    <!-- Product 5 -->
    <div class="swiper-slide">
      <div class="product-card">
        <img src="https://via.placeholder.com/200" alt="">
        <h3>Product 5</h3>
        <p>₹1999</p>
        <button>Buy Now</button>
      </div>
    </div>

    <!-- Product 6 -->
    <div class="swiper-slide">
      <div class="product-card">
        <img src="https://via.placeholder.com/200" alt="">
        <h3>Product 6</h3>
        <p>₹749</p>
        <button>Buy Now</button>
      </div>
    </div>

    <!-- Product 7 -->
    <div class="swiper-slide">
      <div class="product-card">
        <img src="https://via.placeholder.com/200" alt="">
        <h3>Product 7</h3>
        <p>₹1099</p>
        <button>Buy Now</button>
      </div>
    </div>

    <!-- Product 8 -->
    <div class="swiper-slide">
      <div class="product-card">
        <img src="https://via.placeholder.com/200" alt="">
        <h3>Product 8</h3>
        <p>₹1399</p>
        <button>Buy Now</button>
      </div>
    </div>

  </div>

  <!-- Navigation buttons -->
  <div class="swiper-button-next"></div>
  <div class="swiper-button-prev"></div>
</div>

<div class="max-w-7xl mx-auto p-6">
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
<div class="max-w-xs bg-white rounded-2xl shadow-lg overflow-hidden group relative">

  <!-- OFFER BADGE -->
  <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-semibold px-2 py-1 rounded">
    25% OFF
  </span>

  <!-- IMAGE -->
  <div class="relative overflow-hidden">
    <img src="https://via.placeholder.com/300x250"
         class="w-full h-56 object-cover group-hover:scale-110 transition duration-300">

    <!-- ADD TO CART ICON -->
    <button class="absolute top-3 right-3 bg-white p-2 rounded-full shadow hover:bg-black hover:text-white transition">
      <i class="fa-solid fa-cart-shopping"></i>
    </button>
  </div>

  <!-- CONTENT -->
  <div class="p-4">

    <!-- TITLE -->
    <h3 class="text-gray-800 font-semibold text-sm mb-1">
      Wireless Headphones
    </h3>

    <!-- RATINGS -->
    <div class="flex items-center text-yellow-400 text-sm mb-2">
      <i class="fa-solid fa-star"></i>
      <i class="fa-solid fa-star"></i>
      <i class="fa-solid fa-star"></i>
      <i class="fa-solid fa-star"></i>
      <i class="fa-regular fa-star text-gray-300"></i>
      <span class="text-gray-500 text-xs ml-2">(4.0)</span>
    </div>

    <!-- PRICE -->
    <div class="flex items-center gap-2">
      <span class="text-lg font-bold text-green-600">₹1,499</span>
      <span class="text-sm text-gray-400 line-through">₹1,999</span>
    </div>

    <!-- BUTTON -->
    <button class="mt-4 w-full bg-black text-white py-2 rounded-lg text-sm font-semibold hover:bg-orange-600 transition">
      Buy Now
    </button>

  </div>
</div>


  </div>
</div>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>

var swiper = new Swiper(".productSwiper", {
  slidesPerView: 4,
  spaceBetween: 20,
  loop: true,
  grabCursor: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    640: {
      slidesPerView: 2,
    },
    1024: {
      slidesPerView: 4,
    }
  }
});
</script>


</body>
</html>