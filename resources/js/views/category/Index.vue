<template>
  <main class="overflow-hidden ">
    <LayoutBreadcrumbComponent :title="title"></LayoutBreadcrumbComponent>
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
import LayoutBreadcrumbComponent from "@/components/Layout/Breadcrumb.vue";
import CategoryIndexComponent from "@/components/Category/Index.vue";
import ProductIndexComponent from "@/components/Product/Index.vue";

export default {
  name: 'ProductIndex',
  components: {
    LayoutBreadcrumbComponent,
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
