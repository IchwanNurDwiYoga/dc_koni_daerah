<template>
    <Head :title="title" />
        <Layout :title="title" >
            <h1>Dashboard</h1>
        </Layout>
</template>

<script setup>
    import Layout from '../Layouts/App.vue'
    import { computed } from 'vue'
    import { Head } from '@inertiajs/vue3'

    const title = computed(() => 'Dashboard')

</script>
