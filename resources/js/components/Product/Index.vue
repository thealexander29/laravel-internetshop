<template>
  <div class="product-grid pt-60 pb-120" v-if="productsLoaded">
    <div class="container">
      <div class="row gx-4">
        <div class="col-xl-3 col-lg-4">
          <ProductFilterIndexComponent :categoryId="categoryId"
                                       @apply-filter="(newFilter) => applyFilter(newFilter)"
          ></ProductFilterIndexComponent>
        </div>
        <div class="col-xl-9 col-lg-8">
          <div class="row">
            <div class="col-xl-12">
              <div class="shop-grid-page-top-info p-0 justify-content-md-between justify-content-center">
                <PaginationCounterComponent :pagination="pagination"></PaginationCounterComponent>
                <div class="right-box justify-content-md-between justify-content-center wow fadeInUp animated">
                  <ProductSortIndexComponent @apply-sort="(newSort) => applySort(newSort)"
                  ></ProductSortIndexComponent>
                  <ProductTabPillsComponent :tabs="tabs"
                                            :type="type"
                  ></ProductTabPillsComponent>
                </div>
              </div>
            </div>
          </div>
          <template v-if="products.length > 0">
            <ProductTabIndexComponent :products="products"
                                      :tabs="tabs"
                                      :type="type"
                                      @change-product="(sku) => getProduct(sku)"
            ></ProductTabIndexComponent>
          </template>
          <template v-else>
            <ErrorNotFoundComponent></ErrorNotFoundComponent>
          </template>
          <PaginationIndexComponent :pagination="pagination"
                                    @apply-pagination="(page) => getProducts(page)"
          ></PaginationIndexComponent>
        </div>
      </div>
    </div>
  </div>
  <ProductPopupComponent :product="popupProduct"
                         @change-popup-product="(sku) => getProduct(sku)"
  ></ProductPopupComponent>
</template>

<script>
import ErrorNotFoundComponent from "@/components/Error/NotFound.vue";
import PaginationCounterComponent from "@/components/Pagination/Counter.vue";
import PaginationIndexComponent from "@/components/Pagination/Index.vue";
import ProductFilterIndexComponent from "@/components/Product/Filter/Index.vue";
import ProductPopupComponent from "@/components/Product/Popup.vue";
import ProductSortIndexComponent from "@/components/Product/Sort/Index.vue";
import ProductTabIndexComponent from "@/components/Product/Tab/Index.vue";
import ProductTabPillsComponent from "@/components/Product/Tab/Pills.vue";

export default {
  name: 'ProductIndexComponent',
  components: {
    ErrorNotFoundComponent,
    PaginationCounterComponent,
    PaginationIndexComponent,
    ProductFilterIndexComponent,
    ProductPopupComponent,
    ProductSortIndexComponent,
    ProductTabIndexComponent,
    ProductTabPillsComponent
  },
  props: [
    'categoryId'
  ],
  mounted() {
    this.getProducts();
  },
  data() {
    return {
      productsLoaded: false,
      products: [],
      sort: null,
      defaultFilterCategory: this.categoryId ? [this.categoryId] : [],
      filter: {
        keyword: this.$route.query.keyword ?? null,
        categories: this.categoryId ? [this.categoryId] : [],
        colors: [],
        prices: [],
        tags: [],
        new: false,
        hit: false,
        sale: false,
        available: false,
      },
      pagination: null,
      popupProduct: null,
      tabs: null,
      type: 'index',
    }
  },
  methods: {
    getProducts(page = 1) {
      axios.post('/api/products', {
        'keyword': this.filter.keyword ?? null,
        'categories': this.filter.categories ?? [],
        'colors': this.filter.colors ?? [],
        'prices': this.filter.prices ?? [],
        'tags': this.filter.tags ?? [],
        'new': this.filter.new ?? false,
        'hit': this.filter.hit ?? false,
        'sale': this.filter.sale ?? false,
        'available': this.filter.available ?? false,
        'sort': this.sort,
        'page': page
      })
      .then( res => {
        console.log(res);
        this.products = res.data.data ?? [];
        this.pagination = res.data.meta ?? [];
      })
      .finally(v => {
        this.fillTabs();
        if (this.productsLoaded === false) {
          this.productsLoaded = true;
        }
        $(document).trigger('changed');
      })
    },
    applyFilter(filter) {
      this.filter = {
        keyword: filter.keyword ?? null,
        categories: filter.categories.length > 0 ? filter.categories : this.defaultFilterCategory,
        colors: filter.colors ?? [],
        prices: filter.prices ?? [],
        tags: filter.tags ?? [],
        new: filter.new ?? false,
        hit: filter.hit ?? false,
        sale: filter.sale ?? false,
        available: filter.available ?? false,
      };
      this.getProducts();
    },
    applySort(sort) {
      this.sort = sort;
      this.getProducts();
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
    },
    fillTabs() {
      this.tabs = [
        {
          'key': 'grid',
          'is_active': true,
          'component': 'ProductItemsGridComponent',
          'values': this.products
        },
        {
          'key': 'list',
          'is_active': false,
          'component': 'ProductItemsListComponent',
          'values': this.products
        },
      ];
    }
  }
}
</script>

<style scoped>

</style>
