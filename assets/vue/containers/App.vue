<template>
  <div>
    <NavBarComponent/>
    <router-view :key="this.$route.fullPath"></router-view>
  </div>
</template>

<script>

import NavBarComponent from "../components/NavBarComponent";

export default {
  name: 'App',
  components: {
    NavBarComponent,
  }
};
</script>
