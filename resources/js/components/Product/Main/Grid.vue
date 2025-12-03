<template>
  <section class="products-grid pt-60 pb-120">
    <template v-if="productsLoaded">
      <div class="container">
        <div class="row">
          <div class="col-12 wow fadeInUp">
            <div class="section-head text-center">
              <h2>Наши продукты</h2>
            </div>
          </div>
        </div>
        <div class="row margin-bottom-50">
          <template v-for="product in products">
            <div class="col-lg-3 col-md-4 col-sm-6 col-6 wow fadeInUp">
              <ProductItemGridMainComponent :product="product"
                                            :type="type"
                                            @change-product="(sku) => $emit('change-product', sku)"
              ></ProductItemGridMainComponent>
            </div>
          </template>
        </div>
      </div>
    </template>
  </section>
</template>

<script>
import ProductItemGridMainComponent from "@/components/Product/Item/GridMain.vue";
import ProductTabIndexComponent from "@/components/Product/Tab/Index.vue";
import ProductTabPillsComponent from "@/components/Product/Tab/Pills.vue";

export default {
  name: 'ProductMainGridComponent',
  components: {
    ProductItemGridMainComponent,
    ProductTabIndexComponent,
    ProductTabPillsComponent
  },
  props: [
    'type'
  ],
  mounted() {
    this.getProducts();
  },
  data() {
    return {
      productsLoaded: false,
      products: null,
      popupProduct: null,
    }
  },
  methods: {
    getProducts() {
      axios.post('/api/products', {
        'available': 1,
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
    getProduct(sku) {
      this.popupProduct = null;
      axios.get(`/api/products/${sku}`)
      .then( res => {
        console.log(res);
        this.popupProduct = res.data.data ?? [];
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
