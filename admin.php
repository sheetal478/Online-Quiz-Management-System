<?php 
session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* DON’T TOUCH BACKGROUND IMAGE */
    .bg-image {
      background-image: linear-gradient(rgba(0,0,50,0.7),rgba(0,0,50,0.7)), url(tech2.jpg);
      height: 100vh;
      background-repeat: no-repeat;
      background-size: cover;
      display: flex; 
      align-items: center;
      justify-content: center;
      background-attachment: fixed;
      background-position: center;
      position: relative;
    }

    /* Navbar style fix */
    .full-width-navbar {
      width: 100vw;
      left: 0;
      top: 0;
      position: absolute;
      z-index: 2;
      background: rgba(255,255,255,0.97);
      border-bottom: 1.5px solid #e0eaf6;
      box-shadow: 0 3px 16px rgba(0,30,80,0.07);
      padding-top: 0;
      padding-bottom: 0;
    }
    .navbar-brand {
      font-family: 'Bell MT', serif;
      font-size: 22px;
      color: #192484 !important;
      background-color: ghostwhite;
      font-weight: bold;
      letter-spacing: 0.03em;
    }
    #new {
      font-size: 21px;
      margin-left: 5px;
      color: #256ec3;
      vertical-align: middle;
    }
    .navbar-toggler {
      border: none;
      box-shadow: none;
      background: #f0f4ff;
      color: #1c3564;
      border-radius: 8px;
      font-size: 21px;
      font-weight: bold;
      padding: 8px 22px;
      margin-left: 15px;
      transition: background 0.24s, color 0.21s;
    }
    .navbar-toggler:hover, .navbar-toggler:focus {
      background: #dde7fc;
      color: #10347b;
      outline: none;
    }
    .lists{
      list-style: none;
    }

    /* Offcanvas menu and list styling */
    .offcanvas-title {
      color: #3b5d2e;
      font-weight: 700;
      letter-spacing: 0.02em;
      font-size: 1.35rem;
    }
    .offcanvas-body ul {
      padding: 0;
      margin: 0;
    }
    .offcanvas-body li {
      margin-bottom: 10px;
    }
    .offcanvas-body a {
      text-decoration: none;
      color: #204095;
      font-weight: 500;
      font-size: 1.08rem;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 6px;
      border-radius: 7px;
      transition: background 0.2s, border-left 0.18s, color 0.22s;
    }
    .offcanvas-body a:hover, .offcanvas-body a:focus {
      background-color: #e8ebef;
      color: #0c3867;
      border-left: 4px solid #206ee7;
      outline: none;
    }

    /* Heading improvements */
    .heading {
      color: #fff;
      position: absolute;
      top: 58%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      font-size: 2.3rem;
      font-weight: bold;
      z-index: 1;
      padding: 26px 38px 25px 38px;
      border-radius: 21px;
      letter-spacing: 0.02em;
      text-shadow: 0 2px 12px rgba(34,52,168,0.08);
      max-width: 95vw;
    }
    @media (max-width: 700px) {
      .heading { font-size: 1.18rem; padding: 13px 7vw;}
      .navbar-brand { font-size: 1.07rem; }
    }
    .dv1 {
      background-color: #f7f8fc;
    }
  </style>
</head>
<body>
  <div class="bg-image">

    <!-- Fixed navbar at top of screen -->
    <nav class="navbar full-width-navbar navbar-light">
      <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
          <a href="#" class="navbar-brand">Click there to create changes <i id="new" class="fa-solid fa-arrow-right"></i></a>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#cnvs" aria-label="Open admin menu">
          <span style="font-family:'Gabriola';letter-spacing:0.03em;">CLICK ME</span>
          <i class="fa-solid fa-bars" style="margin-left:7px;"></i>
        </button>
      </div>
    </nav>

    <!-- Offcanvas admin sidebar -->
    <div class="offcanvas offcanvas-end dv1" tabindex="-1" id="cnvs">
      <div class="offcanvas-header">
        <h2 class="offcanvas-title">User profile and Question Management</h2>
        <button class="btn btn-close" data-bs-dismiss="offcanvas"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="lists">
          <li><a href="add.php"><i class="fa-solid fa-plus"></i> Add questions</a></li>
          <li><a href="update.php"><i class="fa-solid fa-pen-to-square"></i> Update questions</a></li>
          <li><a href="delete.php"><i class="fa-solid fa-trash"></i> Delete questions</a></li>
          <li><a href="user.php"><i class="fa-solid fa-user"></i> Show user's info.</a></li>
        </ul>
      </div>
    </div>

    <!-- Main page heading centered on background -->
    <p class="heading">
      Welcome to the admin panel! <br>
      From here on, you can make changes in the quiz.
    </p>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
