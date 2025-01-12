<template>
  <div class="form-group">

    <!-- label -->
    <LabelComponent :field="field"/>

    <!-- select -->
    <select
        class="form-control"
        :id="field.id"
        :name="field.name"
        :required="field.required"
        :disabled="field.disabled"
        v-bind="field.attr">

      <option v-for="choice in field.choices"
              :key="choice.value"
              :value="choice.value"
              :selected="choice.value === field.value"
              v-bind="choice.attr">
        {{ choice.label }}
      </option>

    </select>

    <!-- help -->
    <small class="form-group__help" v-is="field.help" v-html="field.help"/>

  </div>
</template>

<script>
import LabelComponent from "./LabelComponent";

export default {
  name: "SelectComponent",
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