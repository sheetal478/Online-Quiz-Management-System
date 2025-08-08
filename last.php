<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (isset($_POST['retake'])) {
    header("Location: take_quiz.php");
    exit();
}
if (isset($_POST['logout'])) {
    header("Location: index.php");
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quiz Result</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(115deg, #dde6ff 20%, #f3f0fc 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', Arial, sans-serif;
}
.result-card {
    background: rgba(255,255,255, 0.97);
    border-radius: 22px;
    box-shadow: 0 8px 32px rgba(50,80,180,0.17),
                0 2.5px 9px rgba(93,115,211,0.10);
    padding: 38px 36px 30px 36px;
    max-width: 390px;
    width: 90vw;
    margin: 40px auto 0 auto;
    text-align: center;
    position: relative;
    animation: fadeInScale 0.65s;
}
@keyframes fadeInScale {
    from { opacity: 0; transform: scale(0.97) translateY(30px);}
    to { opacity: 1; transform: scale(1) translateY(0);}
}
.result-card h2 {
    font-size: 2rem;
    letter-spacing: 0.01em;
    color: #172769;
    margin-bottom: 18px;
    font-weight: 700;
}
.result-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 75px;
    min-height: 75px;
    font-size: 2.1rem;
    font-weight: 700;
    background: linear-gradient(130deg, #46a0e4 60%, #173dcf 100%);
    color: #fff;
    border-radius: 50%;
    box-shadow: 0 2px 18px 0 rgba(46,78,200,0.13);
    margin: 18px;
    animation: popIn 0.6s;
}
@keyframes popIn {
    from { transform: scale(0.7);}
    to { transform: scale(1);}
}
.result-card p {
    color: #2d3557;
    font-size: 17.2px;
    margin-bottom: 14px;
}
.button-stack {
    margin-top: 30px;
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.result-btn {
    font-size: 1.09rem;
    font-weight: 600;
    padding: 13px 0;
    border-radius: 8px;
    border: none;
    transition: background 0.3s, box-shadow 0.23s, transform 0.16s;
    box-shadow: 0 2px 13px rgba(46,90,200,0.10);
    outline: none;
}
.result-btn:active { transform: scale(0.98);}
.result-btn.retake {
    background: linear-gradient(90deg,#206ee7,#5ca8ff);
    color: #fff;
    padding: 10px;
}
.result-btn.retake:hover, .result-btn.retake:focus {
    background: linear-gradient(90deg,#5ca8ff,#206ee7);
    box-shadow: 0 5px 24px #5ca8ff37;
}
.result-btn.logout {
    background: linear-gradient(90deg,#1db86f,#38f68a);
    color: #fff;
    padding: 10px;
}
.result-btn.logout:hover, .result-btn.logout:focus {
    background: linear-gradient(90deg,#38f68a,#1db86f);
    box-shadow: 0 4px 19px #41e7c630;
}

/* For very small screens */
@media (max-width: 500px) {
    .result-card { padding: 26px 5vw;}
    .result-card h2 { font-size: 1.45rem;}
    .result-badge { min-width:54px; min-height:54px; font-size: 1.4rem; }
}
</style>
</head>
<body>
    <div class="result-card">
        <h2>Here is your result</h2>
        <p style="margin-bottom:6px; color:#10208B;">
            <span style="font-size:1.2em;">🎉</span> Congratulations! You have completed this test successfully.</p>
        <div>
            <span class="result-badge">
                <?php echo isset($_SESSION['score']) ? $_SESSION['score'] : 0; ?>
            </span>
        </div>
        <p style="margin-bottom: 0.5em;">
            You have <strong style="color:#173dcf;">Scored</strong> above amount of <strong style="color:#173dcf;"><?php echo isset($_SESSION['score']) ? $_SESSION['score'].' points' : '0 points'; ?></strong>.
        </p>
        <?php unset($_SESSION['score']); ?>
        <div class="button-stack">
            <form method="post" action="take_quiz.php" style="margin:0;">
                <button type="submit" name="retake" class="result-btn retake">Retake Quiz</button>
            </form>
            <form method="post" action="index.php" style="margin:0;">
                <button type="submit" name="logout" class="result-btn logout">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
