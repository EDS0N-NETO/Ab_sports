<?php
require_once 'includes/header.php';
?>


<link rel="stylesheet" href="https://unpkg.com/swiper@9/swiper-bundle.min.css" />

<style>
  :root {
    --bg: #121212;
    --fg: #f5f5f5;
    --accent: #00bcd4;
    --accent-hover: #0097a7;
    --card-bg: #1e1e1e;
    --border: #2c2c2c;
  }

  body {
    background-color: var(--bg);
    color: var(--fg);
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding-bottom: 4rem;
  }

  .section-title {
    text-align: center;
    margin: 3rem 0 2rem;
    font-size: 2rem;
    color: white;
  }

  .collections {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    padding: 0 2rem;
  }

  .collection {
    background-color: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
    transition: transform 0.2s ease;
  }

  .collection:hover {
    transform: scale(1.02);
  }

  .collection-title {
    text-align: center;
    padding: 1rem;
    font-size: 1.2rem;
    color: white;
    font-weight: bold;
    background-color: #161616;
  }

  .swiper {
    width: 100%;
    height: 250px;
  }

  .swiper-slide {
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #000;
  }
  .swiper-slide img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

</style>

<div class="hero" style="background: linear-gradient(rgba(0,96,100,0.7), rgba(0,96,100,0.7)), url('assets/images/af1.jpg') center/cover no-repeat; color: white; text-align: center; padding: 4rem 2rem;">
  <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">Descobre os teus ténis favoritos</h1>
  <p style="font-size: 1.2rem; margin-bottom: 2rem;">AF1, Jordan, Yeezy e mais!</p>
  <a href="#colecoes" style="background: white; color: #006064; padding: 0.75rem 1.5rem; border-radius: 5px; font-weight: 600; text-decoration: none;">Ver Coleções</a>
</div>



<h2 id="colecoes" class="section-title">Coleções em Destaque</h2>
<div class="collections">


<div class="collection">
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide"><img src="/assets/images/af1.jpg" alt="AF1" class="original-img"></div>
      <div class="swiper-slide"><img src="/assets/images/af1_2.jpg" alt="AF1 2" class="original-img"></div>
      <div class="swiper-slide"><img src="/assets/images/af1_3.jpg" alt="AF1 3" class="original-img"></div>
    </div>
  </div>
  <div class="collection-title">Nike Air Force 1</div>
</div>


<div class="collection">
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide"><img src="/assets/images/jordan.jpeg" alt="Jordan" class="original-img"></div>
      <div class="swiper-slide"><img src="/assets/images/jordan_2.jpg" alt="Jordan 2" class="original-img"></div>
      <div class="swiper-slide"><img src="/assets/images/jordan_3.jpg" alt="Jordan 3" class="original-img"></div>
    </div>
  </div>
  <div class="collection-title">Jordan</div>
</div>


  
  <div class="collection">
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="/assets/images/dunk.jpg" alt="Dunk Low"></div>
        <div class="swiper-slide"><img src="/assets/images/dunk_2.jpg" alt="Dunk 2"></div>
        <div class="swiper-slide"><img src="/assets/images/dunk_3.jpg" alt="Dunk 3"></div>
      </div>
    </div>
    <div class="collection-title">Nike Dunk Low</div>
  </div>


<script src="https://unpkg.com/swiper@9/swiper-bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const swipers = document.querySelectorAll('.mySwiper');
    swipers.forEach((swiperElement) => {
      new Swiper(swiperElement, {
        loop: true,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        effect: 'fade',
        speed: 700
      });
    });
  });
</script>

<?php
require_once 'includes/footer.php';
?>
