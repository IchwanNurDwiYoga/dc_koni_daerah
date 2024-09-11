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
                                <span class="text-gray-500">Semua Data Monev Fisik Atlet: </span>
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
                                    <input type="text" id="simple-search" placeholder="Cari atlet" v-model="search"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                                </div>
                            </form>
                        </div>
                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <button @click="createModal"
                                v-if="$page.props.user.permissions.includes('monevFisikAtlet.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah data Monev
                            </button>
                            <download-excel :data="data" :fields="excelFields" type="xlsx"
                                name="Erkap Data Monev Fisik Atlet.xlsx"
                                class="flex items-center justify-center text-white bg-green-700 pointer-type hover:bg-green-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800 cursor-pointer">
                                Export Excel
                            </download-excel>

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
                                            <span>Cabang Olahraga</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0"
                                                data-accordion-icon="" />
                                        </button>
                                    </h2>
                                    <div id="category-body" class="hidden" aria-labelledby="category-heading">
                                        <div
                                            class="py-2 font-light border-b border-gray-200 dark:border-gray-600 h-40 overflow-y-auto">
                                            <ul class="space-y-2">
                                                <li v-for="cab in cabor" class="flex items-center">
                                                    <input @change="filterByCabor(cab.nama)"
                                                        :id="`checkbox-cabor-${cab.nama}`" type="checkbox" value=""
                                                        class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500" />
                                                    <label for="apple"
                                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{ cab.nama }}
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
                            <div v-if="$page.props.user.permissions.includes('athlete.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                class="flex items-center space-x-3 w-full md:w-auto">
                                <!-- <button :disabled="filteredData.length == 0" id="actionsDropdownButton"
                                    data-dropdown-toggle="actionsDropdown"
                                    class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                                    type="button" :class="{
                                        'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
                                        'disabled-link': filteredData.length == 0
                                    }">
                                    Aksi
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button> -->
                                <!-- <div id="actionsDropdown"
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
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="p-4">Nama Atlet</th>
                                    <th scope="col" class="p-4">Tinggi Badan</th>
                                    <th scope="col" class="p-4">Berat Badan</th>
                                    <th scope="col" class="p-4 text-center">Usia</th>
                                    <th scope="col" class="p-4">HRmax</th>
                                    <th scope="col" class="p-4">VO<sub>2</sub>max Baseline</th>
                                    <th scope="col" class="p-4">Topline VO<sub>2</sub>max</th>
                                    <th scope="col" class="p-4">Max Load</th>
                                    <th scope="col" class="p-4">Max Duration/Session</th>
                                    <th scope="col" class="p-4">Keetrangan</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="10" class="p-4 text-center">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{ search ? 'Atlet tidak ditemukan' : 'Tidak ada data monev atlet' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-for="field in filteredData" :key="field.id"
                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            <div class="flex flex-col">
                                                <div class="text-base">{{ field.profil.nama }}</div>
                                                <div class="flex flex-row text-[8pt] space-x-1">
                                                    <div class="">Cabor</div>
                                                    <div class="">:</div>
                                                    <div class="">{{ field.cabor.nama }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{ field.tinggi }}cm
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{ field.berat }}kg
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{ field.usia }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{ field.hrmax }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{ field.vo2max_baseline }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{ field.top_line_vo2max }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{ field.max_load }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded">
                                            {{ field.max_duration_per_sesion }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col items-center">
                                            <div class="">
                                                <span class="text-xs text-center font-medium px-2 py-0.5 rounded">
                                                    Updated By
                                                </span>
                                            </div>
                                            <div class="">
                                                <span class="text-xs text-center font-medium px-2 py-0.5 rounded">
                                                    {{ field.updated_by }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center space-x-4">
                                            <button
                                                v-if="$page.props.user.permissions.includes('athlete.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="updateModal(field)" id="btn-drawer-update" type="button"
                                                aria-controls="drawer-update-product"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                Edit
                                            </button>
                                            <button
                                                v-if="$page.props.user.permissions.includes('monevFisikAtlet.delete') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                                {{ search || caborArray.length ? totalFilteredData : data.length }}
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
                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                <div class="relative w-full max-w-3xl h-full md:h-full">
                    <!-- Modal content -->
                    <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                        <!-- Modal header -->
                        <div
                            class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                <div class="flex flex-col">
                                    Tambah Data Monev Fisik Atlet
                                    <div class="flex flex-row">
                                        <small class="text-red-800 pr-2">*</small>
                                        <small class="text-[12px] font-normal text-gray-500">Wajib Diisi</small>
                                    </div>
                                    <div class="flex flex-row">
                                        <small class="text-red-800 pr-2">!</small>
                                        <small class="text-[12px] font-normal text-gray-500">Jika ada data atlet yang
                                            <b>belum lengkap</b>, mohon dilengkapi pada halaman <b>detail
                                                atlet</b>.</small>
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
                                    <div class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Atlet
                                    </div>
                                    <div class="flex flex-col">
                                        <div class="">
                                            Nama : {{ atletDetail?.profil?.nama }}
                                        </div>
                                        <div class="">
                                            Tinggi : {{ atletDetail?.profil?.tinggi }} cm
                                        </div>
                                        <div class="">
                                            Berat Badan : {{ atletDetail?.profil?.berat }} kg
                                        </div>
                                        <div class="">
                                            Tahun Lahir : {{ atletDetail?.profil?.tanggal_lahir }}
                                        </div>
                                        <div class="">
                                            Usia : {{ atletDetail?.profil?.usia }}
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label for="cabor"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Cabang Olahraga<sup class="text-red-900">*</sup>
                                    </label>
                                    <select @change="getAtlet($event.target.value)" v-model="form.cabor_id" id="cabor"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        required>
                                        <option value="" disabled>Pilih cabang olahraga</option>
                                        <option v-for="item in cabor" :key="item.id" :value="item.id">
                                            {{ item.nama }}
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label for="cabor"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Atlet<sup class="text-red-900">*</sup>
                                    </label>
                                    <select :disabled="form.cabor_id === null"
                                        @change="changeAtlet($event.target.value)" v-model="form.nama" id="cabor"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        required>
                                        <option value="" disabled>Pilih Atlet</option>
                                        <option v-for="item in atletByCabor" :key="item.id" :value="item.profil.nama">
                                            {{ item.profil.nama }}
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label for="hrmax"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        HR max<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="hrmax" id="hrmax"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan HRmax" v-model="form.hrmax" disabled />
                                </div>
                                <div>
                                    <label for="vo2max_baseline"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        VO<sub>2</sub> Max Baseline<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="vo2max_baseline" id="vo2max_baseline"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan VO2 Max Baseline" v-model="form.vo2max_baseline" step="0.01"
                                        required />
                                </div>
                                <div>
                                    <label for="tl_vo2max"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Topline VO<sub>2</sub> max<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="tl_vo2max" id="tl_vo2max"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Topline VO2 Max" v-model="form.tl_vo2max" required step="0.01" />
                                </div>
                                <div>
                                    <label for="max_load"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Max Load<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="max_load" id="max_load"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Maxload" v-model="form.max_load" required step="0.01" />
                                </div>
                                <div>
                                    <label for="max_duration"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Max Duration/Session<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="max_duration" id="max_duration"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Max Duration/Session" v-model="form.max_duration"
                                        required step="0.01" />
                                </div>
                            </div>
                            <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">

                                <div class="">
                                    <button type="submit"
                                        class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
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

            <!-- End block -->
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
                                    Tambah Data Monev Fisik Atlet
                                    <div class="flex flex-row">
                                        <small class="text-red-800 pr-2">*</small>
                                        <small class="text-[12px] font-normal text-gray-500">Wajib Diisi</small>
                                    </div>
                                    <div class="flex flex-row">
                                        <small class="text-red-800 pr-2">!</small>
                                        <small class="text-[12px] font-normal text-gray-500">Jika ada data atlet yang
                                            <b>belum lengkap</b>, mohon dilengkapi pada halaman <b>detail
                                                atlet</b>.</small>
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
                                    <div class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Atlet
                                    </div>
                                    <div class="flex flex-col">
                                        <div class="">
                                            Nama : {{ selectedData?.profil?.nama }}
                                        </div>
                                        <div class="">
                                            Tinggi : {{ selectedData?.profil?.tinggi }} cm
                                        </div>
                                        <div class="">
                                            Berat Badan : {{ selectedData?.profil?.berat }} kg
                                        </div>
                                        <div class="">
                                            Tahun Lahir : {{ selectedData?.profil?.tanggal_lahir }}
                                        </div>
                                        <div class="">
                                            Usia : {{ selectedData?.profil?.usia }}
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label for="cabor"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Pilih Cabang Olahraga<sup class="text-red-900">*</sup>
                                    </label>
                                    <select @change="getAtlet($event.target.value)" v-model="selectedData.cabor_id"
                                        id="cabor"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        disabled>
                                        <option value="" disabled>Pilih cabang olahraga</option>
                                        <option v-for="item in cabor" :key="item.id" :value="item.id">
                                            {{ item.nama }}
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label for="hrmax"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        HR max<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="hrmax" id="hrmax"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan HRmax" v-model="selectedData.hrmax" disabled />
                                </div>
                                <div>
                                    <label for="vo2max_baseline"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        VO<sub>2</sub> Max Baseline<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="vo2max_baseline" id="vo2max_baseline"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan VO2 Max Baseline" v-model="selectedData.vo2max_baseline"
                                        step="0.01" required />
                                </div>
                                <div>
                                    <label for="tl_vo2max"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Topline VO<sub>2</sub> max<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="tl_vo2max" id="tl_vo2max"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Topline VO2 Max" v-model="selectedData.top_line_vo2max"
                                        step="0.01" required />
                                </div>
                                <div>
                                    <label for="max_load"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Max Load<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="max_load" id="max_load"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Maxload" v-model="selectedData.max_load" step="0.01" required />
                                </div>
                                <div>
                                    <label for="max_duration"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Max Duration/Session<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="max_duration" id="max_duration"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Max Duration/Session"
                                        v-model="selectedData.max_duration_per_sesion" step="0.01" required />
                                </div>
                            </div>
                            <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">

                                <div class="">
                                    <button type="submit"
                                        class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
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

            <!-- Delete Modal -->
            <div id="delete-modal" tabindex="-1" aria-hidden="true"
                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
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
                                Apakah anda yakin menghapus data monev atlet {{ selectedData.atlet }}?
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
    IconAlertTriangle,
    IconPower
} from '@tabler/icons-vue';
import PhotoUploader from './PhotoUploader.vue';
import Pagination from './Pagination.vue';
import axios from 'axios'

const props = defineProps({
    'data': Array,
    'atlet': Array,
    'cabor': Array
})

const title = computed(() => {
    return 'Monev Fisik Atlet'
});

onMounted(() => {
    initFlowbite()
})

const atletByCabor = ref({});
const atletDetail = ref({});
const tahunLahir = ref({});

const getAtlet = (item) => {
    atletDetail.value = null
    form.hrmax = '',
        form.vo2max_baseline = '',
        form.tl_vo2max = '',
        form.max_load = '',
        form.max_duration = ''
    axios.get('/monev-fisik/getAtlet/' + item).then((response) => {
        atletByCabor.value = response.data
    }).catch((error) => {
        console.log(error);
    })
}

const changeAtlet = (nama) => {
    // axios.get('/monev-fisik/getAtletDetail/' + item).then((response) => {
    //     atletDetail.value = response.data
    // }).catch((error) => { console.log(error); });
    atletByCabor.value.forEach((item) => {
        if (item.profil.nama === nama) {
            atletDetail.value = item
        }
    })

    form.atlet_id = atletDetail.value?.id
    form.profil_id = atletDetail.value?.profil?.id
    form.nama = atletDetail.value?.profil?.nama
    form.tinggi = atletDetail.value?.profil?.tinggi
    form.berat = atletDetail.value?.profil?.berat
    form.usia = atletDetail.value?.profil?.usia_tahun
    form.tahun_lahir = atletDetail.value?.profil?.tanggal_lahir


    form.hrmax = 220 - atletDetail.value?.profil?.usia_tahun,
        form.vo2max_baseline = '',
        form.tl_vo2max = '',
        form.max_load = '',
        form.max_duration = ''

    const options = { year: 'numeric' }
    tahunLahir.value = new Date(atletDetail.value?.profil?.tanggal_lahir).toLocaleDateString('id-ID', options)
}

const form = reactive({
    nama: '',
    tinggi: '',
    berat: '',
    tahun_lahir: '',
    usia: '',
    cabor_id: '',
    hrmax: '',
    vo2max_baseline: '',
    tl_vo2max: '',
    max_load: '',
    max_duration: ''
});

const modal = ref(null)
const isDestroyed = ref(false)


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
};

const closeModal = () => {
    atletDetail.value = null
    atletByCabor.value = null
    modal.value.hide()
    isDestroyed.value = true
    if (Object.keys(form).length > 0) {
        Object.keys(form).forEach((key) => {
            form[key] = ''
        })
    }
}

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long' }
    return new Date(date).toLocaleDateString('id-ID', options)

}

function submitData() {
    router.post('/monev-fisik', form,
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

const currentPage = ref(1)
const perPage = ref(5)
const search = ref('')
const totalFilteredData = ref(0)
const perPageItems = ref([5, 10, 25, 50, 100])
const selectedData = ref({})
const drawer = ref(null)
let caborArray = ref([])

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

const filteredData = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    const end = start + perPage.value
    let data = []

    if (search.value && caborArray.value.length <= 0) {
        data = props.data.filter((item) => {
            return item.atlet.toLowerCase().includes(search.value.toLowerCase())
        })
    } else if (!search.value && caborArray.value.length > 0) {
        data = props.data.filter((item) => {
            return caborArray.value.includes(item.cabor.nama)
        })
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

const excelFields = ref({
    "Nama Atlet": "atlet",
    "Cabor": "cabor.nama",
    'Usia': 'usia',
    'Tinggi Badan': 'tinggi',
    'Berat Badan': 'berat',
    'HRmax': 'hrmax',
    'VO2max Baseline': 'vo2max_baseline',
    'Topline VO2max': 'top_line_vo2max',
    'Max Load': 'max_load',
    'Max Duration/Session': 'max_duration_per_sesion',
});

const deleteModal = (field) => {
    selectedData.value = Object.assign({}, field)

    const targetEl = document.querySelector('#delete-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const deleteData = (id) => {
    router.delete(`/monev-fisik/${id}`, {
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

function updateModal(field) {
    selectedData.value = field
    const targetEl = document.querySelector('#update-product-modal')
    const modal = initModal(targetEl)
    modal.show()
}
let editedData = ref({})
const editData = () => {


    editedData = {
        hrmax: selectedData.value.hrmax,
        vo2max_baseline: selectedData.value.vo2max_baseline,
        max_load: selectedData.value.max_load,
        top_line_vo2max: selectedData.value.top_line_vo2max,
        max_duration_per_sesion: selectedData.value.max_duration_per_sesion
    }

    router.put(`/monev-fisik/${selectedData.value.id}`, editedData,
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