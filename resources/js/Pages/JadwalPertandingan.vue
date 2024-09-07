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
                                <span class="text-gray-500">Total Jadwal: </span>
                                <span class="dark:text-white">{{ data.length }}</span>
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
                                            @click="perPage = data.length">
                                            Semua
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- show data setting section end -->

                            <button @click="createModal"
                                v-if="$page.props.user.permissions.includes('jadwalPertandingan.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah jadwal pertandingan
                            </button>

                        </div>
                    </div>
                    <!-- functional bar end-->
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
                                    <th scope="col" class="p-4 text-center">Event</th>
                                    <th scope="col" class="p-4 text-center">Lokasi</th>
                                    <th scope="col" class="p-4 text-center">Jadwal</th>
                                    <th scope="col" class="p-4 text-center">Keterangan</th>
                                    <th scope="col" class="p-4 text-center">Hasil Pertandingan</th>
                                    <th scope="col" class="p-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="5" class="p-4 text-center">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{ search ? 'Atlet tidak ditemukan' : 'Tidak ada data venue event' }}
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
                                    <td class="px-4 py-3">
                                        <!-- <div class="flex flex-col"> -->
                                        <div class="text-lg">{{ field.event.nama }}</div>
                                        <!-- <div class="flex flex-col items-center"> -->
                                        <table class="">
                                            <tr class="bg-sky-50 font-bold">
                                                <td class="text-[10pt]">Cabor</td>
                                                <td class="text-[10pt]">:</td>
                                                <td class="text-[10pt]">{{ field.cabor.nama }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-[10pt]">Nomor</td>
                                                <td class="text-[10pt]">:</td>
                                                <td class="text-[10pt]">{{ field.nomor.nomor }}</td>
                                            </tr>
                                            <tr class="bg-sky-50">
                                                <td class="text-[10pt]">Pertandingan</td>
                                                <td class="text-[10pt]">:</td>
                                                <td class="text-[10pt]">{{ field.pertandingan }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-[10pt]">Babak</td>
                                                <td class="text-[10pt]">:</td>
                                                <td class="text-[10pt]">{{ field.babak }}</td>
                                            </tr>
                                        </table>
                                        <!-- </div> -->
                                        <!-- </div> -->
                                    </td>

                                    <td class="px-4 py-3">
                                        <table>
                                            <tr>
                                                <td class="text-sm">Hari</td>
                                                <td class="text-sm">:</td>
                                                <td class="text-[10pt] font-extrabold">{{ dateFormat(field.tanggal) }}
                                                </td>
                                            </tr>
                                            <tr class="bg-sky-50">
                                                <td class="text-sm">Mulai</td>
                                                <td class="text-sm">:</td>
                                                <td class="text-sm">{{ field.jam_mulai }} WIB</td>
                                            </tr>
                                            <tr>
                                                <td class="text-sm">Selesai</td>
                                                <td class="text-sm">:</td>
                                                <td class="text-sm">{{ field.jam_selesai }} WIB</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col font-medium px-2 py-0.5 rounded items-center">
                                            <div class="text-md text-center">{{ field.venue_event.nama_venue }}</div>
                                            <div class="flex flex-row text-xs">
                                                {{ field.venue_event.provinsi }},
                                            </div>
                                            <div @click="openMapLocation(field.venue_event.lokasi_map)"
                                                class="flex flex-row items-center cursor-pointer">
                                                <IconMapPinFilled class="text-xs w-4 text-red-700" />
                                                <div class="text-xs">Buka Lokasi di MAP</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class=" text-xs font-medium px-2 py-0.5 rounded">
                                            {{ field.keterangan }}
                                        </span>
                                        <table>
                                            <tr>
                                                <td class="text-[8pt]">Created By</td>
                                                <td class="text-[8pt]">:</td>
                                                <td class="text-[8pt]">{{ field.created_by != null ? field.created_by :
                                                    '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-[8pt]">Updated By</td>
                                                <td class="text-[8pt]">:</td>
                                                <td class="text-[8pt]">{{ field.updated_by != null ? field.updated_by :
                                                    'no data updated' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td>
                                        <div class="flex flex-col items-center space-y-4 pr-2">
                                            <div class="flex flex-col items-center space-y-4">

                                                <button @click="previewHasilModal(field.id)" id="btn-drawer-preview"
                                                    type="button" aria-controls="drawer-read-product-advanced"
                                                    class="py-2 px-3 flex items-center text-xs font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                    <!-- <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" /> -->
                                                    Hasil Pertandingan
                                                </button>
                                                <div v-if="field.atlet_id == 'null'" class="text-center text-[8pt]">
                                                    Tambahkan Atlet Dahulu
                                                </div>
                                                <button v-else @click="tambahHasilDrawer(field)" id="btn-drawer-preview"
                                                    type="button" aria-controls="drawer-read-product-advanced"
                                                    class="py-2 px-3 flex items-center text-xs font-medium text-center text-blue-500 focus:outline-none bg-white rounded-lg border border-blue-700 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                    <!-- <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" /> -->
                                                    Tambah Hasil
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex flex-row items-center space-x-2">
                                            <div class="flex flex-col items-center space-y-4">
                                                <button
                                                    v-if="$page.props.user.permissions.includes('jadwalPertandingan.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                    @click="updateAtletModal(field)" id="btn-drawer-update"
                                                    type="button" aria-controls="drawer-update-product"
                                                    class="py-2 px-3 flex items-center text-[8pt] font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                    <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                    Edit Atlet
                                                </button>
                                                <button
                                                    v-if="$page.props.user.permissions.includes('jadwalPertandingan.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                    @click="updateModal(field)" id="btn-drawer-update" type="button"
                                                    aria-controls="drawer-update-product"
                                                    class="py-2 px-3 flex items-center text-[8pt] font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                    <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                    Edit Jadwal
                                                </button>

                                            </div>
                                            <div class="flex flex-col items-center space-y-4">
                                                <button @click="previewDrawer(field)" id="btn-drawer-preview"
                                                    type="button" aria-controls="drawer-read-product-advanced"
                                                    class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                    <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                    Preview
                                                </button>
                                                <button
                                                    v-if="$page.props.user.permissions.includes('jadwalPertandingan.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                    type="button"
                                                    class="text-red-600 inline-flex justify-center items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900"
                                                    @click="deleteModal(field)">
                                                    <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                                                    Delete
                                                </button>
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
                                {{ filteredData.length ? (currentPage - 1) * perPage + 1 : 0 }} - {{
                                    filteredData.length ?
                                        (currentPage - 1) * perPage + filteredData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ search || tanggal || caborArray.length || provinsiArray.length ? totalFilteredData :
                                    data.length }}
                            </span>
                            data
                        </span>
                        <Pagination :totalPages="totalPages" :perPage="perPage" :currentPage="currentPage"
                            @pageChanged="onPageChanged" />
                    </nav>
                    <!-- table section end -->

                    <!-- form add jadwal section -->
                    <div id="create-product-modal" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                        <div class="relative w-full max-w-3xl h-full md:h-full">
                            <!-- Modal content -->
                            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                <!-- Modal header -->
                                <div
                                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <div class="flex flex-col">
                                            Tambah Jadwal Pertandingan
                                            <div class="flex flex-row">
                                                <small class="text-red-800 pr-2">*</small>
                                                <small class="text-[12px] font-normal text-gray-500">Wajib Diisi</small>
                                            </div>
                                        </div>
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
                                                Pilih Event<sup class="text-red-900">*</sup>
                                            </label>
                                            <select v-model="form.event_id" id="event"
                                                @change="eventChange($event.target.value)"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                required>
                                                <option value="" disabled>Pilih Event</option>
                                                <option v-for="item in event" :key="item.id" :value="item.id">
                                                    {{ item.nama }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="cabor"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Cabor
                                            </label>

                                            <button :disabled="form.event_id == ''" id="dropdownSearchButton"
                                                data-dropdown-toggle="dropdownSearch2" data-dropdown-placement="bottom"
                                                class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                type="button">
                                                {{ form.cabor_id == '' ? 'Pilih cabor' : caborNama }}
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
                                                                {{ item.nama }}
                                                            </button>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex justify-between">
                                                <label for="nomor-pertandingan"
                                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                    Pilih Nomor Pertandingan
                                                </label>
                                                <label for="nomor-pertandingan"
                                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                </label>
                                            </div>
                                            <select :disabled="form.event_id == '' || form.cabor_id == ''"
                                                @change="nomorChange()" v-model="form.nomor_pertandingan_id"
                                                id="nomor_pertandingan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                required>
                                                <option value="" disabled>
                                                    {{ nomorPertandingan.length == 0
                                                        ? 'Nomor pertandingan tidak tersedia'
                                                        : 'Pilih nomor pertandingan' }}
                                                </option>
                                                <option value="baru">
                                                    Tambah Nomor Pertandingan
                                                </option>
                                                <option v-for="item in nomorPertandingan" :key="item.id"
                                                    :value="item.id">
                                                    {{ item.nomor }} - {{ item.gender }}
                                                </option>
                                            </select>
                                        </div>
                                        <div v-if="form.nomor_pertandingan_id === 'baru' && form.event === 'eventbaru'"
                                            class="" hidden></div>
                                        <div v-else-if="form.nomor_pertandingan_id === 'baru'" class=""></div>
                                        <div v-if="form.nomor_pertandingan_id === 'baru'">
                                            <div class="flex justify-start">
                                                <label for="nomor-pertandingan"
                                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                    Nomor Pertandingan Baru
                                                </label>
                                            </div>
                                            <input type="text" v-model="form.nomor_pertandingan_baru" name="nomor"
                                                id="nomor"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan nomor pertandingan" required />
                                        </div>
                                        <div v-if="form.nomor_pertandingan_id === 'baru'">
                                            <label for="gender"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih sports gender
                                            </label>
                                            <select v-model="form.gender" id="gender"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                required>
                                                <option value="" disabled>Pilih sport gender</option>
                                                <option v-for="item in ['PUTRA', 'PUTRI', 'TERBUKA', 'CAMPURAN']"
                                                    :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="venue"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Venue
                                            </label>

                                            <button :disabled="form.event_id == '' || form.cabor_id == ''"
                                                id="dropdownSearchButton" data-dropdown-toggle="dropdownSearchVenue"
                                                data-dropdown-placement="bottom"
                                                class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                type="button">
                                                {{ form.venue_id == '' ? 'Pilih venue' : venueNama }}
                                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                                            </button>

                                            <!-- Dropdown menu -->
                                            <div id="dropdownSearchVenue"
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
                                                        <input v-model="cariVenue" type="text" id="input-group-search"
                                                            class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                            placeholder="Cari cabor">
                                                    </div>
                                                </div>
                                                <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                                    aria-labelledby="dropdownSearchButton">
                                                    <li v-for="item in filteredVenue">
                                                        <div
                                                            class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                            <button @click="changeVenue($event, item)"
                                                                class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                                                {{ item.nama_venue }} - {{ item.provinsi }}
                                                            </button>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div>
                                            <label for="babak"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Babak
                                                Pertandingan</label>
                                            <input type="text" name="babak" id="babak"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan babak pertandingan" v-model="form.babak" />
                                        </div>
                                        <div>
                                            <label for="pertandingan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pertandingan</label>
                                            <input type="text" name="pertandingan" id="pertandingan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Riau vs ..." v-model="form.pertandingan" />
                                        </div>
                                        <div class="sm:col-span-2">
                                            <div>
                                                <label for="atlet"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                    Pilih Atlet
                                                </label>
                                                <button @click="resetAtlet" :disabled="form.cabor_id == ''"
                                                    id="dropdownSearchButton" data-dropdown-toggle="dropdownatlet"
                                                    data-dropdown-placement="bottom"
                                                    class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                    type="button">
                                                    {{ form.atlet_id == '' ? 'Pilih atlet' : selectedAtlet.length + `
                                                    atlet dipilih`}}
                                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                                </button>
                                                <!-- Dropdown menu -->
                                                <div id="dropdownatlet"
                                                    class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                                    <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                                        aria-labelledby="dropdownSearchButton">
                                                        <li v-for="item in atlet">
                                                            <div
                                                                class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                                <input :id="`checkbox-atlet-${item.id_atlet}`"
                                                                    type="checkbox" value=""
                                                                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                                <label :for="`checkbox-atlet-${item.id_atlet}`"
                                                                    class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">{{
                                                                        item.nama
                                                                    }}</label>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <button @click="addAtlet($event)"
                                                        class="flex w-full items-center p-3 text-sm font-medium text-green-600 border-t border-gray-200 rounded-b-lg bg-gray-50 dark:border-gray-600 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-red-500 hover:underline">
                                                        <span class="relative flex h-4 w-4 me-2">
                                                            <IconUserPlus
                                                                class="animate-ping absolute inline-flex h-full w-full opacity-75" />
                                                            <IconUserPlus
                                                                class="relative inline-flex rounded-full h-4 w-4" />
                                                        </span>
                                                        Tambah atlet
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="daftarAtletTerpilih.length > 0"
                                            class="sm:col-span-2 h-20 bg-gray-100 mt-2 overflow-y-auto p-2 font-medium rounded-lg">
                                            <div v-for="item in daftarAtletTerpilih">
                                                {{ item.profil.nama }}
                                            </div>
                                        </div>
                                        <div>
                                            <label for="tanggal_pertandingan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Tanggal Pertandingan
                                            </label>
                                            <input v-model="form.tanggal" type="date" name="tanggal_pertandingan"
                                                required id="tanggal_pertandingan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih" />
                                        </div>
                                        <div>
                                            <label for="jam_mulai"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Jam Mulai
                                            </label>
                                            <input v-model="form.jam_mulai" type="time" name="jam_mulai" id="jam_mulai"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih jam" />
                                        </div>
                                        <div class=""></div>
                                        <div>
                                            <label for="jam_selesai"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Jam Selesai
                                            </label>
                                            <input v-model="form.jam_selesai" type="time" name="jam_selesai"
                                                id="jam_selesai"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih jam" />
                                        </div>
                                        <div class=""></div>
                                        <div class="sm:col-span-2">
                                            <label for="alamat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Masukkan Keterangan Tambahan
                                            </label>
                                            <textarea v-model="form.keterangan" id="alamat" rows="4"
                                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Tulis keterangan tambahan">
                                    </textarea>
                                        </div>
                                    </div>
                                    <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                                        <div v-if="form.cabor_id != '' && form.venue_id != ''" class="">
                                            <button type="submit"
                                                class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                Simpan Data
                                            </button>
                                        </div>
                                        <div v-else class="">
                                            <button type=""
                                                class="w-full sm:w-auto justify-center text-white inline-flex bg-gray-200 hover:bg-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-200 dark:focus:ring-gray-200 cursor-not-allowed"
                                                disabled>
                                                Simpan Data
                                            </button>
                                        </div>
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
                    <!-- form add jadwal section end -->

                    <!-- form edit jadwal section -->
                    <div id="update-product-modal" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                        <div class="relative w-full max-w-3xl h-full md:h-full">
                            <!-- Modal content -->
                            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                <!-- Modal header -->
                                <div
                                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <div class="flex flex-col">
                                            Update Jadwal Pertandingan
                                            <div class="flex flex-row">
                                                <small class="text-red-800 pr-2 ">*</small>
                                                <small class="text-[12px] font-normal text-gray-500">Wajib Diisi</small>
                                            </div>
                                            <div class="flex w-full items-center text-sm font-medium ">
                                                <span class="relative flex h-4 w-4 me-2">
                                                    <IconAlertCircleFilled
                                                        class="animate-ping absolute inline-flex h-full w-full opacity-75 text-red-600" />
                                                    <IconAlertCircleFilled
                                                        class="relative inline-flex rounded-full h-4 w-4 text-red-600" />
                                                </span>
                                                <small class="text-[12px] font-normal text-gray-500">Data Evenet, Cabor,
                                                    dan Atlet tidak dapat diubah.</small>
                                            </div>
                                            <div class="flex w-full items-center text-sm font-medium ">
                                                <span class="relative flex h-4 w-4 me-2">
                                                    <IconAlertCircleFilled
                                                        class="animate-ping absolute inline-flex h-full w-full opacity-75 text-red-600" />
                                                    <IconAlertCircleFilled
                                                        class="relative inline-flex rounded-full h-4 w-4 text-red-600" />
                                                </span>
                                                <small class="text-[12px] font-normal text-gray-500">Jika terjadi
                                                    kesalahan pada data tersebut.</small>
                                            </div>
                                            <div class="flex w-full items-center text-sm font-medium ">
                                                <span class="relative flex h-4 w-4 me-2">
                                                    <IconAlertCircleFilled
                                                        class="animate-ping absolute inline-flex h-full w-full opacity-75 text-red-600" />
                                                    <IconAlertCircleFilled
                                                        class="relative inline-flex rounded-full h-4 w-4 text-red-600" />
                                                </span>
                                                <small class="text-[12px] font-normal text-gray-500">Silahkan
                                                    <b>Hapus</b> dan ulangi.</small>
                                            </div>
                                        </div>
                                    </h3>
                                    <button @click="closeModal" type="button"
                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                        <IconX class="w-5 h-5" />
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                </div>
                                <!-- Modal body -->
                                <form @submit.prevent="editData">
                                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                        <div>
                                            <label for="event"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Event<sup class="text-red-900">*</sup>
                                            </label>
                                            <select v-model="selectedDataToUpdate.event_id" id="event"
                                                @change="eventChange($event.target.value)"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                required disabled>
                                                <option value="" disabled>Pilih Event</option>
                                                <option v-for="item in event" :key="item.id" :value="item.id">
                                                    {{ item.nama }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="cabor"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                <b>Cabang Olahraga</b>
                                            </label>
                                            <select @change="getCabor($event.target.value)"
                                                v-model="selectedDataToUpdate.cabor_id" id="cabor" disabled
                                                class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih cabang olahraga</option>
                                                <option v-for="item in cabor" :key="item.id" :value="item.id">
                                                    {{ item.nama }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <div class="flex justify-between">
                                                <label for="nomor-pertandingan"
                                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                    Pilih Nomor Pertandingan
                                                </label>
                                                <label for="nomor-pertandingan"
                                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                </label>
                                            </div>
                                            <select
                                                :disabled="selectedDataToUpdate.event_id == '' || selectedDataToUpdate.cabor_id == ''"
                                                @change="nomorChange()" v-model="selectedDataToUpdate.nomor_id"
                                                id="nomor_pertandingan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                required>
                                                <option value="" disabled>
                                                    {{ nomorPertandingan.length == 0
                                                        ? 'Nomor pertandingan tidak tersedia'
                                                        : 'Pilih nomor pertandingan' }}
                                                </option>
                                                <option value="baru">
                                                    Tambah Nomor Pertandingan
                                                </option>
                                                <option v-for="item in nomorPertandingan" :key="item.id"
                                                    :value="item.id">
                                                    {{ item.nomor }} - {{ item.gender }}
                                                </option>
                                            </select>
                                        </div>
                                        <div v-if="selectedDataToUpdate.nomor_pertandingan_id === 'baru' && selectedDataToUpdate.event === 'eventbaru'"
                                            class="" hidden></div>
                                        <div v-else-if="selectedDataToUpdate.nomor_pertandingan_id === 'baru'" class="">
                                        </div>
                                        <div v-if="selectedDataToUpdate.nomor_pertandingan_id === 'baru'">
                                            <div class="flex justify-start">
                                                <label for="nomor-pertandingan"
                                                    class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                    Nomor Pertandingan Baru
                                                </label>
                                            </div>
                                            <input type="text" v-model="selectedDataToUpdate.nomor_pertandingan_baru"
                                                name="nomor" id="nomor"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan nomor pertandingan" required />
                                        </div>
                                        <div v-if="selectedDataToUpdate.nomor_pertandingan_id === 'baru'">
                                            <label for="gender"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih sports gender
                                            </label>
                                            <select v-model="selectedDataToUpdate.gender" id="gender"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                required>
                                                <option value="" disabled>Pilih sport gender</option>
                                                <option v-for="item in ['PUTRA', 'PUTRI', 'TERBUKA', 'CAMPURAN']"
                                                    :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>

                                        <div>
                                            <label for="venue"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                <b>Venue</b>
                                            </label>
                                            <select v-model="selectedDataToUpdate.venue_id" id="venue"
                                                class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Venue</option>
                                                <option v-for="item in venue" :key="item.id" :value="item.id">
                                                    {{ item.nama_venue }} - {{ item.provinsi }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="babak"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Babak
                                                Pertandingan</label>
                                            <input type="text" name="babak" id="babak"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan babak pertandingan"
                                                v-model="selectedDataToUpdate.babak" />
                                        </div>
                                        <div>
                                            <label for="pertandingan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pertandingan</label>
                                            <input type="text" name="pertandingan" id="pertandingan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Riau vs ..."
                                                v-model="selectedDataToUpdate.pertandingan" />
                                        </div>
                                        <div>
                                            <label for="tanggal_pertandingan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Tanggal Pertandingan
                                            </label>
                                            <input v-model="selectedDataToUpdate.tanggal" type="date"
                                                name="tanggal_pertandingan" required id="tanggal_pertandingan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih" />
                                        </div>
                                        <div>
                                            <label for="jam_mulai"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Jam Mulai
                                            </label>
                                            <input v-model="selectedDataToUpdate.jam_mulai" type="time" name="jam_mulai"
                                                id="jam_mulai"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih jam" />
                                        </div>
                                        <div class=""></div>
                                        <div>
                                            <label for="jam_selesai"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Jam Selesai
                                            </label>
                                            <input v-model="selectedDataToUpdate.jam_selesai" type="time"
                                                name="jam_selesai" id="jam_selesai"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih jam" />
                                        </div>
                                        <div class=""></div>
                                        <div class="sm:col-span-2">
                                            <label for="alamat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Masukkan Keterangan Tambahan
                                            </label>
                                            <textarea v-model="selectedDataToUpdate.keterangan" id="alamat" rows="4"
                                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Tulis keterangan tambahan">
                                    </textarea>
                                        </div>
                                    </div>
                                    <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                                        <div v-if="selectedDataToUpdate.cabor_id != '' && selectedDataToUpdate.venue_id != '' && selectedDataToUpdate.atlet_id != ''"
                                            class="">
                                            <button type="submit"
                                                class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                Simpan Data
                                            </button>
                                        </div>
                                        <div v-else class="">
                                            <button type=""
                                                class="w-full sm:w-auto justify-center text-white inline-flex bg-gray-200 hover:bg-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-200 dark:focus:ring-gray-200 cursor-not-allowed"
                                                disabled>
                                                Simpan Data
                                            </button>
                                        </div>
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
                    <!-- form add jadwal section end -->
                    
                    <!-- form edit jadwal section -->
                    <div id="update-atlet-modal" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                        <div class="relative w-full max-w-3xl h-full md:h-full">
                            <!-- Modal content -->
                            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                <!-- Modal header -->
                                <div
                                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <div class="flex flex-col">
                                            Update List Atlet
                                            <div class="flex flex-row">
                                                <small class="text-red-800 pr-2 ">*</small>
                                                <small class="text-[12px] font-normal text-gray-500">Wajib Diisi</small>
                                            </div>
                                        </div>
                                    </h3>
                                    <button @click="closeModal" type="button"
                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                        <IconX class="w-5 h-5" />
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                </div>
                                <!-- Modal body -->
                                <form @submit.prevent="editDataAtlet">
                                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                        <div>
                                            <label for="event"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Event<sup class="text-red-900">*</sup>
                                            </label>
                                            <select v-model="selectedDataToUpdate.event_id" id="event"
                                                @change="eventChange($event.target.value)"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                required disabled>
                                                <option value="" disabled>Pilih Event</option>
                                                <option v-for="item in event" :key="item.id" :value="item.id">
                                                    {{ item.nama }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="cabor"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                <b>Cabang Olahraga</b>
                                            </label>
                                            <select @change="getCabor($event.target.value)"
                                                v-model="selectedDataToUpdate.cabor_id" id="cabor" disabled
                                                class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih cabang olahraga</option>
                                                <option v-for="item in cabor" :key="item.id" :value="item.id">
                                                    {{ item.nama }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <div>
                                                <label for="atlet"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                    Pilih Atlet
                                                </label>
                                                <button @click="resetAtlet" 
                                                    id="dropdownSearchButton" data-dropdown-toggle="dropdownatlet2"
                                                    data-dropdown-placement="bottom"
                                                    class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                    type="button">
                                                    {{ form.atlet_id == '' ? 'Pilih atlet' : selectedAtlet.length + `
                                                    atlet dipilih`}}
                                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                                </button>
                                                <!-- Dropdown menu -->
                                                <div id="dropdownatlet2"
                                                    class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                                    <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                                        aria-labelledby="dropdownSearchButton">
                                                        <li v-for="item in atlet">
                                                            <div
                                                                class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                                <input :id="`checkbox-atlet-${item.id_atlet}`"
                                                                    type="checkbox" value=""
                                                                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                                <label :for="`checkbox-atlet-${item.id_atlet}`"
                                                                    class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">{{
                                                                        item.nama
                                                                    }}</label>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <button @click="addAtlet($event)"
                                                        class="flex w-full items-center p-3 text-sm font-medium text-green-600 border-t border-gray-200 rounded-b-lg bg-gray-50 dark:border-gray-600 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-red-500 hover:underline">
                                                        <span class="relative flex h-4 w-4 me-2">
                                                            <IconUserPlus
                                                                class="animate-ping absolute inline-flex h-full w-full opacity-75" />
                                                            <IconUserPlus
                                                                class="relative inline-flex rounded-full h-4 w-4" />
                                                        </span>
                                                        Tambah atlet
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="daftarAtletTerpilih.length > 0"
                                            class="sm:col-span-2 h-20 bg-gray-100 mt-2 overflow-y-auto p-2 font-medium rounded-lg">
                                            <div v-for="item in daftarAtletTerpilih">
                                                {{ item.profil.nama }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                                        <div v-if="selectedDataToUpdate.cabor_id != '' && selectedDataToUpdate.venue_id != '' && selectedDataToUpdate.atlet_id != ''"
                                            class="">
                                            <button type="submit"
                                                class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                Simpan Data
                                            </button>
                                        </div>
                                        <div v-else class="">
                                            <button type=""
                                                class="w-full sm:w-auto justify-center text-white inline-flex bg-gray-200 hover:bg-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-200 dark:focus:ring-gray-200 cursor-not-allowed"
                                                disabled>
                                                Simpan Data
                                            </button>
                                        </div>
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
                    <!-- form add jadwal section end -->

                    <!-- delete modal confirmation section -->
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
                                        Apakah anda yakin menghapus jadwal untuk cabor
                                        <b>{{ selectedData.cabor?.nama }}</b> di event
                                        <b>{{ selectedData.event?.nama }}</b>?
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
                    <!-- delete modal confirmation section end -->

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
                                        nomor <b>{{ selectedData.nomor?.nomor }} - {{ selectedData.nomor?.gender != null
                                            ?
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

                    <!-- detail jadwal modal section -->
                    <div id="detail-jadwal-modal" tabindex="-1"
                        class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative w-full h-auto max-w-md max-h-full">
                            <div class="relative bg-gray-50 rounded-lg shadow dark:bg-gray-700">
                                <button type="button" @click="closeModal()"
                                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white">
                                    <IconX class="w-5 h-5" />
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-6 text-center">
                                    <!-- <IconInfoCircle class="w-16 h-16 mx-auto text-gray-400" /> -->
                                    <h3 class="mb-5 text-lg font-bold text-gray-500 dark:text-gray-400">
                                        {{ selectedEventNama }}
                                    </h3>
                                    <div class="font-bold">
                                        {{ selectedDataVenue.nama_venue }}
                                    </div>
                                    <div class="">
                                        <small>Alamat:
                                            {{ selectedData.alamat_lengkap_pertandingan }},
                                            {{ selectedData.kabupaten }},
                                            {{ selectedData.provinsi }},
                                        </small>
                                    </div>
                                    <div class=""><small>Cabor: {{ selectedCaborNama }}</small></div>
                                    <div class=""><small>Nomor pertandingan: {{ selectedNomorPertandingan.nomor }},
                                            {{ selectedNomorPertandingan.gender }}</small>
                                    </div>
                                    <div class="bg-sky-50">
                                        <div class="underline font-bold"><small>Peserta</small></div>
                                        <dd>
                                            <ul>
                                                <li v-for="(item) in selectedAtletNama" :key="item.id">

                                                    <a :href="`/athlete/detail/${item.id}`" @click="closeDrawer()"
                                                        class="text-lg font-medium rounded-md hover:bg-gray-100 hover:text-black">
                                                        {{ item['profil']['nama'] }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </dd>
                                    </div>
                                    <div class="">{{ dateFormat(selectedData.tanggal) }}</div>
                                    <div class="">{{ selectedData.jam_mulai }} s.d {{ selectedData.jam_selesai }}</div>
                                    <div @click="openMapLocation(selectedDataVenue.lokasi_map)"
                                        class="flex justify-center space-x-2 my-2 cursor-pointer">
                                        <div class="">
                                            <IconMapPinFilled class="text-red-700 h-4" />
                                        </div>
                                        <div class="font-bold text-sm">Buka Map</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- detail jadwal modal section end -->

                    <!-- Tambah Hasil modal section -->
                    <div id="form-tambah-hasil-pertandingan" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                        <div class="relative w-full max-w-3xl h-full md:h-full">
                            <!-- Modal content -->
                            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                <!-- Modal header -->
                                <div
                                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <div class="flex flex-col">
                                            Tambah Hasil Pertandingan
                                            <div class="">{{ dateFormat(selectedData.tanggal) }}</div>
                                            <div class="flex flex-row">
                                                <small class="text-red-800 pr-2">*</small>
                                                <small class="text-[12px] font-normal text-gray-500">Wajib Diisi</small>
                                            </div>
                                        </div>
                                    </h3>
                                    <button @click="closeModal" type="button"
                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                        <IconX class="w-5 h-5" />
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                </div>
                                <!-- Modal body -->
                                <form @submit.prevent="submitDataHasil">
                                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                        <div>
                                            <label for="cabor"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Cabor</label>
                                            <input type="text" name="cabor" id="cabor"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan cabor pertandingan" v-model="selectedCaborNama"
                                                disabled />
                                        </div>
                                        <div>
                                            <label for="nomor"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nomor
                                                Pertandingan</label>
                                            <input type="text" name="nomor" id="nomor"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan nomor pertandingan"
                                                :value="selectedNomorPertandingan + '-' + selectedNomorPertandinganGender"
                                                disabled />
                                        </div>
                                        <div>
                                            <label for="babak"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Babak
                                                Pertandingan</label>
                                            <input type="text" name="babak" id="babak"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan babak pertandingan" v-model="selectedData.babak"
                                                disabled />
                                        </div>
                                        <div>
                                            <label for="pertandingan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pertandingan</label>
                                            <input type="text" name="pertandingan" id="pertandingan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Riau vs ..." v-model="selectedData.pertandingan"
                                                disabled />
                                        </div>
                                        <div>
                                            <label for="peringkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Peringkat</label>
                                            <input type="text" name="peringkat" id="peringkat"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Peringkat atlet"
                                                v-model="formHasilPertandingan.peringkat" />
                                        </div>
                                        <div>
                                            <label for="medali"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Medali
                                            </label>
                                            <select required v-model="formHasilPertandingan.medali" id="medali"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Medali</option>
                                                <option v-for="item in ['Emas', 'Perak', 'Perunggu', 'Tidak Ada']"
                                                    :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="satuan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Tipe Hasil Pertandingan
                                            </label>
                                            <select required v-model="formHasilPertandingan.satuan" id="satuan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Tipe Hasil Pertandingan Hasil
                                                    Pertandingandaraan</option>
                                                <option v-for="item in ['Skor', 'Poin', 'Angkatan/Beban', 'Waktu']"
                                                    :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="hasil"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Hasil</label>
                                            <input type="text" name="hasil" id="hasil"
                                                :disabled="formHasilPertandingan.satuan == ''"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                :placeholder="formHasilPertandingan.satuan == 'Skor' ? 'Contoh: 12 - 0' : formHasilPertandingan.satuan == 'Poin' ? 'Contoh: 120' : formHasilPertandingan.satuan == 'Angkatan/Beban' ? 'Contoh: 100kg' : formHasilPertandingan.satuan == 'Waktu' ? 'Contoh: 120 detik' : 'Pilih Tipe Hasil Dahulu'"
                                                v-model="formHasilPertandingan.hasil" />
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="alamat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Masukkan Keterangan Tambahan
                                            </label>
                                            <textarea v-model="formHasilPertandingan.keterangan" id="alamat" rows="4"
                                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Tulis keterangan tambahan">
                                    </textarea>
                                        </div>
                                    </div>
                                    <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                                        <!-- <div v-if="form.cabor_id != '' && form.venue_id != '' && form.atlet_id != ''" class=""> -->
                                        <button type="submit"
                                            class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                            Simpan Data
                                        </button>
                                        <!-- </div> -->
                                        <!-- <div v-else class="">
                                            <button type=""
                                            class="w-full sm:w-auto justify-center text-white inline-flex bg-gray-200 hover:bg-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-200 dark:focus:ring-gray-200 cursor-not-allowed" disabled>
                                            Simpan Data
                                        </button>
                                        </div> -->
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
                    <!-- tambah hasil modal section end -->

                    <!-- Edit Hasil modal section -->
                    <div id="form-edit-hasil-pertandingan" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                        <div class="relative w-full max-w-3xl h-full md:h-full">
                            <!-- Modal content -->
                            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                <!-- Modal header -->
                                <div
                                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <div class="flex flex-col">
                                            Edit Hasil Pertandingan
                                            <div class="">{{ dateFormat(selectedHasilToUpdate.tanggal) }}</div>
                                            <div class="flex flex-row">
                                                <small class="text-red-800 pr-2">*</small>
                                                <small class="text-[12px] font-normal text-gray-500">Wajib Diisi</small>
                                            </div>
                                        </div>
                                    </h3>
                                    <button @click="closeModal" type="button"
                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                        <IconX class="w-5 h-5" />
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                </div>
                                <!-- Modal body -->
                                <form @submit.prevent="updateHasilPertandingan()">
                                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                        <div>
                                            <label for="cabor"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Cabor</label>
                                            <input type="text" name="cabor" id="cabor"
                                                class="bg-gray-50 border border-gray-300 text-gray-400 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan cabor pertandingan"
                                                v-model="selectedHasilToUpdate.cabor" disabled />
                                        </div>
                                        <div>
                                            <label for="nomor"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nomor
                                                Pertandingan</label>
                                            <input type="text" name="nomor" id="nomor"
                                                class="bg-gray-50 border border-gray-300 text-gray-400 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan nomor pertandingan"
                                                :value="selectedHasilToUpdate.nomor + '-' + selectedHasilToUpdate.gender"
                                                disabled />
                                        </div>
                                        <div>
                                            <label for="babak"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Babak
                                                Pertandingan</label>
                                            <input type="text" name="babak" id="babak"
                                                class="bg-gray-50 border border-gray-300 text-gray-400 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Masukkan babak pertandingan"
                                                v-model="selectedHasilToUpdate.babak" disabled />
                                        </div>
                                        <div>
                                            <label for="pertandingan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pertandingan</label>
                                            <input type="text" name="pertandingan" id="pertandingan"
                                                class="bg-gray-50 border border-gray-300 text-gray-400 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Riau vs ..."
                                                v-model="selectedHasilToUpdate.pertandingan" disabled />
                                        </div>
                                        <div>
                                            <label for="peringkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Peringkat</label>
                                            <input type="text" name="peringkat" id="peringkat"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Peringkat atlet"
                                                v-model="selectedHasilToUpdate.peringkat" />
                                        </div>
                                        <div>
                                            <label for="medali"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Medali
                                            </label>
                                            <select required v-model="selectedHasilToUpdate.medali" id="medali"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Medali</option>
                                                <option v-for="item in ['Emas', 'Perak', 'Perunggu', 'Tidak Ada']"
                                                    :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="satuan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Tipe Hasil Pertandingan
                                            </label>
                                            <select required v-model="selectedHasilToUpdate.satuan" id="satuan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Tipe Hasil Pertandingan Hasil
                                                    Pertandingandaraan</option>
                                                <option v-for="item in ['Skor', 'Poin', 'Angkatan/Beban', 'Waktu']"
                                                    :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="hasil"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Hasil</label>
                                            <input type="text" name="hasil" id="hasil"
                                                :disabled="selectedHasilToUpdate.satuan == ''"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                :placeholder="selectedHasilToUpdate.satuan == 'Skor' ? 'Contoh: 12 - 0' : selectedHasilToUpdate.satuan == 'Poin' ? 'Contoh: 120' : selectedHasilToUpdate.satuan == 'Angkatan/Beban' ? 'Contoh: 100kg' : selectedHasilToUpdate.satuan == 'Waktu' ? 'Contoh: 120 detik' : 'Pilih Tipe Hasil Dahulu'"
                                                v-model="selectedHasilToUpdate.hasil" />
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="alamat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Masukkan Keterangan Tambahan
                                            </label>
                                            <textarea v-model="selectedHasilToUpdate.keterangan" id="alamat" rows="4"
                                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Tulis keterangan tambahan">
                                    </textarea>
                                        </div>
                                    </div>
                                    <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                                        <!-- <div v-if="form.cabor_id != '' && form.venue_id != '' && form.atlet_id != ''" class=""> -->
                                        <button type="submit"
                                            class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                            Simpan Data
                                        </button>
                                        <!-- </div> -->
                                        <!-- <div v-else class="">
                                            <button type=""
                                            class="w-full sm:w-auto justify-center text-white inline-flex bg-gray-200 hover:bg-gray-200 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-200 dark:focus:ring-gray-200 cursor-not-allowed" disabled>
                                            Simpan Data
                                        </button>
                                        </div> -->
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
                    <!-- edit hasil modal section end -->

                    <!-- detail jadwal modal section -->
                    <div id="detail-hasil-modal" tabindex="-1"
                        class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative w-full h-auto max-w-8xl max-h-full">
                            <div class="relative bg-gray-50 rounded-lg shadow dark:bg-gray-700">
                                <button type="button" @click="closeModal()"
                                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white">
                                    <IconX class="w-5 h-5" />
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-6 text-center">
                                    <!-- <IconInfoCircle class="w-16 h-16 mx-auto text-gray-400" /> -->
                                    <h3 class="mb-5 text-lg font-bold text-gray-500 dark:text-gray-400">
                                        Hasil Pertandingan
                                    </h3>
                                    <div class="">
                                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                            <thead
                                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                                <tr>
                                                    <th class="text-center">Hari/Tanggal</th>
                                                    <th class="text-center">Cabor</th>
                                                    <th class="text-center">Atlet</th>
                                                    <th class="text-center">Nomor</th>
                                                    <th class="text-center">Babak</th>
                                                    <th class="text-center">Tempat Tanding</th>
                                                    <th class="text-center">Pertandingan</th>
                                                    <th class="text-center">Peringkat</th>
                                                    <th class="text-center">Hasil</th>
                                                    <th class="text-center">Medali</th>
                                                    <th class="text-center">Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="text-black text-center">
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ dateFormat(hasilDetail?.jadwal?.tanggal) }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ hasilDetail.cabor?.nama != null ? hasilDetail.cabor?.nama :
                                                            'Belum ada data' }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ hasilDetail.atlet != null ? hasilDetail.atlet
                                                            : 'Belum ada data' }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ hasilDetail.nomor?.nomor != null ?
                                                            hasilDetail.nomor?.nomor + '-' + hasilDetail.nomor?.gender
                                                            :
                                                            'Belum ada data' }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ hasilDetail.babak != null ? hasilDetail.babak
                                                            : 'Belum ada data' }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ hasilDetail.venue?.nama_venue }} - {{
                                                            hasilDetail.venue?.provinsi }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ hasilDetail.laga }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ hasilDetail.peringkat }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ hasilDetail.satuan }}: {{
                                                            hasilDetail.hasil }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        {{ hasilDetail.medali }}
                                                    </td>
                                                    <td class="px-4 py-3 font-medium">
                                                        <table>
                                                            <tr>
                                                                <td class="text-[8pt]">Created By</td>
                                                                <td class="text-[8pt]">:</td>
                                                                <td class="text-[8pt]">{{ hasilDetail.created_by != null
                                                                    ? hasilDetail.created_by : '' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-[8pt]">Updated By</td>
                                                                <td class="text-[8pt]">:</td>
                                                                <td class="text-[8pt]">{{ hasilDetail.updated_by != null
                                                                    ? hasilDetail.updated_by : '' }}</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td v-if="JSON.stringify(hasilDetail) != '{}'"
                                                        class="flex flex-col items-center px-4 py-3 font-medium space-y-2">
                                                        <button
                                                            v-if="$page.props.user.permissions.includes('hasilPertandingan.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                            @click="updateHasilModal(hasilDetail)"
                                                            id="btn-drawer-update" type="button"
                                                            aria-controls="drawer-update-product"
                                                            class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                            <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                            Edit
                                                        </button>
                                                        <button
                                                            v-if="$page.props.user.permissions.includes('hasilPertandingan.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                            type="button"
                                                            class="text-red-600 inline-flex justify-center items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900"
                                                            @click="deleteHasilModal(hasilDetail)">
                                                            <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                                                            Delete
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- detail jadwal modal section end -->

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
    event: Array,
    cabor: Array,
    venue: Array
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
    return 'Jadwal Pertandingan'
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
    "Nama Atlet": "profil.nama",
    "NIK": "profil.nik",
    "Nomor Kartu Keluarga": "profil.no_kk",
    "Nomor BPJS Kesehatan": "profil.no_bpjs_kesehatan",
    "Nomor BPJS Ketenagakerjaan": "profil.no_bpjs_ketenagakerjaan",
    "Email": "profil.email",
    "Nomor HP": "profil.nomor_hp",
    "Alamat": "profil.alamat",
    "Alamat Domisili": "profil.alamat_domisili",
    "Tempat Lahir": "profil.tempat_lahir",
    "Tanggal Lahir": "profil.tanggal_lahir",
    "Jenis Kelamin": "profil.jenis_kelamin",
    "Status": "profil.status",
    "Agama": "profil.agama",
    "Pekerjaan": "profil.pekerjaan",
    "Golongan Darah": "profil.golongan_darah",
    "Tinggi": "profil.tinggi",
    "Berat": "profil.berat",
    "Ukuran Baju": "profil.ukuran_baju",
    "Ukuran Sepatu": "profil.ukuran_sepatu",
    "Ukuran Training Spek": "profil.ukuran_trainig_spek",
    "Kabupaten": "profil.kabupaten",
    "Provinsi": "profil.provinsi",
    "Kondisi Kesehatan": "kondisi_kesehatan",
    "Pendidikan Terakhir": "profil.pendidikan_terakhir",
    "Cabang Olahraga": "cabor.nama",
    "Pelatih": {
        callback: (row) => {
            if (row.pelatih)
                return row.pelatih.profil.nama
            else
                return ""
        }
    }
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
        data = props.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase());
        })
        totalFilteredData.value = data.length
    }

    // pencarian + cabor
    else if (search.value && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && !tanggal.value) {
        data = props.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && caborArray.value.includes(item.cabor.nama);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + provinsi
    else if (search.value && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && !tanggal.value) {
        data = props.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && provinsiArray.value.includes(item.venue_event.provinsi);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + tanggal
    else if (search.value && caborArray.value.length <= 0 && provinsiArray.value.length <= 0 && tanggal.value) {
        data = props.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && item.tanggal.includes(tanggal.value);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + cabor + provinsi
    else if (search.value && caborArray.value.length > 0 && provinsiArray.value.length > 0 && !tanggal.value) {
        data = props.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && caborArray.value.includes(item.cabor.nama) && provinsiArray.value.includes(item.venue_event.provinsi);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + cabor + provinsi
    else if (search.value && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && tanggal.value) {
        data = props.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && caborArray.value.includes(item.cabor.nama) && item.tanggal.includes(tanggal.value);
        })
        totalFilteredData.value = data.length
    }

    // cabor + provinsi + tanggal
    else if (!search.value && caborArray.value.length > 0 && provinsiArray.value.length > 0 && tanggal.value) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama) && provinsiArray.value.includes(item.venue_event.provinsi) && item.tanggal.includes(tanggal.value);
        })
        totalFilteredData.value = data.length
    }

    // pencarian + cabor + provinsi + tanggal
    else if (search.value && caborArray.value.length > 0 && provinsiArray.value.length > 0 && tanggal.value) {
        data = props.data.filter((item) => {
            return item.event.nama.toLowerCase().includes(search.value.toLocaleLowerCase()) && caborArray.value.includes(item.cabor.nama) && provinsiArray.value.includes(item.venue_event.provinsi) && item.tanggal.includes(tanggal.value);
        })
        totalFilteredData.value = data.length
    }

    // hanya cabor
    else if (!search.value && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && !tanggal.value) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama)
        })
        totalFilteredData.value = data.length
    }

    // cabor + provinsi
    else if (!search.value && caborArray.value.length > 0 && provinsiArray.value.length > 0 && !tanggal.value) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama) && provinsiArray.value.includes(item.venue_event.provinsi)
        })
        totalFilteredData.value = data.length
    }

    // cabor + tanggal
    else if (!search.value && caborArray.value.length > 0 && provinsiArray.value.length <= 0 && tanggal.value) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama) && item.tanggal.includes(tanggal.value)
        })
        totalFilteredData.value = data.length
    }

    // hanya provinsi
    else if (!search.value && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && !tanggal.value) {
        data = props.data.filter((item) => {
            return provinsiArray.value.includes(item.venue_event.provinsi)
        })
        totalFilteredData.value = data.length
    }

    // provinsi + tanggal
    else if (!search.value && caborArray.value.length <= 0 && provinsiArray.value.length > 0 && tanggal.value) {
        data = props.data.filter((item) => {
            return provinsiArray.value.includes(item.venue_event.provinsi) && item.tanggal.includes(tanggal.value)
        })
        totalFilteredData.value = data.length
    }

    // hanya tanggal
    else if (!search.value && caborArray.value.length <= 0 && provinsiArray.value.length <= 0 && tanggal.value) {
        data = props.data.filter((item) => {
            return item.tanggal.includes(tanggal.value);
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
    } else {
        return Math.ceil(props.data.length / perPage.value)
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
    selectedDataToUpdate.value.venue_id = field.venue_event.id
    // daftarAtletTerpilih.value = field.atlet_id
    // selectedDataToUpdate.value.nomor = field.nomor.nomor

    const targetEl = document.querySelector('#update-product-modal')
    const drawer = initModal(targetEl)
    drawer.show()
}

const closeDrawer = () => {
    selectedData.value = Object.assign({}, {})
    drawer.value.hide()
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

function updateAtletModal(field) {
    selectedDataToUpdate.value.id = field.id
    selectedDataToUpdate.value.event_id = field.event.id
    selectedDataToUpdate.value.cabor_id = field.cabor.id
    axios.get(`/peserta-event/62/${field.cabor_id}`)
        .then((response) => {
            atlet.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
        console.log(field);
    const targetEl = document.querySelector('#update-atlet-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const editDataAtlet = () => {

    console.log(selectedAtlet.value);

editedData = {
    atlet_id: selectedAtlet.value,
}


router.put(`/jadwal-pertandingan/update-atlet/${selectedDataToUpdate.value.id}`, editedData,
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