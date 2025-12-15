<template>
  <template v-if="logoSrc">
    <router-link :to="{name: 'main.index'}" :class="aClassName ?? ''">
      <img :src="logoSrc"
           alt=""
           :class="imgClassName ?? ''"
      >
    </router-link>
  </template>
</template>

<script>
import Logo from "@/../img/logo.png";
import Logo2 from "@/../img/logo-2.png";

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
    }
  },
  mounted() {
    if (this.fileName === 'logo-2') {
      this.logoSrc = Logo2;
    } else {
      this.logoSrc = Logo;
    }
  }
}
</script>

<style scoped>

</style>
