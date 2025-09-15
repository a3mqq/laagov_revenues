<template>
  <label class="custom-switch color-black">
    <input
      type="checkbox"
      :id="name"
      :checked="checked"
      :name="name"
      class="custom-switch-input color-black"
    />
    <span class="custom-switch-indicator"></span>
    <a v-if="text" class="mx-1">{{text}}</a>
  </label>
</template>

<script>
export default {
  props: {
    name: String,
    text: String,
    checked: Boolean,
  },
};
</script>

<style>
</style>
