<template>
  <div id="overlay">
    <div class="cv-spinner">
      <span class="spinner d-block"></span>
    </div>
  </div>
</template>

<script>
export default {
  props: ["loading"],
  name: "block-ui",
  mounted() {
    var overlaySpinner = $("#overlay");
    if (this.loading === 1 || this.loading === true) {
      overlaySpinner.fadeIn(150);
    } else {
      overlaySpinner.fadeOut(150);
    }
  },
  watch: {
    loading: function (newVal, oldVal) {
      var overlaySpinner = $("#overlay");
      if (newVal === 1) {
        overlaySpinner.fadeIn(150);
      } else {
        overlaySpinner.fadeOut(150);
      }
    },
  },
};
</script>

<style scoped>
/* Block UI */
#overlay {
  border-radius: 5px !important;  
  position: absolute;
  top: 0;
  left: 0;
  z-index: 100;
  width: 100%;
  height: 100%;
  display: none;
  background: rgb(0,85,208) !important;
  background: linear-gradient(166deg, rgba(0,85,208,0.2) 0%, rgba(0, 46, 110, 0.2) 100%) !important;
}
.cv-spinner {
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
}
.spinner {
  width: 35px;
  height: 35px;
  border: 1px #ddd solid;
  border-top: 1px rgb(0,85,208)  solid;
  border-radius: 50%;
  animation: sp-anime 0.2s infinite linear;
}
@keyframes sp-anime {
  100% {
    transform: rotate(360deg);
  }
}
.is-hide {
  display: none;
}
/* Block UI */
</style>
