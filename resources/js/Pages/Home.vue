<template>
    <Head :title="title" />
    <Layout :title="title" >
    <!-- Card Start -->
        <div class="mx-auto max-w-screen-2xl">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">
                <!-- Card Item Start -->
                <div
                    class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">

                    <div class="m-4 flex ">
                        <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                            <img src="/assets/img/dashboard/trophy.png" alt="coach" class="w-22 h-16" />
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
                <div
                    class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">

                    <div class="m-4 flex">
                        <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                            <img src="/assets/img/dashboard/running.png" alt="football" class="w-22 h-16" />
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
                <div
                    class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">

                    <div class="m-4 flex">
                        <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                            <img src="/assets/img/dashboard/coach.png" alt="football" class="w-22 h-16" />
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
                <div
                    class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">
                    <div class="m-4 flex">
                        <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                            <img src="/assets/img/dashboard/mall.png" alt="football" class="w-22 h-16" />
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
                <div
                    class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">
                    <div class="m-4 flex">
                        <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                            <img src="/assets/img/dashboard/referee.png" alt="football" class="w-22 h-16" />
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
                <div
                    class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default">
                    <div class="m-4 flex">
                        <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                            <img src="/assets/img/dashboard/people.png" alt="football" class="w-22 h-16" />
                        </div>

                        <div class="ml-8">
                            <h1 class="font-bold text-3xl text-black">
                                {{administrator.length}}
                            </h1>
                            <Link href="/admin" class="text-sm font-medium">Pengurus</Link>
                        </div>
                    </div>
                </div>
                <!-- Card Item End -->
            </div>
        </div>
        <!-- Card End -->

        <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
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
                    <div v-else class="flex justify-center items-center h-32"> Belum ada data </div>
                </div>
            </div>
            <div
                class="flex justify-center items-center col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-4">

                <div class="max-w-sm w-full bg-white dark:bg-gray-800 p-4 md:p-6">

                    <div class="flex justify-center mb-3">
                        <div class="flex justify-center items-center">
                            <h5 class="text-xl text-center font-bold leading-none text-gray-900 dark:text-white pr-1">Grafik Pelatih per Cabor</h5>
                        </div>
                    </div>


                    <!-- Donut Chart -->
                    <div v-if="coach.length !== 0" class="py-6" id="donut-chart-pelatih"></div>
                    <div v-else class="flex justify-center items-center h-32"> Belum ada data </div>
                </div>

            </div>

            <div
                class="flex justify-center items-center col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-4">


                <div class="max-w-sm w-full bg-white dark:bg-gray-800 p-4 md:p-6">

                    <div class="flex justify-center mb-3">
                        <div class="flex justify-center items-center">
                            <h5 class="text-xl text-center font-bold leading-none text-gray-900 dark:text-white pr-1">Grafik Wasit per Cabor</h5>
                        </div>
                    </div>

                    <!-- Donut Chart -->
                    <div v-if="referee.length !== 0" class="py-6" id="donut-chart-wasit"></div>
                    <div v-else class="flex justify-center items-center h-32"> Belum ada data </div>
                </div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">

            <div
                class="flex justify-center items-center col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-6">
                <div class="max-w-sm w-full bg-white  dark:bg-gray-800 ">

                    <div class="flex justify-center items-center w-full">
                        <div class="flex-col items-center">
                            <div class="flex items-center mb-1">
                                <h5 class="text-center text-xl font-bold leading-none text-gray-900 dark:text-white mr-1">Grafik Atlet berdasarkan Pendidikan</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Line Chart -->
                    <div v-if="athlete.length != 0" class="py-6" id="pendidikan-pie-chart"></div>
                    <div v-else class="flex justify-center items-center h-32"> Belum ada data </div>
                </div>
            </div>

            <div
                class="flex justify-center items-center col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-6">
                <div class="max-w-sm w-full bg-white  dark:bg-gray-800 ">

                    <div class="flex justify-center items-center w-full">
                        <div class="flex-col items-center">
                            <div class="flex items-center mb-1">
                                <h5 class="text-xl text-center font-bold leading-none text-gray-900 dark:text-white mr-1">Grafik Atlet berdasarkan Pekerjaan</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Line Chart -->
                    <div v-if="athlete.length != 0" class="py-6" id="pekerjaan-pie-chart"></div>
                    <div v-else class="flex justify-center items-center h-32"> Belum ada data </div>
                </div>
            </div>

        </div>
        <div
            class="mt-8 col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-8">
            <div class="p-8 w-full bg-white dark:bg-gray-800 ">

                <div class="mb-4 flex justify-center items-center w-full">
                    <div class="flex-col items-center">
                        <div class="flex items-center mb-1">
                            <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white mr-1">Data Dana Pembinaan {{ selectedCabor.nama ? `Cabor ` + selectedCabor.nama : `Seluruh Cabor` }} </h5>
                        </div>
                    </div>
                </div>
                    <div class="flex justify-between mb-5">
                        <div class="grid gap-4 grid-cols-2">
                            <div>
                                <h5 class="inline-flex items-center text-gray-500 dark:text-gray-400 leading-none font-normal mb-2">Total Pembinaan
                                    <div data-popover id="clicks-info" role="tooltip" class="absolute z-10 invisible inline-block text-sm text-gray-500 transition-opacity duration-300 bg-white border border-gray-200 rounded-lg shadow-sm opacity-0 w-72 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400">
                                    </div>
                                </h5>
                                <p class="text-gray-900 dark:text-white text-2xl leading-none font-bold">{{ formatMoney(totalPembinaanPerCabor) }}</p>
                            </div>
                        </div>
                        <!-- - TODO:  <19-12-23, filter pembinaan percabor> - -->

                        <div>
                            <button id="dropdownDefaultButton"
                                data-dropdown-toggle="lastDaysdropdown"
                                data-dropdown-placement="bottom" type="button" class="px-3 py-2 inline-flex items-center text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Pilih cabor

                                <svg class="w-2.5 h-2.5 ml-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                                </svg>
                            </button>
                            <div id="lastDaysdropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
                                <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton">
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
                      id="line-chart">
                    </div>
                    <div
                    v-if="chartKosongCabor" class="flex justify-center items-center h-32"> Belum ada data pembinaan </div>

                    <!-- <div class="grid grid-cols-1 items-center border-gray-200 border-t dark:border-gray-700 justify-between mt-2.5"> -->
                    <!--     <div class="pt-5"> -->
                    <!--         <a href="#" class="px-5 py-2.5 text-sm font-medium text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"> -->
                    <!--             <IconFileDescription class="w-4 h-4 mr-2.5" /> -->
                    <!--             View full report -->
                    <!--         </a> -->
                    <!--     </div> -->
                    <!-- </div> -->
                </div>

            </div>
        <div
            class="mt-8 col-span-12 rounded-lg shadow bg-white py-6  xl:col-span-8">
            <div class="p-8 w-full bg-white dark:bg-gray-800 ">

                <div class="flex justify-center items-center w-full">
                    <div class="flex-col items-center">
                        <div class="flex items-center mb-1">
                            <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white mr-1">Data Perolehan Medali Cabor pada Event {{selectedEvent.nama ? selectedEvent.nama : recentEvent.nama ?? '-'}}</h5>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 items-center border-gray-200 border-b dark:border-gray-700 justify-between">
                    <div class="flex justify-between items-center pt-5">
                        <!-- - TODO:  <05-12-23, > - -->
                        <button
                            id="dropdownSearchButton"
                            data-dropdown-toggle="dropdownSearch"
                            data-dropdown-placement="bottom"
                            class="mb-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">
                            Pilih Event
                            <IconChevronDown class=""/>
                        </button>

                        <!-- Dropdown menu -->
                        <div id="dropdownSearch" class="z-10 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                            <div class="p-3">
                                <label for="input-group-search" class="sr-only">Cari</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                        <IconSearch class="w-4 h-4 text-gray-500 dark:text-gray-400" />
                                    </div>
                                    <input v-model="cariEvent" type="text" id="input-group-search" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari event">
                                </div>
                            </div>
                            <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownSearchButton">
                                <li>
                                    <div v-if="filteredEvent.length != 0" v-for="event in filteredEvent" class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                        <button @click="setEvent(event)" class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">
                                            {{event.nama}}
                                        </button>
                                    </div>
                                    <div v-else class="flex h-32 justify-center items-center">
                                        Belum ada event
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- - TODO:  <04-12-23, column chart perolehan medali belum > - -->
                <div v-show="!chartKosong" id="column-chart" class="mt-10"></div>
                <div class="flex justify-center items-center mt-6" v-if="chartKosong">Tidak ada data perolehan</div>


            </div>

        </div>
        <div class="grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
            <div class="mt-4 col-span-12 xl:col-span-7 text-center">
                <div
                    class="rounded-lg shadow bg-white px-5 pt-6 pb-2.5 sm:px-7.5 xl:pb-1">
                    <h4 class="text-xl font-bold text-black dark:text-white">
                        Top 5 Atlet Berprestasi berdasarkan Cabor pada {{selectedEvent.nama ? `Event ` + selectedEvent.nama : `Seluruh Event`}}
                    </h4>
<div class="grid grid-cols-1 items-center border-gray-200 border-b dark:border-gray-700 justify-between">
                    <div class="flex justify-between items-center pt-5">
                        <!-- - TODO:  <06-12-23, filter by cabor> - -->
                        <!-- Button -->
                        <!-- <button -->
                        <!--     id="dropdownSearchButton1" -->
                        <!--     data-dropdown-toggle="dropdownSearch1" -->
                        <!--     data-dropdown-placement="bottom" -->
                        <!--     class="mb-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button"> -->
                        <!--     Filter cabor -->
                        <!--     <IconChevronDown class=""/> -->
                        <!-- </button> -->

                        <!-- Dropdown menu -->
                        <!-- <div id="dropdownSearch1" class="z-10 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700"> -->
                        <!--     <div class="p-3"> -->
                        <!--         <label for="input-group-search" class="sr-only">Cari</label> -->
                        <!--         <div class="relative"> -->
                        <!--             <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none"> -->
                        <!--                 <IconSearch class="w-4 h-4 text-gray-500 dark:text-gray-400" /> -->
                        <!--             </div> -->
                        <!--             <input v-model="filterCabor" type="text" id="input-group-search" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari event"> -->
                        <!--         </div> -->
                        <!--     </div> -->
                        <!--     <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownSearchButton"> -->
                        <!--         <li> -->
                        <!--             <div v-for="sport in filteredCabor" class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600"> -->
                        <!--                 <button @click="changeCabor(sport)" class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300"> -->
                        <!--                     {{sport.nama}} -->
                        <!--                 </button> -->
                        <!--             </div> -->
                        <!--         </li> -->
                        <!--     </ul> -->
                        <!-- </div> -->
                    </div>
                </div>
                    <div class="mt-8 flex flex-col">
                        <div class="grid grid-cols-8 rounded-sm bg-gray-2 dark:bg-meta-4 sm:grid-cols-8">
                            <div class="p-2.5 xl:p-5 col-span-3">
                                <h5 class="text-sm font-medium uppercase xsm:text-base">Nama</h5>
                            </div>
                            <div class="p-2.5 text-center col-span-2 xl:p-5">
                                <h5 class="text-sm font-medium uppercase xsm:text-base">Cabang Olahraga</h5>
                            </div>
                            <div class="p-2.5 text-center xl:p-5">
                                <h5 class="text-sm font-medium uppercase xsm:text-base">Emas</h5>
                            </div>
                            <div class="hidden p-2.5 text-center sm:block xl:p-5">
                                <h5 class="text-sm font-medium uppercase xsm:text-base">Perak</h5>
                            </div>
                            <div class="hidden p-2.5 text-center sm:block xl:p-5">
                                <h5 class="text-sm font-medium uppercase xsm:text-base">Perunggu</h5>
                            </div>
                        </div>
                        <div v-for="top in topFiveAthlete" :key="top.id"
                            class="grid grid-cols-8 border-b border-stroke dark:border-strokedark sm:grid-cols-8"
                            :class="{'border-b-0': top.id === topFiveAthlete[topFiveAthlete.length - 1].id}"
                            >
                            <Link
                                :href="`/athlete/detail/${top.id}`"
                                class="grid grid-cols-8 col-span-8 p-2 font-medium rounded-md hover:bg-gray-100 hover:text-black"
                            >
                            <div class="flex items-center col-span-3 gap-3 p-2.5 xl:p-5">
                                <div class="flex-shrink-0">
                                    <img :src="top.profil.foto_image" alt="football" class="w-22 h-16" />
                                </div>
                            <p class="hidden font-medium sm:block">
                                {{top.profil.nama}}
                            </p>
                            </div>

                            <div class="flex items-center col-span-2 justify-center p-2.5 xl:p-5">
                                <p class="font-bold ">{{top.cabor.nama}}</p>
                            </div>

                            <div class="flex items-center justify-center p-2.5 xl:p-5">
                                <p class="font-bold text-meta-3 text-yellow-400">{{top.medalCounts.emas ?? 0}}</p>
                            </div>

                            <div class="hidden items-center justify-center p-2.5 sm:flex xl:p-5">
                                <p class="font-bold text-sky-400">{{top.medalCounts.perak ?? 0}}</p>
                            </div>

                            <div class="hidden items-center justify-center p-2.5 sm:flex xl:p-5">
                                <p class="font-bold text-orange-500">{{top.medalCounts.perunggu ?? 0}}</p>
                            </div>
                            </Link>
                        </div>
                        <div v-if="topFiveAthlete.length === 0" class="flex justify-center items-center h-32">
                            Belum ada data
                        </div>

                    </div>
                </div>
            </div>
            <div class="mt-10 col-span-12 xl:col-span-5">
                <div class=" max-w-3xl mx-auto text-center">
                    <h4 class="mb-6 text-xl font-bold text-black dark:text-white">
                        Event mendatang
                    </h4>

                    <div class="mt-4">
                        <Link href="/event"
                        class="inline-flex items-center text-lg font-medium text-primary-600 hover:underline dark:text-primary-500">
                        Lihat seluruh event
                        <IconArrowRight class="w-4 h-4 ml-1" />
                        </Link>
                    </div>
                </div>

                <div v-if="event.length !== 0" class="flow-root max-w-3xl mx-auto mt-8 sm:mt-12 lg:mt-16">
                    <div class="-my-4 divide-y divide-gray-200 dark:divide-gray-700">
                        <div v-for="ev in event" :key="ev.id" class="flex flex-col gap-2 py-4 sm:gap-6 sm:flex-row sm:items-center">
                            <img :src="ev.foto" alt="event" class="w-22 h-16" />
                            <p class="w-48 text-lg font-normal text-gray-500 sm:text-right dark:text-gray-400 shrink-0">
                            {{formatDate(ev.tanggal_mulai)}} - {{formatDate(ev.tanggal_selesai)}}
                            </p>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                {{ev.nama}}
                            </h3>
                        </div>
                    </div>
                </div>
                <div v-else>
                    <div class="flex justify-center items-center h-32">
                        Belum ada data
                    </div>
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
import {IconChevronDown} from '@tabler/icons-vue';
import {IconSearch} from '@tabler/icons-vue';
import axios from 'axios';
import {IconFileDescription} from '@tabler/icons-vue';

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
  sportsAdministrator: Array,
  // topFiveAthlete: Object,
  // prestasi: Array,
  totalMedali: Object,
  allEvent: Object,
  recentEvent: Object,
  pembinaanPerTahun: Array,
  totalPembinaan: Number,
  cabor: Array,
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
            console.log(response.data)
            topFiveAthlete.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}
const getTopFiveAthlete = (event_id) =>{
    axios.get(`/getTopFive/${event_id}`)
        .then((response) => {
            console.log(response.data)
            topFiveAthlete.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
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

const totalPembinaanPerCabor = ref(0)

const setCabor = (cabor) =>{
  axios.get(`/getTotalPembinaanPerCabor/${cabor.id}`)
      .then((response) => {
          selectedCabor.value = cabor
          console.log(response.data)
          if (response.data.length == 0 ) {
              chartKosongCabor.value = true
          }else{
              chartKosongCabor.value = false
          }

          totalPembinaanPerCabor.value = response.data.reduce((total, pembinaan) => {
              return total + pembinaan.nominal
          }, 0)

          console.log(totalPembinaanPerCabor.value)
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

        console.log(totalPendidikan)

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
        console.log(atlet.profil.pekerjaan === pekerjaan.nama)
            return atlet.profil.pekerjaan === pekerjaan.nama
        }).length

        return {
            ...pekerjaan,
            total: totalPekerjaan,
        }
    })

    return data



    // return usePage().props.athlete.forEach((atlet) => {
    //     const pekerjaanAtlet = atlet.profil.pekerjaan
    //     const isExist = pekerjaan.value.find((pekerjaan) => {
    //         return pekerjaan.nama === pekerjaanAtlet
    //     })
    //
    //     if (isExist) {
    //         isExist.total += 1
    //     } else {
    //         pekerjaan.value.push({
    //             nama: pekerjaanAtlet,
    //             total: 1,
    //         })
    //     }
    // })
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

console.log(getTotalPembinaanPerTahun())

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

const chartMedali = ref(null)

const formatMoney = (nominal) => {
    console.log(nominal)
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
      stroke: {
        width: 6,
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
        curve: 'smooth'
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
          color: "#FDBA8C",
          data: getTotalMedaliPerCabor(data, 'emas'),
        },
        {
          name: "Perak",
          data: getTotalMedaliPerCabor(data, 'perak'),
          color: "#16BDCA",
        },
        {
          name: "Perunggu",
          data: getTotalMedaliPerCabor(data, 'perunggu'),
          color: "#9061F9",
        },
      ],
      chart: {
        sparkline: {
          enabled: false,
        },
        type: "bar",
        width: "100%",
        height: 800,
        toolbar: {
          show: true,
        }
      },
      fill: {
        opacity: 1,
      },
      plotOptions: {
        bar: {
          horizontal: true,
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
            cssClass: 'text-lg font-bold'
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
</script>
