<template>

    <Head :title="title" />
    <Layout :title="title">
        <div class="container">
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">

                    <!-- total data count section -->
                    <div
                        class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                        <div class="flex-1 flex items-center space-x-2">
                            <h5>
                                <span class="text-gray-500">Total Hasil: </span>
                                <span class="dark:text-white">{{ data.data.length }}</span>
                            </h5>
                        </div>
                    </div>
                    <!-- total data count section end -->
                    <!-- functional bar -->
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700">
                        <!-- search bar section start -->
                        <div class="w-full md:w-1/2">
                            <form class="flex items-center">
                                <label for="simple-search" class="sr-only">Cari</label>
                                <div class="relative w-full">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <IconSearch class="w-5 h-5 text-gray-400" />
                                    </div>
                                    <input type="text" id="simple-search" placeholder="Cari jadwal berdasarkan Event"
                                        v-model="search" required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                                </div>
                            </form>
                        </div>
                    </div>
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0  mx-4 py-4 border-t dark:border-gray-700">

                        <!-- search bar section start -->
                        <div class="w-full md:w-1/4">
                            <form class="flex items-center">
                                <label for="simple-search-tanggal" class="sr-only">Cari</label>
                                <div class="relative w-full">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <IconSearch class="w-5 h-5 text-gray-400" />
                                    </div>
                                    <input type="date" id="simple-search-tanggal"
                                        placeholder="Cari jadwal berdasarkan tanggal" v-model="tanggal" required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                                </div>
                            </form>
                        </div>
                        <!-- search bar section start end -->
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <!-- add new venue event section start -->

                            <!-- add new venue event section start end -->

                            <!-- export venue list to excel section -->
                            <!-- <download-excel :data="data" :fields="excelFields" type="xlsx" name="Venue Event List.xlsx"
                                class="flex items-center justify-center text-white bg-green-700 pointer-type hover:bg-green-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800 cursor-pointer">
                                Export Excel
                            </download-excel> -->
                            <!-- export venue list to excel section end -->

                            <!-- filter jadwal list by cabor name section -->
                            <button id="filterDropdownButton" data-dropdown-toggle="filterDropdown"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                type="button" :class="{
        'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
    }">
                                <IconFilterFilled class="w-4 h-4 mr-1.5" />
                                Filter Cabor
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
                                    <!-- Category -->
                                    <h2 id="category-heading">
                                        <button type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body" aria-expanded="true"
                                            aria-controls="category-body">
                                            <span>Cabor</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-body" class="hidden" aria-labelledby="category-heading">
                                        <div
                                            class="py-2 font-light border-b border-gray-200 dark:border-gray-600 h-40 overflow-y-auto">
                                            <ul class="space-y-2">
                                                <li v-for="item in cabor" class="flex items-center">
                                                    <input @change="filterByCabor(item.nama)"
                                                        :id="`checkbox-cabor-${item.nama}`" type="checkbox" value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                    <label :for="`checkbox-cabor-${item.nama}`"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{ item.nama }}
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- filter jadwal list by cabor name section end -->

                            <!-- filter jadwal list by provinsi name section -->
                            <button id="filterDropdownButton" data-dropdown-toggle="filterDropdownProvinsi"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                type="button" :class="{
        'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
    }">
                                <IconFilterFilled class="w-4 h-4 mr-1.5" />
                                Filter Provinsi
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>
                            <div id="filterDropdownProvinsi"
                                class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-80 dark:bg-gray-700 right-0">
                                <div class="flex items-center justify-between pt-2 mb-4">
                                    <h6 class="text-sm font-semibold text-black dark:text-white">
                                        Filters
                                    </h6>
                                    <div v-if="provinsiArray.length != 0" class="flex items-center space-x-3">
                                        <a @click="resetFilter" href="#"
                                            class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">
                                            Reset
                                        </a>
                                    </div>
                                </div>

                                <div id="accordion-flush" data-accordion="collapse"
                                    data-active-classes="text-black dark:text-white"
                                    data-inactive-classes="text-gray-500 dark:text-gray-400">
                                    <!-- Category -->
                                    <h2 id="category-heading">
                                        <button type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-provinsi" aria-expanded="true"
                                            aria-controls="category-provinsi">
                                            <span>Provinsi</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-provinsi" class="hidden" aria-labelledby="category-heading">
                                        <div
                                            class="py-2 font-light border-b border-gray-200 dark:border-gray-600 h-40 overflow-y-auto">
                                            <ul class="space-y-2">
                                                <li v-for="item in province" class="flex items-center">
                                                    <input @change="filterByProvinsi(item)"
                                                        :id="`checkbox-provinsi-${item}`" type="checkbox" value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                    <label :for="`checkbox-provinsi-${item}`"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{ item }}
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- filter jadwal list by provinsi name section end -->
                            <!-- show data setting section -->
                            <div disabled="" class="flex items-center space-x-3 w-full md:w-auto">
                                <button id="perPageAction" data-dropdown-toggle="perPageActionDropdown"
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
                                            @click="perPage = data.data.length">
                                            Semua
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- show data setting section end -->
                            <download-excel :data="filteredData" :fields="excelFields" type="xlsx"
                                name="Rekap Hasil Pertandingan.xlsx"
                                class="flex items-center justify-center text-white bg-green-700 pointer-type hover:bg-green-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                Export Excel
                            </download-excel>

                            <!-- <button @click="createModal"
                                v-if="$page.props.user.permissions.includes('jadwalPertandingan.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah jadwal pertandingan
                            </button> -->

                        </div>
                    </div>
                    <!-- functional bar end-->
                    <div class="relative overflow-x-auto w-full shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th rowspan="2" scope="col" class="p-4 text-center">Hari/Tanggal/Waktu</th>
                                    <!-- <th rowspan="2" scope="col" class="p-4 text-center">Cabor</th> -->
                                    <th rowspan="2" scope="col" class="p-4 text-center">Atlet</th>
                                    <th rowspan="2" scope="col" class="p-4 text-center">Nomor/Kelas/Kegiatan</th>
                                    <th rowspan="2" scope="col" class="p-4 text-center">Babak</th>
                                    <th rowspan="2" scope="col" class="p-4 text-center">Lokasi</th>
                                    <th rowspan="2" scope="col" class="p-4 text-center">Hasil</th>
                                    <th colspan="3" scope="col" class="p-4 text-center">Medali</th>
                                </tr>
                                <tr>
                                    <th>Emas</th>
                                    <th>Perak</th>
                                    <th>Perunggu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="15" class="p-4 text-center">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{ search ? 'Atlet tidak ditemukan' : 'Tidak ada data venue event' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-for="field in filteredData" :key="field.id"
                                    class="odd:bg-slate-50 border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3">
                                        <div class="">
                                            {{ dateFormat(field.tanggal) }}
                                        </div>
                                        <div class="">
                                            {{ field.cabor }}
                                        </div>
                                    </td>
                                    <!-- <td class="px-4 py-3 text-xs">
                                        {{ field.cabor }}
                                    </td> -->
                                    <td class="px-4 py-3">
                                        <table v-if="field.atlet.length != 0">
                                            <tr class="odd:bg-slate-100" v-for="item in field.atlet">
                                                <div class="p-2 text-xs">
                                                    {{ item }}
                                                </div>
                                            </tr>
                                        </table>
                                        <div v-else class="text-center">Data atlet belum ditambahkan</div>
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        {{ field.nomor }}
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        {{ field.babak }}
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        {{ field.venue }}-{{ field.provinsi }}
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        {{ field.satuan }}-{{ field.hasil }}
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-yellow-300">
                                        {{ field.medali === 'Emas' ? 1 : 0 }}
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-gray-400">
                                        {{ field.medali === 'Perak' ? 1 : 0 }}
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-orange-500">
                                        {{ field.medali === 'Perunggu' ? 1 : 0 }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="6" class="text-center text-xl font-bold">Total</td>
                                    <td class="text-center font-bold text-yellow-300">{{ totalMedali.emas }}</td>
                                    <td class="text-center font-bold text-gray-400">{{ totalMedali.perak }}</td>
                                    <td class="text-center font-bold text-orange-500">{{ totalMedali.perunggu }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                        aria-label="Table navigation">
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            Menampilkan
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ filteredData.length ? (currentPage - 1) * perPage + 1 : 0 }} - {{
        filteredData.length ?
            (currentPage - 1) * perPage + filteredData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ search || tanggal || caborArray.length || provinsiArray.length ? totalFilteredData :
        data.data.length }}
                            </span>
                            data
                        </span>
                        <Pagination :totalPages="totalPages" :perPage="perPage" :currentPage="currentPage"
                            @pageChanged="onPageChanged" />
                    </nav>
                    <!-- table section end -->

                    <!-- delete hasil modal confirmation section -->
                    <div id="delete-hasil-modal" tabindex="-1"
                        class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative w-full h-auto max-w-md max-h-full">
                            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                <button type="button" @click="closeModal()"
                                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white">
                                    <IconX class="w-5 h-5" />
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-6 text-center">
                                    <IconInfoCircle class="w-16 h-16 mx-auto text-gray-400" />
                                    <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                                        Apakah anda yakin menghapus hasil pertandingan cabor
                                        <b>{{ selectedData.cabor?.nama }}</b>
                                        tanggal <b>{{ dateFormat(selectedData.jadwal?.tanggal) }}</b>
                                        nomor <b>{{ selectedData.nomor?.nomor }} - {{ selectedData.nomor?.gender != null ?
        selectedData.nomor?.gender : '' }}</b>
                                        dengan hasil <b>{{ selectedData.satuan }}:{{ selectedData.hasil }}</b>?
                                    </h3>
                                    <button @click="deleteDataHasil(selectedData.id)" type="button"
                                        class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">
                                        Ya, saya yakin
                                    </button>
                                    <button @click="closeModal()" type="button"
                                        class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                        Tidak, batalkan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- delete hasil modal confirmation section end -->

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
    IconAlertTriangle,
    IconPower,
    IconBuildingStadium,
    IconUserPlus,
    IconAlertCircleFilled
} from '@tabler/icons-vue';
import PhotoUploader from './PhotoUploader.vue';
import Pagination from './Pagination.vue';
import axios from 'axios'

const props = defineProps({
    data: {
        type: Array,
        required: true
    },
    cabor: Array,
    totalMedali: Object,
    event: Array
})

onMounted(() => {
    initFlowbite()
    getProvince()
})

const getProvince = () => {
    axios.get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
        .then((response) => {
            provinsi.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

const getCity = (nama) => {
    let idProvinsi = ''
    provinsi.value.forEach((item) => {
        if (item.name == nama) {
            idProvinsi = item.id
        }
    })


    form.kabupaten = ''
    selectedData.value.kabupaten = ''
    axios.get(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${idProvinsi}.json`)
        .then((response) => {
            kota.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

const eventSelected = ref({})
const nomorPertandingan = ref({})
const venueSelected = ref({})

const eventChange = (item) => {
    console.log();
    eventSelected.value = item
    form.cabor_id = ''
    venueSelected.value = ''
    form.venue_id = ''
    selectedDataToUpdate.value.nomor_id = ''

}

const nomorChange = () => {
    form.nomor_pertandingan_baru = ''
    form.gender = ''
}

const caborSelected = ref('')
const atlet = ref([]);
const selectedAtlet = ref([])


const caborChange = (item) => {
    axios.get(`/getNomorPertandingan/${eventSelected.value}/${item}`)
        .then((response) => {
            nomorPertandingan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

    axios.get(`/peserta-event-cabor/${item}`)
        .then((response) => {
            atlet.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

    venueSelected.value = ''
    form.venue_id = ''
    form.nomor_pertandingan_id = ''
}

const venueChange = (id) => {

    axios.get(`/venue-event/${id}`)
        .then((response) => {
            venueSelected.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

const title = computed(() => {
return 'Hasil Pertandingan'
})

const selectedData = ref({})
const drawer = ref(null)
const modal = ref(null)
const isDestroyed = ref(false)
const idCheckedArray = ref([])
const checkedAll = ref(false)
const currentPage = ref(1)
const perPage = ref(5)
const search = ref('')
const tanggal = ref('')
const totalFilteredData = ref(0)
const perPageItems = ref([5, 10, 25, 50, 100])
const isPhotoRemoved = ref(false)
const isPhotoKtpRemoved = ref(false)
const editedPhoto = ref(null)
const editedPhotoFile = ref(null)
const atletNama = ref('')
const daftarAtletTerpilih = ref([])

let editedData = useForm({
    nama: '',
    nik: '',
    email: '',
    nomor_hp: '',
    alamat: '',
    foto: '',
    cabor_id: '',
})
let caborArray = ref([])
let provinsiArray = ref([])
const selectedCaborData = ref({})

const provinsi = ref([
    'ACEH',
    'SUMATERA UTARA'
])
const kota = ref([])

const excelFields = ref({
    'Hari/Tanggal/Waktu': 'tanggal',
    'Cabor':'cabor',
    'Atlet': {
        callback: (row) => {
            if (row.atlet) {
                return row.atlet.toString()
            }else{
                return ""
            }
        }
    },
    'Nomor': 'nomor',
    'Babak': 'babak',
    'Lokasi': 'venue',
    'Provinsi': 'provinsi',
    'Hasil': 'hasil',
    'Satuan': 'satuan',
    'Emas': {
        callback: (row) => {
            if (row.medali == 'Emas')
                return '1'
            else
        return '0'
        }
    },
    'Perak': {
        callback: (row) => {
            if (row.medali == 'Perak')
                return '1'
            else
        return '0'
        }
    },
    'Perunggu': {
        callback: (row) => {
            if (row.medali == 'Perunggu')
                return '1'
            else
        return '0'
        }
    },

})


const eventItems = computed(() => {
    const items = props.event
    return isAlleventShowed.value ? items : items.slice(0, 3)
})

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

const province = ref([
    'ACEH',
    'Sumatera Utara'
])

const filterByProvinsi = (namaProvinsi) => {
    console.log(namaProvinsi);
    if (!provinsiArray.value.includes(namaProvinsi)) {
        provinsiArray.value.push(namaProvinsi)
    } else {
        const index = provinsiArray.value.indexOf(namaProvinsi)
        if (index > -1) {
            provinsiArray.value.splice(index, 1)
        }
    }
}

const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = [];
    // hanya pencarian event
    if (search.value && caborArray.value.length <= 0 && provinsiArray.value.length <= 0 && !tanggal.value) {
        data = props.data.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase());
        })
        totalFilteredData.value = data.length
    }

    // pencarian + cabor
    else if (search.value && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && !tanggal.value) {
        data = props.data.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && caborArray.value.includes(item.cabor);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + provinsi
    else if (search.value && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && !tanggal.value) {
        data = props.data.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && provinsiArray.value.includes(item.provinsi);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + tanggal
    else if (search.value && caborArray.value.length <= 0 && provinsiArray.value.length <= 0 && tanggal.value) {
        data = props.data.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && item.tanggal.includes(tanggal.value);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + cabor + provinsi
    else if (search.value && caborArray.value.length > 0 && provinsiArray.value.length > 0 && !tanggal.value) {
        data = props.data.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && caborArray.value.includes(item.cabor) && provinsiArray.value.includes(item.provinsi);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + cabor + provinsi
    else if (search.value && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && tanggal.value) {
        data = props.data.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && caborArray.value.includes(item.cabor) && item.tanggal.includes(tanggal.value);
        })
        totalFilteredData.value = data.length
    }

    // cabor + provinsi + tanggal
    else if (!search.value && caborArray.value.length > 0 && provinsiArray.value.length > 0 && tanggal.value) {
        data = props.data.data.filter((item) => {
            return caborArray.value.includes(item.cabor) && provinsiArray.value.includes(item.provinsi) && item.tanggal.includes(tanggal.value);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + cabor + provinsi + tanggal
    else if (search.value && caborArray.value.length > 0 && provinsiArray.value.length > 0 && tanggal.value) {
        data = props.data.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && caborArray.value.includes(item.cabor) && provinsiArray.value.includes(item.provinsi) && item.tanggal.includes(tanggal.value);
        })
        totalFilteredData.value = data.length
    }

    // hanya cabor
    else if (!search.value && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && !tanggal.value) {
        data = props.data.data.filter((item) => {
            return caborArray.value.includes(item.cabor)
        })
        totalFilteredData.value = data.length
    }

    // cabor + provinsi
    else if (!search.value && caborArray.value.length > 0 && provinsiArray.value.length > 0 && !tanggal.value) {
        data = props.data.data.filter((item) => {
            return caborArray.value.includes(item.cabor) && provinsiArray.value.includes(item.provinsi)
        })
        totalFilteredData.value = data.length
    }

    // cabor + tanggal
    else if (!search.value && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && tanggal.value) {
        data = props.data.data.filter((item) => {
            return caborArray.value.includes(item.cabor) && item.tanggal.includes(tanggal.value)
        })
        totalFilteredData.value = data.length
    }

    // hanya provinsi
    else if (!search.value && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && !tanggal.value) {
        data = props.data.data.filter((item) => {
            return provinsiArray.value.includes(item.provinsi)
        })
        totalFilteredData.value = data.length
    }

    // provinsi + tanggal
    else if (!search.value && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && tanggal.value) {
        data = props.data.data.filter((item) => {
            return provinsiArray.value.includes(item.provinsi) && item.tanggal.includes(tanggal.value)
        })
        totalFilteredData.value = data.length
    }

    // hanya tanggal
    else if (!search.value && caborArray.value.length <= 0 && provinsiArray.value.length <= 0 && tanggal.value) {
        data = props.data.data.filter((item) => {
            return item.tanggal.includes(tanggal.value);
        })
        totalFilteredData.value = data.length
    }
    else {
        data = props.data.data
    }
    return data.slice(start, end)
})

const totalPages = computed(() => {
    if (search.value || caborArray.value.length > 0) {
        return Math.ceil(totalFilteredData.value / perPage.value)
    } else {
        return Math.ceil(props.data.data.length / perPage.value)
    }
})

const filteredAtlet = computed(() => {
    return atlet.value.filter((item) => {
        return item.nama_atlet.toLowerCase()
    })
})

const changeAtlet = (event, item) => {
    event.preventDefault()
    form.atlet = item.id_atlet
    atletNama.value = item.nama_atlet
    const dropdown = document.querySelector('#dropdownSearch3')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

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
    event_id: '',
    cabor_id: '',
    venue_id: '',
    atlet_id: '',
    nomor_pertandingan_id: '',
    nomor_pertandingan_baru: '',
    provinsi: '',
    kabupaten: '',
    alamat_lengkap_pertandingan: '',
    tanggal: '',
    jam_mulai: '',
    jam_selesai: '',
    babak: '',
    pertandingan: '',

})

const initDrawer = (targetEl) => {
    isDestroyed.value = false
    drawer.value = new Drawer(targetEl, {
        backdrop: true,
        backdropClass: 'bg-gray-900 bg-opacity-50',
        transition: 'transform',
        onShow: () => {
        },
        onHide: () => {
            fotoSize.value = 0
            fotoKTPSize.value = 0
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
            fotoSize.value = 0
            fotoKTPSize.value = 0
        },
    })
    return modal.value
}

const createModal = () => {
    const targetEl = document.querySelector('#create-product-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const deleteModal = (field) => {
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#delete-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const deleteHasilModal = (field) => {
    closeModal()
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#delete-hasil-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const closeModal = () => {
    fotoSize.value = 0
    fotoKTPSize.value = 0
    modal.value.hide()
    isDestroyed.value = true
    if (Object.keys(form).length > 0) {
        Object.keys(form).forEach((key) => {
            form[key] = ''
            selectedAtlet.value = ''
            daftarAtletTerpilih.value = ''
        })
    }
    if (Object.keys(formHasilPertandingan).length > 0) {
        Object.keys(formHasilPertandingan).forEach((key) => {
            formHasilPertandingan[key] = ''
            selectedData.value = ''
        })
    }
    kota.value = []
}

const previewToUpdateDrawer = (field) => {
    closeDrawer()
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

let selectedDataToUpdate = ref({})

const updateModal = (field) => {

    axios.get(`/getNomorPertandingan/${field.event.id}/${field.cabor.id}`)
        .then((response) => {
            nomorPertandingan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
    selectedDataToUpdate.value = Object.assign({}, field)
    selectedDataToUpdate.value.nama_event = field.event.nama
    selectedDataToUpdate.value.event_id = field.event.id
    selectedDataToUpdate.value.cabor_id = field.cabor.id
    selectedDataToUpdate.value.nomor_id = field.nomor.id
    selectedDataToUpdate.value.nomor_id = field.nomor.id
    selectedDataToUpdate.value.venue_id = field.id
    // daftarAtletTerpilih.value = field.atlet_id
    // selectedDataToUpdate.value.nomor = field.nomor.nomor

    const targetEl = document.querySelector('#update-product-modal')
    const drawer = initModal(targetEl)
    drawer.show()
}

const closeDrawer = () => {
    isDestroyed.value = true
    isPhotoRemoved.value = false
    isPhotoKtpRemoved.value = false
    selectedData.value = Object.assign({}, {})
    drawer.value.hide()
}

const fotoSize = ref(0);
const fotoKTPSize = ref(0);

const resetFotoSize = () => {
    fotoSize.value = 0
    form.foto = ''
    form.fotoFile = ''
    editedPhoto.value = ''
    editedPhotoFile.value = ''

}

const resetKTPFotoSize = () => {
    fotoKTPSize.value = 0
    form.foto_ktp = ''
    form.foto_ktpFile = ''
}

const upFoto = (event) => {
    form.foto = event.value[0]
    form.fotoFile = event.value
    fotoSize.value = event.value[0].size
}

const editFoto = (event) => {
    editedPhoto.value = event.value[0]
    editedPhotoFile.value = event.value
    fotoSize.value = event.value[0].size

}

const editData = () => {

    editedData = {
        event_id: selectedDataToUpdate.value.event_id,
        cabor_id: selectedDataToUpdate.value.cabor_id,
        nomor_id: selectedDataToUpdate.value.nomor_id,
        venue_id: selectedDataToUpdate.value.venue_id,
        babak: selectedDataToUpdate.value.babak,
        pertandingan: selectedDataToUpdate.value.pertandingan,
        tanggal: selectedDataToUpdate.value.tanggal,
        jam_mulai: selectedDataToUpdate.value.jam_mulai,
        jam_selesai: selectedDataToUpdate.value.jam_selesai,
        keterangan: selectedDataToUpdate.value.keterangan
    }


    router.put(`/jadwal-pertandingan/${selectedDataToUpdate.value.id}`, editedData,
        {
            onSuccess: () => {
                closeModal()
            },
            onError: (e) => {
                console.log(e)
            }
        }
    )
}

const deleteData = (id) => {
    router.delete(`/jadwal-pertandingan/${id}`, {
        onSuccess: () => {
            closeModal()
            if (drawer.value) {
                closeDrawer()
            }
        },
        onError: (e) => {
            console.log(e)
        }
    })
}

const deleteDataHasil = (id) => {
    router.delete(`/hasil-pertandingan/${id}`, {
        onSuccess: () => {
            closeModal()
            if (drawer.value) {
                closeDrawer()
            }
        },
        onError: (e) => {
            console.log(e)
        }
    })
}

function submitData() {
    router.post('/jadwal-pertandingan', form,
        {
            onSuccess: () => {
                closeModal()
            },
            onError: (e) => {
                console.log(e)
            }
        }
    )
}

const getCabor = (item) => {
    console.log(item);
    axios.get(`/getNomorPertandingan/${62}/${item}`)
        .then((response) => {
            nomorPertandingan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
    // axios.get(`/getCoach/${item}`)
    //     .then((response) => {
    //         pelatihByCabor.value = response.data
    //     })
    //     .catch((error) => {
    //         console.log(error)
    //     })
}

function checkAll(checkbox) {
    const data = filteredData.value
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-table-search-"]')

    if (checkedAll.value) {
        checkboxes.forEach((checkbox) => {
            checkbox.checked = false
        })
        checkedAll.value = false
        idCheckedArray.value = []
    } else {
        checkboxes.forEach((checkbox) => {
            checkbox.checked = true
        })
        checkedAll.value = true
        idCheckedArray.value = data.map((item) => item.id)
    }

}

function handleCheckboxClick(event, id) {
    const checkbox = event.target
    if (checkbox.checked) {
        idCheckedArray.value.push(id)
    } else {
        const index = idCheckedArray.value.indexOf(id)
        if (index > -1) {
            idCheckedArray.value.splice(index, 1)
        }
    }
}

function deleteSelectedData() {
    router.delete('/athlete', {
        data: {
            ids: idCheckedArray.value
        },
        onSuccess: () => {
            closeModal()
            if (drawer.value) {
                closeDrawer()
            }
        },
        onError: (e) => {
            console.log(e)
        }
    })
}

function deleteAllData() {
    router.delete('/trunc/athlete', {
        onSuccess: () => {
            closeModal()
            if (drawer.value) {
                closeDrawer()
            }
        },
        onError: () => {
        }
    })
}

const deleteSelectedModal = () => {
    const targetEl = document.querySelector('#delete-selected-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const deleteAllModal = () => {
    const targetEl = document.querySelector('#delete-all-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const resetFilter = () => {
    caborArray.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-cabor-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

let statusEdited = useForm({
    is_aktif: '',
    page_location: ''
})

const openMapLocation = (location) => {
    window.open(location)
}

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric', weekday: 'long' }
    return new Date(date).toLocaleDateString('id-ID', options)
}

const addAtlet = (event) => {
    event.preventDefault()
    const dropdown = document.querySelector('#dropdownatlet')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

    // get all checked checkbox-atlet and push to array
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        if (checkbox.checked) {
            selectedAtlet.value.push(parseInt(checkbox.id.split('-')[2]))
        }
    })
    form.atlet_id = selectedAtlet.value

    daftarAtletTerpilih.value = []
    for (let i = 0; i < form.atlet_id.length; i++) {
        axios.get(`/getAtletAwarded/${form.atlet_id[i]}`)
            .then((response) => {
                daftarAtletTerpilih.value.push(response.data[0])
            })
            .catch((error) => {
                console.log(error)
            })
    }
}

const resetAtlet = (event) => {
    event.preventDefault()
    form.atlet_id = ''
    selectedAtlet.value = []
    daftarAtletTerpilih.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

const selectedEventNama = ref('');
const selectedNomorPertandingan = ref('');
const selectedNomorPertandinganGender = ref('');
const selectedCaborNama = ref('');
const selectedDataVenue = ref({});

const previewDrawer = (field) => {
    selectedData.value = Object.assign({}, field)
    selectedDataVenue.value = Object.assign({}, field.venue_event)
    selectedEventNama.value = field.event.nama
    selectedCaborNama.value = field.cabor.nama
    selectedNomorPertandingan.value = field.nomor

    if (field.atlet_id != 'null') {
        getAtletAwarded(JSON.parse(field.atlet_id))
    }

    selectedAtletNama.value = []

    const targetEl = document.querySelector('#detail-jadwal-modal')
    const drawer = initModal(targetEl)
    drawer.show()
}

const selectedAtletNama = ref([])
const getAtletAwarded = (atlet_id) => {
    selectedAtletNama.value = []
    for (let i = 0; i < atlet_id.length; i++) {
        axios.get(`/getAtletAwarded/${atlet_id[i]}`)
            .then((response) => {
                selectedAtletNama.value.push(response.data[0])
            })
            .catch((error) => {
                console.log(error)
            })
    }
}

const cariCabor = ref('')
const caborNama = ref('')

const filteredCabor = computed(() => {
    return props.cabor.filter((item) => {
        return item.nama.toLowerCase().includes(cariCabor.value.toLowerCase())
    })
})

const changeCabor = (event, item) => {
    atlet.value = ''
    selectedAtlet.value = ''
    daftarAtletTerpilih.value = ''
    console.log(atlet.value);
    event.preventDefault()
    caborSelected.value = item.id
    form.cabor_id = item.id
    caborNama.value = item.nama


    // remove all checked checkbox-atlet
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })



    const dropdown = document.querySelector('#dropdownSearch2')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')
    axios.get(`/getNomorPertandingan/${eventSelected.value}/${caborSelected.value}`)
        .then((response) => {
            nomorPertandingan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

    axios.get(`/peserta-event/${eventSelected.value}/${caborSelected.value}`)
        .then((response) => {
            atlet.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
};

const cariVenue = ref('')
const venueNama = ref('')

const filteredVenue = computed(() => {
    return props.venue.filter((item) => {
        return item.nama_venue.toLowerCase().includes(cariVenue.value.toLowerCase())
    })
})
const changeVenue = (event, item) => {
    event.preventDefault()
    venueSelected.value = item.id
    form.venue_id = item.id
    venueNama.value = item.nama_venue

    // remove all checked checkbox-atlet
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })



    const dropdown = document.querySelector('#dropdownSearchVenue')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

};

const tambahHasilDrawer = (field) => {
    selectedData.value = Object.assign({}, field)
    selectedDataVenue.value = Object.assign({}, field.venue_event)
    selectedEventNama.value = field.event.nama
    selectedCaborNama.value = field.cabor.nama
    selectedCaborNama.value = field.cabor.nama
    selectedNomorPertandingan.value = field.nomor.nomor
    selectedNomorPertandinganGender.value = field.nomor.gender

    console.log(selectedData.value.venue_id);
    const targetEl = document.querySelector('#form-tambah-hasil-pertandingan')
    const drawer = initModal(targetEl)
    drawer.show()
}

const formHasilPertandingan = reactive({
    medali: '',
    peringkat: '',
    satuan: '',
    hasil: '',
    menang_kalah: '',
    keterangan: ''
})

let inputedHasil = useForm({});
let hasilDetail = ref({})
function submitDataHasil() {
    inputedHasil = {
        jadwal_id: selectedData.value.id,
        venue_id: selectedData.value.venue_id,
        cabor_id: selectedData.value.cabor_id,
        atlet_id: selectedData.value.atlet_id,
        event_id: selectedData.value.event_id,
        nomor_id: selectedData.value.nomor_id,
        babak: selectedData.value.babak,
        laga: selectedData.value.pertandingan,
        medali: formHasilPertandingan.medali,
        peringkat: formHasilPertandingan.peringkat,
        satuan: formHasilPertandingan.satuan,
        hasil: formHasilPertandingan.hasil,
        menang_kalah: formHasilPertandingan.menang_kalah,
        keterangan: formHasilPertandingan.keterangan

    }
    router.post('/hasil-pertandingan', inputedHasil,
        {
            onSuccess: () => {
                closeModal()
            },
            onError: (e) => {
                console.log(e)
            }
        }
    )
}

const previewHasilModal = (field) => {
    axios.get(`/hasil-pertandingan/${field}`)
        .then((response) => {
            hasilDetail.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

    const targetEl = document.querySelector('#detail-hasil-modal')
    const modal = initModal(targetEl)
    modal.show()
}

let selectedHasilToUpdate = ref({})
const updateHasilModal = (field) => {
    closeModal()
    console.log(field);
    selectedHasilToUpdate.value.id = field.id
    selectedHasilToUpdate.value.cabor = field.cabor.nama
    selectedHasilToUpdate.value.nomor = field.nomor.nomor
    selectedHasilToUpdate.value.gender = field.nomor.gender
    selectedHasilToUpdate.value.babak = field.babak
    selectedHasilToUpdate.value.pertandingan = field.laga
    selectedHasilToUpdate.value.peringkat = field.peringkat
    selectedHasilToUpdate.value.medali = field.medali
    selectedHasilToUpdate.value.satuan = field.satuan
    selectedHasilToUpdate.value.hasil = field.hasil
    selectedHasilToUpdate.value.keterangan = field.keterangan
    selectedHasilToUpdate.value.tanggal = field.jadwal.tanggal
    const targetEl = document.querySelector('#form-edit-hasil-pertandingan')
    const modal = initModal(targetEl)
    modal.show()
}

let updateHasil = useForm({})

function updateHasilPertandingan() {
    updateHasil = {
        peringkat: selectedHasilToUpdate.value.peringkat,
        medali: selectedHasilToUpdate.value.medali,
        satuan: selectedHasilToUpdate.value.satuan,
        hasil: selectedHasilToUpdate.value.hasil,
        keterangan: selectedHasilToUpdate.value.keterangan,
    }

    router.put(`/hasil-pertandingan/${selectedHasilToUpdate.value.id}`, updateHasil,
        {
            onSuccess: () => {
                closeModal()
            },
            onError: (e) => {
                console.log(e)
            }
        }
    )
}

</script>