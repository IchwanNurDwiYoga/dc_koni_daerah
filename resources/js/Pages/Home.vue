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
                <!-- <div -->
                <!--     class="rounded-lg shadow bg-white py-6 px-7.5 shadow-default"> -->
                <!--     <div class="m-4 flex"> -->
                <!--         <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4"> -->
                <!--             <img src="/assets/img/dashboard/gold.png" alt="football" class="w-22 h-16" /> -->
                <!--         </div> -->
                <!---->
                <!--         <div class="ml-8"> -->
                <!--             <h1 class="font-bold text-3xl text-black"> -->
                <!--                 3 -->
                <!--             </h1> -->
                <!--             <span class="text-sm font-medium">Prestasi</span> -->
                <!--         </div> -->
                <!--     </div> -->
                <!-- </div> -->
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
                            <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white pr-1">Grafik Pelatih per Cabor</h5>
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
                            <h5 class="text-xl font-bold leading-none text-gray-900 dark:text-white pr-1">Grafik Wasit per Cabor</h5>
                        </div>
                    </div>

                    <!-- Donut Chart -->
                    <div v-if="referee.length !== 0" class="py-6" id="donut-chart-wasit"></div>
                    <div v-else class="flex justify-center items-center h-32"> Belum ada data </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
            <div class="mt-4 col-span-12 xl:col-span-7 text-center">
                <div
                    class="rounded-lg shadow bg-white px-5 pt-6 pb-2.5 sm:px-7.5 xl:pb-1">
                    <h4 class="mb-6 text-xl font-bold text-black dark:text-white">
                        Top 5 Atlet Berprestasi
                    </h4>

                    <div class="flex flex-col">
                        <div class="grid grid-cols-3 rounded-sm bg-gray-2 dark:bg-meta-4 sm:grid-cols-5">
                            <div class="p-2.5 xl:p-5">
                                <h5 class="text-sm font-medium uppercase xsm:text-base">Nama</h5>
                            </div>
                            <div class="p-2.5 text-center xl:p-5">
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
                            class="grid grid-cols-3 border-b border-stroke dark:border-strokedark sm:grid-cols-5"
                            :class="{'border-b-0': top.id === topFiveAthlete[topFiveAthlete.length - 1].id}"
                            >
                            <div class="flex items-center gap-3 p-2.5 xl:p-5">
                                <div class="flex-shrink-0">
                                    <img src="/assets/img/atlet/1696575980.png" alt="football" class="w-22 h-16" />
                                </div>
                                <p class="hidden font-medium sm:block">
                                {{top.atlet.nama}}
                                </p>
                            </div>

                            <div class="flex items-center justify-center p-2.5 xl:p-5">
                                <p class="font-bold ">{{top.atlet.cabor.nama}}</p>
                            </div>

                            <div class="flex items-center justify-center p-2.5 xl:p-5">
                                <p class="font-bold text-meta-3 text-yellow-400">{{top.emas}}</p>
                            </div>

                            <div class="hidden items-center justify-center p-2.5 sm:flex xl:p-5">
                                <p class="font-bold text-sky-400">{{top.perak}}</p>
                            </div>

                            <div class="hidden items-center justify-center p-2.5 sm:flex xl:p-5">
                                <p class="font-bold text-meta-5">{{top.perunggu}}</p>
                            </div>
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
    import { computed, onMounted, ref } from 'vue'
    import { Head, Link, usePage } from '@inertiajs/vue3'
    import ApexCharts from 'apexcharts'
    import {IconArrowRight} from '@tabler/icons-vue';
    import { initFlowbite } from 'flowbite';

    const title = computed(() => 'Dashboard')

    const isComponentMounted = ref(false)

    defineProps({
        sports: Array,
        event: Array,
        athlete: Array,
        coach: Array,
        referee: Array,
        venue: Array,
        administrator: Array,
        sportsAdministrator: Array,
        topFiveAthlete: Array,
    })

    onMounted(() => {
        initFlowbite()
        isComponentMounted.value = true
        renderCharts()
    })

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

    const renderCharts = () =>{
        if (isComponentMounted.value && typeof ApexCharts !== 'undefined'){

        const initChart = (labels, series, type ) => {
            return {
              series: series,
              chart: {
                height: 320,
                width: "100%",
                type: "donut",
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
                        label: type,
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
                          return value + " " + type.toLowerCase()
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
                    return value + " " + type.toLowerCase()
                  },
                },
              },
              xaxis: {
                labels: {
                  formatter: function (value) {
                    return value  + " " + type.toLowerCase()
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
                    "Atlet"
                )
          }

        const getChartOptionsPelatih = () => {
                return initChart(
                    getNamaCabor(),
                    getTotalPelatihPerCabor(),
                    "Pelatih"
                )
          }

        const getChartOptionsWasit = () => {
                return initChart(
                    getNamaCabor(),
                    getTotalWasitPerCabor(),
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
        }

    }

</script>
