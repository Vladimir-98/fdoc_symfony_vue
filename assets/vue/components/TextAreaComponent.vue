<template>
  <div class="form-group">

    <!-- label -->
    <LabelComponent :field="field"/>

    <!-- textarea -->
    <textarea
        class="form-control"
        :id="field.id"
        :name="field.name"
        :required="field.required"
        :disabled="field.disabled"
        v-bind="field.attr"
        v-html="field.value"/>

    <!-- help -->
    <small class="form-text text-muted" v-is="field.help" v-html="field.help"/>

  </div>
</template>

<script>
import LabelComponent from "./LabelComponent";

export default {
  name: "TextAreaComponent",
  props: {
    field: {
      type: Object,
      required: true
    }
  },
  components: {
    LabelComponent
  },
}
</script>

<style scoped>

</style>