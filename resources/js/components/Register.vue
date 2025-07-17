<template>
  <form class="common-form">
    <div class="form-group">
      <input v-model="name" type="text" class="form-control" placeholder="Имя">
      <span v-if="errors.name" class="invalid-feedback" role="alert" style="display: block;">
        <strong>{{ errors.name[0] }}</strong>
      </span>
    </div>
    <div class="form-group">
      <input v-model="email" type="email" class="form-control" placeholder="Email">
      <span v-if="errors.email" class="invalid-feedback" role="alert" style="display: block;">
        <strong>{{ errors.email[0] }}</strong>
      </span>
    </div>
    <div class="form-group eye">
      <div class="icon icon-1"> <i class="flaticon-hidden"></i></div>
      <input v-model="password" type="password" id="password-field" class="form-control" placeholder="Пароль">
      <div class="icon icon-2 "><i class="flaticon-visibility"></i></div>
      <span v-if="errors.password" class="invalid-feedback" role="alert" style="display: block;">
        <strong>{{ errors.password[0] }}</strong>
      </span>
    </div>
    <div class="form-group eye">
      <div class="icon icon-1"> <i class="flaticon-hidden"></i></div>
      <input v-model="password_confirmation"
             type="password"
             id="password-confirmation-field"
             class="form-control"
             placeholder="Подтверждение пароля"
      >
      <div class="icon icon-2 "><i class="flaticon-visibility"></i></div>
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
export default {
  'name': 'RegisterComponent',
  data() {
    return {
      name: null,
      email: null,
      password: null,
      password_confirmation: null,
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
          'password_confirmation': this.password_confirmation
        })
        .then( res => {
          console.log(res);
          localStorage.setItem('access_token', res.data.token);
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
