<?php
session_start();
require_once 'includes/functions.php';
$db = getDB();

if(isset($_POST['login'])){
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $designation = $_POST['designation'] ?? '';

    $user = getUserByUsername($db, $username);
    if($user && password_verify($password, $user['password']) && $user['designation'] === $designation){
        $_SESSION['user'] = $user;
        // redirect by designation
        if($designation === 'Data Entry') header('Location: dataentry.php');
        elseif($designation === 'Director') header('Location: director.php');
        else header('Location: officer.php');
        exit;
    } else {
        $error = 'Invalid credentials or designation';
    }
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login - Role App</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h1>Role-based App Login</h1>
  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <form method="post" action="">
    <label>Username<input name="username" required></label>
    <label>Password<input type="password" name="password" required></label>
    <label>Designation
      <select name="designation" required>
        <option>Data Entry</option>
        <option>Director</option>
        <option>Officer</option>
        <option>Additional Director</option>
        <option>Assistant Director</option>
        <option>Finance Officer</option>
      </select>
    </label>
    <button name="login" type="submit">Login</button>
  </form>

  <p class="muted">Pre-seeded users: <strong>dataentry / pass123 / Data Entry</strong>, <strong>director / pass123 / Director</strong>, <strong>officer / pass123 / Officer</strong></p>
</div>
</body>
</html>
