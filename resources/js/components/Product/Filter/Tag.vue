<template>
  <div class="single-sidebar-box mt-30 wow fadeInUp animated" v-if="filterList.tags && filterList.tags.length > 1">
    <h4>Теги</h4>
    <ul class="popular-tag">
      <li v-for="tag in filterList.tags">
        <a href="#0"
           @click.prevent="toggleTag(tag.id)"
           :class="filter.tags.includes(tag.id) ? 'tag-selected' : ''"
        >{{ tag.title }}</a>
      </li>
    </ul>
  </div>
</template>

<script>
export default {
  name: 'ProductFilterTagComponent',
  props: [
    'filterList',
    'filter'
  ],
  methods: {
    toggleTag(id) {
      let filter = this.filter;
      if (filter.tags.includes(id)) {
        filter.tags = filter.tags.filter(elem => {
          return elem !== id;
        });
      } else {
        filter.tags.push(id);
      }
      this.$emit('toggle-tag', filter);
    }
  }
}
</script>

<style scoped>
.tag-selected {
  color: #ffffff;
  background-color: var(--thm-base);
}
</style>
