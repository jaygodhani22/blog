<?php
require 'config.php';
require_login();
$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 8;
$offset = ($page - 1) * $limit;
if ($search) {
  $stmt = $conn->prepare("SELECT SQL_CALC_FOUND_ROWS p.*, u.username FROM posts p
    LEFT JOIN users u ON u.id=p.user_id
    WHERE p.title LIKE ? OR p.content LIKE ?
    ORDER BY p.created_at DESC LIMIT ?,?");
  $like = "%$search%";
  $stmt->bind_param("ssii", $like, $like, $offset, $limit);
} else {
  $stmt = $conn->prepare("SELECT SQL_CALC_FOUND_ROWS p.*, u.username FROM posts p
    LEFT JOIN users u ON u.id=p.user_id
    ORDER BY p.created_at DESC LIMIT ?,?");
  $stmt->bind_param("ii", $offset, $limit);
}
$stmt->execute();
$posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$totalRows = $conn->query("SELECT FOUND_ROWS() t")->fetch_assoc()['t'] ?? 0;
$totalPages = max(1, ceil($totalRows / $limit));
include 'header.php';
?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
  <h2 class="m-0">Posts</h2>
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="search" placeholder="Search posts..." value="<?= e($search) ?>">
    <button class="btn btn-primary btn-rounded">Search</button>
  </form>
</div>
<?php if (!$posts): ?><div class="alert alert-warning">No posts found.</div><?php endif; ?>
<div class="row g-3">
  <?php foreach ($posts as $p): ?>
    <div class="col-12 col-md-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <h5 class="card-title mb-1"><?= e($p['title']) ?></h5>
            <?php if ($p['user_id'] == current_user_id()): ?>
              <span class="badge bg-info">Yours</span>
            <?php elseif (is_admin()): ?>
              <span class="badge bg-danger">Admin</span>
            <?php elseif (is_editor()): ?>
              <span class="badge bg-secondary">Editor</span>
            <?php endif; ?>
          </div>
          <p class="card-text mt-2"><?= nl2br(e($p['content'])) ?></p>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
          <small class="text-muted">By <?= e($p['username'] ?? 'Unknown') ?> • <?= e($p['created_at']) ?></small>
          <?php if (can_modify_post($p['user_id'])): ?>
            <div class="d-flex gap-2">
              <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= $p['id'] ?>">Edit</a>
              <!-- Delete button triggers modal -->
              <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deletePost<?= $p['id'] ?>">
                Delete
              </button>
            </div>
            <!-- Modal -->
            <div class="modal fade" id="deletePost<?= $p['id'] ?>" tabindex="-1">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    Are you sure you want to delete post <strong><?= e($p['title']) ?></strong>?
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="post" action="delete.php" class="m-0">
                      <input type="hidden" name="id" value="<?= $p['id'] ?>">
                      <button class="btn btn-danger">Delete</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php if ($totalPages > 1): ?>
  <nav class="mt-3">
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
<?php endif; ?>
<?php include 'footer.php'; ?>