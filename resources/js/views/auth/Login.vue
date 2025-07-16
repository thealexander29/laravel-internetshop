<template>
  <main class="overflow-hidden ">
    <!--Start Breadcrumb Style2-->
    <section class="breadcrumb-area" style="background-image: url(http://laravel-internetshop/assets/images/inner-pages/breadcum-bg.png);">
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="breadcrumb-content text-center wow fadeInUp animated">
              <h2>Login</h2>
              <div class="breadcrumb-menu">
                <ul>
                  <li><a href="index.html"><i class="flaticon-home pe-2"></i>Home</a></li>
                  <li> <i class="flaticon-next"></i> </li>
                  <li class="active">Login</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Breadcrumb Style2-->
    <!--Start Login Page-->
    <section class="login-page pt-120 pb-120 wow fadeInUp animated">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-xl-6 col-lg-8 col-md-9">
            <div class="login-register-form"
                 style="background-image: url('http://laravel-internetshop/assets/images/inner-pages/login-bg.png');">
              <div class="top-title text-center ">
                <h2>Авторизация</h2>
                <p>Нет аккаунта? <router-link :to="{name: 'auth.register'}">Зарегистрироваться</router-link></p>
              </div>
              <form class="common-form">
                <div class="form-group">
                  <input v-model="email" type="email" class="form-control" placeholder="Email">
                </div>
                <div class="form-group eye">
                  <div class="icon icon-1"> <i class="flaticon-hidden"></i></div>
                  <input v-model="password" type="password" id="password-field" class="form-control" placeholder="Пароль">
                  <div class="icon icon-2 "><i class="flaticon-visibility"></i> </div>
                </div>
                <button @click.prevent="login" type="submit" class="btn--primary style2">Войти</button>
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
  name: 'Login',
  mounted() {
    $(document).trigger('changed');
  },
  data() {
    return {
      email: null,
      password: null,
    }
  },
  methods: {
    login() {
      axios.get('/sanctum/csrf-cookie')
      .then( resCsrf => {
        console.log(resCsrf);
        axios.post('/api/login', {'email': this.email, 'password': this.password})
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
