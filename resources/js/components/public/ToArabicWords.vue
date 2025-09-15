<template>
    <span><span v-if="number<0" class="mx-1">( قيمة سالبة )</span> {{newText}}  <span v-if="appends" >{{appends}}</span> <span v-if="dirhamText && dirhamText != 'صفر'" >و {{dirhamText}}  <span>درهم فقط لا غير</span></span></span>
</template>

<script>
import { nArabicWords } from "narabicwords";
export default {
  props: ["number", "appends"],
  data: function () {
    return {
      newText: "",
      dirhamText: "",
    };
  },
  mounted() {
    let number = parseFloat(this.number).toFixed(3);
    number = number.toString().split(".");
    this.newText = nArabicWords(Math.abs(number[0]));
    this.dirhamText = nArabicWords(Math.abs(number[1]));
  },
};
</script>

<style scoped>
</style>
