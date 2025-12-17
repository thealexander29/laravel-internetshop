<template>
  <div class="left-box wow fadeInUp animated">
    <p v-if="pagination">
      Показано {{ pagination.from ?? 0 }} - {{ pagination.to ?? 0 }} из {{ pagination.total ?? 0 }}
      {{ keyword ? `по запросу «${keyword}»` : '' }}
    </p>
  </div>
</template>

<script>
export default {
  name: 'PaginationCounterComponent',
  props: [
    'pagination'
  ],
  data() {
    return {
      keyword: this.$route.query.keyword ?? null,
    }
  },
}
</script>

<style scoped>

</style>
