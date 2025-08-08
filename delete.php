<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "online_quiz";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$feedback = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['delete_question']) && $_POST['delete_question'] == 1) {
        if(isset($_POST['id']) && !empty($_POST['id'])){
            $id = mysqli_real_escape_string($conn, $_POST['id']);           
            // Delete question
            $deleteQuestionQuery = "DELETE FROM questions WHERE question_no = $id";
            $deleteQuestionResult = mysqli_query($conn, $deleteQuestionQuery);
            // Delete choices
            $deleteChoicesQuery = "DELETE FROM options WHERE question_num = $id";
            $deleteChoicesResult = mysqli_query($conn, $deleteChoicesQuery);
            if ($deleteQuestionResult && $deleteChoicesResult) {
                $feedback = "<div class='alert alert-success'>Question and its choices deleted successfully.</div>";
            } else {
                $feedback = "<div class='alert alert-danger'>Error deleting question and choices: " . mysqli_error($conn) . "</div>";
            }
        } else {
            $feedback = "<div class='alert alert-warning'>Please provide a valid question ID.</div>";
        }   
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Question</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(115deg, #e4ecf7 20%, #ddebf7 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .del-card {
            background: #fff;
            max-width: 370px;
            width: 90vw;
            margin: 0 auto;
            margin-top: 58px;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(60,70,120,.12);
            padding: 38px 30px 30px 30px;
            text-align: center;
        }
        h2 {
            color: #0b296e;
            font-size: 1.55rem;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 0.01em;
        }
        label {
            font-size: 1.09rem;
            color: #282e3b;
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
            text-align: left;
        }
        .form-control {
            width: 100%;
            font-size: 1.09rem;
            border-radius: 7px;
            border: 1.5px solid #b9c6db;
            padding: 11px 14px;
            margin-bottom: 20px;
            background: #f8fafd;
            transition: border 0.22s, box-shadow 0.15s;
        }
        .form-control:focus {
            border: 1.8px solid #308cec;
            box-shadow: 0 2px 9px #308cec20;
            background: #eef7fb;
        }
        .btn-stack {
            display: flex;
            gap: 14px;
            justify-content: flex-start;
        }
        .the-btn {
            font-size: 1.05rem;
            font-weight: 600;
            padding: 10px 26px;
            border-radius: 8px;
            border: none;
            transition: background 0.2s, color 0.2s, box-shadow 0.18s, transform 0.12s;
        }
        .btn-delete {
            background: linear-gradient(90deg, #cb1663 75%, #760c2f 100%);
            color: #fff;
        }
        .btn-delete:hover, .btn-delete:focus {
            background: linear-gradient(90deg, #8c163d 80%, #cb1663 100%);
            color: #fff;
            transform: scale(1.055);
            box-shadow: 0 2px 10px #cb16632c;
        }
        .btn-secondary {
            background: linear-gradient(90deg, #44626b 70%, #7a96a6 100%);
            color: #fff;
            text-decoration: none;
        }
        .btn-secondary:hover, .btn-secondary:focus {
            background: linear-gradient(90deg, #7a96a6 80%, #44626b 100%);
            color: #fff;
            transform: scale(1.045);
        }
        .alert {
            margin-bottom: 18px;
            margin-top: 5px;
            font-size: 0.98rem;
            padding: 9px 14px;
            border-radius: 6px;
            text-align: center;
        }
        @media (max-width: 500px) {
            .del-card { padding: 24px 2vw; }
        }
    </style>
</head>
<body>
    <div class="del-card shadow">
        <h2>Delete Question</h2>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <?php if(!empty($feedback)){ echo $feedback; } ?>
            <div class="mb-3 text-start">
                <label for="qid">Question ID</label>
                <input type="number" class="form-control" id="qid" name="id" autocomplete="off" min="1" required>
            </div>
            <input type="hidden" name="delete_question" value="1">
            <div class="btn-stack">
                <button type="submit" name="delete" class="the-btn btn-delete">Delete Question</button>
                <a href="admin.php" class="the-btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</body>
</html>
