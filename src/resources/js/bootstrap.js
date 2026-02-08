import axios from 'axios';

window.axios = axios;

// ✅ Required for Laravel session-based auth
axios.defaults.withCredentials = true;

// ✅ Standard header for all AJAX
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// ✅ Get CSRF token from <meta>
const token = document.querySelector('meta[name="csrf-token"]');
if (token) {
  axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('content');
} else {
  console.error('⚠️ CSRF token not found in <meta>');
}

// ✅ Initial CSRF cookie fetch (required for session-based apps)
axios.get('/sanctum/csrf-cookie')
  .then(() => console.log('✅ CSRF cookie set'))
  .catch((e) => console.error('❌ Failed to set CSRF cookie', e));
