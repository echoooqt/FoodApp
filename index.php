<?php
session_start();
$conn = new mysqli("localhost", "root", "", "demand_system");

// Get full name if logged in user
$fullname = "";
if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'user') {
    $userID = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT FullName FROM users WHERE UserID = ?");
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $fullname = $result ? $result['FullName'] : "";
}

// Latest order badge
$latestOrder = null;
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'user') {
    $userID = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT OrderID, Status FROM orders WHERE UserID = ? ORDER BY OrderDate DESC LIMIT 1");
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $latestOrder = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Food App | Online Ordering</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #fff8f8;
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
        overflow-x: hidden;
    }
    body.loaded { opacity: 1; }
    .fade-out { opacity: 0; transition: opacity 0.6s ease; }

    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 50px;
        background-color: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .brand-text {
        font-size: 1.6rem;
        font-weight: 700;
        color: #d90429;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    nav a {
        position: relative;
        margin: 0 14px;
        text-decoration: none;
        font-weight: 500;
        color: #333;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    nav a:hover { color: #d90429; }
    nav a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 0%;
        height: 3px;
        background-color: #d90429;
        border-radius: 2px;
        transition: width 0.35s ease;
    }
    nav a:hover::after { width: 100%; }

    .order-btn {
        background-color: #d90429;
        color: #fff !important;
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.3s ease, transform 0.3s ease;
        cursor: pointer;
    }
    .order-btn:hover {
        background-color: #b00322;
        transform: scale(1.05);
    }

    /* Dropdown */
    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-toggle {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 1.6rem;
        color: #d90429;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dropdown-toggle span {
        font-weight: 600;
        font-size: 1rem;
        color: #333;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        background-color: white;
        min-width: 200px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        border-radius: 10px;
        overflow: hidden;
        z-index: 10;
        animation: fadeIn 0.3s ease;
    }

    .dropdown-menu a {
        display: block;
        padding: 12px 15px;
        color: #333;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .dropdown-menu a:hover {
        background-color: #ffe6e9;
        color: #d90429;
    }

    .dropdown-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 15px;
        border-bottom: 1px solid #f0f0f0;
        background: #fff;
    }

    .dropdown-header i {
        font-size: 1.6rem;
        color: #d90429;
    }

    .dropdown-header div {
        display: flex;
        flex-direction: column;
    }

    .dropdown-header small {
        font-size: 0.8rem;
        color: gray;
    }

    .show { display: block; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Slider */
    .slider-container {
        width: 100%;
        height: 70vh;
        overflow: hidden;
        position: relative;
        border-radius: 0 0 30px 30px;
    }
    .slider {
        display: flex;
        transition: transform 1s ease-in-out;
        width: 300%;
        height: 100%;
    }
    .slider img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        transition: opacity 1s ease-in-out;
    }
    .slider img.active { opacity: 1; }

    .hero-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        background: rgba(0,0,0,0.5);
        color: white;
        padding: 25px 35px;
        border-radius: 12px;
        animation: fadeInUp 1s ease;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translate(-50%, -40%); }
        to { opacity: 1; transform: translate(-50%, -50%); }
    }

    .hero-text h1 { font-size: 3rem; margin-bottom: 10px; }
    .hero-text p { font-size: 1.2rem; margin-bottom: 20px; }
    .hero-text .order-btn:hover { background-color: #b00322; transform: scale(1.07); }

    .arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 45px;
        color: white;
        cursor: pointer;
        user-select: none;
        z-index: 5;
        transition: all 0.3s ease;
    }
    .arrow.left { left: 25px; }
    .arrow.right { right: 25px; }
    .arrow:hover {
        color: #d90429;
        text-shadow: 0 0 10px rgba(217,4,41,0.4);
    }

    .dots {
        position: absolute;
        bottom: 25px;
        width: 100%;
        display: flex;
        justify-content: center;
        gap: 12px;
    }
    .dot {
        height: 6px;
        width: 30px;
        background-color: #ccc;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .dot.active {
        background-color: #d90429;
        width: 36px;
    }

    @media (max-width: 768px) {
        .hero-text h1 { font-size: 2rem; }
        .hero-text p { font-size: 1rem; }
        .brand-text { font-size: 1.2rem; }
    }
</style>
</head>
<body>
<header>
    <div class="brand-text">
        <img src="images/logo.png" alt="Logo" height="60">
        FoodApp
        <?php if (!empty($latestOrder)): ?>
            <span style="background:#d90429;color:white;padding:5px 10px;border-radius:6px;font-size:0.8rem;">
                <?= ucfirst($latestOrder['Status']) ?>
            </span>
        <?php endif; ?>
    </div>

    <nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="menu.php" class="nav-link">Menu</a>
            <div class="dropdown">
                <button class="dropdown-toggle" onclick="toggleDropdown()">
                    <i class="fa-solid fa-user-circle"></i>
                    <span><?= htmlspecialchars(explode(' ', $fullname)[0]) ?></span>
                </button>
                <div id="dropdownMenu" class="dropdown-menu">
                    <div class="dropdown-header">
                        <i class="fa-solid fa-user"></i>
                        <div>
                            <strong><?= htmlspecialchars($fullname) ?></strong>
                            <small>View profile</small>
                        </div>
                    </div>
                    <a href="change_password.php">Change Password</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        <?php else: ?>
            <a href="menu.php" class="nav-link">Menu</a>
            <a href="register.php" class="nav-link">Register</a> /
            <a href="login.php" class="nav-link">Login</a>
            <a class="order-btn nav-link" href="order.php">Order Now</a>
        <?php endif; ?>
    </nav>
</header>

<div class="slider-container">
    <div class="slider" id="slider">
        <img src="images/slide1.jpg" alt="">
        <img src="images/slide2.jpg" alt="">
        <img src="images/slide3.jpg" alt="">
        <img src="images/slide4.jpg" alt="">
        <img src="images/slide5.jpg" alt="">
    </div>

    <div class="hero-text">
        <h1>Welcome!</h1>
        <p>Delicious foods, drinks, and more.</p>
        <a class="order-btn nav-link" href="menu.php">Start Ordering</a>
    </div>

    <span class="arrow left" onclick="moveSlide(-1)">&#10094;</span>
    <span class="arrow right" onclick="moveSlide(1)">&#10095;</span>

    <div class="dots" id="dots">
        <span class="dot active" onclick="goToSlide(0)"></span>
        <span class="dot" onclick="goToSlide(1)"></span>
        <span class="dot" onclick="goToSlide(2)"></span>
        <span class="dot" onclick="goToSlide(3)"></span>
        <span class="dot" onclick="goToSlide(4)"></span>
    </div>
</div>

<script>
function toggleDropdown() {
    document.getElementById("dropdownMenu").classList.toggle("show");
}

window.onclick = function(e) {
    if (!e.target.closest('.dropdown')) {
        document.getElementById("dropdownMenu")?.classList.remove("show");
    }
};

document.addEventListener("DOMContentLoaded", () => {
    document.body.classList.add("loaded");

    document.querySelectorAll(".nav-link").forEach(link => {
        link.addEventListener("click", e => {
            const href = link.getAttribute("href");
            if (!href || href.startsWith("#")) return;
            e.preventDefault();
            document.body.classList.remove("loaded");
            document.body.classList.add("fade-out");
            setTimeout(() => window.location.href = href, 400);
        });
    });
});

let currentIndex = 0;
const slides = document.querySelectorAll('.slider img');
const slider = document.getElementById('slider');
const dots = document.querySelectorAll('.dot');
slider.style.width = `${slides.length * 100}%`;

function updateSlider() {
    slider.style.transform = `translateX(-${currentIndex * (100 / slides.length)}%)`;
    dots.forEach(dot => dot.classList.remove('active'));
    dots[currentIndex].classList.add('active');
    slides.forEach(slide => slide.classList.remove('active'));
    slides[currentIndex].classList.add('active');
}
function moveSlide(step) {
    currentIndex = (currentIndex + step + slides.length) % slides.length;
    updateSlider();
}
function goToSlide(index) {
    currentIndex = index;
    updateSlider();
}
slides[0].classList.add('active');
setInterval(() => moveSlide(1), 5000);
</script>
</body>
</html>
<?php include "footer.php"; ?>
