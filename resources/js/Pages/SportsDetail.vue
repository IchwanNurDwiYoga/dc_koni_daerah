<template>
    <Head :title="title"/>
    <Layout :title="title+cabor[0].nama">
        <div class="container">
            <div class="w-full text-center text-[27px]"><b><ins>SURAT KEPUTUSAN</ins></b></div>
            <div class="w-full text-center"><small>Nomor: <b> {{ cabor[0].nomor_sk }}</b> Tahun <b>{{ dateFormat(cabor[0].tanggal_sk) }}</b></small></div>
            <div class="flex w-full">
                <div class="flex-auto">Masa Bakti: {{ cabor[0].masa_bakti != null ? cabor[0].masa_bakti : '-' }}</div>
                <div 
                    v-if="cabor[0].file_sk !== null"
                    class="">
                    <button 
                        @click="download(cabor[0])"
                        class="bg-primary-600 hover:bg-blue-600 text-xs text-gray-100 font-bold py-2 px-4 rounded inline-flex items-center">
                        <IconDownload class="size-4"/>
                        <span class="pl-2">Download SK</span>
                    </button>
                </div>
                <div 
                    v-if="cabor[0].file_sk === null"
                    class="">
                    File SK Belum Tersedia
                </div>
            </div>
            <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="myTab" data-tabs-toggle="#myTabContent" role="tablist">
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg" id="pengurus-tab" data-tabs-target="#pengurus" type="button" role="tab" aria-controls="pengurus" aria-selected="false">
                            Pengurus
                        </button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="atlet-tab" data-tabs-target="#atlet" type="button" role="tab" aria-controls="atlet" aria-selected="false">
                            Atlet
                        </button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="pelatih-tab" data-tabs-target="#pelatih" type="button" role="tab" aria-controls="pelatih" aria-selected="false">
                            Pelatih
                        </button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="official-tab" data-tabs-target="#official" type="button" role="tab" aria-controls="official" aria-selected="false">
                            Official
                        </button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="prestasi-tab" data-tabs-target="#prestasi" type="button" role="tab" aria-controls="prestasi" aria-selected="false">
                            Prestasi
                        </button>
                    </li>
                </ul>
            </div>
            <div id="myTabContent">
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="pengurus" role="tabpanel" aria-labelledby="pengurus-tab">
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
                                        placeholder="Cari pengurus"
                                        v-model="searchPengurusCabor"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        />
                                </div>
                            </form>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0"
                            >
                            <div disabled="" class="flex items-center space-x-3 w-full md:w-auto">
                                <button
                                    :disabled="filteredPengurusCaborData.length == 0"
                                    id="perPageAction"
                                    data-dropdown-toggle="perPageActionDropdownPengurusCabor"
                                    class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 focus:z-10 focus:ring-4 focus:ring-gray-200"
                                    :class="{
                                        'hover:bg-gray-100 hover:text-primary-700': filteredPengurusCaborData.length != 0,
                                        'disabled-link': filteredPengurusCaborData.length == 0
                                    }"
                                    type="button"
                                    >
                                        Tampilkan
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>
                                <div
                                    id="perPageActionDropdownPengurusCabor"
                                    class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600"
                                    >
                                    <ul
                                        class="py-1 text-sm text-gray-700 dark:text-gray-200"
                                        aria-labelledby="perPageAction"
                                        >
                                        <li v-for="perPageItem in perPageItemsPengurusCabor" :key="perPageItem">
                                            <a
                                                type="button"
                                                href="#"
                                                class=" block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                                @click="showPengurusCaborPage(perPageItem)"
                                                >
                                                {{perPageItem}} data per tabel
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="py-1">
                                        <a
                                            href="#"
                                            class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white"
                                            @click="perPagePengurusCabor = pengurusCabor.length"
                                            >
                                            Semua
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
                                                :disabled="filteredAtletData.length == 0"
                                                id="checkbox-all"
                                                type="checkbox"
                                                @change="checkAllAtlet(this)"
                                                class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                                />
                                            <label for="checkbox-all" class="sr-only">checkbox</label>
                                        </div>
                                    </th>
                                    <th scope="col" class="p-4 w-auto">Nama Pengurus</th>
                                    <th scope="col" class="p-4 w-auto">Masa Bakti</th>
                                    <!-- <th scope="col" class="p-4">Aksi</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredPengurusCaborData.length === 0">
                                    <td colspan="4" class="p-4 text-center">
                                        <span  class="text-gray-400 dark:text-gray-300">
                                            {{searchPengurusCabor ? 'Pengurus tidak ditemukan' : 'Tidak ada data pengurus'}}
                                        </span>
                                    </td>
                                </tr>
                                <tr
                                    v-for="field in filteredPengurusCaborData"
                                    :key="field.id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700"
                                    >
                                    <td class="p-4 w-4">
                                        <div class="flex items-center">
                                            <input
                                                :id="`checkbox-table-search-${field.id}`"
                                                type="checkbox"
                                                @click="handleCheckboxClickAtlet($event, field.id)"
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
                                            <img
                                                :src="field.profil.foto_image"
                                                :alt="field.profil.nama"
                                                class="h-8 w-auto mr-3"
                                                />
                                                <div class="grid justify-items-stretch">
                                                {{field.profil.nama}}
                                                    <small>Jabatan: {{field.jabatan}}</small>
                                                </div>
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <span
                                            class="text-xs font-medium px-2 py-0.5 rounded"
                                            >
                                                {{field.masa_bakti}}
                                        </span>
                                    </td>
                                    <!-- <td
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center space-x-4">
                                            <button
                                                @click="athleteDetail(field)"
                                                id="btn-drawer-preview"
                                                type="button"
                                                aria-controls="drawer-read-product-advanced"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                                >
                                                <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                Preview
                                            </button>
                                        </div>
                                    </td> -->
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
                                {{ filteredPengurusCaborData.length?(currentPengurusCaborPage - 1) * perPagePengurusCabor + 1 : 0 }} - {{ filteredPengurusCaborData.length ? (currentPengurusCaborPage - 1) * perPagePengurusCabor + filteredPengurusCaborData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ searchPengurusCabor  ? totalFilteredDataPengurusCabor : pengurusCabor.length}}
                            </span>
                            data
                        </span>
                        <Pagination
                            :totalPages="totalPagesPengurusCabor"
                            :perPage="perPagePengurusCabor"
                            :currentPage="currentPengurusCaborPage"
                            @pageChanged="onPagePengurusCaborChanged"
                            />
                    </nav>
                </div>
                <!-- tabel atlet -->
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="atlet" role="tabpanel" aria-labelledby="atlet-tab">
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
                                        placeholder="Cari atlet"
                                        v-model="searchAtlet"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        />
                                </div>
                            </form>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0"
                            >
                            <div disabled="" class="flex items-center space-x-3 w-full md:w-auto">
                                <button
                                    :disabled="filteredAtletData.length == 0"
                                    id="perPageAction"
                                    data-dropdown-toggle="perPageActionDropdown"
                                    class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 focus:z-10 focus:ring-4 focus:ring-gray-200"
                                    :class="{
                                        'hover:bg-gray-100 hover:text-primary-700': filteredAtletData.length != 0,
                                        'disabled-link': filteredAtletData.length == 0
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
                                        <li v-for="perPageItem in perPageItemsAtlet" :key="perPageItem">
                                            <a
                                                type="button"
                                                href="#"
                                                class=" block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                                @click="showAtletPage(perPageItem)"
                                                >
                                                {{perPageItem}} data per tabel
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="py-1">
                                        <a
                                            href="#"
                                            class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white"
                                            @click="perPageAtlet = atlet.length"
                                            >
                                            Semua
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
                                                :disabled="filteredAtletData.length == 0"
                                                id="checkbox-all"
                                                type="checkbox"
                                                @change="checkAllAtlet(this)"
                                                class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                                />
                                            <label for="checkbox-all" class="sr-only">checkbox</label>
                                        </div>
                                    </th>
                                    <th scope="col" class="p-4 w-full">Nama Atlet</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredAtletData.length === 0">
                                    <td colspan="4" class="p-4 text-center">
                                        <span  class="text-gray-400 dark:text-gray-300">
                                            {{searchAtlet ? 'Atlet tidak ditemukan' : 'Tidak ada data atlet'}}
                                        </span>
                                    </td>
                                </tr>
                                <tr
                                    v-for="field in filteredAtletData"
                                    :key="field.id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700"
                                    >
                                    <td class="p-4 w-4">
                                        <div class="flex items-center">
                                            <input
                                                :id="`checkbox-table-search-${field.id}`"
                                                type="checkbox"
                                                @click="handleCheckboxClickAtlet($event, field.id)"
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
                                            <img
                                                :src="field.profil.foto_image"
                                                :alt="field.profil.nama"
                                                class="h-8 w-auto mr-3"
                                                />
                                                {{field.profil.nama}}
                                        </div>
                                    </th>
                                    <td
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center space-x-4">
                                            <button
                                                @click="athleteDetail(field)"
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
                                {{ filteredAtletData.length?(currentAtletPage - 1) * perPageAtlet + 1 : 0 }} - {{ filteredAtletData.length ? (currentAtletPage - 1) * perPageAtlet + filteredAtletData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ searchAtlet  ? totalFilteredDataAtlet : atlet.length}}
                            </span>
                            data
                        </span>
                        <Pagination
                            :totalPages="totalPagesAtlet"
                            :perPage="perPageAtlet"
                            :currentPage="currentAtletPage"
                            @pageChanged="onPageAtletChanged"
                            />
                    </nav>
                </div>
                <!-- end tabel atlet -->
                <!-- tabel pelatih -->
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="pelatih" role="tabpanel" aria-labelledby="pelatih-tab">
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
                                        placeholder="Cari pelatih"
                                        v-model="searchPelatih"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        />
                                </div>
                            </form>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0"
                            >
                            <div disabled="" class="flex items-center space-x-3 w-full md:w-auto">
                                <button
                                    :disabled="filteredPelatihData.length == 0"
                                    id="perPageAction"
                                    data-dropdown-toggle="perPageActionDropdownPelatih"
                                    class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 focus:z-10 focus:ring-4 focus:ring-gray-200"
                                    :class="{
                                        'hover:bg-gray-100 hover:text-primary-700': filteredPelatihData.length != 0,
                                        'disabled-link': filteredPelatihData.length == 0
                                    }"
                                    type="button"
                                    >
                                        Tampilkan
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>
                                <div
                                    id="perPageActionDropdownPelatih"
                                    class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600"
                                    >
                                    <ul
                                        class="py-1 text-sm text-gray-700 dark:text-gray-200"
                                        aria-labelledby="perPageAction"
                                        >
                                        <li v-for="perPageItem in perPageItemsPelatih" :key="perPageItem">
                                            <a
                                                type="button"
                                                href="#"
                                                class=" block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                                @click="showPelatihPage(perPageItem)"
                                                >
                                                {{perPageItem}} data per tabel
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="py-1">
                                        <a
                                            href="#"
                                            class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white"
                                            @click="perPagePelatih = pelatih.length"
                                            >
                                            Semua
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
                                                :disabled="filteredPelatihData.length == 0"
                                                id="checkbox-all"
                                                type="checkbox"
                                                @change="checkAllPelatih(this)"
                                                class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                                />
                                            <label for="checkbox-all" class="sr-only">checkbox</label>
                                        </div>
                                    </th>
                                    <th scope="col" class="p-4 w-full">Nama Pelatih</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredPelatihData.length === 0">
                                    <td colspan="4" class="p-4 text-center">
                                        <span  class="text-gray-400 dark:text-gray-300">
                                            {{searchPelatih ? 'Pelatih tidak ditemukan' : 'Tidak ada data Pelatih'}}
                                        </span>
                                    </td>
                                </tr>
                                <tr
                                    v-for="field in filteredPelatihData"
                                    :key="field.id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700"
                                    >
                                    <td class="p-4 w-4">
                                        <div class="flex items-center">
                                            <input
                                                :id="`checkbox-table-search-${field.id}`"
                                                type="checkbox"
                                                @click="handleCheckboxClickAtlet($event, field.id)"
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
                                            <img
                                                :src="field.profil.foto_image"
                                                :alt="field.profil.nama"
                                                class="h-8 w-auto mr-3"
                                                />
                                                {{field.profil.nama}}
                                        </div>
                                    </th>
                                    <td
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center space-x-4">
                                            <button
                                                @click="pelatihDetail(field)"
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
                                {{ filteredPelatihData.length?(currentPelatihPage - 1) * perPagePelatih + 1 : 0 }} - {{ filteredPelatihData.length ? (currentPelatihPage - 1) * perPagePelatih + filteredPelatihData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ searchPelatih  ? totalFilteredDataPelatih : pelatih.length}}
                            </span>
                            data
                        </span>
                        <Pagination
                            :totalPages="totalPagesPelatih"
                            :perPage="perPagePelatih"
                            :currentPage="currentPelatihPage"
                            @pageChanged="onPagePelatihChanged"
                            />
                    </nav>
                </div>
                <!-- end tabel pelatih -->
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="official" role="tabpanel" aria-labelledby="official-tab">
                    tabel official
                </div>
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="prestasi" role="tabpanel" aria-labelledby="prestasi-tab">
                    tabel prestasi cabor
                </div>
            </div>
        </div>
        <!-- form tambah pengurus cabor -->
        <!-- form tambah atlet -->
        <!-- form tambah pelatih -->
        <!-- form tambah Official -->
        <!-- form tambah prestasi -->
        <!-- form edit pengurus cabor -->
        <!-- form edit atlet -->
        <!-- form edit pelatih -->
        <!-- form edit Official -->
        <!-- form edit prestasi -->
        <!-- form hapus pengurus cabor -->
        <!-- form hapus atlet -->
        <!-- form hapus pelatih -->
        <!-- form hapus Official -->
        <!-- form hapus prestasi -->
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
    IconDownload
} from '@tabler/icons-vue';
import Pagination from './Pagination.vue';
import axios from 'axios';

const title = computed(() => {
    return 'Detail Cabang Olahraga '
});

const props = defineProps({
    cabor: {
        type: Object,
        required: true
    },
    atlet: {
        type: Array,
        required: true
    },
    pelatih: Object,
    pengurusCabor: Object
});

onMounted(() => {
    initFlowbite()
});

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options)
}

// Tabel Atlet
const idCheckedArrayPengurusCabor = ref([])
const checkedAllPengurusCabor = ref(false)
const currentPengurusCaborPage = ref(1)
const perPagePengurusCabor = ref(5)
const searchPengurusCabor = ref('')
const totalFilteredDataPengurusCabor = ref(0)
const perPageItemsPengurusCabor = ref([5, 10, 25, 50 , 100])

const filteredPengurusCaborData = computed(() => {
    const start = (currentPengurusCaborPage.value - 1) * perPagePengurusCabor.value
    const end = start + perPagePengurusCabor.value
    let pengurusCabor = []
    if (searchPengurusCabor.value) {
        pengurusCabor = props.pengurusCabor.filter((item) => {
            return item.profil.nama.toLowerCase().includes(searchPengurusCabor.value.toLocaleLowerCase())
        })
        totalFilteredDataPengurusCabor.value = pengurusCabor.length
    } else {
        pengurusCabor = props.pengurusCabor
    }
    return pengurusCabor.slice(start, end)
});

const totalPagesPengurusCabor = computed(() => {
    if (searchPengurusCabor.value) {
        return Math.ceil(filteredPengurusCaborData.value / perPagePengurusCabor.value)
    }else {
        return Math.ceil(props.pengurusCabor.length / perPagePengurusCabor.value)
    }
})

watch(searchPengurusCabor, () => {
    currentPengurusCaborPage.value = 1
    clearChecked()
})

function checkAllPengurusCabor(checkbox) {
    const data = filteredPengurusCaborData.value
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-table-search-"]')

    if(checkedAllPengurusCabor.value){
        checkboxes.forEach((checkbox) => {
            checkbox.checked = false
        })
        checkedAllPengurusCabor.value = false
        idCheckedArrayPengurusCabor.value = []
    } else {
        checkboxes.forEach((checkbox) => {
            checkbox.checked = true
        })
        checkedAllPengurusCabor.value = true
        idCheckedArrayPengurusCabor.value = data.map((item) => item.id)
    }

}

function handleCheckboxClickPengurusCabor(event, id){
    const checkbox = event.target
    if (checkbox.checked) {
        idCheckedArrayPengurusCabor.value.push(id)
    } else {
        const index = idCheckedArrayPengurusCabor.value.indexOf(id)
        if (index > -1) {
            idCheckedArrayPengurusCabor.value.splice(index, 1)
        }
    }
}

const clearCheckedPengurusCabor = () => {
    checkedAllPengurusCabor.value = false
    idCheckedArrayPengurusCabor.value = []

    const checkboxAll = document.querySelector('#checkbox-all')
    checkboxAll.checked = false

    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-table-search-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}
const onPagePengurusCaborChanged = (page) => {
    currentPengurusCaborPage.value = page
    clearChecked()
};

const showPengurusCaborPage = (page) => {
    perPagePengurusCabor.value = page
    currentPengurusCaborPage.value = 1
    clearChecked()
};

// const athleteDetail = (field) => {
//     router.get('/athlete/detail/'+field.id)
// }

// end tabel atlet

// Tabel Atlet
const idCheckedArrayAtlet = ref([])
const checkedAllAtlet = ref(false)
const currentAtletPage = ref(1)
const perPageAtlet = ref(5)
const searchAtlet = ref('')
const totalFilteredDataAtlet = ref(0)
const perPageItemsAtlet = ref([5, 10, 25, 50 , 100])

const filteredAtletData = computed(() => {
    const start = (currentAtletPage.value - 1) * perPageAtlet.value
    const end = start + perPageAtlet.value
    let atlet = []
    if (searchAtlet.value) {
        atlet = props.atlet.filter((item) => {
            return item.profil.nama.toLowerCase().includes(searchAtlet.value.toLocaleLowerCase())
        })
        totalFilteredDataAtlet.value = atlet.length
    } else {
        atlet = props.atlet
    }
    return atlet.slice(start, end)
});

const totalPagesAtlet = computed(() => {
    if (searchAtlet.value) {
        return Math.ceil(filteredAtletData.value / perPageAtlet.value)
    }else {
        return Math.ceil(props.atlet.length / perPageAtlet.value)
    }
})

watch(searchAtlet, () => {
    currentAtletPage.value = 1
    clearChecked()
})

function checkAllAtlet(checkbox) {
    const data = filteredAtletData.value
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-table-search-"]')

    if(checkedAllAtlet.value){
        checkboxes.forEach((checkbox) => {
            checkbox.checked = false
        })
        checkedAllAtlet.value = false
        idCheckedArrayAtlet.value = []
    } else {
        checkboxes.forEach((checkbox) => {
            checkbox.checked = true
        })
        checkedAllAtlet.value = true
        idCheckedArrayAtlet.value = data.map((item) => item.id)
    }

}

function handleCheckboxClickAtlet(event, id){
    const checkbox = event.target
    if (checkbox.checked) {
        idCheckedArrayAtlet.value.push(id)
    } else {
        const index = idCheckedArrayAtlet.value.indexOf(id)
        if (index > -1) {
            idCheckedArrayAtlet.value.splice(index, 1)
        }
    }
}

const clearChecked = () => {
    checkedAllAtlet.value = false
    idCheckedArrayAtlet.value = []

    const checkboxAll = document.querySelector('#checkbox-all')
    checkboxAll.checked = false

    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-table-search-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}
const onPageAtletChanged = (page) => {
    currentAtletPage.value = page
    clearChecked()
};

const showAtletPage = (page) => {
    perPageAtlet.value = page
    currentAtletPage.value = 1
    clearChecked()
};

const athleteDetail = (field) => {
    router.get('/athlete/detail/'+field.id)
}

// end tabel atlet

// pelatih script
const idCheckedArrayPelatih = ref([])
const checkedAllPelatih = ref(false)
const currentPelatihPage = ref(1)
const perPagePelatih = ref(5)
const searchPelatih = ref('')
const totalFilteredDataPelatih = ref(0)
const perPageItemsPelatih = ref([5, 10, 25, 50 , 100])

const filteredPelatihData = computed(() => {
    const start = (currentPelatihPage.value - 1) * perPagePelatih.value
    const end = start + perPagePelatih.value
    let pelatih = []
    if (searchPelatih.value) {
        pelatih = props.pelatih.filter((item) => {
            return item.profil.nama.toLowerCase().includes(searchPelatih.value.toLocaleLowerCase())
        })
        totalFilteredDataPelatih.value = pelatih.length
    } else {
        pelatih = props.pelatih
    }
    return pelatih.slice(start, end)
});

const totalPagesPelatih = computed(() => {
    if (searchPelatih.value) {
        return Math.ceil(filteredPelatihData.value / perPagePelatih.value)
    }else {
        return Math.ceil(props.pelatih.length / perPagePelatih.value)
    }
})

watch(searchPelatih, () => {
    currentPelatihPage.value = 1
    clearChecked()
})

function checkAllPelatih(checkbox) {
    const data = filteredPelatihData.value
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-table-search-"]')

    if(checkedAllPelatih.value){
        checkboxes.forEach((checkbox) => {
            checkbox.checked = false
        })
        checkedAllPelatih.value = false
        idCheckedArrayPelatih.value = []
    } else {
        checkboxes.forEach((checkbox) => {
            checkbox.checked = true
        })
        checkedAllPelatih.value = true
        idCheckedArrayPelatih.value = data.map((item) => item.id)
    }

}

function handleCheckboxClickPelatih(event, id){
    const checkbox = event.target
    if (checkbox.checked) {
        idCheckedArrayPelatih.value.push(id)
    } else {
        const index = idCheckedArrayPelatih.value.indexOf(id)
        if (index > -1) {
            idCheckedArrayPelatih.value.splice(index, 1)
        }
    }
}

const clearCheckedPelatih = () => {
    checkedAll.value = false
    idCheckedArrayPelatih.value = []

    const checkboxAll = document.querySelector('#checkbox-all')
    checkboxAll.checked = false

    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-table-search-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}
const onPagePelatihChanged = (page) => {
    currentPelatihPage.value = page
    clearChecked()
};

const showPelatihPage = (page) => {
    perPagePelatih.value = page
    currentPelatihPage.value = 1
    clearChecked()
};

const pelatihDetail = (field) => {
    router.get('/coach/detail/'+field.id)
}
// end pelatih script

const download = ((field) => {
    const url = '/sports/download/' + field.file_sk
    window.location.href = url
})
</script>