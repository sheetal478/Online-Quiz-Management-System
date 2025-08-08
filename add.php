<?php
  $servername="localhost";
  $username="root";
  $password="";
  $database="online_quiz";
  $conn=mysqli_connect($servername,$username,$password,$database);
  if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
  }
  if(isset($_POST['submit'])){
    $question_no = $_POST['question_no'];
    $question_text = $_POST['question_text'];
    $correct_choice = $_POST['correct_choice'];
    $choice =  array();
    $choice[1] = $_POST['choice1'];
    $choice[2] = $_POST['choice2'];
    $choice[3] = $_POST['choice3'];
    $choice[4] = $_POST['choice4'];
    $checkQuery = "SELECT * FROM questions WHERE question_no = '{$question_no}'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if(mysqli_num_rows($checkResult) > 0){
        $message = "<span class='alert alert-danger d-block mb-2' style='font-size:1rem;'>Question number already exists. Please choose a different number.</span>";
    } 
    else{
      $query = "INSERT INTO questions (question_no, question_text) VALUES ('{$question_no}', '{$question_text}')";
      $result = mysqli_query($conn,$query);
      if($result){
        foreach ($choice as $option => $value) {
          if($value != ""){
            $is_correct = ($correct_choice == $option) ? 1 : 0;
            $query = "INSERT INTO options(question_num, is_correct, option) VALUES ('{$question_no}', '{$is_correct}', '{$value}')";
            $insert_row = mysqli_query($conn, $query);
            if(!$insert_row){
              die("2nd query for choices could not be executed");
            }
          }
        }
        $message = "<span class='alert alert-success d-block mb-2' style='font-size:1rem;'>Question has been added successfully!</span>";
      } 
      $query = "SELECT * FROM questions";
      $questions = mysqli_query($conn,$query);
      $total = mysqli_num_rows($questions);
      $next = $total+1;
    }
  } else {
    // For the first load, default for next question number
    $query = "SELECT * FROM questions";
    $questions = mysqli_query($conn,$query);
    $total = mysqli_num_rows($questions);
    $next = $total+1;
  }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add a Question</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg,#eef3fb 0%,#d7e1f3 100%);
      min-height: 100vh;
      font-family: "Segoe UI", Arial, sans-serif;
    }
    .add-card {
      background: #fff;
      border-radius: 19px;
      max-width: 470px;
      width: 97vw;
      box-shadow: 0 6px 32px rgba(64,80,130,.16), 0 1.5px 6px rgba(80,120,190,.13);
      margin: 48px auto 0 auto;
      padding: 36px 38px 30px 38px;
      position: relative;
      animation: fadeInUp 0.5s;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(35px);}
      to   { opacity: 1; transform: none;}
    }
    .add-card h1 {
      color: #14297e;
      font-size: 2.05rem;
      text-align: center;
      font-weight: bold;
      margin-bottom: 26px;
      letter-spacing: 0.013em;
    }
    label {
      color: #22335c;
      font-weight: 500;
      margin-bottom: 5px;
      margin-top: 11px;
      font-size: 1.01rem;
      letter-spacing: 0.002em;
      display: block;
    }
    .form-control {
      border-radius: 8px;
      border: 1.4px solid #b8c4e9;
      padding: 10px 14px;
      margin-bottom: 3px;
      box-shadow: none;
      font-size: 16px;
      transition: border 0.24s, box-shadow 0.19s;
      background: #f7faff;
    }
    .form-control:focus {
      border-color: #308cec;
      box-shadow: 0 2px 9px #308cec22;
      background: #eef7fb;
    }
    .form-section {
      margin-bottom: 12px;
    }
    .form-section .input-group-text {
      font-size: 0.97rem;
      background: #e9eefb;
      color: #384da1;
      border-radius: 6px 0 0 6px;
      font-weight: 500;
    }
    .btns-container {
      display: flex;
      gap: 13px;
      margin-top: 25px;
      justify-content: flex-start;
    }
    .the-btn {
      font-weight: 600;
      font-size: 1.04rem;
      border-radius: 8px;
      padding: 10px 28px;
      border: none;
      transition: box-shadow 0.23s, background 0.29s, transform 0.14s;
      letter-spacing: 0.01em;
    }
    .the-btn.btn-success {
      background: linear-gradient(90deg,#3179ed,#079bc9 95%);
      color: #fff;
      box-shadow: 0 4px 16px rgba(49,121,237,0.13);
    }
    .the-btn.btn-success:hover, .the-btn.btn-success:focus {
      background: linear-gradient(90deg,#079bc9, #2970a2 90%);
      color: #fff;
      transform: scale(1.05);
    }
    .the-btn.btn-dark {
      background: linear-gradient(90deg,#474f67,#2b3848 98%);
      color: #fff;
      box-shadow: 0 2px 14px rgba(28, 44, 84, 0.11);
    }
    .the-btn.btn-dark:hover, .the-btn.btn-dark:focus {
      background: linear-gradient(90deg,#29304a,#474f67 98%);
      transform: scale(1.05);
      color: #fff;
    }
    .alert {
      margin-bottom: 21px;
      text-align: center;
      font-size: 1.06rem;
      border-radius: 8px;
      letter-spacing: 0.012em;
    }
    @media (max-width: 600px) {
      .add-card { padding: 24px 4vw;}
      .add-card h1 { font-size: 1.33rem;}
      .the-btn { font-size: .97rem; padding:10px 13vw;}
    }
  </style>
  <script>
    function validateForm() {
      let inputs = document.querySelectorAll('input[type="text"], input[type="number"]');
      for (let input of inputs) {
        if (input.value.trim() === '') {
          alert('Please fill out all fields before submitting the form.');
          input.focus();
          return false;
        }
      }
      return true;
    }
  </script>
</head>
<body>
  <main>
    <div class="add-card shadow">
      <h1>Add a Question</h1>
      <?php if(isset($message)){ echo $message; }?>
      <form method="POST" action="add.php" onsubmit="return validateForm()">
        <div class="form-section">
          <label for="qno">Question no:</label>
          <input type="number" class="form-control" name="question_no" id="qno" value="<?php echo isset($next)?$next:''; ?>" autocomplete="off" required>
        </div>
        <div class="form-section">
          <label for="qtxt">Question text:</label>
          <input type="text" class="form-control" name="question_text" id="qtxt" autocomplete="off" required>
        </div>
        <div class="form-section">
          <label for="c1">Choice 1:</label>
          <input type="text" class="form-control" name="choice1" id="c1" autocomplete="off" required>
        </div>
        <div class="form-section">
          <label for="c2">Choice 2:</label>
          <input type="text" class="form-control" name="choice2" id="c2" autocomplete="off" required>
        </div>
        <div class="form-section">
          <label for="c3">Choice 3:</label>
          <input type="text" class="form-control" name="choice3" id="c3" autocomplete="off" required>
        </div>
        <div class="form-section">
          <label for="c4">Choice 4:</label>
          <input type="text" class="form-control" name="choice4" id="c4" autocomplete="off" required>
        </div>
        <div class="form-section">
          <label for="correct">Correct ans (Choice number):</label>
          <input type="number" class="form-control" min="1" max="4" name="correct_choice" id="correct" autocomplete="off" required>
        </div>
        <div class="btns-container">
          <button type="submit" class="the-btn btn btn-success" name="submit" id="b1">Submit</button>
          <a href="admin.php" class="the-btn btn btn-dark" id="b2">Back</a>
        </div>
      </form>
    </div>
  </main>  
</body>
</html>
