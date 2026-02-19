import axios from 'axios';
import router from "@/router";
import App from "@/App.vue";

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;

axios.interceptors.request.use(config => {
    config.headers.Authorization = `Bearer ${App.methods.getToken()}`;
    return config;
});

axios.interceptors.response.use({}, err => {
    if (err.response.status === 401 || err.response.status === 419) {
        App.methods.removeToken();
        router.push({name: 'auth.login'});
    }
    if (err.response.status === 403) {
        router.push({name: 'auth.verification.notice'});
    }
    if (err.response.status === 404) {
        router.push({name: 'error.404'});
    }
    return Promise.reject(err);
});

window.axios = axios;
