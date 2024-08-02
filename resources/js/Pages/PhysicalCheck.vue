<template>

    <Head :title="title" />
    <Layout :title="title">
        <div class="container">
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="gb-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">
                    <div
                        class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                        <div class="flex-1 flex items-center space-x-2">
                            <h5>
                                <span class="text-gray-500">Semua Pemeriksaan Fisik:
                                </span>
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
                                    <input type="text" id="simple-search" placeholder="Cari Atlet" v-model="search"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                                </div>
                            </form>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <button @click="linkMonev"
                                v-if="$page.props.user.permissions.includes('physicalCheck') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconBrandLinktree class="w-4 h-4 mr-1.5" />
                                LinkTree Form Monev
                            </button>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <button @click="createModal"
                                v-if="$page.props.user.permissions.includes('physicalCheck.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah Pemeriksaan Fisik
                            </button>
                        </div>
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
                            class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-60 dark:bg-gray-900 right-0 border-2 border-sky-200">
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
                                        <span>Cabang Olahraga</span>
                                        <IconChevronDown class="w-5 h-5 rotate-180 shrink-0" data-accordion-icon="" />
                                    </button>
                                </h2>
                                <div id="category-body" class="hidden" aria-labelledby="category-heading">
                                    <div
                                        class="h-48 overflow-y-auto py-4 font-light border-b border-gray-200 dark:border-gray-600">
                                        <ul class="space-y-2">
                                            <li v-for="cab in cabor" class="flex items-center">
                                                <input @change="filterByCabor(cab.cabor.nama)"
                                                    :id="`checkbox-cabor-${cab.cabor.nama}`" type="checkbox" value=""
                                                    class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                <label for="apple"
                                                    class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ cab.cabor.nama }}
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
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="p-4">Agenda Pemeriksaan
                                    </th>
                                    <th scope="col" class="p-4">Nama Atlet</th>
                                    <th scope="col" class="p-4">Cabang Olahraga</th>
                                    <th scope="col" class="p-4">File Pemeriksaan</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="5" class="p-4 text-center">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{ search ? 'Event tidak ditemukan' : 'Tidak ada data event' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-for="field in filteredData" :key="field.id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            {{ field.agenda_pemeriksaan_fisik.nama_agenda }}
                                        </div>
                                    </th>
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div @click="athleteDetail(field)"
                                            class="flex items-center mr-3 cursor-pointer">
                                            {{ field.nama }}
                                        </div>
                                    </th>
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            {{ field.cabor.nama }}
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <div v-if="field.file_pemeriksaan.trim() === ''"
                                            class="shadow-lg rounded-lg flex flex-col items-center py-2 px-8 bg-amber-400 relative group cursor-not-allowed">
                                            <IconFileOff class="text-white font-extrabold " />
                                            <div
                                                class="shadow-lg rounded-lg opacity-0 group-hover:opacity-100 duration-300 absolute inset-x-0 bottom-0 flex justify-center items-end text-sm bg-amber-400 text-amber-100 font-semibold">
                                                File Tidak Tersedia</div>
                                        </div>
                                        <div v-else
                                            v-if="$page.props.user.permissions.includes('physicalCheck.download') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                            @click="download(field)" type="button"
                                            class="shadow-lg rounded-lg flex flex-col items-center py-2 px-8 bg-blue-700 relative group cursor-pointer">
                                            <IconDownload class="text-white font-extrabold " />
                                            <div
                                                class="shadow-lg rounded-lg opacity-0 group-hover:opacity-100 duration-300 absolute inset-x-0 bottom-0 flex justify-center items-end text-sm bg-blue-700 text-amber-100 font-semibold">
                                                Download File</div>
                                        </div>
                                        <!-- <div
                                            v-else
                                            @click="download(field)" type="button"
                                            class="px-3 py-2 text-xs font-medium text-center inline-flex items-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                            <IconDownload class="pr-2" />
                                            Download
                                        </div> -->
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center space-x-4">
                                            <!-- <button
                                                v-if="$page.props.user.permissions.includes('event.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="updateDrawer(field)" id="btn-drawer-update" type="button"
                                                aria-controls="drawer-update-product"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                Edit
                                            </button> -->
                                            <!-- <button
                                        @click="eventDetail(field)"
                                        id="btn-drawer-preview"
                                        type="button"
                                        aria-controls="drawer-read-product-advanced"
                                        class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                        >
                                        <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                        Preview
                                    </button> -->
                                            <button
                                                v-if="$page.props.user.permissions.includes('physicalCheck.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                                {{ filteredData.length ? (currentPage - 1) * perPage + 1 : 0 }}
                                -
                                {{ filteredData.length ? (currentPage - 1) * perPage + filteredData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ search || caborArray.length ? totalFilteredData : data.length }}
                            </span>
                            data
                        </span>
                        <Pagination :totalPages="totalPages" :perPage="perPage" :currentPage="currentPage"
                            @pageChanged="onPageChanged" />
                    </nav>
                </div>
            </div>
            <!-- create modal -->
            <div id="create-product-modal" tabindex="-1" aria-hidden="true"
                class="hidden mt-4 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                <div class="relative w-full max-w-3xl h-full md:h-full">
                    <!-- Modal content -->
                    <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                        <!-- Modal header -->
                        <div
                            class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Tambah Data Pemeriksaan Fisik Atlet
                            </h3>
                            <button @click="closeModal" type="button"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                <IconX class="w-5 h-5" />
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <form @submit.prevent="submitData">
                            <div class="">
                                <!-- <div>
                                <label
                                    for="agenda"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Agenda Tes Kebugaran
                                </label>
                                <input
                                    type="text"
                                    name="agenda"
                                    id="agenda"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nama agenda"
                                    v-model="form.agenda"
                                    required=""
                                    />
                            </div> -->
                                <div>
                                    <div class="flex justify-between">
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Pilih Agenda Pemeriksaan
                                        </label>
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        </label>
                                    </div>
                                    <select v-model="form.agenda" id="nomor_pertandingan"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        required>
                                        <option value="" disabled>
                                            {{ agenda.length == 0 ? 'Belum Ada Agenda Pemeriksaan' :
        'Pilih agenda pemeriksaan' }}
                                        </option>
                                        <option value="Agenda Baru">
                                            Tambah Agenda Pemeriksaan Baru
                                        </option>
                                        <option v-for="item in agenda" :key="item.id" :value="item.id">
                                            {{ item.nama_agenda }}
                                        </option>
                                    </select>
                                </div>
                                <div v-if="form.agenda === 'Agenda Baru'" class="mt-2">
                                    <label for="agendaBaru"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tambah
                                        Agenda Pemeriksaan Baru</label>
                                    <input type="text" v-model="form.agenda_baru" name="agendaBaru" id="agendaBaru"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Nama Agenda">
                                </div>
                                <div>
                                    <label for="cabor"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Cabor
                                    </label>
                                    <button :disabled="form.agenda == ''" id="dropdownSearchButton"
                                        data-dropdown-toggle="dropdownSearch2" data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        :class="{ 'disabled-link': form.agenda == '' }" type="button">
                                        {{ form.cabor == '' ? 'Pilih cabor' : caborNama }}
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
                                                        {{ item.cabor.nama }}
                                                    </button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div>
                                    <label for="cabor"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Atlet
                                    </label>
                                    <button :disabled="form.agenda == '' || form.cabor == ''" id="dropdownSearchButton"
                                        data-dropdown-toggle="dropdownSearch3" data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        :class="{ 'disabled-link': form.agenda == '' || form.cabor == '' }"
                                        type="button">
                                        {{ form.atlet == '' ? 'Pilih atlet' : atletNama }}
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
                                                    placeholder="Cari cabor">
                                            </div>
                                        </div>
                                        <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                            aria-labelledby="dropdownSearchButton">
                                            <li v-for="item in filteredAtlet">
                                                <div
                                                    class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    <button @click="changeAtlet($event, item)"
                                                        class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                                        {{ item.nama_atlet }}
                                                    </button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div>
                                        <div class="flex justify-between">
                                            <label for="nomor-pertandingan"
                                                class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                Pilih Kelas Kondisi Fisik
                                            </label>
                                            <label for="nomor-pertandingan"
                                                class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            </label>
                                        </div>
                                        <select v-model="form.level_fisik" id="nomor_pertandingan"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            required>
                                            <option value="" disabled>
                                                {{ levelKondisiFisik.length > 0 ? 'Pilih Kelas Kondisi Fisik' :
        'Belum Ada Kelas Kondisi Fisik' }}
                                            </option>
                                            <option v-for="item in levelKondisiFisik" :key="item.id"
                                                :value="item.level">
                                                {{ item.level }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="text-center mt-2 bg-gray-100 p-2 rounded-lg">
                                            <p><b>Definisi Kelas</b></p>
                                            <p v-if="form.level_fisik === 'OMEGA'">Atlet puncak dengan kondisi fisik
                                                optimal, kinerja tinggi, dan menjadi pemimpin dalam olahraga.</p>
                                            <p v-if="form.level_fisik === 'ALPHA'"> Atlet dengan kondisi fisik yang
                                                sangat baik, memiliki kinerja tinggi dalam olahraga.</p>
                                            <p v-if="form.level_fisik === 'BETA'">Atlet dengan kondisi fisik yang baik,
                                                namun perlu perbaikan di beberapa area.</p>
                                            <p v-if="form.level_fisik === 'DELTA'">Atlet dengan kondisi fisik yang
                                                cukup, tetapi memerlukan perbaikan signifikan untuk bersaing.</p>
                                            <p v-if="form.level_fisik === 'EPSILON'">Atlet dengan kondisi fisik yang
                                                cukup, namun masih dalam tahap pengembangan.</p>
                                            <p v-if="form.level_fisik === 'THETA'">Atlet dengan kondisi fisik yang
                                                sedang, memerlukan banyak peningkatan untuk bersaing.</p>
                                            <p v-if="form.level_fisik === 'ZETA'"> Atlet dengan kondisi fisik yang
                                                rendah, memerlukan perhatian medis dan pelatihan intensif.</p>
                                            <p v-else>Pilih kelas</p>
                                        </div>
                                        <div class="text-center mt-2 bg-gray-100 p-2 rounded-lg">
                                            <p><b>Deskripsi Kelas</b></p>
                                            <p v-if="form.level_fisik === 'OMEGA'">Mereka adalah teladan kebugaran dan
                                                kesehatan, memberikan standar tinggi dalam performa.</p>
                                            <p v-if="form.level_fisik === 'ALPHA'">Mereka adalah pemain yang terampil
                                                dan berpengalaman, memberikan kontribusi yang signifikan dalam
                                                kompetisi.</p>
                                            <p v-if="form.level_fisik === 'BETA'">Mereka mampu menghasilkan performa
                                                yang solid tetapi memerlukan fokus tambahan untuk meningkatkan potensi
                                                mereka.</p>
                                            <p v-if="form.level_fisik === 'DELTA'">Memiliki potensi kompetitif tetapi
                                                perlu upaya tambahan untuk mengatasi batasan fisik.</p>
                                            <p v-if="form.level_fisik === 'EPSILON'">Mereka mungkin belum mencapai
                                                potensi penuh mereka dan membutuhkan waktu dan latihan tambahan untuk
                                                mencapai performa yang optimal.</p>
                                            <p v-if="form.level_fisik === 'THETA'">Memiliki kemampuan tetapi memerlukan
                                                pengembangan lebih lanjut dalam berbagai aspek olahraga.</p>
                                            <p v-if="form.level_fisik === 'ZETA'">Menghadapi tantangan serius dalam
                                                kondisi fisik, memerlukan intervensi medis dan pelatihan khusus untuk
                                                memperbaiki kesehatan dan kinerja.</p>
                                            <p v-else>Pilih kelas</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    File Hasil Pemeriksaan Fisik
                                </span>
                                <DocumentUploader id="upload-file-pemeriksaan" @input="upPemeriksaanFisik($event)"
                                    :isDestroyed="isDestroyed">
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span class="font-semibold">
                                            Klik untuk <i>upload</i> File Pemeriksaan Fisik
                                        </span>
                                        atau '<i>drag and drop</i>'
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        PDF (Max. 500 KB)
                                    </p>
                                </DocumentUploader>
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
            <!-- end block -->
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
                                Apakah anda yakin menghapus data pemeriksaan fisik {{ selectedData.nama }}?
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

            <!-- upload link laporan fisik -->
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="gb-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">
                    <div
                        class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                        <div class="flex-1 flex items-center space-x-2">
                            <h5>
                                <span class="text-gray-500">Semua Link Laporan Pemeriksaan Fisik:
                                </span>
                                <span class="dark:text-white">{{ link_laporan.length }}</span>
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
                                    <input type="text" id="simple-search" placeholder="Cari Agenda Pemeriksaan Fisik"
                                        v-model="searchLaporan" required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                                </div>
                            </form>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <button @click="linkMonev"
                                v-if="$page.props.user.permissions.includes('physicalCheck') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconBrandLinktree class="w-4 h-4 mr-1.5" />
                                LinkTree Form Monev
                            </button>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <button @click="createModalLaporan"
                                v-if="$page.props.user.permissions.includes('physicalCheck.addLink') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah Pemeriksaan Fisik
                            </button>
                        </div>
                        <button :disabled="filteredDataLaporan.length == 0" id="filterDropdownButton"
                            data-dropdown-toggle="filterDropdown"
                            class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                            type="button" :class="{
        'hover:bg-gray-100 hover:text-primary-700': filteredDataLaporan.length != 0,
        'disabled-link': filteredDataLaporan.length == 0
    }">
                            <IconFilterFilled class="w-4 h-4 mr-1.5" />
                            Opsi filter
                            <IconChevronDown class="w-4 h-4 ml-1.5" />
                        </button>
                        <div id="filterDropdown"
                            class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-60 dark:bg-gray-900 right-0 border-2 border-sky-200">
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
                                        <span>Cabang Olahraga</span>
                                        <IconChevronDown class="w-5 h-5 rotate-180 shrink-0" data-accordion-icon="" />
                                    </button>
                                </h2>
                                <div id="category-body" class="hidden" aria-labelledby="category-heading">
                                    <div
                                        class="h-48 overflow-y-auto py-4 font-light border-b border-gray-200 dark:border-gray-600">
                                        <ul class="space-y-2">
                                            <li v-for="cab in cabor" class="flex items-center">
                                                <input @change="filterByCabor(cab.cabor.nama)"
                                                    :id="`checkbox-cabor-${cab.cabor.nama}`" type="checkbox" value=""
                                                    class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                <label for="apple"
                                                    class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ cab.cabor.nama }}
                                                </label>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div disabled="" class="flex items-center space-x-3 w-full md:w-auto">
                            <button :disabled="filteredDataLaporan.length == 0" id="perPageAction"
                                data-dropdown-toggle="perPageActionDropdownLaporan"
                                class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 focus:z-10 focus:ring-4 focus:ring-gray-200"
                                :class="{
        'hover:bg-gray-100 hover:text-primary-700': filteredDataLaporan.length != 0,
        'disabled-link': filteredDataLaporan.length == 0
    }" type="button">
                                Tampilkan
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>
                            <div id="perPageActionDropdownLaporan"
                                class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">
                                <ul class="py-1 text-sm text-gray-700 dark:text-gray-200"
                                    aria-labelledby="perPageLaporanAction">
                                    <li v-for="perPageItem in perPageItemsLaporan" :key="perPageItem">
                                        <a type="button" href="#"
                                            class=" block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                            @click="showPageLaporan(perPageItem)">
                                            {{ perPageItem }} data per tabel
                                        </a>
                                    </li>
                                </ul>
                                <div class="py-1">
                                    <a href="#"
                                        class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white"
                                        @click="perPageLaporan = link_laporan.length">
                                        Semua
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="p-4">Agenda Pemeriksaan
                                    </th>
                                    <th scope="col" class="p-4">Cabang Olahraga</th>
                                    <th scope="col" class="p-4">Link File Pemeriksaan</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredDataLaporan.length === 0">
                                    <td colspan="5" class="p-4 text-center">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{ searchLaporan ? 'Event tidak ditemukan' : 'Tidak ada data event' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-else v-for="field in filteredDataLaporan" :key="field.llpf_id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            {{ field.agenda_pemeriksaan_fisik.nama_agenda }}
                                        </div>
                                    </th>
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex flex-col items-start mr-3">
                                            <div class="">
                                                {{ field.cabor.nama }}
                                            </div>
                                            <div class="">
                                                <small>
                                                    Gender Atlet: {{ field.gender_atlet_cabor }}
                                                </small>
                                            </div>
                                            <div class="">
                                                <small>
                                                    Nomor pertandingan: {{ field.nomor_pertandingan !== null ?
        field.nomor_pertandingan.nomor : '-' }}
                                                </small>
                                            </div>
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <div v-if="$page.props.user.permissions.includes('physicalCheck.download') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                            @click="downloadLink(field)" type="button"
                                            class="shadow-lg rounded-lg flex flex-col items-center py-2 px-8 bg-sky-300 relative group cursor-pointer">
                                            <IconBrandGoogleDrive class="text-white font-extrabold" />
                                            <div
                                                class="shadow-lg rounded-lg opacity-0 group-hover:opacity-100 duration-300 absolute inset-x-0 bottom-0 flex justify-center items-end text-sm bg-sky-500 text-amber-100 font-semibold">
                                                Lihat File</div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center space-x-4">
                                            <button
                                                v-if="$page.props.user.permissions.includes('physicalCheck.updateLink') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="updateDrawer(field)" id="btn-drawer-update" type="button"
                                                aria-controls="drawer-update-product"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                Edit
                                            </button>
                                            <!-- <button
                                        @click="eventDetail(field)"
                                        id="btn-drawer-preview"
                                        type="button"
                                        aria-controls="drawer-read-product-advanced"
                                        class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                        >
                                        <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                        Preview
                                    </button> -->
                                            <button
                                                v-if="$page.props.user.permissions.includes('physicalCheck.deleteLink') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="deleteModalLaporan(field)" type="button"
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
                                {{ filteredDataLaporan.length ? (currentPageLaporan - 1) * perPageLaporan + 1 : 0 }}
                                -
                                {{ filteredDataLaporan.length ? (currentPageLaporan - 1) * perPageLaporan +
        filteredDataLaporan.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ search || caborArray.length ? totalFilteredDataLaporan : link_laporan.length }}
                            </span>
                            data
                        </span>
                        <Pagination :totalPages="totalPagesLaporan" :perPage="perPageLaporan"
                            :currentPage="currentPageLaporan" @pageChanged="onPageChangedLaporan" />
                    </nav>
                </div>
            </div>
            <!-- end of upload link laporan fisik -->

            <!-- create modal Laporan-->
            <div id="create-laporan-modal" tabindex="-1" aria-hidden="true"
                class="hidden mt-4 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                <div class="relative w-full max-w-3xl h-full md:h-full">
                    <!-- Modal content -->
                    <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                        <!-- Modal header -->
                        <div
                            class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Tambah Laporan Pemeriksaan Fisik Atlet
                                <div class="flex flex-row">
                                    <small class="text-red-800 pr-2">*</small>
                                    <small class="text-[12px] font-normal text-gray-500">Wajib Diisi</small>
                                </div>
                            </h3>
                            <button @click="closeModal" type="button"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                <IconX class="w-5 h-5" />
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <form @submit.prevent="submitDataLaporan">
                            <div class="">
                                <!-- <div>
                                <label
                                    for="agenda"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Agenda Tes Kebugaran
                                </label>
                                <input
                                    type="text"
                                    name="agenda"
                                    id="agenda"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nama agenda"
                                    v-model="form.agenda"
                                    required=""
                                    />
                                </div> -->
                                <div>
                                    <div class="flex justify-between">
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Pilih Agenda Pemeriksaan<sup class="text-red-700">*</sup>
                                        </label>
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        </label>
                                    </div>
                                    <select v-model="formLaporan.agenda" id="agenda"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        required>
                                        <option value="" disabled>
                                            {{ agenda.length == 0 ? 'Belum Ada Agenda Pemeriksaan' :
        'Pilih agenda pemeriksaan' }}
                                        </option>
                                        <option value="Agenda Baru">
                                            Tambah Agenda Pemeriksaan Baru
                                        </option>
                                        <option v-for="item in agenda" :key="item.id" :value="item.id">
                                            {{ item.nama_agenda }}
                                        </option>
                                    </select>
                                </div>
                                <div v-if="formLaporan.agenda === 'Agenda Baru'" class="mt-2">
                                    <label for="agendaBaru"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tambah
                                        Agenda Pemeriksaan Baru<sup class="text-red-700">*</sup></label>
                                    <input type="text" v-model="formLaporan.agenda_baru" name="agendaBaru"
                                        id="agendaBaru"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Nama Agenda" required>
                                </div>
                                <div>
                                    <label for="event"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Event<sup class="text-red-700">*</sup>
                                    </label>
                                    <button id="dropdownSearchButton" data-dropdown-toggle="dropdownSearch1"
                                        data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        type="button">
                                        {{ formLaporan.event == '' ? 'Pilih event' : eventNama }}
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
                                                        {{ item.nama }}
                                                    </button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div>
                                    <label for="cabor"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Cabor<sup class="text-red-700">*</sup>
                                    </label>
                                    <button :disabled="formLaporan.agenda == ''" id="dropdownSearchButton"
                                        data-dropdown-toggle="dropdownSearchCabor" data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        :class="{ 'disabled-link': formLaporan.agenda == '' }" type="button">
                                        {{ formLaporan.cabor == '' ? 'Pilih cabor' : caborNama }}
                                        <IconChevronDown class="w-4 h-4 ml-1.5" />
                                    </button>
                                    <!-- Dropdown menu -->
                                    <div id="dropdownSearchCabor"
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
                                                    <button @click="changeCaborLaporan($event, item)"
                                                        class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                                        {{ item.cabor.nama }}
                                                    </button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div>
                                    <label
                                        for="atlet"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                        >
                                        Pilih Atlet<sup class="text-red-700">*</sup>
                                    </label>
                                    <button
                                        @click="resetAtlet"
                                        :disabled="formLaporan.cabor == ''"
                                        id="dropdownSearchButton" data-dropdown-toggle="dropdownatlet" data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        type="button">
                                        {{formLaporan.atlet_id == '' ? 'Pilih atlet' : selectedAtlet.length + ` atlet dipilih`}}
                                        <IconChevronDown class="w-4 h-4 ml-1.5" />
                                    </button>
                                    <div v-if="daftarAtletTerpilih.length > 0" class="h-20 bg-gray-100 mt-2 overflow-y-auto p-2 font-medium rounded-lg">
                                        <div v-for="item in daftarAtletTerpilih" >
                                            {{item.nama_atlet}}
                                        </div>
                                    </div>
                                    <!-- Dropdown menu -->
                                    <div id="dropdownatlet" class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                        <!-- <div class="p-3">
                                        <label for="input-group-search" class="sr-only">Cari</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                            </svg>
                                            </div>
                                            <input v-model="cariAtlet" type="text" id="input-group-search" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari atlet">
                                        </div>
                                        </div> -->
                                        <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownSearchButton">
                                        <li v-for="item in atlet">
                                            <div class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                <input :id="`checkbox-atlet-${item.id_atlet}`"
                                                type="checkbox" value="" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                            <label
                                                :for="`checkbox-atlet-${item.id_atlet}`"
                                                class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">{{item.nama_atlet}}</label>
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
                                <div>
                                    <div class="flex justify-between">
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Pilih Nomor Pertandingan<sup class="text-red-700">*</sup>
                                        </label>
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        </label>
                                    </div>
                                    <select :disabled="formLaporan.cabor == '' || formLaporan.event == ''"
                                        v-model="formLaporan.nomor_pertandingan" id="nomor_pertandingan"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                        <option value="" disabled>
                                            {{ nomorPertandingan.length == 0 ? 'Nomor pertandingan tidak tersedia' :
        'Pilih nomor pertandingan' }}
                                        </option>
                                        <option value="baru">
                                            Tambah Nomor Pertandingan
                                        </option>
                                        <option v-for="item in nomorPertandingan" :key="item.id" :value="item.id">
                                            {{ item.nomor }} - {{ item.gender }}
                                        </option>
                                    </select>
                                </div>
                                <div v-if="formLaporan.nomor_pertandingan === 'baru'">
                                    <div class="flex justify-start">
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Nomor Pertandingan Baru<sup class="text-red-700">*</sup>
                                        </label>
                                    </div>
                                    <input type="text" v-model="formLaporan.nomor_pertandingan_baru" name="nomor"
                                        id="nomor"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan nomor pertandingan" required/>
                                </div>
                                <div v-if="formLaporan.nomor_pertandingan === 'baru'">
                                    <label for="gender"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih sports gender nomor pertandingan<sup class="text-red-700">*</sup>
                                    </label>
                                    <select v-model="formLaporan.gender" id="gender"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        required>
                                        <option value="" disabled>Pilih sport gender</option>
                                        <option v-for="item in ['PUTRA', 'PUTRI', 'TERBUKA', 'CAMPURAN']" :key="item"
                                            :value="item">
                                            {{ item }}
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label for="gender"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Gender Atlet<sup class="text-red-700">*</sup>
                                    </label>
                                    <button :disabled="formLaporan.agenda == '' || formLaporan.cabor == ''"
                                        id="dropdownSearchButton" data-dropdown-toggle="dropdownSearchGender"
                                        data-dropdown-placement="bottom"
                                        class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        :class="{ 'disabled-link': formLaporan.agenda == '' || formLaporan.cabor == '' }"
                                        type="button">
                                        {{ formLaporan.gender_atlet == '' ? 'Pilih Gender' : genderAtlets }}
                                        <IconChevronDown class="w-4 h-4 ml-1.5" />
                                    </button>
                                    <!-- Dropdown menu -->
                                    <div id="dropdownSearchGender"
                                        class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                        <ul class="h-25 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                                            aria-labelledby="dropdownSearchButton">
                                            <li class="disabled text-center text-gray-500">
                                                Pilih Gender Atlet<sup class="text-red-700">*</sup>
                                            </li>
                                            <li v-for="item in genderAtlet">
                                                <div
                                                    class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    <button @click="changeGenderAtlet($event, item)"
                                                        class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                                        {{ item.gender }}
                                                    </button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="my-2">
                                    <label for="linkLaporan"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tambah
                                        Link Laporan<sup class="text-red-700">*</sup></label>
                                    <input type="text" v-model="formLaporan.link_laporan" name="linkLaporan"
                                        id="agendaBaru"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Link Laporan" required>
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

            <!-- Update modal Laporan-->
            <div id="modal-update-product" tabindex="-1" aria-hidden="true"
                class="hidden mt-4 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                <div class="relative w-full max-w-3xl h-full md:h-full">
                    <!-- Modal content -->
                    <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                        <!-- Modal header -->
                        <div
                            class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Tambah Laporan Pemeriksaan Fisik Atlet
                            </h3>
                            <button @click="closeModal" type="button"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                <IconX class="w-5 h-5" />
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <form @submit.prevent="editDataLaporan">
                            <div class="">
                                <div>
                                    <label for="agendaBaru"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Agenda Pemeriksaan Fisik</label>
                                    <input type="text" v-model="selectedData.agenda" name="nomor" id="nomor"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        disabled />
                                </div>
                                <div>
                                    <label for="cabor"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Cabor
                                    </label>
                                    <input type="text" v-model="selectedData.cabor" name="nomor" id="nomor"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        disabled />
                                </div>
                                <div>
                                    <div class="flex justify-start">
                                        <label for="nomor-pertandingan"
                                            class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Nomor Pertandingan
                                        </label>
                                    </div>
                                    <input type="text" v-model="selectedData.nomor" name="nomor" id="nomor"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        disabled />
                                </div>
                                <div>
                                    <label for="gender"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Gender Atlet
                                    </label>
                                    <input type="text" v-model="selectedData.gender_atlet_cabor" name="linkLaporan"
                                        id="gender"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        disabled>
                                </div>
                                <div class="my-2">
                                    <label for="linkLaporan"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Link Laporan</label>
                                    <input type="text" v-model="selectedData.link_laporan" name="linkLaporan"
                                        id="linkLaporan"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Link Laporan">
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
            <!-- Delete Modal -->
            <div id="delete-modal-laporan" tabindex="-1"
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
                                Apakah anda yakin menghapus link pemeriksaan fisik cabor
                                <b>{{ selectedDataLaporanNamaCabor }}</b> <br> dengan gender atlet
                                <b>{{selectedDataLaporanGender}}</b> <br> diagenda
                                <b>{{selectedDataLaporanNamaAgendaPemeriksaanFisik}}</b>?
                            </h3>
                            <button @click="deleteDataLaporan(selectedDataLaporan.llpf_id)" type="button"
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

            <!-- table monev -->
            <!-- table monev end -->

            <!-- monev create -->
            <!-- monev create end -->

            <!-- monev delete -->
            <!-- monev delete end -->
        </div>
    </Layout>
</template>
<script setup="setup">
import { Drawer, initFlowbite, Modal } from 'flowbite'
import { watch, ref, reactive, computed, onMounted } from 'vue'
import Layout from '../Layouts/App.vue'
import { Head, router, Link, useForm } from '@inertiajs/vue3'
import axios from 'axios';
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
    IconDownload,
    IconUserPlus,
    IconFileOff,
    IconBrandGoogleDrive,
    IconBrandLinktree
} from '@tabler/icons-vue';
import Pagination from './Pagination.vue';
import DocumentUploader from './DocumentUploader.vue'
import PhotoUploader from './PhotoUploader.vue'

const title = computed(() => {
    return 'Pemeriksaan Fisik';
});

const props = defineProps({
    data: {
        type: Array,
        required: true
    },
    atlet: {
        type: Object,
        required: true
    },
    cabor: Object,
    agenda: {
        type: Array,
        required: true
    },
    link_laporan: {
        type: Array,
        required: true
    },
    event: Array
});

onMounted(() => {
    initFlowbite()
})

const modal = ref(null)
const drawer = ref(null)
const selectedData = ref({})
const isDestroyed = ref(false)
const currentPage = ref(1)
const perPage = ref(5)
const caborSelected = ref('')
const caborNama = ref('')
const atlet = ref([]);
const nomorPertandingan = ref([]);
const search = ref('')
const cariCabor = ref('')
const cariAtlet = ref('')
const cariEvent = ref('')
const eventNama = ref('')
const totalFilteredData = ref(0)
const perPageItems = ref([5, 10, 25, 50, 100])
const atletNama = ref('')
let caborArray = ref([])
const eventSelected = ref('')
const nomorPertandinganNama = ref('')
const isDocumentRemoved = ref(false)
const selectedAtlet = ref([])
const selectedCabor = ref([])
const isAllCaborShowed = ref(false)
const daftarAtletTerpilih = ref([])
let editedData = useForm({
    link_laporan: ''
})

const initModal = (targetEl) => {
    isDestroyed.value = false
    modal.value = new Modal(targetEl, {
        backdropClass: 'bg-gray-900 bg-opacity-50',
        closable: false,
        onShow: () => { },
        onHide: () => { }
    })
    return modal.value
}

const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    if (search.value && caborArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    } else if (caborArray.value.length > 0 && !search.value) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama)
        })
        totalFilteredData.value = data.length
    } else if (caborArray.value.length > 0 && search.value) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama) && item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    } else {
        data = props.data
    }
    return data.slice(start, end)
});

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
}

const onPageChanged = (page) => {
    currentPage.value = page
}

const form = reactive({
    agenda: '',
    agenda_baru: '',
    cabor: '',
    atlet: '',
    pemeriksaanFisik: '',
    file: '',
    level_fisik: ''
})

const createModal = () => {
    const targetEl = document.querySelector('#create-product-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const linkMonev = () => {
    window.open('https://linktr.ee/AdilatihSportConsultant');
}

const closeModal = () => {
    modal.value.hide()
    isDestroyed.value = true
    if (Object.keys(form).length > 0) {
        Object.keys(form).forEach((key) => {
            form[key] = ''
        })
    }
    if (Object.keys(formLaporan).length > 0) {
        Object.keys(formLaporan).forEach((key) => {
            formLaporan[key] = ''
            selectedAtlet.value = ''
        })
    }
}

const changeCabor = (event, item) => {
    event.preventDefault()
    caborSelected.value = item.cabor.id
    form.cabor = item.cabor_id
    caborNama.value = item.cabor.nama
    form.atlet = ''

    // remove all checked checkbox-atlet
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })

    const dropdown = document.querySelector('#dropdownSearch2')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

    axios.get(`/peserta-event-cabor/${caborSelected.value}`)
        .then((response) => {
            atlet.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

}
const changeAtlet = (event, item) => {
    event.preventDefault()
    form.atlet = item.id_atlet
    atletNama.value = item.nama_atlet
    const dropdown = document.querySelector('#dropdownSearch3')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

}

const filteredCabor = computed(() => {
    return props.cabor.filter((item) => {
        return item.cabor.nama.toLowerCase().includes(cariCabor.value.toLowerCase())
    })
})

const filteredAtlet = computed(() => {
    return atlet.value.filter((item) => {
        return item.nama_atlet.toLowerCase().includes(cariAtlet.value.toLowerCase())
    })
})

const upPemeriksaanFisik = (event) => {
    form.pemeriksaanFisik = event.value[0]
    form.file = event.value
}

function submitData() {
    router.post('/physical-check', form,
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

const deleteModal = (field) => {
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#delete-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const deleteData = (id) => {
    router.delete(`/physical-check/${id}`, {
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

const download = ((field) => {
    const url = '/physical-check/download/' + field.file_pemeriksaan
    window.location.href = url
})

const athleteDetail = (field) => {
    router.get('/athlete/detail/' + field.atlet_id)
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

const resetFilter = () => {
    caborArray.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-cabor-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
};

const filteredEvent = computed(() => {
    return props.event.filter((item) => {
        return item.nama.toLowerCase().includes(cariEvent.value.toLowerCase())
    })
})

const levelKondisiFisik = [
    { id: 1, level: 'OMEGA' },
    { id: 2, level: 'ALPHA' },
    { id: 3, level: 'BETA' },
    { id: 4, level: 'DELTA' },
    { id: 5, level: 'EPSILON' },
    { id: 6, level: 'THETA' },
    { id: 7, level: 'ZETA' },
];

// Laporan
const searchLaporan = ref('');
const selectedDataLaporan = ref({})
const selectedDataLaporanNamaCabor = ref({})
const selectedDataLaporanGender = ref({})
const selectedDataLaporanNamaAgendaPemeriksaanFisik = ref({})
const isLaporanDestroyed = ref(false)
const currentPageLaporan = ref(1);
const perPageLaporan = ref(5)
const totalFilteredDataLaporan = ref(0)
const perPageItemsLaporan = ref([5, 10, 25, 50, 1000])
const genderAtlets = ref('')

const filteredDataLaporan = computed(() => {
    const start = (currentPageLaporan.value - 1) * perPageLaporan.value
    const end = start + perPageLaporan.value
    let data = []
    if (searchLaporan.value && caborArray.value.length <= 0) {
        data = props.link_laporan.filter((item) => {
            return item.agenda_pemeriksaan_fisik.nama_agenda.toLowerCase().includes(searchLaporan.value.toLowerCase())
        })
        totalFilteredDataLaporan.value = data.length
    } else if (caborArray.value.length > 0 && !searchLaporan.value) {
        data = props.link_laporan.filter((item) => {
            return caborArray.value.includes(item.cabor.nama)
        })
        totalFilteredDataLaporan.value = data.length
    } else if (caborArray.value.length > 0 && searchLaporan.value) {
        data = props.link_laporan.filter((item) => {
            return caborArray.value.includes(item.cabor.nama) && item.agenda_pemeriksaan_fisik.nama_agenda.toLowerCase().includes(searchLaporan.value.toLowerCase())
        })
        totalFilteredDataLaporan.value = data.length
    } else {
        data = props.link_laporan
    }
    return data.slice(start, end)
});

const totalPagesLaporan = computed(() => {
    if (search.value || caborArray.value.length > 0) {
        return Math.ceil(totalFilteredDataLaporan.value / perPageLaporan.value)
    } else {
        return Math.ceil(props.link_laporan.length / perPageLaporan.value)
    }
});

watch(searchLaporan, () => {
    currentPageLaporan.value = 1
})

const showPageLaporan = (page) => {
    perPageLaporan.value = page
    currentPageLaporan.value = 1
}

const onPageChangedLaporan = (page) => {
    currentPageLaporan.value = page
};

const downloadLink = (field) => {
    const url = field.link_laporan
    window.open(url, '_blank')
}

const createModalLaporan = () => {
    const targetEl = document.querySelector('#create-laporan-modal')
    const modal = initModal(targetEl)
    modal.show()
};

const formLaporan = reactive({
    agenda: '',
    agenda_baru: '',
    cabor: '',
    gender_atlet: '',
    gender: '',
    atlet_id: '',
    link_laporan: '',
    event: '',
    nomor_pertandingan: '',
    nomor_pertandingan_baru: '',
});

const genderAtlet = [
    { 'id': 1, 'gender': 'Pria' },
    { 'id': 2, 'gender': 'Wanita' },
];

function submitDataLaporan() {
    router.post('/physical-check/add-link', formLaporan,
        {
            onSuccess: () => {
                closeModal()
            },
            onError: (e) => {
                console.log(e)
            }
        }
    )
};

// const atletByCabor = ref({})

const changeCaborLaporan = (event, item) => {
    event.preventDefault()
    caborSelected.value = item.cabor.id
    formLaporan.cabor = item.cabor_id
    caborNama.value = item.cabor.nama
    daftarAtletTerpilih.value = ''
    selectedAtlet.value = ''
    formLaporan.atlet_id = ''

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

        axios.get(`/peserta-event-cabor/${caborSelected.value}`)
        .then((response) => {
            atlet.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
};

const changeGenderAtlet = (event, item) => {
    event.preventDefault()
    formLaporan.gender_atlet = item.gender
    genderAtlets.value = item.gender
    const dropdown = document.querySelector('#dropdownSearch3')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

};

const deleteModalLaporan = (field) => {
    selectedDataLaporan.value = field
    selectedDataLaporanGender.value = field.gender_atlet_cabor
    selectedDataLaporanNamaCabor.value = field.cabor.nama
    selectedDataLaporanNamaAgendaPemeriksaanFisik.value = field.agenda_pemeriksaan_fisik.nama_agenda
    const targetEl = document.querySelector('#delete-modal-laporan')
    const modal = initModal(targetEl)
    modal.show()
}

const deleteDataLaporan = (id) => {
    router.delete(`/physical-check/delete-link/${id}`, {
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
};

const changeEvent = (event, item) => {
    // dont submit form when button click changeEvent
    event.preventDefault()

    eventSelected.value = item.id
    formLaporan.event = item.id
    eventNama.value = item.nama
    formLaporan.cabor = ''
    caborSelected.value = ''
    caborNama.value = ''
    formLaporan.nomor_pertandingan = ''
    nomorPertandingan.value = ''
    nomorPertandinganNama.value = ''

    // close dropdown
    const dropdown = document.querySelector('#dropdownSearch1')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')
};

const updateDrawer = (field) => {

    selectedData.value = Object.assign({}, field)
    selectedData.value.cabor_id = field.cabor.id
    selectedData.value.agenda = field.agenda_pemeriksaan_fisik.nama_agenda
    selectedData.value.nomor = field.nomor_pertandingan?.nomor
    selectedData.value.cabor = field.cabor.nama

    console.log(field);

    const targetEl = document.querySelector('#modal-update-product')
    const drawer = initModal(targetEl)
    drawer.show()
}

const editDataLaporan = () => {


    editedData = {
        link_laporan: selectedData.value.link_laporan
    }

    router.post(`/physical-check/update-link/${selectedData.value.llpf_id}`,
        {
            _method: 'PUT',
            data: editedData,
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

const addAtlet = (event) => {
    event.preventDefault()
    const dropdown = document.querySelector('#dropdownatlet')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

    // get all checked checkbox-atlet and push to array
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        if(checkbox.checked){
            selectedAtlet.value.push(parseInt(checkbox.id.split('-')[2]))
        }
    })
    formLaporan.atlet_id = selectedAtlet.value
}

const resetAtlet = (event) => {
    event.preventDefault()
    formLaporan.atlet_id = ''
    selectedAtlet.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

</script>