<template>
  <div>
    <div class="mb-3" v-if="successText">
      <span class="text-success">{{ successText }}</span>
    </div>
    <button @click.prevent="submitForm"
            type="submit"
            class="btn--primary style2"
    >{{ submitText }}</button>
  </div>
</template>

<script>
export default {
  name: 'InputSubmitComponent',
  props: [
    'successText',
    'submitText'
  ],
  methods: {
    submitForm() {
      this.$emit('submit-form');
    }
  }
}
</script>

<style scoped>

</style>
