
   <?php
         $user=$_SESSION["user"] ?? $_SESSION["logeduser"] ?? [];
         $Tasks=$tasks ?? [];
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
        .sidebar ul li { padding: 10px; margin: 5px 0; border-radius: 6px; cursor: pointer; 
           
        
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
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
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

.tasks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 15px;
    margin-top: 15px;
}
.task-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.task-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.task-card h5 {
    margin-bottom: 8px;
    font-size: 16px;
    color: #1e293b;
}
.task-card p {
    font-size: 14px;
    color: #4b5563;
    line-height: 1.4;
    white-space: pre-wrap;
    word-wrap: break-word;
}

/* Action buttons */
.task-actions {
    display: flex;
    gap: 10px;
    margin-top: 12px;
    flex-wrap: wrap;
}
.task-actions form { margin: 0; }

.btn {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: transform .15s ease, box-shadow .15s ease, background .2s ease;
}
.btn:hover { transform: translateY(-1px); box-shadow: 0 3px 8px rgba(0,0,0,0.08); }

.btn-edit { background: #3b82f6; color: #fff; }
.btn-edit:hover { background: #2563eb; }

.btn-delete { background: #ef4444; color: #fff; }
.btn-delete:hover { background: #dc2626; }


    </style>
</head>
<body>
    <div class="sidebar">
        <h2>My Dashboard</h2>
        <ul>
             <li ><a href=" /practice_mvc/home" style="color:white;text-decoration-line: none;">Home</a></li>
          
            
                <?php if(!empty($user["role"])&&$user["role"]!="admin"): ?>
                    <li><a href="/practice_mvc/task/form" style="color:white;text-decoration-line: none;">Add task</a></li>
                    <li><a href="/practice_mvc/task/all" style="color:white;text-decoration-line: none;">Tasks</a></li>
                 <li><a href="/practice_mvc/task/completed" style="color:white;text-decoration-line: none;">Completed</a></li>

                <?php endif  ?>
             <li><a href="/practice_mvc/logout"  style="color:white;text-decoration-line: none;">logout</a></li>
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
           <div class="card">
    <h4>My Tasks</h4>
    <?php if (!empty($Tasks)): ?>
        <div class="tasks-grid">
            <?php foreach ($Tasks as $task): ?>
                <div class="task-card">
                    <h5><?php echo htmlspecialchars($task["description"] ?? ""); ?></h5>
                    <p><?php echo nl2br(htmlspecialchars($task["content"] ?? "")); ?></p>

                    <div class="task-actions">
                        <!-- Update -->
                        <a class="btn btn-edit"
                           href="/practice_mvc/task/updateForm?id=<?php echo $task['id'];?>">
                           Update
                        </a>

                        <!-- Delete (POST) -->
                        <form action="/practice_mvc/task/delete?id=<?php echo $task['id'];?>"
                              method="post"
                              onsubmit="return confirm('Delete this task?');">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No tasks available.</p>
    <?php endif; ?>
</div>

    </div>
</body>
</html>




