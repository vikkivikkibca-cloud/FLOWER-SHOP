<?php
session_start();

// --- Database connection ---
$conn = new mysqli('localhost', 'root', '', 'flowershop_db');
if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
}

// --- Admin credentials ---
$ADMIN_USERNAME = "admin";
$ADMIN_PASSWORD = "admin123";

// --- Handle logout ---
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: FLOWER RATE2.php"); // ✅ redirect to new login page
    exit;
}

// --- Handle login ---
if (!isset($_SESSION['loggedin'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if ($username === $ADMIN_USERNAME && $password === $ADMIN_PASSWORD) {
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;
            header("Location: FLOWER RATE2.php");
            exit;
        } else {
            $login_error = "தவறான பாவனையாளர் பெயர் அல்லது கடவுச்சொல்!";
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="ta">
    <head>
        <meta charset="UTF-8" />
        <title>அட்மின் உள்நுழைவு</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Tamil&display=swap" rel="stylesheet" />
        <style>
            body {
                font-family: 'Noto Sans Tamil', sans-serif;
                background: linear-gradient(135deg, #ff85a2, #ffa07a);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .login-box {
                background: #fff5f8;
                padding: 30px 40px;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                width: 320px;
                text-align: center;
            }
            h2 {
                margin-bottom: 20px;
                color: #ff3f6c;
            }
            input[type="text"], input[type="password"] {
                width: 100%;
                padding: 10px 12px;
                margin-bottom: 15px;
                border: 1px solid #ffb3c6;
                border-radius: 8px;
                font-size: 16px;
            }
            .btn {
                background-color: #ff6495;
                color: white;
                padding: 10px 0;
                border: none;
                border-radius: 8px;
                width: 100%;
                font-size: 16px;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }
            .btn:hover {
                background-color: #e8436f;
            }
            .error {
                color: red;
                margin-bottom: 15px;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
    <div class="login-box">
        <h2>அட்மின் உள்நுழைவு</h2>
        <?php if (!empty($login_error)): ?>
            <div class="error"><?= htmlspecialchars($login_error) ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <input type="text" name="username" placeholder="பாவனையாளர் பெயர்" required autofocus>
            <input type="password" name="password" placeholder="கடவுச்சொல்" required>
            <button type="submit" name="login" class="btn">உள்நுழைவு</button>
        </form>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// --- Admin logged in: Flower list management ---

// Update flower
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    if ($name !== "" && $price > 0) {
        $stmt = $conn->prepare("UPDATE flowers SET name=?, price=? WHERE id=?");
        $stmt->bind_param("sdi", $name, $price, $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Add flower
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    if ($name !== "" && $price > 0) {
        $stmt = $conn->prepare("INSERT INTO flowers (name, price) VALUES (?, ?)");
        $stmt->bind_param("sd", $name, $price);
        $stmt->execute();
        $stmt->close();
    }
}

// Delete flower
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM flowers WHERE id=$id");
}

// Fetch all flowers
$result = $conn->query("SELECT * FROM flowers ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="ta">
<head>
    <meta charset="UTF-8" />
    <title>⚙️ அட்மின் பூ விலை மேலாண்மை</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Tamil&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Noto Sans Tamil', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(145deg, #ffe5ec, #ffeef4);
            color: #333;
        }
        header {
            background: linear-gradient(135deg, #ff85a2, #ffa07a);
            text-align: center;
            padding: 20px;
            color: white;
            font-size: 24px;
            text-shadow: 2px 2px 4px #00000060;
            position: relative;
        }
        .logout-link {
            position: absolute;
            top: 20px;
            font-size: 16px;
            background: #ff496f;
            padding: 6px 12px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .logout-link:hover {
            background: #e62e57;
        }
        .logout-link:first-of-type {
            left: 20px;
            background: #4CAF50;
        }
        .logout-link:last-of-type {
            right: 20px;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff5f8;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #ffb6c1;
            color: #fff;
        }
        tr:hover {
            background-color: #ffeef4;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ffb3c6;
            border-radius: 8px;
            font-size: 16px;
            background: #fff;
        }
        .btn {
            background-color: #ff6495;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn:hover {
            background-color: #e8436f;
            transform: scale(1.05);
        }
        .delete-btn {
            background: none;
            border: none;
            color: red;
            font-size: 20px;
            cursor: pointer;
        }
        form.inline-form {
            margin: 0;
        }
    </style>
</head>
<body>

<header>
    ⚙️ அட்மின் பூ விலை மேலாண்மை
    <a href="DASHBOARD.php" class="logout-link">🏠 முகப்பு</a>
    <a href="?action=logout" class="logout-link" onclick="return confirm('நீங்கள் system இலிருந்து வெளியேற விரும்புகிறீர்களா?')">Logout ❌</a>
</header>

<div class="container">
    <form method="post" style="margin-bottom:30px;">
        <h2>➕ புதிய பூ சேர்க்க</h2>
        <div style="display: flex; gap: 10px; align-items: center;">
            <input type="text" name="name" placeholder="பூவின் பெயர்" required>
            <input type="number" step="0.01" min="0" name="price" placeholder="விலை ₹" required>
            <button type="submit" name="add" class="btn">சேர்க்க</button>
        </div>
    </form>

    <h2>🔽 தற்போது உள்ள பூவின் பட்டியல்</h2>
    <table>
        <thead>
            <tr>
                <th>அடையாள எண்</th>
                <th>பூவின் பெயர்</th>
                <th>விலை (₹)</th>
                <th>மாற்றம் செய்</th>
                <th>நீக்கு</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($flower = $result->fetch_assoc()): ?>
            <tr>
                <form method="post" class="inline-form">
                    <td><?= $flower['id'] ?></td>
                    <td>
                        <input type="text" name="name" value="<?= htmlspecialchars($flower['name']) ?>" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="price" value="<?= $flower['price'] ?>" required>
                    </td>
                    <td>
                        <input type="hidden" name="id" value="<?= $flower['id'] ?>">
                        <button type="submit" name="update" class="btn">மாற்றம் செய்</button>
                    </td>
                    <td>
                        <a href="?delete=<?= $flower['id'] ?>" onclick="return confirm('நீக்க விரும்புகிறீர்களா?')">
                            <button type="button" class="delete-btn">❌</button>
                        </a>
                    </td>
                </form>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php $conn->close(); ?>
