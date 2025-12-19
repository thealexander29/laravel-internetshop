<template>
  <form class="common-form">
    <div class="form-group">
      <input v-model="name" type="text" class="form-control" placeholder="Имя">
      <span v-if="errors.name" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.name">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group">
      <input v-model="email" type="email" class="form-control" placeholder="Email">
      <span v-if="errors.email" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.email">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group">
      <input v-model="password" type="password" id="password-field" class="form-control" placeholder="Пароль">
      <span v-if="errors.password" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.password">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group">
      <input v-model="passwordConfirmation"
             type="password"
             id="password-confirmation-field"
             class="form-control"
             placeholder="Подтверждение пароля"
      >
    </div>
    <div class="checkk ">
      <div class="form-check p-0 m-0">
        <input v-model="agree" type="checkbox" id="remember" required>
        <label class="p-0" for="remember">Соглашаюсь на обработку персональных данных</label>
        <span v-if="errors.agree" class="invalid-feedback" role="alert" style="display: block;">
          <strong>{{ errors.agree }}</strong>
        </span>
      </div>
    </div>
    <span v-if="errors.token" class="invalid-feedback" role="alert" style="display: block;">
      <strong>{{ errors.token }}</strong>
    </span>
    <button @click.prevent="register" type="submit" class="btn--primary style2">Зарегистрироваться</button>
  </form>
</template>

<script>
import router from "@/router";
import App from "@/App.vue";

export default {
  'name': 'AuthRegisterComponent',
  components: {
    App,
  },
  data() {
    return {
      name: null,
      email: null,
      password: null,
      passwordConfirmation: null,
      agree: false,
      errors: {},
    }
  },
  methods: {
    register() {
      this.errors = {};
      if (this.agree === false) {
        this.errors.agree = 'Это обязательное поле.';
        return;
      }
      axios.get('/sanctum/csrf-cookie')
      .then( resCsrf => {
        console.log(resCsrf);
        axios.post('/api/register', {
          'name': this.name,
          'email': this.email,
          'password': this.password,
          'password_confirmation': this.passwordConfirmation
        })
        .then( res => {
          console.log(res);
          App.methods.setToken(res.data.token);
          router.push({'name': 'personal.index'});
        })
        .catch(err => {
          console.log(err.response);
          this.errors = err.response.data.errors;
        });
      })
      .catch(errCsrf => {
        console.log(errCsrf.response);
        this.errors.token = 'Ошибка получения токена.';
      });
    }
  }
}
</script>

<style scoped>

</style>
