<template>
    <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
            <!-- Sidebar user panel -->
            <div class="user-panel">
                <div class="pull-left image">
                    <img src="" class="img-circle" alt="User Image">
                </div>
                <div class="pull-left info">
                    <p>{{user.name}}</p>
                    <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                </div>
            </div>

            <!-- sidebar menu: : style can be found in sidebar.less -->
            <ul class="sidebar-menu" data-widget="tree">
                <li class="header">NAVIGATION PRINCIPALE</li>
                <li><a href="#"><i class="fa fa-dashboard"></i> <span>Tableau de bord</span></a></li>
                <li><router-link to="/admin/categories"><i class="fa fa-list-alt"></i><span>Catégories</span></router-link></li>


                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-product-hunt"></i> <span>Produits</span>
                        <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                    </a>
                    <ul class="treeview-menu">
                        <li>
                            <a>
                                <i class="fa fa-circle-o"></i>Gestionnaire
                            </a>
                        </li>
                    </ul>
                </li>
                <li><router-link to="/admin/clients"><i class="fa fa-user"></i><span>Clients</span></router-link></li>
            </ul>
        </section>
        <!-- /.sidebar -->
    </aside>
</template>

<script>
    export default {
        props:['user'],
        name: "Menu",
        data(){
            return{

            }
        },
        created() {
            $(document).ready(() => {
                const trees = $('[data-widget="tree"]');
                trees.tree();
            });
        }
    }
</script>

<style scoped>
</style>
