<template>

    <Head :title="title" />
    <Layout :title="title">
        <div class="container">
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">
                    <div
                        class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                        <div class="flex-1 flex items-center space-x-2">
                            <h5>
                                <span class="text-gray-500">Semua Log: </span>
                                <span class="dark:text-white">{{data.length}}</span>
                            </h5>
                        </div>
                    </div>
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700">
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <div disabled="" class="flex items-center space-x-3 w-full md:w-auto">
                                <button :disabled="filteredData.length == 0" id="perPageAction"
                                    data-dropdown-toggle="perPageActionDropdown"
                                    class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 focus:z-10 focus:ring-4 focus:ring-gray-200"
                                    :class="{
                                        'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
                                        'disabled-link': filteredData.length == 0
                                    }" type="button">
                                    Tampilkan
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>
                                <div id="perPageActionDropdown"
                                    class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">
                                    <ul class="py-1 text-sm text-gray-700 dark:text-gray-200"
                                        aria-labelledby="perPageAction">
                                        <li v-for="perPageItem in perPageItems" :key="perPageItem">
                                            <a type="button" href="#"
                                                class=" block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                                @click="showPage(perPageItem)">
                                                {{perPageItem}} data per tabel
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="py-1">
                                        <a href="#"
                                            class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white"
                                            @click="perPage = data.length">
                                            Semua
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="p-4" >Tanggal</th>
                                    <th scope="col" class="p-4" >User Name</th>
                                    <!-- <th scope="col" class="p-4" >Description</th> -->
                                    <th scope="col" class="p-4" >Subject Type</th>
                                    <th scope="col" class="p-4" >Event</th>
                                    <th scope="col" class="p-4" >Subject ID</th>
                                    <th scope="col" class="p-4" >Causer Type</th>
                                    <th scope="col" class="p-4" >Causer ID</th>
                                    <th scope="col" class="p-4">Changes</th>
                                </tr>
                            
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="4" class="p-4 text-center">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{'Tidak ada data'}}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-for="field in filteredData" :key="field.id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white bg-gray-50">
                                        <div class="flex flex-col text-right">
                                            <div class="">
                                                {{ dateFormat(field.created_at) }}
                                            </div>
                                            <div class="text-[8pt]">
                                                {{ timeFormat(field.created_at) }}
                                            </div>
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col">
                                            <span class="font-medium rounded text-black">
                                                {{field.user.name}}
                                            </span>
                                            <div class="flex flex-row items-center">
                                                <div class="">Deskripsi</div>
                                                <div class=""> : </div>
                                                <div v-if="field.description === 'created'" class="bg-lime-700 text-white font-semibold px-2 ml-1 rounded-md pb-0.5">{{ field.description }}</div>
                                                <div v-else-if="field.description === 'updated'" class="bg-yellow-300 text-black font-semibold px-2 ml-1 rounded-md pb-0.5">{{ field.description }}</div>
                                                <div v-else-if="field.description === 'deleted'" class="bg-rose-600 text-white font-semibold px-2 ml-1 rounded-md pb-0.5">{{ field.description }}</div>
                                                <div v-else class="bg-gray-400 text-white font-semibold px-2 ml-1 rounded-md pb-0.5">{{ field.description }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium rounded">
                                            {{field.subject_type}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{field.event}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{field.subject_id}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{field.causer_type}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{field.causer_id}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ field.properties }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                        aria-label="Table navigation">
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            Menampilkan
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ filteredData.length?(currentPage - 1) * perPage + 1 : 0 }} - {{ filteredData.length ?
                                (currentPage - 1) * perPage + filteredData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{  data.length}}
                            </span>
                            data
                        </span>
                        <Pagination :totalPages="totalPages" :perPage="perPage" :currentPage="currentPage"
                            @pageChanged="onPageChanged" />
                    </nav>
                </div>
            </div>
        </div>
    </Layout>
</template>

<script setup>
import { watch, ref, reactive, computed, onMounted } from 'vue'
import Layout from '../Layouts/App.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import {
    IconChevronDown,
} from '@tabler/icons-vue';
import Pagination from './Pagination.vue';

const props = defineProps({
    data: {
        type: Array,
        required: true
    },
})

const title = computed(() => {
    return 'Users Log Activities'
})

const idCheckedArray = ref([])
const currentPage = ref(1)
const perPage = ref(20)
const perPageItems = ref([5, 10, 25, 50 , 100])
const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
        data = props.data
    return data.slice(start, end)
})

const totalPages = computed(() => {
        return Math.ceil(props.data.length / perPage.value)
})

const showPage = (page) => {
    perPage.value = page
    currentPage.value = 1
}

const onPageChanged = (page) => {
    currentPage.value = page
};


const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric', hours:'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options)
};

const timeFormat = (time) => {
    const times = new Date(time)
    if (times.getMinutes() < 10) {
        return `${times.getHours()}:0${times.getMinutes()}`
        }
    return `${times.getHours()}:${times.getMinutes()}`
}

</script>

<style scoped>
.overlayed{
    @apply absolute top-0 right-0 left-0 bottom-0 w-full block;
}

.pointer-type {
    cursor: pointer;
}

.disabled-link {
    pointer-events: none; /* Mencegah tautan diklik */
    color: #ccc; /* Ganti warna untuk menunjukkan non-interactivity */
    cursor: not-allowed; /* Ganti kursor saat hover */
}

.tooltip {
            position: relative;
            display: inline-block;
        }

        /* Teks tooltip */
        .tooltip .tooltiptext {
            visibility: hidden;
            width: 120px;
            background-color: #555;
            color: #fff;
            text-align: center;
            padding: 5px 0;
            border-radius: 6px;
            /* Posisikan teks tooltip - lihat contoh di bawah! */
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            margin-left: -60px; /* Untuk mengatur posisi di tengah */
            /* Animasi muncul (fade in) tooltip */
            opacity: 0;
            transition: opacity 0.3s;
        }

        /* Panah tooltip */
        .tooltip .tooltiptext::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: #555 transparent transparent transparent;
        }

        /* Tampilkan teks tooltip saat mengarahkan mouse ke container tooltip */
        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }

</style>
