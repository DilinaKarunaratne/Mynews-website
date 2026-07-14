<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - News Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>📰 පාලක පුවරුව (Admin)</h1>
        <nav>
            <a href="index.php">🏠 Home</a>
            <a href="about.php">ℹ️ About</a>
            <a href="contact.php">📞 Contact</a>
            <a href="admin.php">🔧 Admin</a>
        </nav>
    </header>

    <div class="container">
        <!-- ===== INSERT - නව පුවතක් එකතු කරන්න ===== -->
        <div style="background:#f0f8ff; padding:20px; border-radius:10px; margin-bottom:30px;">
            <h2 style="color:#2c3e50;">➕ නව පුවතක් එකතු කරන්න</h2>
            <form method="POST" action="admin.php">
                <label>ශීර්ෂය:</label>
                <input type="text" name="title" placeholder="පුවතේ ශීර්ෂය..." required><br>
                <label>අන්තර්ගතය:</label>
                <textarea name="content" placeholder="පුවතේ අන්තර්ගතය..." required></textarea><br>
                <label>කර්තෘ:</label>
                <input type="text" name="author" placeholder="කර්තෘගේ නම..."><br>
                <button type="submit" name="insert" style="background:#27ae60;">✅ පුවත එකතු කරන්න</button>
            </form>
        </div>

        <?php
        // ===== INSERT operation =====
        if (isset($_POST['insert'])) {
            $title = $_POST['title'];
            $content = $_POST['content'];
            $author = $_POST['author'];
            
            $sql = "INSERT INTO news (title, content, author) VALUES ('$title', '$content', '$author')";
            if ($conn->query($sql) === TRUE) {
                echo "<p style='color:green; font-weight:bold;'>✅ පුවත සාර්ථකව එකතු විය!</p>";
                echo "<meta http-equiv='refresh' content='2'>"; // Refresh after 2 seconds
            } else {
                echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
            }
        }

        // ===== DELETE operation =====
        if (isset($_GET['delete'])) {
            $id = $_GET['delete'];
            $sql = "DELETE FROM news WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo "<p style='color:green; font-weight:bold;'>🗑️ පුවත මකා දමන ලදී!</p>";
                echo "<meta http-equiv='refresh' content='2'>";
            }
        }

        // ===== UPDATE operation =====
        if (isset($_POST['update'])) {
            $id = $_POST['id'];
            $title = $_POST['title'];
            $content = $_POST['content'];
            $author = $_POST['author'];
            
            $sql = "UPDATE news SET title='$title', content='$content', author='$author' WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo "<p style='color:green; font-weight:bold;'>✅ පුවත යාවත්කාලීන කරන ලදී!</p>";
                echo "<meta http-equiv='refresh' content='2'>";
            }
        }
        ?>

        <hr>

        <!-- ===== SELECT - සියලුම පුවත් පෙන්වන්න ===== -->
        <h2>📋 සියලුම පුවත්</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>ශීර්ෂය</th>
                <th>අන්තර්ගතය</th>
                <th>කර්තෘ</th>
                <th>දිනය</th>
                <th>ක්‍රියා</th>
            </tr>
            <?php
            $sql = "SELECT * FROM news ORDER BY created_date DESC";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td><strong>" . $row['title'] . "</strong></td>";
                    echo "<td>" . substr($row['content'], 0, 50) . "...</td>";
                    echo "<td>" . $row['author'] . "</td>";
                    echo "<td>" . $row['created_date'] . "</td>";
                    echo "<td>
                            <a href='admin.php?edit=" . $row['id'] . "' style='color:#f39c12;'>✏️ Edit</a> | 
                            <a href='admin.php?delete=" . $row['id'] . "' onclick='return confirmDelete()' style='color:#e74c3c;'>🗑️ Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>📭 පුවත් නැත</td></tr>";
            }
            ?>
        </table>

        <!-- ===== UPDATE - Edit form (UPDATE) ===== -->
        <?php
        if (isset($_GET['edit'])) {
            $id = $_GET['edit'];
            $sql = "SELECT * FROM news WHERE id=$id";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            if ($row) {
                ?>
                <div style="background:#fff3cd; padding:20px; border-radius:10px; margin-top:30px; border-left:5px solid #f39c12;">
                    <h2 style="color:#f39c12;">✏️ පුවත සංස්කරණය කරන්න</h2>
                    <form method="POST" action="admin.php">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <label>ශීර්ෂය:</label>
                        <input type="text" name="title" value="<?php echo $row['title']; ?>" required><br>
                        <label>අන්තර්ගතය:</label>
                        <textarea name="content" required><?php echo $row['content']; ?></textarea><br>
                        <label>කර්තෘ:</label>
                        <input type="text" name="author" value="<?php echo $row['author']; ?>"><br>
                        <button type="submit" name="update" style="background:#f39c12;">🔄 යාවත්කාලීන කරන්න</button>
                        <a href="admin.php" style="margin-left:10px;">⬅️ ආපසු</a>
                    </form>
                </div>
                <?php
            }
        }
        ?>
    </div>

    <script src="script.js"></script>
</body>
</html>