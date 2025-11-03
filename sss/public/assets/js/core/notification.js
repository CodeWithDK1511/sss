// public/assets/js/core/notifications.js
import { apiFetch } from './http.js';
import { toast } from './ui.js';

let timer = null;

export function startNotifications({ intervalMs = 15000 } = {}) {
  if (timer) return;
  timer = setInterval(async () => {
    try {
      const items = await apiFetch('/api/notifications.php');
      if (Array.isArray(items)) {
        items.forEach(n => toast(n.title || 'New update'));
      }
    } catch {
      // optional: log or ignore if endpoint not implemented
    }
  }, intervalMs);
}

export function stopNotifications() {
  if (timer) { clearInterval(timer); timer = null; }
}
