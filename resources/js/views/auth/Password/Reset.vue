<template>
  <section class="default-page">
    <AuthPasswordResetComponent></AuthPasswordResetComponent>
  </section>
</template>

<script>
import AuthPasswordResetComponent from "@/components/Auth/Password/Reset.vue";

export default {
  name: 'AuthPasswordResetView',
  components: {
    AuthPasswordResetComponent,
  }
}
</script>

<style scoped>

</style>
