<template>
  <div class="shop-grid-sidebar">
    <button class="remove-sidebar d-lg-none d-block">
      <i class="flaticon-cross"> </i>
    </button>
    <div class="sidebar-holder">
      <ProductFilterElementComponent :entityTitle="'Категория'"
                                     :entityName="'category'"
                                     :entityFilterList="filterList.categories"
                                     :entityFilter="filter.categories"
                                     @change-element="(newFilter) => setFilterCategories(newFilter)"
      ></ProductFilterElementComponent>
      <ProductFilterColorComponent :filterList="filterList"
                                   :filter="filter"
                                   @toggle-color="(newFilter) => setFilter(newFilter)"
      ></ProductFilterColorComponent>
      <ProductFilterTagComponent :filterList="filterList"
                                 :filter="filter"
                                 @toggle-tag="(newFilter) => setFilter(newFilter)"
      ></ProductFilterTagComponent>
      <ProductFilterPriceComponent v-if="filterList.price && filterList.price.min < filterList.price.max"
      ></ProductFilterPriceComponent>
      <ProductFilterBooleanParametersComponent :parametersList="booleanParameters"
                                               :filter="filter"
                                               @change-boolean-parameters="(newFilter) => setFilter(newFilter)"
      ></ProductFilterBooleanParametersComponent>
      <ProductFilterSubmitComponent @submit-filter="applyFilter"></ProductFilterSubmitComponent>
    </div>
  </div>
</template>

<script>
import ProductFilterBooleanParametersComponent from "@/components/Product/Filter/BooleanParameters.vue";
import ProductFilterColorComponent from "@/components/Product/Filter/Color.vue";
import ProductFilterElementComponent from "@/components/Product/Filter/Element.vue";
import ProductFilterPriceComponent from "@/components/Product/Filter/Price.vue";
import ProductFilterSubmitComponent from "@/components/Product/Filter/Submit.vue";
import ProductFilterTagComponent from "@/components/Product/Filter/Tag.vue";

export default {
  name: 'ProductFilterIndexComponent',
  components: {
    ProductFilterBooleanParametersComponent,
    ProductFilterColorComponent,
    ProductFilterElementComponent,
    ProductFilterPriceComponent,
    ProductFilterSubmitComponent,
    ProductFilterTagComponent
  },
  props: [
    'categoryId'
  ],
  data() {
    return {
      filterList: [],
      filter: {
        'keyword': this.$route.query.keyword ?? null,
        'categories': [],
        'colors': [],
        'prices': [],
        'tags': [],
        'new': false,
        'hit': false,
        'sale': false,
        'available': false,
      },
      booleanParameters: {
        'new': 'Новинка',
        'hit': 'Хит',
        'sale': 'Со скидкой',
        'available': 'В наличии',
      },
    }
  },
  mounted() {
    this.getFilterList();
  },
  methods: {
    getFilterList() {
      axios.post('/api/products/filters', {
        'category_id': this.categoryId ?? null
      })
    .then( res => {
        console.log(res);
        this.filterList = res.data ?? [];
      })
      .finally(v => {
        $(document).trigger('changed');
        if (this.filterList.price) {
          ProductFilterPriceComponent.methods.getFilterPrice(this.filterList.price.min, this.filterList.price.max);
        }
      })
    },
    setFilter(filter) {
      this.filter = filter;
    },
    setFilterCategories(filterCategories) {
      this.filter.categories = filterCategories;
    },
    setFilterPrices() {
      const priceRange = $("#priceRange").val();
      this.filter.prices = priceRange ? priceRange.replace(/[\s+]|[$]/g, '').split('-') : [];
    },
    applyFilter() {
      this.setFilterPrices();
      this.$emit('apply-filter', this.filter);
    }
  }
}
</script>

<style scoped>

</style>
