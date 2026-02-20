<template>
  <main class="overflow-hidden ">
    <LayoutBreadcrumbPageComponent></LayoutBreadcrumbPageComponent>
    <!--Start Login Page-->
    <section class="login-page pt-120 pb-120 wow fadeInUp animated">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-xl-6 col-lg-8 col-md-9">
            <div class="login-register-form"
                 :style="`background-image: url('${imageSrc}');`"
            >
              <div class="top-title text-center ">
                <h2>Авторизация</h2>
                <p>Нет аккаунта? <router-link :to="{name: 'auth.register'}">Зарегистрироваться</router-link></p>
              </div>
              <AuthLoginComponent></AuthLoginComponent>
              <AuthPasswordForgotComponent></AuthPasswordForgotComponent>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Login Page-->
  </main>
</template>

<script>
import Image from "@/../img/login-bg.png";
import AuthLoginComponent from "@/components/Auth/Login.vue";
import AuthPasswordForgotComponent from "@/components/Auth/Password/Forgot.vue";
import LayoutBreadcrumbPageComponent from "@/components/Layout/Breadcrumb/Page.vue";

export default {
  name: 'AuthLoginView',
  components: {
    AuthLoginComponent,
    AuthPasswordForgotComponent,
    LayoutBreadcrumbPageComponent
  },
  data() {
    return {
      imageSrc: Image,
    }
  },
  mounted() {
    $(document).trigger('changed');
  }
}
</script>

<style scoped>

</style>
