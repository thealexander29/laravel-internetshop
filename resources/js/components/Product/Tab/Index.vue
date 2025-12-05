<template>
  <div class="row">
    <template v-if="type === 'index'">
      <div class="col-12">
        <div class="tab-content" id="pills-tabContent">
          <template v-for="tab in tabs">
            <div :class="`tab-pane fade ${tab.is_active ? 'show active' : ''}`"
                 :id="`pills-${tab.key}`"
                 role="tabpanel"
                 :aria-labelledby="`pills-${tab.key}-tab`"
            >
              <component :is="tab.component"
                         :products="tab.values"
                         :type="type"
                         @change-product="(sku) => $emit('change-product', sku)"
              ></component>
            </div>
          </template>
        </div>
      </div>
    </template>
    <template v-else-if="type === 'main'">
      <div class="tab-content" id="pills-tabContent-two">
        <template v-for="tab in tabs">
          <div :class="`tab-pane fade ${tab.is_active ? 'show active' : ''}`"
               :id="`pills-${tab.key}`"
               role="tabpanel"
               :aria-labelledby="`pills-${tab.key}-tab`"
          >
            <component :is="tab.component"
                       :products="tab.values"
                       :type="type"
                       @change-product="(sku) => $emit('change-product', sku)"
            ></component>
          </div>
        </template>
        <div class="loder">
          <div id="overlay" style="display:none;">
            <div class="spinner"></div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import ProductItemsCarouselComponent from "@/components/Product/Items/Carousel.vue";
import ProductItemsGridComponent from "@/components/Product/Items/Grid.vue";
import ProductItemsListComponent from "@/components/Product/Items/List.vue";

export default {
  name: 'ProductTabIndexComponent',
  components: {
    ProductItemsCarouselComponent,
    ProductItemsGridComponent,
    ProductItemsListComponent
  },
  props: [
    'tabs',
    'type'
  ],
  mounted() {
    $(document).trigger('changed');
  }
}
</script>

<style scoped>

</style>
