<template>
  <div class="single-sidebar-box mt-30 wow fadeInUp animated" v-if="filterList.colors && filterList.colors.length > 1">
    <h4>Цвет</h4>
    <ul class="color-option">
      <li v-for="color in filterList.colors">
        <a href="#0"
           class="color-option-single"
           :style="`background: #${color.rgb_value};`"
           @click.prevent="toggleColor(color.id)"
        >
          <span>{{ color.title }}</span>
          <div class="color-selected" v-if="filter.colors.includes(color.id)">✓</div>
        </a>
      </li>
    </ul>
  </div>
</template>

<script>
export default {
  name: 'ProductFilterColorComponent',
  props: [
    'filterList',
    'filter'
  ],
  methods: {
    toggleColor(id) {
      let filter = this.filter;
      if (filter.colors.includes(id)) {
        filter.colors = filter.colors.filter(elem => {
          return elem !== id;
        });
      } else {
        filter.colors.push(id);
      }
      this.$emit('toggle-color', filter);
    }
  }
}
</script>

<style scoped>
.color-selected {
  color: var(--thm-base);
  background-color: var(--thm-gray);
  width: 15px;
}
</style>
