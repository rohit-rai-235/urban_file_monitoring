<?php
require_once 'includes/functions.php';
$user = requireLogin();
if($user['designation']!=='Director') { header('Location: index.php'); exit; }
$db = getDB();
$ulbs = getULBs();

// assign handling
if(isset($_POST['assign'])){
    $app_id = intval($_POST['app_id']);
    $to = intval($_POST['to']);
    $stmt = $db->prepare('UPDATE applications SET assigned_to = ?, status = ? WHERE id = ?');
    $stmt->execute([$to,'Assigned to Officer',$app_id]);
    $msg = 'Assigned.';
}

// filter by ULB
$filter = $_GET['ulb'] ?? '';

$where = '1=1';
$params = [];
if($filter){
    $where = 'ulb = ?';
    $params[] = $filter;
}
$stmt = $db->prepare('SELECT * FROM applications WHERE '.$where.' ORDER BY created_at DESC');
$stmt->execute($params);
$apps = $stmt->fetchAll(PDO::FETCH_ASSOC);

// get officers (excluding director)
$offs = $db->query("SELECT id,full_name,designation FROM users WHERE designation != 'Director'")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Director</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<div class="topbar">
  <h2>Director Dashboard</h2>
  <div><span><?=htmlspecialchars($user['full_name'])?> (<?=htmlspecialchars($user['designation'])?>)</span> | <a href="logout.php">Logout</a></div>
</div>
<div class="container">
  <?php if(!empty($msg)) echo '<p class="success">'.htmlspecialchars($msg).'</p>'; ?>
  <form method="get" style="margin-bottom:10px;">
    <label>Filter ULB <select name="ulb"><option value="">--All--</option><?php foreach($ulbs as $u) echo '<option '.(($filter==$u)?'selected':'').'>'.htmlspecialchars($u).'</option>'; ?></select></label>
    <button type="submit">Filter</button>
  </form>

  <table class="table"><tr><th>ID</th><th>File</th><th>ULB</th><th>Status</th><th>Action</th></tr>
    <?php foreach($apps as $a){
      $assigned = $a['assigned_to'] ? $db->query('SELECT full_name FROM users WHERE id='.$a['assigned_to'])->fetchColumn() : '-';
      echo '<tr><td>'.$a['id'].'</td><td><a href="uploads/'.$a['filename'].'" target="_blank">'.$a['filename'].'</a><br><small>'.htmlspecialchars($a['description']).'</small></td><td>'.$a['ulb'].'</td><td>'.$a['status'].'</td><td>';
      echo '<form method="post" style="display:inline-block;">';
      echo '<input type="hidden" name="app_id" value="'.$a['id'].'">';
      echo '<select name="to">';
      foreach($offs as $o) echo '<option value="'.$o['id'].'">'.htmlspecialchars($o['full_name']).' ('.htmlspecialchars($o['designation']).')</option>';
      echo '</select>';
      echo '<button name="assign">Assign</button>';
      echo '</form>';
      echo '</td></tr>';
    } ?>
  </table>
</div>
</body></html>
