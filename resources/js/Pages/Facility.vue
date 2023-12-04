<template>
    <Head :title="title" />
    <Layout :title="title">
        Test
    </Layout>
</template>

<script setup>
    import { Drawer, initFlowbite, Modal } from 'flowbite'
    import { watch, ref, reactive, computed, onMounted } from 'vue'
    import Layout from '../Layouts/App.vue'
    import { Head, router, useForm } from '@inertiajs/vue3'
    import PhotoUploader from './PhotoUploader.vue';
    import Pagination from './Pagination.vue';


    onMounted(() => {
        initFlowbite()
    })

    const title = computed(() => {
        return 'Sarana dan Prasarana'
    })
</script>

<style>
</style>
