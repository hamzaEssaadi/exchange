<template>
    <div class="step-body">
        <div class="step-title">
            <img src="/template/img/threeBalls.svg" alt="">
            <h2>Informations
                générales</h2>
        </div>
        <form action="">
            <div class="form-group">
                <label for="category" class="required">Catégorie</label>
                <select name="category" id="category" :class="{'form-input-error':form.errors.has('category')}" class="form-input" v-model="category">
                    <option disabled :value="0">Choisire une catégorie</option>
                    <option :value="category.id" :class="{'main-category':category.category_id==null}"
                            v-for="category in categories">{{category.label}}
                    </option>
                </select>
                <has-error class="error-text" :form="form" field="category"></has-error>
            </div>
            <div class="form-group">
                <label for="city" class="required">Ville</label>
                <select name="city" id="city" class="form-input" :class="{'form-input-error':form.errors.has('city')}" v-model="city">
                    <option :value="0" disabled>Choisire un ville</option>
                    <option :value="city.id" v-for="city in cities">{{city.name}}</option>
                </select>
                <has-error class="error-text" :form="form" field="city"></has-error>
            </div>

        </form>

        <button id="next" @click.prevent="validation()" class="btn next">Continuer</button>
    </div>
</template>

<script>
    import Select2 from 'v-select2-component';
    import {Form, HasError} from 'vform' ;

    export default {
        components: {Select2, Form, HasError},
        data() {
            return {
                categories: [],
                category: 0,
                cities: [],
                city: 0,
                form: new Form()

            }
        },
        methods: {
            validation() {
                this.form.category = this.category;
                this.form.city = this.city;
                this.form.post('/ad/step1').then(res => {
                    EventBus.$emit('step-pass', {
                        step: 1, data: {
                            category:this.category,
                            city:this.city
                        }
                    });
                }).catch(error => console.log(error))
            }
        },
        created() {
            axios.get('/categories').then(res => {
                this.categories = res.data;
            }).catch(error => console.log(error));
            axios.get('/cities').then(res => {
                this.cities = res.data;
            }).catch(error => console.log(error));
        }

    };
</script>

<style scoped>



    form {
        text-align: left;
        padding-bottom: 3rem;
    }

    .main-category {
        font-weight: bold;
        color: #0f4bac;
        text-align: center;
        font-size: 18px;
        margin-left: 4rem;
        text-transform: capitalize;
    }
</style>