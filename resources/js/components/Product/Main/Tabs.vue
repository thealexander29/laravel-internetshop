<template>
  <section class="categories-tab pt-60 pb-60 wow fadeInUp" v-if="tabsLoaded">
    <div class="container">
      <ProductTabPillsComponent :tabs="tabs"
                                :type="type"
      ></ProductTabPillsComponent>
      <ProductTabIndexComponent :tabs="tabs"
                                :type="type"
                                @change-product="(sku) => $emit('change-product', sku)"
      ></ProductTabIndexComponent>
    </div>
  </section>
</template>

<script>
import ProductTabIndexComponent from "@/components/Product/Tab/Index.vue";
import ProductTabPillsComponent from "@/components/Product/Tab/Pills.vue";

export default {
  name: 'ProductMainTabsComponent',
  components: {
    ProductTabIndexComponent,
    ProductTabPillsComponent
  },
  props: [
    'type'
  ],
  mounted() {
    this.getProductTabs();
  },
  data() {
    return {
      tabsLoaded: false,
      productTabs: {
        'sale': null,
        'new': null,
        'hit': null,
      },
      tabs: null,
    }
  },
  methods: {
    getProductTabs() {
      axios.post('/api/products/tabs', {
        'tabs': Object.keys(this.productTabs)
      })
      .then(res => {
        console.log(res);
        const productTabs = res.data ?? [];
        for (const tabName in productTabs) {
          this.productTabs[tabName] = productTabs[tabName];
        }
      })
      .finally(v => {
        this.fillTabs();
        if (this.tabsLoaded === false) {
          this.tabsLoaded = true;
        }
        $(document).trigger('changed');
      })
    },
    fillTabs() {
      this.tabs = [
        {
          'title': 'Со скидкой',
          'key': 'sale',
          'is_active': true,
          'component': 'ProductItemsCarouselComponent',
          'values': this.productTabs.sale
        },
        {
          'title': 'Новинки',
          'key': 'new',
          'is_active': false,
          'component': 'ProductItemsCarouselComponent',
          'values': this.productTabs.new
        },
        {
          'title': 'Хиты',
          'key': 'hit',
          'is_active': false,
          'component': 'ProductItemsCarouselComponent',
          'values': this.productTabs.hit
        },
      ];
    }
  }
}
</script>

<style scoped>

</style>
