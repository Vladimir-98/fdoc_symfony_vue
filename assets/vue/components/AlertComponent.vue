<template>
  <div v-if="show" :class="[
      'alert', 'alert-dismissible fade position-fixed z-3', alertClass]">
    {{ message }}
    <span role="button" class="btn-close" aria-label="Close" @click="closeAlert"></span>
  </div>
</template>

<script>
export default {
  name: 'AlertComponent',
  props: {
    message: {
      type: String,
      default: '',
    },
    type: {
      type: Boolean,
      default: true,
    },
    show: {
      type: Boolean,
      default: false,
    },
  },
  computed: {
    alertClass() {
      return `alert-${this.type ? 'success' : 'danger'} ${this.show ? 'show' : ''}`;
    },
  },
  methods: {
    closeAlert() {
      this.$emit('update:show', false);
    }
  },
};
</script>

<style scoped>
.alert {
  top: 2rem;
  right: 2rem;
}
</style>
