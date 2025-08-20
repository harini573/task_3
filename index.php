<?php
require_once 'config.php';
require_once 'helpers.php';


$search = trim($_GET['search'] ?? '');


$perPage = 2; 
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;


if ($search) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE title LIKE ? OR content LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT COUNT(*) FROM posts");
}
$totalPosts = $stmt->fetchColumn();
$totalPages = ceil($totalPosts / $perPage);


if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM posts 
                           WHERE title LIKE ? OR content LIKE ? 
                           ORDER BY created_at DESC 
                           LIMIT $perPage OFFSET $offset");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM posts 
                         ORDER BY created_at DESC 
                         LIMIT $perPage OFFSET $offset");
}
$posts = $stmt->fetchAll();

require 'header.php';
?>

<style>

.post-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
    background: #fafafa;
    transition: 0.3s;
}
.post-card h2 a {
    text-decoration: none;
    color: #007bff;
}
.post-card h2 a:hover {
    text-decoration: underline;
}
.post-actions a {
    margin-right: 10px;
}

/* Dark mode */
body.dark-mode {
    background: #121212;
    color: #eaeaea;
}
body.dark-mode .post-card {
    background: #1e1e1e;
    border: 1px solid #444;
}
body.dark-mode h2 a {
    color: #ff9800;
}
body.dark-mode .pagination .page-link {
    border: 1px solid #ff9800;
    color: #ff9800;
}
body.dark-mode .pagination .page-item.active .page-link {
    background: #ff9800;
    color: #121212;
}
body.dark-mode .btn-secondary {
    background: #ff9800;
    border: none;
    color: #121212;
}
</style>

<div class="row">
  <div class="col-md-10 mx-auto content-wrapper">

    
    <button id="toggleDarkMode" class="btn btn-secondary mb-3">🌙 Toggle Dark Mode</button>

    
    <form class="mb-4" method="get">
      <div class="input-group">
        <input type="text" name="search" value="<?php echo e($search); ?>" class="form-control" placeholder="Search posts...">
        <button class="btn btn-primary" type="submit">Search</button>
      </div>
    </form>

    <?php if ($posts): ?>
      <?php foreach ($posts as $post): ?>
        <div class="post-card">
          <h2>
            <a href="view.php?id=<?php echo $post['id']; ?>">
              <?php echo e($post['title']); ?>
            </a>
          </h2>
          <p class="text-muted">Published: <?php echo e($post['created_at']); ?></p>
          <p><?php echo nl2br(e(substr($post['content'], 0, 200))); ?>...</p>

          
          <div class="post-actions">
            <a href="view.php?id=<?php echo $post['id']; ?>" class="btn btn-info btn-sm">View</a>
            <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?php echo $post['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="no-result">🚫 No posts found.</p>
    <?php endif; ?>

    
    <nav>
      <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
          <li class="page-item">
            <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>">Previous</a>
          </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
            <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
          <li class="page-item">
            <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>">Next</a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>

  </div>
</div>

<script>
const toggleBtn = document.getElementById("toggleDarkMode");


if (localStorage.getItem("dark-mode") === "enabled") {
    document.body.classList.add("dark-mode");
}

toggleBtn.addEventListener("click", function() {
    document.body.classList.toggle("dark-mode");
    if (document.body.classList.contains("dark-mode")) {
        localStorage.setItem("dark-mode", "enabled");
    } else {
        localStorage.setItem("dark-mode", "disabled");
    }
});
</script>

<?php require 'footer.php'; ?>
