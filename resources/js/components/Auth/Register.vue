<template>
  <FormIndexComponent :submitText="'Зарегистрироваться'"
                      :parameters="parameters"
                      :form="form"
                      :errorFields="errorFields"
                      :errors="errors"
                      @change-form="(newForm) => setForm(newForm)"
                      @submit-form="register"
  ></FormIndexComponent>
</template>

<script>
import App from "@/App.vue";
import FormIndexComponent from "@/components/Form/Index.vue";
import router from "@/router";

export default {
  name: 'AuthRegisterComponent',
  components: {
    App,
    FormIndexComponent
  },
  data() {
    return {
      parameters: [
        {
          name: 'name',
          type: 'text',
          placeholder: 'Имя',
          component: 'InputTextComponent'
        },
        {
          name: 'email',
          type: 'email',
          placeholder: 'Email',
          component: 'InputEmailComponent'
        },
        {
          name: 'password',
          type: 'password',
          placeholder: 'Пароль',
          component: 'InputPasswordComponent'
        },
        {
          name: 'password_confirmation',
          type: 'password',
          placeholder: 'Подтверждение пароля',
          component: 'InputPasswordComponent'
        },
        {
          name: 'agree',
          type: 'checkbox',
          placeholder: 'Соглашаюсь на обработку персональных данных',
          component: 'InputCheckboxComponent'
        }
      ],
      form: {
        name: null,
        email: null,
        password: null,
        password_confirmation: null,
        agree: false,
      },
      errorFields: [
        'token',
      ],
      errors: {},
    }
  },
  methods: {
    setForm(form) {
      this.form = form;
    },
    register() {
      this.errors = {};
      if (this.form.agree === false) {
        this.errors.agree = 'Это обязательное поле.';
        return;
      }
      axios.get('/sanctum/csrf-cookie')
      .then( resCsrf => {
        console.log(resCsrf);
        this.sendRegister();
      })
      .catch(errCsrf => {
        console.log(errCsrf.response);
        this.errors.token = 'Ошибка получения токена.';
      });
    },
    sendRegister() {
      axios.post('/api/auth/register', this.form)
      .then( res => {
        console.log(res);
        App.methods.setToken(res.data.token);
        router.push({'name': 'auth.verification.notice'});
      })
      .catch(err => {
        console.log(err.response);
        this.errors = err.response.data.errors;
      });
    }
  }
}
</script>

<style scoped>

</style>
