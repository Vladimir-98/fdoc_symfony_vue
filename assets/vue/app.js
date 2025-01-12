import axios from "axios";
import {createApp} from 'vue';
import {router} from './router';
import {createStore} from "vuex";
import {createI18n} from 'vue-i18n';
import auth from "./store/modules/auth";

import App from './containers/App';

import {API_TRANSLATIONS, VERSION} from "./constants/routes";

const store = createStore({modules: {auth}});

axios
    .post(VERSION + API_TRANSLATIONS)
    .then(response => {
        const translations = response.data;

        const i18n = createI18n({
            legacy: false,
            locale: 'ru',
            messages: translations,
        });

        const app = createApp(App);

        app
            .use(store)
            .use(i18n)
            .use(router)
            .mount('#app');

    })
    .catch(error => {
        console.error('Ошибка при загрузке переводов:', error);
    });
