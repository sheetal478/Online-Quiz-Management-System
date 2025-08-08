<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "user15";
$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT username, password FROM users";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>User Table</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
      body {
        background: linear-gradient(115deg, #ecf1fd 20%, #ddebf7 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Arial, sans-serif;
        padding-top: 60px;
      }
      .user-list-card {
        background: #fff;
        max-width: 550px;
        margin: 35px auto 0;
        border-radius: 17px;
        box-shadow: 0 4px 30px rgba(70,90,150,.13);
        padding: 32px 34px;
        min-height: 200px;
        animation: fadeIn 0.6s;
      }
      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(40px);}
        to { opacity: 1; transform: none;}
      }
      h2 {
        color: #132865;
        font-weight: bold;
        margin-bottom: 20px;
        font-size: 1.8rem;
        letter-spacing: 0.01em;
        text-align: center;
      }
      table {
        width: 100%;
        border-collapse: collapse;
        background: #fcfdff;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 0;
      }
      th, td {
        text-align: left;
        padding: 12px 14px;
        font-size: 1.07rem;
      }
      th {
        background: #e7eefd;
        color: #22346a;
        font-weight: 600;
      }
      tr:nth-child(even) {
        background: #f7fafd;
      }
      tr:hover {
        background: #eef6ff;
        transition: background 0.2s;
      }
      .no-results {
        color: #c92a2a;
        font-size: 1.14rem;
        text-align: center;
        padding: 18px;
      }
      @media (max-width: 600px) {
        .user-list-card { padding: 9vw 1vw; }
        th, td { font-size: 0.99rem; padding: 11px 5px; }
        h2 { font-size: 1.25rem;}
      }
  </style>
</head>
<body>
  <div class="user-list-card">
    <h2>User List</h2>
    <?php if (mysqli_num_rows($result) > 0): ?>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Username</th>
              <th>Password Hash</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td style="word-break: break-all; color: #355c92;"><?php echo htmlspecialchars($row["password"]) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="no-results">No users found in the database.</div>
    <?php endif; ?>
  </div>
</body>
</html>
<?php
mysqli_close($conn);
?>
