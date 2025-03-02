<template>
  <label v-if="field.type !== 'submit'" class="form-label" :for="field.id">
    {{ field.label }}
<!--    <ErrorsComponent :errors="field.errors"/>-->
  </label>
</template>

<script>
// import ErrorsComponent from "./ErrorsComponent";

export default {
  name: "LabelComponent",
  props: {
    field: {type: Object, required: true}
  },
  // components: {
    // ErrorsComponent
  // },

}
</script>

<style scoped>

</style>