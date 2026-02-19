<template>
  <span v-if="errors"
        class="invalid-feedback"
        role="alert"
        style="display: block;"
  >
    <strong v-for="error in errors">{{ error }}</strong>
  </span>
  <span v-if="message"
        class="invalid-feedback"
        role="alert"
        style="display: block;"
  >
    <strong>{{ message }}</strong>
  </span>
</template>

<script>
export default {
  name: 'ErrorIndexComponent',
  props: [
    'errors',
    'message'
  ]
}
</script>

<style scoped>

</style>
