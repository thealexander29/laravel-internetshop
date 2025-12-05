<template>
  <div>
    <template v-for="banner in banners">
      <section class="upcoming-item pt-120 pb-120 mb-60"
               :style="`background-image: url('${banner.image_url}');`"
      >
        <div class="container">
          <div class="row justify-content-between align-items-center">
            <div class="col-lg-6">
              <div class="upcoming-item__left-box position-relative">
                <div class="upcoming-item__label wow fadeInUp animated ">
                  <div class="content">
                    <h4>NEW</h4> <span></span>
                  </div>
                </div>
                <template v-if="banner.product">
                  <ProductItemNewComponent :product="banner.product"></ProductItemNewComponent>
                </template>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="upcoming-item__right-box">
                <div class="section-title upcoming-item__section-title text-lg-start text-center">
                  <div class="tagline wow fadeInUp animated ">
                    <h5>Новое поступление</h5>
                  </div>
                  <h2 class="title wow fadeInUp animated ">{{ banner.title }}</h2>
                  <p class=" wow fadeInUp animated" v-html="banner.content"></p>
                  <div class="button-box wow fadeInUp animated ">
                    <template v-if="banner.button_text">
                      <BannerUrlComponent :banner="banner" :className="'btn--secondary'">
                        {{ banner.button_text }}
                      </BannerUrlComponent>
                    </template>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </template>
  </div>
</template>

<script>
import BannerUrlComponent from "@/components/Banner/Url.vue";
import ProductItemNewComponent from "@/components/Product/Item/New.vue";

export default {
  name: 'BannerItemsNewItemComponent',
  components: {
    BannerUrlComponent,
    ProductItemNewComponent
  },
  props: [
    'banners',
  ]
}
</script>

<style scoped>
.upcoming-item .upcoming-item__section-title h2.title,
.upcoming-item .upcoming-item__section-title h5 {
  color: var(--thm-white);
  text-shadow: 1px 1px 0 var(--thm-black);
}
</style>
