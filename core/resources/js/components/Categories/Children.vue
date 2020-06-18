<template>
    <div class="col-md-6" v-if="show">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Liste de catégories pour {{category.label}}</h3>
            </div>
            <div class="box-body">
                <ul class="list-group">
                    <div class="input-group input-group-sm my-form">
                        <input v-model="item.label"
                               type="text"
                               placeholder="Label"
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
                    <li class="list-group-item" v-for="(child,index) in items">
                        {{child.label}}
                        <button class="btn btn-primary btn-xs">{{child.adverts_count}}</button>
                        <span class="fa fa-trash pull-right"
                              :style="{visibility:child.deletable?'unset':'hidden'}"
                              @click="confirm(child)"
                              style="color: red"></span>
                        <span class="fa fa-edit pull-right" @click="edit(child,index)"
                              style="color: #0a568c"></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>

<script>
    import {Form, HasError} from 'vform'

    export default {
        components: {HasError, Form},
        name: "Children",
        data() {
            return {
                show: false,
                category: {},
                items: [],
                action: 'add',
                form: new Form(),
                item: {},
                origin: null,
                index: null
            }
        },
        methods: {
            update() {
                this.$loading(true);
                this.form.label = this.item.label;
                this.form.put('/api/categories/' + this.item.id).then(res => {
                    this.origin = res.data;
                    this.items[this.index] = this.origin;
                    this.cancel();
                    toastr.success('La catégorie a été mise à jour avec succès');
                }).catch(error => {
                    toastr.error(error);
                    this.cancel();
                }).then(() => this.$loading(false));
            },
            store() {
                this.$loading(true);
                this.form.label = this.item.label;
                this.form.post('/api/categories/' + this.category.id).then(res => {
                    this.items.unshift(res.data);
                    this.item = {};
                    this.category.categories_count++;
                    this.category.deletable=false;
                    toastr.success('La catégorie a été ajoutée avec succès');
                }).catch(error => toastr.error(error)).then(() => this.$loading(false));
            },
            edit(item, index) {
                this.origin = _.cloneDeep(item);
                this.item = item;
                this.index = index;
                this.action = 'edit';
                this.form.clear();

            },
            cancel() {
                this.items[this.index] = this.origin;
                this.action = 'add';
                this.origin = {};
                this.item = {};
                this.index = null;
            },
            confirm(item) {
                this.$confirm({
                    title: 'Confirmer',
                    content: 'Cette categorie sera définitivement supprimé. Continuer?',
                    okType: 'danger'
                })
                    .then(() => {
                        this.$loading(true);
                        axios.delete('/api/categories/' + item.id).then(() => {
                            this.items.splice(this.items.indexOf(item), 1);
                            this.category.categories_count--;
                           if (this.category.categories_count === 0) {
                                axios.get(`/api/categories/${this.category.id}`).then(res => {
                                    this.category.deletable=res.data;
                                }).catch(error => toastr.error(error));
                            }
                            this.cancel();
                            toastr.success('la catégorie a été supprimée avec succès');
                        }).catch((error) => toastr.error(error)).then(() => this.$loading(false));
                    })
            }
        },
        created() {
            EventBus.$on('categoryChanged', (category) => {
                this.item = {};
                this.action = 'add';
                this.category = category;
                this.show = (!(Object.keys(this.category).length === 0 && this.category.constructor === Object));
                if (this.show) {
                    this.$loading(true);
                    axios.get('/api/categories/' + this.category.id + '/children').then((res) => {
                        this.items = res.data;
                    }).catch(error => toastr.error(error)).then(() => this.$loading(false));
                }
            });
        },
    }
</script>

<style scoped>
    .btn-xs {
        border-radius: 50%;
        cursor: unset;
    }
</style>