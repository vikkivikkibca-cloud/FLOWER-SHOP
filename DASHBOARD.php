<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8" />
  <title>மலர் பூக்கடை</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Tamil&display=swap" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      font-family: 'Noto Sans Tamil', sans-serif;
      background: linear-gradient(145deg, #ffe5ec, #ffeef4);
      background-attachment: fixed;
      color: #333;
    }
    header {
      text-align: center;
      padding: 30px 15px;
      background: linear-gradient(135deg, #ff85a2, #ffa07a);
      color: white;
    }
    header h1 {
      font-size: 5rem;
      font-weight: 900;
      animation: pop 2s ease-in-out infinite alternate;
      text-shadow: 2px 2px 6px #00000080;
    }
    @keyframes pop {
      from {
        transform: scale(1);
      }
      to {
        transform: scale(1.05);
      }
    }
    h2 {
      font-size: 26px;
      margin-bottom: 10px;
      border-left: 5px solid #ff6495;
      padding-left: 10px;
    }
    .blink {
      animation: blinkText 1.2s infinite;
      text-align: center;
      font-size: 32px;
      font-weight: bold;
      color: #e91e63;
    }
    @keyframes blinkText {
      0% {
        opacity: 1;
      }
      50% {
        opacity: 0.2;
      }
      100% {
        opacity: 1;
      }
    }
    .center-big-bold {
      text-align: center;
      font-size: 24px;
      font-weight: 900;
    }
    .about,
    .contact,
    .photos,
    .flowers,
    .price-list {
      padding: 30px 20px;
    }
    .shop-info {
      background: #ffeef4;
      padding: 20px;
      border-radius: 10px;
      line-height: 1.8;
      box-shadow: 0 2px 5px #e9c3cd;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
    }
    .shop-info img {
      width: 150px;
      height: 200px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      object-fit: cover;
    }
    .price-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    .price-table th,
    .price-table td {
      border: 1px solid #ffb3c6;
      padding: 20px;
      text-align: left;
      font-size: 28px;
      font-weight: 900;
    }
    .price-table th {
      background-color: #ffdee9;
    }
    .price-table td {
      background-color: #fff5f8;
    }
    .order-admin-buttons {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin: 30px 0;
    }
    .btn {
      padding: 20px 40px;
      font-size: 24px;
      font-weight: bold;
      background-color: #ff6495;
      color: white;
      border: none;
      border-radius: 10px;
      text-decoration: none;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
      transition: background-color 0.3s, transform 0.2s;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .effect-2025 {
      background: linear-gradient(45deg, #ff85a2, #ff6495);
      box-shadow: 0 0 10px #ff85a2, 0 0 20px #ff6495;
      animation: pulseBtn 2s infinite;
    }
    @keyframes pulseBtn {
      0% {
        transform: scale(1);
        box-shadow: 0 0 10px #ff85a2;
      }
      50% {
        transform: scale(1.08);
        box-shadow: 0 0 25px #ff6495;
      }
      100% {
        transform: scale(1);
        box-shadow: 0 0 10px #ff85a2;
      }
    }
    iframe {
      width: 100%;
      height: 300px;
      border: none;
      border-radius: 12px;
      margin-top: 20px;
    }
    .whatsapp-float {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: #25d366;
      padding: 18px;
      border-radius: 50%;
      z-index: 999;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
      animation: bounce 1.2s infinite alternate;
    }
    .whatsapp-float img {
      width: 60px;
      height: 60px;
    }
    @keyframes bounce {
      0% {
        transform: scale(1);
      }
      100% {
        transform: scale(1.2);
      }
    }
    .admin-btn-top {
      position: fixed;
      top: 12px;
      right: 12px;
      font-size: 12px;
      padding: 4px 10px;
      background-color: #ff6495;
      color: white;
      border: none;
      border-radius: 4px;
      text-decoration: none;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
      z-index: 1000;
    }
    .admin-btn-top:hover {
      background-color: #e8436f;
      transform: scale(1.05);
    }
    footer {
      text-align: center;
      padding: 25px;
      font-size: 20px;
      background: #fff0f5;
      color: #d63384;
      font-weight: bold;
    }
    /* Scrollable Photos */
    .scroll-photos {
      overflow: hidden;
    }
    .scroll-track {
      display: flex;
      gap: 15px;
    }
    .scroll-animate {
      animation: scrollX 10s linear infinite;
    }
    @keyframes scrollX {
      0% {
        transform: translateX(0);
      }
      100% {
        transform: translateX(-50%);
      }
    }
    .scroll-track img {
      height: 200px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }
    /* Flowers Slider */
    .slider {
      overflow: hidden;
      position: relative;
      height: 350px;
    }
    .slider-track {
      display: flex;
      width: 200%;
    }
    .fast-slide {
      animation: slideFast 10s linear infinite;
    }
    .slider-track img {
      width: 100%;
      height: 350px;
      object-fit: cover;
      flex-shrink: 0;
    }
    @keyframes slideFast {
      0% {
        transform: translateX(0);
      }
      100% {
        transform: translateX(-100%);
      }
    }
  </style>
</head>
<body>

  <a href="FLOWER RATE2.php" class="admin-btn-top">⚙️</a>

  <a href="https://wa.me/7305283539" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
    <img src="https://cdn3d.iconscout.com/3d/free/thumb/free-whatsapp-4560271-3789660.png" alt="WhatsApp லோகோ" />
  </a>

  <header>
    <h1>🌸 மலர் பூக்கடை மார்க்கெட்</h1>
  </header>

  <div class="about">
    <h2>எங்களை பற்றி</h2>
    <div class="shop-info center-big-bold">
      <div>
        விற்பனையாளர்: திருமதி மலதி<br />
        முகவரி: 12, பூவிழி வீதி, அரியலூர், தமிழ்நாடு – 621704<br />
        📞: 73052 83539
      </div>
      <img src="https://via.placeholder.com/150x200.png?text=Malathi+Logo" alt="திருமதி மலதி புகைப்படம்" />
    </div>
  </div>

  <!-- Price List -->
  <div class="price-list">
    <h2>இன்றைய பூ விலைப்பட்டியல்</h2>
    <?php
    $conn = new mysqli('localhost', 'root', '', 'flowershop_db');
    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    }

    echo '<table class="price-table">';
    echo '<thead><tr><th>அடையாள எண்</th><th>பூவின் பெயர்</th><th>விலை (₹)</th></tr></thead><tbody>';

    $result = $conn->query("SELECT * FROM flowers ORDER BY id ASC");

    if ($result && $result->num_rows > 0) {
        while ($flower = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . (int)$flower['id'] . '</td>';
            echo '<td>' . htmlspecialchars($flower['name']) . '</td>';
            echo '<td>₹' . number_format((float)$flower['price'], 2) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="3">பூவுகள் இல்லை.</td></tr>';
    }

    echo '</tbody></table>';
    $conn->close();
    ?>
  </div>

  <div class="order-admin-buttons">
    <a href="ORDER.HTML" class="btn effect-2025" aria-label="பூ ஆர்டர் செய்ய">💐 பூ ஆர்டர் செய்ய</a>
  </div>

  <div class="photos">
    <h2>📸 பூக்கடை புகைப்படங்கள்</h2>
    <div class="scroll-photos">
      <div class="scroll-track scroll-animate" aria-label="பூக்கள் புகைப்படங்கள்">
        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=700&q=80" alt="பூவின் புகைப்படம் 1" />
        <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=700&q=80" alt="பூவின் புகைப்படம் 2" />
        <img src="https://images.unsplash.com/photo-1470509037663-253afd7f0f42?auto=format&fit=crop&w=700&q=80" alt="பூவின் புகைப்படம் 3" />
        <img src="https://images.unsplash.com/photo-1504208434309-cb69f4fe52b0?auto=format&fit=crop&w=700&q=80" alt="பூவின் புகைப்படம் 4" />
        <img src="https://images.unsplash.com/photo-1598967210742-8b0e98f6b57e?auto=format&fit=crop&w=700&q=80" alt="பூவின் புகைப்படம் 5" />
      </div>
    </div>
  </div>

  <div class="flowers">
    <h2>🌼 பூக்கள் மற்றும் விற்பனையாளர் புகைப்படங்கள்</h2>
    <div class="slider" aria-label="பூக்கள் மற்றும் விற்பனையாளர் புகைப்படங்கள் ஸ்லைடர்">
      <div class="slider-track fast-slide">
        <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=1000&q=80" alt="பூவின் புகைப்படம் A" />
        <img src="https://images.unsplash.com/photo-1505236731924-e96d0f6e133d?auto=format&fit=crop&w=1000&q=80" alt="பூவின் புகைப்படம் B" />
        <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1000&q=80" alt="பூவின் புகைப்படம் C" />
        <img src="https://images.unsplash.com/photo-1599982290886-cd3a9e68ad4b?auto=format&fit=crop&w=1000&q=80" alt="பூவின் புகைப்படம் D" />
        <img src="https://images.unsplash.com/photo-1603570411335-6dd34bba1b68?auto=format&fit=crop&w=1000&q=80" alt="பூவின் புகைப்படம் E" />
      </div>
    </div>
  </div>

  <div class="contact">
    <h2>எங்களை கண்டுபிடிக்க</h2>
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3922.994520198267!2d79.14820827472198!3d11.138640989030094!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a552409c5c316e!2sAriyalur%2C%20Tamil%20Nadu!5e0!3m2!1sen!2sin!4v1613989890631!5m2!1sen!2sin"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      title="மலர் பூக்கடை மார்க்கெட் இடம்"
    ></iframe>
  </div>

  <footer>
    💐 மலர்கள் போன்ற நறுமணத்துடன் உங்கள் நாளும் மலரட்டும்! - மலர் பூக்கடை மார்க்கெட் 💐
  </footer>
</body>
</html