Nova.booting((Vue, router, store) => {
    Vue.component('index-text-edit-index', require('./components/IndexField'))
    Vue.component('detail-text-edit-index', require('./components/DetailField'))
    Vue.component('form-text-edit-index', require('./components/FormField'))
})
