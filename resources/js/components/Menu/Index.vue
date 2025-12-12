<template>
  <ul :class="ulClassName ?? ''">
    <template v-for="menu in menus">
      <li :class="liClassName ?? ''">
        <MenuUrlComponent :menu="menu" :isChild="false">
          <span>{{ menu.title }}</span>
          <template v-if="menu.children && menu.children.length > 0">
            <span class="menuarrow">
              <i class="flaticon-next-1"></i>
            </span>
          </template>
        </MenuUrlComponent>
        <template v-if="menu.children && menu.children.length > 0">
          <ul :class="ulChildClassName ?? ''">
            <template v-for="child in menu.children">
              <li :class="liChildClassName ?? ''">
                <MenuUrlComponent :menu="child" :isChild="true">{{ child.title }}</MenuUrlComponent>
              </li>
            </template>
          </ul>
        </template>
      </li>
    </template>
  </ul>
</template>

<script>
import MenuUrlComponent from "@/components/Menu/Url.vue";

export default {
  name: 'MenuIndexComponent',
  components: {
    MenuUrlComponent
  },
  props: [
    'menus',
    'ulClassName',
    'liClassName',
    'ulChildClassName',
    'liChildClassName'
  ]
}
</script>

<style scoped>

</style>
