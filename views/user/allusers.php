<?php
  $dataLogin=$_SESSION["logeduser"] ?? [];
  $dataSignup=$_SESSION["user"] ?? [];
 
  if(!empty($dataLogin)&&$dataLogin["role"]!="admin"){
    echo "you are not allowed";
    exit();
  }
  if(!empty($dataSignup)&&$dataSignup["role"]!="admin"){
    echo "you are not allowed";
    exit();
  }

  if(empty($_SESSION["logeduser"])&& empty($_SESSION["user"]) ){
      header("Location: /practice_mvc/loginForm");
  }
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
        .sidebar { width: 250px; background-color: #1e293b; color: white; height: 100vh; padding: 20px; position: fixed; }
        .sidebar h2 { margin-bottom: 20px; font-size: 22px; }
        .sidebar ul { list-style: none; }
        .sidebar ul li { padding: 10px; margin: 5px 0; border-radius: 6px; cursor: pointer; }
        .sidebar ul li:hover { background-color: #334155; }
        .sidebar ul li a { color:white; text-decoration:none; display:block; }

        /* Main content */
        .main { margin-left: 250px; flex: 1; }

        /* Top bar */
        .topbar { background-color: white; padding: 15px 20px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; }

        /* Dashboard content */
        .content { padding: 20px; }

        /* User table */
        .user-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .user-table th, .user-table td { padding: 12px 15px; text-align: left; }
        .user-table th { background-color: #1e293b; color: white; font-weight: bold; }
        .user-table tr:nth-child(even) { background-color: #f9fafb; }
        .user-table tr:hover { background-color: #e2e8f0; }

        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; color: white; }
        .btn-edit { background-color: #3b82f6; }
        .btn-delete { background-color: #ef4444; }

        .tasks-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
  margin: 20px;
}

.task-card {
  background: #fff;
  padding: 16px;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.task-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

.task-title {
  font-size: 18px;
  font-weight: bold;
  color: #1f2937; /* dark gray */
  margin-bottom: 8px;
}

.task-desc {
  font-size: 14px;
  color: #4b5563; /* gray */
  margin-bottom: 12px;
}

.task-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.btn-update {
  background: #3b82f6;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  text-decoration: none;
  font-size: 14px;
  transition: background 0.3s;
}
.btn-update:hover {
  background: #2563eb;
}

.btn-delete {
  background: #ef4444;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  text-decoration: none;
  font-size: 14px;
  transition: background 0.3s;
}
.btn-delete:hover {
  background: #dc2626;
}

    </style>
</head>
<body>
    <div class="sidebar">
        <h2>My Dashboard</h2>
        <ul>
            <li><a href="/practice_mvc/home">home</a></li>
            <li><a href="/practice_mvc/user/all">Users</a></li>
            <li><a href="/practice_mvc/logout">Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <div class="topbar">
            <h2>User Management</h2>
            <h5><?php if(!empty($data)) echo $data[0]["name"] . "<br>" . $data[0]["role"] ?></h5>
        </div>
        <div class="content">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data as $user): ?>
                             <?php if($user["role"]=="admin") continue; ?>
                        <tr>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <a style="text-decoration: none;" href="/practice_mvc/user/delete?id=<?= $user['id'] ?>" class="btn btn-delete">Delete</a>
                                <!-- Changed this: no href, just button -->
                                <button class="btn btn-edit view-tasks-btn" data-user="<?= $user['id'] ?>">Tasks</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".view-tasks-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            let userId = btn.dataset.user;
            let row = btn.closest("tr");

            // if already shown, remove it
            if (row.nextElementSibling && row.nextElementSibling.classList.contains("task-row")) {
                row.nextElementSibling.remove();
                return;
            }

            // fetch tasks from controller
            fetch("/practice_mvc/user/userTasks?id=" + userId)
                .then(res => res.text())
                .then(html => {
                    let newRow = document.createElement("tr");
                    newRow.classList.add("task-row");
                    newRow.innerHTML = `<td colspan="3">${html}</td>`;
                    row.parentNode.insertBefore(newRow, row.nextSibling);
                })
                .catch(err => console.error(err));
        });
    });
});
</script>
