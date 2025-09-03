<?php
  $dataLogin = $_SESSION["logeduser"] ?? [];
  $dataSignup = $_SESSION["user"] ?? [];

  if (empty($_SESSION["logeduser"]) && empty($_SESSION["user"])) {
      header("Location: /practice_mvc/loginForm");
  }

  $user = $_SESSION["user"] ?? $_SESSION["logeduser"] ?? [];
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

    /* Dashboard content */
    .content {
      padding: 30px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }

    /* Task form card */
    .task-form {
      background: white;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 500px;
      transition: transform 0.2s ease;
    }

    .task-form:hover {
      transform: translateY(-2px);
    }

    .task-form h2 {
      margin-bottom: 20px;
      text-align: center;
      color: #1e293b;
      font-size: 20px;
    }

    .task-form label {
      display: block;
      margin-top: 15px;
      margin-bottom: 6px;
      font-weight: bold;
      color: #374151;
      font-size: 14px;
    }

    .task-form input,
    .task-form textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 14px;
      background-color: #f9fafb;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .task-form input:focus,
    .task-form textarea:focus {
      outline: none;
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    }

    .task-form textarea {
      resize: vertical;
      min-height: 100px;
    }

    /* Buttons */
    .btn-update {
      width: 100%;
      margin-top: 20px;
      padding: 12px;
      border-radius: 8px;
      background: #3bf651ff;
      color: white;
      font-size: 15px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-update:hover {
      background: #0a2e13ff;
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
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
      <li><a href="/practice_mvc/task/all">Tasks</a></li>
      <li><a href="/practice_mvc/logout">Logout</a></li>
    </ul>
  </div>

  <div class="main">
    <div class="topbar">
      <h3>Dashboard</h3>
      <div class="auth-buttons">
        <?php if (!empty($user)): ?>
          <h6>
            <?php
            echo htmlspecialchars($user["name"]);
            echo "<br>";
            echo htmlspecialchars($user["role"]);
            ?>
          </h6>
        <?php else: ?>
          <a href="/practice_mvc/signupForm" class="btn-sign">Sign Up</a>
          <a href="/practice_mvc/loginForm" class="btn-login">Login</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="content">
      <form class="task-form" action="/practice_mvc/task/update?id=<?php echo $task["id"]?>" method="post">
        <h2>Update Task</h2>

        <label for="description">Task Description</label>
        <input type="text" id="description" name="description"
          value="<?php echo htmlspecialchars($task['description'] ?? ''); ?>"
          placeholder="Enter short description" required>

        <label for="content">Task Content</label>
        <textarea id="content" name="content" placeholder="Enter task details" required><?php 
          echo htmlspecialchars($task['content'] ?? '');
        ?></textarea>

        <button type="submit" class="btn-update">Update Task</button>
      </form>
    </div>
  </div>
</body>
</html>
