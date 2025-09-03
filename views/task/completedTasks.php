
   <?php
         $user=$_SESSION["user"] ?? $_SESSION["logeduser"] ?? [];
         
         

    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { display: flex; background-color: #f4f6f8; }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #1e293b;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
           
        }
        .sidebar h2 { margin-bottom: 20px; font-size: 22px; }
        .sidebar ul { list-style: none; }
        .sidebar ul li { padding: 10px; margin: 10px 0; border-radius: 6px; cursor: pointer; 
           
        
        }
        .sidebar ul li:hover { background-color: #334155; }

        /* Main content */
        .main {
            margin-left: 250px;
            flex: 1;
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

/* Button styles */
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

/* Sign Up button */
.btn-sign {
    background-color: #3b82f6; /* blue */
}
.btn-sign:hover {
    background-color: #2563eb; /* darker blue */
}

/* Login button */
.btn-login {
    background-color: #10b981; /* green */
}
.btn-login:hover {
    background-color: #059669; /* darker green */
}

        /* Dashboard content */
        .content {
            padding: 20px;
        }
        .card {
            background: white;
            height:80px;
            color:black;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition:all 1s;
            /* transition-delay: .2s; */
        }

        .card:hover{
            height:100px;
            background-color:#1e293b;
            color:white;
        }

        /* Responsive */
        @media(max-width: 768px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; }
        }
        @media(max-width: 576px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>My Dashboard</h2>
        <ul>
             <li ><a href="/practice_mvc/home" style="color:white;text-decoration-line: none;">Home</a></li>
                <?php if(!empty($user["role"])&&$user["role"]=="admin"): ?>
                    <li><a href="user/all" style="color:white;text-decoration-line: none;">Users</a></li>
                    <?php endif ?>
                <?php if(!empty($user["role"])&&$user["role"]!="admin"): ?>
                    <li><a href="/practice_mvc/task/form" style="color:white;text-decoration-line: none;">Add task</a></li>
                    <li><a href="/practice_mvc/task/all" style="color:white;text-decoration-line: none;">Tasks</a></li>
                    <li><a href="/practice_mvc/task/completed" style="color:white;text-decoration-line: none;">Completed</a></li>
                <?php endif  ?>
             <li><a href="/practice_mvc/logout"  style="color:white;text-decoration-line: none;">Logout</a></li>
        </ul>
    </div>

    <div class="main">
       <div class="topbar">
         <h3>Dashboard</h3>
            <div class="auth-buttons">
                        <?php if (!empty($user)): ?>
                         <h5> <?php echo $user["name"];
                                    echo "<br>";
                                    echo $user["role"];
                                    ?> </h5>
                     <?php else: ?>
                           <a href="/practice_mvc/signupForm" class="btn btn-sign">Sign Up</a>
                           <a href="/practice_mvc/loginForm" class="btn btn-login">Login</a>
                     <?php endif; ?>
                

       </div>
    </div>

        <div class="content">
           <div class="content">
    <?php if (!empty($completedTasks)): ?>
        <?php foreach($completedTasks as $task): ?>
            <div class="card">
                <h4><?= htmlspecialchars($task['description']) ?></h4>
                <p><strong>Content:</strong> <?= htmlspecialchars($task['content']) ?></p>
                <p><strong>Status:</strong> <?= !empty($task['deleted']) ? "Completed" : "Pending" ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="color: gray; font-style: italic;">No completed tasks found.</p>
    <?php endif; ?>
</div>

        </div>
    </div>
</body>
</html>
