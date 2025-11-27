<?php
require_once 'includes/functions.php';
$user = requireLogin();
if($user['designation']==='Data Entry') { header('Location: index.php'); exit; }
$db = getDB();

// get apps assigned to this officer or all if director reassigned
$stmt = $db->prepare('SELECT * FROM applications WHERE assigned_to = ? OR created_by = ? ORDER BY created_at DESC');
$stmt->execute([$user['id'],$user['id']]);
$apps = $stmt->fetchAll(PDO::FETCH_ASSOC);

// handle status update
if(isset($_POST['update_status'])){
    $id = intval($_POST['id']);
    $status = $_POST['status'];
    $stmt = $db->prepare('UPDATE applications SET status = ? WHERE id = ?');
    $stmt->execute([$status,$id]);
    $msg = 'Status updated.';
}

// handle reassign
if(isset($_POST['reassign'])){
    $id = intval($_POST['id']);
    $to = intval($_POST['to']);
    $stmt = $db->prepare('UPDATE applications SET assigned_to = ? WHERE id = ?');
    $stmt->execute([$to,$id]);
    $msg = 'Reassigned.';
}

// list of possible officers
$offs = $db->query('SELECT id,full_name,designation FROM users WHERE id != '.$user['id'])->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Officer</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<div class="topbar">
  <h2>Officer Dashboard</h2>
  <div><span><?=htmlspecialchars($user['full_name'])?> (<?=htmlspecialchars($user['designation'])?>)</span> | <a href="logout.php">Logout</a></div>
</div>
<div class="container">
  <?php if(!empty($msg)) echo '<p class="success">'.htmlspecialchars($msg).'</p>'; ?>
  <table class="table"><tr><th>ID</th><th>File & Desc</th><th>ULB</th><th>Status</th><th>Actions</th></tr>
  <?php foreach($apps as $a){
    $creator = $db->query('SELECT full_name FROM users WHERE id='.$a['created_by'])->fetchColumn();
    echo '<tr><td>'.$a['id'].'</td><td><a href="uploads/'.$a['filename'].'" target="_blank">'.$a['filename'].'</a><br><small>'.htmlspecialchars($a['description']).'<br><em>By: '.$creator.'</em></small></td><td>'.$a['ulb'].'</td><td>'.$a['status'].'</td><td>';
    echo '<form method="post" style="margin-bottom:6px;">';
    echo '<input type="hidden" name="id" value="'.$a['id'].'">';
    echo '<label>Update Status<select name="status"><option>Received</option><option>In Progress</option><option>Completed</option><option>Sent to Finance</option></select></label>';
    echo '<button name="update_status">Update</button></form>';

    echo '<form method="post">';
    echo '<input type="hidden" name="id" value="'.$a['id'].'">';
    echo '<select name="to">';
    foreach($offs as $o) echo '<option value="'.$o['id'].'">'.htmlspecialchars($o['full_name']).' ('.htmlspecialchars($o['designation']).')</option>';
    echo '</select>';
    echo '<button name="reassign">Reassign</button></form>';

    echo '</td></tr>';
  } ?>
  </table>
</div>
</body></html>
