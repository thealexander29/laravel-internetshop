<template>
  <section class="error-page">
    <div class="container">
      <div class="row align-items-center justify-content-center">
        <div class="col-xl-12">
          <div class="error-page__inner text-center pt-120 pb-120">
            <div class="thumb wow fadeInUp animated">
              <img :src="imageSrc" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import Image from "@/../img/error-404.webp";

export default {
  name: 'Error404',
  data() {
    return {
      imageSrc: Image,
    }
  }
}
</script>

<style scoped>

</style>
