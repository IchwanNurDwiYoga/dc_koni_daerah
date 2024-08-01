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
                                <span class="text-gray-500">Semua Venue Event: </span>
                                <span class="dark:text-white">{{data.length}}</span>
                            </h5>
                        </div>
                    </div>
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
                                    <input type="text" id="simple-search" placeholder="Cari venue" v-model="search"
                                        required=""
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                                </div>
                            </form>
                        </div>
                        <!-- search bar section start end -->

                        <div
                            class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <!-- add new venue event section start -->
                            <button @click="createModal"
                                v-if="$page.props.user.permissions.includes('venueEvent.store') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                type="button" id="crete-product-button"
                                class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah venue event
                            </button>
                            <!-- add new venue event section start end -->

                            <!-- export venue list to excel section -->
                            <!-- <download-excel :data="data" :fields="excelFields" type="xlsx" name="Venue Event List.xlsx"
                                class="flex items-center justify-center text-white bg-green-700 pointer-type hover:bg-green-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800 cursor-pointer">
                                Export Excel
                            </download-excel> -->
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
                                                        {{event.nama}}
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
                                                {{perPageItem}} data per tabel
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
                    <!-- table venue event list -->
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
                                    <th scope="col" class="p-4 text-center">Venue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredData.length === 0">
                                    <td colspan="5" class="p-4 text-center">
                                        <span class="text-gray-400 dark:text-gray-300">
                                            {{search ? 'Atlet tidak ditemukan' : 'Tidak ada data venue event'}}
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
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex flex-col items-center mr-3">
                                            <img :src="'storage/'+field.foto" :alt="field.nama_venue"
                                                class="h-[250px] w-auto mr-3" />
                                            <span class="text-xl font-medium px-2 py-0.5 rounded">
                                                {{field.nama_venue}}
                                            </span>
                                            <span class="text-xs font-medium px-2 py-0.5 rounded">
                                                {{field.event.nama}}
                                            </span>
                                            <span class="text-xs font-medium px-2 py-0.5 rounded">
                                                {{field.kabupaten +', '+field.provinsi}}
                                            </span>
                                            <span class="text-xs font-medium px-2 py-0.5 rounded">
                                                <div @click="openMapLocation(field.lokasi_map)"
                                                    class="flex flex-row items-center cursor-pointer">
                                                    <IconMapPinFilled class="text-red-700" />
                                                    <div class="">Buka Lokasi di Map</div>
                                                </div>
                                            </span>
                                            <div class="flex flex-row items-center">
                                                <button
                                                    v-if="$page.props.user.permissions.includes('venueEvent.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                    @click="updateDrawer(field)" id="btn-drawer-update" type="button"
                                                    aria-controls="drawer-update-product"
                                                    class="flex items-center text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-600 dark:focus:ring-blue-900">
                                                    <IconEdit class="w-4 h-4" />
                                                </button>
                                                <div class="m-2"></div>
                                                <button
                                                    v-if="$page.props.user.permissions.includes('venueEvent.destroy') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                    @click="deleteModal(field)" type="button"
                                                    class="flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                                                    <IconTrash class="w-4 h-4" />
                                                </button>
                                            </div>
                                        </div>
                                    </th>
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
                    <!-- table venue event list end -->
                </div>

                <!-- create modal section -->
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
                                        Tambah Venue Event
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
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            required>
                                            <option value="" disabled>Pilih Event</option>
                                            <option v-for="item in event" :key="item.id" :value="item.id">
                                                {{item.nama}}
                                            </option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="nama"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                            Venue<sup class="text-red-900">*</sup></label>
                                        <input type="text" name="nama" id="nama"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            placeholder="Masukkan nama venue" v-model="form.nama_venue" required="" />
                                    </div>
                                    <div>
                                        <label for="provinsi"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Pilih provinsi
                                        </label>
                                        <select v-model="form.provinsi" id="provinsi"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            @change="getCity($event.target.value)">
                                            <option value="" disabled>Pilih provinsi</option>
                                            <option v-for="item in provinsi" :key="item.id" :value="item.name">
                                                {{item.name}}
                                            </option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="kabupaten"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Pilih kabupaten
                                        </label>
                                        <select v-model="form.kabupaten" id="kabupaten"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                            <option value="" disabled>Pilih kabupaten</option>
                                            <option v-for="item in kota" :key="item.id" :value="item.name">
                                                {{item.name}}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="alamat"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            Link Lokasi Map
                                        </label>
                                        <textarea v-model="form.lokasi_map" id="alamat" rows="4"
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            placeholder="Masukkan link map (jika ada)">
                                    </textarea>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Foto
                                    </span>
                                    <div @click="resetFotoSize" class="">
                                        <PhotoUploader id="upload-foto" @input="upFoto($event)"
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
                                            <div v-if="fotoSize > 1000000"
                                                class="flex flex-row items-center justify-center pt-2">
                                                <IconAlertTriangle class="text-red-700 mr-2" />
                                                <small class="text-red-700">File terlalu besar !</small>
                                            </div>
                                        </PhotoUploader>
                                    </div>
                                </div>
                                <div class="">
                                </div>
                                <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                                    <div v-if="form.nama !== '' && fotoSize <= 1000000 && fotoKTPSize <= 1000000"
                                        class="">
                                        <button type="submit"
                                            class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                            Simpan Data
                                        </button>
                                    </div>
                                    <div v-else class="">
                                        <button type="submit"
                                            class="w-full sm:w-auto justify-center text-white inline-flex bg-gray-500 hover:bg-gray-400 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 cursor-not-allowed"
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
                <!-- create modal section end -->

                <!-- edit modal section -->
                <!-- edit modal section end -->

                <!-- delete modal section -->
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
                                    Apakah anda yakin menghapus venue {{ selectedData.nama_venue }}?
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
                <!-- delete modal section end -->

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
    data: {
        type: Array,
        required: true
    },
    event: Array,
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
    return 'Venue Event'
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
            if(row.pelatih)
                return row.pelatih.profil.nama
            else
                return ""
        }
    }
})

const eventItems = computed(() => {
    const items = props.event
    return isAlleventShowed.value ?  items :  items.slice(0, 3)
})

const filterByEvent = (namaEvent) => {
    if(!eventArray.value.includes(namaEvent)){
        eventArray.value.push(namaEvent)
    }else{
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
            return item.nama_venue.toLowerCase().includes(search.value.toLocaleLowerCase());
        })
        totalFilteredData.value = data.length
    } else if (!search.value && eventArray.value.length > 0) {
        data = props.data.filter((item) => {
            return eventArray.value.includes(item.event.nama)
        })
        totalFilteredData.value = data.length
    }else {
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
    event_id:'',
    nama_venue : '',
    provinsi: '',
    kabupaten:'',
    lokasi_map: '',
    foto : ''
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

const deleteModal = (field) =>{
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
    isPhotoRemoved.value = false
    isPhotoKtpRemoved.value = false

    // getCity(field.profil.provinsi)
    // getCityLatihan(field.atlet.provinsiLatihan)
    // getCabor(field.cabor_id)

    // selectedData.value = Object.assign({}, field.profil)
    // selectedData.value.cabor_id = field.cabor.id
    // selectedData.value.atlet_id = field.id
    // selectedData.value.pelatih_id = field.pelatih_id
    // selectedData.value.kondisi_kesehatan = field.kondisi_kesehatan
    // selectedData.value.provinsi_latihan = field.provinsi_latihan
    // selectedData.value.kabupaten_latihan = field.kabupaten_latihan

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
    let foto = null
    let foto_ktp = null
    let fotoFile = null
    let foto_ktpFile = null

    !isPhotoRemoved.value ? foto = selectedData.value.foto : foto = editedPhotoFile.value
    !isPhotoRemoved.value ? foto = selectedData.value.foto : fotoFile = editedPhoto.value
    !isPhotoKtpRemoved.value ? foto_ktp = selectedData.value.foto_ktp : foto_ktp = editedPhotoKtpFile.value
    !isPhotoKtpRemoved.value ? foto_ktp = selectedData.value.foto_ktp : foto_ktpFile = editedPhotoKtp.value

    editedData = {
        // fotoFile: fotoFile,
        // foto_ktpFile: foto_ktpFile,
        // nama: selectedData.value.nama,
        // nik: selectedData.value.nik,
        // no_kk: selectedData.value.no_kk,
        // email: selectedData.value.email,
        // nomor_hp: selectedData.value.nomor_hp,
        // alamat: selectedData.value.alamat,
        // tempat_lahir: selectedData.value.tempat_lahir,
        // tanggal_lahir: selectedData.value.tanggal_lahir,
        // jenis_kelamin: selectedData.value.jenis_kelamin,
        // status: selectedData.value.status,
        // agama: selectedData.value.agama,
        // pekerjaan: selectedData.value.pekerjaan,
        // golongan_darah: selectedData.value.golongan_darah,
        // tinggi: selectedData.value.tinggi,
        // berat: selectedData.value.berat,
        // provinsi: selectedData.value.provinsi,
        // kabupaten: selectedData.value.kabupaten,
        // kondisi_kesehatan: selectedData.value.kondisi_kesehatan,
        // pendidikan_terakhir: selectedData.value.pendidikan_terakhir,
        // foto: foto,
        // foto_ktp: foto_ktp,
        // cabor_id: selectedData.value.cabor_id,
        // pelatih_id: selectedData.value.pelatih_id,
        // is_photo_removed: isPhotoRemoved.value,
        // is_photo_ktp_removed: isPhotoKtpRemoved.value,
        // no_bpjs_kes: selectedData.value.no_bpjs_kesehatan,
        // no_bpjs_naker: selectedData.value.no_bpjs_ketenagakerjaan,
        // ukuran_baju: selectedData.value.ukuran_baju,
        // ukuran_sepatu: selectedData.value.ukuran_sepatu,
        // ukuran_training_spek: selectedData.value.ukuran_training_spek,
        // ukuran_baju_kaos: selectedData.value.ukuran_baju_kaos,
        // ukuran_topi: selectedData.value.ukuran_topi,
        // ukuran_celana_training: selectedData.value.ukuran_celana_training,
        // ukuran_jaket_training: selectedData.value.ukuran_jaket_training,
        // alamat_domisili: selectedData.value.alamat_domisili,
        // provinsi_latihan: selectedData.value.provinsi_latihan,
        // kabupaten_latihan: selectedData.value.kabupaten_latihan,
    }


    router.post(`/athlete/${selectedData.value.atlet_id}`,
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
    router.delete(`/venue-event/${id}`, {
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
    router.post('/venue-event', form,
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

function deleteAllData(){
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

const openMapLocation = (location) => {
    window.open(location)
}

</script>