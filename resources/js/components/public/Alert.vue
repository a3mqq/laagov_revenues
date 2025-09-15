<template>
    <div dir="rtl" class="text-right">
        <a :href="((href) ? href : '#')">
            <div v-if="type == 'success'" class="alert alert-success bg-success text-white p-2 text-right  mb-0" dir="rtl">
                <a><i class="mx-2 fa fa-check-circle mr-2 py-0"></i>
                    <slot></slot>
                </a>
            </div>
            <div v-if="type == 'danger'" class="alert alert-danger bg-danger text-white  p-2 text-right  mb-0" dir="rtl">
                <a><i class="mx-2 fa fa-exclamation-circle mr-2 py-0"></i>
                    <slot></slot>
                </a>
            </div>
            <div v-if="type == 'warning'" class="alert alert-warning bg-warning text-white p-2 text-right  mb-0" dir="rtl">
                <a><i class="mx-2 fa fa-exclamation-circle mr-2 py-0"></i>
                    <slot></slot>
                </a>
            </div>
            <div v-if="type == 'light'" class="alert alert-light bg-light text-primary p-2 text-right  mb-0" dir="rtl">
                <a>
                    <slot></slot>
                </a>
            </div>
            <div v-if="type == 'info'" class="alert alert-info bg-vanex-light  text-white p-2 text-right  mb-0" dir="rtl">
                <a><i class="mx-2 fa fa-info-circle mr-2 py-0"></i>
                    <slot></slot>
                </a>
            </div>
        </a>
    </div>
</template>

<script>
    export default {
        props: ['type', 'href'],
       
        mounted(){
           
        }
    }
</script>

<style>

</style>