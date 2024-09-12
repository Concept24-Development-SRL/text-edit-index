<template>
    <span>
        <input
                :id="field.name"
                :type="field.type"
                class="w-full form-control form-input form-input-bordered"
                :class="errorClasses"
                :placeholder="field.name"
                v-model="value"
                @change=handleChange(value)
        />
    </span>
</template>

<script>
    // import { FormField, HandlesValidationErrors } from 'laravel-nova'

    export default {
        // mixins: [FormField, HandlesValidationErrors],

        props: ['resourceName', 'field'],
        data() {
            return {
                loading: false,
                value:this.field.value,
            }
        },
        methods: {
            /*
             * Set the initial, internal value for the field.
             */
            setInitialValue() {
                this.value = this.field.value || ''
            },

            /**
             * Update the field's internal value.
             */
            handleChange(value) {


                Nova.request().post('/concept24/text-edit-index/update',{
                        'object':this.field.object,
                        'id': this.field.objID,
                        'field': this.field.field,
                        'value': this.value,
                        'fieldName':this.field.name,
                        'value_type': this.field.value_type,
                    })
                    .then(data=>{
                        if (data.data.success)
                            Nova.success(data.data.message);

                    });
            },
        },
    }
</script>
