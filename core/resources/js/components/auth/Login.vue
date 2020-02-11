<template>
    <div class="login-box" >
        <div class="login-logo">
            <a href="../../index2.html"><b>Admin</b>LTE</a>
        </div>
        <!-- /.login-logo -->
        <div class="login-box-body">
            <p class="login-box-msg">Sign in to start your session</p>

            <form @submit.prevent="login"  method="post">
                <div class="form-group has-feedback">
                    <input type="email" required v-model="email" class="form-control" placeholder="Email">
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="password" required v-model="password" class="form-control" placeholder="Password">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <div class="row">
                    <div class="col-xs-0">
                        <div class="checkbox icheck">
                        </div>
                    </div>
                    <!-- /.col -->
                    <div class="col-xs-12">
                        <button type="submit" class="btn btn-primary btn-block btn-flat">Login</button>
                    </div>
                    <!-- /.col -->
                </div>
            </form>
        </div>
        <!-- /.login-box-body -->
    </div>
</template>

<script>
    export default {
        data(){
            return{
                email:'',
                password:''
            }
        },
        methods:{
            login(){
                this.$loading(true);
                axios.post('/api/auth/login',{email:this.email,password:this.password}).then(res=>{
                    this.$store.commit('setUser',res.data.user);
                    this.$store.commit('setAccessToken',res.data.access_token);
                    this.$router.push({name:'app'})
                }).catch(error=>toastr.error('invalid credential')).then(res=>{
                    this.$loading(false);
                });
            }
        }
    }
</script>

<style >
    .skin-blue{
        background: #d2d6de !important;
    }
</style>