/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

const { instance } = require('./adminInstance');

require('./bootstrap');

window.Vue = require('vue').default;
Vue.prototype.$instance = instance;
import vSelect from 'vue-select'
import 'vue-select/dist/vue-select.css';

import Notifications from 'vue-notification'
import VueHtmlToPaper from 'vue-html-to-paper';
Vue.use(Notifications)

import VueDatePicker from '@mathieustan/vue-datepicker';
import '@mathieustan/vue-datepicker/dist/vue-datepicker.min.css';
Vue.use(VueDatePicker);
Vue.use(VueDatePicker, {
  lang: 'ar'
});

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// const files = require.context('./', true, /\.vue$/i)
// files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default))



/*    PUBLIC COMPONENTS       */
Vue.component('alert', require('./components/public/Alert.vue').default); /* <alert type="danger">Hi!</alert> */
Vue.component('custom-input', require('./components/public/Input.vue').default); /* <alert type="danger">Hi!</alert> */
Vue.component('custom-date', require('./components/public/Date.vue').default); 
Vue.component('custom-modal', require('./components/public/Modal.vue').default); 
Vue.component('block-ui', require('./components/public/BlockUi.vue').default); 
Vue.component('i-time', require('./components/public/TwoInputTwoTime.vue').default); 
Vue.component('v-select', vSelect)
Vue.component("to-arabic-words", require("./components/public/ToArabicWords.vue").default);

/*    PUBLIC COMPONENTS       */


/*    INBOX COMPONENTS       */
Vue.component('inbox', require('./components/inbox/index.vue').default); 
Vue.component('inbox-selector', require('./components/inbox/selector.vue').default); 
/*    INBOX COMPONENTS       */

/*    BILLS COMPONENTS       */
Vue.component('bills.create', require('./components/bills/create.vue').default); 
Vue.component('bills.edit', require('./components/bills/edit.vue').default); 
/*    BILLS COMPONENTS       */
// DEPARTURE COMPONENTS

Vue.component('departure.create', require('./components/departure/create.vue').default); 
Vue.component('departure.edit', require('./components/departure/edit.vue').default); 


Vue.component('payments.create', require('./components/payments/create.vue').default); 
Vue.component('payments.edit', require('./components/payments/edit.vue').default); 


// entries components
// Vue.component('entry-create', require('./components/entry/create').default); 
// Vue.component('entry-edit', require('./components/entry/edit').default); 
// entries components


/* print config */


const options = {
    name: '_blank',
    specs: [
      'fullscreen=yes',
      'titlebar=yes',
      'scrollbars=yes'
    ],
    styles: [
      'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css',
      'https://unpkg.com/kidlat-css/css/kidlat.css'
    ],
    timeout: 1000, // default timeout before the print window appears
    autoClose: true, // if false, the window will not close after printing
    windowTitle: window.document.title, // override the window title
  }
  
  Vue.use(VueHtmlToPaper, options);
  
  /* print config */
  

const app = new Vue({
    el: '#app',
});
