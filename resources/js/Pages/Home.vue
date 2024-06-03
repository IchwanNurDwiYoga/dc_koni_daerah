<template>
    <Head :title="title" />
    <Layout :title="title">
    <!-- Card Start -->
    <div class="mx-auto max-w-screen-2xl">
        <div
            class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">
            <!-- Card Item Start -->
            <div class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">

                <div class="m-4 flex ">
                    <div
                        class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                        <img src="/assets/img/dashboard/trophy.png" alt="coach" class="w-22 h-16"/>
                    </div>
                    <div class="ml-8">
                        <h1 class="font-bold text-3xl text-black">
                            {{sports.length}}
                        </h1>
                        <Link href="/sports" class="text-sm font-medium">Cabang Olahraga</Link>
                    </div>
                </div>
            </div>
            <!-- Card Item End -->

            <!-- Card Item Start -->
            <div class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">

                <div class="m-4 flex">
                    <div
                        class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                        <img src="/assets/img/dashboard/running.png" alt="football" class="w-22 h-16"/>
                    </div>
                    <div class="ml-8">
                        <h1 class="font-bold text-3xl text-black">
                            {{athlete.length}}
                        </h1>
                        <Link href="/athlete" class="text-sm font-medium">Atlet</Link>
                    </div>
                </div>
            </div>
            <!-- Card Item End -->

            <!-- Card Item Start -->
            <div class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">

                <div class="m-4 flex">
                    <div
                        class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                        <img src="/assets/img/dashboard/coach.png" alt="football" class="w-22 h-16"/>
                    </div>
                    <div class="ml-8">
                        <h1 class="font-bold text-3xl text-black">
                            {{coach.length}}
                        </h1>
                        <Link href="/coach" class="text-sm font-medium">Pelatih</Link>
                    </div>

                </div>
            </div>
            <!-- Card Item End -->

            <!-- Card Item Start -->
            <div class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">
                <div class="m-4 flex">
                    <div
                        class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                        <img src="/assets/img/dashboard/mall.png" alt="football" class="w-22 h-16"/>
                    </div>

                    <div class="ml-8">
                        <h1 class="font-bold text-3xl text-black">
                            {{venue.length}}
                        </h1>
                        <Link href="/venue" class="text-sm font-medium">Venue</Link>
                    </div>
                </div>
            </div>
            <!-- Card Item End -->

            <!-- Card Item Start -->
            <div class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">
                <div class="m-4 flex">
                    <div
                        class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                        <img src="/assets/img/dashboard/referee.png" alt="football" class="w-22 h-16"/>
                    </div>

                    <div class="ml-8">
                        <h1 class="font-bold text-3xl text-black">
                            {{referee.length}}
                        </h1>
                        <Link href="/referee" class="text-sm font-medium">Wasit</Link>
                    </div>
                </div>
            </div>
            <!-- Card Item End -->

            <!-- Card Item Start -->
            <div class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">
                <div class="m-4 flex">
                    <div
                        class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                        <img src="/assets/img/dashboard/people.png" alt="football" class="w-22 h-16"/>
                    </div>

                    <div class="ml-8">
                        <h1 class="font-bold text-3xl text-black">
                            {{administrator.length}}
                        </h1>
                        <Link href="/admin" class="text-sm font-medium">Pengurus KONI Riau</Link>
                    </div>
                </div>
            </div>
            <!-- Card Item End -->
            <!-- Card Item Start -->
            <div class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">
                <div class="m-4 flex">
                    <div
                        class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                        <img src="/assets/img/dashboard/people.png" alt="football" class="w-22 h-16"/>
                    </div>

                    <div class="ml-8">
                        <h1 class="font-bold text-3xl text-black">
                            {{administratorRegency.length}}
                        </h1>
                        <Link href="/admin" class="text-sm font-medium">Pengurus KONI Kabupaten/Kota</Link>
                    </div>
                </div>
            </div>
            <!-- Card Item End -->

            <!-- Card Item Start -->
            <div class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">
                <div class="m-4 flex">
                    <div
                        class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                        <img src="/assets/img/dashboard/people.png" alt="football" class="w-22 h-16"/>
                    </div>

                    <div class="ml-8">
                        <h1 class="font-bold text-3xl text-black">
                            {{sportsAdministrator.length}}
                        </h1>
                        <Link href="/admin" class="text-sm font-medium">Pengurus Cabor</Link>
                    </div>
                </div>
            </div>
            <!-- Card Item End -->
        </div>
    </div>
    <!-- Card End -->

    <div
        class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
        <div
            class="flex justify-center items-center col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-4">

            <div class="max-w-sm w-full bg-white dark:bg-gray-800 p-4 md:p-6">

                <div class="flex justify-center mb-3">
                    <div class="flex justify-center items-center">
                        <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white pr-1">Grafik Atlet per Cabor</h5>
                    </div>
                </div>

                <!-- Donut Chart -->
                <div v-if="athlete.length !== 0" class="py-6" id="donut-chart-atlet"></div>
                <div v-else  class="flex justify-center items-center h-32">
                    Belum ada data
                </div>
            </div>
        </div>
        <div
            class="flex justify-center items-center col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-4">

            <div class="max-w-sm w-full bg-white dark:bg-gray-800 p-4 md:p-6">

                <div class="flex justify-center mb-3">
                    <div class="flex justify-center items-center">
                        <h5
                            class="text-xl text-center font-bold leading-none text-gray-900 dark:text-white pr-1">Grafik Pelatih per Cabor</h5>
                    </div>
                </div>

                <!-- Donut Chart -->
                <div v-if="coach.length !== 0" class="py-6" id="donut-chart-pelatih"></div>
                <div v-else  class="flex justify-center items-center h-32">
                    Belum ada data
                </div>
            </div>

        </div>

        <div
            class="flex justify-center items-center col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-4">

            <div class="max-w-sm w-full bg-white dark:bg-gray-800 p-4 md:p-6">

                <div class="flex justify-center mb-3">
                    <div class="flex justify-center items-center">
                        <h5
                            class="text-xl text-center font-bold leading-none text-gray-900 dark:text-white pr-1">Grafik Wasit per Cabor</h5>
                    </div>
                </div>

                <!-- Donut Chart -->
                <div v-if="referee.length !== 0" class="py-6" id="donut-chart-wasit"></div>
                <div v-else  class="flex justify-center items-center h-32">
                    Belum ada data
                </div>
            </div>
        </div>
    </div>

    <div
        class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">

        <div
            class="flex justify-center items-center col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-6">
            <div class="max-w-sm w-full bg-white  dark:bg-gray-800 ">

                <div class="flex justify-center items-center w-full">
                    <div class="flex-col items-center">
                        <div class="flex items-center mb-1">
                            <h5
                                class="text-center text-xl font-bold leading-none text-gray-900 dark:text-white mr-1">Grafik Atlet berdasarkan Pendidikan</h5>
                        </div>
                    </div>
                </div>

                <!-- Line Chart -->
                <div v-if="athlete.length != 0" class="py-6" id="pendidikan-pie-chart"></div>
                <div v-else  class="flex justify-center items-center h-32">
                    Belum ada data
                </div>
            </div>
        </div>

        <div
            class="flex justify-center items-center col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-6">
            <div class="max-w-sm w-full bg-white  dark:bg-gray-800 ">

                <div class="flex justify-center items-center w-full">
                    <div class="flex-col items-center">
                        <div class="flex items-center mb-1">
                            <h5
                                class="text-xl text-center font-bold leading-none text-gray-900 dark:text-white mr-1">Grafik Atlet berdasarkan Pekerjaan</h5>
                        </div>
                    </div>
                </div>

                <!-- Line Chart -->
                <div v-if="athlete.length != 0" class="py-6" id="pekerjaan-pie-chart"></div>
                <div v-else  class="flex justify-center items-center h-32">
                    Belum ada data
                </div>
            </div>
        </div>

    </div>
    <div class="mt-8 col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-8">
        <div class="p-8 w-full bg-white dark:bg-gray-800 ">

            <div class="mb-4 flex justify-center items-center w-full">
                <div class="flex-col items-center">
                    <div class="flex items-center mb-1">
                        <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white mr-1">Data Dana Pembinaan
                            {{ selectedCabor.nama ? `Cabor ` + selectedCabor.nama : `Seluruh Cabor` }}
                        </h5>
                    </div>
                </div>
            </div>
            <div class="flex justify-between mb-5">
                <div class="grid gap-4 grid-cols-2">
                    <div>
                        <h5
                            class="inline-flex items-center text-gray-500 dark:text-gray-400 leading-none font-normal mb-2">Total Pembinaan
                            <div
                                data-popover="data-popover"
                                id="clicks-info"
                                role="tooltip"
                                class="absolute z-10 invisible inline-block text-sm text-gray-500 transition-opacity duration-300 bg-white border border-gray-200 rounded-lg shadow-sm opacity-0 w-72 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400"></div>
                        </h5>
                        <p class="text-gray-900 dark:text-white text-2xl leading-none font-bold">{{ formatMoney(totalPembinaanPerCabor) }}</p>
                    </div>
                </div>
                <!-- - TODO: <19-12-23, filter pembinaan percabor> - -->

                <div>
                    <button
                        id="dropdownDefaultButton"
                        data-dropdown-toggle="lastDaysdropdown"
                        data-dropdown-placement="bottom"
                        type="button"
                        class="px-3 py-2 inline-flex items-center text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Pilih cabor

                        <svg
                            class="w-2.5 h-2.5 ml-2.5"
                            aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 10 6">
                            <path
                                stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <div
                        id="lastDaysdropdown"
                        class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700 h-40 overflow-y-scroll">
                        <ul
                            class="py-2 text-sm text-gray-700 dark:text-gray-200"
                            aria-labelledby="dropdownDefaultButton">
                            <li v-for="cab in cabor">
                                <button
                                    @click="setCabor(cab)"
                                    class="w-full px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100 hover:text-blue-700 dark:text-gray-200 dark:hover:bg-gray-600 dark:hover:text-white">
                                    {{cab.nama}}
                                </button>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
            <div
                v-show="pembinaanPerTahun.length != 0 && !chartKosongCabor"
                id="line-chart"></div>
            <div v-if="chartKosongCabor" class="flex justify-center items-center h-32">
                Belum ada data pembinaan
            </div>
        </div>
    </div>

    <div class="mt-8 col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-8">
        <div class="p-8 w-full bg-white dark:bg-gray-800 ">
            <div class="flex justify-center items-center w-full">
                <div class="flex-col items-center">
                    <div class="flex items-center mb-1">
                        <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white mr-1">Perolehan Medali TOP 10 Atlet Semua Event</h5>
                    </div>
                </div>
            </div>
            <!-- - TODO: <04-12-23, column chart perolehan medali belum > - -->
            <div v-show="!chartKosong" id="column-chart-top-10-all-events" class="mt-10"></div>
            <div class="flex justify-center items-center mt-6" v-if="chartKosong">Tidak ada data perolehan</div>
        </div>
    </div>

    <div class="mt-8 col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-8">
        <div class="p-8 w-full bg-white dark:bg-gray-800 ">
            <div class="flex justify-center items-center w-full">
                <div class="flex-col items-center">
                    <div class="flex items-center mb-1">
                        <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white mr-1">Data Perolehan Medali Cabor pada Event
                            {{selectedEvent.nama ? selectedEvent.nama : recentEvent.nama ?? '-'}}</h5>
                    </div>
                </div>
            </div>
            <div
                class="grid grid-cols-1 items-center border-gray-200 border-b dark:border-gray-700 justify-between">
                <div class="flex justify-between items-center pt-5">
                    <!-- - TODO: <05-12-23, > - -->
                    <button
                        id="dropdownSearchButton"
                        data-dropdown-toggle="dropdownSearch"
                        data-dropdown-placement="bottom"
                        class="mb-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        type="button">
                        Pilih Event
                        <IconChevronDown class=""/>
                    </button>

                    <!-- Dropdown menu -->
                    <div
                        id="dropdownSearch"
                        class="z-10 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                        <div class="p-3">
                            <label for="input-group-search" class="sr-only">Cari</label>
                            <div class="relative">
                                <div
                                    class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                    <IconSearch class="w-4 h-4 text-gray-500 dark:text-gray-400"/>
                                </div>
                                <input
                                    v-model="cariEvent"
                                    type="text"
                                    id="input-group-search"
                                    class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    placeholder="Cari event">
                            </div>
                        </div>
                        <ul
                            class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                            aria-labelledby="dropdownSearchButton">
                            <li>
                                <div
                                    v-if="filteredEvent.length != 0"
                                    v-for="event in filteredEvent"
                                    class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                    <button
                                        @click="setEvent(event)"
                                        class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                        {{event.nama}}
                                    </button>
                                </div>
                                <div v-else  class="flex h-32 justify-center items-center">
                                    Belum ada event
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- - TODO: <04-12-23, column chart perolehan medali belum > - -->
            <div v-show="!chartKosong" id="column-chart" class="mt-10 overflow-x-auto overflow-y-auto"></div>
            <div class="flex justify-center items-center mt-6" v-if="chartKosong">Tidak ada data perolehan</div>
        </div>
    </div>
    
    <div class="grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
        <div class="mt-4 col-span-12 xl:col-span-7 text-center">
            <div class="rounded-lg shadow bg-white px-5 pt-6 pb-2.5 sm:px-7.5 xl:pb-1">
                <h4 class="text-xl font-bold text-black dark:text-white">
                    Atlet Berprestasi berdasarkan Cabor pada
                    {{selectedEvent.nama ? `Event ` + selectedEvent.nama : `Seluruh Event`}}
                </h4>
                <div
                    class="grid grid-cols-1 items-center border-gray-200 border-b dark:border-gray-700 justify-between">
                    <div class="flex justify-between items-center pt-5">
                    </div>
                </div>
                <div class="mt-0 flex flex-col">
                    <table
                    class="table-fixed w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead
                            class="text-xs text-center text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                            <th scope="col" class="p-4" rowspan="2">Nama</th>
                            <th scope="col" class="p-4" rowspan="2">Cabang Olahraga</th>
                            <th scope="col" class="p-4 w-64" colspan="3">Medali</th>
                        </tr>
                        <tr class="">
                            <th scope="col" class="text-yellow-400 p-4 w-0">Emas</th>
                            <th scope="col" class="text-zinc-400 p-4 w-0">Perak</th>
                            <th scope="col" class="text-orange-700 p-4 w-0">Perunggu</th>
                        </tr>
                        </thead>
                        <tbody>
                          <tr v-if="filteredTopFive.length === 0"
                            class="text-center">
                            <td  colspan="5" class="bg-red-200 font-bold text-black py-10">Belum ada data</td>
                          </tr>
                          <tr v-for="top in filteredTopFive"
                        :key="top.id"
                        class="text-center"
                        :class="{'border-b-0': top.id === filteredTopFive[filteredTopFive.length - 1].id}"
                        >
                          <td>
                            <Link
                            :href="`/athlete/detail/${top.id}`"
                            class="col-span-8 p-2 font-medium rounded-md hover:text-black">
                            <div class=" items-center">
                                <div class="flex-shrink-1">
                                    <img :src="top.profil.foto_image" alt="football" class="w-14 h-16 mx-9"/>
                                </div>
                                <p class="hidden font-medium sm:block">
                                    {{top.profil.nama}}
                                </p>
                            </div>
                          </Link>
                          </td>
                          <td>
                            <p class="font-bold ">{{top.cabor.nama}}</p>
                          </td>
                          <td>
                            <p class="font-bold text-meta-3 text-yellow-400">{{top.medalCounts.emas ?? 0}}</p>
                          </td>
                          <td>
                            <p class="font-bold text-meta-3 text-slate-400">{{top.medalCounts.perak ?? 0}}</p>
                          </td>
                          <td>
                            <p class="font-bold text-meta-3 text-orange-700">{{top.medalCounts.perunggu ?? 0}}</p>
                          </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <nav
                class="flex flex-col md:flex-row justify-between items-start
                    md:items-center space-y-3 md:space-y-0 p-4"
                aria-label="Table navigation">
                <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                    Menampilkan
                    <span class="font-semibold text-gray-900 dark:text-white">
                        {{
                    filteredTopFive.length?(currentPageTopFive - 1) * perPageTopFive + 1 : 0 }}
                        -
                        {{
                    filteredTopFive.length ? (currentPageTopFive - 1) * perPageTopFive + filteredTopFive.length : 0 }}
                    </span>
                    dari
                    <span class="font-semibold text-gray-900 dark:text-white"></span>
                    data
                </span>
                <Pagination
                    :totalPages="totalPagesTopFive"
                    :perPage="perPageTopFive"
                    :currentPage="currentPageTopFive"
                    @pageChanged="onPageTopFiveChanged"/>
            </nav>
            </div>
        </div>
        <div class="mt-10 col-span-12 xl:col-span-5">
            <div class=" max-w-3xl mx-auto text-center">
                <h4 class="mb-6 text-xl font-bold text-black dark:text-white">
                    Event mendatang
                </h4>
                <div class="mt-4">
                    <Link
                        href="/event"
                        class="inline-flex items-center text-lg font-medium text-primary-600 hover:underline dark:text-primary-500">
                        Lihat seluruh event
                        <IconArrowRight class="w-4 h-4 ml-1"/>
                    </Link>
                </div>
            </div>
            <div
                v-if="event.length !== 0"
                class="flow-root max-w-3xl mx-auto mt-8 sm:mt-12 lg:mt-16">
                <div class="-my-4 divide-y divide-gray-200 dark:divide-gray-700">
                    <div
                        v-for="ev in event"
                        :key="ev.id"
                        class="flex flex-col gap-2 py-4 sm:gap-6 sm:flex-row sm:items-center">
                        <img :src="ev.foto" alt="event" class="w-22 h-16"/>
                        <p
                            class="w-48 text-lg font-normal text-gray-500 sm:text-right dark:text-gray-400 shrink-0">
                            {{formatDate(ev.tanggal_mulai)}}
                            -
                            {{formatDate(ev.tanggal_selesai)}}
                        </p>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ev.nama}}
                        </h3>
                    </div>
                </div>
            </div>
            <div v-else >
                <div class="flex justify-center items-center h-32">
                    Belum ada data
                </div>
            </div>
        </div>
    </div>
        <!-- Tabel Perolehan medali -->
    <div class="mt-8 col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-8">
        <div class="p-8 w-full bg-white dark:bg-gray-800 ">
            <div class="flex justify-center items-center w-full">
                <div class="flex-col items-center">
                    <div class="flex items-center mb-1">
                        <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white mr-1">Total Perolehan Medali Jenis Event</h5>
                    </div>
                </div>
            </div>
            <div
                class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-5 border-t dark:border-gray-700 overflow-x-auto">
                <div
                    class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                    <button
                        :disabled="filteredData.length == 0"
                        id="filterDropdownButton"
                        data-dropdown-toggle="filterDropdown"
                        class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
                        type="button"
                        :class="{
                                    'hover:bg-gray-100 hover:text-primary-700': filteredData.length != 0,
                                    'disabled-link': filteredData.length == 0
                                }">
                        <IconFilterFilled class="w-4 h-4 mr-1.5"/>
                        Opsi filter
                        <IconChevronDown class="w-4 h-4 ml-1.5"/>
                    </button>
                    <div
                        id="filterDropdown"
                        class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-80 dark:bg-gray-700 right-0">
                        <div class="flex items-center justify-between pt-2 mb-4">
                            <h6 class="text-sm font-semibold text-black dark:text-white">
                                Filters
                            </h6>
                            <div v-if="eventArray.length != 0" class="flex items-center space-x-3">
                                <a
                                    @click="resetFilter"
                                    href="#"
                                    class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">
                                    Reset
                                </a>
                            </div>
                        </div>
                        <div
                            class=""
                            id="acordion-flush"
                            data-accordion="collapse"
                            data-active-classes="text-black dark:text-white"
                            data-inactive-classes="text-gray-500 dark:text-gray-400">
                            <!-- Category -->
                            <h2 id="category-heading-event-type">
                                <button
                                    type="button"
                                    class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                    data-accordion-target="#category-body-event-type"
                                    aria-expanded="true"
                                    aria-controls="category-body-event-type">
                                    <span>Jenis Event</span>
                                    <IconChevronDown class="w-5 h-5 rotate-180 shrink-0" data-accordion-icon=""/>
                                </button>
                            </h2>
                            <div
                                class="hidden"
                                id="category-body-event-type"
                                aria-labelledby="category-heading-event-type">
                                <div class="py-2 font-light border-b border-gray-200 dark:border-gray-600">
                                    <ul
                                        class="h-25 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200">
                                        <li v-for="jenis in jenisEvent">
                                            <input
                                                @change="filterByJenisEvent(jenis.nama)"
                                                :id="`checkbox-event-${jenis.nama}`"
                                                type="checkbox"
                                                value=""
                                                class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"/>
                                            <label
                                                for="apple"
                                                class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{jenis.nama}}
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
                            type="button">
                            Tampilkan
                            <IconChevronDown class="w-4 h-4 ml-1.5"/>
                        </button>
                        <div
                            id="perPageActionDropdown"
                            class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">
                            <ul
                                class="py-1 text-sm text-gray-700 dark:text-gray-200"
                                aria-labelledby="perPageAction">
                                <li v-for="perPageItem in perPageItems" :key="perPageItem">
                                    <a
                                        type="button"
                                        href="#"
                                        class=" block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                                        @click="showPage(perPageItem)">
                                        {{perPageItem}}
                                        data per tabel
                                    </a>
                                </li>
                            </ul>
                            <div class="py-1">
                                <a
                                    href="#"
                                    class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white"
                                    @click="perPage = totalMedaliJenisEvent.length">
                                    Semua
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class=" w-full bg-white dark:bg-gray-800 ">
                <div class="overflow-x-auto">
                    <table
                        class="table-fixed w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead
                            class="text-xs text-center text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="p-4" rowspan="2">Jenis Event</th>
                                <th scope="col" class="p-4" rowspan="2">Event</th>
                                <th scope="col" class="p-4 w-64" colspan="3">Medali</th>
                            </tr>
                            <tr class="">
                                <th scope="col" class="text-yellow-400 p-4 w-0">Emas</th>
                                <th scope="col" class="text-zinc-400 p-4 w-0">Perak</th>
                                <th scope="col" class="text-orange-700 p-4 w-0">Perunggu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="filteredData.length === 0">
                                <td colspan="7" class="p-4 text-center bg-red-100">
                                    <span class="text-gray-400 dark:text-gray-300">
                                        {{search ? 'Jenis Event tidak ditemukan' : 'Tidak ada data event'}}
                                    </span>
                                </td>
                            </tr>
                            <tr v-for="top in filteredData" class="text-center">
                                <!-- <td class="px-4 py-3"> <span class="text-sm font-medium px-2 py-0.5
                                rounded" > {{top.x}} </span> </td> -->
                                <td class="px-4 py-3">
                                    <span class="text-sm font-medium px-2 py-0.5 rounded">
                                        {{top.jenis_event}}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm font-medium px-2 py-0.5 rounded">
                                        {{top.event}}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-yellow-400 text-sm font-extrabold px-2 py-0.5 rounded">
                                        {{top.emas ?? 0}}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-zinc-400 text-sm font-extrabold px-2 py-0.5 rounded">
                                        {{top.perak ?? 0}}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-orange-600 text-sm font-extrabold px-2 py-0.5 rounded">
                                        {{top.perunggu ?? 0}}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <nav
                    class="flex flex-col md:flex-row justify-between items-start
                        md:items-center space-y-3 md:space-y-0 p-4"
                    aria-label="Table navigation">
                    <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                        Menampilkan
                        <span class="font-semibold text-gray-900 dark:text-white">
                            {{
                        filteredData.length?(currentPage - 1) * perPage + 1 : 0 }}
                            -
                            {{
                        filteredData.length ? (currentPage - 1) * perPage + filteredData.length : 0 }}
                        </span>
                        dari
                        <span class="font-semibold text-gray-900 dark:text-white"></span>
                        data
                    </span>
                    <Pagination
                        :totalPages="totalPages"
                        :perPage="perPage"
                        :currentPage="currentPage"
                        @pageChanged="onPageChanged"/>
                </nav>
            </div>
        </div>
    </div>
    </Layout>
</template>

<script setup>
import Layout from '../Layouts/App.vue'
import { computed, onMounted, ref, watch } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import ApexCharts from 'apexcharts'
import {IconArrowRight} from '@tabler/icons-vue';
import { initFlowbite } from 'flowbite';
import {IconChevronDown, IconFilterFilled} from '@tabler/icons-vue';
import {IconSearch, IconMedal} from '@tabler/icons-vue';
import axios from 'axios';
import { IconFileDescription } from '@tabler/icons-vue';
import Pagination from './Pagination.vue';


const title = computed(() => 'Dashboard')

const isComponentMounted = ref(false)

const props = defineProps({
  sports: Array,
  event: Array,
  athlete: Array,
  coach: Array,
  referee: Array,
  venue: Array,
  administrator: Array,
  administratorRegency: Array,
  sportsAdministrator: Array,
  // topFiveAthlete: Object,
  // prestasi: Array,
  totalMedali: Object,
  totalMedaliJenisEvent: Object,
  allEvent: Object,
  recentEvent: Object,
  pembinaanPerTahun: Array,
  totalPembinaan: Number,
  cabor: Array,
  jenisEvent: Object,
  topTenAllEvents: Object
})

onMounted(() => {
  initFlowbite()
  isComponentMounted.value = true
  renderCharts()
  getTopFiveRecent()

  // todo masih error karena ada athlete, tapi belum ada prestasi (done?)
  if (usePage().props.recentEvent.length == 0) {
      chartKosong.value = true
  }

  totalPembinaanPerCabor.value = props.totalPembinaan
})

const topFiveAthlete = ref([])

const getTopFiveRecent = () =>{
    axios.get(`/getTopFiveRecent`)
        .then((response) => {
            topFiveAthlete.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}
const getTopFiveAthlete = (event_id) =>{
    axios.get(`/getTopFive/${event_id}`)
        .then((response) => {
            topFiveAthlete.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

const topTenAthleteAllEvents = ref([]);

const getTopTenAthlete = () => {
  
}

const selectedEvent = ref({
})

const selectedCabor = ref({
})

const pendidikan = ref([
    {
        id: 1,
        nama: 'SD',
        total: 0,
    },
    {
        id: 2,
        nama: 'SMP',
        total: 0,
    },
    {
        id: 3,
        nama: 'SMA',
        total: 0,
    },
    {
        id: 4,
        nama: 'D3',
        total: 0,
    },
    {
        id: 5,
        nama: 'S1',
        total: 0,
    },
    {
        id: 6,
        nama: 'S2',
        total: 0,
    },
    {
        id: 7,
        nama: 'S3',
        total: 0,
    },
    {
        id: 8,
        nama: 'Lainnya',
        total: 0,
    },
])

const pekerjaan = ref([
    { id: 1, nama: 'Pelajar/Mahasiswa', total: 0 },
    { id: 2, nama: 'PNS' , total: 0},
    { id: 3, nama: 'TNI/Polri', total: 0 },
    { id: 4, nama: 'Pegawai Swasta', total: 0 },
    { id: 5, nama: 'Pegawai BUMN', total: 0 },
    { id: 6, nama: 'Wiraswasta', total: 0 },
    { id: 7, nama: 'Lainnya', total: 0 },
])

const cariEvent = ref('')

const filterCabor = ref('')

const filteredEvent = computed(() => {
    return usePage().props.allEvent.filter((event) => {
        return event.nama.toLowerCase().includes(cariEvent.value.toLowerCase())
    })
})

const filteredCabor = computed(()=>{
    return usePage().props.sports.filter((cabor)=>{
        return cabor.nama.toLowerCase().includes(filterCabor.value.toLowerCase())
    })
})

const changeCabor = (sport) => {
    // - TODO:  <05-12-23, filter by cabor> -
}

const chartPembinaan = ref(null)

const chartKosong = ref(false)
const chartKosongCabor = ref(false)
const chartKosongTop10AllEvent = ref(false)

const totalPembinaanPerCabor = ref(0)

const setCabor = (cabor) =>{
  axios.get(`/getTotalPembinaanPerCabor/${cabor.id}`)
      .then((response) => {
          selectedCabor.value = cabor
          if (response.data.length == 0 ) {
              chartKosongCabor.value = true
          }else{
              chartKosongCabor.value = false
          }

          totalPembinaanPerCabor.value = response.data.reduce((total, pembinaan) => {
              return total + pembinaan.nominal
          }, 0)

          chartPembinaan.value.updateOptions({
              series: [{
                  name: 'Pembinaan',
                  data: response.data.map((pembinaan) => {
                      return pembinaan.nominal
                  }),
              }],
              xaxis: {
                  categories: response.data.map((pembinaan) => {
                      return pembinaan.tahun
                  }),
              },
          })
      })
      .catch((error) => {
          console.log(error)
      })
}

const setEvent = (event) => {
    getTopFiveAthlete(event.id)
    axios.get(`/setEvent/${event.id}`)
        .then((response) => {
            selectedEvent.value = event
            if (response.data.length == 0 ) {
                chartKosong.value = true
            }else{
                chartKosong.value = false
            }
            chartMedali.value.updateSeries([
                {
                    name: 'Emas',
                    data: getTotalMedaliPerCabor(response.data, 'emas'),
                },
                {
                    name: 'Perak',
                    data: getTotalMedaliPerCabor(response.data, 'perak'),
                },
                {
                    name: 'Perunggu',
                    data: getTotalMedaliPerCabor(response.data, 'perunggu'),
                },
            ])
        })
        .catch((error) => {
            console.log(error)
        })
}

const getPendidikanAtlet = () => {
    const data = pendidikan.value.map((pendidikan) => {
        const totalPendidikan = usePage().props.athlete.filter((atlet) => {
            return atlet.profil.pendidikan_terakhir === pendidikan.nama
        }).length

        return {
            ...pendidikan,
            total: totalPendidikan,
        }
    })
    return data
}

const getPekerjaanAtlet = () => {
    const data = pekerjaan.value.map((pekerjaan) => {
        const totalPekerjaan = usePage().props.athlete.filter((atlet) => {
            return atlet.profil.pekerjaan === pekerjaan.nama
        }).length

        return {
            ...pekerjaan,
            total: totalPekerjaan,
        }
    })
    return data
}


const getTotalPembinaanPerTahun = () => {
    // data dari pembinaanPerTahun itu adalah :
    // [
    //  {
    //      tahun: 2021,
            // nominal: 1000000
    // },
    // {
    //      tahun: 2020,
            // nominal: 1000000
    // ]

    // pecah data pembinaanPerTahun menjadi 2 array
    // array pertama adalah tahun
    // array kedua adalah nominal
    const tahun = usePage().props.pembinaanPerTahun.map((pembinaan) => {
        return pembinaan.tahun
    })
    const nominal = usePage().props.pembinaanPerTahun.map((pembinaan) => {
        return pembinaan.nominal
    })

    // urutkan array tahun dari yang terkecil ke terbesar
    // tahun.sort((a, b) => {
    //     return a - b
    // })

    return {
        tahun,
        nominal,
    }
}

const getTotalMedaliPerCabor = (data, medal) => {
    return usePage().props.sports.map((sport) => {
        let medali = []
        if (data !== undefined) {
            medali = Object.values(data)
        }else{
            medali = usePage().props.totalMedali
        }
        for (let i = 0; i < medali.length; i++) {
            if (sport.id === medali[i].cabor_id) {
                switch (medal) {
                    case 'emas':
                        return {
                            x : sport.nama,
                            y: medali[i].emas,
                        }
                    case 'perak':
                        return {
                            x : sport.nama,
                            y: medali[i].perak,
                        }

                    case 'perunggu':
                        return {
                            x : sport.nama,
                            y: medali[i].perunggu,
                        }
                    default:
                        break;
                }
            }
        }
    })
}

const formatDate = (date) => {
    const [year, month, day] = date.split('-')

    return `${day} ${new Date(year, month - 1, day).toLocaleString('id-ID', { month: 'long' })} ${year}`
}

const getTotalAtletPerCabor = () => {
    return usePage().props.sports.map((sport) => {
        return sport.atlet.length
    })
}

const getNamaCabor = () => {
    return usePage().props.sports.map((sport) => {
        return sport.nama
    })
}

const getTotalPelatihPerCabor = () => {
    return usePage().props.sports.map((sport) => {
        return sport.pelatih.length
    })
}

const getTotalWasitPerCabor = () => {
    return usePage().props.sports.map((sport) => {
        return sport.wasit.length
    })
}

const getNamaTopTenAtletAllEvents = () => {
  return usePage().props.topTenAllEvents.map((sport) => {
    return sport.profil.nama
  })
}

const chartMedali = ref(null)
const chartMedaliTop10AllEvents = ref(null)

const formatMoney = (nominal) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(nominal)
}

const renderCharts = (data) =>{
  if (isComponentMounted.value && typeof ApexCharts !== 'undefined'){
    let options = {
      chart: {
        height: "100%",
        maxWidth: "100%",
        type: "line",
        fontFamily: "Inter, sans-serif",
        dropShadow: {
          enabled: false,
        },
        toolbar: {
          show: true,
        },
      },
      tooltip: {
        enabled: true,
        x: {
          show: false,
        },
        y: {
          formatter: function (value) {
            return formatMoney(value)
          },
        },
      },
      dataLabels: {
        enabled: false,
        offsetY: 0,
        textAnchor: "middle",
        formatter: function (value) {
          return formatMoney(value)
        },
      },
      grid: {
        show: true,
        strokeDashArray: 4,
        padding: {
          left: 2,
          right: 2,
          top: -26
        },
      },
      series: [
        {
          name: "Dana Pembinaan",
          data: getTotalPembinaanPerTahun().nominal,
          color: "#1A56DB",
        },
      ],
      legend: {
        show: false
      },
      stroke: {
        curve: 'smooth',
        width: 6,
      },
      xaxis: {
        categories: getTotalPembinaanPerTahun().tahun,
        labels: {
          show: true,
          style: {
            fontFamily: "Inter, sans-serif",
            cssClass: 'text-xs font-normal fill-gray-500 dark:fill-gray-400'
          }
        },
        axisBorder: {
          show: false,
        },
        axisTicks: {
          show: false,
        },
      },
      yaxis: {
        show: false,
      },
    }

    if (document.getElementById("line-chart") && typeof ApexCharts !== 'undefined') {
      chartPembinaan.value = new ApexCharts(document.getElementById("line-chart"), options);
      chartPembinaan.value.render();
    }

    const optionsColumn = {
      colors: ["#1A56DB", "#FDBA8C", "#DDD"],
      series: [
        {
          name: "Emas",
          color: "#e3a00a",
          data: getTotalMedaliPerCabor(data, 'emas'),
        },
        {
          name: "Perak",
          data: getTotalMedaliPerCabor(data, 'perak'),
          color: "#CCCCCC",
        },
        {
          name: "Perunggu",
          data: getTotalMedaliPerCabor(data, 'perunggu'),
          color: "#b43a0f",
        },
      ],
      chart: {
        sparkline: {
          enabled: false,
        },
        type: "bar",
        width: 3000,
        height: 400,
        toolbar: {
          show: true,
        }
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: "100%",
          borderRadiusApplication: "end",
          borderRadius: 6,
          dataLabels: {
            position: "top",
          },
        },
      },
      legend: {
        show: true,
        position: "bottom",
        horizontalAlign: 'canter',
        fontSize: '18px',
        onItemClick: {
          toggleDataSeries: true
        },
        onItemHover: {
          highlightDataSeries: true
        },
      },
      dataLabels: {
        enabled: false,
      },
      tooltip: {
        shared: true,
        intersect: false,
        formatter: function (value) {
          return "" + value
        }
      },
      xaxis: {
        labels: {
          show: true,
          style: {
            fontFamily: "Inter, sans-serif",
            cssClass: 'text-xs font-normal fill-gray-500 dark:fill-gray-400'
          },
          formatter: function(value) {
            return "" + value
          }
        },
        categories: getNamaCabor(),
        axisTicks: {
          show: true,
        },
        axisBorder: {
          show: true,
        },
      },
      yaxis: {
        labels: {
          show: true,
              style: {
            
            fontFamily: "Inter, sans-serif",
            cssClass: 'text-lg font-bold',
        fontSize: '18px',
          }
        }
      },
      grid: {
        show: true,
        strokeDashArray: 4,
        padding: {
          left: 2,
          right: 2,
          top: -20
        },
      },
      fill: {
        opacity: 1,
      }
    }

    if(document.getElementById("column-chart") ) {
        chartMedali.value = new ApexCharts(document.getElementById("column-chart"), optionsColumn);

        chartMedali.value.render();
    }

    const optionsColumnTop10AllEvents = {
      colors: ["#1A56DB", "#FDBA8C", "#DDD"],
      series: [
        {
          name: "Emas",
          color: "#e3a00a",
          data: [
          props.topTenAllEvents[0].medalCounts.emas >= 1 ? props.topTenAllEvents[0].medalCounts.emas : '0',
          props.topTenAllEvents[1].medalCounts.emas >= 1 ? props.topTenAllEvents[1].medalCounts.emas : '0',
          props.topTenAllEvents[2].medalCounts.emas >= 1 ? props.topTenAllEvents[2].medalCounts.emas : '0',
          props.topTenAllEvents[3].medalCounts.emas >= 1 ? props.topTenAllEvents[3].medalCounts.emas : '0',
          props.topTenAllEvents[4].medalCounts.emas >= 1 ? props.topTenAllEvents[4].medalCounts.emas : '0',
          props.topTenAllEvents[5].medalCounts.emas >= 1 ? props.topTenAllEvents[5].medalCounts.emas : '0',
          props.topTenAllEvents[6].medalCounts.emas >= 1 ? props.topTenAllEvents[6].medalCounts.emas : '0',
          props.topTenAllEvents[7].medalCounts.emas >= 1 ? props.topTenAllEvents[7].medalCounts.emas : '0',
          props.topTenAllEvents[8].medalCounts.emas >= 1 ? props.topTenAllEvents[8].medalCounts.emas : '0',
          props.topTenAllEvents[9].medalCounts.emas >= 1 ? props.topTenAllEvents[9].medalCounts.emas : '0',
          ],
        },
        {
          name: "Perak",
          data: [
          props.topTenAllEvents[0].medalCounts.perak >= 1 ? props.topTenAllEvents[0].medalCounts.perak : '0',
          props.topTenAllEvents[1].medalCounts.perak >= 1 ? props.topTenAllEvents[1].medalCounts.perak : '0',
          props.topTenAllEvents[2].medalCounts.perak >= 1 ? props.topTenAllEvents[2].medalCounts.perak : '0',
          props.topTenAllEvents[3].medalCounts.perak >= 1 ? props.topTenAllEvents[3].medalCounts.perak : '0',
          props.topTenAllEvents[4].medalCounts.perak >= 1 ? props.topTenAllEvents[4].medalCounts.perak : '0',
          props.topTenAllEvents[5].medalCounts.perak >= 1 ? props.topTenAllEvents[5].medalCounts.perak : '0',
          props.topTenAllEvents[6].medalCounts.perak >= 1 ? props.topTenAllEvents[6].medalCounts.perak : '0',
          props.topTenAllEvents[7].medalCounts.perak >= 1 ? props.topTenAllEvents[7].medalCounts.perak : '0',
          props.topTenAllEvents[8].medalCounts.perak >= 1 ? props.topTenAllEvents[8].medalCounts.perak : '0',
          props.topTenAllEvents[9].medalCounts.perak >= 1 ? props.topTenAllEvents[9].medalCounts.perak : '0',

          ],
          color: "#CCCCCC",
        },
        {
          name: "Perunggu",
          data: [
          props.topTenAllEvents[0].medalCounts.perunggu >= 1 ? props.topTenAllEvents[0].medalCounts.perunggu : '0',
          props.topTenAllEvents[1].medalCounts.perunggu >= 1 ? props.topTenAllEvents[1].medalCounts.perunggu : '0',
          props.topTenAllEvents[2].medalCounts.perunggu >= 1 ? props.topTenAllEvents[2].medalCounts.perunggu : '0',
          props.topTenAllEvents[3].medalCounts.perunggu >= 1 ? props.topTenAllEvents[3].medalCounts.perunggu : '0',
          props.topTenAllEvents[4].medalCounts.perunggu >= 1 ? props.topTenAllEvents[4].medalCounts.perunggu : '0',
          props.topTenAllEvents[5].medalCounts.perunggu >= 1 ? props.topTenAllEvents[5].medalCounts.perunggu : '0',
          props.topTenAllEvents[6].medalCounts.perunggu >= 1 ? props.topTenAllEvents[6].medalCounts.perunggu : '0',
          props.topTenAllEvents[7].medalCounts.perunggu >= 1 ? props.topTenAllEvents[7].medalCounts.perunggu : '0',
          props.topTenAllEvents[8].medalCounts.perunggu >= 1 ? props.topTenAllEvents[8].medalCounts.perunggu : '0',
          props.topTenAllEvents[9].medalCounts.perunggu >= 1 ? props.topTenAllEvents[9].medalCounts.perunggu : '0',
          ],
          color: "#b43a0f",
        },
      ],
      chart: {
        sparkline: {
          enabled: false,
        },
        type: "bar",
        width: '100%',
        height: 400,
        toolbar: {
          show: true,
        }
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: "100%",
          borderRadiusApplication: "end",
          borderRadius: 6,
          dataLabels: {
            position: "top",
          },
        },
      },
      legend: {
        show: true,
        position: "bottom",
        horizontalAlign: 'center',
        fontSize: '18px',
        onItemClick: {
          toggleDataSeries: true
        },
        onItemHover: {
          highlightDataSeries: true
        },
      },
      dataLabels: {
        enabled: false,
      },
      tooltip: {
        shared: true,
        intersect: false,
        formatter: function (value) {
          return "" + value
        }
      },
      xaxis: {
        labels: {
          show: true,
          style: {
            fontFamily: "Inter, sans-serif",
            cssClass: 'text-xs font-normal fill-gray-500 dark:fill-gray-400'
          },
          formatter: function(value) {
            return "" + value
          }
        },
        categories: getNamaTopTenAtletAllEvents(),
        axisTicks: {
          show: true,
        },
        axisBorder: {
          show: true,
        },
      },
      yaxis: {
        labels: {
          show: true,
              style: {
            
            fontFamily: "Inter, sans-serif",
            cssClass: 'text-lg font-bold',
        fontSize: '18px',
          }
        }
      },
      grid: {
        show: true,
        strokeDashArray: 4,
        padding: {
          left: 2,
          right: 2,
          top: -20
        },
      },
      fill: {
        opacity: 1,
      }
    }

    if(document.getElementById("column-chart-top-10-all-events") ) {
        chartMedaliTop10AllEvents.value = new ApexCharts(document.getElementById("column-chart-top-10-all-events"), optionsColumnTop10AllEvents);

      chartMedaliTop10AllEvents.value.render();
    }

    const getChartOptionsPiePekerjaan = (data) => {
      return {
        series: data.map((pekerjaan) => {
          return pekerjaan.total
        }),
        chart: {
          height: 420,
          width: "100%",
          type: "pie",
        },
        stroke: {
          colors: ["white"],
          lineCap: "",
        },
        plotOptions: {
          pie: {
            labels: {
              show: true,
            },
            size: "100%",
            dataLabels: {
              offset: -25
            }
          },
        },
        labels: pekerjaan.value.map((pekerjaan) => {
          return pekerjaan.nama
        }),
        dataLabels: {
          enabled: true,
          style: {
            fontFamily: "Inter, sans-serif",
          },
        },
        legend: {
          position: "bottom",
          fontFamily: "Inter, sans-serif",
        },
        yaxis: {
          labels: {
            formatter: function (value) {
              return value + " atlet"
            },
          },
        },
        xaxis: {
          labels: {
            formatter: function (value) {
              return value  + "%"
            },
          },
          axisTicks: {
            show: false,
          },
          axisBorder: {
            show: false,
          },
        },
      }
    }

    const getChartOptionsPiePendidikan = (data) => {
      return {
        series: data.map((pendidikan) => {
          return pendidikan.total
        }),
        colors: ["#1C64F2", "#16BDCA", "#9061F9", "#1BAA81", "#1A56DB", "#FDBA8C", "#DDD"],
        chart: {
          height: 420,
          width: "100%",
          type: "pie",
        },
        stroke: {
          colors: ["white"],
          lineCap: "",
        },
        plotOptions: {
          pie: {
            labels: {
              show: true,
            },
            size: "100%",
            dataLabels: {
              offset: -25
            }
          },
        },
        labels: ["SD", "SMP", "SMA", "D3", "S1", "S2", "S3", "Lainnya"],
        dataLabels: {
          enabled: true,
          style: {
            fontFamily: "Inter, sans-serif",
          },
        },
        legend: {
          position: "bottom",
          fontFamily: "Inter, sans-serif",
        },
        yaxis: {
          labels: {
            formatter: function (value) {
              return value + " atlet"
            },
          },
        },
        xaxis: {
          labels: {
            formatter: function (value) {
              return value  + "%"
            },
          },
          axisTicks: {
            show: false,
          },
          axisBorder: {
            show: false,
          },
        },
      }
    }

    const initChart = (labels, series, type, string ) => {
      return {
        series: series,
        chart: {
          height: 320,
          width: "100%",
          type: type,
        },
        stroke: {
          colors: ["transparent"],
          lineCap: "",
        },
        plotOptions: {
          pie: {
            donut: {
              labels: {
                show: true,
                name: {
                  show: true,
                  fontFamily: "Inter, sans-serif",
                  offsetY: 20,
                },
                total: {
                  showAlways: true,
                  show: true,
                  label: string,
                  fontFamily: "Inter, sans-serif",
                  formatter: function (w) {
                    const sum = w.globals.seriesTotals.reduce((a, b) => {
                      return a + b
                    }, 0)
                    return `${sum}`
                  },
                },
                value: {
                  show: true,
                  fontFamily: "Inter, sans-serif",
                  offsetY: -20,
                  formatter: function (value) {
                    return value + " " + string.toLowerCase()
                  },
                },
              },
              size: "80%",
            },
          },
          },
        grid: {
          padding: {
            top: -2,
          },
        },
        labels: labels,
        dataLabels: {
          enabled: false,
        },
        legend: {
          position: "bottom",
          fontFamily: "Inter, sans-serif",
        },
        yaxis: {
          labels: {
            formatter: function (value) {
              return value + " " + string.toLowerCase()
            },
          },
        },
        xaxis: {
          labels: {
            formatter: function (value) {
              return value  + " " + string.toLowerCase()
            },
          },
          axisTicks: {
              show: false,
          },
          axisBorder: {
            show: false,
          },
        },
      }
    }

    const getChartOptionsAtlet = () => {
      return initChart(
        getNamaCabor(),
        getTotalAtletPerCabor(),
        "donut",
        "Atlet"
      )
    }

    const getChartOptionsPelatih = () => {
      return initChart(
        getNamaCabor(),
        getTotalPelatihPerCabor(),
        "donut",
        "Pelatih"
      )
    }

    const getChartOptionsWasit = () => {
      return initChart(
        getNamaCabor(),
        getTotalWasitPerCabor(),
        "donut",
        "Wasit"
      )
    }

    if (document.getElementById("donut-chart-atlet") ) {
      const chart = new ApexCharts(document.getElementById("donut-chart-atlet"), getChartOptionsAtlet());
      chart.render();
    }
    if (document.getElementById("donut-chart-pelatih") ) {
      const chart = new ApexCharts(document.getElementById("donut-chart-pelatih"), getChartOptionsPelatih());
      chart.render();
    }
    if (document.getElementById("donut-chart-wasit") ) {
      const chart = new ApexCharts(document.getElementById("donut-chart-wasit"), getChartOptionsWasit());
      chart.render();
    }

    if (document.getElementById("pendidikan-pie-chart")) {
      const chart = new ApexCharts(document.getElementById("pendidikan-pie-chart"), getChartOptionsPiePendidikan(getPendidikanAtlet()));
      chart.render();
    }

    if (document.getElementById("pekerjaan-pie-chart")) {
      const chart = new ApexCharts(document.getElementById("pekerjaan-pie-chart"), getChartOptionsPiePekerjaan(getPekerjaanAtlet()));
      chart.render();
    }
  }
}

const idCheckedArray = ref([])
const checkedAll = ref(false)
const currentPage = ref(1)
const currentPageTopFive = ref(1)
const perPage = ref(5)
const perPageTopFive = ref(5)
const search = ref('')
const totalFilteredData = ref(0)
const totalFilteredDataTopFive = ref(0)
const perPageItems = ref([5, 10, 25, 50, 100])
const perPageTopFiveItems = ref([5, 10, 25, 50, 100])
const showPage = (page) => {
    perPage.value = page
    currentPage.value = 1
    clearChecked()
}
const onPageChanged = (page) => {
    currentPage.value = page
    clearChecked()
}
const onPageTopFiveChanged = (page) => {
    currentPageTopFive.value = page
    clearChecked()
}

const eventType = ref([])
const eventArray = ref({});
const filterByJenisEvent = (type) => {
    if(!eventType.value.includes(type)){
        eventType.value.push(type)
    }else{
        const index = eventType.value.indexOf(type)
        if (index > -1) {
            eventType.value.splice(index, 1)
        }
    }
}

watch(search, () => {
    currentPage.value = 1
    clearChecked()
})

const clearChecked = () => {
    checkedAll.value = false
    idCheckedArray.value = []

    // const checkboxAll = document.querySelector('#checkbox-all')
    // checkboxAll.checked = false

    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-table-search-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}


const filteredData = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  const end = start + perPage.value
  let data = []
  if (eventType.value.length > 0) {
    data = props.totalMedaliJenisEvent.filter((item) => {
      console.log(item)
            return eventType.value.includes(item.jenis_event)
        })
        totalFilteredData.value = data.length
  } else {
    data = props.totalMedaliJenisEvent
  }
  return data.slice(start, end);
  
});

const filteredTopFive = computed(() => { 
  const start = (currentPageTopFive.value - 1) * perPageTopFive.value
  const end = start + perPageTopFive.value
  let data = [];
  data = topFiveAthlete.value
  return data.slice(start, end)
});

const totalPages = computed(() => {
    if (search.value || eventArray.value.length > 0) {
        return Math.ceil(totalFilteredData.value / perPage.value)
    }else {
        return Math.ceil(props.totalMedaliJenisEvent.length / perPage.value)
    }
})

const totalPagesTopFive = computed(() => {
    if (search.value || eventArray.value.length > 0) {
        return Math.ceil(totalFilteredDataTopFive.value / perPage.value)
    }else {
        return Math.ceil(props.totalMedaliJenisEvent.length / perPage.value)
    }
})

 
</script>
