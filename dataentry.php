<?php
require_once 'includes/functions.php';
$user = requireLogin();
if($user['designation']!=='Data Entry') { header('Location: index.php'); exit; }
$db = getDB();
$ulbs = getULBs();

if(isset($_POST['upload'])){
    $desc = $_POST['description'] ?? '';
    $ulb = $_POST['ulb'] ?? '';
    if(!empty($_FILES['file']['name'])){
        $updir = __DIR__ . '/uploads';
        if(!is_dir($updir)) mkdir($updir,0777,true);
        $fname = time().'_'.basename($_FILES['file']['name']);
        $target = $updir . '/' . $fname;
        if(move_uploaded_file($_FILES['file']['tmp_name'],$target)){
            $stmt = $db->prepare('INSERT INTO applications(filename,description,ulb,created_by,status,created_at) VALUES(?,?,?,?,?,?)');
            $stmt->execute([$fname,$desc,$ulb,$user['id'],'With Director',date('c')]);
            $message = 'Uploaded and sent to Director';
        } else $error = 'Upload failed';
    } else $error = 'Select a file';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Data Entry</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<div class="topbar">
  <h2>Data Entry Dashboard</h2>
  <div><span><?=htmlspecialchars($user['full_name'])?> (<?=htmlspecialchars($user['designation'])?>)</span> | <a href="logout.php">Logout</a></div>
</div>
<div class="container">
  <?php if(!empty($message)) echo '<p class="success">'.htmlspecialchars($message).'</p>'; ?>
  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Upload File<input type="file" name="file" required></label>
    <label>Description<textarea name="description"></textarea></label>
    <label>ULB
      <select name="ulb" required>
        <?php foreach($ulbs as $u) echo '<option>'.htmlspecialchars($u).'</option>'; ?>
      </select>
    </label>
    <button name="upload">Upload & Send to Director</button>
  </form>

  <h3>Your Submitted Files</h3>
  <?php
  $stmt = $db->prepare('SELECT * FROM applications WHERE created_by = ? ORDER BY created_at DESC');
  $stmt->execute([$user['id']]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  if($rows){ echo '<table class="table"><tr><th>ID</th><th>File</th><th>ULB</th><th>Status</th><th>Assigned To</th></tr>';
    foreach($rows as $r){
      $ass = $r['assigned_to'] ? $db->query('SELECT full_name FROM users WHERE id='.$r['assigned_to'])->fetchColumn() : '-';
      echo '<tr><td>'.$r['id'].'</td><td><a href="uploads/'.$r['filename'].'" target="_blank">'.$r['filename'].'</a></td><td>'.$r['ulb'].'</td><td>'.$r['status'].'</td><td>'.($ass?:'-').'</td></tr>';
    }
    echo '</table>';
  } else echo '<p class="muted">No submissions yet.</p>';
  ?>
</div>
</body></html>
