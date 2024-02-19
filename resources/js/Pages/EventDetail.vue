<template>
    <Head :title="title"/>
    <Layout :title="title">
        <div class="container">
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700"
                        >
                        <div class="w-full md:w-1/2">
                            <form class="flex items-center">
                                <label for="simple-search" class="sr-only">Cari</label>
                                <div class="relative w-full">
                                    <div
                                        class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"
                                        >
                                        <IconSearch class="w-5 h-5 text-gray-400" />
                                    </div>
                                    <input
                                        type="text"
                                        id="simple-search"
                                        placeholder="Cari Atlet"
                                        v-model="search"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        />
                                </div>
                            </form>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0"
                            >
                            <button
                                :disabled="filteredData.length == 0"
                                id="filterDropdownButton"
                                data-dropdown-toggle="filterDropdown"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                type="button"
                                :class="{
                                    'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
                                    'disabled-link': filteredData.length == 0
                                }"
                                >
                                <IconFilterFilled class="w-4 h-4 mr-1.5" />
                                Opsi filter
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>
                                                        <div
                                id="filterDropdown"
                                class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-80 dark:bg-gray-700 right-0"
                                >
                                <div class="flex items-center justify-between pt-2 mb-4">
                                    <h6 class="text-sm font-semibold text-black dark:text-white">
                                        Filters
                                    </h6>
                                    <div v-if="caborArray.length != 0" class="flex items-center space-x-3">
                                        <a
                                            @click="resetFilter"
                                            href="#"
                                            class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline"
                                            >
                                            Reset
                                        </a>
                                    </div>
                                </div>

                                <div
                                    id="accordion-flush"
                                    data-accordion="collapse"
                                    data-active-classes="text-black dark:text-white"
                                    data-inactive-classes="text-gray-500 dark:text-gray-400"
                                    >
                                    <!-- Category -->
                                    <h2 id="category-heading">
                                        <button
                                            type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body"
                                            aria-expanded="true"
                                            aria-controls="category-body"
                                            >
                                            <span>Cabor</span>
                                            <IconChevronDown
                                                class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon=""
                                                />
                                        </button>
                                    </h2>
                                    <div
                                        id="category-body"
                                        class="hidden"
                                        aria-labelledby="category-heading"
                                        >
                                        <div
                                            class="py-2 font-light border-b border-gray-200 dark:border-gray-600"
                                            >
                                            <ul  class="space-y-2">
                                                <li v-for="cabor in cabor" class="flex items-center">
                                                    <input
                                                        @change="filterCabor(cabor.nama)"
                                                        :id="`checkbox-event-${cabor.nama}`"
                                                        type="checkbox"
                                                        value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"
                                                        />
                                                    <label
                                                        for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100"
                                                        >
                                                        {{cabor.nama}}
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div disabled="" class="flex items-center space-x-3 w-full md:w-auto">
                            <button
                                :disabled="filteredData.length == 0"
                                id="perPageAction"
                                data-dropdown-toggle="perPageActionDropdown"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 focus:z-10 focus:ring-4 focus:ring-gray-200"
                                :class="{
                                    'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
                                    'disabled-link': filteredData.length == 0
                                }"
                                type="button"
                                >
                                    Tampilkan
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>
                            <div
                                id="perPageActionDropdown"
                                class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600"
                                >
                                <ul
                                    class="py-1 text-sm text-gray-700 dark:text-gray-200"
                                    aria-labelledby="perPageAction"
                                    >
                                    <li v-for="perPageItem in perPageItems" :key="perPageItem">
                                        <a
                                            type="button"
                                            href="#"
                                            class=" block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                            @click="showPage(perPageItem)"
                                            >
                                            {{perPageItem}} data per tabel
                                        </a>
                                    </li>
                                </ul>
                                <div class="py-1">
                                    <a
                                        href="#"
                                        class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white"
                                        @click="perPage = data.length"
                                        >
                                        Semua
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table
                            class="w-full text-sm text-left text-gray-500 dark:text-gray-400"
                            >
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"
                                >
                                <tr>
                                    <th scope="col" class="p-4">
                                        <div class="flex items-center">
                                            <input
                                                :disabled="data.length == 0"
                                                id="checkbox-all"
                                                type="checkbox"
                                                @change="checkAll(this)"
                                                class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                                />
                                            <label for="checkbox-all" class="sr-only">checkbox</label>
                                        </div>
                                    </th>
                                    <th scope="col" class=" p-4">Atlet</th>
                                    <th scope="col" class=" p-4">Cabor</th>
                                    <th scope="col" class=" p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td class="p-4 text-center" colspan="5">
                                        <span  class="text-gray-400 dark:text-gray-300">
                                            {{search ? 'Peserta tidak ditemukan' : 'Tidak ada data peserta dalam event ini'}}
                                        </span>
                                    </td>
                                </tr>
                                <tr
                                    v-for="field in filteredData"
                                    :key="field.id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700"
                                    >
                                    <td class="p-4 w-4">
                                        <div class="flex items-center">
                                            <input
                                                :id="`checkbox-table-search-${field.id}`"
                                                type="checkbox"
                                                @click="handleCheckboxClick($event, field.id)"
                                                class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                                />
                                            <label
                                                :for="`checkbox-table-search-${field.id}`"
                                                class="sr-only">
                                                checkbox
                                            </label>
                                        </div>
                                    </td>

                                    <th
                                        scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center mr-3">
                                                {{field.nama_peserta}}
                                        </div>
                                    </th>
                                    <td
                                        scope="row"
                                        >
                                        <div class="flex items-center mr-3">
                                                {{field.nama_cabor}}
                                        </div>
                                    </td>
                                    
                                    <td
                                        class=" px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center space-x-4">
                                            <button
                                                @click="atletDetail(field)"
                                                id="btn-drawer-preview"
                                                type="button"
                                                aria-controls="drawer-read-product-advanced"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                                >
                                                <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                Preview
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <nav
                        class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                        aria-label="Table navigation"
                        >
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            Menampilkan
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ filteredData.length?(currentPage - 1) * perPage + 1 : 0 }} - {{ filteredData.length ? (currentPage - 1) * perPage + filteredData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ search || caborArray.length  ? totalFilteredData : data.length}}
                            </span>
                            data
                        </span>
                        <Pagination
                            :totalPages="totalPages"
                            :perPage="perPage"
                            :currentPage="currentPage"
                            @pageChanged="onPageChanged"
                            />
                    </nav>
                </div>
            </div>
        </div>
    </Layout>
</template>
<script setup>
import { Drawer, initFlowbite, Modal } from 'flowbite'
import Layout from '../Layouts/App.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch, onMounted, reactive } from 'vue';
import Pagination from './Pagination.vue';
import {
    IconInfoCircle,
    IconSearch,
    IconPlus,
    IconFilterFilled,
    IconChevronDown,
    IconEdit,
    IconEyeFilled,
    IconTrash,
    IconX,
    IconMapPinFilled,
} from '@tabler/icons-vue';

const props = defineProps({
    data: Object,
    event: {
        type: Array,
        required: true 
    },
    cabor: Object
})

onMounted(() => {
    initFlowbite()
})

const title = computed(() => {
    return 'Detail Event '+props.event[0].nama
});

const selectedData = ref({})
const isDestroyed = ref(false)
const idCheckedArray = ref([])
const checkedAll = ref(false)
const currentPage = ref(1)
const perPage = ref(5)
const search = ref('')
const totalFilteredData = ref(0)
const perPageItems = ref([5, 10, 25, 50, 100])
const caborArray = ref([])
const modal = ref(null)
const drawer = ref(null)


const atletDetail = (field) => {
    router.get('/athlete/detail/'+field.atlet_id);
}

watch(search, () => {
    currentPage.value = 1
    clearChecked()
})

const clearChecked = () => {
    checkedAll.value = false
    idCheckedArray.value = []

    const checkboxAll = document.querySelector('#checkbox-all')
    checkboxAll.checked = false

    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-table-search-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

const showPage = (page) => {
    perPage.value = page
    currentPage.value = 1
    clearChecked()
}

const onPageChanged = (page) => {
    currentPage.value = page
    clearChecked()
}

const form = reactive({
    event: '',
    atlet_id: '',
})

const filterCabor = (cabor) => {
    if(!caborArray.value.includes(cabor)){
        caborArray.value.push(cabor)
    }else{
        const index = caborArray.value.indexOf(cabor)
        if (index > -1) {
            caborArray.value.splice(index, 1)
        }
    }
}

const initDrawer = (targetEl) => {
    isDestroyed.value = false
    drawer.value = new Drawer(targetEl, {
        backdrop: true,
        backdropClass: 'bg-gray-900 bg-opacity-50',
        transition: 'transform',
        onShow: () => {
        },
        onHide: () => {
        },
    })
    return drawer.value
}

const initModal = (targetEl) => {
    isDestroyed.value = false
    modal.value = new Modal(targetEl, {
        backdropClass: 'bg-gray-900 bg-opacity-50',
        closable: false,
        onShow: () => {
        },
        onHide: () => {
        },
    })
    return modal.value
}

const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    if (search.value && caborArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return item.nama_peserta.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }
    else if (caborArray.value.length > 0 && !search.value) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.nama_cabor)
        })
        totalFilteredData.value = data.length
    }else if(caborArray.value.length > 0 && search.value){
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.nama_cabor) && item.nama_peserta.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }
    else {
        data = props.data
    }
    return data.slice(start, end)
})

const totalPages = computed(() => {
    if (search.value || caborArray.value.length > 0) {
        return Math.ceil(totalFilteredData.value / perPage.value)
    }else {
        return Math.ceil(props.data.length / perPage.value)
    }
})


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

</style>