

<?php



  // $dataLogin=$_SESSION["logeduser"] ?? [];
  // $dataSignup=$_SESSION["user"] ?? [];
 
 

  // if(empty($_SESSION["logeduser"])&& empty($_SESSION["user"]) ){

  //     header("Location: /practice_mvc/loginForm");
     
  // }

 

?>

  <!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      display: flex;
      background-color: #f4f6f8;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background-color: #1e293b;
      color: white;
      height: 100vh;
      padding: 20px;
      position: fixed;
    }

    .sidebar h2 {
      margin-bottom: 20px;
      font-size: 22px;
    }

    .sidebar ul {
      list-style: none;
    }

    .sidebar ul li {
      padding: 10px;
      margin: 5px 0;
      border-radius: 6px;
    }

    .sidebar ul li a {
      color: white;
      text-decoration: none;
      display: block;
    }

    .sidebar ul li:hover {
      background-color: #334155;
    }

    /* Main content */
    .main {
      margin-left: 250px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    /* Top bar */
    .topbar {
      background-color: white;
      padding: 15px 20px;
      border-bottom: 1px solid #ddd;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    /* Auth buttons */
    .auth-buttons a {
      text-decoration: none;
      padding: 8px 16px;
      margin-left: 10px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: bold;
      color: white;
      transition: background 0.3s ease;
    }

    .btn-sign {
      background-color: #3b82f6;
    }

    .btn-sign:hover {
      background-color: #2563eb;
    }

    .btn-login {
      background-color: #10b981;
    }

    .btn-login:hover {
      background-color: #059669;
    }

    /* Dashboard content */
    .content {
      padding: 20px;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    /* Task form */
    .task-form {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      margin: 0 auto;
    }

    .task-form h2 {
      margin-bottom: 15px;
      text-align: center;
    }

    .task-form label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }

    .task-form input,
    .task-form textarea,
    .task-form button {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .task-form textarea {
      resize: vertical;
      min-height: 80px;
    }

    .task-form button {
      background: #4CAF50;
      color: white;
      border: none;
      margin-top: 15px;
      cursor: pointer;
      font-weight: bold;
    }

    .task-form button:hover {
      background: #45a049;
    }

    /* Responsive */
    @media(max-width: 768px) {
      .sidebar {
        width: 200px;
      }

      .main {
        margin-left: 200px;
      }
    }

    @media(max-width: 576px) {
      .sidebar {
        display: none;
      }

      .main {
        margin-left: 0;
      }
    }
  </style>
</head>

<body>
  <div class="sidebar">
    <h2>My Dashboard</h2>
    <ul>
      <li><a href="/practice_mvc/home">Home</a></li>
      
      <li><a href="/practice_mvc/task/form">Add Task</a></li>
       <li><a href="/practice_mvc/task/all" style="color:white;text-decoration-line: none;">Tasks</a></li>
      <li><a href="/practice_mvc/task/completed" style="color:white;text-decoration-line: none;">Completed</a></li>

      <li><a href="/practice_mvc/logout">Logout</a></li>
    </ul>
    
  </div>

  <?php
  $user = $_SESSION["user"] ?? $_SESSION["logeduser"] ?? [];
  ?>

  <div class="main">
    <div class="topbar">
      <h3>Dashboard</h3>
      <div class="auth-buttons">
        <?php if (!empty($user)): ?>
          <h5>
            <?php
            echo htmlspecialchars($user["name"]);
            echo "<br>";
            echo htmlspecialchars($user["role"]);
            ?>
          </h5>
        <?php else: ?>
          <a href="/practice_mvc/signupForm" class="btn-sign">Sign Up</a>
          <a href="/practice_mvc/loginForm" class="btn-login">Login</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="content">
      <form class="task-form" action="/practice_mvc/task/add" method="post">
        <h2>Create Task</h2>

        <label for="description">Task Description</label>
        <input type="text" id="description" name="description" placeholder="Enter short description" >

        <label for="content">Task Content</label>
        <textarea id="content" name="content" placeholder="Enter task details" required></textarea>

        <button type="submit">Save Task</button>
      </form>
    </div>
  </div>
</body>

</html>



