<template>
  <section class="categories-tab pt-60 pb-60 wow fadeInUp" v-if="tabsLoaded">
    <div class="container">
      <ProductTabPillsComponent :tabs="tabs"
                                :type="type"
      ></ProductTabPillsComponent>
      <ProductTabIndexComponent :tabs="tabs"
                                :type="type"
                                @change-product="(sku) => getProduct(sku)"
      ></ProductTabIndexComponent>
    </div>
  </section>
  <ProductPopupComponent :product="popupProduct"
                         @change-popup-product="(sku) => getProduct(sku)"
  ></ProductPopupComponent>
</template>

<script>
import ProductPopupComponent from "@/components/Product/Popup.vue";
import ProductTabIndexComponent from "@/components/Product/Tab/Index.vue";
import ProductTabPillsComponent from "@/components/Product/Tab/Pills.vue";

export default {
  name: 'ProductItemsIndexComponent',
  components: {
    ProductPopupComponent,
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
      tabsLoaded: false,
      productsByTabs: {
        'sale': null,
        'new': null,
        'hit': null,
      },
      tabs: null,
      popupProduct: null,
    }
  },
  methods: {
    getProducts() {
      for (const tabName in this.productsByTabs) {
        this.getProductsByTabName(tabName);
      }
    },
    getProductsByTabName(tabName) {
      let data = {};
      data[tabName] = 1;
      axios.post('/api/products', data)
      .then(res => {
        console.log(res);
        this.productsByTabs[tabName] = res.data.data ?? [];
      })
      .finally(v => {
        let needLoadTabs = true;
        for (const tabName in this.productsByTabs) {
          if (this.productsByTabs[tabName] === null) {
            needLoadTabs = false;
          }
        }
        if (needLoadTabs) {
          this.loadTabs();
        }
        $(document).trigger('changed');
      })
    },
    loadTabs() {
      this.fillTabs();
      if (this.tabsLoaded === false) {
        this.tabsLoaded = true;
      }
    },
    fillTabs() {
      this.tabs = [
        {
          'title': 'Со скидкой',
          'key': 'sale',
          'is_active': true,
          'component': 'ProductItemsCarouselComponent',
          'values': this.productsByTabs.sale
        },
        {
          'title': 'Новинки',
          'key': 'new',
          'is_active': false,
          'component': 'ProductItemsCarouselComponent',
          'values': this.productsByTabs.new
        },
        {
          'title': 'Хиты',
          'key': 'hit',
          'is_active': false,
          'component': 'ProductItemsCarouselComponent',
          'values': this.productsByTabs.hit
        },
      ];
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
