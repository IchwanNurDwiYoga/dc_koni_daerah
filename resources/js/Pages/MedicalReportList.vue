<template>
    <Layout :title="title">

        <Head :title="title" />
        <div class="container">
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">
                    <div
                        class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                        <div class="flex-1 flex items-center space-x-2">
                            <h5>
                                <span class="text-gray-500">Semua data pemeriksaan kesehatan: </span>
                                <span class="dark:text-white">{{ data.length }}</span>
                            </h5>
                        </div>
                    </div>
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700">
                        <div class="w-full md:w-1/2">
                            <form class="flex items-center">
                                <label for="simple-search" class="sr-only">Cari</label>
                                <div class="relative w-full">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <IconSearch class="w-5 h-5 text-gray-400" />
                                    </div>
                                    <input type="text" id="simple-search" placeholder="Cari atlet" v-model="search"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                                </div>
                            </form>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <download-excel :data="data" :fields="excelFields" type="xlsx" name="Data Atlet.xlsx"
                                class="flex items-center justify-center text-white bg-green-700 pointer-type hover:bg-green-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                Export Excel
                            </download-excel>
                            <button :disabled="filteredData.length == 0" id="filterDropdownButton"
                                data-dropdown-toggle="filterDropdown"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                type="button" :class="{
        'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
        'disabled-link': filteredData.length == 0
    }">
                                <IconFilterFilled class="w-4 h-4 mr-1.5" />
                                Opsi filter
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>
                            <div id="filterDropdown"
                                class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-80 dark:bg-gray-700 right-0">
                                <div class="flex items-center justify-between pt-2 mb-4">
                                    <h6 class="text-sm font-semibold text-black dark:text-white">
                                        Filters
                                    </h6>
                                    <div v-if="caborArray.length != 0" class="flex items-center space-x-3">
                                        <a @click="resetFilter" href="#"
                                            class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">
                                            Reset
                                        </a>
                                    </div>
                                </div>
                                <div id="accordion-flush" data-accordion="collapse"
                                    data-active-classes="text-black dark:text-white"
                                    data-inactive-classes="text-gray-500 dark:text-gray-400">
                                    <h2 id="category-heading">
                                        <button type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body" aria-expanded="true"
                                            aria-controls="category-body">
                                            <span>Cabang Olahraga</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-body" class="hidden" aria-labelledby="category-heading">
                                        <div
                                            class="py-2 font-light border-b border-gray-200 dark:border-gray-600 h-40 overflow-y-auto">
                                            <ul class="space-y-2">
                                                <li v-for="cab in cabor" class="flex items-center">
                                                    <input @change="filterByCabor(cab.nama)"
                                                        :id="`checkbox-cabor-${cab.nama}`" type="checkbox" value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                    <label for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{ cab.nama }}
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button id="filterDropdownButton" data-dropdown-toggle="filterDropdownKabupaten"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                type="button">
                                <IconFilterFilled class="w-4 h-4 mr-1.5" />
                                Filter Kondis Kesehatan
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>
                            <div id="filterDropdownKabupaten"
                                class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-80 dark:bg-gray-700 right-0">
                                <div class="flex items-center justify-between pt-2 mb-4">
                                    <h6 class="text-sm font-semibold text-black dark:text-white">
                                        Filters
                                    </h6>
                                    <div v-if="kondisiArray.length != 0" class="flex items-center space-x-3">
                                        <a @click="resetFilter" href="#"
                                            class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">
                                            Reset
                                        </a>
                                    </div>
                                </div>
                                <div id="accordion-flush" data-accordion="collapse"
                                    data-active-classes="text-black dark:text-white"
                                    data-inactive-classes="text-gray-500 dark:text-gray-400">
                                    <!-- Cabor -->
                                    <h2 id="category-heading-kondisi">
                                        <button type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body-kondisi" aria-expanded="true"
                                            aria-controls="category-body-kondisi">
                                            <span>Kondisi Kesehatan</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-body-kondisi" class="hidden"
                                        aria-labelledby="category-heading-kondisi">
                                        <div
                                            class="h-48 overflow-y-auto py-2 font-light border-b border-gray-200 dark:border-gray-600">
                                            <ul class="space-y-2">
                                                <li v-for="tipe in kondisi" class="flex items-center">
                                                    <input @change="filterByKondisi(tipe.nama)"
                                                        :id="`checkbox-event-${tipe.name}`" type="checkbox" value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                    <label for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{ tipe.nama }}
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                                                {{ perPageItem }} data per tabel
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
                                    <th scope="col" class="text-center text-[14pt] w-1/2">Nama Atlet</th>
                                    <th scope="col" class="text-center text-[14pt] w-1/2">Kesimpulan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="4" class="p-4 text-center">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{ search ? 'Atlet tidak ditemukan' : 'Tidak ada data atlet' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-for="field in filteredData" :key="field.id" @click="athleteDetail(field)"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer">
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            <!-- <img :src="field" :alt="field"
                                            class="h-8 w-auto mr-3" /> -->
                                            <div class="flex flex-col">
                                                {{ field.nama }}
                                                <small>Cabor: {{ field.cabor }}</small>
                                            </div>
                                        </div>
                                    </th>
                                    <td class="px-4 py-3 text-center">
                                        <div class="text-md font-bold flex flex-col justify-center">
                                            <div v-if="field.kesimpulan === 'Tidak Ada Data'"
                                                class="bg-gray-500 py-2 rounded-lg text-gray-200 mx-[35%]">
                                                {{ field.kesimpulan }}
                                            </div>
                                            <div v-else-if="field.kesimpulan === 'Fit'"
                                                class="bg-lime-500 py-2 rounded-lg text-gray-200 mx-[35%]">
                                                {{ field.kesimpulan }}
                                            </div>
                                            <div v-else-if="field.kesimpulan === 'Fit Dengan Catatan'"
                                                class="bg-amber-500 py-2 rounded-lg text-gray-200 mx-[35%]">
                                                {{ field.kesimpulan }}
                                            </div>
                                            <div v-else class="bg-red-500 py-2 rounded-lg text-gray-200 mx-[35%]">
                                                {{ field.kesimpulan }}
                                            </div>
                                        </div>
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
                                {{ filteredData.length ? (currentPage - 1) * perPage + 1 : 0 }} - {{ filteredData.length
        ?
        (currentPage - 1) * perPage + filteredData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ search || caborArray.length || kondisiArray.length ? totalFilteredData :
        data.length }}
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
import { Drawer, initFlowbite, Modal } from 'flowbite'
import { watch, ref, reactive, computed, onMounted } from 'vue'
import Layout from '../Layouts/App.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import {
    IconSearch,
    IconFilterFilled,
    IconChevronDown,
    IconEyeFilled,
} from '@tabler/icons-vue';
import Pagination from './Pagination.vue';



const props = defineProps({
    data: {
        type: Array,
        required: true
    },
    cabor: Array
});

onMounted(() => {
    initFlowbite()
});

const title = computed(() => {
    return 'Laporan Kesehatan'
});


const currentPage = ref(1)
const perPage = ref(5)
const search = ref('')
const totalFilteredData = ref(0)
const perPageItems = ref([5, 10, 25, 50, 100])
let caborArray = ref([])

const excelFields = ref({
    'Nama Atlet': 'nama',
    'Cabor': 'cabor',
    'Kesimpulan': 'kesimpulan'
})

const kondisiArray = ref([]);

const kondisi = ref([
    { nama: 'Fit' },
    { nama: 'Fit Dengan Catatan' },
    { nama: 'Unfit' },
    { nama: 'Tidak Ada Data' },
]);

const filterByKondisi = (kondisi) => {
    if (!kondisiArray.value.includes(kondisi)) {
        kondisiArray.value.push(kondisi)
    } else {
        const index = kondisiArray.value.indexOf(kondisi)
        if (index > -1) {
            kondisiArray.value.splice(index, 1)
        }
    }
}

const filterByCabor = (namaCabor) => {
    if (!caborArray.value.includes(namaCabor)) {
        caborArray.value.push(namaCabor)
    } else {
        const index = caborArray.value.indexOf(namaCabor)
        if (index > -1) {
            caborArray.value.splice(index, 1)
        }
    }
}

const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    // pencarian
    if (search.value && caborArray.value.length <= 0 && kondisiArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
        // cabor
    } else if (caborArray.value.length > 0 && !search.value && kondisiArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor)
        })
        totalFilteredData.value = data.length
        // kondisi
    } else if (kondisiArray.value.length > 0 && caborArray.value.length <= 0 && !search.value) {
        data = props.data.filter((item) => {
            return kondisiArray.value.includes(item.kesimpulan)
        })
        totalFilteredData.value = data.length
        // kondisi & cabor
    } else if (kondisiArray.value.length > 0 && caborArray.value.length > 0 && !search.value) {
        data = props.data.filter((item) => {
            return kondisiArray.value.includes(item.kesimpulan) && caborArray.value.includes(item.cabor)
        })
        totalFilteredData.value = data.length
        // kondisi & pencarian
    } else if (kondisiArray.value.length > 0 && caborArray.value.length <= 0 && search.value) {
        data = props.data.filter((item) => {
            return kondisiArray.value.includes(item.kesimpulan) && item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
        // cabor & pencarian
    } else if (caborArray.value.length > 0 && search.value && kondisiArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor) && item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    } else if (caborArray.value.length > 0 && search.value && kondisiArray.value.length > 0) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor) && item.nama.toLowerCase().includes(search.value.toLowerCase()) && kondisiArray.value.includes(item.kesimpulan)
        })
        totalFilteredData.value = data.length
    } else {
        data = props.data
    }
    return data.slice(start, end)
})

const totalPages = computed(() => {
    if (search.value || caborArray.value.length > 0) {
        return Math.ceil(totalFilteredData.value / perPage.value)
    } else {
        return Math.ceil(props.data.length / perPage.value)
    }
})

watch(search, () => {
    currentPage.value = 1
})

const showPage = (page) => {
    perPage.value = page
    currentPage.value = 1
    clearChecked()
}

const onPageChanged = (page) => {
    currentPage.value = page
}

const athleteDetail = (field) => {
    router.get('/athlete/detail/' + field.id_atlet)
    console.log(field);
}

const resetFilter = () => {
    caborArray.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-cabor-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
};

</script>