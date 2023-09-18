<template>
    <Head :title="title" />
    <Layout :title="title">
        About
    </Layout>
</template>

<script setup>
    import Layout from '../Layouts/App.vue'
    import { Head } from '@inertiajs/vue3'
    import { computed } from 'vue'

    const title = computed(() => 'Visi dan Misi')

</script>
