<template>
  <div class="mb-2">
    <span>
      <strong>На Вашу электронную почту было отправлено письмо для подтверждения регистрации.</strong>
    </span>
  </div>
  <div class="mb-2">
    <span>
      <strong>Если письмо не было отправлено, нажмите на кнопку ниже.</strong>
    </span>
  </div>
  <div>
    <button class="btn--primary style2 mb-2" @click.prevent="sendVerification">
      <span>Отправить повторно</span>
    </button>
    <template v-if="success">
      <span class="text-success" style="display: block;">
        <strong>Успешно отправлено</strong>
      </span>
    </template>
    <ErrorIndexComponent :message="errorMessage"></ErrorIndexComponent>
  </div>
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";

export default {
  name: 'AuthVerificationNoticeComponent',
  components: {
    ErrorIndexComponent,
  },
  data() {
    return {
      success: false,
      errorMessage: null,
    }
  },
  methods: {
    sendVerification() {
      this.success = false;
      this.errorMessage = null;
      axios.get('/api/email/verification-notification')
      .then( res => {
        console.log(res);
        this.success = true;
      })
      .catch(err => {
        console.log(err.response);
        this.errorMessage = err.response.data.message;
      });
    },
  }
}
</script>

<style scoped>

</style>
