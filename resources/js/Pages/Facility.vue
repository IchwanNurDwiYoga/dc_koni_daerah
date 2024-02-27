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
                                <span class="text-gray-500">Semua sarana dan prasarana: </span>
                                <span class="dark:text-white">{{data.length}}</span>
                            </h5>
                        </div>
                    </div>
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700"
                        >
                    </div>
                        <div class="w-full md:w-full px-4 mb-2">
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
                                        placeholder="Cari sarana dan prasarana"
                                        v-model="search"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        />
                                        <div
                                            v-if="search !== ''"
                                            @click="resetSearch"
                                            class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-auto"
                                            >
                                            <IconX class="w-5 h-5 text-gray-400" />
                                        </div>
                                </div>
                            </form>
                        </div>
                    <div
                        class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700"
                        >
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0"
                            >
                            <button
                                @click="createModal"
                                v-if="$page.props.user.permissions.includes('facility.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button"
                                id="create-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                                >
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah Sarana dan Prasarana
                            </button>
                            <download-excel
                                :data="data"
                                :fields="excelFields"
                                type="xlsx"
                                name="Data Aset.xlsx"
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
                                    <h2 id="category-heading">
                                        <button
                                            type="button"
                                            class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-accordion-target="#category-jenis-aset"
                                            aria-expanded="true"
                                            aria-controls="category-jenis-aset"
                                            >
                                            <span>Jenis Aset</span>
                                            <IconChevronDown
                                                class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon=""
                                                />
                                        </button>
                                    </h2>
                                    <div
                                        id="category-jenis-aset"
                                        class="hidden"
                                        aria-labelledby="category-heading"
                                        >
                                        <div
                                            class=" py-2 font-light border-b border-gray-200 dark:border-gray-600"
                                            >
                                            <ul  class="h-22 px-3 pb-3 pt-2 space-y-2 overflow-y-auto">
                                                <li v-for="jenis in jenisAset" class="flex items-center">
                                                    <input
                                                        @change="filterByJenisAset(jenis)"
                                                        :id="`checkbox-event-${jenis}`"
                                                        type="checkbox"
                                                        value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"
                                                        />
                                                    <label
                                                        for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100"
                                                        >
                                                        {{jenis}}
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
                                            class=" py-2 font-light border-b border-gray-200 dark:border-gray-600"
                                            >
                                            <ul  class="h-48 px-3 pb-3 pt-2 space-y-2 overflow-y-auto">
                                                <li v-for="cabor in cabor" class="flex items-center">
                                                    <input
                                                        @change="filterByCabor(cabor.nama)"
                                                        :id="`checkbox-event-${cabor.id}`"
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
                                v-if="$page.props.user.permissions.includes('facility.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                                    <th scope="col" class="p-4">Cabang Olahraga</th>
                                    <th scope="col" class="p-4">Nama Aset</th>
                                    <th scope="col" class="p-4">Tahun Pengadaan </th>
                                    <th scope="col" class="p-4">Kondisi Baik</th>
                                    <th scope="col" class="p-4">Butuh Perbaikan</th>
                                    <th scope="col" class="p-4">Kondisi Rusak</th>
                                    <th scope="col" class="p-4">Total</th>
                                    <th scope="col" class="p-4">Sumber Dana</th>
                                    <th scope="col" class="p-4">Jenis Aset</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="6" class="p-4 text-center">
                                        <span  class="text-gray-400 dark:text-gray-300">
                                            {{search ? 'Sarana dan prasarana tidak ditemukan' : 'Tidak ada data sarana dan prasarana'}}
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
                                                {{field.cabor.nama}}
                                        </div>
                                    </th>
                                    <th
                                        scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center mr-3">
                                                {{field.nama}}
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.tahun_pengadaan}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.kondisi_baik}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.butuh_perbaikan}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.kondisi_rusak}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.jumlah}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.sumber_dana}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            >

                                            {{field.jenis_aset}}
                                        </span>
                                    </td>
                                    <td
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center space-x-4">
                                            <button
                                                v-if="$page.props.user.permissions.includes('facility.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="updateDrawer(field)"
                                                id="btn-drawer-update"
                                                type="button"
                                                aria-controls="drawer-update-product"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                                >
                                                <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                Edit
                                            </button>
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
                                                v-if="$page.props.user.permissions.includes('facility.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                            Tambah Sarana dan Prasarana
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
                                    for="nama"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Nama</label
                                >
                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nama "
                                    v-model="form.nama"
                                    required=""
                                    />
                            </div>
                            <div>
                                <label
                                    for="cabor"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Cabang Olahraga</label
                                >
                                <select id="cabor" name="cabor" v-model="form.cabor_id" class="block w-full p-2.5 text-sm border border-gray-300 rounded-lg focus:ring-primary-600 focus:border-primary-600 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                    <option value="" disabled selected>Pilih cabang olahraga</option>
                                    <option v-for="cab in cabor" :key="cab.id" :value="cab.id">{{cab.nama}}</option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="tahun-pengadaan"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Tahun Pengadaan</label
                                >
                                <input
                                    type="number"
                                    name="tahun-pengadaan"
                                    id="tahun-pengadaan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan tahun pengadaan"
                                    v-model="form.tahun_pengadaan"
                                    />
                            </div>
                            <div>
                                <label
                                    for="sumber-dana"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Sumber Dana</label
                                >
                                <input
                                    type="text"
                                    name="sumber-dana"
                                    id="sumber-dana"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan sumber dana"
                                    v-model="form.sumber_dana"
                                    />
                            </div>
                            <div>
                                <label
                                    for="jenis_aset"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Jenis Aset</label
                                >
                                <select 
                                    v-model="form.jenis_aset" 
                                    id="jenis_aset"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" selected disabled>Pilih Jenis Aset</option>
                                    <option 
                                        v-for="jenis in jenis_aset = ['Aset Tetap', 'Aset Lancar', 'Aset Lainnya']"
                                        :key="jenis"
                                        :value="jenis"
                                        >
                                        {{ jenis }}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="jumlah"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Jumlah</label
                                >
                                <input
                                    type="number"
                                    name="jumlah"
                                    id="jumlah"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan jumlah"
                                    v-model="form.jumlah"
                                    @change="kondisi_baik"
                                    />
                            </div>
                            <div>
                                <label
                                    for="kondisi-rusak"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Kondisi Rusak</label
                                >
                                <input
                                    type="number"
                                    name="kondisi_rusak"
                                    id="kondisi-rusak"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan jumlah kondisi rusak"
                                    v-model="form.kondisi_rusak"
                                    @change="kondisi_baik"
                                    />
                            </div>
                            <div>
                                <label
                                    for="butuh_perbaikan"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Butuh Perbaikan</label
                                >
                                <input
                                    type="number"
                                    name="kondisi_rusak"
                                    id="butuh_perbaikan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan jumlah yang butuh perbaikan"
                                    v-model="form.butuh_perbaikan"
                                    @change="kondisi_baik"
                                    />
                            </div>
                            <div>
                                <label
                                    for="kondisi-baik"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >Kondisi Baik</label
                                >
                                <input
                                    type="number"
                                    name="kondisi_baik"
                                    id="kondisi-baik"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan jumlah kondisi baik"
                                    v-model="form.kondisi_baik"
                                    disabled
                                    
                                    />
                            </div>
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
                        <div>
                            <label
                                for="nama"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Nama</b>
                            </label>
                            <input
                                type="text"
                                name="nama"
                                id="nama"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.nama"
                                placeholder="Masukkan nama pengadaan"
                                required=""
                                />
                        </div>
                        <div>
                            <label
                                for="sumber_dana"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Sumber Dana</b>
                            </label>
                            <input
                                type="text"
                                name="sumber_dana"
                                id="sumber_dana"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.sumber_dana"
                                placeholder="Masukkan Sumber Dana Pengadaan"
                                required=""
                                />
                        </div>
                        <div>
                            <label
                                for="jenis_aset"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >Jenis Aset</label
                            >
                            <select 
                                v-model="selectedData.jenis_aset" 
                                id="jenis_aset"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" selected disabled>Pilih Jenis Aset</option>
                                <option 
                                    v-for="jenis in jenis_aset = ['Aset Tetap', 'Aset Lancar', 'Aset Lainnya']"
                                    :key="jenis"
                                    :value="jenis"
                                    >
                                    {{ jenis }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-4 sm:space-y-6">
                        <div>
                            <label
                                for="cabor"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Cabor</b>
                            </label>
                            <select id="cabor" name="cabor" v-model="selectedData.cabor_id" class="block w-full p-2.5 text-sm border border-gray-300 rounded-lg focus:ring-primary-600 focus:border-primary-600 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled selected>Pilih cabang olahraga</option>
                                <option v-for="cab in cabor" :key="cab.id" :value="cab.id">{{cab.nama}}</option>
                            </select>
                        </div>
                        <div>
                            <label
                                for="jumlah"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Jumlah</b>
                            </label>
                            <input
                                type="number"
                                name="jumlah"
                                id="jumlah"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.jumlah"
                                placeholder="Masukkan jumlah"
                                @change="updateJumlah"
                                />
                        </div>
                        <div>
                            <label
                                for="kondisi_baik"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Kondisi Baik</b>
                            </label>
                            <input
                                type="number"
                                name="kondisi_baik"
                                id="kondisi-baik"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.kondisi_baik"
                                placeholder="Masukkan jumlah kondisi baik"
                                disabled
                                />
                        </div>
                        <div>
                            <label
                                for="kondisi-rusak"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Kondisi Rusak</b>
                            </label>
                            <input
                                type="number"
                                name="kondisi_rusak"
                                id="kondisi-rusak"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.kondisi_rusak"
                                placeholder="Masukkan jumlah kondisi rusak"
                                @change="updateJumlah"
                                />
                        </div>
                        <div>
                            <label
                                for="butuh_perbaikan"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Butuh Perbaikan</b>
                            </label>
                            <input
                                type="number"
                                name="kondisi_rusak"
                                id="butuh_perbaikan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.butuh_perbaikan"
                                placeholder="Masukkan jumlah kondisi rusak"
                                @change="updateJumlah"
                                />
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
                        {{selectedData.nomor}}
                    </h4>
                    <h5 class="mb-5 text-xl font-bold text-gray-900 dark:text-white">
                        {{selectedData.gender}}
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
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Nama pengadaan</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{selectedData.nama}}
                    </dd>
                </dl>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Nama Cabang Olahraga</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{selectedCaborNama}}
                    </dd>
                </dl>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Tahun Pengadaan</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{selectedData.tahun_pengadaan}}
                    </dd>
                </dl>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Jenis Aset</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{selectedData.jenis_aset}}
                    </dd>
                </dl>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Sumber Dana</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{selectedData.sumber_dana}}
                    </dd>
                </dl>
                <div
                    class="col-span-2 mb-5 p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 sm:col-span-1 dark:border-gray-600"
                    >
                    <dt
                        class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                        >
                        Keterangan
                    </dt>
                    <dd class="flex items-center text-gray-500 dark:text-gray-400">
                        Kondisi baik:
                        <span>{{selectedData.kondisi_baik}}</span>
                    </dd>
                    <dd class="flex items-center text-gray-500 dark:text-gray-400">
                        Butuh Perbaikan:
                        <span>{{selectedData.butuh_perbaikan}}</span>
                    </dd>
                    <dd class="flex items-center text-gray-500 dark:text-gray-400">
                        Kondisi rusak:
                        <span>{{selectedData.kondisi_rusak}}</span>
                    </dd>
                    <dd class="flex items-center text-gray-500 dark:text-gray-400">
                        Total:
                        <span>{{selectedData.jumlah}}</span>
                    </dd>
                </div>
                <div class="flex bottom-0 left-0 justify-center pb-4 space-x-4 w-full">
                    <button
                        type="button"
                        v-if="$page.props.user.permissions.includes('facility.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                        class="text-white w-full inline-flex items-center justify-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                        @click="previewToUpdateDrawer(selectedData)"
                        >
                        <IconEdit class="w-4 h-4 mr-2 -ml-1" />
                        Edit
                    </button>
                    <button
                        type="button"
                        v-if="$page.props.user.permissions.includes('facility.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                        class="inline-flex w-full items-center text-white justify-center bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900"
                        @click="deleteModal(selectedData)"
                        >
                        <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                        Delete
                    </button>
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
import {IconUserPlus} from '@tabler/icons-vue';

const props = defineProps({
    data: {
        type: Array,
        required: true
    },
    cabor: {
        type: Array,
        required: true
    },
})

onMounted(() => {
    initFlowbite()
})

const title = computed(() => {
    return 'Sarana dan Prasarana'
})

const selectedData = ref({})
const selectedCaborNama = ref('')
const drawer = ref(null)
const modal = ref(null)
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
const eventType = ref(['Kabupaten/kota', 'Provinsi', 'Nasional', 'Internasional'])
const jenisAset = ref(['Aset Tetap', 'Aset Lancar', 'Aset Lainnya'])
let caborArray = ref([])
let jenisAsetArray = ref([])

const filterByCabor = (caborType) => {
    if(!caborArray.value.includes(caborType)){
        caborArray.value.push(caborType)
    }else{
        const index = caborArray.value.indexOf(caborType)
        if (index > -1) {
            caborArray.value.splice(index, 1)
        }
    }
}
const filterByJenisAset = (asetType) => {
    if(!jenisAsetArray.value.includes(asetType)){
        jenisAsetArray.value.push(asetType)
    }else{
        const index = jenisAsetArray.value.indexOf(asetType)
        if (index > -1) {
            jenisAsetArray.value.splice(index, 1)
        }
    }
}


const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    if (search.value && caborArray.value.length <= 0 && jenisAsetArray.value.length <=0) {
        data = props.data.filter((item) => {
            return item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }
    else if (caborArray.value.length > 0 && !search.value && jenisAsetArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama)
        })
        totalFilteredData.value = data.length
    }
    else if (caborArray.value.length <= 0 && !search.value && jenisAsetArray.value.length > 0) {
        data = props.data.filter((item) => {
            return jenisAsetArray.value.includes(item.jenis_aset)
        })
        totalFilteredData.value = data.length
    }
    else if (caborArray.value.length > 0 && search.value && jenisAsetArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama) && item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }
    else if (caborArray.value.length <= 0 && search.value && jenisAsetArray.value.length > 0) {
        data = props.data.filter((item) => {
            return jenisAsetArray.value.includes(item.jenis_aset) && item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }
    else if (caborArray.value.length > 0 && !search.value && jenisAsetArray.value.length > 0) {
        data = props.data.filter((item) => {
            return jenisAsetArray.value.includes(item.jenis_aset) && caborArray.value.includes(item.cabor.nama)
        })
        totalFilteredData.value = data.length
    }
    else if (caborArray.value.length > 0 && search.value && jenisAsetArray.value.length > 0) {
        data = props.data.filter((item) => {
            return jenisAsetArray.value.includes(item.jenis_aset) && caborArray.value.includes(item.cabor.nama) && item.nama.toLowerCase().includes(search.value.toLowerCase())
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
    nama: '',
    cabor_id: '',
    tahun_pengadaan: '',
    sumber_dana: '',
    jenis_aset: '', 
    jumlah: '',
    kondisi_baik: '',
    kondisi_rusak: '',
    butuh_perbaikan: '',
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


const previewDrawer = (field) => {
    selectedData.value = Object.assign({}, field)
    selectedCaborNama.value = field.cabor.nama
    const targetEl = document.querySelector('#drawer-read-product-advanced')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const previewToUpdateDrawer = (field) => {
    closeDrawer()
    selectedData.value = Object.assign({}, field)
    selectedCaborNama.value = field.cabor.nama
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
    form.foto = event.value
}

const editFoto = (event) => {
    editedPhoto.value = event.value
}

const editData = () => {
    editedData = {
        nama: selectedData.value.nama,
        tahun_pengadaan: selectedData.value.tahun_pengadaan,
        jumlah: selectedData.value.jumlah,
        kondisi_baik: selectedData.value.kondisi_baik,
        kondisi_rusak: selectedData.value.kondisi_rusak,
        butuh_perbaikan: selectedData.value.butuh_perbaikan,
        jenis_aset: selectedData.value.jenis_aset,
        sumber_dana: selectedData.value.sumber_dana,
        cabor_id: selectedData.value.cabor_id,
    }


    router.post(`/facility/${selectedData.value.id}`,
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
    router.delete(`/facility/${id}`, {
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
    router.post('/facility', form,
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
    router.delete('/facility', {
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
    router.delete('/trunc/facility', {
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
    caborArray.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-event-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

const resetSearch = () => {
    search.value = ''
}

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options)
}
const kondisi_baik = () => {

    if (form.jumlah == 0) {
        form.butuh_perbaikan = ''
        form.kondisi_rusak = ''
        form.kondisi_baik = ''
    }
    form.kondisi_baik = form.jumlah - (form.kondisi_rusak + form.butuh_perbaikan)
    return form.kondisi_baik
}

const updateJumlah = () => {
    selectedData.value.kondisi_baik = selectedData.value.jumlah - (selectedData.value.kondisi_rusak + selectedData.value.butuh_perbaikan)
    console.log(selectedData.value.kondisi_baik);
    return selectedData.value.kondisi_baik
}

const excelFields = ref({
    "Cabang Olahraga": "cabor.nama",
    "Nama Aset": "nama",
    "Tahun Pengadaan": "tahun_pengadaan",
    "Kondisi Baik": "kondisi_baik",
    "Butuh Perbaikan": "butuh_perbaikan",
    "Kondisi Rusak":"kondisi_rusak",
    "Total": "jumlah",
    "Sumber Dana": "sumber_dana",
    "Jenis Aset":"jenis_aset"
});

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
