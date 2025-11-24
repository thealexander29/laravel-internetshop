<template>
  <div class="row">
    <div class="col-12">
      <div class="tab-content" id="pills-tabContent">
        <template v-for="tab in tabs">
          <div :class="`tab-pane fade ${tab.is_active ? 'show active' : ''}`"
               :id="`pills-${tab.key}`"
               role="tabpanel"
               :aria-labelledby="`pills-${tab.key}-tab`"
          >
            <component :is="tab.component"
                       :products="products"
                       :type="type"
                       @change-product="(sku) => $emit('change-product', sku)"
            ></component>
          </div>
        </template>
      </div>
    </div>
  </div>
</template>

<script>
import ProductTabIndexGridComponent from "@/components/Product/Tab/Index/Grid.vue";
import ProductTabIndexListComponent from "@/components/Product/Tab/Index/List.vue";

export default {
  name: 'ProductTabIndexComponent',
  components: {
    ProductTabIndexGridComponent,
    ProductTabIndexListComponent
  },
  props: [
    'products',
    'tabs',
    'type'
  ]
}
</script>

<style scoped>

</style>
