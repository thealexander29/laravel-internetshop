<template>
  <div class="mega-menu-default mega-menu d-lg-block d-none">
    <div :class="`container ${positionClassName ?? ''}`">
      <div class="row">
        <nav>
          <MenuIndexComponent :menus="menus"
                              :ulClassName="'page-dropdown-menu d-flex align-items-center justify-content-center'"
                              :liClassName="'dropdown-list'"
                              :ulChildClassName="'dropdown'"
          ></MenuIndexComponent>
        </nav>
      </div>
    </div>
  </div>
</template>

<script>
import MenuIndexComponent from "@/components/Menu/Index.vue";

export default {
  name: 'MenuItemsMegaComponent',
  components: {
    MenuIndexComponent
  },
  props: [
    'menus',
    'positionClassName'
  ]
}
</script>

<style scoped>

</style>
