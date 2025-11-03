// public/assets/js/core/app.js
import { startNotifications } from './notifications.js';

function load(path) {
  return import(path).catch(() => null);
}

document.addEventListener('DOMContentLoaded', async () => {
  if (location.pathname.startsWith('/admin')) {
    await load('/assets/js/pages/admin-dashboard.js');
  } else if (location.pathname.startsWith('/supervisor')) {
    await load('/assets/js/pages/supervisor-dashboard.js');
  } else if (location.pathname.startsWith('/resident')) {
    await load('/assets/js/pages/resident-dashboard.js');
  } else if (location.pathname.startsWith('/login')) {
    await load('/assets/js/pages/login.js');
  }

  startNotifications();
});
