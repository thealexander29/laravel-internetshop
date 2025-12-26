<template>
  <main class="overflow-hidden ">
    <template v-if="categoriesLoaded">
      <LayoutBreadcrumbCatalogComponent :category="category"
                                        :title="title"
                                        :backgroundImage="backgroundImage"
      ></LayoutBreadcrumbCatalogComponent>
      <!--Start Product Categories One-->
      <CategoryIndexComponent :categories="categories"></CategoryIndexComponent>
      <!--End Product Categories One-->
      <!--Start product-grid-->
      <ProductIndexComponent :categoryId="category.id"></ProductIndexComponent>
      <!--End product-grid-->
    </template>
  </main>
</template>

<script>
import CategoryIndexComponent from "@/components/Category/Index.vue";
import LayoutBreadcrumbCatalogComponent from "@/components/Layout/Breadcrumb/Catalog.vue";
import ProductIndexComponent from "@/components/Product/Index.vue";

export default {
  name: 'CategoryShow',
  components: {
    CategoryIndexComponent,
    LayoutBreadcrumbCatalogComponent,
    ProductIndexComponent
  },
  mounted() {
    $(document).trigger('changed');
    this.getCategory();
  },
  data() {
    return {
      categoriesLoaded: false,
      categories: [],
      category: null,
      backgroundImage: '',
      title: ''
    }
  },
  methods: {
    getCategory() {
      axios.get(`/api/categories/${this.$route.params.code}`)
      .then(res => {
        console.log(res);
        this.category = res.data.data ?? null;
        this.title = this.category.title ?? '';
        this.backgroundImage = this.category.background_image_url ?? '';
        this.categories = this.category.children ?? [];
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
