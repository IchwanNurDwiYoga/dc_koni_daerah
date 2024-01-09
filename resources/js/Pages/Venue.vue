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
                                <span class="text-gray-500">Semua venue: </span>
                                <span class="dark:text-white">{{data.length}}</span>
                            </h5>
                        </div>
                    </div>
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
                                        placeholder="Cari venue"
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
                                v-if="$page.props.user.permissions.includes('venue.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                @click="createModal"
                                type="button"
                                id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                                >
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah venue
                            </button>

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
                                v-if="$page.props.user.permissions.includes('venue.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                                    <th scope="col" class="p-4">Nama Venue</th>
                                    <th scope="col" class="p-4">Kapasitas</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="4" class="p-4 text-center">
                                        <span  class="text-gray-400 dark:text-gray-300">
                                            {{search ? 'Venue tidak ditemukan' : 'Tidak ada data venue'}}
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
                                            <img
                                                :src="field.foto_image"
                                                :alt="field.nama"
                                                class="h-8 w-auto mr-3"
                                                />
                                                {{field.nama}}
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <span
                                            class="text-xs font-medium px-2 py-0.5 rounded"
                                            >
                                            {{field.kapasitas}}
                                        </span>
                                    </td>
                                    <td
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center space-x-4">
                                            <button
                                                v-if="$page.props.user.permissions.includes('venue.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                                                v-if="$page.props.user.permissions.includes('venue.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                                {{ search ? totalFilteredData : data.length}}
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
                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full"
                >
                <div class="relative w-full max-w-3xl h-full md:h-full">
                    <!-- Modal content -->
                <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    <!-- Modal header -->
                    <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Tambah Venue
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
                                    >Nama Venue</label
                                >
                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nama venue"
                                    v-model="form.nama"
                                    required=""
                                    />
                            </div>
                            <div>
                                <label
                                    for="kapasitas"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Kapasitas
                                </label>
                                <input
                                    v-model="form.kapasitas"
                                    type="number"
                                    name="kapasitas"
                                    id="kapasitas"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan kapasitas"
                                    required=""
                                    />
                            </div>
                            <div>
                                <label
                                    for="email"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Email
                                </label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan email"
                                    required=""
                                    />
                            </div>
                            <div>
                                <label
                                    for="nomor-hp"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Nomor HP
                                </label>
                                <input
                                    v-model="form.nomor_hp"
                                    type="number"
                                    name="nomor_hp"
                                    id="nomor-hp"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nomor HP"
                                    required=""
                                    />
                            </div>
                            <div class="sm:col-span-2">
                                <label
                                    for="sejarah"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Sejarah
                                </label>
                                <textarea
                                    required
                                    v-model="form.sejarah"
                                    id="sejarah"
                                    rows="4"
                                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan sejarah venue"
                                    >
                                </textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label
                                    for="alamat"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Kondisi
                                </label>
                                <textarea
                                    required
                                    v-model="form.kondisi"
                                    id="kondisi"
                                    rows="4"
                                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan kondisi venue"
                                    >
                                </textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label
                                    for="alamat"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Alamat Venue
                                </label>
                                <textarea
                                    required
                                    v-model="form.alamat"
                                    id="alamat"
                                    rows="4"
                                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan alamat"
                                    >
                                </textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label
                                    for="lokasi"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Lokasi Venue
                                </label>
                                <textarea
                                    required
                                    v-model="form.lokasi"
                                    id="lokasi"
                                    rows="4"
                                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan lokasi venue"
                                    >
                                </textarea>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                Foto
                            </span>
                            <PhotoUploader
                                id="upload-foto"
                                @input="upFoto($event)"
                                :isDestroyed="isDestroyed"
                                >
                            </PhotoUploader>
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
                                <b>Nama Venue</b>
                            </label>
                            <input
                                type="text"
                                name="nama"
                                id="nama"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.nama"
                                placeholder="Masukkan nama venue"
                                required=""
                                />
                        </div>
                        <div class="mb-4">
                            <span
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Foto</b>
                            </span>
                            <div v-if="!isPhotoRemoved" class="grid grid-cols-3 gap-4 mb-4">
                                <div
                                    class="relative p-2 bg-gray-100 rounded-lg justify-center align-items-center flex"
                                    >
                                    <div
                                        class="p-2 w-auto flex align-middle justify-center items-center bg-gray-100 rounded-lg"
                                        >
                                        <img :src="selectedData.foto_image" alt="Foto" />
                                    </div>

                                    <button
                                        type="button"
                                        @click="removeFoto(selectedData.id)"
                                        class="absolute text-red-600 dark:text-red-500 hover:text-red-500 dark:hover:text-red-400 bottom-1 left-1"
                                        >
                                        <IconTrash class="w-5 h-5" />
                                        <span class="sr-only">Hapus foto</span>
                                    </button>
                                </div>
                            </div>
                            <div v-else class="flex items-center justify-center w-full ">
                                <PhotoUploader
                                    class="w-full"
                                    id="edit-foto"
                                    @input="editFoto($event)"
                                    :isDestroyed="isDestroyed"
                                    />
                            </div>
                        </div>
                        <div class="relative">
                            <span
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Sejarah</b>
                            </span>
                            <textarea
                                required
                                v-model="selectedData.sejarah"
                                placeholder="Masukkan sejarah"
                                name="sejarah"
                                id="sejarah"
                                cols="30"
                                rows="10"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 datepicker-input"
                                >
                            </textarea>
                        </div>
                        <div class="relative">
                            <span
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Kondisi</b>
                            </span>
                            <textarea
                                required
                                v-model="selectedData.kondisi"
                                placeholder="Masukkan kondisi"
                                name="kondisi"
                                id="kondisi"
                                cols="30"
                                rows="10"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 datepicker-input"
                                >
                            </textarea>
                        </div>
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
                        <div class="relative">
                            <span
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Alamat</b>
                            </span>
                            <textarea
                                required
                                v-model="selectedData.alamat"
                                placeholder="Masukkan alamat"
                                name="alamat"
                                id="alamat"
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
                                for="kapasitas"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Kapasitas</b>
                            </label>
                            <input
                                type="number"
                                name="kapasitas"
                                id="kapasitas"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.kapasitas"
                                placeholder="Masukkan kapasitas"
                                required=""
                                />
                        </div>
                        <div>
                            <label
                                for="email"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Email</b>
                            </label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.email"
                                placeholder="Masukkan email"
                                required=""
                                />
                        </div>
                        <div>
                            <label
                                for="width"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Nomor HP</b>
                            </label>
                            <input
                                type="number"
                                name="nomor_hp"
                                id="nomor-hp"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.nomor_hp"
                                placeholder="Masukkan nomor HP"
                                required=""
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
                        {{selectedData.nama}}
                    </h4>
                    <h5 class="mb-5 text-xl font-bold text-gray-900 dark:text-white">
                        {{selectedData.email}}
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
                        <img :src="selectedData.foto_image" alt="Foto" />
                    </div>
                </div>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Sejarah</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{selectedData.sejarah}}
                    </dd>
                </dl>
                <dl class="sm:mb-5">
                    <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Kondisi</dt>
                    <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                        {{selectedData.kondisi}}
                    </dd>
                </dl>
                <dl class="grid grid-cols-2 gap-4 mb-4">
                    <div
                        class="p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600"
                        >
                        <dt
                            class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                            >
                            Kapasitas
                        </dt>
                        <dd class="text-gray-500 dark:text-gray-400">
                            {{selectedData.kapasitas}}
                        </dd>
                    </div>
                    <div
                        class="p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600"
                        >
                        <dt
                            class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                            >
                            Email
                        </dt>
                        <dd class="text-gray-500 dark:text-gray-400">
                            {{selectedData.email}}
                        </dd>
                    </div>
                    <div
                        class="p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600"
                        >
                        <dt
                            class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                            >
                            Nomor HP
                        </dt>
                        <dd class="text-gray-500 dark:text-gray-400">
                            {{selectedData.nomor_hp}}
                        </dd>
                    </div>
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
                        <span>{{selectedData.lokasi}}</span>
                    </dd>
                </div>
                <div
                    class="col-span-2 mb-5 p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 sm:col-span-1 dark:border-gray-600"
                    >
                    <dt
                        class="mb-2 font-semibold leading-none text-gray-900 dark:text-white"
                        >
                        Alamat
                    </dt>
                    <dd class="flex items-center text-gray-500 dark:text-gray-400">
                        <IconMapPinFilled class="w-4 h-4 mr-5 ml-2" />
                        <span>{{selectedData.alamat}}</span>
                    </dd>
                </div>
                <div class="flex bottom-0 left-0 justify-center pb-4 space-x-4 w-full">
                    <button
                        v-if="$page.props.user.permissions.includes('venue.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                        type="button"
                        class="text-white w-full inline-flex items-center justify-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                        @click="previewToUpdateDrawer(selectedData)"
                        >
                        <IconEdit class="w-4 h-4 mr-2 -ml-1" />
                        Edit
                    </button>
                    <button
                        v-if="$page.props.user.permissions.includes('venue.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                        type="button"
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
    IconChevronDown,
    IconEdit,
    IconEyeFilled,
    IconTrash,
    IconX,
    IconMapPinFilled,
} from '@tabler/icons-vue';
import PhotoUploader from './PhotoUploader.vue';
import Pagination from './Pagination.vue';

const props = defineProps({
    data: {
        type: Array,
        required: true
    }
})

onMounted(() => {
    initFlowbite()
})

const title = computed(() => {
    return 'Venue'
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
const perPageItems = ref([5, 10, 25, 50 , 100])
const isPhotoRemoved = ref(false)
const editedPhoto = ref(null)
let editedData = useForm({
    nama: '',
    sejarah: '',
    kondisi: '',
    lokasi: '',
    alamat: '',
    kapasitas: '',
    email: '',
    nomor_hp: '',
    foto: '',
})

const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    if (search.value) {
        data = props.data.filter((item) => {
            return item.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }else{
         data = props.data
    }
    return data.slice(start, end)
})

const totalPages = computed(() => {
    if (search.value) {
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
    nama: '',
    sejarah: '',
    kondisi: '',
    lokasi: '',
    alamat: '',
    kapasitas: '',
    email: '',
    nomor_hp: '',
    foto: '',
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
    selectedData.value = Object.assign({}, field)
    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const closeDrawer = () => {
    isDestroyed.value = true
    isPhotoRemoved.value = false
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
    let foto = null

    !isPhotoRemoved.value ? foto = selectedData.value.foto : foto = editedPhoto.value

    editedData = {
        nama: selectedData.value.nama,
        sejarah: selectedData.value.sejarah,
        kondisi: selectedData.value.kondisi,
        lokasi: selectedData.value.lokasi,
        alamat: selectedData.value.alamat,
        kapasitas: selectedData.value.kapasitas,
        email: selectedData.value.email,
        nomor_hp: selectedData.value.nomor_hp,
        foto: foto,
        is_photo_removed: isPhotoRemoved.value
    }

    router.post(`/venue/${selectedData.value.id}`,
        {
            _method: 'PUT',
            data: editedData
        },
        {
            onSuccess: () => {
                console.log('Data berhasil diubah')
                closeDrawer()
            },
            onError: (e) => {
                console.log(e)
                console.log('Data gagal diubah')
            }
        }
    )
}

const deleteData = (id) => {
    router.delete(`/venue/${id}`, {
        onSuccess: () => {
            closeModal()
            if (drawer.value) {
                closeDrawer()
            }
            console.log('Data berhasil dihapus')
        },
        onError: (e) => {
            console.log(e)
            console.log('Data gagal dihapus')
        }
    })
}

function submitData(){
    router.post('/venue', form,
        {
            onSuccess: () => {
                console.log('Data berhasil ditambahkan')
                closeModal()
            },
            onError: (e) => {
                console.log(e)
                console.log('Data gagal ditambahkan')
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
    router.delete('/venue', {
        data: {
            ids: idCheckedArray.value
        },
        onSuccess: () => {
            closeModal()
            if (drawer.value) {
                closeDrawer()
            }
            console.log('Data berhasil dihapus')
        },
        onError: (e) => {
            console.log(e)
            console.log('Data gagal dihapus')
        }
    })
}

function deleteAllData(){
    router.delete('/trunc/venue', {
        onSuccess: () => {
            closeModal()
            if (drawer.value) {
                closeDrawer()
            }
            console.log('Data berhasil dihapus')
        },
        onError: () => {
            console.log('Data gagal dihapus')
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

</script>

<style scoped>
.overlayed{
    @apply absolute top-0 right-0 left-0 bottom-0 w-full block;
}

.disabled-link {
    pointer-events: none; /* Mencegah tautan diklik */
    color: #ccc; /* Ganti warna untuk menunjukkan non-interactivity */
    cursor: not-allowed; /* Ganti kursor saat hover */
}

</style>
