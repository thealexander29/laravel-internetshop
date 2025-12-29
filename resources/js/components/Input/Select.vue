<template>
  <div :class="`form-group ${parameter.name}-select`">
    <select v-model="form[parameter.name]"
            :id="`${parameter.name}-field`"
            class="form-control"
            @change.prevent="changeValue"
    >
      <option :value="0" disabled>{{ parameter.placeholder }}</option>
      <template v-for="value in parameter.values">
        <option :value="value.id">{{ value.title }}</option>
      </template>
    </select>
    <ErrorIndexComponent :errors="errors[parameter.name]"></ErrorIndexComponent>
  </div>
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";

export default {
  name: 'InputSelectComponent',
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
