<template>
  <FormIndexComponent :submitText="'Войти'"
                      :parameters="parameters"
                      :form="form"
                      :errorFields="errorFields"
                      :errors="errors"
                      @change-form="(newForm) => setForm(newForm)"
                      @submit-form="login"
  ></FormIndexComponent>
</template>

<script>
import App from "@/App.vue";
import FormIndexComponent from "@/components/Form/Index.vue";
import router from "@/router";

export default {
  name: 'AuthLoginComponent',
  components: {
    App,
    FormIndexComponent
  },
  data() {
    return {
      parameters: [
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
        }
      ],
      form: {
        email: null,
        password: null,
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
    login() {
      this.errors = {};
      axios.get('/sanctum/csrf-cookie')
      .then( resCsrf => {
        console.log(resCsrf);
        this.sendLogin();
      })
      .catch(errCsrf => {
        console.log(errCsrf.response);
        this.errors.token = 'Ошибка получения токена.';
      });
    },
    sendLogin() {
      axios.post('/api/auth/login', this.form)
      .then( res => {
        console.log(res);
        App.methods.setToken(res.data.token);
        router.push({'name': 'personal.index'});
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
