<template>
  <div class="row">
    <div class="col-xl-6 col-lg-7 wow fadeInUp animated">
      <div class="cart-total-box">
        <div class="inner-title">
          <h3>{{ title }}</h3>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CartTitleComponent',
  props: [
    'title'
  ]
}
</script>

<style scoped>

</style>
