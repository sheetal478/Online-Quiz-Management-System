<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "online_quiz";
$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $question_no = filter_input(INPUT_POST, 'question_no', FILTER_SANITIZE_NUMBER_INT);
    $question_text = filter_input(INPUT_POST, 'question_text', FILTER_SANITIZE_STRING);
    $correct_choice = filter_input(INPUT_POST, 'correct_choice', FILTER_SANITIZE_NUMBER_INT);
    $choices = $_POST['choice'];

    if (empty($question_no) || empty($question_text) || empty($correct_choice) || in_array('', $choices)) {
        $error = "Please fill in all the fields!";
    } else {
        // Check if the question number already exists
        $checkQuery = "SELECT * FROM questions WHERE question_no = ?";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("i", $question_no);
        $stmt->execute();
        $result = $stmt->get_result();
        $questionExists = $result->num_rows > 0;

        if ($questionExists) {
            $updateQuery = "UPDATE questions SET question_text = ? WHERE question_no = ?";
            $stmt = $conn->prepare($updateQuery);
            $stmt->bind_param("si", $question_text, $question_no);
            $stmt->execute();

            // Delete existing options
            $deleteQuery = "DELETE FROM options WHERE question_num = ?";
            $stmt = $conn->prepare($deleteQuery);
            $stmt->bind_param("i", $question_no);
            $stmt->execute();

            // Insert new options
            for ($i = 1; $i <= 4; $i++) {
                if (!empty($choices[$i])) {
                    $is_correct = ($i == $correct_choice) ? 1 : 0;
                    $insertQuery = "INSERT INTO options (question_num, is_correct, option) VALUES (?, ?, ?)";
                    $stmt = $conn->prepare($insertQuery);
                    $stmt->bind_param("iis", $question_no, $is_correct, $choices[$i]);
                    $stmt->execute();
                }
            }
            $message = "Question has been updated successfully.";
        } else {
            $error = "Question number does not exist. Please enter a valid question number.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Update Question</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(120deg, #eef3fb 0%, #d7e3f3 100%);
      min-height: 100vh;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }
    .update-card {
      background: #fff;
      border-radius: 18px;
      max-width: 500px;
      width: 95vw;
      margin: 48px auto;
      padding: 36px 38px 32px 38px;
      box-shadow: 0 6px 32px rgba(64, 80, 130, 0.16), 0 1.5px 6px rgba(80, 120, 190, 0.13);
      animation: fadeInUp 0.5s ease forwards;
    }
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(35px);
      }
      to {
        opacity: 1;
        transform: none;
      }
    }
    h1 {
      font-size: 2rem;
      text-align: center;
      color: #14297e;
      font-weight: 700;
      margin-bottom: 28px;
      letter-spacing: 0.015em;
    }
    label {
      display: block;
      font-weight: 600;
      color: #2a396d;
      margin-top: 15px;
      margin-bottom: 6px;
      font-size: 1rem;
      letter-spacing: 0.005em;
    }
    input[type="number"],
    input[type="text"] {
      width: 100%;
      border: 1.5px solid #a3afc6;
      border-radius: 7px;
      padding: 10px 14px;
      font-size: 1rem;
      outline: none;
      background-color: #f9fcff;
      transition: border-color 0.25s ease, box-shadow 0.2s ease;
    }
    input[type="number"]:focus,
    input[type="text"]:focus {
      border-color: #3f69d4;
      box-shadow: 0 0 10px #5d83f959;
      background-color: #eef4ff;
    }
    .btns-wrapper {
      margin-top: 32px;
      display: flex;
      gap: 16px;
      justify-content: flex-start;
    }
    .btn-primary,
    .btn-secondary {
      font-weight: 600;
      font-size: 1.1rem;
      border-radius: 8px;
      padding: 10px 32px;
      transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.18s ease;
      box-shadow: 0 3px 18px rgba(58, 100, 221, 0.13);
      cursor: pointer;
      border: none;
    }
    .btn-primary {
      background: linear-gradient(90deg, #276ef1, #4e93ff);
      color: white;
    }
    .btn-primary:hover,
    .btn-primary:focus {
      background: linear-gradient(90deg, #4e93ff, #276ef1);
      box-shadow: 0 6px 28px rgba(58, 100, 221, 0.3);
      transform: scale(1.07);
      outline: none;
    }
    .btn-secondary {
      background: linear-gradient(90deg,#474f67,#2b3848 98%);
      color: #eee;
      text-decoration: none;
    }
    .btn-secondary:hover,
    .btn-secondary:focus {
    background: linear-gradient(90deg,#29304a,#474f67 98%);
      transform: scale(1.05);
    }
    .alert-message {
      margin-top: 18px;
      font-weight: 600;
      font-size: 1rem;
      color: #d43f3a;
      text-align: center;
    }
    .alert-success {
      color: #276f27;
    }
    @media (max-width: 600px) {
      .update-card {
        padding: 26px 5vw;
      }
      h1 {
        font-size: 1.5rem;
      }
      .btns-wrapper {
        flex-direction: column;
        align-items: stretch;
      }
      .btn-primary,
      .btn-secondary {
        width: 100%;
        font-size: 1rem;
        padding: 12px;
      }
    }
  </style>
</head>
<body>
  <main>
    <section class="update-card" aria-label="Update Question Form">
      <h1>Update Question</h1>
      <?php 
      if (isset($message)) {
          echo '<p class="alert-message alert-success">' . htmlspecialchars($message) . '</p>';
      }
      if (isset($error)) {
          echo '<p class="alert-message">' . htmlspecialchars($error) . '</p>';
      }
      ?>
      <form method="POST" action="update.php" novalidate>
        <label for="question_no">Question Number</label>
        <input type="number" id="question_no" name="question_no" min="1" required aria-required="true" />

        <label for="question_text">Question Text</label>
        <input type="text" id="question_text" name="question_text" required aria-required="true" />

        <?php for ($i = 1; $i <= 4; $i++) : ?>
          <label for="choice_<?php echo $i; ?>">Choice <?php echo $i; ?></label>
          <input type="text" id="choice_<?php echo $i; ?>" name="choice[<?php echo $i; ?>]" required aria-required="true" />
        <?php endfor; ?>

        <label for="correct_choice">Correct Answer (Choice Number)</label>
        <input type="number" id="correct_choice" name="correct_choice" min="1" max="4" required aria-required="true" />

        <div class="btns-wrapper">
          <button type="submit" class="btn-primary" name="submit" id="b1">Update</button>
          <a href="admin.php" class="btn-secondary" id="b2">Back</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
