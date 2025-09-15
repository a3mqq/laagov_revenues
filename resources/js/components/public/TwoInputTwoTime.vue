<template>
  <div class="row">
      <div class="col-6">
           <input type="number" placeholder="الدقائق" name="minutes" v-model="minutes" class="form-control form-control-sm" step="1" min="0" max="60" required  />
      </div>
      <div class="col-6">
           <input type="number" placeholder="الساعات" name="hour" v-model="hour" class="form-control form-control-sm" step="1" min="0" max="24" required  />
      </div>
      
      <div class="col-12">
          <input type="hidden" :name="name" :value="`${hour}:${minutes}`"/>
      </div>
  </div>
</template>

<script>
export default {
  props: ['value','name'],
   data() {
       return {
            hour: 0,
            minutes: 0,
       }
    },
    mounted(){
        let timeArray = this.value.split(":");
        if (timeArray) {
            this.hour = timeArray[0];
            this.minutes = timeArray[1];
        }
    }
};
</script>

<style>
</style>
