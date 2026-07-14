<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>News Website - Home</title>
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
        <h2>අලුත්ම පුවත්</h2>
        <?php
        $sql = "SELECT * FROM news ORDER BY created_date DESC";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='news-card'>";
                echo "<h3>" . $row['title'] . "</h3>";
                echo "<p>" . $row['content'] . "</p>";
                echo "<small>ලියූවේ: " . $row['author'] . " | " . $row['created_date'] . "</small>";
                echo "</div><hr>";
            }
        } else {
            echo "පුවත් නැත";
        }
        ?>
    </div>

    <script src="script.js"></script>
</body>
</html>