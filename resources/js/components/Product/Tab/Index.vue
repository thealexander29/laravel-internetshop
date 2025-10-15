<template>
  <!-- productdrescription-tabStart -->
  <section class="product pt-60 pb-60 wow fadeInUp overflow-hidden ">
    <div class="container">
      <div class="row wow fadeInUp animated">
        <div class="col-12">
          <ul class="nav product-details-nav nav-one nav-pills justify-content-center" id="pills-tab-two"
              role="tablist">
            <li v-for="tab in tabs"
                class="nav-item"
                role="presentation"
            >
              <button :class="`nav-link ${tab.is_active ? 'active' : ''}`"
                      :id="`pills-${tab.key}-tab`"
                      data-bs-toggle="pill"
                      :data-bs-target="`#pills-${tab.key}`"
                      type="button"
                      role="tab"
                      :aria-controls="`pills-${tab.key}`"
                      :aria-selected="`${tab.is_active ? 'true' : 'false'}`"
              >{{ tab.title }}</button>
            </li>
          </ul>
        </div>
      </div>
      <div class="row wow fadeInUp animated">
        <div class="tab-content" id="pills-tabContent-two">
          <template v-for="tab in tabs">
            <div :class="`tab-pane fade ${tab.is_active ? 'show active' : ''}`"
                 :id="`pills-${tab.key}`"
                 role="tabpanel"
                 :aria-labelledby="`pills-${tab.key}-tab`"
            >
              <div class="product-drescription">
                <template v-if="tab.content">
                  {{ tab.content }}
                </template>
                <template v-else-if="tab.component">
                  <component :is="tab.component" :product="product"></component>
                </template>
              </div>
            </div>
          </template>
        </div>
      </div>
    </div>
  </section> <!-- productdrescription-tab End -->
</template>

<script>
import ProductReviewMainComponent from "@/components/ProductReview/Main.vue";

export default {
  name: 'ProductTabIndexComponent',
  components: {ProductReviewMainComponent},
  props: [
    'product'
  ],
  data() {
    return {
      tabs: null,
    }
  },
  mounted() {
    this.fillTabs();
  },
  methods: {
    fillTabs() {
      this.tabs = [
        {
          'key': 'description',
          'title': 'Описание',
          'is_active': true,
          'content': this.product.description,
          'component': null
        },
        {
          'key': 'content',
          'title': 'Контент',
          'is_active': false,
          'content': this.product.content,
          'component': null
        },
        {
          'key': 'review',
          'title': 'Отзывы',
          'is_active': false,
          'content': null,
          'component': 'ProductReviewMainComponent'
        },
      ];
    }
  }
}
</script>

<style scoped>

</style>
