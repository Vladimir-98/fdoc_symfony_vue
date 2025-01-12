<template>
  <form @submit.prevent="handleSubmit" enctype="multipart/form-data">
    <template v-for="field in fields" :key="field.id">

      <!-- select -->
      <SelectComponent v-if="field.type === 'choice'" :field="field" />

      <!-- textarea -->
      <TextAreaComponent v-if="field.type === 'textarea'" :field="field" />

      <!-- input -->
      <InputComponent
          :field="field"
          :handleOnBlur="handleOnBlur"
          v-if="field"
      />

      <!-- buttons -->
      <button v-if="field.type === 'submit'"
              :type="field.type"
              :class="field.attr.class">
        {{ field.label }}
      </button>

    </template>
  </form>
</template>

<script>
import InputComponent from "./InputComponent";
import SelectComponent from "./SelectComponent";
import TextAreaComponent from "./TextAreaComponent";

export default {
  name: "FormComponent",

  components: {
    InputComponent,
    SelectComponent,
    TextAreaComponent,
  },

  props: {
    fields: {
      type: Array,
      default: []
    },
    handleSubmit: {
      type: Function,
      default: () => {},
    },
    handleOnBlur:{
      type: Function,
      default: () => {}
    }
  },
}
</script>

<style scoped>

</style>
