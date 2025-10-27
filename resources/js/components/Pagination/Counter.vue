<template>
  <div class="left-box wow fadeInUp animated">
    <p v-if="pagination">Показано {{ pagination.from ?? 0 }} - {{ pagination.to ?? 0 }} из {{ pagination.total ?? 0 }}</p>
  </div>
</template>

<script>
export default {
  name: 'PaginationCounterComponent',
  props: [
    'pagination'
  ],
}
</script>

<style scoped>

</style>
