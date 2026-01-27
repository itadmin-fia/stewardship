import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.withCredentials = true; // Ensures cookies are sent with requests
window.axios.defaults.withXSRFToken = true;  // Ensures the XSRF token is sent
