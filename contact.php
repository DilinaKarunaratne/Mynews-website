<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact - News Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>📰 මගේ පුවත් වෙබ් අඩවිය</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="admin.php">Admin</a>
        </nav>
    </header>

    <div class="container">
        <h2>අපිව සම්බන්ධ කරගන්න</h2>
        <form id="contactForm" method="POST" action="contact.php">
            <label>ඔබගේ නම:</label>
            <input type="text" id="name" name="name" placeholder="ඔබගේ නම ඇතුළත් කරන්න" required><br>

            <label>විද්‍යුත් තැපෑල:</label>
            <input type="email" id="email" name="email" placeholder="your@email.com" required><br>

            <label>පණිවිඩය:</label>
            <textarea id="message" name="message" placeholder="ඔබගේ පණිවිඩය..." required></textarea><br>

            <button type="submit">යවන්න</button>
        </form>

        <?php
        // ===== INSERT operation for contacts =====
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $message = $_POST['message'];
            
            $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";
            if ($conn->query($sql) === TRUE) {
                echo "<p style='color:green; font-weight:bold;'>✅ ස්තුතියි! ඔබගේ පණිවිඩය ලැබුණා.</p>";
            } else {
                echo "<p style='color:red;'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        }
        ?>
    </div>

    <script src="script.js"></script>
</body>
</html>