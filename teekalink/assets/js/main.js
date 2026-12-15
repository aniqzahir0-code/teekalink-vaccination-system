// UI-only behaviour (no backend logic)
document.addEventListener('DOMContentLoaded', function () {
  // Mobile sidebar toggle
  var btn = document.getElementById('menuBtn');
  var sb = document.getElementById('sidebar');
  if (btn && sb) btn.addEventListener('click', function () { sb.classList.toggle('open'); });

  // Login role tabs
  var tabs = document.querySelectorAll('.role-tabs button');
  var roleLabel = document.getElementById('roleLabel');
  var regLinks = document.getElementById('regLinks');
  var form = document.getElementById('loginForm');
  var role = 'admin';
  tabs.forEach(function (t) {
    t.addEventListener('click', function () {
      tabs.forEach(function (x) { x.classList.remove('active'); });
      t.classList.add('active');
      role = t.dataset.role;
      if (roleLabel) roleLabel.textContent = t.textContent.trim();
      if (regLinks) regLinks.style.display = role === 'admin' ? 'none' : 'block';
      var rl = document.getElementById('regLink');
      if (rl) rl.href = role === 'hospital' ? 'hospital_register.php' : 'parent_register.php';
    });
  });
  var pre = new URLSearchParams(location.search).get('role');
  if (pre) tabs.forEach(function (t) { if (t.dataset.role === pre) t.click(); });
  if (!pre && regLinks) regLinks.style.display = 'none';

  // Demo navigation: forms just jump to the next page
  document.querySelectorAll('form[data-go]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      location.href = f.dataset.go;
    });
  });
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      location.href = role + '/dashboard.php';
    });
  }
});
