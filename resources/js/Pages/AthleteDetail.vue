<script setup>
import { Head, router, usePage, Link } from '@inertiajs/vue3';
import { ref, computed, reactive, onMounted } from 'vue';
import Layout from '../Layouts/App.vue'
import Pagination from './Pagination.vue';
import { initFlowbite } from 'flowbite';
import {
    IconFileDescription,
    IconClipboardHeart,
    IconPlus,
    IconX,
IconChevronDown
} from '@tabler/icons-vue';
import {IconInfoCircle, IconDownload} from '@tabler/icons-vue';
import {IconHeartRateMonitor} from '@tabler/icons-vue';
import ApexCharts from 'apexcharts';
import {IconBusinessplan} from '@tabler/icons-vue';
import {IconUserPlus} from '@tabler/icons-vue';
import axios from 'axios';

const title = 'Detail Atlet'

const totalPages = computed(() => {
    return Math.ceil(usePage().props.prestasi.length / perPage.value)
})

const totalPagesDiklat = computed(() => {
    return Math.ceil(usePage().props.diklat.length / perPageDiklat.value)
})

const totalPagesPemeriksaanFisik = computed(() => {
    return Math.ceil(usePage().props.pemeriksaanFisik.length / perPagePemeriksaanFisik.value)
})


const onPageChanged = (page) => {
    currentPage.value = page
}
const onPageChangedDiklat = (page) => {
    currentPageDiklat.value = page
}
const onPageChangedPemeriksaanFisik = (page) => {
    currentPagePemeriksaanFisik.value = page
}
const perPage = ref(5)
const currentPage = ref(1)

const perPageDiklat = ref(5)
const currentPageDiklat = ref(1)

const perPagePemeriksaanFisik = ref(5)
const currentPagePemeriksaanFisik = ref(1)

const isComponentMounted = ref(false)

onMounted(() => {
    initFlowbite()
    isComponentMounted.value = true
    renderCharts()
})

const filteredPrestasiData = computed(() => {
    const data = usePage().props.prestasi
    const start = (currentPage.value - 1) * perPage.value
    const end = currentPage.value * perPage.value
    return data.slice(start, end)
})

const filteredDiklatData = computed(() => {
    const data = usePage().props.diklat
    const start = (currentPage.value - 1) * perPage.value
    const end = currentPage.value * perPage.value
    return data.slice(start, end)
})
const filteredPemeriksaanFisikData = computed(() => {
    const data = usePage().props.pemeriksaanFisik
    const start = (currentPage.value - 1) * perPage.value
    const end = currentPage.value * perPage.value
    return data.slice(start, end)
})

const props = defineProps({
    data: Object,
    event: Object,
    prestasi: Object,
    pelatih: Object,
    cabor: Object,
    nomorPertandingan: Object,
    fase: Object,
    pembinaan: Array,
    monitoring: Array,
    diklat: Array,
    pemeriksaanFisik: Object
})

const selectedData = ref(null)
const isKtpShowed = ref(false)
const modal = ref(null)
const form = reactive({
    event: '',
    cabor: '',
    nomor_pertandingan: '',
    fase: '',
    medali: '',
    atlet_id: '',
})



const eventSelected = ref('')
const caborSelected = ref('')
const nomorPertandingan = ref([])
const eventNama = ref('')
const caborNama = ref('')
const nomorPertandinganNama = ref('')
const faseNama = ref('')
const atlet = ref([])
const selectedAtlet = ref([])


const selectedEventNama = ref('')
const selectedCaborNama = ref('')
const selectedNomorPertandinganNama = ref('')
const selectedFaseNama = ref('')
const selectedAtletNama = ref([])

const changeEvent = (event, item) => {
    // dont submit form when button click changeEvent
    event.preventDefault()

    eventSelected.value = item.id
    form.event = item.id
    eventNama.value = item.nama
    form.cabor = props.data.cabor_id
    caborSelected.value = ''
    caborNama.value = ''
    form.nomor_pertandingan = ''
    nomorPertandingan.value = ''
    nomorPertandinganNama.value = ''
    form.fase = ''
    faseNama.value = ''
    form.medali = ''
    form.atlet_id = [props.data.id]

    // close dropdown
    const dropdown = document.querySelector('#dropdownSearch1')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

    axios.get(`/getNomorPertandingan/${eventSelected.value}/${props.data.cabor_id}`)
        .then((response) => {
            nomorPertandingan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options)
}

const changeCabor = (event,item) => {
    event.preventDefault()
    caborSelected.value = item.id
    form.cabor = item.id
    caborNama.value = item.nama
    form.nomor_pertandingan = ''
    nomorPertandingan.value = ''
    nomorPertandinganNama.value = ''
    form.fase = ''
    faseNama.value = ''
    form.medali = ''
    form.atlet_id = ''

    // remove all checked checkbox-atlet
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })

    const dropdown = document.querySelector('#dropdownSearch2')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')
    axios.get(`/getNomorPertandingan/${eventSelected.value}/${caborSelected.value}`)
        .then((response) => {
            nomorPertandingan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

    axios.get(`/getAtlet/${caborSelected.value}`)
        .then((response) => {
            atlet.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })

}

const getAtletAwarded = (atlet_id) => {
    selectedAtletNama.value = []
    for(let i = 0; i < atlet_id.length; i++){
        axios.get(`/getAtletAwarded/${atlet_id[i]}`)
            .then((response) => {
                selectedAtletNama.value.push(response.data[0])
            })
            .catch((error) => {
                console.log(error)
            })
    }
}

const formatMoney = (nominal) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(nominal)
}

const resetAtlet = (event) => {
    event.preventDefault()
    form.atlet_id = ''
    selectedAtlet.value = []
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        checkbox.checked = false
    })
}

const addAtlet = (event) => {
    event.preventDefault()
    const dropdown = document.querySelector('#dropdownSearch3')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

    // get all checked checkbox-atlet and push to array
    const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
    checkboxes.forEach((checkbox) => {
        if(checkbox.checked){
            selectedAtlet.value.push(parseInt(checkbox.id.split('-')[2]))
        }
    })
    form.atlet_id = selectedAtlet.value
}

const cariEvent = ref('')
const cariCabor = ref('')
const cariAtlet = ref('')

const filteredAtlet = computed(() => {
    return atlet.value.filter((item) => {
        return item.profil.nama.toLowerCase().includes(cariAtlet.value.toLowerCase())
    })
})


const filteredCabor = computed(() => {
    return props.cabor.filter((item) => {
        return item.nama.toLowerCase().includes(cariCabor.value.toLowerCase())
    })
})


const filteredEvent = computed(() => {
    return props.event.filter((item) => {
        return item.nama.toLowerCase().includes(cariEvent.value.toLowerCase())
    })
})



const initModal = (targetEl) => {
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
    selectedData.value = field
    const targetEl = document.querySelector('#delete-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const deleteData = (id) => {
    router.delete(`/achievement/${id}`,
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


const getTotalPembinaanPerTahun = () => {
    const tahun = props.pembinaan.map((item) => {
        return item.tahun
    })
    const total = props.pembinaan.map((item) => {
        return item.nominal
    })

    // urutkan tahun dari yang terkecil
    // tahun.sort((a, b) => a - b)

    return {
        tahun,
        total
    }
}

const renderCharts = () =>{
  if (isComponentMounted.value && typeof ApexCharts !== 'undefined'){
    let optionsDana = {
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
            formatter: function (seriesName) {
              return formatMoney(seriesName);
            },
        },
      },
      dataLabels: {
        enabled: false,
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
          name: "Pembinaan",
          data: getTotalPembinaanPerTahun().total,
          color: "#7E3AF2",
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

    if (document.getElementById("line-chart")) {
      const chart = new ApexCharts(document.getElementById("line-chart"), optionsDana);
      chart.render();
    }

    const options = {
          colors: ["#1A56DB", "#FDBA8C"],
          series: [
            {
              name: "Emas",
              color: "#FFDF00",
              data: props.monitoring[0],
            },
            {
              name: "Perak",
              color: "#a3a4a8",
              data: props.monitoring[1],
            },
            {
              name: "Perunggu",
              color: "#b2511f",
              data: props.monitoring[2],
            },
          ],
          chart: {
            type: "bar",
            height: "320px",
            fontFamily: "Inter, sans-serif",
            toolbar: {
              show: false,
            },
          },
          plotOptions: {
            bar: {
              horizontal: false,
              columnWidth: "70%",
              borderRadiusApplication: "end",
              borderRadius: 8,
            },
          },
          tooltip: {
            shared: true,
            intersect: false,
            style: {
              fontFamily: "Inter, sans-serif",
            },
          },
          states: {
            hover: {
              filter: {
                type: "darken",
                value: 1,
              },
            },
          },
          stroke: {
            show: true,
            width: 0,
            colors: ["transparent"],
          },
          grid: {
            show: false,
            strokeDashArray: 4,
            padding: {
              left: 2,
              right: 2,
              top: -14
            },
          },
          dataLabels: {
            enabled: false,
          },
          legend: {
            show: false,
          },
          xaxis: {
            floating: false,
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
          fill: {
            opacity: 1,
          },
        }

        if(document.getElementById("column-chart")) {
          const chart = new ApexCharts(document.getElementById("column-chart"), options);
          chart.render();
        }
  }
}

const closeModal = () => {
    modal.value.hide()
    if (Object.keys(form).length > 0) {
        Object.keys(form).forEach((key) => {
            form[key] = ''
        })
    }
}
function submitData(){
    router.post('/achievement', form,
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
<template>
    <Head :title="`${title} - ${data.profil.nama}`" />
        <Layout :title="`${title} - ${data.profil.nama}`">
            <div class="container mx-auto my-5 p-5">
                <div class="md:flex no-wrap md:-mx-2 ">
                    <!-- Left Side -->
                    <div class="w-full md:w-3/12 md:mx-2">
                        <!-- Profile Card -->
                        <div class="bg-white p-3 border-t-4 border-sky-400">
                            <div class="image overflow-hidden">
                                <img class="h-auto w-full mx-auto"
                                :src="data.profil.foto_image"
                                :alt="data.profil.nama">
                            </div>
                            <h1 class="text-gray-900 font-bold text-xl leading-8 mt-4 mb-6 my-1">{{data.profil.nama}}</h1>
                            <div>
                                <!-- <h3 class="text-gray-600 font-lg text-semibold leading-6">{{data.cabor.nama}}</h3> -->
                                <img :src="data.cabor.foto_image" :alt="data.cabor.nama" class="h-auto w-full mt-6">
                            </div>
                            <p class="mt-10 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6">
                                {{data.cabor.nama}}
                            </p>
                            <p class="mt-6 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6">
                                Pelatih :
                                <!-- {{ pelatih.profil.nama }} -->
                            </p>
                            <div
                                v-for="pel in pelatih"
                                class="mt-1 text-sm text-gray-500 hover:text-gray-600 leading-6"
                                >
                                <Link
                                    :href="`/coach/detail/${pel.id}`"
                                    >
                                    <p>
                                        - {{pel.profil.nama}}
                                    </p>
                                </Link>
                            </div>
                            <ul
                                class="bg-gray-100 text-gray-600 hover:text-gray-700 hover:shadow py-2 px-3 mt-10 divide-y rounded shadow-sm">
                                <li class="flex items-center py-3">
                                    <span>Status</span>
                                    <span class="ml-auto">
                                        <span
                                            v-if="data.is_aktif"
                                            class="bg-sky-500 py-1 px-2 rounded text-white text-sm">
                                            Aktif
                                        </span>
                                        <span
                                            v-else
                                            class="bg-red-500 py-1 px-2 rounded text-white text-sm">
                                            Tidak Aktif
                                        </span>
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <!-- End of profile card -->
                        <div class="my-4"></div>
                    </div>
                    <!-- Right Side -->
                    <div class="w-full md:w-9/12 mx-2 h-64">
                        <!-- Profile tab -->
                        <!-- About Section -->
                        <div class="bg-white p-3 shadow-sm rounded-sm">
                            <div class="flex items-center space-x-2 font-semibold text-gray-900 leading-8">
                                <span clas="text-green-500">
                                    <svg class="h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </span>
                                <span class="tracking-wide">Biodata</span>
                            </div>
                            <div class="text-gray-700">
                                <div class="grid md:grid-cols-2 text-sm">
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Nama Lengkap</div>
                                        <div class="px-4 py-2">{{data.profil.nama}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">NIK</div>
                                        <div class="px-4 py-2">{{data.profil.nik}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Nomor Kartu Keluarga</div>
                                        <div class="px-4 py-2">{{data.profil.no_kk}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Jenis Kelamin</div>
                                        <div class="px-4 py-2">{{data.profil.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Nomor HP</div>
                                        <div class="px-4 py-2">{{ data.profil.nomor_hp }}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Email</div>
                                        <div class="px-4 py-2">
                                            <a class="text-blue-800" :href="`mailto:${data.profil.email}`">{{data.profil.email}}</a>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Kabupaten</div>
                                        <div class="px-4 py-2">{{data.profil.kabupaten}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Provinsi</div>
                                        <div class="px-4 py-2">{{data.profil.provinsi}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Alamat Lengkap</div>
                                        <div class="px-4 py-2">{{data.profil.alamat}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Status</div>
                                        <div class="px-4 py-2">{{data.profil.status}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Pekerjaan</div>
                                        <div class="px-4 py-2">{{data.profil.pekerjaan}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Tanggal Lahir</div>
                                        <div class="px-4 py-2">{{data.profil.tanggal_lahir}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Tempat Lahir</div>
                                        <div class="px-4 py-2">{{data.profil.tempat_lahir}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Tinggi Badan</div>
                                        <div class="px-4 py-2">{{data.profil.tinggi}} cm</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Berat Badan</div>
                                        <div class="px-4 py-2">{{data.profil.berat}} kg</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Kondisi Kesehatan</div>
                                        <div class="px-4 py-2">{{data.kondisi_kesehatan}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Pendidikan terakhir</div>
                                        <div class="px-4 py-2">{{data.profil.pendidikan_terakhir}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Golongan Darah</div>
                                        <div class="px-4 py-2">{{data.profil.golongan_darah}}</div>
                                    </div>
                                </div>
                            </div>
                            <button
                                class="block w-full text-sky-700 text-sm font-semibold rounded-lg hover:bg-gray-100 focus:outline-none focus:shadow-outline focus:bg-gray-100 hover:shadow-xs p-3 my-4"
                                @click="isKtpShowed = !isKtpShowed"
                                >
                                Tampilkan KTP
                            </button>
                            <div v-if="isKtpShowed" class="flex justify-center">
                                <img :src="data.profil.foto_ktp_image" :alt="data.profil.nik" class="h-auto">
                            </div>
                        </div>
                        <!-- End of about section -->

                        <div class="my-4"></div>

                        <!-- - TODO:  <04-12-23, Belum fix untuk tambah prestasi> - -->
                        <!-- Experience and education -->
                        <div class="bg-white p-3 shadow-sm rounded-sm">
                            <div class="grid grid-cols-6">
                                <div class="xl:col-span-8 col-span-8 grid grid-cols-6">
                                    <div class="col-span-5 flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                        <span clas="text-green-500">
                                            <IconFileDescription />
                                        </span>
                                        <span class="tracking-wide">Prestasi</span>
                                    </div>
                                    <!-- <div class="flex items-center justify-center space-x-2 font-semibold text-gray-900 leading-8 mb-3"> -->
                                    <!--     <button -->
                                    <!--         @click="createModal" -->
                                    <!--         type="button" -->
                                    <!--         id="create-product-button" -->
                                    <!--         > -->
                                    <!--         <IconPlus class="w-4 h-4 mr-1.5" /> -->
                                    <!--     </button> -->
                                    <!-- </div> -->
                                    <div class="col-span-6 overflow-x-auto" v-if="filteredPrestasiData != 0">
                                        <table class="m-auto w-full">
                                            <thead class="border-b">
                                                <tr>
                                                    <th class="px-4 py-2">Event</th>
                                                    <th class="px-4 py-2">Jenis Event</th>
                                                    <th class="px-4 py-2">Cabor</th>
                                                    <th class="px-4 py-2">Sport Gender</th>
                                                    <th class="px-4 py-2">Nomor Pertandingan</th>
                                                    <th class="px-4 py-2">Fase</th>
                                                    <th class="px-4 py-2">Medali</th>
                                                    <!-- <th class="px-4 py-2">Aksi</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- TODO prestasi -->
                                                <tr v-for="prestasi in filteredPrestasiData" :key="prestasi.id">
                                                    <td class="border-b px-4 py-2">{{prestasi.event.nama}}</td>
                                                    <td class="border-b px-4 py-2">{{prestasi.event.jenis}}</td>
                                                    <td class="border-b px-4 py-2">{{prestasi.cabor.nama}}</td>
                                                    <td class="border-b px-4 py-2">{{prestasi.nomor_pertandingan.gender}}</td>
                                                    <td class="border-b px-4 py-2">{{prestasi.nomor_pertandingan.nomor}}</td>
                                                    <td class="border-b px-4 py-2">{{prestasi.fase.fase}}</td>
                                                    <td class="border-b px-4 py-2">{{prestasi.medali == null ? '-' : prestasi.medali}}</td>
                                                    <!-- <td class="border-b px-4 py-2"> -->
                                                    <!--     <button -->
                                                    <!--         @click="deleteModal(prestasi)" -->
                                                    <!--         type="button" -->
                                                    <!--         id="create-product-button" -->
                                                    <!--         > -->
                                                    <!--         <IconX class="w-4 h-4 text-red-600 mr-1.5" /> -->
                                                    <!--     </button> -->
                                                    <!-- </td> -->
                                                </tr>
                                            </tbody>
                                        </table>
                                        <nav
                                            class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                                            aria-label="Table navigation"
                                            >
                                            <!-- TODO PRESTASI -->
                                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                                Menampilkan
                                                <span class="font-semibold text-gray-900 dark:text-white">
                                                    {{ filteredPrestasiData.length?(currentPage - 1) * perPage + 1 : 0 }} - {{ filteredPrestasiData.length ? (currentPage - 1) * perPage + filteredPrestasiData.length : 0 }}

                                                </span>
                                                dari
                                                <span class="font-semibold text-gray-900 dark:text-white">
                                                    {{ prestasi.length}}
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
                                    <div v-else class="text-center col-span-6 text-gray-400">
                                        Tidak ada data prestasi
                                    </div>
                                </div>
                                <div class="col-span-6">
                                    <div class="col-span-2 mt-8 xl:mt-0">
                                        <div class="flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                            <span clas="text-green-500">
                                                <IconHeartRateMonitor />
                                            </span>
                                            <span class="tracking-wide">Grafik Prestasi</span>
                                        </div>
                                        <div v-if="monitoring.length == 0" class="text-gray-400 items-center justify-center text-center">
                                            Belum ada data monitoring
                                        </div>
                                        <div v-else class="text-gray-400">
                                            <div class="w-full bg-white  dark:bg-gray-800 p-4 md:p-6">
                                                <div id="column-chart"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6 xl:col-span-6 col-span-6 grid grid-cols-6">
                                    <div class="col-span-5 flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                        <span clas="text-green-500">
                                            <IconFileDescription />
                                        </span>
                                        <span class="tracking-wide">Diklat</span>
                                    </div>
                                    <!-- <div class="flex items-center justify-center space-x-2 font-semibold text-gray-900 leading-8 mb-3"> -->
                                    <!--     <button -->
                                    <!--         @click="createModalDiklat" -->
                                    <!--         type="button" -->
                                    <!--         id="create-diklat-button" -->
                                    <!--         > -->
                                    <!--         <IconPlus class="w-4 h-4 mr-1.5" /> -->
                                    <!--     </button> -->
                                    <!-- </div> -->
                                    <div class="col-span-6 overflow-x-auto" v-if="filteredDiklatData != 0">
                                        <table class="m-auto w-full">
                                            <thead class="border-b">
                                                <tr>
                                                    <th class="px-4 py-2">Nama Kegiatan</th>
                                                    <th class="px-4 py-2">Tanggal Pelaksanaan</th>
                                                    <th class="px-4 py-2">Durasi Kegiatan</th>
                                                    <th class="px-4 py-2">Lokasi Kegiatan</th>
                                                    <th class="px-4 py-2">Keterangan</th>
                                                    <!-- <th class="px-4 py-2">Aksi</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- TODO prestasi -->
                                                <tr v-for="diklat in filteredDiklatData" :key="diklat.id">
                                                    <td class="border-b px-4 py-2">{{diklat.kegiatan}}</td>
                                                    <td class="border-b px-4 py-2">{{dateFormat(diklat.tanggal)}}</td>
                                                    <td class="border-b px-4 py-2">{{diklat.durasi}} {{diklat.satuan_durasi}}</td>
                                                    <td class="border-b px-4 py-2">{{diklat.lokasi}}</td>
                                                    <td class="border-b px-4 py-2">{{diklat.keterangan}}</td>
                                                    <!-- <td class="border-b px-4 py-2"> -->
                                                    <!--     <button -->
                                                    <!--         @click="deleteModal(diklat)" -->
                                                    <!--         type="button" -->
                                                    <!--         id="create-product-button" -->
                                                    <!--         > -->
                                                    <!--         <IconX class="w-4 h-4 text-red-600 mr-1.5" /> -->
                                                    <!--     </button> -->
                                                    <!-- </td> -->
                                                </tr>
                                            </tbody>
                                        </table>
                                        <nav
                                            class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                                            aria-label="Table navigation"
                                            >
                                            <!-- TODO PRESTASI -->
                                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                                Menampilkan
                                                <span class="font-semibold text-gray-900 dark:text-white">
                                                    {{ filteredDiklatData.length?(currentPageDiklat - 1) * perPageDiklat + 1 : 0 }} - {{ filteredDiklatData.length ? (currentPageDiklat - 1) * perPageDiklat + filteredDiklatData.length : 0 }}

                                                </span>
                                                dari
                                                <span class="font-semibold text-gray-900 dark:text-white">
                                                    {{ diklat.length}}
                                                </span>
                                                data
                                            </span>
                                            <Pagination
                                                :totalPages="totalPagesDiklat"
                                                :perPage="perPageDiklat"
                                                :currentPage="currentPageDiklat"
                                                @pageChanged="onPageChangedDiklat"
                                                />
                                        </nav>
                                    </div>
                                    <div v-else class="text-center col-span-6 text-gray-400">
                                        Tidak ada data diklat
                                    </div>
                                </div>
                                <div class="my-8 grid col-span-8">
                                    <div class="col-span-2 mt-8 xl:mt-0">
                                        <div class="flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                            <span clas="text-green-500">
                                                <IconClipboardHeart />
                                            </span>
                                            <span class="tracking-wide">MCU</span>
                                        </div>
                                        <div v-if="data.mcu">
                                            <ul class="list-inside space-y-2">
                                                <li>
                                                    <div class="text-sky-600">MCU 1</div>
                                                    <div class="text-gray-500 text-xs">2023</div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div v-else class="text-gray-400 items-center justify-center text-center">
                                            Belum ada data MCU
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6 xl:col-span-6 col-span-6 grid grid-cols-6">
                                    <div class="col-span-5 flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                        <span clas="text-green-500">
                                            <IconFileDescription />
                                        </span>
                                        <span class="tracking-wide">Pemeriksaan Fisik</span>
                                    </div>
                                    <!-- <div class="flex items-center justify-center space-x-2 font-semibold text-gray-900 leading-8 mb-3"> -->
                                    <!--     <button -->
                                    <!--         @click="createModalDiklat" -->
                                    <!--         type="button" -->
                                    <!--         id="create-diklat-button" -->
                                    <!--         > -->
                                    <!--         <IconPlus class="w-4 h-4 mr-1.5" /> -->
                                    <!--     </button> -->
                                    <!-- </div> -->
                                    <div class="col-span-6 overflow-x-auto" v-if="filteredPemeriksaanFisikData != 0">
                                        <table class="m-auto w-full">
                                            <thead class="border-b">
                                                <tr>
                                                    <th class="px-4 py-2 w-1/2">Agenda Pemeriksaan</th>
                                                    <th class="px-4 py-2 w1/2">File</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- TODO prestasi -->
                                                <tr v-for="pemeriksaan in filteredPemeriksaanFisikData" :key="pemeriksaan.id">
                                                    <td class="border-b px-4 py-2">{{pemeriksaan.nama_pemeriksaan}}</td>
                                                    <td class="border-b px-4 py-2">{{pemeriksaan.file_pemeriksaan != 0 ? pemeriksaan.file_pemeriksaan : "Tidak ada file"}}</td>
                                                    <td class="border-b px-4 py-2">
                                                        <Link
                                                            :href="`/physical-check/download/${ pemeriksaan.file_pemeriksaan }`">
                                                            <button type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                                                <IconDownload/>
                                                            </button>
                                                        </Link>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <nav
                                            class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                                            aria-label="Table navigation"
                                            >
                                            <!-- TODO PRESTASI -->
                                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                                Menampilkan
                                                <span class="font-semibold text-gray-900 dark:text-white">
                                                    {{ filteredPemeriksaanFisikData.length?(currentPagePemeriksaanFisik - 1) * perPageDiklat + 1 : 0 }} - {{ filteredPemeriksaanFisikData.length ? (currentPagePemeriksaanFisik - 1) * perPageDiklat + filteredDiklatData.length : 0 }}

                                                </span>
                                                dari
                                                <span class="font-semibold text-gray-900 dark:text-white">
                                                    {{ diklat.length}}
                                                </span>
                                                data
                                            </span>
                                            <Pagination
                                                :totalPages="totalPagesPemeriksaanFisik"
                                                :perPage="perPagePemeriksaanFisik"
                                                :currentPage="currentPagePemeriksaanFisik"
                                                @pageChanged="onPageChangedPemeriksaanFisik"
                                                />
                                        </nav>
                                    </div>
                                    <div v-else class="text-center col-span-6 text-gray-400">
                                        Tidak ada data Pemeriksaan Fisik
                                    </div>
                                </div>
                                <div class="col-span-6 mt-8 mb-8">
                                    <div class="col-span-2 mt-8 xl:mt-0">
                                        <div class="flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                            <span clas="text-green-500">
                                                <IconBusinessplan />
                                            </span>
                                            <span class="tracking-wide">Dana Pembinaan</span>
                                        </div>
                                        <div v-if="pembinaan.length == 0" class="text-gray-400 items-center justify-center text-center">
                                            Belum ada data pembinaan
                                        </div>
                                        <div v-else class="text-gray-400">
                                            <div class="w-full bg-white  dark:bg-gray-800 p-4 md:p-6">
                                                <div class="flex justify-between mb-5">
                                                    <div class="grid gap-4 grid-cols-2">
                                                    </div>

                                                </div>
                                                <div id="line-chart"></div>
                                                <div class="grid grid-cols-1 items-center border-gray-200 border-t dark:border-gray-700 justify-between mt-2.5">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- End of Experience and education grid -->
                        </div>
                        <!-- End of profile tab -->
                    </div>
                </div>
            </div>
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
                                Apakah anda yakin menghapus prestasi ini pada {{data.nama}}?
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
                            Tambah Prestasi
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
                                    for="event"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Event
                                </label>

                                <button id="dropdownSearchButton" data-dropdown-toggle="dropdownSearch1" data-dropdown-placement="bottom"
                                    class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" type="button">
                                    {{form.event == '' ? 'Pilih event' : eventNama}}
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>

                                <!-- Dropdown menu -->
                                <div id="dropdownSearch1" class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700">
                                    <div class="p-3">
                                      <label for="input-group-search" class="sr-only">Cari</label>
                                      <div class="relative">
                                        <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                          <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                          </svg>
                                        </div>
                                        <input v-model="cariEvent" type="text" id="input-group-search" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari event">
                                      </div>
                                    </div>
                                    <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownSearchButton">
                                      <li v-for="item in filteredEvent">
                                        <div class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
                                          <button
                                            @click="changeEvent($event, item)"
                                            class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300"
                                              >
                                                {{item.nama}}
                                          </button>
                                        </div>
                                      </li>
                                    </ul>
                                </div>

                            </div>
                            <!-- <div> -->
                            <!--     <label -->
                            <!--         for="cabor" -->
                            <!--         class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" -->
                            <!--         > -->
                            <!--         Pilih Cabor -->
                            <!--     </label> -->
                            <!---->
                            <!--     <button -->
                            <!--         :disabled="form.event == ''" -->
                            <!--         id="dropdownSearchButton" data-dropdown-toggle="dropdownSearch2" data-dropdown-placement="bottom" -->
                            <!--         class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" -->
                            <!--         :class="{ -->
                            <!--             'disabled-link': form.event == '' -->
                            <!--         }" -->
                            <!--         type="button"> -->
                            <!--         {{form.cabor == '' ? 'Pilih cabor' : caborNama}} -->
                            <!--         <IconChevronDown class="w-4 h-4 ml-1.5" /> -->
                            <!--     </button> -->
                            <!---->
                            <!--     <div id="dropdownSearch2" class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700"> -->
                            <!--         <div class="p-3"> -->
                            <!--           <label for="input-group-search" class="sr-only">Cari</label> -->
                            <!--           <div class="relative"> -->
                            <!--             <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none"> -->
                            <!--               <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20"> -->
                            <!--                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/> -->
                            <!--               </svg> -->
                            <!--             </div> -->
                            <!--             <input v-model="cariCabor" type="text" id="input-group-search" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari cabor"> -->
                            <!--           </div> -->
                            <!--         </div> -->
                            <!--         <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownSearchButton"> -->
                            <!--           <li v-for="item in filteredCabor"> -->
                            <!--             <div class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600"> -->
                            <!--               <button -->
                            <!--                 @click="changeCabor($event, item)" -->
                            <!--                 class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300" -->
                            <!--                   > -->
                            <!--                     {{item.nama}} -->
                            <!--               </button> -->
                            <!--             </div> -->
                            <!--           </li> -->
                            <!--         </ul> -->
                            <!--     </div> -->
                            <!-- </div> -->
                            <div>
                                <label
                                    for="nomor-pertandingan"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Nomor Pertandingan
                                </label>
                                <select
                                    :disabled="form.event == '' || nomorPertandingan.length == 0"
                                    v-model="form.nomor_pertandingan"
                                    id="nomor_pertandingan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required
                                    >
                                    <option value="" disabled>
                                        {{ nomorPertandingan.length == 0 ? 'Nomor pertandingan tidak tersedia' : 'Pilih nomor pertandingan'}}
                                    </option>
                                    <option
                                        v-for="item in nomorPertandingan"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.nomor }} - {{item.gender}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="fase"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih Fase
                                </label>
                                <select
                                    :disabled="form.nomor_pertandingan == '' || form.event == ''"
                                    v-model="form.fase"
                                    id="fase"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required
                                    >
                                    <option value="" disabled>Pilih fase</option>
                                    <option
                                        v-for="item in fase"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.fase}}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    for="medali"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Pilih medali
                                </label>
                                <select
                                    :disabled="form.nomor_pertandingan == '' ||  form.event == '' || form.fase == ''"
                                    v-model="form.medali"
                                    id="medali"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    >
                                    <option value="" disabled>Pilih medali</option>
                                    <option
                                        v-for="item in ['EMAS', 'PERAK', 'PERUNGGU']"
                                        :key="item"
                                        :value="item"
                                        >
                                        {{item}}
                                    </option>
                                </select>
                            </div>
                            <!-- <div> -->
                            <!--     <label -->
                            <!--         for="atlet" -->
                            <!--         class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" -->
                            <!--         > -->
                            <!--         Pilih Atlet -->
                            <!--     </label> -->
                            <!---->
                            <!--     <button -->
                            <!--         @click="resetAtlet" -->
                            <!--         :disabled="form.nomor_pertandingan == '' || form.cabor == '' || form.event == '' || form.fase == ''" -->
                            <!--         id="dropdownSearchButton" data-dropdown-toggle="dropdownSearch3" data-dropdown-placement="bottom" -->
                            <!--         class="flex bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" -->
                            <!--         :class="{ -->
                            <!--             'disabled-link': form.nomor_pertandingan == '' || form.cabor == '' || form.event == '' || form.fase == '' -->
                            <!--         }" -->
                            <!--         type="button"> -->
                            <!--         {{form.atlet_id == '' ? 'Pilih atlet' : selectedAtlet.length + ` atlet dipilih`}} -->
                            <!--         <IconChevronDown class="w-4 h-4 ml-1.5" /> -->
                            <!--     </button> -->
                            <!---->
                            <!--     <div id="dropdownSearch3" class="z-50 hidden bg-white rounded-lg shadow w-60 dark:bg-gray-700"> -->
                            <!--         <div class="p-3"> -->
                            <!--           <label for="input-group-search" class="sr-only">Cari</label> -->
                            <!--           <div class="relative"> -->
                            <!--             <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none"> -->
                            <!--               <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20"> -->
                            <!--                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/> -->
                            <!--               </svg> -->
                            <!--             </div> -->
                            <!--             <input v-model="cariAtlet" type="text" id="input-group-search" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari atlet"> -->
                            <!--           </div> -->
                            <!--         </div> -->
                            <!--         <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownSearchButton"> -->
                            <!--           <li v-for="item in filteredAtlet"> -->
                            <!--             <div class="flex items-center ps-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600"> -->
                            <!--                 <input :id="`checkbox-atlet-${item.id}`" -->
                            <!--                 type="checkbox" value="" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"> -->
                            <!--               <label -->
                            <!--                   :for="`checkbox-atlet-${item.id}`" -->
                            <!--                   class="w-full py-2 ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300">{{item.profil.nama}}</label> -->
                            <!--             </div> -->
                            <!--           </li> -->
                            <!--         </ul> -->
                            <!--         <button -->
                            <!--             @click="addAtlet($event)" -->
                            <!--             class="flex w-full items-center p-3 text-sm font-medium text-green-600 border-t border-gray-200 rounded-b-lg bg-gray-50 dark:border-gray-600 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-red-500 hover:underline"> -->
                            <!--             <IconUserPlus class="w-4 h-4 me-2" /> -->
                            <!--           Tambah atlet -->
                            <!--       </button> -->
                            <!--     </div> -->
                            <!-- </div> -->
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
        </Layout>
</template>

<style scoped>
:root {
    --main-color: #4a76a8;
}
.bg-main-color {
    background-color: var(--main-color);
}

.text-main-color {
    color: var(--main-color);
}

.border-main-color {
    border-color: var(--main-color);
}


.disabled-link {
    pointer-events: none; /* Mencegah tautan diklik */
    color: #ccc; /* Ganti warna untuk menunjukkan non-interactivity */
    cursor: not-allowed; /* Ganti kursor saat hover */
}
</style>
