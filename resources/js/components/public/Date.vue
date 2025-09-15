<template>
  <span v-if="date" :class="{'inline-block' :inline , 'd-block':!inline }">{{ newDate }}</span>
</template>

<script>
export default {
  props: ["date",'inline'],
  name: "date",
  data() {
    return {
      newDate: null,
    };
  },
  mounted() {
    const event = new Date(this.date);
    const options = {
      weekday: "long",
      year: "numeric",
      month: "long",
      day: "numeric",
    };
    this.newDate = event.toLocaleTimeString("ar-LY", options);
  },
};
</script>

<style scoped>
</style>
