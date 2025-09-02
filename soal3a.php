<?php
// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db = "testdb";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ambil parameter pencarian hobi jika ada
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Query untuk laporan hobi
$sql = "SELECT hobi, COUNT(DISTINCT person_id) AS jumlah_person
        FROM hobi";

if ($search != '') {
    $sql .= " WHERE hobi LIKE '%$search%'";
}

$sql .= " GROUP BY hobi
          ORDER BY jumlah_person DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hobi</title>
</head>
<body>
    <h1>Laporan Jumlah Orang per Hobi</h1>

    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by hobi" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Hobi</th>
                <th>Jumlah Person</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['hobi']); ?></td>
                        <td><?php echo $row['jumlah_person']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="2">No data found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

<?php
$conn->close();
?>