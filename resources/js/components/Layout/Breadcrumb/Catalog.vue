<template>
  <!--Start Breadcrumb Style2-->
  <LayoutBreadcrumbShowComponent :title="title"
                                 :backgroundImage="backgroundImage"
  >
    <ul>
      <template v-for="link in links">
        <LayoutBreadcrumbParentComponent :routerLinkTo="link.key"
                                         :title="link.title"
                                         :isFirstLevel="link.is_first_level"
        ></LayoutBreadcrumbParentComponent>
      </template>
      <template v-if="category.parent && category.parent.parent">
        <LayoutBreadcrumbCategoryComponent :category="category.parent.parent"></LayoutBreadcrumbCategoryComponent>
      </template>
      <template v-if="category.parent">
        <LayoutBreadcrumbCategoryComponent :category="category.parent"></LayoutBreadcrumbCategoryComponent>
      </template>
      <LayoutBreadcrumbItemComponent :title="title"></LayoutBreadcrumbItemComponent>
    </ul>
  </LayoutBreadcrumbShowComponent>
  <!--End Breadcrumb Style2-->
</template>

<script>
import LayoutBreadcrumbCategoryComponent from "@/components/Layout/Breadcrumb/Category.vue";
import LayoutBreadcrumbItemComponent from "@/components/Layout/Breadcrumb/Item.vue";
import LayoutBreadcrumbParentComponent from "@/components/Layout/Breadcrumb/Parent.vue";
import LayoutBreadcrumbShowComponent from "@/components/Layout/Breadcrumb/Show.vue";

export default {
  name: 'LayoutBreadcrumbCatalogComponent',
  components: {
    LayoutBreadcrumbCategoryComponent,
    LayoutBreadcrumbItemComponent,
    LayoutBreadcrumbParentComponent,
    LayoutBreadcrumbShowComponent
  },
  props: [
    'category',
    'title',
    'backgroundImage'
  ],
  data() {
    return {
      links: [
        {
          'title': 'Главная',
          'key': 'main.index',
          'is_first_level': true
        },
        {
          'title': 'Каталог',
          'key': 'category.index',
          'is_first_level': false
        }
      ],
    }
  }
}
</script>

<style scoped>

</style>
