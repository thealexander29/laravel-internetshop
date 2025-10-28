<template>
  <div class="single-sidebar-box mt-30 wow fadeInUp animated pb-0 border-bottom-0 ">
    <div class="slider-box">
      <button class="filterbtn"
              type="submit"
              @click.prevent="submitFilter"
      >Фильтровать</button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductFilterSubmitComponent',
  methods: {
    submitFilter() {
      this.$emit('submit-filter');
    }
  }
}
</script>

<style scoped>

</style>
