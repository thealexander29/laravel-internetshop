<template>
  <main class="overflow-hidden ">
    <LayoutBreadcrumbPageComponent></LayoutBreadcrumbPageComponent>
    <!--Start Login Page-->
    <section class="login-page pt-120 pb-120">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-xl-6 col-lg-8 col-md-9 wow fadeInUp animated">
            <div class="login-register-form"
                 :style="`background-image: url('${imageSrc}');`"
            >
              <div class="top-title text-center ">
                <h2>Регистрация</h2>
                <p>Есть аккаунт? <router-link :to="{name: 'auth.login'}">Авторизоваться</router-link></p>
              </div>
              <AuthRegisterComponent></AuthRegisterComponent>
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
import AuthRegisterComponent from "@/components/Auth/Register.vue";
import LayoutBreadcrumbPageComponent from "@/components/Layout/Breadcrumb/Page.vue";

export default {
  name: 'AuthRegisterView',
  components: {
    AuthRegisterComponent,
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
