<template>
    <Head :title="title" />
    <Layout :title="title">
        <div class="container">
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">
                    <div
                        class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0 md:space-x-4 p-4"
                        >
                        <div class="flex-1 flex items-center space-x-2">
                            <h5>
                                <span class="text-gray-500">Semua prestasi: </span>
                                <span class="dark:text-white">{{data.length}}</span>
                            </h5>
                        </div>
                    </div>
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700 overflow-x-auto"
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
                                        placeholder="Cari prestasi"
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
                                @click="createModal"
                                v-if="$page.props.user.permissions.includes('achievement.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button"
                                id="create-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                                >
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah prestasi
                            </button>
                            <download-excel
                                :data="data"
                                :fields="excelFields"
                                type="xlsx"
                                name="Data Prestasi.xlsx"
                                class="flex items-center justify-center text-white bg-green-700 pointer-type hover:bg-green-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                                >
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
                                    <div v-if="eventArray.length != 0" class="flex items-center space-x-3">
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
                                    class="" id="acordion-flush"
                                    data-accordion="collapse"
                                    data-active-classes="text-black dark:text-white"
                                    data-inactive-classes="text-gray-500 dark:text-gray-400">
                                    <!-- Category -->
                                    <h2 id="category-heading-event-type">
                                        <button 
                                            type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-body-event-type"
                                            aria-expanded="true"
                                            aria-controls="category-body-event-type"
                                        >
                                            <span>Jenis Event</span>
                                            <IconChevronDown
                                                class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon=""
                                                />
                                        </button>
                                    </h2>
                                    <div class="hidden" id="category-body-event-type" aria-labelledby="category-heading-event-type">
                                        <div 
                                            class="py-2 font-light border-b border-gray-200 dark:border-gray-600"
                                            >
                                            <ul class="h-25 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">
                                                <li v-for="jenis in jenis_event">
                                                    <input
                                                        @change="filterByJenisEvent(jenis.nama)"
                                                        :id="`checkbox-event-${jenis.nama}`"
                                                        type="checkbox"
                                                        value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"
                                                        />
                                                    <label
                                                        for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100"
                                                        >
                                                        {{jenis.nama}}
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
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
                                            <span>Cabang Olahraga</span>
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
                                            <!-- <ul  class="space-y-2 overflow-y-auto"> -->
                                        <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">

                                                <li v-for="tipe in cabor" class="flex items-center">
                                                    <input
                                                        @change="filterByCabor(tipe.nama)"
                                                        :id="`checkbox-event-${tipe.id}`"
                                                        type="checkbox"
                                                        value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"
                                                        />
                                                    <label
                                                        for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100"
                                                        >
                                                        {{tipe.nama}}
                                                    </label>
                                                </li>
                                            </ul>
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
                            <div
                                v-if="$page.props.user.permissions.includes('achievement.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                class="flex items-center space-x-3 w-full md:w-auto">
                                <button
                                    :disabled="filteredData.length == 0"
                                    id="actionsDropdownButton"
                                    data-dropdown-toggle="actionsDropdown"
                                    class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                    type="button"
                                    :class="{
                                        'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
                                        'disabled-link': filteredData.length == 0
                                    }"
                                    >
                                        Aksi
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>
                                <div
                                    id="actionsDropdown"
                                    class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600"
                                    >
                                    <ul
                                        class="py-1 text-sm text-gray-700 dark:text-gray-200"
                                        aria-labelledby="actionsDropdownButton"
                                        >
                                        <li>
                                            <a
                                                href="#"
                                                class=" block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                                :class="{ 'disabled-link': idCheckedArray.length === 0 }"
                                                @click="deleteSelectedModal"
                                                >
                                                Delete selected
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="py-1">
                                        <a
                                            href="#"
                                            class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white"
                                            @click="deleteAllModal"
                                            >
                                            Delete all
                                        </a>
                                    </div>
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
                                                :disabled="filteredData.length == 0"
                                                id="checkbox-all"
                                                type="checkbox"
                                                @change="checkAll(this)"
                                                class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                                />
                                            <label for="checkbox-all" class="sr-only">checkbox</label>
                                        </div>
                                    </th>
                                    <th scope="col" class="p-4">Nama Event</th>
                                    <th scope="col" class="p-4">Jenis Event</th>
                                    <th scope="col" class="p-4">Lokasi Event</th>
                                    <th scope="col" class="p-4">Cabang Olahraga</th>
                                    <th scope="col" class="p-4">Sport Gender</th>
                                    <th scope="col" class="p-4">Nomor Pertandingan</th>
                                    <th scope="col" class="p-4">Keterangan</th>
                                    <th scope="col" class="p-4">Medali</th>
                                    <th scope="col" class="p-4">Status</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="9" class="p-4 text-center">
                                        <span  class="text-gray-400 dark:text-gray-300">
                                            {{search ? 'Prestasi tidak ditemukan' : 'Tidak ada data prestasi'}}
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
                                                {{field.event.nama}}
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <span
                                            >
                                            {{field.event.jenis}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >
                                            {{field.event.lokasi}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.cabor.nama}}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.nomor_pertandingan.gender}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.nomor_pertandingan.nomor}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.fase.fase}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.medali == null ? '-' : field.medali}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            v-if="field.is_verified"
                                            >
                                            <IconCheck class="w-5 h-5 text-green-500" />
                                        </span>
                                        <span
                                            v-else
                                            >
                                            <IconQuestionMark class="w-5 h-5 text-yellow-500" />
                                        </span>
                                    </td>
                                    <td
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center space-x-4">
                                            <!-- - TODO:  <05-12-23, tidak memakai edit> - -->
                                            <button
                                                @click="previewDrawer(field)"
                                                id="btn-drawer-preview"
                                                type="button"
                                                aria-controls="drawer-read-product-advanced"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                                >
                                                <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                Preview
                                            </button>
                                            <button
                                                v-if="$page.props.user.permissions.includes('achievement.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="verifyModal(field)"
                                                id="btn-drawer-preview-verify"
                                                type="button"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                                :class="{
                                                    'hover:bg-red-800 hover:text-white': field.is_verified,
                                                    'hover:bg-green-600 hover:text-white': !field.is_verified
                                                }"
                                                >
                                                <IconChecklist class="w-4 h-4 mr-2 -ml-0.5" />
                                                {{field.is_verified ? 'Batalkan verifikasi' : 'Verifikasi'}}
                                            </button>
                                            <button
                                                v-if="$page.props.user.permissions.includes('achievement.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="deleteModal(field)"
                                                type="button"
                                                class="flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900"
                                                >
                                                <IconTrash class="w-4 h-4 mr-2 -ml-0.5" />
                                                Delete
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
                                {{ search || eventArray.length  ? totalFilteredData : data.length}}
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
            <!-- End block -->
            <div
                id="create-product-modal"
                tabindex="-1"
                aria-hidden="true"
                class="hidden mt-4 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full"
                >
                <div class="relative w-full max-w-3xl h-full md:h-full">
                    <!-- Modal content -->
                <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    <!-- Modal header -->
                    <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Tambah Prestasi
                        </h3>
                        <button
                            @click="closeModal"
                            type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                            >
                            <IconX class="w-5 h-5" />
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form @submit.prevent="submitData">
                        <div class="grid gap-4 mb-4 sm:grid-cols-2">
                            <div>
                                <label
                                    for="event"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Event
                                </label>

                                <button id="dropdownSearchButton" data-dropdown-toggle="dropdownSearch1" data-dropdown-placement="bottom"
                                    class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" type="button">
                                    {{form.event == '' ? 'Pilih event' : eventNama}}
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>

                                <!-- Dropdown menu -->
                                <div id="dropdownSearch1" class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                    <div class="p-3">
                                      <label for="input-group-search" class="sr-only">Cari</label>
                                      <div class="relative">
                                        <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                          <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                          </svg>
                                        </div>
                                        <input v-model="cariEvent" type="text" id="input-group-search" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari event">
                                      </div>
                                    </div>
                                    <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownSearchButton">
                                      <li v-for="item in filteredEvent">
                                        <div class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                          <button
                                            @click="changeEvent($event, item)"
                                            class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300"
                                              >
                                                {{item.nama}}
                                          </button> 
                                        </div>
                                      </li>
                                      <li v-if="filteredEvent.length === 0">
                                        <div class="flex flex-col bg-gray-100 rounded-md">
                                            <div  class="text-center font-medium">Event Tidak Ditemukan</div>
                                            <div  class="text-center text-red-400"><small>silahkan periksa ejaan anda kembali</small></div>
                                        </div>
                                        <div class="text-center">Atau</div>
                                        <div @click="eventBaru($event)"
                                            class="text-center font-medium bg-sky-100 text-black py-1 rounded-md cursor-pointer">
                                            Tambah Event Baru
                                        </div>
                                      </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="" v-if="form.event === 'eventbaru'"></div>
                            <div v-if="form.event === 'eventbaru'" 
                                class="">
                                <label
                                    for="nama"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Nama Event</label
                                >
                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nama event"
                                    v-model="form.nama_event_baru"
                                    required=""
                                    />
                            </div>
                            <div v-if="form.event === 'eventbaru'">
                                <label
                                    for="event"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Level Kejuaraan Event
                                </label>
                                <select
                                    v-model="form.jenis_event"
                                    id="jenis"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required
                                    >
                                    <option value="" disabled>Pilih Level Kejuaraan Event</option>
                                    <option
                                        v-for="item in jenis_event"
                                        :key="item.nama"
                                        :value="item.nama"
                                        >
                                        {{item.nama}}
                                    </option>
                                </select>
                            </div>
                            <div v-if="form.event === 'eventbaru'" 
                                class="">
                                <label
                                    for="nama"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Tahun Event</label
                                >
                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nama event"
                                    v-model="form.tahun"
                                    required=""
                                    />
                            </div>
                            <div v-if="form.event === 'eventbaru'" 
                                class="">
                                <label
                                    for="nama"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Lokasi Event</label
                                >
                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nama event"
                                    v-model="form.lokasi"
                                    required=""
                                    />
                            </div>
                            <div>
                                <label
                                    for="cabor"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Cabor
                                </label>

                                <button
                                    :disabled="form.event == ''"
                                    id="dropdownSearchButton" data-dropdown-toggle="dropdownSearch2" data-dropdown-placement="bottom"
                                    class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    :class="{
                                        'disabled-link': form.event == ''
                                    }"
                                    type="button">
                                    {{form.cabor == '' ? 'Pilih cabor' : caborNama}}
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>

                                <!-- Dropdown menu -->
                                <div id="dropdownSearch2" class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                    <div class="p-3">
                                      <label for="input-group-search" class="sr-only">Cari</label>
                                      <div class="relative">
                                        <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                          <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                          </svg>
                                        </div>
                                        <input v-model="cariCabor" type="text" id="input-group-search" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari cabor">
                                      </div>
                                    </div>
                                    <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownSearchButton">
                                      <li v-for="item in filteredCabor">
                                        <div class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                          <button
                                            @click="changeCabor($event, item)"
                                            class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300"
                                              >
                                                {{item.nama}}
                                          </button>
                                        </div>
                                      </li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between">
                                    <label
                                    for="nomor-pertandingan"
                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Nomor Pertandingan
                                </label>
                                <label
                                    for="nomor-pertandingan"
                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                </label>
                                </div>
                                <select
                                    :disabled="form.cabor == '' || form.event == ''"
                                    v-model="form.nomor_pertandingan"
                                    id="nomor_pertandingan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required
                                    >
                                    <option value="">
                                        {{ nomorPertandingan.length == 0 ? 'Nomor pertandingan tidak tersedia' : 'Pilih nomor pertandingan'}}
                                    </option>
                                    <option value="Tidak Ada">
                                        Tambah Nomor Pertandingan
                                    </option>
                                    <option
                                        v-for="item in nomorPertandingan"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.nomor }} - {{item.gender}}
                                    </option>
                                </select>
                            </div>
                            <div
                                v-if="form.nomor_pertandingan === 'Tidak Ada' && form.event === 'eventbaru'"
                                class="" hidden></div>
                            <div
                                v-else-if="form.nomor_pertandingan === 'Tidak Ada'"
                                class=""></div>
                            <div
                                v-if="form.nomor_pertandingan === 'Tidak Ada'"
                                >
                                <div class="flex justify-start">
                                    <label
                                    for="nomor-pertandingan"
                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Nomor Pertandingan Baru
                                </label>
                                </div>
                                <input
                                    type="text"
                                    v-model="form.nomor_pertandingan_baru"
                                    name="nomor"
                                    id="nomor"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nomor pertandingan"
                                    />
                            </div>
                            <div
                                v-if="form.nomor_pertandingan === 'Tidak Ada'"
                                >
                                <label
                                    for="gender"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih sports gender
                                </label>
                                <select
                                    v-model="form.gender"
                                    id="gender"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih sport gender</option>
                                    <option
                                        v-for="item in ['PUTRA', 'PUTRI', 'TERBUKA', 'CAMPURAN']"
                                        :key="item"
                                        :value="item"
                                        >
                                        {{item}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="fase"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Fase
                                </label>
                                <select
                                    :disabled="form.nomor_pertandingan == '' || form.cabor == '' || form.event == ''"
                                    v-model="form.fase"
                                    id="fase"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required
                                    >
                                    <option value="" disabled>Pilih fase</option>
                                    <option
                                        v-for="item in fase"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.fase}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="medali"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih medali
                                </label>
                                <select
                                    :disabled="form.nomor_pertandingan == '' || form.cabor == '' || form.event == '' || form.fase == ''"
                                    v-model="form.medali"
                                    id="medali"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih medali</option>
                                    <option
                                        v-for="item in ['EMAS', 'PERAK', 'PERUNGGU', 'TIDAK ADA MEDALI']"
                                        :key="item"
                                        :value="item"
                                        >
                                        {{item}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="pelatih"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Pelatih
                                </label>
                                <select
                                    @change="getPelatih($event.target.value)"
                                    :disabled="form.nomor_pertandingan == '' || form.cabor == '' || form.event == '' || form.fase == ''"
                                    v-model="form.pelatih_id"
                                    id="pelatih"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih Pelatih</option>
                                    <option
                                        v-for="item in filteredPelatih"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.profil.nama}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="atlet"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Atlet
                                </label>
                                <button
                                    @click="resetAtlet"
                                    :disabled="form.nomor_pertandingan == '' || form.cabor == '' || form.event == '' || form.fase == '' || form.pelatih_id == ''"
                                    id="dropdownSearchButton" data-dropdown-toggle="dropdownSearch3" data-dropdown-placement="bottom"
                                    class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    :class="{
                                        'disabled-link': form.nomor_pertandingan == '' || form.cabor == '' || form.event == '' || form.fase == '' || form.pelatih_id == ''
                                    }"
                                    type="button">
                                    {{form.atlet_id == '' ? 'Pilih atlet' : selectedAtlet.length + ` atlet dipilih`}}
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>
                                <div v-if="daftarAtletTerpilih.length > 0" class="h-20 bg-gray-100 mt-2 overflow-y-auto p-2 font-medium rounded-lg">
                                    <div v-for="item in daftarAtletTerpilih" >
                                        {{item.profil.nama}}
                                    </div>
                                </div>
                                <!-- Dropdown menu -->
                                <div id="dropdownSearch3" class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                    <div class="p-3">
                                      <label for="input-group-search" class="sr-only">Cari</label>
                                      <div class="relative">
                                        <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                          <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                          </svg>
                                        </div>
                                        <input v-model="cariAtlet" type="text" id="input-group-search" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari atlet">
                                      </div>
                                    </div>
                                    <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownSearchButton">
                                      <li v-for="item in filteredAtlet">
                                        <div class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                            <input :id="`checkbox-atlet-${item.id}`"
                                            type="checkbox" value="" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                          <label
                                              :for="`checkbox-atlet-${item.id}`"
                                              class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">{{item.profil.nama}}</label>
                                        </div>
                                      </li>
                                    </ul>
                                    <button
                                        @click="addAtlet($event)"
                                        class="flex w-full items-center p-3 text-sm font-medium text-green-600 border-t border-gray-200 rounded-b-lg bg-gray-50 dark:border-gray-600 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-red-500 hover:underline">
                                        <IconUserPlus class="w-4 h-4 me-2" />
                                      Tambah atlet
                                  </button>
                                </div>
                            </div>
                            <!-- <div
                                v-if="form.nomor_pertandingan !== 'Tidak Ada'"
                                class="">
                            </div> -->
                            <div class="">
                                <label 
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    for="peringkatAtlet">Peringkat Atlet
                                </label>
                                 <input
                                    type="number"
                                    name="peringkatAtlet"
                                    id="peringkatAtlet"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan peringkatAtlet"
                                    v-model="form.peringkatAtlet"
                                    />
                            </div>
                            <!-- <div class="">
                                <label 
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    for="peringkatLawan">Peringkat Lawan
                                </label>
                                 <input
                                    type="number"
                                    name="peringkatLawan"
                                    id="peringkatLawan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan peringkatLawan"
                                    v-model="form.peringkatLawan"
                                     
                                    />
                            </div> -->
                            <div
                                v-if="form.nomor_pertandingan === 'Tidak Ada'"
                                class=""></div>
                            <div class="">
                                <label 
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    for="capaianAtlet">Capaian Atlet (waktu/jarak/beban)
                                </label>
                                 <input
                                    type="number"
                                    name="capaianAtlet"
                                    id="capaianAtlet"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan capaianAtlet"
                                    v-model="form.capaianAtlet"
                                    />
                            </div>
                            <div class="">
                                <label 
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    for="capaianLawan">Capaian Lawan (waktu/jarak/beban)
                                </label>
                                 <input
                                    type="number"
                                    name="capaianLawan"
                                    id="capaianLawan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan capaianLawan"
                                    v-model="form.capaianLawan"
                                    />
                            </div>
                            <div>
                                <label
                                    for="satuan"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih satuan
                                </label>
                                <select
                                    v-model="form.satuan"
                                    id="satuan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih Satuan</option>
                                    <option
                                        v-for="item in satuan"
                                        :key="item.nama"
                                        :value="item.nama"
                                        >
                                        {{item.nama}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="satuan"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih satuan
                                </label>
                                <select
                                    :disabled="form.nomor_pertandingan == '' || form.cabor == '' || form.event == '' || form.fase == ''"
                                    v-model="form.satuan"
                                    id="satuan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    disabled
                                    >
                                    <option value="" disabled>Pilih Satuan</option>
                                    <option
                                        v-for="item in satuan"
                                        :key="item.nama"
                                        :value="item.nama"
                                        >
                                        {{item.nama}}
                                    </option>
                                </select>
                            </div>
                            <!-- upload bukti -->
                            <!-- <div class="mb-4">
                                <span
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Bukti Prestasi
                                </span>
                                <PhotoUploader
                                    id="upload-foto"
                                    @input="upFoto($event)"
                                    :isDestroyed="isDestroyed"
                                    >
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                    <span class="font-semibold">
                                        Klik untuk <i>upload</i> bukti prestasi Anda
                                    </span>
                                </p>
                                <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                    atau '<i>drag and drop</i>'
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    SVG, PNG, JPG atau GIF (MAX. 1MB)
                                </p>
                                </PhotoUploader>
                            </div>
                            <div class="mb-4">
                                <span
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Hasil Pertandingan
                                </span>
                                <PhotoUploader
                                    id="upload-hasil-pertandingan"
                                    @input="upFotoHasilPertandingan($event)"
                                    :isDestroyed="isDestroyed"
                                    >
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                    <span class="font-semibold">
                                        Klik untuk <i>upload</i> hasil pertandingan
                                    </span>
                                </p>
                                <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                    atau '<i>drag and drop</i>'
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    SVG, PNG, JPG atau GIF (MAX. 1MB)
                                </p>
                                </PhotoUploader>
                            </div> -->
                        </div>
                        <div
                            class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4"
                            >
                            <button
                                type="submit"
                                class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                >
                                Simpan Data
                            </button>
                            <button
                                type="button"
                                class="w-full justify-center sm:w-auto text-gray-500 inline-flex items-center bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
                                @click="closeModal()"
                                >
                                <IconX class="w-4 h-4 mr-2 -ml-1" />
                                Discard
                            </button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
            <!-- drawer component -->
            <form
                @submit.prevent="editData"
                id="drawer-update-product"
                class="fixed top-0 left-0 z-40 w-full h-screen max-w-3xl p-4 overflow-y-auto transition-transform -translate-x-full bg-white dark:bg-gray-800"
                tabindex="-1"
                aria-labelledby="drawer-update-product-label"
                aria-hidden="true"
                >
                <h3
                    id="drawer-label"
                    class="inline-flex items-center mb-6 text-sm font-bold  uppercase"
                    >
                    Edit Data
                </h3>
                    <button
                        @click="closeDrawer()"
                        type="button"
                        aria-controls="drawer-update-product"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 right-2.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        >
                        <IconX class="w-5 h-5" />
                        <span class="sr-only">Close menu</span>
                    </button>
                <div class="grid gap-4 sm:grid-cols-3 sm:gap-6">
                    <div class="space-y-4 sm:col-span-2 sm:space-y-6">
                        <div class="relative">
                            <span
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Lokasi</b>
                            </span>
                            <textarea
                                required
                                v-model="selectedData.lokasi"
                                placeholder="Masukkan lokasi"
                                name="lokasi"
                                id="lokasi"
                                cols="30"
                                rows="10"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 datepicker-input"
                                >
                            </textarea>
                        </div>
                    </div>
                    <div class="space-y-4 sm:space-y-6">
                        <div>
                            <label
                                for="event"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Event</b>
                            </label>
                            <select
                                v-model="selectedData.event_id"
                                id="event"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih event</option>
                                <option
                                    v-for="item in event"
                                    :key="item.id"
                                    :value="item.id"
                                    >
                                    {{ item.nama }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label
                                for="cabor"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Event</b>
                            </label>
                            <select
                                v-model="selectedData.cabor_id"
                                id="cabor"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih cabang olahraga</option>
                                <option
                                    v-for="item in cabor"
                                    :key="item.id"
                                    :value="item.id"
                                    >
                                    {{ item.nama }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label
                                for="no-pertandingan"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Event</b>
                            </label>
                            <select
                                v-model="selectedData.nomor_pertandingan_id"
                                id="no-pertandingan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih nomor pertandingan</option>
                                <option
                                    v-for="item in nomorPertandingans"
                                    :key="item.id"
                                    :value="item.id"
                                    >
                                    {{ item.nomor }} - {{item.gender}}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-6 sm:w-1/2">
                    <button
                        type="submit"
                        class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                        @click="editData(selectedData)"
                        >
                        Update data
                    </button>
                    <button
                        type="button"
                        class="text-red-600 inline-flex justify-center items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900"
                        @click="deleteModal(selectedData)"
                        >
                        <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                        Delete
                    </button>
                </div>
            </form>
            <!-- Preview Drawer -->
            <div
                id="drawer-read-product-advanced"
                class="overflow-y-auto fixed top-0 left-0 z-40 p-4 w-full max-w-lg h-screen bg-white transition-transform -translate-x-full dark:bg-gray-800"
                tabindex="-1"
                aria-labelledby="drawer-label"
                aria-hidden="true"
                >
                <div>
                    <h4
                        id="read-drawer-label"
                        class="mb-1.5 leading-none text-xl font-semibold text-gray-900 dark:text-white"
                        >
                        {{selectedEventNama.nama}}
                    </h4>
                    <h5 class="mb-5 text-xl font-bold text-gray-900 dark:text-white">
                        {{selectedCaborNama.nama}}
                    </h5>
                </div>
                <button
                    @click="closeDrawer()"
                    type="button"
                    aria-controls="drawer-read-product-advanced"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 right-2.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    >
                    <IconX class="w-5 h-5" />
                    <span class="sr-only">Close menu</span>
                </button>
                <div class="grid grid-cols-3 gap-4 mb-4 sm:mb-5">
                    <div
                        class="p-2 w-auto flex align-middle justify-center items-center bg-gray-100 rounded-lg"
                        >
                        <img :src="selectedCaborNama.foto_image" alt="Foto" />
                    </div>
                    <div
                        class="col col-span-2 p-2 w-auto bg-gray-100 rounded-lg flex items-center justify-center"
                        >
                        <img :src="selectedEventNama.foto_image" alt="Foto Event" />
                    </div>
                </div>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Nomor Pertandingan</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{selectedNomorPertandinganNama.nomor}} - {{selectedNomorPertandinganNama.gender}}
                    </dd>
                </dl>
                <div
                    class="col-span-2 mb-5 p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 sm:col-span-1 dark:border-gray-600"
                    >
                    <dt
                        class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                        >
                        Lokasi
                    </dt>
                    <dd class="flex items-center text-gray-500 dark:text-gray-400">
                        <IconMapPinFilled class="w-4 h-4 mr-5 ml-2" />
                        <span>{{selectedEventNama.lokasi}}</span>
                    </dd>
                </div>
                <div
                    class="col-span-2 mb-5 p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 sm:col-span-1 dark:border-gray-600"
                    >
                    <dt
                        class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                        >
                        Atlet yang berprestasi
                    </dt>
                    <dd class="flex items-center text-gray-500 dark:text-gray-400">
                        <ul>
                            <li v-for="(item) in selectedAtletNama" :key="item.id">

                                <Link
                                    :href="`/athlete/detail/${item.id}`"
                                    @click="closeDrawer()"
                                    class="grid font-medium rounded-md hover:bg-gray-100 hover:text-black"
                                >
                                    {{item['profil']['nama']}}
                                </Link>
                            </li>
                        </ul>
                    </dd>
                </div>
                <div
                    class="col-span-2 mb-5 p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 sm:col-span-1 dark:border-gray-600"
                    >
                    <dt
                        class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                        >
                        Pencapaian Atlet
                    </dt>
                    <dd 
                    v-if="selectedPeringkat === null"
                        class="flex items-center text-gray-500 dark:text-gray-400">
                        Tidak Ada Data
                    </dd>
                    <dd 
                    v-if="selectedPeringkat !== null"
                        class="flex items-center text-gray-500 dark:text-gray-400">
                        <div class="overflow-x-auto">
                            <table class="table-auto w-full">
                                <thead>
                                    <tr class="border-t">
                                        <th scope="col" class="text-[13px] px-6">Peringkat Atlet</th>
                                        <th scope="col" class="text-[13px] px-6">Capaian Atlet</th>
                                        <th scope="col" class="text-[13px] px-6">Capaian Lawan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b border-t">
                                        <td class="text-center text-[13px]">{{ selectedPeringkat }}</td>
                                        <td class="text-center text-[13px]">{{ selectedCapaianAtlet != null ? selectedCapaianAtlet : 'Tidak Ada Data'}} {{ selectedCapaianAtlet != null ? selectedSatuan : '' }}</td>
                                        <td class="text-center text-[13px]">{{ selectedCapaianLawan != null ? selectedCapaianLawan : 'Tidak Ada Data'}} {{ selectedCapaianLawan != null ? selectedSatuan : '' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </dd>
                </div>
                <div
                    class="col-span-2 mb-5 p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 sm:col-span-1 dark:border-gray-600"
                    >
                    <dt
                        class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                        >
                        Pelatih Atlet yang berprestasi
                    </dt>
                    <dd class="flex items-center text-gray-500 dark:text-gray-400">
                        <ul>
                            <li 
                                v-for="(item) in selectedPelatih" :key="item.id">
                                <Link
                                    :href="`/coach/detail/${item.id}`"
                                    @click="closeDrawer()"
                                    class="grid font-medium rounded-md hover:bg-gray-100 hover:text-black"
                                >
                                    {{item.profil.nama}}
                                </Link>
                                <!-- <div v-if="item"></div> -->
                            </li>
                        </ul>
                    </dd>
                </div>
                <!-- <div class="flex bottom-0 left-0 justify-center pb-4 space-x-4 w-full"> -->
                <!--     <button -->
                <!--         type="button" -->
                <!--         class="text-white w-full inline-flex items-center justify-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" -->
                <!--         @click="previewToUpdateDrawer(selectedData)" -->
                <!--         > -->
                <!--         <IconEdit class="w-4 h-4 mr-2 -ml-1" /> -->
                <!--         Edit -->
                <!--     </button> -->
                <!--     <button -->
                <!--         type="button" -->
                <!--         class="inline-flex w-full items-center text-white justify-center bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900" -->
                <!--         @click="deleteModal(selectedData)" -->
                <!--         > -->
                <!--         <IconTrash class="w-4 h-4 mr-2 -ml-1" /> -->
                <!--         Delete -->
                <!--     </button> -->
                <!-- </div> -->
                <div class="aspect-w-3 aspect-h-2">
                    <dt
                        class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                        >
                        Bukti Prestasi
                    </dt>
                    <div
                        class="col col-span-2 p-2 w-auto bg-gray-100 rounded-lg flex items-center justify-center"
                        >
                        <img :src="selectedBuktiPrestasi !== '' ? selectedBuktiPrestasi : 'images/not_found.png'" alt="Foto Bukti Prestasi" />
                    </div>
                </div>
                <div class="aspect-w-3 aspect-h-2 mt-5">
                    <dt
                        class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                        >
                        Hasil Pertandingan
                    </dt>
                    <div
                        class="col col-span-2 p-2 w-auto bg-gray-100 rounded-lg flex items-center justify-center"
                        >
                        <img :src="selectedHasilPertandingan !== '' ? selectedHasilPertandingan : 'images/not_found.png'" alt="Foto Hasil Pertandingan" />
                    </div>
                </div>
            </div>
            <!-- Delete All Modal -->
            <div
                id="delete-all-modal"
                tabindex="-1"
                class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full"
                >
                <div class="relative w-full h-auto max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                            >
                            <IconX class="w-5 h-5" />
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="p-6 text-center">
                            <IconInfoCircle class="w-16 h-16 mx-auto text-gray-400" />
                            <h3
                                class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400"
                                >
                                Apakah anda yakin menghapus seluruh data?
                            </h3>
                            <button
                                @click="deleteAllData()"
                                type="button"
                                class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2"
                                >
                                Ya, saya yakin
                            </button>
                            <button
                                @click="closeModal()"
                                type="button"
                                class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
                                >
                                Tidak, batalkan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Delete Selected Modal -->
            <div
                id="delete-selected-modal"
                tabindex="-1"
                class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full"
                >
                <div class="relative w-full h-auto max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                            >
                            <IconX class="w-5 h-5" />
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="p-6 text-center">
                            <IconInfoCircle class="w-16 h-16 mx-auto text-gray-400" />
                            <h3
                                class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400"
                                >
                                Apakah anda yakin menghapus seluruh data yang di checklist?
                            </h3>
                            <button
                                @click="deleteSelectedData()"
                                type="button"
                                class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2"
                                >
                                Ya, saya yakin
                            </button>
                            <button
                                @click="closeModal()"
                                type="button"
                                class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
                                >
                                Tidak, batalkan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Delete Modal -->
            <div
                id="verify-modal"
                tabindex="-1"
                class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full"
                >
                <div class="relative w-full h-auto max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                            >
                            <IconX class="w-5 h-5" />
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="p-6 text-center">
                            <IconInfoCircle class="w-16 h-16 mx-auto text-gray-400" />
                            <h3
                                class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400"
                                >
                                {{ !selectedData.is_verified ? 'Apakah anda yakin memverifikasi data ini?' : 'Apakah anda yakin membatalkan verifikasi data ini?' }}
                            </h3>
                            <button
                                @click="verifyData(selectedData.id)"
                                type="button"
                                class="text-white font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2"
                                :class="{
                                    'bg-green-600 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 ': !selectedData.is_verified,
                                    'bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 ': selectedData.is_verified
                                }"
                                >
                                Ya, saya yakin
                            </button>
                            <button
                                @click="closeModal()"
                                type="button"
                                class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
                                >
                                Tidak, batalkan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div
                id="delete-modal"
                tabindex="-1"
                class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full"
                >
                <div class="relative w-full h-auto max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                            >
                            <IconX class="w-5 h-5" />
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="p-6 text-center">
                            <IconInfoCircle class="w-16 h-16 mx-auto text-gray-400" />
                            <h3
                                class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400"
                                >
                                Apakah anda yakin menghapus data {{selectedData.nama}}?
                            </h3>
                            <button
                                @click="deleteData(selectedData.id)"
                                type="button"
                                class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2"
                                >
                                Ya, saya yakin
                            </button>
                            <button
                                @click="closeModal()"
                                type="button"
                                class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
                                >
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
import { Head, Link, router, useForm } from '@inertiajs/vue3'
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
    IconSquareRoundedPlusFilled,
    IconCheck,
} from '@tabler/icons-vue';
import PhotoUploader from './PhotoUploader.vue';
import Pagination from './Pagination.vue';
import axios from 'axios';
import {IconUserPlus} from '@tabler/icons-vue';
import {IconChecklist} from '@tabler/icons-vue';
import { IconQuestionMark } from '@tabler/icons-vue';

const props = defineProps({
    data: {
        type: Array,
        required: true
    },
    event: {
        type: Array,
        required: true
    },
    cabor: {
        type: Array,
        required: true
    },
    nomorPertandingans: {
        type: Array,
        required: true
    },
    fase: {
        type: Array,
        required: true
    },
    jenis_event: {
        type: Object,
        required: true
    },
})

onMounted(() => {
    initFlowbite()
})

const title = computed(() => {
    return 'Prestasi'
})

const selectedData = ref({})
const drawer = ref(null)
const modal = ref(null)
const modal2 = ref(null)
const isDestroyed = ref(false)
const idCheckedArray = ref([])
const checkedAll = ref(false)
const currentPage = ref(1)
const perPage = ref(5)
const search = ref('')
const totalFilteredData = ref(0)
const perPageItems = ref([5, 10, 25, 50 , 100])
const isPhotoRemoved = ref(false)
const isPhotoKtpRemoved = ref(false)
const editedPhoto = ref(null)
let editedData = useForm({
    nama: '',
    jenis: '',
    lokasi: '',
    tanggal_mulai: '',
    tanggal_selesai: '',
    foto: '',
})

const excelFields = ref({
    "Nama Event" : "event.nama",
    "Lokasi Event" : "event.lokasi",
    "Cabang Olahraga" : "cabor.nama",
    "Sport Gender" : "nomor_pertandingan.gender",
    "Nomor Pertandingan" : "nomor_pertandingan.nomor",
    "Fase" : "fase_pertandingan.fase",
    "Medali" : "medali",
    "Atlet yang berprestasi" : {
        callback:async (row) =>{
            let athletes = []
            for(let i = 0; i < row.atlet_id.length; i++){
                await axios.get(`/getAtletAwarded/${row.atlet_id[i]}`)
                    .then((response) => {
                        athletes.push(response.data[0].profil.nama)
                    })
                    .catch((error) => {
                        console.log(error)
                    })
            }

            let namaAtlet = ""
            athletes.forEach((name)=>{
                namaAtlet += name +", "
            })

            return namaAtlet
        }
    }
})

const eventType = ref([])
let eventArray = ref([])
let jenisEventArray = ref([])

const filterByJenisEvent = (type) => {
    if(!eventType.value.includes(type)){
        eventType.value.push(type)
        console.log(eventType, type)
    }else{
        const index = eventType.value.indexOf(type)
        if (index > -1) {
            eventType.value.splice(index, 1)
        }
        console.log(eventType, type)
    }
}

const filterByCabor = (cabor) => {
    if(!eventArray.value.includes(cabor)){
        eventArray.value.push(cabor)
    }else{
        const index = eventArray.value.indexOf(cabor)
        if (index > -1) {
            eventArray.value.splice(index, 1)
        }
    }
}

const eventSelected = ref('')
const caborSelected = ref('')
const coachSelected = ref('')
const nomorPertandingan = ref([])
const eventNama = ref('')
const caborNama = ref('')
const nomorPertandinganNama = ref('')
const faseNama = ref('')
const pelatih = ref([])
const atlet = ref([])
const selectedAtlet = ref([])


const selectedEventNama = ref('')
const selectedCaborNama = ref('')
const selectedNomorPertandinganNama = ref('')
const selectedFaseNama = ref('')
const selectedAtletNama = ref([])
const selectedBuktiPrestasi = ref('')
const selectedHasilPertandingan = ref('')
const selectedPelatih = ref({})
const selectedPeringkat = ref('')
const selectedCapaianAtlet = ref('')
const selectedCapaianLawan = ref('')
const selectedSatuan = ref('')

const satuan = ref([
    {id:'menit', nama:'menit'},
    {id:'detik', nama:'detik'},
    {id:'meter', nama:'meter'},
    {id:'Kg', nama:'Kg'},
    {id:'Poin', nama:'Poin'},
])

const changeEvent = (event, item) => {
    // dont submit form when button click changeEvent
    event.preventDefault()

    eventSelected.value = item.id
    form.event = item.id
    eventNama.value = item.nama
    form.nama_event_baru = ''
    form.jenis_event = ''
    form.tahun = ''
    form.cabor = ''
    caborSelected.value = ''
    coachSelected.value = ''
    caborNama.value = ''
    form.nomor_pertandingan = ''
    nomorPertandingan.value = ''
    nomorPertandinganNama.value = ''
    form.fase = ''
    faseNama.value = ''
    form.medali = ''
    form.pelatih_id = ''
    form.atlet_id = ''

    // close dropdown
    const dropdown = document.querySelector('#dropdownSearch1')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')
}

const eventBaru = (event) => {
    event.preventDefault()
    eventSelected.value = ''
    form.event = 'eventbaru'
    eventNama.value = 'Event Baru'
    form.jenis_event = ''
    form.tahun = ''
    form.cabor = ''
    caborSelected.value = ''
    coachSelected.value = ''
    caborNama.value = ''
    form.nomor_pertandingan = ''
    nomorPertandingan.value = ''
    nomorPertandinganNama.value = ''
    form.fase = ''
    faseNama.value = ''
    form.medali = ''
    form.pelatih_id = ''
    form.atlet_id = ''
    // close dropdown
    const dropdown = document.querySelector('#dropdownSearch1')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')
}


const changeCabor = (event,item) => {
    event.preventDefault()
    caborSelected.value = item.id
    coachSelected.value = item.id
    form.cabor = item.id
    caborNama.value = item.nama
    form.nomor_pertandingan = ''
    nomorPertandingan.value = ''
    nomorPertandinganNama.value = ''
    form.fase = ''
    faseNama.value = ''
    form.medali = ''
    form.atlet_id = ''

    // remove all checked checkbox-atlet
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })

    const dropdown = document.querySelector('#dropdownSearch2')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')
    if (form.nama_event_baru === '') {
        axios.get(`/getNomorPertandingan/${eventSelected.value}/${caborSelected.value}`)
        .then((response) => {
            nomorPertandingan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
    }

    axios.get(`/getCoach/${caborSelected.value}`)
        .then((response) => {
            pelatih.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

    axios.get(`/getAtlet/${coachSelected.value}`)
        .then((response) => {
            atlet.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

}

const getPelatih = (item) => {
    axios.get(`/getAtlet/${item}`)
        .then((response) => {
            atlet.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

const getPelatihAwarded = (pelatih_id) => {
    selectedPelatih.value = {}
    axios.get(`/getCoachAwarded/${pelatih_id}`)
        .then((response) => {
            selectedPelatih.value = response.data
        }).catch((error) => {
            console.log(error)
        })
}

const getAtletAwarded = (atlet_id) => {
    selectedAtletNama.value = []
    for(let i = 0; i < atlet_id.length; i++){
        axios.get(`/getAtletAwarded/${atlet_id[i]}`)
            .then((response) => {
                selectedAtletNama.value.push(response.data[0])
            })
            .catch((error) => {
                console.log(error)
            })
    }
    console.log(selectedAtletNama.value);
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

const daftarAtletTerpilih = ref([])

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
    form.atlet_id = selectedAtlet.value

    daftarAtletTerpilih.value = []
    for (let i = 0; i < form.atlet_id.length; i++){
        axios.get(`/getAtletAwarded/${form.atlet_id[i]}`)
            .then((response) => {
                daftarAtletTerpilih.value.push(response.data[0])
            })
            .catch((error) => {
                console.log(error)
            }) 
    }
}

const cariEvent = ref('')
const cariEventNomorPertandingan = ref('')
const cariJenisEvent = ref('')
const cariCabor = ref('')
const cariPelatih = ref('')
const cariAtlet = ref('')

const filteredPelatih = computed(() => {
    return pelatih.value.filter((item) => {
        return item.profil.nama.toLowerCase().includes(cariPelatih.value.toLowerCase())
    })
})

const filteredAtlet = computed(() => {
    return atlet.value.filter((item) => {
        return item.profil.nama.toLowerCase().includes(cariAtlet.value.toLowerCase())
    })
})


const filteredCabor = computed(() => {
    return props.cabor.filter((item) => {
        return item.nama.toLowerCase().includes(cariCabor.value.toLowerCase())
    })
})


const filteredEvent = computed(() => {
    return props.event.filter((item) => {
        return item.nama.toLowerCase().includes(cariEvent.value.toLowerCase())
    })
})

const filteredJenisEvent = computed(() => {
    return props.jenis_event.filter((item) => {
    return item.nama.toLowerCase().includes(cariJenisEvent.value.toLowerCase())
    });
});


const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    // tanpa filter
    if (search.value && eventArray.value.length <= 0 && eventType.value.length <= 0) {
        data = props.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    // hanya filter by cabor 
    }else if(eventArray.value.length > 0 && !search.value && eventType.value.length <= 0){
        data = props.data.filter((item) => {
            return eventArray.value.includes(item.cabor.nama)
        })
        totalFilteredData.value = data.length
    // hanya filter jenis event
    } else if (eventType.value.length > 0 && !search.value && eventArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return eventType.value.includes(item.event.jenis)
        })
        totalFilteredData.value = data.length
    }
        // jenis dan cabor
    else if (eventType.value.length > 0 && eventArray.value.length > 0 && !search.value) {
        data = props.data.filter((item) => {
            return eventArray.value.includes(item.cabor.nama) && eventType.value.includes(item.event.jenis)
        })
        totalFilteredData.value = data.length
    }
    // pencarian dan cabor
    else if (eventArray.value.length > 0 && search.value) {
        data = props.data.filter((item) => {
            return eventArray.value.includes(item.cabor.nama) && item.event.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }
    // pencarian dan jenis
    else if (eventType.value.length > 0 && search.value) {
        data = props.data.filter((item) => {
            return eventType.value.includes(item.event.jenis) && item.event.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }else{
        data = props.data
    }
    return data.slice(start, end)

})

const totalPages = computed(() => {
    if (search.value || eventArray.value.length > 0) {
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
    cabor: '',
    nomor_pertandingan: '',
    nomor_pertandingan_baru: '',
    fase: '',
    medali: '',
    pelatih_id: '',
    atlet_id: '',
    fotoBuktiPrestasi: '',
    fileBuktiPrestasi: '',
    fotoHasilPertandingan: '',
    fileHasilPertandingan: '',
    jenis_event: '',
    tahun: '',
    lokasi: '',
    gender:'',
    satuan :''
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

const verifyModal = (field) => {
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#verify-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const previewDrawer = (field) => {
    selectedData.value = Object.assign({}, field)
    selectedEventNama.value = field.event
    selectedCaborNama.value = field.cabor
    selectedNomorPertandinganNama.value = field.nomor_pertandingan
    selectedFaseNama.value = field.fase
    selectedBuktiPrestasi.value = field.bukti_prestasi
    selectedHasilPertandingan.value = field.hasil_pertandingan
    selectedPelatih.value = field.pelatih
    selectedPeringkat.value = field.peringkat_atlet
    selectedCapaianAtlet.value = field.capaian_atlet
    selectedCapaianLawan.value = field.capaianl_lawan
    selectedSatuan.value = field.satuan
    getAtletAwarded(field.atlet_id)
    getPelatihAwarded(field.pelatih_id)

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
    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const closeDrawer = () => {
    isDestroyed.value = true
    isPhotoRemoved.value = false
    isPhotoKtpRemoved.value = false
    selectedData.value = Object.assign({}, {})
    drawer.value.hide()
}

const upFoto = (event) => {
    form.fotoBuktiPrestasi = event.value[0]
    form.fileBuktiPrestasi = event.value
}
const upFotoHasilPertandingan = (event) => {
    form.fotoHasilPertandingan = event.value[0]
    form.fileHasilPertandingan = event.value

}

const editFoto = (event) => {
    editedPhoto.value = event.value
}

const verifyData = (id) => {
    router.post(`/achievement/verify/${id}`,
        {
            _method: 'PUT',
            data: {
                is_verified: !selectedData.value.is_verified
            }
        },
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

const editData = () => {
    let foto = null

    !isPhotoRemoved.value ? foto = selectedData.value.foto : foto = editedPhoto.value

    editedData = {
        nama: selectedData.value.nama,
        jenis: selectedData.value.jenis,
        lokasi: selectedData.value.lokasi,
        tanggal_mulai: selectedData.value.tanggal_mulai,
        tanggal_selesai: selectedData.value.tanggal_selesai,
        foto: foto,
        is_photo_removed: isPhotoRemoved.value
    }


    router.post(`/achievement/${selectedData.value.id}`,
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
    router.delete(`/achievement/${id}`, {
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
    router.post('/achievement', form,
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
        idCheckedArray.value = data.map((item) => item.id)
    }

}

function handleCheckboxClick(event, id){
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

function deleteSelectedData(){
    router.delete('/achievement', {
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
    router.delete('/trunc/achievement', {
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
    eventArray.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-event-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options)
}

let showAddNomrPertandingan = false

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
