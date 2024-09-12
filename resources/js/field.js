import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'


Nova.booting((app, store) => {
    app.component('index-text-edit-index', IndexField)
    app.component('detail-text-edit-index', DetailField)
    app.component('form-text-edit-index', FormField)
})
