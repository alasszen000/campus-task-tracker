(function () {
  var t = null;
  try { t = localStorage.getItem('theme'); } catch (e) {}
  if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  document.documentElement.setAttribute('data-theme', t);
  document.addEventListener('DOMContentLoaded', function () {
    var h = document.querySelector('header');
    if (!h) return;
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'theme-toggle';
    function label() {
      b.textContent = document.documentElement.getAttribute('data-theme') === 'dark' ? 'Light mode' : 'Dark mode';
    }
    label();
    b.onclick = function () {
      var n = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', n);
      try { localStorage.setItem('theme', n); } catch (e) {}
      label();
    };
    h.appendChild(b);
  });
})();
