<template>
  <tr v-if="errors.cart">
    <td colspan="4">
      <span class="invalid-feedback"
            role="alert"
            style="display: block;"
      >
        <strong v-for="error in errors.cart">{{ error }}</strong>
      </span>
    </td>
  </tr>
</template>

<script>
export default {
  name: 'CartErrorsComponent',
  props: [
    'errors'
  ]
}
</script>

<style scoped>

</style>
