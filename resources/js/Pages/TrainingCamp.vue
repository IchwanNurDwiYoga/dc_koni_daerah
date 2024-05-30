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
                                <span class="text-gray-500">Semua data diklat: </span>
                                <span class="dark:text-white">{{ data.length }}</span>
                            </h5>
                        </div>
                    </div>
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700">
                        <div class="w-full">
                            <form class="flex items-center">
                                <label for="simple-search" class="sr-only">Cari</label>
                                <div class="relative w-full">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <IconSearch class="w-5 h-5 text-gray-400" />
                                    </div>
                                    <input type="text" id="simple-search" placeholder="Cari data diklat atau atlet"
                                        v-model="search" required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                                </div>
                            </form>
                        </div>
                    </div>
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-end mx-4 py-4 border-t dark:border-gray-700">
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <button
                                v-if="$page.props.user.permissions.includes('training.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                @click="createModal" type="button" id="create-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah data diklat
                            </button>

                            <download-excel :data="data" :fields="excelFields" type="xlsx" name="Data Diklat.xlsx"
                                class="flex items-center justify-center text-white bg-green-700 pointer-type hover:bg-green-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                Export Excel
                            </download-excel>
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
                                    <div v-if="lokasiArray.length != 0" class="flex items-center space-x-3">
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
                                    <h2 id="category-heading">
                                        <button
                                            type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body"
                                            aria-expanded="true"
                                            aria-controls="category-body"
                                            >
                                            <span>Lokasi Latihan/TC</span>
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
                                            class="py-2 font-light border-b border-gray-200 dark:border-gray-600 h-32 overflow-y-auto"
                                            >
                                            <ul  class="space-y-2">
                                                <li v-for="tipe in lokasiLatihan" class="flex items-center">
                                                    <input
                                                        @change="filterByEventType(tipe.lokasi)"
                                                        :id="`checkbox-event-${tipe.lokasi}`"
                                                        type="checkbox"
                                                        value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"
                                                        />
                                                    <label
                                                        for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100"
                                                        >
                                                        {{tipe.lokasi}}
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
                            <div v-if="$page.props.user.permissions.includes('training.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                class="flex items-center space-x-3 w-full md:w-auto">
                                <button :disabled="filteredData.length == 0" id="actionsDropdownButton"
                                    data-dropdown-toggle="actionsDropdown"
                                    class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                    type="button" :class="{
        'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
        'disabled-link': filteredData.length == 0
    }">
                                    Aksi
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>
                                <div id="actionsDropdown"
                                    class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">
                                    <ul class="py-1 text-sm text-gray-700 dark:text-gray-200"
                                        aria-labelledby="actionsDropdownButton">
                                        <li>
                                            <a href="#"
                                                class=" block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                                :class="{ 'disabled-link': idCheckedArray.length === 0 }"
                                                @click="deleteSelectedModal">
                                                Delete selected
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="py-1">
                                        <a href="#"
                                            class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white"
                                            @click="deleteAllModal">
                                            Delete all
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
                                    <th scope="col" class="p-4">
                                        <div class="flex items-center">
                                            <input :disabled="filteredData.length == 0" id="checkbox-all"
                                                type="checkbox" @change="checkAll(this)"
                                                class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" />
                                            <label for="checkbox-all" class="sr-only">checkbox</label>
                                        </div>
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-gray-900 whitespace-nowrap dark:text-white">
                                        Nama Kegiatan</th>
                                    <th scope="col" class="px-4 py-3 text-gray-900 whitespace-nowrap dark:text-white">
                                        Nama Peserta</th>
                                    <!-- <th scope="col" class="px-4 py-3 text-gray-900 whitespace-nowrap dark:text-white">
                                        Status</th> -->
                                    <th scope="col" class="px-4 py-3 text-gray-900 whitespace-nowrap dark:text-white">
                                        Tanggal</th>
                                    <th scope="col" class="px-4 py-3 text-gray-900 whitespace-nowrap dark:text-white">
                                        Durasi</th>
                                    <!-- <th scope="col" class="px-4 py-3 text-gray-900 whitespace-nowrap dark:text-white">
                                        Lokasi</th> -->
                                    <th scope="col" class="px-4 py-3 text-gray-900 whitespace-nowrap dark:text-white">
                                        Keterangan</th>
                                    <th scope="col" class="px-4 py-3 text-gray-900 whitespace-nowrap dark:text-white">
                                        Bukti/Sertifikat Pelatihan</th>
                                    <th scope="col" class="px-4 py-3 text-gray-900 whitespace-nowrap dark:text-white">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="7" class="p-4 text-center">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{ search ? 'Diklat tidak ditemukan' : 'Tidak ada data diklat' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-for="field in filteredData" :key="field.id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <td class="p-4 w-4">
                                        <div class="flex items-center">
                                            <input :id="`checkbox-table-search-${field.id}`" type="checkbox"
                                                @click="handleCheckboxClick($event, field.id)"
                                                class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" />
                                            <label :for="`checkbox-table-search-${field.id}`" class="sr-only">
                                                checkbox
                                            </label>
                                        </div>
                                    </td>
                                    <td scope="row"
                                        class="flex flex-col px-4 py-3  text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="mr-3 font-bold text-base">
                                            {{ field.kegiatan }}
                                        </div>
                                        <div class="text-[10px] ">
                                            {{'Lokasi : '+ field.lokasi }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3  text-gray-900 whitespace-nowrap dark:text-white">
                                        
                                        <div class="flex flex-col">
                                            <span>
                                                {{ field.nama }}
                                            </span>
                                            <span class="text-[10px]" >
                                                {{'Status : ' + field.status_peserta }}
                                            </span>
                                            <span v-if="field.cabor_id !== null"
                                                class="text-[10px]" >
                                                {{'Cabor :'+field.cabor.nama}}
                                            </span>
                                        </div>
                                    </td>
                                    <!-- <td class="px-4 py-3  text-gray-900 whitespace-nowrap dark:text-white">
                                        <span>
                                            {{ field.status_peserta }}
                                        </span>
                                    </td> -->
                                    <td class="px-4 py-3  text-gray-900 whitespace-nowrap dark:text-white">
                                        <span>

                                            {{ dateFormat(field.tanggal) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3  text-gray-900 whitespace-nowrap dark:text-white">
                                        <span>

                                            {{ field.durasi }} {{ field.satuan_durasi }}
                                        </span>
                                    </td>
                                    <!-- <td class="px-4 py-3  text-gray-900 whitespace-nowrap dark:text-white">
                                        <span>

                                            {{ field.lokasi }}
                                        </span>
                                    </td> -->
                                    <td class="px-4 py-3  text-gray-900 whitespace-nowrap dark:text-white">
                                        <span>

                                            {{ field.keterangan }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 flex items-center">
                                        <button @click="buktiPreviewModal(field)" type="button"
                                            class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                            <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                            Bukti Pelatihan
                                        </button>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center space-x-4">
                                            <button
                                                v-if="$page.props.user.permissions.includes('training.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="updateDrawer(field)" id="btn-drawer-update" type="button"
                                                aria-controls="drawer-update-product"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                Edit
                                            </button>
                                            <button @click="previewDrawer(field)" id="btn-drawer-preview" type="button"
                                                aria-controls="drawer-read-product-advanced"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                Preview
                                            </button>
                                            <button
                                                v-if="$page.props.user.permissions.includes('training.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="deleteModal(field)" type="button"
                                                class="flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                                                <IconTrash class="w-4 h-4 mr-2 -ml-0.5" />
                                                Delete
                                            </button>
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
                                {{ search || lokasiArray.length ? totalFilteredData : data.length }}
                            </span>
                            data
                        </span>
                        <Pagination :totalPages="totalPages" :perPage="perPage" :currentPage="currentPage"
                            @pageChanged="onPageChanged" />
                    </nav>
                </div>
            </div>
            <!-- End block -->
            <div id="create-product-modal" tabindex="-1" aria-hidden="true"
                class="hidden mt-4 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                <div class="relative w-full max-w-3xl h-full md:h-full">
                    <!-- Modal content -->
                    <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                        <!-- Modal header -->
                        <div
                            class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Tambah Data Diklat
                            </h3>
                            <button @click="closeModal" type="button"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                <IconX class="w-5 h-5" />
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <form @submit.prevent="submitData">
                            <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                <div>
                                    <label for="atlet"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Cabor
                                    </label>
                                    <button id="dropdownSearchButton"
                                        data-dropdown-toggle="dropdownSearch3" data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        type="button">
                                        {{ form.cabor == '' ? 'Pilih cabor' : caborNama }}
                                        <IconChevronDown class="w-4 h-4 ml-1.5" />
                                    </button>
                                    <div id="dropdownSearch3"
                                        class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                        <div class="p-3">
                                            <label for="input-group-search" class="sr-only">Cari</label>
                                            <div class="relative">
                                                <div
                                                    class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400"
                                                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                        fill="none" viewBox="0 0 20 20">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                                    </svg>
                                                </div>
                                                <input v-model="cariCabor" type="text" id="input-group-search"
                                                    class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    placeholder="Cari peserta">
                                            </div>
                                        </div>
                                        <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                            aria-labelledby="dropdownSearchButton">
                                            <li v-for="item in filteredCabor">
                                                <div
                                                    class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    <button @click="changeCabor($event, item)"
                                                        class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                                        {{ item.nama }}
                                                    </button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div>
                                    <label for="event"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Jenis Peserta
                                    </label>
                                    <select v-model="form.status_peserta" @change="changeTypeDiklat($event)" id="jenis"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        required>
                                        <option value="" disabled>Pilih jenis peserta</option>
                                        <option v-for="item in ['ATLET', 'PELATIH', 'WASIT']" :key="item" :value="item">
                                            {{ item }}
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label for="atlet"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Peserta
                                    </label>
                                    <button :disabled="form.status_peserta == ''" id="dropdownSearchButton"
                                        data-dropdown-toggle="dropdownSearch1" data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        type="button">
                                        {{ form.peserta_id == '' ? 'Pilih peserta' : pesertaNama }}
                                        <IconChevronDown class="w-4 h-4 ml-1.5" />
                                    </button>
                                    <div id="dropdownSearch1"
                                        class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                        <div class="p-3">
                                            <label for="input-group-search" class="sr-only">Cari</label>
                                            <div class="relative">
                                                <div
                                                    class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400"
                                                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                        fill="none" viewBox="0 0 20 20">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                                    </svg>
                                                </div>
                                                <input v-model="cariPeserta" type="text" id="input-group-search"
                                                    class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    placeholder="Cari peserta">
                                            </div>
                                        </div>
                                        <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                            aria-labelledby="dropdownSearchButton">
                                            <li v-for="item in dropdownPeserta">
                                                <div
                                                    class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    <button @click="changeAtlet($event, item)"
                                                        class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                                        {{ item.profil.nama }}
                                                    </button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div>
                                    <label for="kegiatan"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Nama Kegiatan
                                    </label>
                                    <input v-model="form.kegiatan" type="text" name="kegiatan" id="kegiatan"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan nama kegiatan" required="" />
                                </div>
                                <div>
                                    <label for="tanggal"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Tanggal Pelatihan
                                    </label>
                                    <input v-model="form.tanggal" type="date" name="tanggal" id="tanggal"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan tanggal pelatihan" required="" />
                                </div>
                                <div>
                                    <label for="durasi"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Durasi Kegiatan
                                    </label>
                                    <div class="flex">
                                        <input v-model="form.durasi" type="number" name="durasi" id="durasi"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-l-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            placeholder="Masukkan durasi kegiatan" required />
                                        <select v-model="form.satuan_durasi"
                                            class="bg-gray-50 border border-l-0 border-gray-300 text-gray-900 text-sm rounded-r-lg focus:ring-primary-600 focus:border-primary-600 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                            <option value="HARI">HARI</option>
                                            <option value="BULAN">BULAN</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- <div>
                                    <label for="lokasi"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Lokasi Kegiatan
                                    </label>
                                    <input v-model="form.lokasi" type="text" name="lokasi" id="lokasi"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan lokasi kegiatan" required="" />
                                </div> -->
                                <div>
                                    <div class="flex justify-between">
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Lokasi Kegiatan
                                        </label>
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        </label>
                                    </div>
                                    <select v-model="form.lokasi" id="nomor_pertandingan"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        required>
                                        <option value="" disabled>
                                            Pilih Lokasi
                                        </option>
                                        <option value="baru">
                                            Tambah Lokasi Baru
                                        </option>
                                        <option v-for="item in lokasiLatihan" :key="item.id" :value="item.lokasi">
                                            {{ item.lokasi }}
                                        </option>
                                    </select>
                                </div>
                                <div v-if="form.lokasi === 'baru'" class=""></div>
                                <div v-if="form.lokasi === 'baru'">
                                    <div class="flex justify-start">
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Lokasi TC Baru
                                        </label>
                                    </div>
                                    <input type="text" v-model="form.lokasi_baru" name="nomor" id="nomor"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Lokasi Baru" />
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="keterangan"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Keterangan
                                    </label>
                                    <textarea v-model="form.keterangan" id="keterangan" rows="4"
                                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan keterangan">
                                </textarea>
                                </div>
                            </div>
                            <div class="mb-4">
                                <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Bukti / Sertifikat Pelatihan
                                </span>
                                <PhotoUploader id="upload-foto" @input="upFoto($event)" :isDestroyed="isDestroyed">
                                </PhotoUploader>
                            </div>
                            <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                                <button type="submit"
                                    class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                    Simpan Data
                                </button>
                                <button type="button"
                                    class="w-full justify-center sm:w-auto text-gray-500 inline-flex items-center bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
                                    @click="closeModal()">
                                    <IconX class="w-4 h-4 mr-2 -ml-1" />
                                    Discard
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- drawer component -->
            <form @submit.prevent="editData" id="drawer-update-product"
                class="fixed top-0 left-0 z-40 w-full h-screen max-w-3xl p-4 overflow-y-auto transition-transform -translate-x-full bg-white dark:bg-gray-800"
                tabindex="-1" aria-labelledby="drawer-update-product-label" aria-hidden="true">
                <h3 id="drawer-label" class="inline-flex items-center mb-6 text-sm font-bold  uppercase">
                    Edit Data
                </h3>
                <button @click="closeDrawer()" type="button" aria-controls="drawer-update-product"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 right-2.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                    <IconX class="w-5 h-5" />
                    <span class="sr-only">Close menu</span>
                </button>
                <div class="grid gap-4 sm:grid-cols-3 sm:gap-6">
                    <div class="space-y-4 sm:col-span-3 sm:space-y-6">
                        <div>
                            <label for="event" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Pilih Jenis Peserta
                            </label>
                            <select v-model="selectedData.status_peserta" @change="changeTypeDiklat($event)" id="jenis"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                required>
                                <option value="" disabled>Pilih jenis peserta</option>
                                <option v-for="item in ['ATLET', 'PELATIH', 'WASIT']" :key="item" :value="item">
                                    {{ item }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label for="atlet" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Pilih Peserta
                            </label>

                            <button id="dropdownSearchButton2" data-dropdown-toggle="dropdownSearch2"
                                data-dropdown-placement="bottom"
                                class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                type="button">
                                {{ selectedData.peserta_id == '' ? 'Pilih peserta' : pesertaNama }}
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>

                            <div id="dropdownSearch2"
                                class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                <div class="p-3">
                                    <label for="input-group-search" class="sr-only">Cari</label>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                            </svg>
                                        </div>
                                        <input type="text" id="input-group-search"
                                            class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Cari peserta">
                                    </div>
                                </div>
                                <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                    aria-labelledby="dropdownSearchButton">
                                    <li v-for="item in dropdownPeserta">
                                        <div
                                            class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                            <button @click="changeEvent($event, item)"
                                                class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                                {{ item.profil.nama }}
                                            </button>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <label for="kegiatan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Nama Kegiatan</b>
                            </label>
                            <input type="text" name="kegiatan" id="kegiatan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.kegiatan" placeholder="Masukkan nama kegiatan" required="" />
                        </div>
                        <div>
                            <div class="flex justify-between">
                                <label for="nomor-pertandingan"
                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Lokasi Kegiatan
                                </label>
                                <label for="nomor-pertandingan"
                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                </label>
                            </div>
                            <select v-model="selectedData.lokasi" id="nomor_pertandingan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                required>
                                <option value="" disabled>
                                    {{ lokasiLatihan.length == 0 ? 'Lokasi Belum Tersedia' : 'Pilih Lokasi TC' }}
                                </option>
                                <option value="baru">
                                    Tambah Lokasi Baru
                                </option>
                                <option v-for="item in lokasiLatihan" :key="item.id" :value="item.lokasi">
                                    {{ item.lokasi }}
                                </option>
                            </select>
                        </div>
                        <div v-if="selectedData.lokasi === 'baru'" class=""></div>
                        <div v-if="selectedData.lokasi === 'baru'">
                            <div class="flex justify-start">
                                <label for="nomor-pertandingan"
                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Lokasi TC Baru
                                </label>
                            </div>
                            <input type="text" v-model="selectedData.lokasi_baru" name="nomor" id="nomor"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Masukkan Lokasi Baru" />
                        </div>
                        <div>
                            <label for="durasi" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Durasi Kegiatan
                            </label>
                            <div class="flex">
                                <input v-model="selectedData.durasi" type="number" name="durasi" id="durasi"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-l-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan durasi kegiatan" required />
                                <select v-model="selectedData.satuan_durasi"
                                    class="bg-gray-50 border border-l-0 border-gray-300 text-gray-900 text-sm rounded-r-lg focus:ring-primary-600 focus:border-primary-600 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                    <option value="HARI">HARI</option>
                                    <option value="BULAN">BULAN</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="tanggal" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Tanggal Kegiatan</b>
                            </label>
                            <input type="date" name="tanggal" id="tanggal"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.tanggal" placeholder="Masukkan tanggal kegiatan" required="" />
                        </div>
                        <div class="mb-4">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Foto</b>
                            </span>
                            <div v-if="!isPhotoRemoved" class="grid grid-cols-3 gap-4 mb-4">
                                <div class="relative p-2 bg-gray-100 rounded-lg justify-center align-items-center flex">
                                    <div
                                        class="p-2 w-auto flex align-middle justify-center items-center bg-gray-100 rounded-lg">
                                        <img :src="selectedData.bukti_sertifikat" alt="Foto" />
                                    </div>

                                    <button type="button" @click="removeFoto(selectedData.id)"
                                        class="absolute text-red-600 dark:text-red-500 hover:text-red-500 dark:hover:text-red-400 bottom-1 left-1">
                                        <IconTrash class="w-5 h-5" />
                                        <span class="sr-only">Hapus foto</span>
                                    </button>
                                </div>
                            </div>
                            <div v-else class="flex items-center justify-center w-full ">
                                <PhotoUploader class="w-full" id="edit-foto" @input="editFoto($event)"
                                    :isDestroyed="isDestroyed" />
                            </div>
                        </div>
                        <div class="relative">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Keterangan</b>
                            </span>
                            <textarea v-model="selectedData.keterangan" placeholder="Masukkan keterangan"
                                name="keterangan" id="keterangan" cols="30" rows="10"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 datepicker-input"
                                required="">
                            </textarea>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-6 sm:w-1/2">
                    <button type="submit"
                        class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                        @click="editData(selectedData)">
                        Update data
                    </button>
                    <button type="button"
                        class="text-red-600 inline-flex justify-center items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900"
                        @click="deleteModal(selectedData)">
                        <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                        Delete
                    </button>
                </div>
            </form>
            <!-- Preview Drawer -->
            <div id="drawer-read-product-advanced"
                class="overflow-y-auto fixed top-0 left-0 z-40 p-4 w-full max-w-lg h-screen bg-white transition-transform -translate-x-full dark:bg-gray-800"
                tabindex="-1" aria-labelledby="drawer-label" aria-hidden="true">
                <div>
                    <h4 id="read-drawer-label"
                        class="mb-1.5 leading-none text-xl font-semibold text-gray-900 dark:text-white">
                        {{ selectedData.kegiatan }}
                    </h4>
                    <h5 class="mb-5 text-xl font-bold text-gray-900 dark:text-white">
                        {{ dateFormat(selectedData.tanggal) }}
                    </h5>
                </div>
                <button @click="closeDrawer()" type="button" aria-controls="drawer-read-product-advanced"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 right-2.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                    <IconX class="w-5 h-5" />
                    <span class="sr-only">Close menu</span>
                </button>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Durasi</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{ selectedData.durasi }} {{ selectedData.satuan_durasi }}
                    </dd>
                </dl>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Lokasi</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{ selectedData.lokasi }}
                    </dd>
                </dl>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Peserta</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{ selectedPesertaNama }}
                    </dd>
                </dl>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Status</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{ selectedData.status_peserta }}
                    </dd>
                </dl>
                <div class="grid grid-cols-3 gap-4 mb-4 sm:mb-5">
                    <div class="p-2 w-auto flex align-middle justify-center items-center bg-gray-100 rounded-lg">
                        <img :src="selectedBuktiPelatihan" alt="Foto" />
                    </div>
                </div>
                <div
                    class="col-span-2 mb-5 p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 sm:col-span-1 dark:border-gray-600">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">
                        Keterangan
                    </dt>
                    <dd class="flex items-center text-gray-500 dark:text-gray-400">
                        <span>{{ selectedData.keterangan ?? `-` }}</span>
                    </dd>
                </div>
                <div class="flex bottom-0 left-0 justify-center pb-4 space-x-4 w-full">
                    <button
                        v-if="$page.props.user.permissions.includes('training.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                        type="button"
                        class="text-white w-full inline-flex items-center justify-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                        @click="previewToUpdateDrawer(selectedData)">
                        <IconEdit class="w-4 h-4 mr-2 -ml-1" />
                        Edit
                    </button>
                    <button
                        v-if="$page.props.user.permissions.includes('training.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                        type="button"
                        class="inline-flex w-full items-center text-white justify-center bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900"
                        @click="deleteModal(selectedData)">
                        <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                        Delete
                    </button>
                </div>
            </div>
            <!-- Delete All Modal -->
            <div id="delete-all-modal" tabindex="-1"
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
                                Apakah anda yakin menghapus seluruh data?
                            </h3>
                            <button @click="deleteAllData()" type="button"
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
            <!-- Delete Selected Modal -->
            <div id="delete-selected-modal" tabindex="-1"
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
                                Apakah anda yakin menghapus seluruh data yang di checklist?
                            </h3>
                            <button @click="deleteSelectedData()" type="button"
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
            <!-- Bukti Modal -->
            <div id="bukti-modal" tabindex="-1"
                class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative w-full h-auto max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <button type="button" @click="closeModal()"
                            class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white">
                            <IconX class="w-5 h-5" />
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="p-6 text-center">
                            <div class="image overflow-hidden">
                                <img class="h-auto w-full mx-auto" :src="selectedBuktiPelatihan">
                                Bukti pelatihan {{ selectedPesertaNama }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Delete Modal -->
            <div id="delete-modal" tabindex="-1"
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
                                Apakah anda yakin menghapus data {{ selectedData.nama }}?
                            </h3>
                            <button @click="deleteData(selectedData.id)" type="button"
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
} from '@tabler/icons-vue';
import PhotoUploader from './PhotoUploader.vue';
import Pagination from './Pagination.vue';
import axios from 'axios';
import { IconUserPlus } from '@tabler/icons-vue';

const props = defineProps({
    data: {
        type: Array,
        required: true
    },
    atlet: {
        type: Array
    },
    pelatih: {
        type: Array
    },
    wasit: {
        type: Array
    },
    lokasiLatihan: {
        type: Array
    },
    cabor: {
        type: Array
    },
})

onMounted(() => {
    initFlowbite(),
        selectedBuktiPelatihan
})

const title = computed(() => {
    return 'Diklat'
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
const totalFilteredData = ref(0)
const perPageItems = ref([5, 10, 25, 50, 100])
const isPhotoRemoved = ref(false)
const isPhotoKtpRemoved = ref(false)
const editedPhoto = ref(null)
const editedPhotoFile = ref(null)
let typeDiklat = ref('')
let editedData = useForm({
    nama: '',
    jenis: '',
    lokasi: '',
    tanggal_mulai: '',
    tanggal_selesai: '',
    foto: '',
})
const eventType = ref(['Kabupaten/kota', 'Provinsi', 'Nasional', 'Internasional'])
let lokasiArray = ref([])

const filterByEventType = (eventType) => {
    if (!lokasiArray.value.includes(eventType)) {
        lokasiArray.value.push(eventType)
    } else {
        const index = lokasiArray.value.indexOf(eventType)
        if (index > -1) {
            lokasiArray.value.splice(index, 1)
        }
    }
}

const eventSelected = ref('')
const caborSelected = ref('')
const nomorPertandingan = ref([])
const pesertaNama = ref('')
const caborNama = ref('')
const nomorPertandinganNama = ref('')
const faseNama = ref('')
const atlet = ref([])
const selectedAtlet = ref([])

const excelFields = ref({
    "Nama Kegiatan": "kegiatan",
    "Nama Peserta": "nama",
    "Status Peserta": "status_peserta",
    "Tanggal": "tanggal",
    "Durasi": {
        callback: (row) => {
            return row.durasi + " " + row.satuan_durasi
        }
    },
    "Lokasi": "lokasi",
    "Keterangan": "keterangan"
})

const changeAtlet = (event, item) => {
    // dont submit form when button click changeEvent
    event.preventDefault()

    eventSelected.value = item.id
    form.peserta_id = item.id
    pesertaNama.value = item.profil.nama
    selectedData.value.peserta_id = item.id



    // close dropdown
    const dropdown = document.querySelector('#dropdownSearch1')
    const dropdown2 = document.querySelector('#dropdownSearch2')
    const dropdown3 = document.querySelector('#dropdownSearch3')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')
    dropdown2.classList.remove('show')
    dropdown2.classList.add('hidden')
    dropdown3.classList.remove('show')
    dropdown3.classList.add('hidden')
}

const pelatih = ref([]);
const wasit = ref([])

const changeCabor = (event, item) => {
    event.preventDefault()
    caborSelected.value = item.id
    form.cabor = item.id
    caborNama.value = item.nama
    form.nomor_pertandingan = ''
    nomorPertandingan.value = ''
    nomorPertandinganNama.value = ''

    // remove all checked checkbox-atlet
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })

    const dropdown = document.querySelector('#dropdownSearch2')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')
    // axios.get(`/getNomorPertandingan/${eventSelected.value}/${caborSelected.value}`)
    //     .then((response) => {
    //         nomorPertandingan.value = response.data
    //     })
    //     .catch((error) => {
    //         console.log(error)
    //     })

    axios.get(`/getAtletByCabor/${caborSelected.value}`)
        .then((response) => {
            atlet.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

    axios.get(`/getCoach/${caborSelected.value}`)
        .then((response) => {
            pelatih.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

    axios.get(`/refereeByCabor/${caborSelected.value}`)
        .then((response) => {
            wasit.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

}

const changeTypeDiklat = (event) => {
    form.peserta_id = ''
    selectedData.value.peserta_id = ''
    pesertaNama.value = ''
    switch (event.target.value) {
        case 'ATLET':
            typeDiklat.value = 'ATLET'
            break;
        case 'PELATIH':
            typeDiklat.value = 'PELATIH'
            break;
        case 'WASIT':
            typeDiklat.value = 'WASIT'
            break;
        default:
            typeDiklat.value = ''
            break;

    }
}

const resetAtlet = (event) => {
    event.preventDefault()
    form.atlet_id = ''
    selectedAtlet.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

const addAtlet = (event) => {
    event.preventDefault()
    const dropdown = document.querySelector('#dropdownSearch3')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

    // get all checked checkbox-atlet and push to array
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        if (checkbox.checked) {
            selectedAtlet.value.push(checkbox.id.split('-')[2])
        }
    })
    form.atlet_id = selectedAtlet.value
}

const cariCabor = ref('')
const cariPeserta = ref('')

const filteredAtlet = computed(() => {
    return atlet.value.filter((item) => {
        return item.profil.nama.toLowerCase().includes(cariPeserta.value.toLowerCase())
    })
})

const filteredWasit = computed(() => {
    return wasit.value.filter((item) => {
        return item.profil.nama.toLowerCase().includes(cariPeserta.value.toLowerCase())
    })
})

const filteredPelatih = computed(() => {
    return pelatih.value.filter((item) => {
        return item.profil.nama.toLowerCase().includes(cariPeserta.value.toLowerCase())
    })
})

const filteredCabor = computed(() => {
    return props.cabor.filter((item) => {
        return item.nama.toLowerCase().includes(cariCabor.value.toLowerCase())
    })
})


const dropdownPeserta = computed(() => {
    switch (typeDiklat.value) {
        case 'ATLET':
            return filteredAtlet.value
            break;
        case 'PELATIH':
            return filteredPelatih.value
            break;
        case 'WASIT':
            return filteredWasit.value
            break;
        default:
            return []
            break;
    }
})


// const filteredAtlet = computed(() => {
//     return props.event.filter((item) => {
//         return item.nama.toLowerCase().includes(cariAtlet.value.toLowerCase())
//     })
// })


const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    if (search.value && lokasiArray.value.length <= 0) {
        data = props.data.filter((item) => {
            console.log(item);
            return item.kegiatan.toLowerCase().includes(search.value.toLowerCase()) || item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    } else if (lokasiArray.value.length > 0 && !search.value) {
        data = props.data.filter((item) => {
            // - TODO:  <14-12-23, > -
            return lokasiArray.value.includes(item.lokasi)
        })
        totalFilteredData.value = data.length
    } else if (lokasiArray.value.length > 0 && search.value) {
        data = props.data.filter((item) => {
            return lokasiArray.value.includes(item.lokasi) && item.nama.toLowerCase().includes(search.value.toLowerCase()) || lokasiArray.value.includes(item.lokasi) && item.kegiatan.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    } else {
        data = props.data
    }
    return data.slice(start, end)
})

const totalPages = computed(() => {
    if (search.value || lokasiArray.value.length > 0) {
        return Math.ceil(totalFilteredData.value / perPage.value)
    } else {
        return Math.ceil(props.data.length / perPage.value)
    }
})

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
    status_peserta: '',
    peserta_id: '',
    cabor:'',
    kegiatan: '',
    tanggal: '',
    durasi: '',
    satuan_durasi: 'HARI',
    keterangan: '',
    foto: '',
    fotoFile: ''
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

const selectedBuktiPelatihan = ref('')
const buktiPreviewModal = (field) => {
    selectedData.value = Object.assign({}, field)
    selectedBuktiPelatihan.value = field.bukti_sertifikat
    selectedPesertaNama.value = field.nama
    const targetEl = document.querySelector('#bukti-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const closeModal = () => {
    modal.value.hide()
    isDestroyed.value = true
    if (Object.keys(form).length > 0) {
        Object.keys(form).forEach((key) => {
            form[key] = ''
            form['satuan_durasi'] = 'HARI'
        })
    }
}

const selectedEventNama = ref('')
const selectedCaborNama = ref('')
const selectedPesertaNama = ref('')

const previewDrawer = (field) => {
    selectedData.value = Object.assign({}, field)
    //
    // selectedEventNama.value = field.event.nama
    // selectedCaborNama.value = field.cabor.nama
    selectedPesertaNama.value = field.nama
    selectedBuktiPelatihan.value = field.bukti_sertifikat

    const targetEl = document.querySelector('#drawer-read-product-advanced')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const previewToUpdateDrawer = (field) => {
    closeDrawer()
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const updateDrawer = (field) => {
    isPhotoRemoved.value = false
    isPhotoKtpRemoved.value = false
    selectedData.value = Object.assign({}, field)
    if (field.status_peserta == 'ATLET') {
        typeDiklat.value = 'ATLET'
    } else if (field.status_peserta == 'PELATIH') {
        typeDiklat.value = 'PELATIH'
    } else if (field.status_peserta == 'WASIT') {
        typeDiklat.value = 'WASIT'
    }

    pesertaNama.value = field.nama


    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const closeDrawer = () => {
    isDestroyed.value = true
    isPhotoRemoved.value = false
    isPhotoKtpRemoved.value = false
    selectedData.value = Object.assign({}, {})
    pesertaNama.value = ''
    drawer.value.hide()
}

const upFoto = (event) => {
    form.fotoFile = event.value[0]
    form.foto = event.value
}

const editFoto = (event) => {
    editedPhoto.value = event.value
    editedPhotoFile.value = event.value[0]
}

const editData = () => {
    let sertifikat = null
    let sertifikat_file = null

    !isPhotoRemoved.value ? sertifikat = selectedData.value.bukti_sertifikat : sertifikat = editedPhoto.value
    !isPhotoRemoved.value ? sertifikat_file = selectedData.value.bukti_sertifikat : sertifikat_file = editedPhotoFile.value

    editedData = {
        kegiatan: selectedData.value.kegiatan,
        peserta_id: selectedData.value.peserta_id,
        status_peserta: selectedData.value.status_peserta,
        lokasi: selectedData.value.lokasi,
        lokasi_baru: selectedData.value.lokasi_baru,
        tanggal: selectedData.value.tanggal,
        durasi: selectedData.value.durasi,
        satuan_durasi: selectedData.value.satuan_durasi,
        keterangan: selectedData.value.keterangan,
        bukti_sertifikat: sertifikat,
        file_bukti_sertifikat: sertifikat_file,
        is_photo_removed: isPhotoRemoved.value
    }


    router.post(`/training/${selectedData.value.id}`,
        {
            _method: 'PUT',
            data: editedData
        },
        {
            onSuccess: () => {
                closeDrawer()
            },
            onError: (e) => {
                console.log(e)
            }
        }
    )
}

const deleteData = (id) => {
    router.delete(`/training/${id}`, {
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
    router.post('/training', form,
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
    router.delete('/training', {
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
    router.delete('/trunc/training', {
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

const removeFoto = (id) => {
    delete selectedData.value.bukti_sertifikat
    isPhotoRemoved.value = true
}

const resetFilter = () => {
    lokasiArray.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-event-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options)
}

const athleteDetail = (field) => {
    console.log(field);
}
</script>

<style scoped>
.overlayed {
    @apply absolute top-0 right-0 left-0 bottom-0 w-full block;
}

.pointer-type {
    cursor: pointer;
}

.disabled-link {
    pointer-events: none;
    /* Mencegah tautan diklik */
    color: #ccc;
    /* Ganti warna untuk menunjukkan non-interactivity */
    cursor: not-allowed;
    /* Ganti kursor saat hover */
}
</style>
