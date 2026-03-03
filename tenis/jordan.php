<?php require_once '../includes/header.php'; ?>

<style>
body {
    background-color: #111;
    color: #f1f1f1;
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
}

.jordan-hero {
    background: linear-gradient(135deg, #1e1e1e, #000);
    text-align: center;
    padding: 4rem 2rem;
    color: #fff;
}

.jordan-hero h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.jordan-hero p {
    font-size: 1.2rem;
    opacity: 0.85;
}

.jordan-categorias {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    padding: 3rem 2rem;
}

.card {
    background: #1c1c1c;
    border-radius: 12px;
    overflow: hidden;
    text-align: center;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.05);
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
}

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.card h3 {
    margin: 1rem 0;
    font-size: 1.3rem;
    color: #00bcd4;
}

.card a {
    display: inline-block;
    margin-bottom: 1rem;
    color: #fff;
    background-color: #00bcd4;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.2s ease;
}

.card a:hover {
    background-color: #0097a7;
}
</style>

<div class="jordan-hero">
    <h1>Jordan</h1>
    <p>Explora as edições mais lendárias da Jordan</p>
</div>

<div class="jordan-categorias">
    <div class="card">
        <img src="../assets/images/jordan1.jpg" alt="Jordan 1">
        <h3>Jordan 1</h3>
        <a href="../jordan/jordan1.php">Ver Modelos</a>
    </div>
    <div class="card">
        <img src="../assets/images/jordan4.jpg" alt="Jordan 4">
        <h3>Jordan 4</h3>
        <a href="../jordan/jordan4.php">Ver Modelos</a>
    </div>
    <div class="card">
        <img src="../assets/images/jordan10.jpg" alt="Jordan 10">
        <h3>Jordan 10</h3>
        <a href="../jordan/jordan10.php">Ver Modelos</a>
    </div>
    <div class="card">
        <img src="../assets/images/jordan11.jpg" alt="Jordan 11">
        <h3>Jordan 11</h3>
        <a href="../jordan/jordan11.php">Ver Modelos</a>
    </div>
    <div class="card">
        <img src="../assets/images/jordantravis.jpg" alt="Jordan Travis Scott">
        <h3>Jordan Travis</h3>
        <a href="../jordan/jordantravis.php">Ver Modelos</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
