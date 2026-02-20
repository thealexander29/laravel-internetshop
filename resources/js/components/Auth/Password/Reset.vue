<template>
  <div class="reset-password">
    <FormIndexComponent :submitText="'Сбросить пароль'"
                        :parameters="parameters"
                        :form="form"
                        :errors="errors"
                        @change-form="(newForm) => setForm(newForm)"
                        @submit-form="sendResetPassword"
    ></FormIndexComponent>
    <template v-if="success">
      <div class="mt-3">
          <span class="text-success">
            <strong>Вы успешно сбросили пароль.</strong>
          </span>
      </div>
      <div>
        <strong>
          <router-link :to="{name: 'auth.login'}"><span>Авторизоваться</span></router-link>
        </strong>
      </div>
    </template>
  </div>
</template>

<script>
import FormIndexComponent from "@/components/Form/Index.vue";

export default {
  name: 'AuthPasswordForgotComponent',
  components: {
    FormIndexComponent,
  },
  data() {
    return {
      parameters: [
        {
          name: 'password',
          type: 'password',
          placeholder: 'Новый пароль',
          component: 'InputPasswordComponent'
        },
        {
          name: 'password_confirmation',
          type: 'password',
          placeholder: 'Подтверждение пароля',
          component: 'InputPasswordComponent'
        },
      ],
      form: {
        password: null,
        password_confirmation: null,
        token: this.$route.params.token,
        email: this.$route.query.email,
      },
      errors: {},
      success: false,
    }
  },
  methods: {
    setForm(form) {
      this.form = form;
    },
    sendResetPassword() {
      this.disableButton();
      this.success = false;
      this.errors = {};
      if (this.form.password === null) {
        this.errors.password = 'Не указан пароль';
        this.enableButton();
        return;
      }
      axios.post('/api/auth/reset-password', this.form)
      .then( res => {
        console.log(res);
        this.success = true;
      })
      .catch(err => {
        console.log(err.response);
        this.errors = err.response.data.errors;
        this.enableButton();
      });
    },
    enableButton() {
      $('.reset-password button[type=submit]').prop('disabled', false);
    },
    disableButton() {
      $('.reset-password button[type=submit]').prop('disabled', true);
    }
  }
}
</script>

<style scoped>
.reset-password {
  max-width: 400px;
  margin: 0 auto;
}
.reset-password a {
  color: var(--thm-base);
}
</style>
