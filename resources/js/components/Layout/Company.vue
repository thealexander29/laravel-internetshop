<template>
  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated">
    <div class="footer-default__single-box">
      <div class="company-info">
        <div class="footer-logo">
          <LayoutLogoComponent :fileName="'logo-black'"></LayoutLogoComponent>
        </div>
        <LayoutAddressComponent></LayoutAddressComponent>
      </div>
    </div>
  </div>
</template>

<script>
import LayoutAddressComponent from "@/components/Layout/Address.vue";
import LayoutLogoComponent from "@/components/Layout/Logo.vue";

export default {
  name: 'LayoutCompanyComponent',
  components: {
    LayoutAddressComponent,
    LayoutLogoComponent
  }
}
</script>

<style scoped>

</style>
