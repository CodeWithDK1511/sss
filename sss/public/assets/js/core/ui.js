// public/assets/js/core/validation.js
export const validators = {
  required: v => (v != null && String(v).trim() !== '') || 'This field is required',
  phone: v => (/^\+?[0-9\s-]{7,15}$/.test(String(v).trim())) || 'Enter a valid phone number',
  email: v => (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(v).trim())) || 'Enter a valid email',
  min: n => v => (String(v ?? '').length >= n) || `Must be at least ${n} characters`,
  max: n => v => (String(v ?? '').length <= n) || `Must be at most ${n} characters`
};

export function validateForm(form, rules) {
  const errors = {};
  Object.entries(rules).forEach(([name, ruleSet]) => {
    const input = form.querySelector(`[name="${name}"]`);
    if (!input) return;
    const value = input.type === 'checkbox' ? input.checked : input.value;
    for (const rule of ruleSet) {
      const res = typeof rule === 'function' ? rule(value) : true;
      if (res !== true) {
        errors[name] = res;
        break;
      }
    }
  });
  return errors;
}

export function showErrors(form, errors) {
  Object.entries(errors).forEach(([name, msg]) => {
    const input = form.querySelector(`[name="${name}"]`);
    if (!input) return;
    let help = input.closest('.form-field')?.querySelector('.help');
    if (!help) {
      help = document.createElement('div');
      help.className = 'help';
      input.closest('.form-field')?.appendChild(help);
    }
    help.textContent = msg;
    input.classList.add('is-invalid');
  });
}
