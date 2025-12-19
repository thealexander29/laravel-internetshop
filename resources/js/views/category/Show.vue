<template>
  <main class="overflow-hidden ">
    <!--Start Breadcrumb Style2-->
    <div class="breadcrumb-area"
         :style="`background-image: url(${backgroundImage});`"
    >
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="breadcrumb-content pb-60 text-center wow fadeInUp animated">
              <h2>{{ title }}</h2>
              <div class="breadcrumb-menu">
                <ul>
                  <li>
                    <router-link :to="{name: 'main.index'}">Главная</router-link>
                  </li>
                  <li>
                    <i class="flaticon-next"></i>
                  </li>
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
      <ProductIndexComponent :categoryId="category.id"></ProductIndexComponent>
      <!--End product-grid-->
    </template>
  </main>
</template>

<script>
import CategoryIndexComponent from "@/components/Category/Index.vue";
import ProductIndexComponent from "@/components/Product/Index.vue";

export default {
  name: 'CategoryShow',
  components: {
    CategoryIndexComponent,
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
