<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Signup Form — HTML & CSS only</title>
<style>
  :root{
    --bg:#f4f6f8; --card:#fff; --accent:#2563eb; --muted:#6b7280;
    --danger:#ef4444; --radius:10px; --input-h:44px;
    font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial;
  }
  *{box-sizing:border-box}
  body{
    min-height:100vh; margin:0; display:flex; align-items:center; justify-content:center;
    background:var(--bg); padding:24px;
  }

  .card{
    width:100%; max-width:520px; background:var(--card);
    border-radius:var(--radius); padding:22px; box-shadow:0 8px 28px rgba(15,23,42,0.08);
  }

  h1{margin:0 0 6px; font-size:20px}
  p.lead{margin:0 0 18px; color:var(--muted); font-size:14px}

  form{display:grid; gap:14px}
  .field{display:flex; flex-direction:column; gap:8px}
  label{font-size:13px; color:#111827}
  input[type="text"], input[type="email"], input[type="password"]{
    height:var(--input-h); padding:10px 12px; font-size:14px;
    border:1px solid #e6e9ee; border-radius:8px; outline:none;
    transition:box-shadow .12s, border-color .12s;
  }

  input:focus{box-shadow:0 0 0 4px rgba(37,99,235,0.08); border-color:var(--accent)}

  /* Validation visuals (CSS-only) */
  .hint{font-size:12px; color:var(--muted)}
  .error{
    display:none; font-size:13px; color:var(--danger);
  }

  /* show error when input is invalid and either focused or not placeholder-shown
     (makes the hint appear after user interacts or types) */
  input:focus:invalid + .error,
  input:invalid:not(:placeholder-shown) + .error {
    display:block;
  }

  /* nice green border when valid */
  input:valid { border-color: #10b981; }

  .actions{display:flex; justify-content:space-between; align-items:center; margin-top:4px}
  button.primary{
    background:var(--accent); color:#fff; border:0; padding:10px 14px; border-radius:8px;
    cursor:pointer; font-weight:600;
  }
  button.ghost{background:transparent; border:0; color:var(--muted); cursor:pointer}

  /* small screens */
  @media(max-width:480px){ .card{padding:16px} }
</style>
</head>
<body>
  <main class="card" aria-labelledby="formTitle">
    <h1 id="formTitle">Create account</h1>
 <?php

  $errors=$_SESSION["errors"] ?? [];
  $data=$_SESSION["data"] ?? [];

  unset($_SESSION["data"],$_SESSION["errors"]);



?>

<form action="/practice_mvc/signup" method="post" novalidate>

      <!-- Full name -->
      <div class="field">
        <label for="fullname">Full name</label>
            <?php
       if(!empty($errors["name"])){
           echo "<span style='color:red;'>{$errors['name']}</span>";
       }

    ?>
        <input id="fullname" name="name" type="text"
              placeholder="Your full name" required minlength="2" autocomplete="name" value="<?php if(!empty($data)){
                   echo $data["name"];
              }  ?>" />
      
      </div>

      <!-- Email -->
      <div class="field">
        <label for="email">Email address</label>
        <?php
            if(!empty($errors["email"])){
            echo "<span style='color:red;'>{$errors['email']}</span>";
       }

    ?>
        <input id="email" name="email" type="email"
               placeholder="you@example.com" required autocomplete="email" value="<?php if(!empty($data)){
                   echo $data["email"];
              }  ?>" />
      
      </div>

      <!-- Password -->
      <div class="field">
        <label for="password">Password</label>
        <!-- pattern enforces at least 8 chars and at least one letter and one digit.
             Browsers that don't support pattern will still enforce minlength. -->
                 <?php
            if(!empty($errors["password"])){
            echo "<span style='color:red;'>{$errors['password']}</span>";
       }

    ?>
        <input id="password" name="password" type="password"
               placeholder="At least 8 characters" required minlength="8"
               pattern="(?=.*\d)(?=.*[A-Za-z]).{8,}"
             
               autocomplete="new-password" />

      </div>

      <div class="actions">
        <button type="submit" class="primary">Create account</button>
        <button type="reset" class="ghost">Reset</button>
         <button type="reset" class="ghost"><a style="text-decoration-line: none;" href="/practice_mvc/loginForm">Login</a></button>

      </div>
    </form>
  </main>
</body>
</html>
