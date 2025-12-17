<template>
  <main class="overflow-hidden ">
    <!--Start Breadcrumb Style2-->
    <div class="breadcrumb-area" style="background-image: url(http://laravel-internetshop/assets/images/inner-pages/breadcum-bg.png);">
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="breadcrumb-content pb-60 text-center wow fadeInUp animated">
              <h2>{{ title }}</h2>
              <div class="breadcrumb-menu">
                <ul>
                  <li><a href="index.html"><i class="flaticon-home pe-2"></i>Home</a></li>
                  <li> <i class="flaticon-next"></i> </li>
                  <li class="active">{{ title }}</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--End Breadcrumb Style2-->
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
import CategoryIndexComponent from "@/components/Category/Index.vue";
import ProductIndexComponent from "@/components/Product/Index.vue";

export default {
  name: 'ProductIndex',
  components: {
    CategoryIndexComponent,
    ProductIndexComponent
  },
  mounted() {
    $(document).trigger('changed');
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
