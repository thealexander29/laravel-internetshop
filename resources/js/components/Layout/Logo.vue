<template>
  <template v-if="logoSrc">
    <router-link :to="{name: 'main.index'}" :class="aClassName ?? ''">
      <img :src="logoSrc"
           alt=""
           :class="imgClassName ?? ''"
           :width="logoWidth"
           :height="logoHeight"
      >
    </router-link>
  </template>
</template>

<script>
import LogoWhite from "@/../img/logo-white.jpg";
import LogoBlack from "@/../img/logo-black.jpg";

export default {
  name: 'LayoutLogoComponent',
  props: [
    'aClassName',
    'imgClassName',
    'fileName'
  ],
  data() {
    return {
      logoSrc: null,
      logoWidth: 145,
      logoHeight: 44,
    }
  },
  mounted() {
    if (this.fileName === 'logo-black') {
      this.logoSrc = LogoBlack;
    } else {
      this.logoSrc = LogoWhite;
    }
  }
}
</script>

<style scoped>

</style>
