<?php
require 'config.php';
require_login();
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
if (!$post) die('Post not found.');
if (!can_modify_post($post['user_id'])) die('Unauthorized.');
$err = '';
$ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $content = trim($_POST['content'] ?? '');
  if (!$title || !$content) $err = 'Title & content required.';
  else {
    $u = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
    $u->bind_param("ssi", $title, $content, $id);
    $u->execute();
    $ok = 'Post updated.';
    $post['title'] = $title;
    $post['content'] = $content;
  }
}
include 'header.php';
?>
<div class="container">
  <h3 class="mb-3">Edit Post</h3>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <?php if ($ok):  ?><div class="alert alert-success"><?= e($ok)  ?></div><?php endif; ?>
  <form method="post" class="card p-4">
    <div class="mb-3"><label class="form-label">Title</label>
      <input class="form-control" name="title" value="<?= e($post['title']) ?>" required>
    </div>
    <div class="mb-3"><label class="form-label">Content</label>
      <textarea class="form-control" rows="6" name="content" required><?= e($post['content']) ?></textarea>
    </div>
    <button class="btn btn-primary btn-rounded">Save</button>
    <a class="btn btn-outline-secondary btn-rounded" href="index.php">Cancel</a>
  </form>
</div>
<?php include 'footer.php'; ?>