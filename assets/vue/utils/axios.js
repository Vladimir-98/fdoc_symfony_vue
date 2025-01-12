import axios from 'axios';

const axiosInstance = axios.create({headers: {}});

axiosInstance.interceptors.request.use((config) => {

    const _token = localStorage.getItem('_token');

    if (_token) {
        config.headers.Authorization = `Bearer ${_token}`;
    }

    return config;

}, (error) => {
    return Promise.reject(error);
});

export default axiosInstance;
