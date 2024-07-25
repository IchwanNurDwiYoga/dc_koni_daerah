<template>

    <Head :title="title" />
    <Layout :title="title">
        <div class="container">
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700">

                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="p-4">
                                        <div class="text-center">
                                            Cabang Olahraga
                                        </div>
                                    </th>
                                    <th scope="col" class="p-4">
                                        <div class="text-center">
                                            Jumlah Atlet
                                        </div>
                                    </th>
                                    <th scope="col" class="p-4">
                                        <div class="text-center">
                                            Jumlah Pelatih
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="field in data" :key="data" @click="caborDetail(field)"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer">
                                    <td class="px-4 py-3">
                                        <span class="text-md font-medium px-2 py-0.5 rounded text-black">
                                            {{ field.nama_cabor }}
                                        </span>
                                    </td>
                                    <td v-if="field.atlet <= 5">
                                        <div
                                            class="mr-2 text-xl font-medium px-2 py-0.5 rounded text-center text-red-700">
                                            {{ field.atlet < 10 ? '0' + field.atlet : field.atlet }} <sub>
                                                <small>Orang</small></sub>
                                        </div>
                                    </td>
                                    <td v-else class="px-4 py-3">
                                        <div class="mr-2 text-xl font-medium px-2 py-0.5 rounded text-center">
                                            {{ field.atlet < 10 ? '0' + field.atlet : field.atlet }} <sub>
                                                <small>Orang</small></sub>
                                        </div>
                                    </td>
                                    <td v-if="field.pelatih <= 5">
                                        <div
                                            class="mr-2 text-xl font-medium px-2 py-0.5 rounded text-center text-red-700">
                                            {{ field.pelatih < 10 ? '0' + field.pelatih : field.pelatih }} <sub>
                                                <small>Orang</small></sub>
                                        </div>
                                    </td>
                                    <td v-else class="px-4 py-3">
                                        <div class="mr-2 text-xl font-medium px-2 py-0.5 rounded text-center">
                                            {{ field.pelatih < 10 ? '0' + field.pelatih : field.pelatih }} <sub>
                                                <small>Orang</small></sub>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>
<script setup>
import Layout from '../Layouts/App.vue'
import { computed } from 'vue'
import { Head, router } from '@inertiajs/vue3'

const title = computed(() => 'Rekap Data Cabor')
const props = defineProps({
    data: Object
});

const caborDetail = (field) => {
    console.log(field.cabor_id);
    router.get('/sports/detail/' + field.cabor_id)
}

</script>