<template>
  <div class="message mb-3">
    <div :class="`${response.status === 'success' ? 'text-success' : 'text-danger'}`">
      <strong>{{ response.message }}</strong>
    </div>
  </div>
</template>

<script>
export default {
  name: 'OrderShowResponseComponent',
  props: [
    'response'
  ]
}
</script>

<style scoped>

</style>
