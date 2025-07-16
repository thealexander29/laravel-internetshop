<template>
  <main class="overflow-hidden ">
    <!--Start Breadcrumb Style2-->
    <section class="breadcrumb-area" style="background-image: url(http://laravel-internetshop/assets/images/inner-pages/breadcum-bg.png);">
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="breadcrumb-content text-center wow fadeInUp animated">
              <h2>Register</h2>
              <div class="breadcrumb-menu">
                <ul>
                  <li><a href="index.html"><i class="flaticon-home pe-2"></i>Home</a></li>
                  <li> <i class="flaticon-next"></i> </li>
                  <li class="active">Register</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Breadcrumb Style2-->
    <!--Start Login Page-->
    <section class="login-page pt-120 pb-120">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-xl-6 col-lg-8 col-md-9 wow fadeInUp animated">
            <div class="login-register-form"
                 style="background-image: url('http://laravel-internetshop/assets/images/inner-pages/login-bg.png');">
              <div class="top-title text-center ">
                <h2>Регистрация</h2>
                <p>Есть аккаунт? <router-link :to="{name: 'auth.login'}">Авторизоваться</router-link></p>
              </div>
              <form class="common-form">
                <div class="form-group">
                  <input v-model="name" type="text" class="form-control" placeholder="Имя">
                </div>
                <div class="form-group">
                  <input v-model="email" type="email" class="form-control" placeholder="Email">
                </div>
                <div class="form-group eye">
                  <div class="icon icon-1"> <i class="flaticon-hidden"></i></div>
                  <input v-model="password" type="password" id="password-field" class="form-control" placeholder="Пароль">
                  <div class="icon icon-2 "><i class="flaticon-visibility"></i></div>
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
                  </div>
                </div>
                <button @click.prevent="register" type="submit" class="btn--primary style2">Зарегистрироваться</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Login Page-->
  </main>
</template>

<script>
import router from "@/router";
export default {
  name: 'Register',
  mounted() {
    $(document).trigger('changed');
  },
  data() {
    return {
      name: null,
      email: null,
      password: null,
      password_confirmation: null,
      agree: false,
    }
  },
  methods: {
    register() {
      if (this.agree === false) {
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
          router.push({'name': 'personal.index'});
        })
      })
    }
  }
}
</script>

<style scoped>

</style>
