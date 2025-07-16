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
              <LoginComponent></LoginComponent>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Login Page-->
  </main>
</template>

<script>
import LoginComponent from "@/components/Login.vue";

export default {
  name: 'LoginView',
  components: {LoginComponent},
  mounted() {
    $(document).trigger('changed');
  }
}
</script>

<style scoped>

</style>
