<template>
  <nav>
    <div class="d-flex justify-content-between d-flex flex-column flex-md-row align-items-center p-3 px-md-4 mb-3 bg-white border-bottom shadow-sm">

      <!-- logo -->
      <router-link :to="FDOC">
        <h5 class="my-0 font-weight-normal">{{ $t('FDoc') }}</h5>
      </router-link>

      <nav class="my-2 my-md-0 mr-md-3">

        <template v-if="!isLoggedIn">
          <router-link class="btn btn-secondary" :to="LOGIN">{{ $t('Login') }}</router-link>
        </template>

        <template v-else>
          <router-link v-if="isAdmin" class="me-3 py-2 text-dark text-decoration-none" :to="FDOC">
            {{ $t('Users') }}
          </router-link>
          <router-link class="me-3 py-2 text-dark text-decoration-none" :to="FDOC_CONTRACT">
            {{ $t('Contracts') }}
          </router-link>
          <router-link class="me-3 py-2 text-dark text-decoration-none" :to="FDOC_TEMPLATE">
            {{ $t('Templates') }}
          </router-link>
          <button class="btn btn-danger" @click="handleLogout">{{ $t('Logout') }}</button>
        </template>

      </nav>

    </div>
  </nav>
</template>

<script>
import { FDOC, FDOC_CONTRACT, FDOC_TEMPLATE, LOGIN, REGISTER } from "../constants/routes";
import { mapActions } from "vuex";

export default {
  name: 'NavBarComponent',
  data() {
    return {
      FDOC,
      FDOC_TEMPLATE,
      FDOC_CONTRACT,
      LOGIN,
      REGISTER
    };
  },

  computed: {
    isLoggedIn() {
      return !!this.$store.getters['auth/isLoggedIn'];
    },
    isAdmin() {
      return this.$store.getters['auth/isAdmin'];
    },
  },

  methods: {
    ...mapActions('auth', ['logout']),

    handleLogout(){
      this.logout()
      this.$router.push({path: LOGIN});
    }
  }
};
</script>

<style scoped>
/* Ваши стили */
</style>
