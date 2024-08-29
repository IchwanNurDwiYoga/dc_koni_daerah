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
                        <!-- search bar section start end -->

                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <!-- add new jadwal keberangkatan event section start -->
                            <button @click="createModal"
                                v-if="$page.props.user.permissions.includes('jadwalPertandingan.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah jadwal Keberangkatan
                            </button>
                            <!-- add new jadwal keberangkatan event section start end -->

                            <!-- export venue list to excel section -->
                            <download-excel :data="data" :fields="excelFields" type="xlsx"
                                name="Jadwal Keberangkatan Cabor.xlsx"
                                class="flex items-center justify-center text-white bg-green-700 pointer-type hover:bg-green-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800 cursor-pointer">
                                Export Excel
                            </download-excel>
                            <!-- export venue list to excel section end -->

                            <!-- filter venue event list by event name section -->
                            <button id="filterDropdownButton" data-dropdown-toggle="filterDropdown"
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
                                    <div v-if="eventArray.length != 0" class="flex items-center space-x-3">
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
                                            <span>Event</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-body" class="hidden" aria-labelledby="category-heading">
                                        <div
                                            class="py-2 font-light border-b border-gray-200 dark:border-gray-600 h-40 overflow-y-auto">
                                            <ul class="space-y-2">
                                                <li v-for="event in event" class="flex items-center">
                                                    <input @change="filterByEvent(event.nama)"
                                                        :id="`checkbox-cabor-${event.nama}`" type="checkbox" value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                    <label for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{ event.nama }}
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- filter venue event list by event name section end -->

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

                        </div>
                    </div>
                    <!-- functional bar end-->

                    <!-- table section -->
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
                                    <th scope="col" class="p-4 text-center">Cabor</th>
                                    <th scope="col" class="p-4 text-center">Jadwal Keberangkatan</th>
                                    <th scope="col" class="p-4 text-center">Rute Berangkat</th>
                                    <th scope="col" class="p-4 text-center">Jadwal Kepulangan</th>
                                    <th scope="col" class="p-4 text-center">Rute Pulang</th>
                                    <th scope="col" class="p-4 text-center">Keterangan</th>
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
                                        <div class="flex flex-col font-bold">
                                            <div class="text-md">{{ field.event.nama }}</div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col font-medium px-2 py-0.5 rounded items-center">
                                            <div class="text-md">{{ field.cabor.nama }}</div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-row items-center">
                                            <div class="flex flex-col">
                                                <div class=""><b>Keberangkatan</b>, Hari/Tanggal</div>
                                            </div>
                                            <div class="flex flex-col">
                                                <div class="mx-2">:</div>
                                            </div>
                                            <div class="flex flex-col">
                                                <div class="">{{ dateFormat(field.tanggal_berangkat) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col items-center">
                                            <div class="flex flex-col">
                                                <div class="">{{ field.rute_berangkat }} ({{ field.kendaraan_berangkat
                                                    }})</div>
                                            </div>
                                            <div v-if="field.rute_transit_berangkat != null" class="flex flex-col">
                                                <div class="">Transit : {{ field.rute_transit_berangkat }}, ({{
        field.kendaraan_transit_berangkat }})</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-row items-center">
                                            <div class="flex flex-col">
                                                <div class=""><b>Kepulangan</b>, Hari/Tanggal</div>
                                            </div>
                                            <div class="flex flex-col">
                                                <div class="mx-2">:</div>
                                            </div>
                                            <div class="flex flex-col">
                                                <div class="">{{ field.tanggal_pulang != null ?
        dateFormat(field.tanggal_pulang) : '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col items-center">
                                            <div class="flex flex-col">
                                                <div class="">{{ field.rute_pulang != null ?
        field.rute_pulang + '(' + field.kendaraan_pulang + ')' : '' }}</div>
                                            </div>
                                            <div v-if="field.rute_transit_pulang != null" class="flex flex-col">
                                                <div class="">Transit : {{ field.rute_transit_pulang }} ({{
        field.kendaraan_transit_pulang }})</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ field.keterangan }}
                                    </td>
                                    <td>
                                        <button
                                            v-if="$page.props.user.permissions.includes('athlete.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                            @click="updateDrawer(field)" id="btn-drawer-update" type="button"
                                            aria-controls="drawer-update-product"
                                            class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                            <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                            Edit
                                        </button>
                                        <button
                                            v-if="$page.props.user.permissions.includes('jadwalPertandingan.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                            type="button"
                                            class="text-red-600 inline-flex justify-center items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900"
                                            @click="deleteModal(field)">
                                            <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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
                                    {{ search || eventArray.length ? totalFilteredData : data.length }}
                                </span>
                                data
                            </span>
                            <Pagination :totalPages="totalPages" :perPage="perPage" :currentPage="currentPage"
                                @pageChanged="onPageChanged" />
                        </nav>
                    </div>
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
                                            Tambah Jadwal Keberangkatan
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
                                                Pilih Cabor<sup class="text-red-900">*</sup>
                                            </label>
                                            <select :disabled="form.event_id == ''" v-model="form.cabor_id" id="cabor"
                                                @change="caborChange($event.target.value)"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                required>
                                                <option value="" disabled>Pilih Cabor</option>
                                                <option v-for="item in cabor" :key="item.id" :value="item.id">
                                                    {{ item.nama }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-span-2 border-b-8 rounded-lg"></div>
                                        <div>
                                            <label for="tanggal_berangkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Tanggal Keberangkatan
                                            </label>
                                            <input v-model="form.tanggal_berangkat" type="date" name="tanggal_berangkat"
                                                id="tanggal_berangkat"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih tanggal berangkat" required />
                                        </div>
                                        <div class=""></div>
                                        <div class="">
                                            <label for="rute_berangkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Rute Keberangkatan
                                            </label>
                                            <input v-model="form.rute_berangkat" type="text" name="rute_berangkat"
                                                id="rute_berangkat"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Jakarta-Pekanbaru" required>
                                        </div>
                                        <div>
                                            <label for="kendaraan_berangkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Kendaraan
                                            </label>
                                            <select required v-model="form.kendaraan_berangkat" id="kendaraan_berangkat"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Kendaraan</option>
                                                <option v-for="item in ['Pesawat', 'BUS']" :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>

                                        <div class="flex items-center">
                                            <input id="link-checkbox" type="checkbox" v-model="isChecked"
                                                @click="isTranit()"
                                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="link-checkbox"
                                                class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                Perjalanan Transt?
                                            </label>
                                        </div>
                                        <div class=""></div>

                                        <div v-if="isChecked == true" class="">
                                            <label for="rute_berangkat_transit"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Rute Transit Keberangkatan
                                            </label>
                                            <input v-model="form.rute_transit_berangkat" type="text"
                                                name="rute_berangkat_transit" id="rute_berangkat_transit"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Pekanbaru-Aceh" required />
                                        </div>
                                        <div v-if="isChecked == true">
                                            <label for="kendaraan_berangkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Kendaraan Transit
                                            </label>
                                            <select v-model="form.kendaraan_transit_berangkat" id="kendaraan_berangkat"
                                                required
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Kendaraan</option>
                                                <option v-for="item in ['Pesawat', 'BUS']" :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-span-2 border-b-8 rounded-lg"></div>
                                        <div>
                                            <label for="tanggal_pulang"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Tanggal Kepulangan
                                            </label>
                                            <input v-model="form.tanggal_pulang" type="date" name="tanggal_pulang"
                                                id="tanggal_pulang"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih tanggal pulang" />
                                        </div>
                                        <div class=""></div>
                                        <div class="">
                                            <label for="rute_pulang"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Rute Kepulangan
                                            </label>
                                            <input v-model="form.rute_pulang" type="text" name="rute_pulang"
                                                id="rute_pulang"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Jakarta-Pekanbaru" />
                                        </div>
                                        <div>
                                            <label for="kendaraan_pulang"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Kendaraan
                                            </label>
                                            <select v-model="form.kendaraan_pulang" id="kendaraan_pulang"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Kendaraan</option>
                                                <option v-for="item in ['Pesawat', 'BUS']" :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>

                                        <div class="flex items-center">
                                            <input id="link-checkbox_pulang" type="checkbox" v-model="isCheckedPulang"
                                                @click="isTranitPulang()"
                                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="link-checkbox_pulang"
                                                class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                Perjalanan Transt?
                                            </label>
                                        </div>
                                        <div class=""></div>

                                        <div v-if="isCheckedPulang == true" class="">
                                            <label for="rute_pulang_transit"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Rute Transit Kepulangan
                                            </label>
                                            <input v-model="form.rute_transit_pulang" type="text"
                                                name="rute_pulang_transit" id="rute_pulang_transit"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Pekanbaru-Aceh" required />
                                        </div>
                                        <div v-if="isCheckedPulang == true">
                                            <label for="kendaraan_pulang_transit"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Kendaraan Transit
                                            </label>
                                            <select v-model="form.kendaraan_transit_pulang"
                                                id="kendaraan_pulang_transit" required
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Kendaraan</option>
                                                <option v-for="item in ['Pesawat', 'BUS']" :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-span-2 border-b-8 rounded-lg"></div>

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
                                            Tambah Jadwal Keberangkatan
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
                                <form @submit.prevent="editData">
                                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                        <div>
                                            <label for="event"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Event<sup class="text-red-900">*</sup>
                                            </label>
                                            <select v-model="selectedData.event_id" id="event"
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
                                                Pilih Cabor<sup class="text-red-900">*</sup>
                                            </label>
                                            <select :disabled="selectedData.event_id == ''"
                                                v-model="selectedData.cabor_id" id="cabor"
                                                @change="caborChange($event.target.value)"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                required>
                                                <option value="" disabled>Pilih Cabor</option>
                                                <option v-for="item in cabor" :key="item.id" :value="item.id">
                                                    {{ item.nama }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-span-2 border-b-8 rounded-lg"></div>
                                        <div>
                                            <label for="tanggal_berangkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Tanggal Keberangkatan
                                            </label>
                                            <input v-model="selectedData.tanggal_berangkat" type="date"
                                                name="tanggal_berangkat" id="tanggal_berangkat"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih tanggal berangkat" required />
                                        </div>
                                        <div class=""></div>
                                        <div class="">
                                            <label for="rute_berangkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Rute Keberangkatan
                                            </label>
                                            <input v-model="selectedData.rute_berangkat" type="text"
                                                name="rute_berangkat" id="rute_berangkat"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Jakarta-Pekanbaru" required>
                                        </div>
                                        <div>
                                            <label for="kendaraan_berangkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Kendaraan
                                            </label>
                                            <select required v-model="selectedData.kendaraan_berangkat"
                                                id="kendaraan_berangkat"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Kendaraan</option>
                                                <option v-for="item in ['Pesawat', 'BUS']" :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>

                                        <div class="flex items-center">
                                            <input id="link-checkbox" type="checkbox" v-model="isChecked"
                                                @click="isTranit()"
                                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="link-checkbox"
                                                class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                Perjalanan Transt?
                                            </label>
                                        </div>
                                        <div class=""></div>

                                        <div v-if="isChecked == true" class="">
                                            <label for="rute_berangkat_transit"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Rute Transit Keberangkatan
                                            </label>
                                            <input v-model="selectedData.rute_transit_berangkat" type="text"
                                                name="rute_berangkat_transit" id="rute_berangkat_transit"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Pekanbaru-Aceh" required />
                                        </div>
                                        <div v-if="isChecked == true">
                                            <label for="kendaraan_berangkat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Kendaraan Transit
                                            </label>
                                            <select v-model="selectedData.kendaraan_transit_berangkat"
                                                id="kendaraan_berangkat" required
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Kendaraan</option>
                                                <option v-for="item in ['Pesawat', 'BUS']" :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-span-2 border-b-8 rounded-lg"></div>
                                        <div>
                                            <label for="tanggal_pulang"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Tanggal Kepulangan
                                            </label>
                                            <input v-model="selectedData.tanggal_pulang" type="date"
                                                name="tanggal_pulang" id="tanggal_pulang"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Pilih tanggal pulang" />
                                        </div>
                                        <div class=""></div>
                                        <div class="">
                                            <label for="rute_pulang"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Rute Kepulangan
                                            </label>
                                            <input v-model="selectedData.rute_pulang" type="text" name="rute_pulang"
                                                id="rute_pulang"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Jakarta-Pekanbaru" />
                                        </div>
                                        <div>
                                            <label for="kendaraan_pulang"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Kendaraan
                                            </label>
                                            <select v-model="selectedData.kendaraan_pulang" id="kendaraan_pulang"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Kendaraan</option>
                                                <option v-for="item in ['Pesawat', 'BUS']" :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>

                                        <div class="flex items-center">
                                            <input id="link-checkbox_pulang" type="checkbox" v-model="isCheckedPulang"
                                                @click="isTranitPulang()"
                                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="link-checkbox_pulang"
                                                class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                Perjalanan Transt?
                                            </label>
                                        </div>
                                        <div class=""></div>

                                        <div v-if="isCheckedPulang == true" class="">
                                            <label for="rute_pulang_transit"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Rute Transit Kepulangan
                                            </label>
                                            <input v-model="selectedData.rute_transit_pulang" type="text"
                                                name="rute_pulang_transit" id="rute_pulang_transit"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Contoh: Pekanbaru-Aceh" required />
                                        </div>
                                        <div v-if="isCheckedPulang == true">
                                            <label for="kendaraan_pulang_transit"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Kendaraan Transit
                                            </label>
                                            <select v-model="selectedData.kendaraan_transit_pulang"
                                                id="kendaraan_pulang_transit" required
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                                <option value="" disabled>Pilih Kendaraan</option>
                                                <option v-for="item in ['Pesawat', 'BUS']" :key="item" :value="item">
                                                    {{ item }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-span-2 border-b-8 rounded-lg"></div>
                                        <div class="sm:col-span-2">
                                            <label for="alamat"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Masukkan Keterangan Tambahan
                                            </label>
                                            <textarea v-model="selectedData.keterangan" id="alamat" rows="4"
                                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                placeholder="Tulis keterangan tambahan">
                                            </textarea>
                                        </div>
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
                                        Apakah anda yakin menghapus jadwal keberangkatan cabor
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
    eventSelected.value = item
    form.cabor_id = ''

}

const nomorChange = () => {
    form.nomor_pertandingan_baru = ''
    form.gender = ''
}

const caborChange = (item) => {
    axios.get(`/getNomorPertandingan/${eventSelected.value}/${item}`)
        .then((response) => {
            nomorPertandingan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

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
    return 'Jadwal Keberangkatan Cabor'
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
let editedData = useForm({
    nama: '',
    nik: '',
    email: '',
    nomor_hp: '',
    alamat: '',
    foto: '',
    cabor_id: '',
})
let eventArray = ref([])
const selectedCaborData = ref({})

const provinsi = ref([])
const kota = ref([])

const excelFields = ref({
    "Event": "event.nama",
    "Cabor": "cabor.nama",
    "Jadwal Berangkat": "tanggal_berangkat",
    "Jadwal Pulang": "tanggal_pulang",
})

const eventItems = computed(() => {
    const items = props.event
    return isAlleventShowed.value ? items : items.slice(0, 3)
})

const filterByEvent = (namaEvent) => {
    if (!eventArray.value.includes(namaEvent)) {
        eventArray.value.push(namaEvent)
    } else {
        const index = eventArray.value.indexOf(namaEvent)
        if (index > -1) {
            eventArray.value.splice(index, 1)
        }
    }
}

const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    if (search.value && eventArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return item.cabor.nama.toLowerCase().includes(search.value.toLocaleLowerCase());
        })
        totalFilteredData.value = data.length
    } else if (!search.value && eventArray.value.length > 0) {
        data = props.data.filter((item) => {
            return eventArray.value.includes(item.event.nama)
        })
        totalFilteredData.value = data.length
    } else {
        data = props.data
    }
    return data.slice(start, end)
})

const totalPages = computed(() => {
    if (search.value || eventArray.value.length > 0) {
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
    event_id: '',
    cabor_id: '',
    tanggal_berangkat: '',
    tanggal_pulang: '',

    rute_berangkat: '',
    rute_pulang: '',
    rute_transit_berangkat: '',
    rute_transit_pulang: '',
    kendaraan_berangkat: '',
    kendaraan_pulang: '',
    kendaraan_transit_berangkat: '',
    kendaraan_transit_pulang: '',
    keterangan: '',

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

const closeModal = () => {
    fotoSize.value = 0
    fotoKTPSize.value = 0
    modal.value.hide()
    isDestroyed.value = true
    if (Object.keys(form).length > 0) {
        Object.keys(form).forEach((key) => {
            form[key] = ''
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

const updateDrawer = (field) => {

    selectedData.value = Object.assign({}, field)
    selectedData.value.cabor_id = field.cabor.id
    // selectedData.value.atlet_id = field.id
    // selectedData.value.pelatih_id = field.pelatih_id
    // selectedData.value.kondisi_kesehatan = field.kondisi_kesehatan
    // selectedData.value.provinsi_latihan = field.provinsi_latihan
    // selectedData.value.kabupaten_latihan = field.kabupaten_latihan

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
    console.log(selectedData.value.id);
    editedData = {
        event_id: selectedData.value.event_id,
        cabor_id: selectedData.value.cabor_id,
        tanggal_berangkat: selectedData.value.tanggal_berangkat,
        rute_berangkat: selectedData.value.rute_berangkat,
        kendaraan_berangkat: selectedData.value.kendaraan_berangkat,
        rute_transit_berangkat: selectedData.value.rute_transit_berangkat,
        kendaraan_transit_berangkat: selectedData.value.kendaraan_transit_berangkat,
        tanggal_pulang: selectedData.value.tanggal_pulang,
        rute_pulang: selectedData.value.rute_pulang,
        kendaraan_pulang: selectedData.value.kendaraan_pulang,
        rute_transit_pulang: selectedData.value.rute_transit_pulang,
        kendaraan_transit_pulang: selectedData.value.kendaraan_transit_pulang,
        keterangan: selectedData.value.keterangan,
    }


    router.put(`/jadwal-keberangkatan/${selectedData.value.id}`,
        editedData,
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
    console.log(id);
    router.delete(`/jadwal-keberangkatan/${id}`, {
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
    router.post('/jadwal-keberangkatan', form,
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
    axios.get(`/getCoach/${item}`)
        .then((response) => {
            pelatihByCabor.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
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

const removeFoto = (id) => {
    delete selectedData.value.foto
    isPhotoRemoved.value = true
}

const removeFotoKtp = (id) => {
    delete selectedData.value.foto_ktp
    isPhotoKtpRemoved.value = true
}

const resetFilter = () => {
    eventArray.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-cabor-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

let statusEdited = useForm({
    is_aktif: '',
    page_location: ''
})

const statusUpdate = (item) => {
    const activated = 1
    const deactivated = 0
    const pageLocation = 0
    if (item.is_aktif === 1) {
        statusEdited = {
            is_aktif: deactivated,
            page_location: pageLocation
        }

        router.post(`/athlete/status-update/${item.id}`,
            {
                _method: 'PUT',
                data: statusEdited
            },
            {
                onSuccess: () => {
                },
                onError: (e) => {
                    console.log(e);
                }
            }
        )
    } else {
        statusEdited = {
            is_aktif: activated,
            page_location: pageLocation
        }

        router.post(`/athlete/status-update/${item.id}`,
            {
                _method: 'PUT',
                data: statusEdited
            },
            {
                onSuccess: () => {
                },
                onError: (e) => {
                    console.log(e);
                }
            }
        )
    }
};

const openMapLocation = (location) => {
    window.open(location)
}

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric', weekday: 'long' }
    return new Date(date).toLocaleDateString('id-ID', options)
}

var isChecked = ref(false)

const isTranit = () => {
    if (isChecked) {
        return true;
    } else {
        return false;
    }
}

var isCheckedPulang = ref(false)
const isTranitPulang = () => {
    if (isCheckedPulang) {
        return true;
    } else {
        return false;
    }
}

</script>