<template>
  <div class="search-box-holder">
    <form>
      <div class="form-group search-box menu">
        <input type="text"
               class="form-control"
               placeholder="Поиск"
               v-model="keyword"
               @change.prevent="search"
        >
        <span class="search-icon">
          <i class="flaticon-magnifying-glass"></i>
        </span>
      </div>
      <template v-if="showProducts">
        <div :class="`search-items search-items-${type}`">
          <template v-for="product in products">
            <div class="m-3">
              <ProductTitleComponent :product="product"
                                     @hide-products="hideProducts()"
              ></ProductTitleComponent>
              <router-link :to="{name: 'product.show', params: {sku: product.sku}}"
                           @click="hideProducts"
              >
                <img :src="product.image_url"
                     :alt="product.title"
                     width="50px"
                     height="50px"
                >
                <span class="m-2">{{ product.title }}</span>
              </router-link>
            </div>
          </template>
          <template v-if="products && products.length > 0">
            <div class="m-3">
              <router-link :to="{name: 'category.index', query: {'keyword': keyword}}"
                           @click="hideProducts"
              >
                <span class="m-2">Посмотреть все результаты</span>
              </router-link>
            </div>
          </template>
          <template v-else-if="productsLoaded">
            <div class="m-3">
              <span class="m-2">Результаты не найдены</span>
            </div>
          </template>
          <template v-else>
            <div class="m-3">
              <span class="m-2">Загрузка...</span>
            </div>
          </template>
        </div>
      </template>
    </form>
  </div>
</template>

<script>
import ProductTitleComponent from "@/components/Product/Title.vue";

export default {
  name: 'ProductSearchComponent',
  components: {
    ProductTitleComponent,
  },
  props: [
    'type'
  ],
  data() {
    return {
      showProducts: false,
      productsLoaded: false,
      products: null,
      keyword: this.$route.query.keyword ?? '',
    }
  },
  methods: {
    search() {
      if (this.keyword.length < 3) {
        this.hideProducts();
        return;
      }
      this.getProducts();
    },
    getProducts() {
      this.showProducts = true;
      this.productsLoaded = false;
      this.products = null;
      axios.post('/api/products', {
        'keyword': this.keyword,
        'page_size': 5,
      })
      .then( res => {
        console.log(res);
        this.products = res.data.data ?? [];
      })
      .finally(v => {
        if (this.productsLoaded === false) {
          this.productsLoaded = true;
        }
        $(document).trigger('changed');
      })
    },
    hideProducts() {
      this.showProducts = false;
      this.productsLoaded = false;
      this.products = null;
    }
  }
}
</script>

<style scoped>
.search-items {
  background-color: var(--thm-white);
  z-index: 1000;
  border-color: var(--thm-black);
  border-width: 2px;
  border-radius: 5px;
}
.search-items-mobile {
  position: relative;
}
.search-items-desktop {
  position: absolute;
}
.search-items a {
  font-size: 16px;
  color: var(--thm-black);
  border-color: var(--thm-black);
  border-width: 2px;
}
</style>
