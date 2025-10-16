<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FoodApp Footer</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Nunito Sans', sans-serif;
      background-color: #fff;
      color: #333;
    }

    footer {
      background-color: #fff;
      color: #333;
      text-align: center;
      padding: 40px 20px;
      border-top: 1px solid #eee;
    }

    /* ===== Footer Links ===== */
    .footer-links {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
      margin-bottom: 25px;
      font-weight: 600;
      font-size: 14px;
    }

    .footer-links a {
      text-decoration: none;
      color: #222;
      transition: color 0.3s;
    }

    .footer-links a:hover {
      color: #DA291C;
    }

    /* ===== App Buttons ===== */
    .footer-apps {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
      margin-bottom: 25px;
    }

    .footer-apps img {
      height: 40px;
      width: auto;
      transition: transform 0.3s;
    }

    .footer-apps img:hover {
      transform: scale(1.05);
    }

    /* ===== Info Text ===== */
    .footer-info {
      color: #555;
      font-size: 13px;
      line-height: 1.6;
      margin-bottom: 30px;
    }

    .footer-info strong {
      color: #DA291C;
    }

    /* ===== Social Icons & Cookie Button ===== */
    .footer-social {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
      gap: 15px;
    }

    .footer-social img {
      width: 22px;
      height: 22px;
      transition: transform 0.3s ease;
    }

    .footer-social img:hover {
      transform: scale(1.15);
    }

    .cookie-btn {
      font-weight: 600;
      color: #DA291C;
      border: 2px solid #DA291C;
      border-radius: 30px;
      padding: 6px 14px;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.3s ease;
    }

    .cookie-btn:hover {
      background-color: #DA291C;
      color: white;
    }

    /* ===== Responsive ===== */
    @media (max-width: 600px) {
      .footer-links {
        flex-direction: column;
        gap: 12px;
      }

      .footer-apps {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- ===== FoodApp Footer ===== -->
  <footer>
    <div class="footer-links">
      <a href="#">About Us</a>
      <a href="#">Stores</a>
      <a href="#">Corporate Information</a>
      <a href="#">Privacy Notice</a>
      <a href="#">Cookie Policy</a>
      <a href="#">Terms & Conditions</a>
      <a href="#">Help Center</a>
    </div>

    <div class="footer-apps">
      <a href="#">
        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" />
      </a>
      <a href="#">
        <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store" />
      </a>
    </div>

    <div class="footer-info">

      <p>Version 1.15.1 © 2025 <strong>Food App Corporation.</strong> All rights reserved.</p>
    </div>

    <div class="footer-social">
      <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Facebook" /></a>
      <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="Instagram" /></a>
      <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733635.png" alt="X" /></a>
      <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/2111/2111728.png" alt="YouTube" /></a>
  
    </div>
  </footer>

</body>
</html>
