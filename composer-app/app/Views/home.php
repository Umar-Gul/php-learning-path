<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Geist+Mono:wght@300;400;500&family=Geist:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --white:#fff; --bg:#f4f3f0; --bg2:#eceae5; --border:#e2dfd8; --border2:#ccc9c0;
  --ink:#1a1917; --ink2:#4a4740; --ink3:#8a8782; --ink4:#b8b5af;
  --blue:#2563eb; --blue-light:#eff4ff; --blue-mid:#dbeafe;
  --green:#16a34a; --red:#dc2626; --red-light:#fff1f1;
  --shadow-sm:0 1px 3px rgba(0,0,0,.06),0 1px 2px rgba(0,0,0,.04);
  --shadow:0 4px 12px rgba(0,0,0,.07),0 1px 3px rgba(0,0,0,.05);
  --shadow-lg:0 12px 32px rgba(0,0,0,.10),0 2px 8px rgba(0,0,0,.06);
  --r:12px; --rs:8px;
}
body { font-family:'Geist',sans-serif; background:var(--bg); color:var(--ink); min-height:100vh; }

/* NAV */
.topnav {
  background:var(--white); border-bottom:1px solid var(--border);
  padding:0 40px; display:flex; align-items:center; justify-content:space-between;
  height:56px; position:sticky; top:0; z-index:20; box-shadow:var(--shadow-sm);
}
.nav-logo { font-family:'Instrument Serif',serif; font-size:20px; display:flex; align-items:center; gap:8px; }
.nav-dot { width:8px; height:8px; background:var(--blue); border-radius:50%; }
.nav-links { display:flex; gap:2px; }
.nav-link { font-size:13px; font-weight:500; color:var(--ink3); padding:6px 14px; border-radius:6px; text-decoration:none; transition:all .15s; }
.nav-link:hover { background:var(--bg); color:var(--ink2); }
.nav-link.active { background:var(--bg2); color:var(--ink); font-weight:600; }
.nav-avatar { width:32px; height:32px; border-radius:50%; background:var(--ink); color:var(--white); display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:600; }

/* PAGE */
.page { max-width:1100px; margin:0 auto; padding:40px 32px 80px; }

/* HEADING */
.page-head { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:32px; animation:fadeDown .5s ease both; }
.eyebrow { font-family:'Geist Mono',monospace; font-size:11px; letter-spacing:2px; text-transform:uppercase; color:var(--blue); margin-bottom:6px; }
.page-title { font-family:'Instrument Serif',serif; font-size:36px; font-weight:400; line-height:1.1; }
.page-title em { font-style:italic; color:var(--ink3); }

.btn-new {
  display:inline-flex; align-items:center; gap:7px;
  background:var(--ink); color:var(--white); border:none; border-radius:var(--rs);
  padding:10px 18px; font-family:'Geist',sans-serif; font-size:13px; font-weight:600;
  cursor:pointer; transition:all .18s; box-shadow:0 2px 8px rgba(0,0,0,.18);
}
.btn-new:hover { background:#2d2c2a; transform:translateY(-1px); box-shadow:0 4px 16px rgba(0,0,0,.22); }

/* ADD PANEL */
.add-panel {
  background:var(--blue-light); border:1px solid var(--blue-mid);
  border-radius:var(--r); padding:20px 24px; margin-bottom:20px;
  display:none; animation:slideDown .25s ease both;
}
.add-panel.open { display:block; }
.add-panel-title { font-size:13px; font-weight:600; color:var(--blue); margin-bottom:14px; display:flex; align-items:center; gap:6px; }
.add-grid { display:grid; grid-template-columns:1fr 1fr auto; gap:10px; align-items:end; }
.field { display:flex; flex-direction:column; gap:5px; }
.field label { font-size:11px; font-weight:600; color:var(--ink2); letter-spacing:.3px; }
.field input {
  background:var(--white); border:1px solid var(--border); border-radius:var(--rs);
  padding:9px 13px; font-family:'Geist',sans-serif; font-size:13px; color:var(--ink);
  outline:none; transition:border-color .18s,box-shadow .18s;
}
.field input:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(37,99,235,.1); }
.field input::placeholder { color:var(--ink4); }
.btn-submit {
  display:inline-flex; align-items:center; gap:6px; height:38px;
  background:var(--blue); color:var(--white); border:none; border-radius:var(--rs);
  padding:9px 18px; font-family:'Geist',sans-serif; font-size:13px; font-weight:600;
  cursor:pointer; transition:all .18s; box-shadow:0 2px 8px rgba(37,99,235,.3);
}
.btn-submit:hover { background:#1d4ed8; transform:translateY(-1px); }

/* TOOLBAR */
.toolbar { display:flex; align-items:center; gap:10px; margin-bottom:16px; animation:fadeDown .5s .1s ease both; }
.search-wrap { flex:1; max-width:320px; position:relative; }
.search-wrap svg { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--ink4); pointer-events:none; }
.search-input {
  width:100%; background:var(--white); border:1px solid var(--border); border-radius:var(--rs);
  padding:9px 14px 9px 36px; font-family:'Geist',sans-serif; font-size:13px; color:var(--ink);
  outline:none; transition:border-color .18s,box-shadow .18s; box-shadow:var(--shadow-sm);
}
.search-input:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(37,99,235,.1); }
.search-input::placeholder { color:var(--ink4); }

/* TABLE CARD */
.table-card { background:var(--white); border:1px solid var(--border); border-radius:var(--r); box-shadow:var(--shadow); overflow:hidden; animation:fadeDown .5s .14s ease both; }
table { width:100%; border-collapse:collapse; }
thead { background:var(--bg); }
thead th {
  padding:11px 20px; text-align:left;
  font-family:'Geist Mono',monospace; font-size:10px; font-weight:500;
  letter-spacing:1px; text-transform:uppercase; color:var(--ink3);
  border-bottom:1px solid var(--border); white-space:nowrap;
}
thead th:last-child { text-align:right; }
tbody tr {
  border-bottom:1px solid var(--border); transition:background .12s;
  animation:rowSlide .3s ease both;
}
tbody tr:nth-child(1){animation-delay:.05s} tbody tr:nth-child(2){animation-delay:.09s}
tbody tr:nth-child(3){animation-delay:.13s} tbody tr:nth-child(4){animation-delay:.17s}
tbody tr:nth-child(5){animation-delay:.21s}
tbody tr:last-child { border-bottom:none; }
tbody tr:hover { background:#fafaf9; }
tbody td { padding:14px 20px; font-size:13px; vertical-align:middle; }

/* USER CELL */
.uc { display:flex; align-items:center; gap:12px; }
.uc-av {
  width:34px; height:34px; border-radius:50%; flex-shrink:0;
  display:flex; align-items:center; justify-content:center;
  font-size:13px; font-weight:700; background:var(--bg2); color:var(--ink2);
  border:2px solid var(--white); box-shadow:0 0 0 1px var(--border);
}
.uc-name { font-weight:600; font-size:13px; }
.uc-id { font-family:'Geist Mono',monospace; font-size:10px; color:var(--ink4); margin-top:1px; }
.email-td { font-family:'Geist Mono',monospace; font-size:12px; color:var(--ink2); }

/* ACTIONS */
.actions { display:flex; align-items:center; justify-content:flex-end; gap:6px; }
.act-btn {
  display:inline-flex; align-items:center; gap:5px; padding:5px 11px; border-radius:6px;
  font-family:'Geist',sans-serif; font-size:12px; font-weight:500; cursor:pointer;
  border:1px solid var(--border); background:var(--white); color:var(--ink2);
  text-decoration:none; transition:all .15s;
}
.act-btn:hover { background:var(--bg); border-color:var(--border2); color:var(--ink); }
.act-btn.edit:hover { background:var(--blue-light); border-color:#bfdbfe; color:var(--blue); }
.act-btn.del { background:none; font-family:'Geist',sans-serif; }
.act-btn.del:hover { background:var(--red-light); border-color:#fecaca; color:var(--red); }

/* FOOT */
.table-foot { display:flex; align-items:center; justify-content:space-between; padding:12px 20px; border-top:1px solid var(--border); background:var(--bg); }
.foot-info { font-family:'Geist Mono',monospace; font-size:11px; color:var(--ink3); }

/* MODAL */
.modal-bg { position:fixed; inset:0; background:rgba(26,25,23,.45); backdrop-filter:blur(3px); z-index:100; display:none; align-items:center; justify-content:center; }
.modal-bg.open { display:flex; }
.modal-box { background:var(--white); border:1px solid var(--border); border-radius:16px; padding:28px; width:400px; box-shadow:var(--shadow-lg); animation:popIn .2s ease both; }
.modal-icon { width:44px; height:44px; border-radius:12px; background:var(--red-light); border:1px solid #fecaca; display:flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:16px; }
.modal-title { font-size:17px; font-weight:700; margin-bottom:6px; }
.modal-body { font-size:13px; color:var(--ink2); line-height:1.6; }
.modal-body strong { color:var(--ink); }
.modal-footer { display:flex; gap:8px; justify-content:flex-end; margin-top:22px; padding-top:18px; border-top:1px solid var(--border); }
.btn-cancel { padding:8px 16px; border:1px solid var(--border); background:var(--white); border-radius:var(--rs); font-family:'Geist',sans-serif; font-size:13px; font-weight:500; color:var(--ink2); cursor:pointer; transition:all .15s; }
.btn-cancel:hover { background:var(--bg); }
.btn-del-confirm { padding:8px 16px; border:none; background:var(--red); border-radius:var(--rs); font-family:'Geist',sans-serif; font-size:13px; font-weight:600; color:var(--white); cursor:pointer; transition:all .15s; box-shadow:0 2px 8px rgba(220,38,38,.3); text-decoration:none; display:inline-flex; align-items:center; }
.btn-del-confirm:hover { background:#b91c1c; transform:translateY(-1px); }

/* ANIMATIONS */
@keyframes fadeDown { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }
@keyframes rowSlide { from{opacity:0;transform:translateX(-6px)} to{opacity:1;transform:translateX(0)} }
@keyframes slideDown { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
@keyframes popIn { from{opacity:0;transform:scale(.95) translateY(8px)} to{opacity:1;transform:scale(1) translateY(0)} }
</style>
</head>
<body>

<nav class="topnav">
  <div class="nav-logo"><span class="nav-dot"></span>AdminPanel</div>
  <div class="nav-links">
    <a class="nav-link" href="#">Overview</a>
    <a class="nav-link active" href="#">Users</a>
    <a class="nav-link" href="#">Roles</a>
    <a class="nav-link" href="#">Settings</a>
  </div>
  <div class="nav-avatar">SA</div>
</nav>

<div class="page">

  <div class="page-head">
    <div>
      <div class="eyebrow">User Management</div>
      <h1 class="page-title">All <em>Users</em></h1>
    </div>
    <button class="btn-new" onclick="document.getElementById('addPanel').classList.toggle('open');document.getElementById('nameInput').focus();">
      <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      New User
    </button>
  </div>

  <!-- =============================================
       ADD USER FORM — original PHP action & fields
       ============================================= -->
  <div class="add-panel" id="addPanel">
    <div class="add-panel-title">
      <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
      Create New User
    </div>
    <form method="POST" action="/PHP-Basics/composer-app/public/store">
      <div class="add-grid">
        <div class="field">
          <label for="nameInput">Full Name</label>
          <input type="text" id="nameInput" name="name" placeholder="e.g. Jane Smith" required>
        </div>
        <div class="field">
          <label for="emailInput">Email Address</label>
          <input type="email" id="emailInput" name="email" placeholder="jane@company.com" required>
        </div>
        <button type="submit" class="btn-submit">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add User
        </button>
      </div>
    </form>
  </div>

  <div class="toolbar">
    <div class="search-wrap">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
      <input class="search-input" type="text" placeholder="Search by name or email…" oninput="searchRows(this.value)">
    </div>
  </div>

  <div class="table-card">
    <table>
      <thead>
        <tr>
          <th>User</th>
          <th>Email</th>
          <th style="text-align:right">Actions</th>
        </tr>
      </thead>
      <tbody id="userTable">

        <!-- =============================================
             USER ROWS — original PHP foreach unchanged
             ============================================= -->
        <?php if (empty($users)): ?>
          <tr><td colspan="3" style="text-align:center;padding:60px;font-family:'Instrument Serif',serif;font-size:20px;color:var(--ink4)">No users yet.</td></tr>
        <?php else: ?>
          <?php foreach ($users as $user): ?>
          <tr data-name="<?= strtolower(htmlspecialchars($user['name'])) ?>"
              data-email="<?= strtolower(htmlspecialchars($user['email'])) ?>">

            <td>
              <div class="uc">
                <div class="uc-av"><?= strtoupper(substr(htmlspecialchars($user['name']), 0, 1)) ?></div>
                <div>
                  <div class="uc-name"><?= htmlspecialchars($user['name']) ?></div>
                  <div class="uc-id">#<?= str_pad($user['id'], 5, '0', STR_PAD_LEFT) ?></div>
                </div>
              </div>
            </td>

            <td><span class="email-td"><?= htmlspecialchars($user['email']) ?></span></td>

            <td>
              <div class="actions">

                <!-- EDIT — original href -->
                <a href="/PHP-Basics/composer-app/public/edit?id=<?= $user['id'] ?>" class="act-btn edit">
                  <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                  Edit
                </a>

                <!-- DELETE — triggers modal, which navigates to original PHP URL -->
                <button class="act-btn del"
                  onclick="confirmDelete(<?= $user['id'] ?>, '<?= addslashes(htmlspecialchars($user['name'])) ?>')">
                  <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                  Delete
                </button>

              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>

      </tbody>
    </table>

    <div class="table-foot">
      <span class="foot-info" id="footInfo">
        <?= count($users) ?> user<?= count($users) !== 1 ? 's' : '' ?>
      </span>
    </div>
  </div>

</div>

<!-- DELETE MODAL — replaces browser confirm(); navigates to original PHP delete URL -->
<div class="modal-bg" id="modalBg">
  <div class="modal-box">
    <div class="modal-icon">🗑️</div>
    <div class="modal-title">Delete user?</div>
    <div class="modal-body">
      You're about to permanently remove <strong id="modalName"></strong>.
      This cannot be undone and will revoke all their access.
    </div>
    <div class="modal-footer">
      <button class="btn-cancel" onclick="closeModal()">Cancel</button>
      <a class="btn-del-confirm" id="modalDeleteLink" href="#">Delete User</a>
    </div>
  </div>
</div>

<script>
  function searchRows(q) {
    q = q.toLowerCase();
    let n = 0;
    document.querySelectorAll('#userTable tr[data-name]').forEach(row => {
      const show = row.dataset.name.includes(q) || row.dataset.email.includes(q);
      row.style.display = show ? '' : 'none';
      if (show) n++;
    });
    document.getElementById('footInfo').textContent = n + ' user' + (n !== 1 ? 's' : '');
  }

  function confirmDelete(id, name) {
    document.getElementById('modalName').textContent = name;
    document.getElementById('modalDeleteLink').href = '/PHP-Basics/composer-app/public/delete?id=' + id;
    document.getElementById('modalBg').classList.add('open');
  }

  function closeModal() { document.getElementById('modalBg').classList.remove('open'); }

  document.getElementById('modalBg').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
  });
</script>

</body>
</html>