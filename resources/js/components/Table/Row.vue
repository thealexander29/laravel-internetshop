<template>
  <tr>
    <td>{{ title }}</td>
    <td>
      <template v-if="isStrongValue">
        <strong>{{ value }}</strong>
      </template>
      <template v-else>
        {{ value }}
      </template>
    </td>
  </tr>
</template>

<script>
export default {
  name: 'TableRowComponent',
  props: [
    'title',
    'value',
    'isStrongValue'
  ]
}
</script>

<style scoped>

</style>
