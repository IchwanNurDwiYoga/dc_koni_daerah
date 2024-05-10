<template>

    <Head :title="title" />
    <Layouts :title="title">
        <div class="container">
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">
                    <div
                        class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                        <div class="flex-1 flex items-center space-x-2">
                            <h5>
                                <span class="text-gray-500">Semua peserta event: {{ data.length }} atlet</span>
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
                                    <input type="text" id="simple-search" placeholder="Cari event" v-model="search"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                                </div>
                            </form>
                        </div>
                    </div>
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-end mx-4 py-4 border-t dark:border-gray-700">
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <button @click="createModal"
                                v-if="$page.props.user.permissions.includes('pesertaEvent.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="create-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah Peserta event
                            </button>
                            <download-excel :data="data" :fields="excelFields" type="xlsx" name="Data Peserta Event.xlsx"
                                class="flex items-center justify-center text-white bg-green-700 pointer-type hover:bg-green-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                Export Excel
                            </download-excel>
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
                            <div v-if="$page.props.user.permissions.includes('pesertaEvent.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-end mx-4 py-4 border-t dark:border-gray-700">
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <button id="filterDropdownButton" data-dropdown-toggle="filterDropdownJenisEvent"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                type="button">
                                <IconFilterFilled class="w-4 h-4 mr-1.5" />
                                Filter Jenis Event
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>
                            <div id="filterDropdownJenisEvent"
                                class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-80 dark:bg-gray-700 right-0">
                                <div class="flex items-center justify-between pt-2 mb-4">
                                    <h6 class="text-sm font-semibold text-black dark:text-white">
                                        Filters
                                    </h6>
                                    <div v-if="eventTypeArray.length != 0" class="flex items-center space-x-3">
                                        <a @click="resetFilter" href="#"
                                            class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">
                                            Reset
                                        </a>
                                    </div>
                                </div>
                                <div id="accordion-flush" data-accordion="collapse"
                                    data-active-classes="text-black dark:text-white"
                                    data-inactive-classes="text-gray-500 dark:text-gray-400">
                                    <!-- Event Type -->
                                    <h2 id="category-heading">
                                        <button type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body" aria-expanded="true"
                                            aria-controls="category-body">
                                            <span>Jenis Event</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-body" class="hidden" aria-labelledby="category-heading">
                                        <div class="py-2 font-light border-b border-gray-200 dark:border-gray-600">
                                            <ul class="space-y-2">
                                                <li v-for="tipe in jenis_event" class="flex items-center">
                                                    <input @change="filterByEventType(tipe.nama)"
                                                        :id="`checkbox-event-${tipe.nama}`" type="checkbox" value=""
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
                            <button id="filterDropdownButton" data-dropdown-toggle="filterDropdown"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                type="button">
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
                                    <div v-if="eventTypeArray.length != 0" class="flex items-center space-x-3">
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
                                    <h2 id="category-heading-cabor">
                                        <button type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body-cabor" aria-expanded="true"
                                            aria-controls="category-body-cabor">
                                            <span>Cabor</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-body-cabor" class="hidden"
                                        aria-labelledby="category-heading-cabor">
                                        <div
                                            class="h-48 overflow-y-auto py-2 font-light border-b border-gray-200 dark:border-gray-600">
                                            <ul class="space-y-2">
                                                <li v-for="tipe in cabor" class="flex items-center">
                                                    <input @change="filterByCabor(tipe.nama)"
                                                        :id="`checkbox-event-${tipe.nama}`" type="checkbox" value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                    <label for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{tipe.nama}}
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button id="filterDropdownButton" data-dropdown-toggle="filterDropdownProvinsi"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                type="button">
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
                                    <div v-if="eventTypeArray.length != 0" class="flex items-center space-x-3">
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
                                    <h2 id="category-heading-provinsi">
                                        <button type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body-provinsi" aria-expanded="true"
                                            aria-controls="category-body-provinsi">
                                            <span>Provinsi</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-body-provinsi" class="hidden"
                                        aria-labelledby="category-heading-provinsi">
                                        <div
                                            class="h-48 overflow-y-auto py-2 font-light border-b border-gray-200 dark:border-gray-600">
                                            <ul class="space-y-2">
                                                <li v-for="tipe in provinsi" class="flex items-center">
                                                    <input @change="filterByProvinsi(tipe)"
                                                        :id=" `checkbox-event-${tipe.name}`" type="checkbox" value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                    <label for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{tipe.name}}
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
                                Filter Kabupaten
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>
                            <div id="filterDropdownKabupaten"
                                class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-80 dark:bg-gray-700 right-0">
                                <div class="flex items-center justify-between pt-2 mb-4">
                                    <h6 class="text-sm font-semibold text-black dark:text-white">
                                        Filters
                                    </h6>
                                    <div v-if="eventTypeArray.length != 0" class="flex items-center space-x-3">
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
                                    <h2 id="category-heading-kabupaten">
                                        <button type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body-kabupaten" aria-expanded="true"
                                            aria-controls="category-body-kabupaten">
                                            <span>Kabupaten</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-body-kabupaten" class="hidden"
                                        aria-labelledby="category-heading-kabupaten">
                                        <div
                                            class="h-48 overflow-y-auto py-2 font-light border-b border-gray-200 dark:border-gray-600">
                                            <ul class="space-y-2">
                                                <li v-for="tipe in kota" class="flex items-center">
                                                    <input @change="filterByKabupaten(tipe)"
                                                        :id=" `checkbox-event-${tipe.name}`" type="checkbox" value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                    <label for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{tipe.name}}
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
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
                                    <!-- <th scope="col" colspan="3" class="p-4">Jenis</th> -->
                                    <th scope="col" colspan="3" class="p-4">Nama Event</th>
                                    <!-- <th scope="col" colspan="3" class="p-4">Cabor</th> -->
                                    <th scope="col" colspan="3" class="p-4">Atlet</th>
                                    <th scope="col" colspan="3" class="p-4">Lokasi Latihan</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="9" class="p-4 text-center ">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{search ? 'Event tidak ditemukan' : 'Tidak ada data peserta event'}}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-for="field in filteredData" :key="field.id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <td class="p-4 w-4">
                                        <div class="flex items-center">
                                            <input :id="`checkbox-table-search-${field.id_peserta_event}`"
                                                type="checkbox"
                                                @click="handleCheckboxClick($event, field.id_peserta_event)"
                                                class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" />
                                            <label :for="`checkbox-table-search-${field.id_peserta_event}`"
                                                class="sr-only">
                                                checkbox
                                            </label>
                                        </div>
                                    </td>
                                    <!-- <th scope="row" colspan="3"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            {{field.jenis}}
                                        </div>
                                    </th> -->
                                    <th scope="row" colspan="3"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            {{field.nama_event}}
                                        </div>
                                        <div class="flex items-center mr-3 font-normal text-xs">
                                            Jenis Event: {{ field.jenis}}
                                        </div>
                                    </th>
                                    <!-- <th scope="row" colspan="3"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            {{field.nama_cabor}}
                                        </div>
                                    </th> -->
                                    <th scope="row" colspan="3"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            {{field.nama_atlet}}
                                        </div>
                                        <div class="flex items-center mr-3 font-normal text-xs"
                                            v-if="field.jenis_kelamin === 'L'">
                                            Jenis Kelamin: Laki-Laki
                                        </div>
                                        <div class="flex items-center mr-3 font-normal text-xs"
                                            v-else-if="field.jenis_kelamin === 'P'">
                                            Jenis Kelamin: Perempuan
                                        </div>
                                        <div class="flex items-center mr-3 font-normal text-xs"
                                            v-else>
                                            Jenis Kelamin: -
                                        </div>
                                        <div class="flex items-center mr-3 font-normal text-xs">
                                            Cabor: {{ field.nama_cabor}}
                                        </div>
                                    </th>
                                    <th scope="row" colspan="3"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            provinsi: {{field.provinsi_latihan !== null ? field.provinsi_latihan : '-'}}
                                        </div>
                                        <div class="flex items-center mr-3 font-normal text-xs">
                                            Kabupaten/Kota: {{ field.kabupaten_latihan !== null ?
                                            field.kabupaten_latihan : '-'}}
                                        </div>
                                    </th>
                                    <td class=" px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center space-x-4">
                                            <button @click="pesertaEventDetail(field)" id="btn-drawer-preview"
                                                type="button" aria-controls="drawer-read-product-advanced"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                Lihat Detail
                                            </button>
                                            <!-- <button @click="blankoMCUAtlet(field)" id="btn-drawer-preview"
                                                type="button" aria-controls="drawer-read-product-advanced"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                Blanko MCU
                                            </button> -->
                                            <!-- <button
                                                v-if="$page.props.user.permissions.includes('pesertaEvent.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="updateDrawer(field)"
                                                id="btn-drawer-update"
                                                type="button"
                                                aria-controls="drawer-update-product"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                                >
                                                <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                Edit
                                            </button> -->
                                            <button
                                                v-if="$page.props.user.permissions.includes('pesertaEvent.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                                {{ filteredData.length?(currentPage - 1) * perPage + 1 : 0 }} - {{ filteredData.length ?
                                (currentPage - 1) * perPage + filteredData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ search || eventTypeArray.length || caborArray.length || provinsiArray.length || kabupatenArray.length ? totalFilteredData : data.length}}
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
                                Tambah Peserta Event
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
                                    <label for="event"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Event
                                    </label>

                                    <button id="dropdownSearchButton" data-dropdown-toggle="dropdownSearch1"
                                        data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        type="button">
                                        {{form.event == '' ? 'Pilih event' : eventNama}}
                                        <IconChevronDown class="w-4 h-4 ml-1.5" />
                                    </button>

                                    <!-- Dropdown menu -->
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
                                                <input v-model="cariEvent" type="text" id="input-group-search"
                                                    class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    placeholder="Cari event">
                                            </div>
                                        </div>
                                        <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                            aria-labelledby="dropdownSearchButton">
                                            <li v-for="item in filteredEvent">
                                                <div
                                                    class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    <button @click="changeEvent($event, item)"
                                                        class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                                        {{item.nama}}
                                                    </button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                                <div>
                                    <label for="cabor"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Cabor
                                    </label>

                                    <button :disabled="form.event == ''" id="dropdownSearchButton"
                                        data-dropdown-toggle="dropdownSearch2" data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        :class="{
                                        'disabled-link': form.event == ''
                                    }" type="button">
                                        {{form.cabor == '' ? 'Pilih cabor' : caborNama}}
                                        <IconChevronDown class="w-4 h-4 ml-1.5" />
                                    </button>

                                    <!-- Dropdown menu -->
                                    <div id="dropdownSearch2"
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
                                                    placeholder="Cari cabor">
                                            </div>
                                        </div>
                                        <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                            aria-labelledby="dropdownSearchButton">
                                            <li v-for="item in filteredCabor">
                                                <div
                                                    class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    <button @click="changeCabor($event, item)"
                                                        class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                                        {{item.nama}}
                                                    </button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div>
                                    <label for="atlet"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Atlet
                                    </label>
                                    <button @click="resetAtlet"
                                        :disabled="form.nomor_pertandingan == '' || form.cabor == '' || form.event == '' || form.fase == '' || form.pelatih_id == ''"
                                        id="dropdownSearchButton" data-dropdown-toggle="dropdownSearch3"
                                        data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        :class="{
                                        'disabled-link': form.nomor_pertandingan == '' || form.cabor == '' || form.event == '' || form.fase == '' || form.pelatih_id == ''
                                    }" type="button">
                                        {{form.atlet == '' ? 'Pilih atlet' : selectedAtlet.length + ` atlet dipilih`}}
                                        <IconChevronDown class="w-4 h-4 ml-1.5" />
                                    </button>

                                    <!-- Dropdown menu -->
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
                                                <input v-model="cariAtlet" type="text" id="input-group-search"
                                                    class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    placeholder="Cari atlet">
                                            </div>
                                        </div>
                                        <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                            aria-labelledby="dropdownSearchButton">
                                            <li v-for="item in filteredAtlet">
                                                <div
                                                    class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    <input :id="`checkbox-atlet-${item.id}`" type="checkbox" value=""
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                    <label :for="`checkbox-atlet-${item.id}`"
                                                        class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">{{item.profil.nama}}</label>
                                                </div>
                                            </li>
                                        </ul>
                                        <button @click="addAtlet($event)"
                                            class="flex w-full items-center p-3 text-sm font-medium text-green-600 border-t border-gray-200 rounded-b-lg bg-gray-50 dark:border-gray-600 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-red-500 hover:underline">
                                            <IconUserPlus class="w-4 h-4 me-2" />
                                            Tambahkan atlet terpilih
                                        </button>
                                    </div>
                                </div>
                                <div class=""></div>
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
                    <div class="space-y-4 sm:col-span-2 sm:space-y-6">
                        <div>
                            <label for="nama" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Nama</b>
                            </label>
                            <input type="text" name="nama" id="nama"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.nama" placeholder="Masukkan nama pengurus provinsi" required="" />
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
                                Apakah anda yakin menghapus <b>{{selectedData.nama_atlet}}</b> dari daftar peseta event?
                            </h3>
                            <button @click="deleteData(selectedData.id_peserta_event)" type="button"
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
    </Layouts>
</template>
<script setup>
import { Drawer, initFlowbite, Modal } from 'flowbite'
import { watch, ref, reactive, computed, onMounted } from 'vue'
import {Head, router, useForm} from '@inertiajs/vue3'
import Layouts from '../Layouts/App.vue';
import axios from 'axios';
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
    IconCheck,
    IconUserPlus,
} from '@tabler/icons-vue';

const props = defineProps({
    data: {
        type: Array,
        required: true
    },
    cabor: {
        type: Object,
        required: true
    },
    event: {
        type: Object,
        required: true
    },
    jenis_event: {
        type: Object,
        required: true
    },
})

onMounted(() => {
    initFlowbite()
    getProvince()
})


const title = computed(() => 'Peserta Event');

const selectedData = ref({})
const selectedAtlet = ref([])
const eventSelected = ref('')
const caborSelected = ref('')
const eventNama = ref('')
const caborNama = ref('')
const atlet = ref([])
const drawer = ref(null)
const modal = ref(null)
const isDestroyed = ref(false)
const idCheckedArray = ref([])
const checkedAll = ref(false)
const currentPage = ref(1)
const perPage = ref(5)
const search = ref('')
const cariEvent = ref('')
const cariCabor = ref('')
const cariAtlet = ref('')
const totalFilteredData = ref(0)
const perPageItems = ref([5, 10, 25, 50 , 100])
let editedData = useForm({
    nama: '',
    jenis: '',
    lokasi: '',
    tanggal_mulai: '',
    tanggal_selesai: '',
    foto: '',
})

const excelFields = ref({
    "Jenis Event" : "jenis",
    "Nama Event": "nama_event",
    "Cabor" : "nama_cabor",
    "Nama Lengkap": "nama_atlet",
    "Tempat": "tempat_lahir",
    "Tanggal Lahir": "tanggal_lahir",
    "Jenis Kelamin": "jenis_kelamin",
    'Umur':'',
    "Status": 'status',
    "Agama": 'agama',
    'Pekerjaan': 'pekerjaan',
    'Pendidikan Terakhir': 'pendidikan_terakhir',
    "Nomor Identitis KTP": "nik",
    "Alamat Lengkap": "alamat",
    "Provinsi": "provinsi",
    "Kabupaten": "kabupaten",
    'Kode POS': '',
    'Kecamatan': '',
    'RT': '',
    'RW': '',
    'Kelurahan/Desa': '',
    'Nomor Telepon':''

})

const changeEvent = (event, item) => {
    // dont submit form when button click changeEvent
    event.preventDefault()

    eventSelected.value = item.id
    form.event = item.id
    eventNama.value = item.nama
    form.cabor = ''
    caborSelected.value = ''
    caborNama.value = ''
    form.atlet = ''

    // close dropdown
    const dropdown = document.querySelector('#dropdownSearch1')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')
}

const changeCabor = (event, item) => {
    event.preventDefault()
    caborSelected.value = item.id
    form.cabor = item.id
    caborNama.value = item.nama
    form.atlet = ''
    
    // remove all checked checkbox-atlet
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })

    const dropdown = document.querySelector('#dropdownSearch2')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

    axios.get(`/getAtletByCabor/${caborSelected.value}`)
        .then((response) => {
            atlet.value = response.data
            console.log(response)

        })
        .catch((error) => {
            console.log(error)
        })

}

const eventType = ref({})
let eventTypeArray = ref([])

const filterByEventType = (eventType) => {
    if(!eventTypeArray.value.includes(eventType)){
        eventTypeArray.value.push(eventType)
    }else{
        const index = eventTypeArray.value.indexOf(eventType)
        if (index > -1) {
            eventTypeArray.value.splice(index, 1)
        }
    }
}
let caborArray = ref([])

const filterByCabor = (cabor) => {
    if(!caborArray.value.includes(cabor)){
        caborArray.value.push(cabor)
    }else{
        const index = caborArray.value.indexOf(cabor)
        if (index > -1) {
            caborArray.value.splice(index, 1)
        }
    }
}

let provinsiArray = ref([])
let kabupatenArray = ref([])

const filterByProvinsi = (item) => {
    let idProvinsi = ''

    if(!provinsiArray.value.includes(item.name)){
        provinsiArray.value.push(item.name)
    }else{
        const index = provinsiArray.value.indexOf(item.name)
        if (index > -1) {
            provinsiArray.value.splice(index, 1)
            // kota.length = 0
        }
    }

    provinsi.value.forEach((provinsis) => {
        if (provinsis.name == item.name) {
            idProvinsi = provinsis.id
        } 
    })

    axios.get(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${idProvinsi}.json`)
        .then((response) => {
            kota.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}
const filterByKabupaten = (item) => {
    if(!kabupatenArray.value.includes(item.name)){
        kabupatenArray.value.push(item.name)
    }else{
        const index = kabupatenArray.value.indexOf(item.name)
        if (index > -1) {
            kabupatenArray.value.splice(index, 1)
        }
    }
}

const filteredEvent = computed(() => {
    return props.event.filter((item) => {
        return item.nama.toLowerCase().includes(cariEvent.value.toLowerCase())
    })
})


const filteredCabor = computed(() => {
    return props.cabor.filter((item) => {
        return item.nama.toLowerCase().includes(cariCabor.value.toLowerCase())
    })
})

const filteredAtlet = computed(() => {
    return atlet.value.filter((item) => {
        return item.profil.nama.toLowerCase().includes(cariAtlet.value.toLowerCase())
    })
})

const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    // hanya pencarian
    if (search.value && eventTypeArray.value.length <= 0 && caborArray.value.length <= 0 && provinsiArray.value.length <= 0 && kabupatenArray.value.length <= 0)
    {
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }
        // hanya jenis
    else if (!search.value && eventTypeArray.value.length > 0 && caborArray.value.length <= 0 && provinsiArray.value.length <= 0 && kabupatenArray.value.length <= 0)
    {
        data = props.data.filter((item) => {
            return eventTypeArray.value.includes(item.jenis)
        })
        totalFilteredData.value = data.length
    }
        // hanya cabor
    else if (!search.value && eventTypeArray.value.length <= 0 && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && kabupatenArray.value.length <= 0)
    {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.nama_cabor)
        })
        totalFilteredData.value = data.length
    }
        // hanya provinsi
    else if (!search.value && eventTypeArray.value.length <= 0 && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length <= 0)
    {
        data = props.data.filter((item) => {
            return provinsiArray.value.includes(item.provinsi_latihan)
        })
        totalFilteredData.value = data.length
    }
        // hanya provinsi dan kabupaten
    else if (!search.value && eventTypeArray.value.length <= 0 && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length > 0)
    {
        data = props.data.filter((item) => {
            return provinsiArray.value.includes(item.provinsi_latihan) && kabupatenArray.value.includes(item.kabupaten_latihan)
        })
        totalFilteredData.value = data.length
    }
        // pencarian dan jenis
    else if (search.value && eventTypeArray.value.length > 0 && caborArray.value.length <= 0 && provinsiArray.value.length <= 0 && kabupatenArray.value.length <= 0)
    {
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis)
        })
        totalFilteredData.value = data.length
    }
        // pencarian dan cabor
    else if (search.value && eventTypeArray.value.length <= 0 && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && kabupatenArray.value.length <= 0)
    {
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) && caborArray.value.includes(item.nama_cabor) || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase()) && caborArray.value.includes(item.nama_cabor)
        })
        totalFilteredData.value = data.length
    }
        // pencarian dan prov
    else if (search.value && eventTypeArray.value.length <= 0 && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length <= 0)
    {
        console.log('pencarian dan prov');
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) && provinsiArray.value.includes(item.provinsi_latihan) || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase()) && provinsiArray.value.includes(item.provinsi_latihan)
        })
        totalFilteredData.value = data.length
    }
        // pencarian dan prov dan kab
    else if (search.value && eventTypeArray.value.length <= 0 && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length > 0)
    {
        console.log('pencarian dan prov dan kab');
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) && provinsiArray.value.includes(item.provinsi_latihan) && kabupatenArray.value.includes(item.kabupaten_latihan) || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase()) && provinsiArray.value.includes(item.provinsi_latihan) && kabupatenArray.value.includes(item.kabupaten_latihan)
        })
        totalFilteredData.value = data.length
    }
        // pencarian dan jenis dan cabor
    else if (search.value && eventTypeArray.value.length > 0 && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && kabupatenArray.value.length <= 0) {
        console.log('pencarian dan jenis dan cabor');
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && caborArray.value.includes(item.nama_cabor) || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && caborArray.value.includes(item.nama_cabor)
        })
        totalFilteredData.value = data.length
    }
        // pencarian dan jenis dan provinsi
    else if (search.value && eventTypeArray.value.length > 0 && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length <= 0) {
        console.log('pencarian dan jenis dan provinsi');
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && provinsiArray.value.includes(item.provinsi_latihan) || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && provinsiArray.value.includes(item.provinsi_latihan)
        })
        totalFilteredData.value = data.length
    }
        // pencarian dan jenis dan provinsi dan kab
    else if (search.value && eventTypeArray.value.length > 0 && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length > 0) {
        console.log('pencarian dan jenis dan provinsi dan kab');
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && provinsiArray.value.includes(item.provinsi_latihan) && kabupatenArray.value.includes(item.kabupaten_latihan) || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && provinsiArray.value.includes(item.provinsi_latihan) && kabupatenArray.value.includes(item.kabupaten_latihan)
        })
        totalFilteredData.value = data.length
    }
        // pencarian dan jenis dan cabor dan provinsi
    else if (search.value && eventTypeArray.value.length > 0 && caborArray.value.length > 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length <= 0) {
        console.log('pencarian dan jenis dan cabor dan provinsi');
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && caborArray.value.includes(item.nama_cabor) && provinsiArray.value.includes(item.provinsi_latihan)  || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && caborArray.value.includes(item.nama_cabor) && provinsiArray.value.includes(item.provinsi_latihan) 
        })
        totalFilteredData.value = data.length
    }
        // pencarian dan jenis dan cabor dan provinsi dan kab
    else if (search.value && eventTypeArray.value.length > 0 && caborArray.value.length > 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length > 0) {
        console.log('pencarian dan jenis dan cabor dan provinsi dan kab');
        data = props.data.filter((item) => {
            return item.nama_event.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && caborArray.value.includes(item.nama_cabor) && provinsiArray.value.includes(item.provinsi_latihan) && kabupatenArray.value.includes(item.kabupaten_latihan) || item.nama_atlet.toLowerCase().includes(search.value.toLowerCase()) && eventTypeArray.value.includes(item.jenis) && caborArray.value.includes(item.nama_cabor) && provinsiArray.value.includes(item.provinsi_latihan) && kabupatenArray.value.includes(item.kabupaten_latihan)
        })
        totalFilteredData.value = data.length
    }
        // jenis dan cabor
    else if (!search.value && eventTypeArray.value.length > 0 && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && kabupatenArray.value.length <= 0) {
        console.log('jenis dan cabor');
        data = props.data.filter((item) => {
            return eventTypeArray.value.includes(item.jenis) && caborArray.value.includes(item.nama_cabor)
        })
        totalFilteredData.value = data.length
    }
    // jenis dan prov
    else if (!search.value && eventTypeArray.value.length > 0 && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length <= 0) {
        console.log('jenis dan prov');
        data = props.data.filter((item) => {
            return eventTypeArray.value.includes(item.jenis) && provinsiArray.value.includes(item.provinsi_latihan)
        })
        totalFilteredData.value = data.length
    }
        // jenis dan cabor dan prov
    else if (!search.value && eventTypeArray.value.length > 0 && caborArray.value.length > 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length <= 0) {
        console.log('jenis dan cabor dan prov');
        data = props.data.filter((item) => {
            return eventTypeArray.value.includes(item.jenis) && caborArray.value.includes(item.nama_cabor) && provinsiArray.value.includes(item.provinsi_latihan)
        })
        totalFilteredData.value = data.length
    }
    // jenis dan cabor dan prov dan kab
    else if (!search.value && eventTypeArray.value.length > 0 && caborArray.value.length > 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length > 0) {
        console.log('jenis dan cabor dan prov dan kab');
        data = props.data.filter((item) => {
            return eventTypeArray.value.includes(item.jenis) && caborArray.value.includes(item.nama_cabor) && provinsiArray.value.includes(item.provinsi_latihan) && kabupatenArray.value.includes(item.kabupaten_latihan)
        })
        totalFilteredData.value = data.length
    }
        // cabor dan prov
    else if (!search.value && eventTypeArray.value.length <= 0 && caborArray.value.length > 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length <= 0) {
        console.log('cabor dan prov');
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.nama_cabor) && provinsiArray.value.includes(item.provinsi_latihan)
        })
        totalFilteredData.value = data.length
    }
        // cabor dan prov dan kab
    else if (!search.value && eventTypeArray.value.length <= 0 && caborArray.value.length > 0 && provinsiArray.value.length > 0 && kabupatenArray.value.length > 0) {
        console.log('cabor dan prov dan kab');
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.nama_cabor) && provinsiArray.value.includes(item.provinsi_latihan) && kabupatenArray.value.includes(item.kabupaten_latihan)
        })
        totalFilteredData.value = data.length
    }
    else {
        data = props.data
    }
    return data.slice(start, end)
})

const totalPages = computed(() => {
    if (search.value || eventTypeArray.value.length > 0) {
        return Math.ceil(totalFilteredData.value / perPage.value)
    }else {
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
    event: '',
    atlet_id: '',
})

const resetAtlet = (event) => {
    event.preventDefault()
    form.atlet = ''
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
        if(checkbox.checked){
            selectedAtlet.value.push(parseInt(checkbox.id.split('-')[2]))
        }
    })
    form.atlet = selectedAtlet.value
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

const createModal = () => {
    const targetEl = document.querySelector('#create-product-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const deleteModal = (field) =>{
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#delete-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const closeModal = () => {
    modal.value.hide()
    isDestroyed.value = true
    if (Object.keys(form).length > 0) {
        Object.keys(form).forEach((key) => {
            form[key] = ''
        })
    }
}

const pesertaEventDetail = (field) => {
    router.get('/athlete/detail/' + field.id)
}
const blankoMCUAtlet = (field) => {
    // const route = 'https://dc.koniriau.org/mcu/atlet/'
    const route2 = 'http://127.0.0.1:8000/mcu/atlet/'
    window.open(route2 + field.id + '/blanko', '_blank')
}

const previewToUpdateDrawer = (field) => {
    closeDrawer()
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const updateDrawer = (field) => {
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const closeDrawer = () => {
    isDestroyed.value = true
    selectedData.value = Object.assign({}, {})
    drawer.value.hide()
}

const editData = () => {

    editedData = {
        nama: selectedData.value.nama,
        jenis: selectedData.value.jenis,
        lokasi: selectedData.value.lokasi,
        tanggal_mulai: selectedData.value.tanggal_mulai,
        tanggal_selesai: selectedData.value.tanggal_selesai,
    }


    router.post(`/event/${selectedData.value.id}`,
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
    router.delete(`/peserta-event/${id}`, {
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

function submitData(){
    router.post('/peserta-event', form,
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

    if(checkedAll.value){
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
        idCheckedArray.value = data.map((item) => item.id_peserta_event)
    }

}

function handleCheckboxClick(event, id){
    const checkbox = event.target
    console.log(id)
    if (checkbox.checked) {
        idCheckedArray.value.push(id)
    } else {
        const index = idCheckedArray.value.indexOf(id)
        if (index > -1) {
            idCheckedArray.value.splice(index, 1)
        }
    }
}

function deleteSelectedData(){
    router.delete('/peserta-event', {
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

function deleteAllData(){
    router.delete('/trunc/peserta-event', {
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
    delete selectedData.value.foto
    isPhotoRemoved.value = true
}

const resetFilter = () => {
    eventTypeArray.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-event-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

const provinsi = ref([])
const kota = ref([])

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options)
}

const getProvince = () => {
    axios.get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
        .then((response) => {
            provinsi.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

// const getCity = (nama) => {
//     let idProvinsi = ''
//     provinsi.value.forEach((item) => {
//         if (item.name == nama) {
//             idProvinsi = item.id
//         }
//     })


//     form.kabupaten = ''
//     selectedData.value.kabupaten = ''
//     axios.get(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${idProvinsi}.json`)
//         .then((response) => {
//             kota.value = response.data
//         })
//         .catch((error) => {
//             console.log(error)
//         })
// }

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