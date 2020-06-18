<template>
    <div>
        <section class="content-header">
            <h1>
                Gestion des catégories
                <small></small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i>Tableau de bord</a></li>
                <li>Catégories</li>
                <li class="active">Gestionaire</li>
            </ol>
        </section>
        <section class="content">
            <div class="row">
                <div class="col-md-6">
                    <div class="box">
                        <div class="box-header with-border">
                            <h3 class="box-title">Liste de catégories</h3>
                        </div>
                        <div class="box-body">
                            <ul class="list-group">
                                <div class="input-group input-group-sm my-form">
                                    <input v-model="category.label"
                                           type="text"
                                           placeholder="Label"
                                           class="form-control">
                                    <input v-model="category.class_icon" type="text"
                                           placeholder="Class icon"
                                           class="form-control">

                                    <span
                                            class="input-group-btn"><button v-if="action==='add'" type="button"
                                                                            @click="store"
                                                                            class="btn btn-info btn-flat">ajouter</button>
                                                                       <button
                                                                               v-else
                                                                               type="button"
                                                                               class="btn btn-info btn-flat"
                                                                               @click="update">modifier</button>
                                        <button
                                                @click="cancel" type="button" v-if="action==='edit'"
                                                class="btn btn-warning btn-flat">annuler</button></span>
                                </div>
                                <has-error field="label" :form="form" style="color:red"></has-error>
                                <br>
                                <li class="list-group-item" v-for="(category,index) in categories">
                                    {{category.label}}
                                    <button class="btn btn-primary btn-xs">{{category.categories_count}}</button>
                                    <span :style="{visibility:category.deletable?'visible':'hidden'}"
                                          class="fa fa-trash pull-right"
                                          @click="confirm(category)"
                                          style="color: red"></span>
                                    <span class="fa fa-edit pull-right" @click="edit(category,index)"
                                                                                   style="color: #0a568c"></span>

                                </li>
                            </ul>
                        </div>
                        <div class="box-footer"></div>
                    </div>
                </div>
                <children :category="category"></children>
            </div>
        </section>
    </div>
</template>

<script>
    import {Form, HasError} from 'vform'
    import Children from './Children'

    export default {
        components: {HasError, Form, Children},
        data() {
            return {
                categories: [],
                category: {},
                action: 'add',
                original: {},
                currentIndex: '',
                form: new Form(),
                category_origin: {},
                index: null
            }
        },
        methods: {
            store() {
                this.$loading(true);
                this.form.label = this.category.label;
                this.form.class_icon = this.category.class_icon;
                this.form.post('/api/categories').then((res) => {
                    toastr.success('La catégorie a été ajoutée avec succès');
                    this.categories.unshift(res.data);
                    this.category = {};
                }).catch(error => toastr.error(error)).then(() => this.$loading(false));
            },
            update() {
                this.$loading(true);
                this.form.label = this.category.label;
                this.form.class_icon = this.category.class_icon;
                this.form.put('/api/categories/' + this.category.id).then(res => {
                    this.category_origin = res.data;
                    this.categories[this.index] = this.category_origin;
                    this.cancel();
                    toastr.success('La catégorie a été mise à jour avec succès');
                }).catch(error => {
                    toastr.error(error);
                    this.cancel();
                }).then(() => this.$loading(false));
            },
            edit(category, index) {
                this.category_origin = _.cloneDeep(category);
                this.index = index;
                this.category = category;
                this.action = 'edit';
                EventBus.$emit('categoryChanged', this.category);
                this.form.clear();
            },
            cancel() {
                this.categories[this.index] = this.category_origin;
                this.category_origin = {};
                this.category = {};
                this.index = null;
                this.action = 'add';
                EventBus.$emit('categoryChanged', {});
            },
            confirm(category) {
                this.$confirm({
                    title: 'Confirmer',
                    content: 'Cette categorie sera définitivement supprimé. Continuer?',
                    okType: 'danger'
                })
                    .then(() => {
                        this.$loading(true);
                        axios.delete('/api/categories/' + category.id).then(() => {
                            this.categories.splice(this.categories.indexOf(category), 1);
                            this.cancel();
                            toastr.success('la catégorie a été supprimée avec succès');
                        }).catch((error) => toastr.error(error)).then(() => this.$loading(false));
                    })
            }
        },
        created() {
            this.$loading(true);
            axios.get('/api/categories').then(res => {
                this.categories = res.data;
            }).catch(error => {
                toastr.error(error)
            }).then(() => this.$loading(false));
        }
    }
</script>

<style scoped>
    .my-form {
        display: flex;
        width: 80%
    }

    .btn-xs {
        border-radius: 50%;
        cursor: unset;
    }
</style>

<style>
    .fa-edit,.fa-trash{
        cursor: pointer;
    }
</style>