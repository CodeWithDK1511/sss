// public/assets/js/modules/auth.js
import { apiFetch } from '../core/http.js';

export async function login(username, password) {
  return apiFetch('/api/auth.php', {
    method: 'POST',
    body: { action: 'login', username, password }
  });
}

export async function logout() {
  return apiFetch('/api/auth.php', {
    method: 'POST',
    body: { action: 'logout' }
  });
}
