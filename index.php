 <!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome - RoboApp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: Arial, sans-serif;
    }
    .bg-image {
      background-image: linear-gradient(rgba(0,0,50,0.6), rgba(0,0,50,0.6)), url('tech.jpg');
      height: 100vh;
      background-repeat: no-repeat;
      background-size: cover;
      display: flex; 
      align-items: center;
      justify-content: center;
      background-attachment: fixed;
      background-position: center;
      text-align: center;
    }
    .content-box {
      background: rgba(255, 255, 255, 0.05);
      padding: 70px 80px;
      border-radius: 12px;
      backdrop-filter: blur(6px);
    }
    h2{
      color: white;
      margin-bottom: 20px;
      font-size: 1.8rem;
    }
    #btn-user {
      font-weight: bold;
      font-size: 18px;
      padding: 10px 32px;
      transition: all 0.3s ease;
    }
    #btn-user:hover {
      background-color: #0b5ed7;    /* Darker blue */
      transform: scale(1.05);           /* Slight zoom */
      box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
    }
    #btn3 {
      font-weight: bold;
      font-size: 18px;
      padding: 10px 24px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    #btn3:hover {
       background-color: #198754;   
       transform: scale(1.05);
      box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
    }
    a.signup-link {
      display: block;
      margin-top: 10px;
      color: #fff;
      font-size: 1.2rem;
      text-decoration: none;
    }
    a.signup-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="bg-image">
    <div class="content-box">
      <h2>Take the PHP Quiz now!</h2>
      <a href="login.php">
        <button id="btn-user" class="btn btn-primary btn-lg">Login</button>
      </a>
      <a href="sign.php" class="signup-link">New here? Sign up below</a>
      <form action="sign.php" class="mt-3">
        <button class="btn btn-success" id="btn3" type="submit">Sign up</button>
      </form>
    </div>
  </div>
</body>
</html>
