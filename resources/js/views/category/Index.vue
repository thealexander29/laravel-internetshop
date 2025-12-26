<template>
  <main class="overflow-hidden ">
    <LayoutBreadcrumbPageComponent :title="title"></LayoutBreadcrumbPageComponent>
    <template v-if="categoriesLoaded">
      <!--Start Product Categories One-->
      <CategoryIndexComponent :categories="categories"></CategoryIndexComponent>
      <!--End Product Categories One-->
      <!--Start product-grid-->
      <ProductIndexComponent :categoryId="null"></ProductIndexComponent>
      <!--End product-grid-->
    </template>
  </main>
</template>

<script>
import LayoutBreadcrumbPageComponent from "@/components/Layout/Breadcrumb/Page.vue";
import CategoryIndexComponent from "@/components/Category/Index.vue";
import ProductIndexComponent from "@/components/Product/Index.vue";

export default {
  name: 'ProductIndex',
  components: {
    LayoutBreadcrumbPageComponent,
    CategoryIndexComponent,
    ProductIndexComponent
  },
  mounted() {
    this.getCategories();
  },
  data() {
    return {
      categoriesLoaded: false,
      categories: [],
      title: this.$route.query.keyword ? 'Результаты поиска' : 'Каталог',
    }
  },
  methods: {
    getCategories() {
      axios.get('/api/categories')
      .then(res => {
        console.log(res);
        this.categories = res.data.data ?? [];
        if (this.categoriesLoaded === false) {
          this.categoriesLoaded = true;
        }
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    }
  }
}
</script>

<style scoped>

</style>
