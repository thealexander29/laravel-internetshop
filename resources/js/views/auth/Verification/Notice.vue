<template>
  <section class="default-page">
    <AuthVerificationNoticeComponent></AuthVerificationNoticeComponent>
  </section>
</template>

<script>
import AuthVerificationNoticeComponent from "@/components/Auth/Verification/Notice.vue";

export default {
  name: 'AuthVerificationNoticeView',
  components: {
    AuthVerificationNoticeComponent,
  }
}
</script>

<style scoped>

</style>
