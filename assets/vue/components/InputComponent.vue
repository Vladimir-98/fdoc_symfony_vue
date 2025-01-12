<template>
  <div
      class="form-group"
      v-if="field.type === 'text' || field.type === 'number' || field.type === 'date'">

    <!-- label -->
    <LabelComponent :field="field"/>

    <!-- input text or number -->
    <input
        class="form-control"
        :id="field.id"
        :type="field.type"
        :value="field.value"
        :name="field.name"
        :required="field.required"
        :disabled="field.disabled"
        v-bind="field.attr"
        @blur="handleOnBlur"/>
  </div>

  <!-- hidden -->
  <input v-else-if="field.type === 'hidden'"
         :id="field.id"
         :type="field.type"
         :value="field.value"
         :name="field.name"/>

  <!-- help -->
  <small class="form-text text-muted" v-is="field.help" v-html="field.help"/>

</template>

<script>
import LabelComponent from "./LabelComponent";

export default {
  name: 'InputComponent',
  components: {
    LabelComponent
  },
  props: {
    field: {
      type: Object,
      required: true
    },
    handleOnBlur: {
      type: Function,
      default: () => {
      }
    }
  },
  methods: {}
}
</script>

<style scoped>

</style>
