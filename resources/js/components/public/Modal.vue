<template>
  <div class="d-inline">
    <!-- Button trigger modal -->
    <button type="button" :id="`btn_${id}`" class="btn mx-1"  :class="{
        'btn-danger text-white': type === 'danger',
        'btn-success text-white': type === 'success',
        'btn-primary text-white': type === 'primary',
        'btn-link': type === 'link',
        'btn-info text-white': type === 'info',
        'btn-warning text-white': type === 'warning',
        'btn-sm': btnSmall,
        'd-none': withoutButton,
      }" v-on:click="$emit('click')" data-toggle="modal" :disabled="disabled" :data-target="`#${id}`">
      <slot name="btn"></slot>
    </button>

    <!-- Modal -->
    <div class="modal fade" :class="{ 'modal-full-screen': size == 'fullscreen' }" :id="`${id}`" role="dialog"
      aria-labelledby="exampleModalLabel" aria-hidden="true" :data-backdrop="(disableDismiss) ? 'static' : 'true'">
      <div class="modal-dialog modal-dialog-centered" :class="{
          'modal-xl': size === 'large',
          'modal-sm': size === 'small',
          'modal-dialog-full-screen': size === 'fullscreen',
        }" role="document">
        <div class="modal-content" :class="{ 'modal-content-full-screen': size == 'fullscreen' }">
          <div class="modal-header" dir="rtl">
            <h5 class="modal-title border-0" id="exampleModalLabel">
              {{ title }}
            </h5>
            <button v-if="!withoutCloseButton" type="button" v-on:click="closeEvent" :id="`close_${id}`" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            <slot name="header"></slot>

          </div>
          <div class="modal-body" :class="{ 'modal-body-full-screen': size == 'fullscreen' }">
            <slot name="body"></slot>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
  export default {
    name: "vue-modal",
    props: {
      id: String,
      type: String,
      title: String,
      size: String,
      btnSmall: Boolean,
      withoutCloseButton: Boolean,
      disableDismiss: Boolean,
      withoutButton: Boolean,
      disabled: Boolean,
    },
    methods: {
      closeEvent(e) {
        this.$emit('close')
      }
    },
    created() {

    },
  };
</script>

<style scoped>
</style>