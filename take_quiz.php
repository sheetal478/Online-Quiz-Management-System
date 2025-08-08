 <?php
include 'db.php';
session_start();
$number = isset($_GET['n']) ? $_GET['n']:1;
// query for question
$query = "SELECT * FROM questions WHERE question_no = $number";
//get the ques
$result = mysqli_query($conn,$query);
$question = mysqli_fetch_assoc($result);
// get choices
$query = "SELECT * FROM options WHERE question_num = $number";
$choices = mysqli_query($conn,$query);
//get total ques
$query = "SELECT * FROM questions";
$total_ques = mysqli_num_rows(mysqli_query($conn,$query));
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PHP Quiz</title>
<style type="text/css">
body {
  background: linear-gradient(115deg, #ece9f7 20%, #ddebf7 100%);
  min-height: 100vh;
  font-family: "Segoe UI", Arial, sans-serif;
}
.quiz-card {
  background: rgba(255,255,255,0.93);
  max-width: 600px;
  margin: 40px auto 0 auto;
  border-radius: 23px;
  box-shadow: 0 8px 36px rgba(0,70,140,0.13), 0 1.5px 7px rgba(64,81,181,0.14);
  padding: 40px 32px 32px 32px;
  position: relative;
}
.current {
  padding: 7px 16px;
  background-color: #e9e8ff;
  border-radius: 8px;
  border: none;
  margin: 0 0 22px 0;
  font-size: 17.5px;
  display: inline-block;
  font-weight: 500;
  letter-spacing: 0.02em;
  color: #334275;
}
.question {
  font-size: 20px;
  margin-bottom: 26px;
  color: #18224c;
  font-weight: bold;
}

.choicess { 
  list-style: none;
  font-size: 19px;
  color: #10212a;
  margin: 0;
  padding: 0;
}
.choicess li {
  margin-bottom: 12px;
  border-radius: 9px;
  border: 1.2px solid #ced3e2;
  background: #f8faff;
  transition: border 0.18s, background 0.15s, box-shadow 0.14s;
  overflow: hidden;
}
.choicess li:hover, .choicess input[type="radio"]:focus + label {
  border: 2px solid #3366cc;
  background: #e8f2fe;
  box-shadow: 0 3px 13px rgba(51,102,204,0.07);
}
.choicess input[type="radio"] {
  accent-color: #3366cc;
  transform: scale(1.15);
  margin-right: 12px;
}

.choicess label {
  cursor: pointer;
  display: flex;
  align-items: center;
  padding: 12px 14px;
  font-size: 1.08em;
  width: 100%;
  user-select: none;
}

.in1 {
  display: block;
  margin: 30px 0 0 auto;
  font-weight: 600;
  padding: 12px 38px;
  background: linear-gradient(90deg, #0466c8, #00b4d8);
  color: #fff;
  font-size: 1.11rem;
  border-radius: 8px;
  border: none;
  letter-spacing: 0.02em;
  cursor: pointer;
  box-shadow: 0 3px 17px 0 rgba(0, 87, 210, 0.09);
  transition: background 0.3s, box-shadow 0.3s, transform 0.16s;
}
.in1:hover, .in1:focus {
  background: linear-gradient(90deg, #00b4d8, #0466c8);
  box-shadow: 0 8px 25px rgba(0,150,200,0.18);
  outline: none;
  transform: scale(1.048);
}
.prev-btn {
  font-weight: bold;
  padding: 12px 24px;
  background: linear-gradient(90deg, #0466c8, #00b4d8);
  color: #fff;
  font-size: 1.11rem;
  margin: 32px 0 0 auto;
  border-radius: 8px;
  border: none;
  letter-spacing: 0.02em;
  cursor: pointer;
  box-shadow: 0 3px 17px 0 rgba(0, 87, 210, 0.09);
  transition: background 0.3s, box-shadow 0.3s, transform 0.16s;
  min-width: 80px;
  text-align: center;
  display: block;
  text-decoration: none;
}

.prev-btn:hover, .prev-btn:focus {
  background: linear-gradient(90deg, #00b4d8, #0466c8);
  box-shadow: 0 8px 25px rgba(0,150,200,0.18);
  outline: none;
  transform: scale(1.048);
  color: #fff;
}
.button-group {
  display: flex;
  justify-content: flex-start; /* NEW: left-aligns contents */
  margin-top: 30px;
  gap: 14px; /* Adds space between buttons */
  max-width: 100%;
}

.error {
  background: rgba(255,52,52,0.17);
  color: #bb0018;
  padding: 11px 22px;
  border-radius: 7.5px;
  font-size: 16.3px;
  margin: 18px 0 0 0;
  border: 1.2px solid #fc7c7c;
  display: flex;
  align-items: center;
  gap: 8px;
  animation: fadeInDown 0.38s;
  font-weight: 500;
}
@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-10px);}
  to { opacity: 1; transform: translateY(0);}
}

/* Responsive tweaks */
@media (max-width: 700px) {
  .quiz-card { max-width: 96vw; padding: 27px 3vw;}
  .question { font-size: 18px;}
  .in1 { font-size: 1rem; padding: 10px 14vw;}
}
</style>
<script type="text/javascript">
function validateForm() {
  var selectedOption = document.querySelector('input[name="choice"]:checked');
  if (!selectedOption) {
    alert("Please select an option before moving to the next question.");
    return false;
  }
  return true;
}

// Auto-dismiss error messages, if present
document.addEventListener('DOMContentLoaded', function() {
  var err = document.querySelector('.error');
  if (err) {
    setTimeout(function() {
      err.style.opacity = '0';
      setTimeout(() => err.remove(), 420);
    }, 2600);
  }
});
</script>
</head>
<body>
<main>
  <div class="quiz-card">
    <div class="current">Question <?php echo $number; ?> of <?php echo $total_ques; ?></div>
    <p class="question"><?php echo $question['question_text']; ?></p>
    <form method="POST" action="process.php" onsubmit="return validateForm();">
      <ul class="choicess">
      <?php
        while($row = mysqli_fetch_assoc($choices)) {
      ?>
        <li>
          <label>
            <input type="radio" name="choice" value="<?php echo $row['id']; ?>">
            <?php echo htmlspecialchars($row['option']); ?>
          </label>
        </li>
      <?php } ?>
      </ul>
      <?php
      // Display error message if exist
        if(isset($_SESSION['error'])) {
          echo '<div class="error">&#9888; ' . $_SESSION['error'] . '</div>';  
          unset($_SESSION['error']);
        }
      ?>
      <input type="hidden" name="number" value="<?php echo $number; ?>">
      <div class="button-group">
  <?php if($number > 1): ?>
    <a href="?n=<?php echo $number - 1; ?>" class="prev-btn in1">
      Previous
    </a>
  <?php endif; ?>

  <input type="submit" name="submit" class="in1" style="margin-left: 12px;" value="<?php echo ($number == $total_ques) ? 'Finish' : 'Next'; ?>" id="nextBtn">
</div>
</main>
</body>
</html>
 