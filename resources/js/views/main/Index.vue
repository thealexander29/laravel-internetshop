<template>
  <main class="overflow-hidden">
    <template v-if="bannersLoaded">
      <!-- Banner Start -->
      <BannerItemsMainComponent :banners="banners.main"></BannerItemsMainComponent>
      <!-- Banner End -->
    </template>
    <!-- Categories tab Start -->
    <ProductMainTabsComponent :type="type"
                              @change-product="(sku) => getProduct(sku)"
    ></ProductMainTabsComponent>
    <!-- Categories tab End -->
    <template v-if="bannersLoaded">
      <!-- categories-one Start -->
        <BannerItemsCatalogComponent :banners="banners.catalog"
                                     :bannersTile="banners.tile"
        ></BannerItemsCatalogComponent>
      <!-- categories-one End -->
    </template>
    <!-- products-grid Start -->
    <ProductMainGridComponent :type="type"
                              @change-product="(sku) => getProduct(sku)"
    ></ProductMainGridComponent>
    <!-- products-grid End -->
    <template v-if="bannersLoaded">
      <!-- Upcoming Product Start -->
      <BannerItemsNewItemComponent :banners="banners.new_item"></BannerItemsNewItemComponent>
      <!-- Upcoming Product End -->
      <!-- gallary-one Start -->
      <BannerItemsSectionComponent :banners="banners.section"></BannerItemsSectionComponent>
      <!-- gallary-one End -->
      <!-- feature-aurthor Start -->
      <BannerItemsAuthorComponent :banners="banners.author"></BannerItemsAuthorComponent>
      <!-- feature-aurthor End -->
    </template>
    <!-- review-one Start -->
    <ProductReviewMainComponent></ProductReviewMainComponent>
    <ProductPopupComponent :product="popupProduct"
                           @change-popup-product="(sku) => getProduct(sku)"
    ></ProductPopupComponent>
  </main>
</template>

<script>
import BannerItemsAuthorComponent from "@/components/Banner/Items/Author.vue";
import BannerItemsCatalogComponent from "@/components/Banner/Items/Catalog.vue";
import BannerItemsMainComponent from "@/components/Banner/Items/Main.vue";
import BannerItemsNewItemComponent from "@/components/Banner/Items/NewItem.vue";
import BannerItemsSectionComponent from "@/components/Banner/Items/Section.vue";
import ProductMainGridComponent from "@/components/Product/Main/Grid.vue";
import ProductMainTabsComponent from "@/components/Product/Main/Tabs.vue";
import ProductPopupComponent from "@/components/Product/Popup.vue";
import ProductReviewMainComponent from "@/components/ProductReview/Main.vue";

export default {
  name: 'MainIndex',
  components: {
    BannerItemsAuthorComponent,
    BannerItemsCatalogComponent,
    BannerItemsMainComponent,
    BannerItemsNewItemComponent,
    BannerItemsSectionComponent,
    ProductMainGridComponent,
    ProductMainTabsComponent,
    ProductPopupComponent,
    ProductReviewMainComponent
  },
  data() {
    return {
      bannersLoaded: false,
      banners: {
        'author': [],
        'catalog': [],
        'main': [],
        'new_item': [],
        'section': [],
        'tile': []
      },
      popupProduct: null,
      type: 'main',
    }
  },
  mounted() {
    this.getBanners();
  },
  methods: {
    getBanners() {
      axios.post('/api/banners', {
        'types': Object.keys(this.banners)
      })
      .then(res => {
        console.log(res);
        const banners = res.data.data ?? [];
        for (const key in banners) {
          const banner = banners[key];
          this.banners[banner.type].push(banner);
        }
        if (this.bannersLoaded === false) {
          this.bannersLoaded = true;
        }
      })
      .finally(v => {
        $(document).trigger('changedBanner');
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
