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
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card p-4">
      <h3 class="mb-3">Edit Post</h3>
      <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
      <?php if ($ok):  ?><div class="alert alert-success"><?= e($ok)  ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-3"><label class="form-label">Title</label>
          <input name="title" class="form-control" value="<?= e($post['title']) ?>" required>
        </div>
        <div class="mb-3"><label class="form-label">Content</label>
          <textarea name="content" rows="6" class="form-control" required><?= e($post['content']) ?></textarea>
        </div>
        <button class="btn btn-primary btn-rounded">Save</button>
        <a href="index.php" class="btn btn-outline-secondary btn-rounded">Cancel</a>
      </form>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>