<template>

</template>

<script>
    export default {
        created() {
            this.$loading(true);
            axios.post('/api/auth/logout').then(res => {
                this.$store.commit('logout');
                this.$loading(false);
                this.$router.push('/admin/login');
            }).catch(error=>{
                this.$store.commit('logout');
                this.$router.push('/admin/login');
            }).then(res=>this.$loading(false));
        }
    }
</script>

<style scoped>

</style>
