<?php
session_start();
require_once 'db.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $pass = $_POST['password'] ?? '';
    if ($pass === 'ara2026') {
        $_SESSION['ara_admin'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $loginError = 'Invalid password.';
    }
}

if (empty($_SESSION['ara_admin'])):
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ARA Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
  <div class="container" style="max-width:400px">
    <div class="card border-0 shadow-sm rounded-4 p-4">
      <h4 class="fw-bold mb-1" style="color:#1B3B2B">ARA Designs TVM</h4>
      <p class="text-muted small mb-3">Admin Dashboard (MySQL)</p>
      <?php if ($loginError): ?><div class="alert alert-danger py-2 small"><?= htmlspecialchars($loginError) ?></div><?php endif; ?>
      <form method="POST">
        <input type="hidden" name="action" value="login">
        <div class="mb-3">
          <label class="form-label small fw-semibold">Password</label>
          <input type="password" name="password" class="form-control" required autofocus>
        </div>
        <button class="btn w-100 text-white fw-semibold" style="background:#1B3B2B">Sign In</button>
      </form>
    </div>
  </div>
</body>
</html>
<?php
exit;
endif;

$pdo = get_pdo();
$uploadDir = __DIR__ . '/uploads/gallery';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $msg = '';

    if ($action === 'save_gallery') {
        $cat = in_array($_POST['cat'] ?? 'web', ['web', 'branding', 'social'], true) ? $_POST['cat'] : 'web';
        $title = trim($_POST['title'] ?? '');
        $title_ml = trim($_POST['title_ml'] ?? '') ?: $title;
        $caption = trim($_POST['caption'] ?? '');
        $caption_ml = trim($_POST['caption_ml'] ?? '') ?: $caption;

        $imagePath = '';
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (in_array($ext, $allowed, true) && $_FILES['image']['size'] <= 5 * 1024 * 1024) {
                $filename = 'gal_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . '/' . $filename)) {
                    $imagePath = 'uploads/gallery/' . $filename;
                }
            }
        }

        if ($title !== '' && $imagePath !== '') {
            $stmt = $pdo->prepare("INSERT INTO gallery (cat, title, title_ml, caption, caption_ml, image_path) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$cat, $title, $title_ml, $caption, $caption_ml, $imagePath]);
            $msg = 'Gallery image uploaded.';
        } else {
            $msg = 'Please enter a title and choose a valid image (JPG, PNG, WEBP, max 5MB).';
        }
        header('Location: admin.php?tab=gallery&msg=' . urlencode($msg));
        exit;
    } elseif ($action === 'delete_gallery') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id=?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['image_path'])) {
            $full = __DIR__ . '/' . ltrim($row['image_path'], '/');
            if (is_file($full) && strpos(realpath($full), realpath(__DIR__ . '/uploads')) === 0) {
                @unlink($full);
            }
        }
        $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$id]);
        header('Location: admin.php?tab=gallery&msg=' . urlencode('Gallery image deleted.'));
        exit;
    } elseif ($action === 'save_service') {
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
        $icon = trim($_POST['icon'] ?: '💻');
        $title = trim($_POST['title']);
        $title_ml = trim($_POST['title_ml'] ?: $title);
        $desc = trim($_POST['description']);
        $desc_ml = trim($_POST['description_ml'] ?: $desc);

        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE services SET icon=?, title=?, title_ml=?, description=?, description_ml=? WHERE id=?");
            $stmt->execute([$icon, $title, $title_ml, $desc, $desc_ml, $id]);
            $msg = 'Service updated.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO services (icon, title, title_ml, description, description_ml) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$icon, $title, $title_ml, $desc, $desc_ml]);
            $msg = 'Service added.';
        }
        header('Location: admin.php?tab=services&msg=' . urlencode($msg));
        exit;
    } elseif ($action === 'delete_service') {
        $stmt = $pdo->prepare("DELETE FROM services WHERE id=?");
        $stmt->execute([(int)$_POST['id']]);
        header('Location: admin.php?tab=services&msg=' . urlencode('Service removed.'));
        exit;
    } elseif ($action === 'save_package') {
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
        $title = trim($_POST['title']);
        $title_ml = trim($_POST['title_ml'] ?: $title);
        $subtitle = trim($_POST['subtitle'] ?? '');
        $subtitle_ml = trim($_POST['subtitle_ml'] ?: $subtitle);
        $price = trim($_POST['price']);
        $is_popular = !empty($_POST['is_popular']) ? 1 : 0;
        $features = trim($_POST['features']);
        $features_ml = trim($_POST['features_ml'] ?: $features);

        if ($is_popular) {
            $pdo->exec("UPDATE packages SET is_popular = 0");
        }

        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE packages SET title=?, title_ml=?, subtitle=?, subtitle_ml=?, price=?, is_popular=?, features=?, features_ml=? WHERE id=?");
            $stmt->execute([$title, $title_ml, $subtitle, $subtitle_ml, $price, $is_popular, $features, $features_ml, $id]);
            $msg = 'Package updated.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO packages (title, title_ml, subtitle, subtitle_ml, price, is_popular, features, features_ml) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $title_ml, $subtitle, $subtitle_ml, $price, $is_popular, $features, $features_ml]);
            $msg = 'Package added.';
        }
        header('Location: admin.php?tab=packages&msg=' . urlencode($msg));
        exit;
    } elseif ($action === 'delete_package') {
        $stmt = $pdo->prepare("DELETE FROM packages WHERE id=?");
        $stmt->execute([(int)$_POST['id']]);
        header('Location: admin.php?tab=packages&msg=' . urlencode('Package removed.'));
        exit;
    } elseif ($action === 'save_portfolio') {
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
        $cat = $_POST['cat'] ?? 'business';
        $badgeMap = [
            'business' => ['Business Site', 'ബിസിനസ് സൈറ്റ്'],
            'ecommerce' => ['E-Commerce', 'ഇ-കൊമേഴ്സ്'],
            'branding' => ['Logos & Branding', 'ലോഗോ & ബ്രാൻഡിംഗ്'],
        ];
        $badge = $badgeMap[$cat][0] ?? 'Business Site';
        $badge_ml = $badgeMap[$cat][1] ?? 'ബിസിനസ് സൈറ്റ്';
        $loc = trim($_POST['loc'] ?: 'Thiruvananthapuram');
        $loc_ml = trim($_POST['loc_ml'] ?: 'തിരുവനന്തപുരം');
        $title = trim($_POST['title']);
        $title_ml = trim($_POST['title_ml'] ?: $title);
        $desc = trim($_POST['description']);
        $desc_ml = trim($_POST['description_ml'] ?: $desc);
        $goal = trim($_POST['goal'] ?? '');
        $goal_ml = trim($_POST['goal_ml'] ?: $goal);
        $features = trim($_POST['features'] ?? '');
        $features_ml = trim($_POST['features_ml'] ?: $features);
        $timeline = trim($_POST['timeline'] ?: '4 Days');
        $timeline_ml = trim($_POST['timeline_ml'] ?: '4 ദിവസം');
        $url = trim($_POST['url'] ?? '');
        $bg_color = trim($_POST['bg_color'] ?: '#1B3B2B');
        $fg_color = trim($_POST['fg_color'] ?: '#FFFFFF');
        $eyebrow = trim($_POST['eyebrow'] ?: 'TVM');
        $hero_text = trim($_POST['hero_text'] ?: $title);
        $sub_text = trim($_POST['sub_text'] ?? '');
        $cta_text = trim($_POST['cta_text'] ?? '');

        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE portfolio SET cat=?, badge=?, badge_ml=?, loc=?, loc_ml=?, title=?, title_ml=?, description=?, description_ml=?, goal=?, goal_ml=?, features=?, features_ml=?, timeline=?, timeline_ml=?, url=?, bg_color=?, fg_color=?, eyebrow=?, hero_text=?, sub_text=?, cta_text=? WHERE id=?");
            $stmt->execute([$cat, $badge, $badge_ml, $loc, $loc_ml, $title, $title_ml, $desc, $desc_ml, $goal, $goal_ml, $features, $features_ml, $timeline, $timeline_ml, $url, $bg_color, $fg_color, $eyebrow, $hero_text, $sub_text, $cta_text, $id]);
            $msg = 'Portfolio item updated.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO portfolio (cat, badge, badge_ml, loc, loc_ml, title, title_ml, description, description_ml, goal, goal_ml, features, features_ml, timeline, timeline_ml, url, bg_color, fg_color, eyebrow, hero_text, sub_text, cta_text) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$cat, $badge, $badge_ml, $loc, $loc_ml, $title, $title_ml, $desc, $desc_ml, $goal, $goal_ml, $features, $features_ml, $timeline, $timeline_ml, $url, $bg_color, $fg_color, $eyebrow, $hero_text, $sub_text, $cta_text]);
            $msg = 'Portfolio item added.';
        }
        header('Location: admin.php?tab=portfolio&msg=' . urlencode($msg));
        exit;
    } elseif ($action === 'delete_portfolio') {
        $stmt = $pdo->prepare("DELETE FROM portfolio WHERE id=?");
        $stmt->execute([(int)$_POST['id']]);
        header('Location: admin.php?tab=portfolio&msg=' . urlencode('Portfolio item removed.'));
        exit;
    }
}

$activeTab = $_GET['tab'] ?? 'gallery';
$notice = $_GET['msg'] ?? '';

$gallery = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();
$portfolio = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC")->fetchAll();
$services = $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll();
$packages = $pdo->query("SELECT * FROM packages ORDER BY id ASC")->fetchAll();
$inquiries = $pdo->query("SELECT * FROM inquiries ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ARA Admin — Manage MySQL Content &amp; Gallery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark px-3 py-2" style="background:#1B3B2B">
    <span class="navbar-brand fw-bold">ARA Designs TVM • Admin (MySQL)</span>
    <div class="d-flex gap-2">
      <a href="index.php" class="btn btn-sm btn-outline-light">View Live Site</a>
      <a href="?logout=1" class="btn btn-sm btn-warning">Logout</a>
    </div>
  </nav>
  <div class="container py-4">
    <?php if ($notice): ?><div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($notice) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <ul class="nav nav-pills mb-4 gap-2">
      <li class="nav-item"><a class="nav-link <?= $activeTab === 'gallery' ? 'active' : '' ?>" href="?tab=gallery">Gallery (<?= count($gallery) ?>)</a></li>
      <li class="nav-item"><a class="nav-link <?= $activeTab === 'portfolio' ? 'active' : '' ?>" href="?tab=portfolio">Selected Portfolio</a></li>
      <li class="nav-item"><a class="nav-link <?= $activeTab === 'services' ? 'active' : '' ?>" href="?tab=services">Design Services</a></li>
      <li class="nav-item"><a class="nav-link <?= $activeTab === 'packages' ? 'active' : '' ?>" href="?tab=packages">Budget-Friendly Packages</a></li>
      <li class="nav-item"><a class="nav-link <?= $activeTab === 'inquiries' ? 'active' : '' ?>" href="?tab=inquiries">Inquiries (<?= count($inquiries) ?>)</a></li>
    </ul>

    <?php if ($activeTab === 'gallery'): ?>
      <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h5 class="fw-bold mb-3">Upload Gallery Image</h5>
        <form method="POST" enctype="multipart/form-data" class="row g-3">
          <input type="hidden" name="action" value="save_gallery">
          <div class="col-md-3">
            <select name="cat" class="form-select">
              <option value="web">Web UI</option>
              <option value="branding">Branding</option>
              <option value="social">Social Posters</option>
            </select>
          </div>
          <div class="col-md-4"><input type="file" name="image" accept="image/*" class="form-control" required></div>
          <div class="col-md-5"><input name="title" class="form-control" placeholder="Title (EN)" required></div>
          <div class="col-md-4"><input name="title_ml" class="form-control" placeholder="Title (Malayalam)"></div>
          <div class="col-md-4"><input name="caption" class="form-control" placeholder="Caption (EN)"></div>
          <div class="col-md-4"><input name="caption_ml" class="form-control" placeholder="Caption (Malayalam)"></div>
          <div class="col-12"><button class="btn btn-success">Upload to Gallery</button></div>
        </form>
      </div>
      <div class="row g-3">
        <?php foreach ($gallery as $g): ?>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
              <div style="background:#fff;padding:10px;border-bottom:1px solid #eee;text-align:center;">
                <img src="<?= htmlspecialchars($g['image_path']) ?>" alt="<?= htmlspecialchars($g['title']) ?>" style="height:180px;width:100%;object-fit:contain;">
              </div>
              <div class="card-body d-flex flex-column">
                <small class="text-muted text-uppercase"><?= htmlspecialchars($g['cat']) ?></small>
                <h6 class="fw-bold mt-1"><?= htmlspecialchars($g['title']) ?></h6>
                <p class="small text-muted flex-grow-1"><?= htmlspecialchars($g['caption']) ?></p>
                <form method="POST">
                  <input type="hidden" name="action" value="delete_gallery">
                  <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    <?php elseif ($activeTab === 'portfolio'): ?>
      <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h5 class="fw-bold mb-3">Add / Update Portfolio Item</h5>
        <form method="POST" class="row g-3">
          <input type="hidden" name="action" value="save_portfolio">
          <div class="col-md-2"><input name="id" class="form-control" placeholder="ID (optional)"></div>
          <div class="col-md-2">
            <select name="cat" class="form-select">
              <option value="business">Business Sites</option>
              <option value="ecommerce">E-Commerce</option>
              <option value="branding">Logos & Branding</option>
            </select>
          </div>
          <div class="col-md-4"><input name="title" class="form-control" placeholder="Title (EN)" required></div>
          <div class="col-md-4"><input name="title_ml" class="form-control" placeholder="Title (Malayalam)"></div>
          <div class="col-md-3"><input name="loc" class="form-control" placeholder="Location (EN)"></div>
          <div class="col-md-3"><input name="loc_ml" class="form-control" placeholder="Location (Malayalam)"></div>
          <div class="col-md-3"><input name="url" class="form-control" placeholder="Preview URL (optional)"></div>
          <div class="col-md-3"><input name="hero_text" class="form-control" placeholder="Preview Headline"></div>
          <div class="col-md-6"><textarea name="description" class="form-control" rows="2" placeholder="Description (EN)" required></textarea></div>
          <div class="col-md-6"><textarea name="description_ml" class="form-control" rows="2" placeholder="Description (Malayalam)"></textarea></div>
          <div class="col-md-6"><textarea name="goal" class="form-control" rows="2" placeholder="Project Goal (EN)"></textarea></div>
          <div class="col-md-6"><textarea name="goal_ml" class="form-control" rows="2" placeholder="Project Goal (Malayalam)"></textarea></div>
          <div class="col-md-5"><textarea name="features" class="form-control" rows="3" placeholder="Features Delivered (one per line, EN)"></textarea></div>
          <div class="col-md-5"><textarea name="features_ml" class="form-control" rows="3" placeholder="Features Delivered (one per line, Malayalam)"></textarea></div>
          <div class="col-md-2">
            <input name="timeline" class="form-control mb-2" placeholder="4 Days" value="4 Days">
            <input name="timeline_ml" class="form-control" placeholder="4 ദിവസം" value="4 ദിവസം">
          </div>
          <div class="col-12"><button class="btn btn-success">Save Portfolio Item</button></div>
        </form>
      </div>
      <div class="row g-3">
        <?php foreach ($portfolio as $prj): ?>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
              <small class="text-muted"><?= htmlspecialchars($prj['badge']) ?> • ID #<?= (int)$prj['id'] ?> • <?= htmlspecialchars($prj['timeline']) ?></small>
              <h6 class="fw-bold mt-1"><?= htmlspecialchars($prj['title']) ?></h6>
              <p class="small text-muted flex-grow-1"><?= htmlspecialchars($prj['description']) ?></p>
              <form method="POST">
                <input type="hidden" name="action" value="delete_portfolio">
                <input type="hidden" name="id" value="<?= (int)$prj['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    <?php elseif ($activeTab === 'services'): ?>
      <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h5 class="fw-bold mb-3">Add / Update Design Service</h5>
        <form method="POST" class="row g-3">
          <input type="hidden" name="action" value="save_service">
          <div class="col-md-2"><input name="id" class="form-control" placeholder="ID (optional)"></div>
          <div class="col-md-2"><input name="icon" class="form-control" placeholder="Icon" value="💻"></div>
          <div class="col-md-4"><input name="title" class="form-control" placeholder="Service Title (EN)" required></div>
          <div class="col-md-4"><input name="title_ml" class="form-control" placeholder="Service Title (Malayalam)"></div>
          <div class="col-md-6"><textarea name="description" class="form-control" rows="2" placeholder="Description (EN)" required></textarea></div>
          <div class="col-md-6"><textarea name="description_ml" class="form-control" rows="2" placeholder="Description (Malayalam)"></textarea></div>
          <div class="col-12"><button class="btn btn-success">Save Service</button></div>
        </form>
      </div>
      <div class="row g-3">
        <?php foreach ($services as $s): ?>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
              <div class="d-flex justify-content-between"><span class="fs-4"><?= htmlspecialchars($s['icon']) ?></span><small class="text-muted">ID #<?= (int)$s['id'] ?></small></div>
              <h6 class="fw-bold mt-1"><?= htmlspecialchars($s['title']) ?></h6>
              <p class="small text-muted flex-grow-1"><?= htmlspecialchars($s['description']) ?></p>
              <form method="POST">
                <input type="hidden" name="action" value="delete_service">
                <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    <?php elseif ($activeTab === 'packages'): ?>
      <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h5 class="fw-bold mb-3">Add / Update Budget-Friendly Package</h5>
        <form method="POST" class="row g-3">
          <input type="hidden" name="action" value="save_package">
          <div class="col-md-2"><input name="id" class="form-control" placeholder="ID (optional)"></div>
          <div class="col-md-3"><input name="title" class="form-control" placeholder="Plan Name (EN)" required></div>
          <div class="col-md-3"><input name="title_ml" class="form-control" placeholder="Plan Name (Malayalam)"></div>
          <div class="col-md-2"><input name="price" class="form-control" placeholder="₹4,999" required></div>
          <div class="col-md-2 d-flex align-items-center">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_popular" id="popCheck">
              <label class="form-check-label small" for="popCheck">Most Popular</label>
            </div>
          </div>
          <div class="col-md-6"><input name="subtitle" class="form-control" placeholder="Subtitle (EN)"></div>
          <div class="col-md-6"><input name="subtitle_ml" class="form-control" placeholder="Subtitle (Malayalam)"></div>
          <div class="col-md-6"><textarea name="features" class="form-control" rows="4" placeholder="Features (one per line, EN)" required></textarea></div>
          <div class="col-md-6"><textarea name="features_ml" class="form-control" rows="4" placeholder="Features (one per line, Malayalam)"></textarea></div>
          <div class="col-12"><button class="btn btn-success">Save Package</button></div>
        </form>
      </div>
      <div class="row g-3">
        <?php foreach ($packages as $p): ?>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
              <div class="d-flex justify-content-between">
                <h6 class="fw-bold"><?= htmlspecialchars($p['title']) ?> <small class="text-muted">#<?= (int)$p['id'] ?></small></h6>
                <span class="fw-bold text-success"><?= htmlspecialchars($p['price']) ?></span>
              </div>
              <ul class="small text-muted ps-3 flex-grow-1">
                <?php foreach (array_filter(array_map('trim', explode("\n", $p['features']))) as $f): ?>
                  <li><?= htmlspecialchars($f) ?></li>
                <?php endforeach; ?>
              </ul>
              <form method="POST">
                <input type="hidden" name="action" value="delete_package">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    <?php elseif ($activeTab === 'inquiries'): ?>
      <div class="card border-0 shadow-sm rounded-4 p-3">
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Date</th><th>Name</th><th>Phone</th><th>Package</th><th>Message</th></tr></thead>
            <tbody>
              <?php foreach ($inquiries as $inq): ?>
                <tr>
                  <td><?= htmlspecialchars($inq['created_at']) ?></td>
                  <td><?= htmlspecialchars($inq['name']) ?></td>
                  <td><?= htmlspecialchars($inq['phone']) ?></td>
                  <td><?= htmlspecialchars($inq['plan']) ?></td>
                  <td><?= htmlspecialchars($inq['message']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
