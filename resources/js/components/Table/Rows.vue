<template>
  <table :class="tableClass">
    <tbody>
    <template v-for="row in rows">
      <TableRowComponent :title="row.title"
                         :value="row.value"
                         :isStrongValue="row.isStrongValue ?? false"
      ></TableRowComponent>
    </template>
    </tbody>
  </table>
</template>

<script>
import TableRowComponent from "@/components/Table/Row.vue";

export default {
  name: 'TableRowsComponent',
  components: {
    TableRowComponent
  },
  props: [
    'rows',
    'tableClass'
  ]
}
</script>

<style scoped>

</style>
