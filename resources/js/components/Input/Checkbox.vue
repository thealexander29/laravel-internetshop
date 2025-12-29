<template>
  <div class="checkk ">
    <div class="form-check p-0 m-0">
      <input v-model="form[parameter.name]"
             :id="`${parameter.name}-field`"
             type="checkbox"
             class="form-control"
             @change.prevent="changeValue"
      >
      <label class="p-0"
             :for="`${parameter.name}-field`"
      >{{ parameter.placeholder }}</label>
      <ErrorIndexComponent :errors="errors[parameter.name]"></ErrorIndexComponent>
    </div>
  </div>
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";

export default {
  name: 'InputCheckboxComponent',
  components: {
    ErrorIndexComponent
  },
  props: [
    'form',
    'parameter',
    'errors'
  ],
  data() {
    return {
      formModel: this.form,
    }
  },
  methods: {
    changeValue() {
      this.$emit('change-form', this.formModel);
    }
  }
}
</script>

<style scoped>

</style>
