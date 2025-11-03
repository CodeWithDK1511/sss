// public/assets/js/pages/login.js
import { validators, validateForm, showErrors } from '../core/validation.js';
import { login } from '../modules/auth.js';
import { toast } from '../core/ui.js';

document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('#login-form');
  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const rules = {
      username: [validators.required],
      password: [validators.required, validators.min(4)]
    };
    const errors = validateForm(form, rules);
    if (Object.keys(errors).length) {
      showErrors(form, errors);
      return;
    }

    const username = form.username.value.trim();
    const password = form.password.value;
    try {
      const data = await login(username, password);
      toast('Login successful');
      if (data?.role === 'ADMIN') location.href = '/admin';
      else if (data?.role === 'SUPERVISOR') location.href = '/supervisor';
      else location.href = '/resident';
    } catch {
      toast('Invalid credentials');
    }
  });
});
