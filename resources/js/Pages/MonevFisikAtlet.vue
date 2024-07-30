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
                                                        {{cab.nama}}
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
                                                <div class="text-base">{{ field.atlet }}</div>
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
                                    <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center space-x-4">
                                            <!-- <div
                                            v-if="$page.props.user.permissions.includes('athlete.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                            class="">
                                                <div @click="statusUpdate(field)" v-if="field.is_aktif === 1" class="tooltip" id="div-activation"><IconPower id="icon-activation" class="h-8 w-8 text-red-600 bg-red-50 rounded-full" /><span class="tooltiptext">Nonaktifkan</span></div>
                                                <div @click="statusUpdate(field)" v-else class="tooltip" id="div-activation"><IconPower id="icon-activation" class="h-8 w-8 text-primary-600 bg-primary-50 rounded-full" /><span class="tooltiptext">Aktifkan</span></div>
                                            </div>
                                            <button
                                                v-if="$page.props.user.permissions.includes('athlete.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                @click="updateDrawer(field)" id="btn-drawer-update" type="button"
                                                aria-controls="drawer-update-product"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                Edit
                                            </button>
                                            <button @click="athleteDetail(field)" id="btn-drawer-preview" type="button"
                                                aria-controls="drawer-read-product-advanced"
                                                class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                Preview
                                            </button> -->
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
                                {{ filteredData.length?(currentPage - 1) * perPage + 1 : 0 }} - {{ filteredData.length ?
                                (currentPage - 1) * perPage + filteredData.length : 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ search || caborArray.length ? totalFilteredData : data.length}}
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
                                        placeholder="Masukkan VO2 Max Baseline" v-model="form.vo2max_baseline"
                                        required />
                                </div>
                                <div>
                                    <label for="tl_vo2max"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Topline VO<sub>2</sub> max<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="tl_vo2max" id="tl_vo2max"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Topline VO2 Max" v-model="form.tl_vo2max" required />
                                </div>
                                <div>
                                    <label for="max_load"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Max Load<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="max_load" id="max_load"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Maxload" v-model="form.max_load" required />
                                </div>
                                <div>
                                    <label for="max_duration"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Max Duration/Session<sup class="text-red-900">*</sup></label>
                                    <input type="number" name="max_duration" id="max_duration"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan Max Duration/Session" v-model="form.max_duration"
                                        required />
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
            <!-- drawer component -->
            <!-- <form @submit.prevent="editData" id="drawer-update-product"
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
                                v-model="selectedData.nama" placeholder="Masukkan nama atlet" required />
                        </div>
                        <div class="mb-4">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Foto</b>
                            </span>
                            <div v-if="!isPhotoRemoved" class="grid grid-cols-3 gap-4 mb-4">
                                <div class="relative p-2 bg-gray-100 rounded-lg justify-center align-items-center flex">
                                    <div
                                        class="p-2 w-auto flex align-middle justify-center items-center bg-gray-100 rounded-lg">
                                        <img :src="selectedData.foto_image" alt="Foto" />
                                    </div>

                                    <button type="button" @click="removeFoto(selectedData.id)"
                                        class="absolute text-red-600 dark:text-red-500 hover:text-red-500 dark:hover:text-red-400 bottom-1 left-1">
                                        <IconTrash class="w-5 h-5" />
                                        <span class="sr-only">Hapus foto</span>
                                    </button>
                                </div>
                            </div>
                            <div @click="resetFotoSize" v-else class="flex items-center justify-center w-full ">
                                <PhotoUploader class="w-full" id="edit-foto" @input="editFoto($event)"
                                    :isDestroyed="isDestroyed">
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
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Foto KTP</b>
                            </span>
                            <div v-if="!isPhotoKtpRemoved" class="grid grid-cols-3 gap-4 mb-4">
                                <div
                                    class="relative p-2 bg-gray-100 rounded-lg  justify-center align-items-center flex">
                                    <div
                                        class="col col-span-2 p-2 w-auto bg-gray-100 rounded-lg flex items-center justify-center">
                                        <img :src="selectedData.foto_ktp_image" alt="Foto KTP" />
                                    </div>
                                    <button type="button" @click="removeFotoKtp(selectedData.id)"
                                        class="absolute text-red-600 dark:text-red-500 hover:text-red-500 dark:hover:text-red-400 bottom-1 left-1">
                                        <IconTrash class="w-5 h-5" />
                                        <span class="sr-only">Hapus foto KTP</span>
                                    </button>
                                </div>
                            </div>
                            <div v-else class="flex items-center justify-center w-full">
                                <PhotoUploader class="w-full" id="edit-foto-ktp" @input="editFotoKtp($event)"
                                    :isDestroyed="isDestroyed" >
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
                                        v-if="fotoKTPSize > 1000000"
                                        class="flex flex-row items-center justify-center pt-2">
                                        <IconAlertTriangle class="text-red-700 mr-2"/>
                                        <small class="text-red-700">File terlalu besar !</small>
                                    </div>
                                </PhotoUploader>
                            </div>
                        </div>
                        <div>
                            <label for="provinsi" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Provinsi</b>
                            </label>
                            <select @change="getCity($event.target.value)" v-model="selectedData.provinsi" id="provinsi"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih provinsi</option>
                                <option v-for="item in provinsi" :key="item.id" :value="item.name">
                                    {{item.name}}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label for="kabupaten" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Kabupaten</b>
                            </label>
                            <select v-model="selectedData.kabupaten" id="kabupaten"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih kabupaten</option>
                                <option v-for="item in kota" :key="item.id" :value="item.name">
                                    {{item.name}}
                                </option>
                            </select>
                        </div>
                        <div class="relative">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Alamat Lengkap</b>
                            </span>
                            <textarea v-model="selectedData.alamat" placeholder="Masukkan alamat" name="alamat"
                                id="alamat" cols="30" rows="4"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 datepicker-input">
                            </textarea>
                        </div>
                        <div class="relative">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Alamat Domisili</b>
                            </span>
                            <textarea required v-model="selectedData.alamat_domisili"
                                placeholder="Masukkan alamat domisili" name="alamat_domisili" id="alamat_domisili"
                                cols="30" rows="4"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 datepicker-input">
                            </textarea>
                        </div>
                        <div class="relative">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            </span>
                        </div>
                        <div>
                            <label for="provinsi"
                                class="flex flex-col mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Lokasi Latihan Atlet</b>
                                <b>Provinsi</b>
                            </label>
                            <select @change="getCityLatihan($event.target.value)"
                                v-model="selectedData.provinsi_latihan" id="provinsi"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih provinsi</option>
                                <option v-for="item in provinsiLatihan" :key="item.id" :value="item.name">
                                    {{ item.name }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label for="kabupaten" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Kabupaten</b>
                            </label>
                            <select v-model="selectedData.kabupaten_latihan" id="kabupaten"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih kabupaten</option>
                                <option v-for="item in kotaLatihan" :key="item.id" :value="item.name">
                                    {{ item.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-4 sm:space-y-6">
                        <div>
                            <label for="cabor" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Cabang Olahraga</b>
                            </label>
                            <select @change="getCabor($event.target.value)" v-model="selectedData.cabor_id" id="cabor"
                                class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih cabang olahraga</option>
                                <option v-for="item in cabor" :key="item.id" :value="item.id">
                                    {{ item.nama }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label for="pelatih" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Pelatih</b>
                            </label>
                            <select v-model="selectedData.pelatih_id" id="pelatih"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih pelatih olahraga</option>
                                <option v-for="item in pelatihByCabor" :key="item.id" :value="item.id">
                                    {{ item.profil.nama }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label for="jenis-kelamin"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Jenis Kelamin</b>
                            </label>
                            <select v-model="selectedData.jenis_kelamin" id="jenis-kelamin"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih jenis kelamin</option>
                                <option v-for="item in jenisKelamin" :key="item.id" :value="item.id">
                                    {{ item.nama }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label for="nik" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>NIK</b>
                            </label>
                            <input type="number" name="nik" id="nik"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.nik" placeholder="Masukkan NIK" required="" />
                        </div>
                        <div>
                            <label for="nomor-kartu-keluarga"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Nomor Kartu Keluarga</b>
                            </label>
                            <input type="number" name="nomor_kartu_keluarga" id="nomor-kartu-keluarga"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.no_kk" placeholder="Masukkan Nomor Kartu Keluarga" />
                        </div>
                        <div>
                            <label for="nomor-bpjs-kesehatan"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Nomor BPJS Kesehatan</b>
                            </label>
                            <input type="number" name="nomor_bpjs_kesehatan" id="nomor-bpjs-kesehatan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.no_bpjs_kesehatan" placeholder="Masukkan Nomor BPJS Kesehatan" />
                        </div>
                        <div>
                            <label for="nomor-kartu-keluarga"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Nomor BPJS Ketenagajerjaan</b>
                            </label>
                            <input type="number" name="nomor_bpjs_ketenagakerjaan" id="nomor-bpjs-ketenagakerjaan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.no_bpjs_ketenagakerjaan"
                                placeholder="Masukkan Nomor BPJS Ketenagakerjaan" />
                        </div>
                        <div>
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Email</b>
                            </label>
                            <input type="email" id="email"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.email" placeholder="Masukkan email" />
                        </div>
                        <div>
                            <label for="nomor-hp" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Nomor HP</b>
                            </label>
                            <input type="number" id="nomor-hp"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.nomor_hp" placeholder="Masukkan nomor HP" />
                        </div>
                        <div>
                            <label for="Tempat Lahir"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Tempat Lahir</b>
                            </label>
                            <input type="text" id="tempat-lahir"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.tempat_lahir" placeholder="Masukkan tempat lahir" />
                        </div>
                        <div>
                            <label for="tanggal-lahir"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Tanggal Lahir</b>
                            </label>
                            <input type="date" id="tanggal-lahir"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.tanggal_lahir" placeholder="Masukkan tanggal lahir" />
                        </div>
                        <div>
                            <label for="status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Status</b>
                            </label>
                            <select v-model="selectedData.status" id="status"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih status</option>
                                <option v-for="item in status" :key="item.id" :value="item.id">
                                    {{item.nama}}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label for="agama" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Agama</b>
                            </label>
                            <select v-model="selectedData.agama" id="agama"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih agama</option>
                                <option v-for="item in agama" :key="item.id" :value="item.id">
                                    {{item.nama}}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label for="pekerjaan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Pekerjaan</b>
                            </label>
                            <select v-model="selectedData.pekerjaan" id="pekerjaan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5
                                dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih pekerjaan</option>
                                <option v-for="item in pekerjaan" :key="item.id" :value="item.id">
                                    {{item.nama}}
                                </option>
                            </select>
                            <input
                                type="text"
                                id="pekerjaan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.pekerjaan"
                                placeholder="Masukkan pekerjaan"
                                required=""
                                />
                        </div>
                        <div>
                            <label for="tinggi" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Tinggi</b>
                            </label>
                            <input type="number" id="tinggi"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.tinggi" placeholder="Masukkan tinggi" />
                        </div>
                        <div>
                            <label for="berat" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Berat</b>
                            </label>
                            <input type="number" id="berat"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.berat" placeholder="Masukkan berat" />
                        </div>
                        <div>
                            <label for="baju" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Ukuran Baju</b>
                            </label>
                            <input type="text" id="baju"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.ukuran_baju" placeholder="Masukkan ukuran baju" />
                        </div>
                        <div>
                            <label for="sepatu" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Ukuran Sepatu</b>
                            </label>
                            <input type="number" id="sepatu"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.ukuran_sepatu" placeholder="Masukkan ukuran sepatu" />
                        </div>
                        <div>
                            <label for="ukuran_training_spek"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Ukuran Training Spak/Pack
                            </label>
                            <input v-model="selectedData.ukuran_training_spek" type="text" name="ukuran_training_spek"
                                id="ukuran_training_spek"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Masukkan ukuran training spak/pack" />
                        </div>
                        <div>
                            <label for="ukuran_baju_kaos"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Ukuran Baju Kaos
                            </label>
                            <input v-model="selectedData.ukuran_baju_kaos" type="text" name="ukuran_baju_kaos"
                                id="ukuran_baju_kaos"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Masukkan ukuran baju kaos" />
                        </div>
                        <div>
                            <label for="ukuran_topi"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Ukuran Topi
                            </label>
                            <input v-model="selectedData.ukuran_topi" type="text" name="ukuran_topi" id="ukuran_topi"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Masukkan ukuran training spek" />
                        </div>
                        <div>
                            <label for="ukuran_celana_training"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Ukuran Celana Training
                            </label>
                            <input v-model="selectedData.ukuran_celana_training" type="text" name="ukuran_celana_training"
                                id="ukuran_celana_training"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Masukkan ukuran celana training" />
                        </div>
                        <div>
                            <label for="ukuran_jaket_training"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Ukuran Jaket Training
                            </label>
                            <input v-model="selectedData.ukuran_jaket_training" type="text" name="ukuran_jaket_training"
                                id="ukuran_jaket_training"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Masukkan ukuran training spek" />
                        </div>
                        <div>
                            <label for="kondisi-kesehatan"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Kondisi Kesehatan</b>
                            </label>
                            <input type="text" id="kondisi-kesehatan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.kondisi_kesehatan" placeholder="Masukkan kondisi kesehatan" />
                        </div>
                        <div>
                            <label for="pendidikan-terakhir"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Pendidikan Terakhir</b>
                            </label>
                            <select v-model="selectedData.pendidikan_terakhir" id="pendidikan-terakhir" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500
                                focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                                dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih pendidikan terakhir</option>
                                <option v-for="item in ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3', 'Lainnya']"
                                    :key="item" :value="item">
                                    {{item}}
                                </option>

                            </select>
                        </div>
                        <div>
                            <label for="golongan-darah"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                <b>Golongan Darah</b>
                            </label>
                            <select v-model="selectedData.golongan_darah" id="golongan-darah" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500
                                focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                                dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih golongan darah</option>
                                <option v-for="item in golonganDarah" :key="item.id" :value="item.id">
                                    {{item.id}}
                                </option>

                            </select>
                            <input
                                type="text"
                                id="golongan-darah"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                v-model="selectedData.golongan_darah"
                                placeholder="Masukkan golongan darah"
                                required=""
                                />
                        </div>

                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-6 sm:w-1/2">
                    <div v-if="selectedData.nama !== '' && fotoSize <= 1000000 && fotoKTPSize <= 1000000"class="">
                        <button type="submit"
                            class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                            @click="editData(selectedData)">
                            Update data
                        </button>
                    </div>
                    <div v-else class="">
                        <button type="submit"
                            class="text-white bg-gray-500 hover:bg-gray-400 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 cursor-not-allowed"
                            disabled>
                            Update data
                        </button>
                    </div>
                    <button 
                        v-if="$page.props.user.permissions.includes('athlete.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                        type="button"
                        class="text-red-600 inline-flex justify-center items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900"
                        @click="deleteModal(selectedData)">
                        <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                        Delete
                    </button>
                </div>
            </form> -->
            <!-- Delete All Modal -->
            <!-- <div id="delete-all-modal" tabindex="-1"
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
            </div> -->
            <!-- Delete Selected Modal -->
            <!-- <div id="delete-selected-modal" tabindex="-1"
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
            </div> -->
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
                                Apakah anda yakin menghapus data monev atlet {{selectedData.atlet}}?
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

    form.nama = atletDetail.value?.profil?.nama
    form.tinggi = atletDetail.value?.profil?.tinggi
    form.berat = atletDetail.value?.profil?.berat
    form.usia = atletDetail.value?.profil?.usia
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
    }else {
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

</script>