<template>
  <span v-if="errors"
        class="invalid-feedback"
        role="alert"
        style="display: block;"
  >
    <strong v-for="error in errors">{{ error }}</strong>
  </span>
</template>

<script>
export default {
  name: 'ErrorIndexComponent',
  props: [
    'errors'
  ]
}
</script>

<style scoped>

</style>
