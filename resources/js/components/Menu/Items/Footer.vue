<template>
  <div :class="`${xlClassName} col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated`">
    <div class="footer-default__single-box">
      <div class="footer-title">
        <h4>{{ title }}</h4>
      </div>
      <MenuIndexComponent :menus="menus"
                          :ulClassName="'footer-links'"
                          :parentClassName="'mb-2'"
      ></MenuIndexComponent>
    </div>
  </div>
</template>

<script>
import MenuIndexComponent from "@/components/Menu/Index.vue";

export default {
  name: 'MenuItemsFooterComponent',
  components: {
    MenuIndexComponent
  },
  props: [
    'menus',
    'xlClassName',
    'title'
  ]
}
</script>

<style scoped>

</style>
