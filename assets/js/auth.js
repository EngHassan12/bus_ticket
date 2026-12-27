// Menu-ga iyo ilaalinta bogagga
const links = ['dashboard', 'buses', 'routes', 'schedules', 'bookings', 'users'].map(function (p) {
  const active = location.pathname.endsWith(p + '.html') ? ' active fw-bold' : '';
  return `<a class="nav-link text-white${active}" href="${p}.html">${p[0].toUpperCase() + p.slice(1)}</a>`;
}).join('');
$('body').prepend(`<nav class="navbar navbar-dark px-3 justify-content-start gap-3 flex-wrap">
  <span class="navbar-brand">Bus Ticket</span>${links}
  <a class="nav-link text-white ms-auto" href="#" id="logout">Logout</a>
</nav>`);

$(document).ajaxError(function (e, xhr) {
  if (xhr.status === 401) location.href = 'login.html';
  if (xhr.status === 403) alert('Ogolaansho ma lihid');
});

$('#logout').click(function (e) {
  e.preventDefault();
  $.post('../api/auth.php', { action: 'logout' }, function () {
    location.href = 'login.html';
  }, 'json');
});
