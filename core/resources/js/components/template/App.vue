<template>
    <div class="wrapper">

        <template-header :user="user"></template-header>
        <!-- =============================================== -->

        <!-- Left side column. contains the sidebar -->
        <menu-item :user="user"></menu-item>

        <!-- =============================================== -->

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Main content -->
            <router-view></router-view>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <div class="pull-right hidden-xs">
                <b>Version</b> 2.4.13
            </div>
            <strong>Copyright &copy; 2014-2019 <a href="https://adminlte.io">AdminLTE</a>.</strong> All rights
            reserved.
        </footer>

    </div>
</template>

<script>
    import templateHeader from './Header'
    import MenuItem from './Menu'
    export default {
        components:{ templateHeader,MenuItem},
        data(){
            return {
                user:this.$store.getters.user
            }
        },
        created() {
            var that=this;
            window.axios.defaults.headers.common['Authorization'] = 'Bearer '+this.$store.getters.access_token;
            window.axios.interceptors.response.use(function (response) {
                // Do something with response data
                return response;
            }, function (error) {
                if(error.response) {
                    if (error.response.status === 400) {
                        that.$store.commit('logout');
                        that.$router.push('/admin/login');
                    }
                }
                return Promise.reject(error);
            });
        }
    }
</script>

<style scoped>

</style>
