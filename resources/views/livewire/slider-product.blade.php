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
  <!-- Navigation buttons -->
  <div class="swiper-button-next"></div>
  <div class="swiper-button-prev"></div>
   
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
