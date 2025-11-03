// public/assets/js/core/http.js
export async function apiFetch(path, { method = 'GET', headers = {}, body = null, json = true } = {}) {
  const h = new Headers(headers);
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  if (!h.has('Content-Type') && body && typeof body === 'object' && !(body instanceof FormData)) {
    h.set('Content-Type', 'application/json');
  }
  if (token) h.set('X-CSRF-Token', token);

  const res = await fetch(path, {
    method,
    headers: h,
    body: body && h.get('Content-Type') === 'application/json' ? JSON.stringify(body) : body,
    credentials: 'same-origin',
    cache: 'no-store'
  });

  const ct = res.headers.get('content-type') || '';
  let data = null;
  if (ct.includes('application/json')) {
    data = await res.json().catch(() => null);
  } else {
    data = await res.text().catch(() => null);
  }

  if (!res.ok) {
    const err = new Error(`HTTP ${res.status}`);
    err.status = res.status;
    err.data = data;
    throw err;
  }
  return json ? data : res;
}
