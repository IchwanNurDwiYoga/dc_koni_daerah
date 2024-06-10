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
                                <span class="text-gray-500">Semua pelatih: </span>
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
                                        placeholder="Cari pelatih"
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
                                v-if="$page.props.user.permissions.includes('coach.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                @click="createModal"
                                type="button"
                                id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                                >
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah pelatih
                            </button>
                            <download-excel
                                :data="data"
                                :fields="excelFields"
                                type="xlsx"
                                name="Data Pelatih.xlsx"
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
                                            <ul  class="space-y-2">
                                                <li v-for="cab in caborItems" class="flex items-center">
                                                    <input
                                                        @change="filterByCabor(cab.nama)"
                                                        :id="`checkbox-cabor-${cab.nama}`"
                                                        type="checkbox"
                                                        value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"
                                                        />
                                                    <label
                                                        for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100"
                                                        >
                                                        {{cab.nama}}
                                                    </label>
                                                </li>
                                                <a
                                                    v-if="caborItems.length > 2"
                                                    @click="showAllCabor"
                                                    href="#"
                                                    class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">
                                                    {{ isAllCaborShowed ? 'Sembunyikan' : 'Tampilkan semua' }}
                                                </a>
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
                                v-if="$page.props.user.permissions.includes('coach.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                                    <th scope="col" class="p-4">Nama Pelatih</th>
                                    <th scope="col" class="p-4">Cabang Olahraga</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="4" class="p-4 text-center">
                                        <span  class="text-gray-400 dark:text-gray-300">
                                            {{search ? 'Pelatih tidak ditemukan' : 'Tidak ada data pelatih'}}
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
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            <img :src="field.profil.foto_image" :alt="field.profil.nama"
                                                class="h-12 w-auto mr-3" />
                                            <div class="flex flex-col">
                                                <div class="text-base">{{field.profil.nama}}</div>
                                                <div class="flex flex-row text-[8pt] space-x-1">
                                                    <div v-if="field.is_aktif === 1" class="bg-primary-600 px-2 text-white rounded-md" >Aktif</div>
                                                    <div v-else class="bg-red-600 px-2 text-white rounded-md" >Nonaktif</div>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <span
                                            class="text-xs font-medium px-2 py-0.5 rounded"
                                            >
                                                {{field.cabor.nama}}
                                        </span>
                                    </td>
                                    <td
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                        >
                                        <div class="flex items-center space-x-4">
                                            <div 
                                                v-if="$page.props.user.permissions.includes('coach.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                class="">

                                                <div @click="statusUpdate(field)" v-if="field.is_aktif === 1" class="tooltip" id="div-activation"><IconPower id="icon-activation" class="h-8 w-8 text-red-600 bg-red-50 rounded-full" /><span class="tooltiptext">Nonaktifkan</span></div>
                                                <div @click="statusUpdate(field)" v-else class="tooltip" id="div-activation"><IconPower id="icon-activation" class="h-8 w-8 text-primary-600 bg-primary-50 rounded-full" /><span class="tooltiptext">Aktifkan</span></div>
                                            </div>
                                            <button
                                                v-if="$page.props.user.permissions.includes('coach.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                                                v-if="$page.props.user.permissions.includes('coach.showDetail') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="pelatihDetail(field)"
                                                id="btn-drawer-preview"
                                                type="button"
                                                aria-controls="drawer-read-product-advanced"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                                >
                                                <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                Preview
                                            </button>
                                            <button
                                                v-if="$page.props.user.permissions.includes('coach.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                            <h3 class="flex flex-col text-lg font-semibold text-gray-900 dark:text-white">
                                Tambah Pelatih
                                <div class="flex flex-row">
                                    <small class="text-red-800 pr-2">*</small>
                                    <small class="text-[12px] font-normal text-gray-500">Wajib Diisi</small>
                                </div>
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
                                    >Nama Pelatih<sup class="text-red-900">*</sup>
                                    </label
                                >
                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nama pelatih"
                                    v-model="form.nama"
                                    required=""
                                    />
                            </div>
                            <div>
                                <label
                                    for="cabor"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Cabang Olahraga<sup class="text-red-900">*</sup>
                                </label>
                                <select
                                    v-model="form.cabor_id"
                                    id="cabor"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required
                                    >
                                    <option value="" disabled>Pilih cabang olahraga</option>
                                    <option
                                        v-for="item in cabor"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.nama}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="nik"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Nomor Induk Keluarga<sup class="text-red-900">*</sup>
                                </label>
                                <input
                                    v-model="form.nik"
                                    type="number"
                                    name="nik"
                                    id="nik"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan NIK"
                                    />
                            </div>
                            <div>
                                <label
                                    for="nomor-kartu-keluarga"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Nomor Kartu Keluarga
                                </label>
                                <input
                                    v-model="form.nomor_kartu_keluarga"
                                    type="number"
                                    name="nomor_kartu_keluarga"
                                    id="nomor-kartu-keluarga"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan Nomor Kartu Keluarga"
                                    />
                            </div>
                            <div>
                                <label
                                    for="tempat-lahir"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Tempat Lahir
                                </label>
                                <input
                                    v-model="form.tempat_lahir"
                                    type="text"
                                    name="tempat_lahir"
                                    id="tempat-lahir"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan tempat lahir"
                                    />
                            </div>
                            <div>
                                <label
                                    for="tanggal-lahir"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Tanggal Lahir
                                </label>
                                <input
                                    v-model="form.tanggal_lahir"
                                    type="date"
                                    name="tanggal_lahir"
                                    id="tanggal-lahir"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Pilih tanggal lahir"
                                    />
                            </div>
                            <div>
                                <label
                                    for="jenis-kelamin"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Jenis Kelamin
                                </label>
                                <select
                                    v-model="form.jenis_kelamin"
                                    id="jenis-kelamin"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih jenis kelamin</option>
                                    <option
                                        v-for="item in jenisKelamin"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.nama}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="status"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Status
                                </label>
                                <select
                                    v-model="form.status"
                                    id="status"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih status</option>
                                    <option
                                        v-for="item in status"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.nama}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="agama"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Agama
                                </label>
                                <select
                                    v-model="form.agama"
                                    id="agama"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih agama</option>
                                    <option
                                        v-for="item in agama"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.nama}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="pekerjaan"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pekerjaan
                                </label>
                                <select
                                    v-model="form.pekerjaan"
                                    id="pekerjaan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih pekerjaan</option>
                                    <option
                                        v-for="item in pekerjaan"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.nama}}
                                    </option>
                                </select>
                                <!-- <input
                                    v-model="form.pekerjaan"
                                    type="text"
                                    name="pekerjaan"
                                    id="pekerjaan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan pekerjaan"
                                    required=""
                                    /> -->
                            </div>
                            <div>
                                <label
                                    for="tinggi"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Tinggi
                                </label>
                                <input
                                    v-model="form.tinggi"
                                    type="number"
                                    name="tinggi"
                                    id="tinggi"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan tinggi"
                                    />
                            </div>
                            <div>
                                <label
                                    for="berat"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Berat
                                </label>
                                <input
                                    v-model="form.berat"
                                    type="number"
                                    name="berat"
                                    id="berat"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan berat"
                                    />
                            </div>
                            <!-- <div>
                                <label
                                    for="kondisi-kesehatan"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Kondisi Kesehatan
                                </label>
                                <input
                                    v-model="form.kondisi_kesehatan"
                                    type="text"
                                    name="kondisi_kesehatan"
                                    id="kondisi-kesehatan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan kondisi kesehatan"
                                    required=""
                                    />
                            </div> -->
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
                                    />
                            </div>
                            <div>
                                <label
                                    for="pendidikan-terakhir"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pendidikan Terakhir
                                </label>
                                <select
                                    v-model="form.pendidikan_terakhir"
                                    id="pendidikan-terakhir"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih pendidikan terakhir</option>
                                    <option
                                        v-for="item in ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3', 'Lainnya']"
                                        :key="item"
                                        :value="item"
                                        >
                                        {{item}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="golongan-darah"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Golongan Darah
                                </label>
                                <!-- <input
                                    v-model="form.golongan_darah"
                                    type="text"
                                    name="golongan_darah"
                                    id="golongan-darah"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan golongan darah"
                                    required=""
                                    /> -->
                                <select
                                    v-model="form.golongan_darah"
                                    id="golongan-darah"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih golongan darah</option>
                                    <option
                                        v-for="item in golonganDarah"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.id}}
                                    </option>
                                </select>
                            </div>
                            <!-- <div>
                            </div> -->
                            <div>
                                <label
                                    for="provinsi"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih provinsi
                                </label>
                                <select
                                    v-model="form.provinsi"
                                    id="provinsi"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    @change="getCity($event.target.value)"
                                    >
                                    <option value="" disabled>Pilih provinsi</option>
                                    <option
                                        v-for="item in provinsi"
                                        :key="item.id"
                                        :value="item.name"
                                        >
                                        {{item.name}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="kabupaten"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih kabupaten
                                </label>
                                <select
                                    v-model="form.kabupaten"
                                    id="kabupaten"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih kabupaten</option>
                                    <option
                                        v-for="item in kota"
                                        :key="item.id"
                                        :value="item.name"
                                        >
                                        {{item.name}}
                                    </option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label
                                    for="alamat"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Alamat Lengkap<sup class="text-red-900">*</sup>
                                </label>
                                <textarea
                                    required
                                    v-model="form.alamat"
                                    id="alamat"
                                    rows="4"
                                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan alamat lengkap"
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
                            <div @click="resetFotoSize"class="">
                                <PhotoUploader
                                    id="upload-foto"
                                    @input="upFoto($event)"
                                    :isDestroyed="isDestroyed"
                                    >
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span class="font-semibold">
                                            Klik untuk <i>upload</i> foto anda
                                        </span>
                                        atau '<i>drag and drop</i>'
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        SVG, PNG, JPG atau GIF (1024 Kb atau 1 MB)
                                    </p>
                                    <div
                                        v-if="fotoSize > 1000000"
                                        class="flex flex-row items-center justify-center pt-2">
                                        <IconAlertTriangle class="text-red-700 mr-2"/>
                                        <small class="text-red-700">File terlalu besar !</small>
                                    </div>
                                </PhotoUploader>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                Foto KTP
                            </span>
                            <div @click="resetKTPFotoSize" class="">
                            <PhotoUploader
                                    id="upload-foto-ktp"
                                    @input="upFotoKtp($event)"
                                    :isDestroyed="isDestroyed"
                                    >
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span class="font-semibold">
                                            Klik untuk <i>upload</i> foto KTP anda
                                        </span>
                                        atau '<i>drag and drop</i>'
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        SVG, PNG, JPG atau GIF (MAX. 800x400px)
                                    </p>
                                    <div
                                        v-if="fotoKTPSize > 1000000"
                                        class="flex flex-row items-center justify-center pt-2">
                                        <IconAlertTriangle class="text-red-700 mr-2"/>
                                        <small class="text-red-700">File terlalu besar !</small>
                                    </div>
                                </PhotoUploader>
                            </div>
                        </div>
                        <div
                            class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4"
                            >
                            <div v-if="form.nama !== '' && fotoSize <= 1000000 && fotoKTPSize <= 1000000" class="">
                                <button
                                type="submit"
                                class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                >
                                Simpan Data
                            </button>
                            </div>
                            <div v-else class="">
                                <button
                                type="submit"
                                class="w-full sm:w-auto justify-center text-white inline-flex bg-gray-500 hover:bg-gray-400 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 cursor-not-allowed"
                                disabled
                                >
                                Simpan Data
                            </button>
                            </div>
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
                                placeholder="Masukkan nama atlet"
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
                            <div @click="resetFotoSize" 
                                v-else 
                                class="flex items-center justify-center w-full ">
                                <PhotoUploader
                                    class="w-full"
                                    id="edit-foto"
                                    @input="editFoto($event)"
                                    :isDestroyed="isDestroyed"
                                    
                                >
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span class="font-semibold">
                                            Klik untuk <i>upload</i> foto anda
                                        </span>
                                        atau '<i>drag and drop</i>'
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        SVG, PNG, JPG atau GIF (1024 Kb atau 1 MB)
                                    </p>
                                    <div
                                        v-if="fotoSize > 1000000"
                                        class="flex flex-row items-center justify-center pt-2">
                                        <IconAlertTriangle class="text-red-700 mr-2"/>
                                        <small class="text-red-700">File terlalu besar !</small>
                                    </div>
                                </PhotoUploader>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Foto KTP</b>
                            </span>
                            <div v-if="!isPhotoKtpRemoved" class="grid grid-cols-3 gap-4 mb-4">
                                <div
                                    class="relative p-2 bg-gray-100 rounded-lg  justify-center align-items-center flex"
                                    >
                                    <div
                                        class="col col-span-2 p-2 w-auto bg-gray-100 rounded-lg flex items-center justify-center"
                                        >
                                        <img :src="selectedData.foto_ktp_image" alt="Foto KTP" />
                                    </div>
                                    <button
                                        type="button"
                                        @click="removeFotoKtp(selectedData.id)"
                                        class="absolute text-red-600 dark:text-red-500 hover:text-red-500 dark:hover:text-red-400 bottom-1 left-1"
                                        >
                                        <IconTrash class="w-5 h-5" />
                                        <span class="sr-only">Hapus foto KTP</span>
                                    </button>
                                </div>
                            </div>
                            <div v-else 
                                @click="resetKTPFotoSize"
                                class="flex items-center justify-center w-full">
                                <PhotoUploader
                                class="w-full"
                                id="edit-foto-ktp"
                                @input="editFotoKtp($event)"
                                :isDestroyed="isDestroyed"
                                >
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span class="font-semibold">
                                            Klik untuk <i>upload</i> foto KTP anda
                                        </span>
                                        atau '<i>drag and drop</i>'
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        SVG, PNG, JPG atau GIF (MAX. 800x400px)
                                    </p>
                                    <div
                                        v-if="fotoKTPSize > 1000000"
                                        class="flex flex-row items-center justify-center pt-2">
                                        <IconAlertTriangle class="text-red-700 mr-2"/>
                                        <small class="text-red-700">File terlalu besar !</small>
                                    </div>
                                </PhotoUploader>
                            </div>
                        </div>
                        <div>
                            <label
                                for="provinsi"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Provinsi</b>
                            </label>
                            <select
                                @change="getCity($event.target.value)"
                                v-model="selectedData.provinsi"
                                id="provinsi"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih provinsi</option>
                                <option
                                    v-for="item in provinsi"
                                    :key="item.id"
                                    :value="item.name"
                                    >
                                    {{item.name}}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label
                                for="kabupaten"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Kabupaten</b>
                            </label>
                            <select
                                v-model="selectedData.kabupaten"
                                id="kabupaten"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih kabupaten</option>
                                <option
                                    v-for="item in kota"
                                    :key="item.id"
                                    :value="item.name"
                                    >
                                    {{item.name}}
                                </option>
                            </select>
                        </div>
                        <div class="relative">
                            <span
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Alamat Lengkap</b>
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
                                for="cabor"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Cabang Olahraga</b>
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
                                for="jenis-kelamin"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Jenis Kelamin</b>
                            </label>
                            <select
                                v-model="selectedData.jenis_kelamin"
                                id="jenis-kelamin"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih jenis kelamin</option>
                                <option
                                    v-for="item in jenisKelamin"
                                    :key="item.id"
                                    :value="item.id"
                                    >
                                    {{ item.nama }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label
                                for="nik"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>NIK</b>
                            </label>
                            <input
                                type="number"
                                name="nik"
                                id="nik"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.nik"
                                placeholder="Masukkan NIK"
                                required=""
                                />
                        </div>
                        <div>
                            <label
                                for="nomor-kartu-keluarga"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Nomor Kartu Keluarga</b>
                            </label>
                            <input
                                type="number"
                                name="nomor_kartu_keluarga"
                                id="nomor-kartu-keluarga"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.no_kk"
                                placeholder="Masukkan Nomor Kartu Keluarga"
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
                                id="email"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.email"
                                placeholder="Masukkan email"
                                />
                        </div>
                        <div>
                            <label
                                for="nomor-hp"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Nomor HP</b>
                            </label>
                            <input
                                type="number"
                                id="nomor-hp"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.nomor_hp"
                                placeholder="Masukkan nomor HP"
                                />
                        </div>
                        <div>
                            <label
                                for="Tempat Lahir"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Tempat Lahir</b>
                            </label>
                            <input
                                type="text"
                                id="tempat-lahir"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.tempat_lahir"
                                placeholder="Masukkan tempat lahir"
                                />
                        </div>
                        <div>
                            <label
                                for="tanggal-lahir"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Tanggal Lahir</b>
                            </label>
                            <input
                                type="date"
                                id="tanggal-lahir"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.tanggal_lahir"
                                placeholder="Masukkan tanggal lahir"
                                />
                        </div>
                        <div>
                            <label
                                for="status"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Status</b>
                            </label>
                            <select
                                v-model="selectedData.status"
                                id="status"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih status</option>
                                <option
                                    v-for="item in status"
                                    :key="item.id"
                                    :value="item.id"
                                    >
                                    {{item.nama}}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label
                                for="agama"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Agama</b>
                            </label>
                            <select
                                v-model="selectedData.agama"
                                id="agama"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih agama</option>
                                <option
                                    v-for="item in agama"
                                    :key="item.id"
                                    :value="item.id"
                                    >
                                    {{item.nama}}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label
                                for="pekerjaan"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Pekerjaan</b>
                            </label>
                            <select
                                v-model="selectedData.pekerjaan"
                                id="pekerjaan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5
                                dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih pekerjaan</option>
                                <option
                                    v-for="item in pekerjaan"
                                    :key="item.id"
                                    :value="item.id"
                                    >
                                    {{item.nama}}
                                </option>
                            </select>
                            <!-- <input
                                type="text"
                                id="pekerjaan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.pekerjaan"
                                placeholder="Masukkan pekerjaan"
                                required=""
                                /> -->
                        </div>
                        <div>
                            <label
                                for="tinggi"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Tinggi</b>
                            </label>
                            <input
                                type="number"
                                id="tinggi"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.tinggi"
                                placeholder="Masukkan tinggi"
                                />
                        </div>
                        <div>
                            <label
                                for="berat"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Berat</b>
                            </label>
                            <input
                                type="number"
                                id="berat"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.berat"
                                placeholder="Masukkan berat"
                                />
                        </div>
                        <!-- <div>
                            <label
                                for="kondisi-kesehatan"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Kondisi Kesehatan</b>
                            </label>
                            <input
                                type="text"
                                id="kondisi-kesehatan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.kondisi_kesehatan"
                                placeholder="Masukkan kondisi kesehatan"
                                required=""
                                />
                        </div> -->
                        <div>
                            <label
                                for="pendidikan-terakhir"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Pendidikan Terakhir</b>
                            </label>
                            <select
                                v-model="selectedData.pendidikan_terakhir"
                                id="pendidikan-terakhir"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500
                                focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                                dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih pendidikan terakhir</option>
                                <option
                                    v-for="item in ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3', 'Lainnya']"
                                    :key="item"
                                    :value="item"
                                    >
                                    {{item}}
                                </option>

                            </select>
                        </div>
                        <div>
                            <label
                                for="golongan-darah"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                >
                                <b>Golongan Darah</b>
                            </label>
                            <select
                                v-model="selectedData.golongan_darah"
                                id="golongan-darah"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500
                                focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                                dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                >
                                <option value="" disabled>Pilih golongan darah</option>
                                <option
                                    v-for="item in golonganDarah"
                                    :key="item.id"
                                    :value="item.id"
                                    >
                                    {{item.id}}
                                </option>

                            </select>
                            <!-- <input
                                type="text"
                                id="golongan-darah"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.golongan_darah"
                                placeholder="Masukkan golongan darah"
                                required=""
                                /> -->
                        </div>

                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-6 sm:w-1/2">
                    <div v-if="selectedData.nama !== '' && fotoSize <= 1000000 && fotoKTPSize <= 1000000" class="">
                        <button
                            type="submit"
                            class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                            @click="editData(selectedData)"
                            >
                            Update data
                        </button>
                    </div>
                    <div v-else class="">
                        <button
                            type="submit"
                            class="text-white bg-gray-500 hover:bg-gray-400 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 cursor-not-allowed"
                            disabled
                            >
                            Update data
                        </button>
                    </div>
                    
                    <button
                        v-if="$page.props.user.permissions.includes('coach.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                        type="button"
                        class="text-red-600 inline-flex justify-center items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900"
                        @click="deleteModal(selectedData)"
                        >
                        <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                        Delete
                    </button>
                </div>
            </form>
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
                                @click="deleteData(selectedData.pelatih_id)"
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
    IconAlertTriangle,
    IconPower
} from '@tabler/icons-vue';
import PhotoUploader from './PhotoUploader.vue';
import Pagination from './Pagination.vue';
import axios from 'axios';

const props = defineProps({
    data: {
        type: Array,
        required: true
    },
    cabor: {
        type: Object,
        required: true
    },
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

const title = computed(() => {
    return 'Pelatih'
})

const selectedData = ref({})
const selectedDiklatData = ref([])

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
const editedPhotoFile = ref(null)
const editedPhotoKtp = ref(null)
const editedPhotoKtpFile = ref(null)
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
const isAllCaborShowed = ref(false)
const selectedCaborData = ref({})
const jenisKelamin = ref([
    { id: 'L', nama: 'Laki-laki' },
    { id: 'P', nama: 'Perempuan' },
]);
const status = ref([
    { id: 'Belum Menikah', nama: 'Belum Menikah' },
    { id: 'Menikah', nama: 'Menikah' },
])
const agama = ref([
    { id: 'Islam', nama: 'Islam' },
    { id: 'Kristen', nama: 'Kristen' },
    { id: 'Katolik', nama: 'Katolik' },
    { id: 'Hindu', nama: 'Hindu' },
    { id: 'Budha', nama: 'Budha' },
    { id: 'Konghucu', nama: 'Konghucu' },
    { id: 'Lainnya', nama: 'Lainnya' },
])
const pekerjaan = ref([
    { id: 'Pelajar/Mahasiswa', nama: 'Pelajar/Mahasiswa' },
    { id: 'PNS', nama: 'PNS' },
    { id: 'TNI/Polri', nama: 'TNI/Polri' },
    { id: 'Pegawai Swasta', nama: 'Pegawai Swasta' },
    { id: 'Pegawai BUMN', nama: 'Pegawai BUMN' },
    { id: 'Wiraswasta', nama: 'Wiraswasta' },
    { id: 'Lainnya', nama: 'Lainnya' },
])
const golonganDarah = ref([
    { id: 'A+', nama: 'A+' },
    { id: 'A-', nama: 'A-' },
    { id: 'B+', nama: 'B+' },
    { id: 'B-', nama: 'B-' },
    { id: 'AB+', nama: 'AB+' },
    { id: 'AB+', nama: 'AB+' },
    { id: 'O+', nama: 'O+' },
    { id: 'O-', nama: 'O-' },
])
const provinsi = ref([])
const kota = ref([])

const excelFields = ref({
    "Nama Pelatih": "profil.nama",
    "NIK": "profil.nik",
    "Nomor Kartu Keluarga": "profil.no_kk",
    "Email": "profil.email",
    "Nomor HP": "profil.nomor_hp",
    "Alamat": "profil.alamat",
    "Tempat Lahir": "profil.tempat_lahir",
    "Tanggal Lahir": "profil.tanggal_lahir",
    "Jenis Kelamin": "profil.jenis_kelamin",
    "Status": "profil.status",
    "Agama": "profil.agama",
    "Pekerjaan": "profil.pekerjaan",
    "Golongan Darah": "profil.golongan_darah",
    "Tinggi": "profil.tinggi",
    "Berat": "profil.berat",
    "Kabupaten": "profil.kabupaten",
    "Provinsi": "profil.provinsi",
    "Kondisi Kesehatan": "kondisi_kesehatan",
    "Pendidikan Terakhir": "profil.pendidikan_terakhir",
    "Cabang Olahraga": "cabor.nama",
})


const caborItems = computed(() => {
    const items = props.cabor
    return isAllCaborShowed.value ?  items :  items.slice(0, 3)
})

const filterByCabor = (namaCabor) => {
    if(!caborArray.value.includes(namaCabor)){
        caborArray.value.push(namaCabor)
    }else{
        const index = caborArray.value.indexOf(namaCabor)
        if (index > -1) {
            caborArray.value.splice(index, 1)
        }
    }
}

const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []
    if (search.value && caborArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return item.profil.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }else if(caborArray.value.length > 0 && !search.value){
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama)
        })
        totalFilteredData.value = data.length
    }else if(caborArray.value.length > 0 && search.value){
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama) && item.profil.nama.toLowerCase().includes(search.value.toLowerCase())
        })
        totalFilteredData.value = data.length
    }else{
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
    nik: '',
    nomor_kartu_keluarga: '',
    email: '',
    nomor_hp: '',
    alamat: '',
    tempat_lahir: '',
    tanggal_lahir: '',
    jenis_kelamin: '',
    status: '',
    agama: '',
    pekerjaan: '',
    golongan_darah: '',
    tinggi: '',
    tinggi: '',
    kabupaten: '',
    provinsi: '',
    kondisi_kesehatan: '',
    pendidikan_terakhir: '',
    foto: '',
    foto_ktp: '',
    fotoFile: '',
    foto_ktpFile: '',
    cabor_id: '',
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

const deleteModal = (field) =>{
    selectedData.value = Object.assign({}, field)
    field.pelatih_id ?
        selectedData.value.pelatih_id = field.pelatih_id : selectedData.value.pelatih_id = field.id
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
}

const previewDrawer = (field) => {
    selectedData.value = Object.assign({}, field.profil)
    selectedCaborData.value = Object.assign({}, field.cabor)
    selectedDiklatData.value = Object.assign([], field.diklat)
    selectedData.value.pelatih_id = field.id
    selectedData.value.cabor_id = field.cabor.id
    const targetEl = document.querySelector('#drawer-read-product-advanced')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const pelatihDetail = (field) => {
    router.get('coach/detail/'+field.id)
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
    getCity(field.profil.provinsi)
    selectedData.value = Object.assign({}, field.profil)
    selectedData.value.cabor_id = field.cabor.id
    selectedData.value.pelatih_id = field.id
    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const closeDrawer = () => {
    isDestroyed.value = true
    isPhotoRemoved.value = false
    isPhotoKtpRemoved.value = false
    fotoSize.value = 0  
    fotoKTPSize.value = 0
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
    editedPhotoKtp.value = ''
    editedPhotoKtpFile.value = ''
}

const upFoto = (event) => {
    form.foto = event.value
    form.fotoFile = event.value[0]
    fotoSize.value = event.value[0].size
}

const upFotoKtp = (event) => {
    form.foto_ktp = event.value
    form.foto_ktpFile = event.value[0]
    fotoKTPSize.value = event.value[0].size
}

const editFoto = (event) => {
    editedPhoto.value = event.value
    editedPhotoFile.value = event.value[0]
    fotoSize.value = event.value[0].size
}

const editFotoKtp = (event) => {
    editedPhotoKtp.value = event.value
    editedPhotoKtpFile.value = event.value[0]
    fotoKTPSize.value = event.value[0].size
}

const editData = () => {
    let foto = null
    let fotoFile = null
    let foto_ktp = null
    let foto_ktpFile = null

    !isPhotoRemoved.value ? foto = selectedData.value.foto : foto = editedPhoto.value
    !isPhotoRemoved.value ? foto = selectedData.value.foto : fotoFile = editedPhotoFile.value
    !isPhotoKtpRemoved.value ? foto_ktp = selectedData.value.foto_ktp : foto_ktp = editedPhotoKtp.value
    !isPhotoKtpRemoved.value ? foto_ktp = selectedData.value.foto_ktp : foto_ktpFile = editedPhotoKtpFile.value

    editedData = {
        fotoFile: fotoFile,
        foto_ktpFile: foto_ktpFile,
        nama: selectedData.value.nama,
        nik: selectedData.value.nik,
        no_kk: selectedData.value.no_kk,
        email: selectedData.value.email,
        nomor_hp: selectedData.value.nomor_hp,
        alamat: selectedData.value.alamat,
        tempat_lahir: selectedData.value.tempat_lahir,
        tanggal_lahir: selectedData.value.tanggal_lahir,
        jenis_kelamin: selectedData.value.jenis_kelamin,
        status: selectedData.value.status,
        agama: selectedData.value.agama,
        pekerjaan: selectedData.value.pekerjaan,
        golongan_darah: selectedData.value.golongan_darah,
        tinggi: selectedData.value.tinggi,
        berat: selectedData.value.berat,
        kabupaten: selectedData.value.kabupaten,
        provinsi: selectedData.value.provinsi,
        kondisi_kesehatan: selectedData.value.kondisi_kesehatan,
        pendidikan_terakhir: selectedData.value.pendidikan_terakhir,
        foto: foto,
        foto_ktp: foto_ktp,
        cabor_id: selectedData.value.cabor_id,
        is_photo_removed: isPhotoRemoved.value,
        is_photo_ktp_removed: isPhotoKtpRemoved.value,
    }


    router.post(`/coach/${selectedData.value.pelatih_id}`,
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
    router.delete(`/coach/${id}`, {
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
    router.post('/coach', form,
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
    router.delete('/coach', {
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
    router.delete('/trunc/coach', {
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

const showAllCabor = () => {
    isAllCaborShowed.value = !isAllCaborShowed.value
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
    page_location:''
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

        router.post(`/coach/update-status/${item.id}`,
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

        router.post(`/coach/update-status/${item.id}`,
            {
                _method: 'PUT',
                data:statusEdited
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

.tooltip {
            position: relative;
            display: inline-block;
        }

        /* Teks tooltip */
        .tooltip .tooltiptext {
            visibility: hidden;
            width: 120px;
            background-color: #555;
            color: #fff;
            text-align: center;
            padding: 5px 0;
            border-radius: 6px;
            /* Posisikan teks tooltip - lihat contoh di bawah! */
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            margin-left: -60px; /* Untuk mengatur posisi di tengah */
            /* Animasi muncul (fade in) tooltip */
            opacity: 0;
            transition: opacity 0.3s;
        }

        /* Panah tooltip */
        .tooltip .tooltiptext::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: #555 transparent transparent transparent;
        }

        /* Tampilkan teks tooltip saat mengarahkan mouse ke container tooltip */
        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }

</style>
