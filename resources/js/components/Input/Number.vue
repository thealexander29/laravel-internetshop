<template>
  <div class="form-group">
    <input v-model="form[parameter.name]"
           :id="`${parameter.name}-field`"
           :placeholder="parameter.placeholder ?? ''"
           type="number"
           class="form-control"
           @change.prevent="changeValue"
    >
    <ErrorIndexComponent :errors="errors[parameter.name]"></ErrorIndexComponent>
  </div>
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";

export default {
  name: 'InputNumberComponent',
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
