<?php
// ============================================================
//  admin/users.php  —  Create & manage users
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('admin');

$success = $error = '';

// ── Create user ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $name      = trim($_POST['name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $role      = $_POST['role'] ?? 'employee';
    $client_id = ($role === 'client') ? (intval($_POST['client_id'] ?? 0) ?: null) : null;

    if (!$name || !$email || !$password) {
        $error = 'Name, email and password are required.';
    } else {
        // Check duplicate email
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $error = 'A user with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password, role, client_id) VALUES (?,?,?,?,?)"
            );
            $stmt->execute([$name, $email, $hash, $role, $client_id]);
            $success = "User '{$name}' created successfully.";
        }
    }
}

// ── Toggle active ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    $uid = intval($_POST['user_id'] ?? 0);
    $pdo->prepare("UPDATE users SET is_active = !is_active WHERE id = ?")->execute([$uid]);
    $success = 'User status updated.';
}

// ── Delete user ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $uid = intval($_POST['user_id'] ?? 0);
    $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([$uid]);
    $success = 'User deleted.';
}

$users   = $pdo->query("SELECT u.*, c.company_name FROM users u LEFT JOIN clients c ON u.client_id = c.id ORDER BY u.role, u.name")->fetchAll();
$clients = $pdo->query("SELECT * FROM clients ORDER BY company_name")->fetchAll();

renderHead('Users');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">User Management</div>
      <div class="page-subtitle">Create and manage admin, employee and client accounts</div>
    </div>
    <button class="btn btn-primary" onclick="openModal('createUserModal')">Create User</button>
  </div>

  <?php if ($success): ?><div class="alert alert-success" data-dismiss="4000">Success: <?= e($success) ?></div><?php endif; ?>
  <?php if ($error):   ?><div class="alert alert-danger"  data-dismiss="4000">Error: <?= e($error) ?></div><?php endif; ?>

  <div class="card">
    <div class="card-header">
      <span class="card-title">All Users (<?= count($users) ?>)</span>
      <div class="search-input-wrap">
        <input type="text" placeholder="Search users..." oninput="filterTable('userSearch','usersTable')" id="userSearch"/>
        <button>Search</button>
      </div>
    </div>
    <div class="table-wrap">
      <table id="usersTable">
        <thead>
          <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Client</th><th>Status</th><th>Created</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($users as $i => $u): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:8px">
                <div style="width:28px;height:28px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700">
                  <?= strtoupper(substr($u['name'],0,1)) ?>
                </div>
                <span class="fw-600"><?= e($u['name']) ?></span>
              </div>
            </td>
            <td class="text-muted"><?= e($u['email']) ?></td>
            <td><span class="badge badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
            <td><?= $u['company_name'] ? e($u['company_name']) : '—' ?></td>
            <td>
              <?php if ($u['is_active']): ?>
                <span class="badge badge-approved">Active</span>
              <?php else: ?>
                <span class="badge badge-rejected">Inactive</span>
              <?php endif; ?>
            </td>
            <td class="text-muted fs-12"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            <td>
              <?php if ($u['role'] !== 'admin'): ?>
              <form method="POST" style="display:inline">
                <input type="hidden" name="action"  value="toggle"/>
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>"/>
                <button class="btn btn-warning btn-sm" type="submit"><?= $u['is_active'] ? 'Disable' : 'Enable' ?></button>
              </form>
              <form method="POST" style="display:inline" onsubmit="return confirm('Delete this user?')">
                <input type="hidden" name="action"  value="delete"/>
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>"/>
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
              <?php else: ?>
              <span class="text-muted fs-12">Protected</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?php renderFooter(); ?>
</div>

<!-- CREATE USER MODAL -->
<div class="modal-overlay" id="createUserModal">
  <div class="modal-box">
    <div class="modal-title">➕ Create New User</div>
    <form method="POST">
      <input type="hidden" name="action" value="create"/>
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Full Name *</label>
          <input class="form-control" name="name" placeholder="Full name" required/>
        </div>
        <div class="form-group">
          <label class="form-label">Email *</label>
          <input class="form-control" type="email" name="email" placeholder="email@example.com" required/>
        </div>
        <div class="form-group">
          <label class="form-label">Password *</label>
          <input class="form-control" type="password" name="password" placeholder="Min 6 characters" required/>
        </div>
        <div class="form-group">
          <label class="form-label">Role *</label>
          <select class="form-control" name="role" id="roleSelect" onchange="toggleClientField()">
            <option value="employee">Employee</option>
            <option value="client">Client</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="form-group span-2" id="clientField" style="display:none">
          <label class="form-label">Assign to Client</label>
          <select class="form-control" name="client_id">
            <option value="">— Select Client —</option>
            <?php foreach ($clients as $c): ?>
            <option value="<?= $c['id'] ?>"><?= e($c['company_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="closeModal('createUserModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Create User</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleClientField() {
    var role = document.getElementById('roleSelect').value;
    document.getElementById('clientField').style.display = role === 'client' ? 'block' : 'none';
}
</script>
<?php renderScripts(); ?>
