<template>
  <form class="common-form">
    <div class="form-group">
      <input v-model="email" type="email" class="form-control" placeholder="Email">
      <span v-if="errors.email" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.email">{{ error }}</strong>
      </span>
    </div>
    <div class="form-group eye">
      <div class="icon icon-1"> <i class="flaticon-hidden"></i></div>
      <input v-model="password" type="password" id="password-field" class="form-control" placeholder="Пароль">
      <div class="icon icon-2 "><i class="flaticon-visibility"></i> </div>
      <span v-if="errors.password" class="invalid-feedback" role="alert" style="display: block;">
        <strong v-for="error in errors.password">{{ error }}</strong>
      </span>
    </div>
    <span v-if="errors.token" class="invalid-feedback" role="alert" style="display: block;">
      <strong>{{ errors.token }}</strong>
    </span>
    <button @click.prevent="login" type="submit" class="btn--primary style2">Войти</button>
  </form>
</template>

<script>
import router from "@/router";
import App from "@/App.vue";

export default {
  'name': 'AuthLoginComponent',
  components: {
    App,
  },
  data() {
    return {
      email: null,
      password: null,
      errors: {},
    }
  },
  methods: {
    login() {
      this.errors = {};
      axios.get('/sanctum/csrf-cookie')
      .then( resCsrf => {
        console.log(resCsrf);
        axios.post('/api/login', {'email': this.email, 'password': this.password})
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
