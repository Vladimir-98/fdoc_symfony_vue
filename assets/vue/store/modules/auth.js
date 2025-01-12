
export default {
    namespaced: true,
    state: {
        _token: localStorage.getItem('_token') || null,
        isAdmin: localStorage.getItem('isAdmin') || false
    },
    mutations: {
        LOGIN(state, { token }) {
            state._token = token;
            localStorage.setItem('_token', token);
        },

        SET_IS_ADMIN(state, { isAdmin }) {
            state.isAdmin = isAdmin;
            localStorage.setItem('isAdmin', isAdmin);
        },

        LOGOUT(state) {
            state._token = null;
            state.isAdmin = false;
            localStorage.removeItem('_token');
            localStorage.removeItem('isAdmin');
        },
    },
    actions: {

        login({ commit }, token) {

            commit('LOGIN', { token });
        },

        setIsAdmin({ commit }, isAdmin) {
            commit('SET_IS_ADMIN', { isAdmin });
        },

        async logout({ commit }) {
            commit('LOGOUT');
        },
    },
    getters: {
        getToken: (state) => state?._token,
        isLoggedIn: (state) => !!state._token,
        isAdmin: (state) => state.isAdmin,
    },
};
