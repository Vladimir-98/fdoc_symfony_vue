import {createRouter, createWebHistory} from 'vue-router';
import {useStore} from 'vuex';

import {
    FDOC,
    LOGIN,
    VERSION,
    FDOC_LIST,
    FDOC_EDIT,
    FDOC_CREATE,
    FDOC_CONTRACT,
    FDOC_TEMPLATE,
    FDOC_CONTRACT_LIST,
    FDOC_TEMPLATE_EDIT,
    FDOC_TEMPLATE_LIST,
    FDOC_CONTRACT_EDIT,
    FDOC_CONTRACT_CREATE,
    FDOC_TEMPLATE_CREATE,
} from "../constants/routes";

import Edit from "../containers/Edit";
import List from "../containers/List";

const routes = [
    // FDoc Users
    {
        path: FDOC,
        component: List,
        props: {
            urlCreate: FDOC_CREATE,
            urlApi: VERSION + FDOC_LIST
        },
        meta: {requiresAuth: true, requiresAdmin: true},
    },
    {
        path: FDOC_EDIT,
        component: Edit,
        meta: {requiresAuth: true, requiresAdmin: true}
    },
    {
        path: FDOC_CREATE,
        component: Edit,
        props: {
            urlEdit: FDOC_EDIT,
        },
        meta: {requiresAuth: true, requiresAdmin: true}
    },
    // Contract
    {
        path: FDOC_CONTRACT,
        component: List,
        props: {
            urlApi: VERSION + FDOC_CONTRACT_LIST,
            urlCreate: FDOC_CONTRACT_CREATE,
        },
        meta: {requiresAuth: true},
    },
    {
        path: FDOC_CONTRACT_EDIT,
        component: Edit,
        meta: {requiresAuth: true}
    },
    {
        path: FDOC_CONTRACT_CREATE,
        component: Edit,
        props: {
            urlEdit: FDOC_CONTRACT_EDIT,
        },
        meta: {requiresAuth: true}
    },
    // Template
    {
        path: FDOC_TEMPLATE,
        component: List,
        props: {
            urlApi: VERSION + FDOC_TEMPLATE_LIST,
            urlCreate: FDOC_TEMPLATE_CREATE,
        },
        meta: {requiresAuth: true},
    },
    {
        path: FDOC_TEMPLATE_EDIT,
        component: Edit,
        meta: {requiresAuth: true}
    },
    {
        path: FDOC_TEMPLATE_CREATE,
        component: Edit,
        props: {
            urlEdit: FDOC_TEMPLATE_EDIT,
        },
        meta: {requiresAuth: true}
    },
    // Login
    {
        path: LOGIN,
        component: Edit
    },
];

export const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to, from, next) => {
    const store = useStore();
    const isLoggedIn = store.getters['auth/isLoggedIn'];
    const isAdmin = store.getters['auth/isAdmin'];

    if ((to.path === LOGIN) && isLoggedIn) {
        next({path: FDOC_CONTRACT});
    } else if (to.matched.some(record => record.meta.requiresAuth)) {

        if (!isLoggedIn) {
            next({path: LOGIN});
        } else if (to.matched.some(record => record.meta.requiresAdmin) && !isAdmin) {
            next({path: FDOC_CONTRACT});
        } else {
            next();
        }

    } else {
        next();
    }
});
