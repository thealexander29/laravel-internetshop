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
                  <div class="upcoming-item__thumb wow fadeInLeft animated ">
                    <img :src="`${banner.product.image_url}`" alt="up_thumb">
                  </div>
                  <div class="upcoming-item__info wow fadeInRight animated ">
                    <router-link :to="{name: 'product.show', params: {sku: banner.product.sku}}"
                                 class="image d-block text-center"
                    >
                      <img :src="`${banner.product.image_url}`" :alt="`${banner.product.title}`">
                    </router-link>
                    <div class="content">
                      <div class="ratting">
                        <i class="flaticon-star-1"></i> {{ banner.product.average_rating }}
                      </div>
                      <router-link :to="{name: 'product.show', params: {sku: banner.product.sku}}">
                        <h6>{{ banner.product.title }} <span>{{ banner.product.print_price }}</span></h6>
                      </router-link>
                    </div>
                  </div>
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
                  <p class=" wow fadeInUp animated ">{{ banner.content }}</p>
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

export default {
  name: 'BannerIndexNewItemComponent',
  components: {
    BannerUrlComponent
  },
  props: [
    'banners',
  ]
}
</script>

<style scoped>

</style>
