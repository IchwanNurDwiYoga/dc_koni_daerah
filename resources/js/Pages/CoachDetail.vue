<script setup="setup">
    import {Head, router, usePage, Link, useForm} from '@inertiajs/vue3';
    import {ref, computed, reactive, onMounted} from 'vue';
    import Layout from '../Layouts/App.vue'
    import Pagination from './Pagination.vue';
    import {initFlowbite} from 'flowbite';
    import {IconFileDescription, IconClipboardHeart, IconPlus, IconX, IconChevronDown} from '@tabler/icons-vue';
    import {IconInfoCircle} from '@tabler/icons-vue';
    import {IconHeartRateMonitor} from '@tabler/icons-vue';
    import ApexCharts from 'apexcharts';
    import {IconBusinessplan} from '@tabler/icons-vue';
    import {IconUserPlus} from '@tabler/icons-vue';
    import axios from 'axios';

const title = 'Detail Pelatih';

const totalPages = computed(() => {
    return Math.ceil(usePage().props.prestasi.length / perPage.value)
})

const totalPagesDiklat = computed(() => {
    return Math.ceil(usePage().props.diklat.length / perPageDiklat.value)
})

const onPageChanged = (page) => {
    currentPage.value = page
}

const onPageChangedDiklat = (page) => {
    currentPageDiklat.value = page
}

const perPage = ref(5)
const currentPage = ref(1)

const perPageDiklat = ref(5)
const currentPageDiklat = ref(1)

const isComponentMounted = ref(false)

onMounted(() => {
    initFlowbite()
    isComponentMounted.value = true
    checkboxStatus()
    // renderCharts()
})

const filteredPrestasiData = computed(() => {
    const data = usePage().props.prestasi
    const start = (currentPage.value - 1) * perPage.value
    const end = currentPage.value * perPage.value
    return data.slice(start, end)
})

const filteredDiklatData = computed(() => {
    const data = usePage().props.diklat
    const start = (currentPageDiklat.value - 1) * perPageDiklat.value
    const end = currentPageDiklat.value * perPageDiklat.value
    return data.slice(start, end)
});

const props = defineProps({ data: Object, atlet: Object, diklat: Array, prestasi:{type: Array, require: true}, atlet2:Object });

const selectedData = ref(null)
const isKtpShowed = ref(false);

const selectedAtletNama = ref([])
const eventSelected = ref('')
const caborSelected = ref('')
const nomorPertandingan = ref([])
const eventNama = ref('')
const caborNama = ref('')
const nomorPertandinganNama = ref('')
const faseNama = ref('')
const pelatih = ref([])
const selectedPelatih = ref([])

const selectedEventNama = ref('')
const selectedCaborNama = ref('')
const selectedNomorPertandinganNama = ref('')
const selectedFaseNama = ref('')
const selectedPelatihNama = ref([])

const activated = ref(1)
const deactivated = ref(0) 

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
    form.pelatih_id = [props.data.id]

    // close dropdown
    const dropdown = document.querySelector('#dropdownSearch1')
    dropdown.classList.remove('show')
    dropdown.classList.add('hidden')

    axios.get(`/getNomorPertandingan/${eventSelected.value}/${props.data.cabor_id}`)
        .then((response) => {
            console.log(response.data)
            nomorPertandingan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
    console.log(eventSelected.value)
}


const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options);
}

// const changeCabor = (event,item) => {
//     event.preventDefault()
//     caborSelected.value = item.id
//     form.cabor = item.id
//     caborNama.value = item.nama
//     form.nomor_pertandingan = ''
//     nomorPertandingan.value = ''
//     nomorPertandinganNama.value = ''
//     form.fase = ''
//     faseNama.value = ''
//     form.medali = ''
//     form.atlet_id = ''

//     // remove all checked checkbox-atlet
//     const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
//     checkboxes.forEach((checkbox) => {
//         checkbox.checked = false
//     })

//     const dropdown = document.querySelector('#dropdownSearch2')
//     dropdown.classList.remove('show')
//     dropdown.classList.add('hidden')
//     axios.get(`/getNomorPertandingan/${eventSelected.value}/${caborSelected.value}`)
//         .then((response) => {
//             console.log(response.data)
//             nomorPertandingan.value = response.data
//         })
//         .catch((error) => {
//             console.log(error)
//         })

//     axios.get(`/getAtlet/${caborSelected.value}`)
//         .then((response) => {
//             console.log(response.data)
//             atlet.value = response.data
//         })
//         .catch((error) => {
//             console.log(error)
//         })

// }

// const getAtletAwarded = (atlet_id) => {
//     selectedAtletNama.value = []
//     for(let i = 0; i < atlet_id.length; i++){
//         console.log(atlet_id[i])
//         axios.get(`/getAtletAwarded/${atlet_id[i]}`)
//             .then((response) => {
//                 console.log(response.data[0])
//                 selectedAtletNama.value.push(response.data[0])
//             })
//             .catch((error) => {
//                 console.log(error)
//             })
//     }
// }

const formatMoney = (nominal) => {
    console.log(nominal)
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(nominal)
}

// const resetAtlet = (event) => {
//     event.preventDefault()
//     form.atlet_id = ''
//     selectedAtlet.value = []
//     const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
//     checkboxes.forEach((checkbox) => {
//         checkbox.checked = false
//     })
// }

// const addAtlet = (event) => {
//     event.preventDefault()
//     const dropdown = document.querySelector('#dropdownSearch3')
//     dropdown.classList.remove('show')
//     dropdown.classList.add('hidden')

//     // get all checked checkbox-atlet and push to array
//     const checkboxes = document.querySelectorAll('input[type="checkbox"][id^="checkbox-atlet-"]')
//     checkboxes.forEach((checkbox) => {
//         if(checkbox.checked){
//             selectedAtlet.value.push(parseInt(checkbox.id.split('-')[2]))
//         }
//     })
//     form.atlet_id = selectedAtlet.value
// }

const cariEvent = ref('')
const cariCabor = ref('')
const cariAtlet = ref('')

const filteredAtlet = computed(() => {
    return atlet.value.filter((item) => {
        console.log(item)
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
                console.log('Data berhasil dihapus')
                closeModal()
            },
            onError: (e) => {
                console.log(e)
                console.log('Data gagal dihapus')
            }
        }
    )
}


// const getTotalPembinaanPerTahun = () => {
//     const tahun = props.pembinaan.map((item) => {
//         return item.tahun
//     })
//     const total = props.pembinaan.map((item) => {
//         return item.nominal
//     })

//     // urutkan tahun dari yang terkecil
//     // tahun.sort((a, b) => a - b)

//     return {
//         tahun,
//         total
//     }
// }

// const renderCharts = () =>{
//   if (isComponentMounted.value && typeof ApexCharts !== 'undefined'){
//     let optionsDana = {
//       chart: {
//         height: "100%",
//         maxWidth: "100%",
//         type: "line",
//         fontFamily: "Inter, sans-serif",
//         dropShadow: {
//           enabled: false,
//         },
//         toolbar: {
//           show: true,
//         },
//       },
//       tooltip: {
//         enabled: true,
//         x: {
//           show: false,
//         },
//         y: {
//             formatter: function (seriesName) {
//               return formatMoney(seriesName);
//             },
//         },
//       },
//       dataLabels: {
//         enabled: false,
//       },
//       stroke: {
//         width: 6,
//       },
//       grid: {
//         show: true,
//         strokeDashArray: 4,
//         padding: {
//           left: 2,
//           right: 2,
//           top: -26
//         },
//       },
//       series: [
//         {
//           name: "Pembinaan",
//           data: getTotalPembinaanPerTahun().total,
//           color: "#7E3AF2",
//         },
//       ],
//       legend: {
//         show: false
//       },
//       stroke: {
//         curve: 'smooth'
//       },
//       xaxis: {
//         categories: getTotalPembinaanPerTahun().tahun,
//         labels: {
//           show: true,
//           style: {
//             fontFamily: "Inter, sans-serif",
//             cssClass: 'text-xs font-normal fill-gray-500 dark:fill-gray-400'
//           }
//         },
//         axisBorder: {
//           show: false,
//         },
//         axisTicks: {
//           show: false,
//         },
//       },
//       yaxis: {
//         show: false,
//       },
//     }

//     if (document.getElementById("line-chart")) {
//       const chart = new ApexCharts(document.getElementById("line-chart"), optionsDana);
//       chart.render();
//     }

//     const options = {
//           colors: ["#1A56DB", "#FDBA8C"],
//           series: [
//             {
//               name: "Emas",
//               color: "#1A56DB",
//               data: props.monitoring[0],
//             },
//             {
//               name: "Perak",
//               color: "#FDBA8C",
//               data: props.monitoring[1],
//             },
//             {
//               name: "Perunggu",
//               color: "#B794F4",
//               data: props.monitoring[2],
//             },
//           ],
//           chart: {
//             type: "bar",
//             height: "320px",
//             fontFamily: "Inter, sans-serif",
//             toolbar: {
//               show: false,
//             },
//           },
//           plotOptions: {
//             bar: {
//               horizontal: false,
//               columnWidth: "70%",
//               borderRadiusApplication: "end",
//               borderRadius: 8,
//             },
//           },
//           tooltip: {
//             shared: true,
//             intersect: false,
//             style: {
//               fontFamily: "Inter, sans-serif",
//             },
//           },
//           states: {
//             hover: {
//               filter: {
//                 type: "darken",
//                 value: 1,
//               },
//             },
//           },
//           stroke: {
//             show: true,
//             width: 0,
//             colors: ["transparent"],
//           },
//           grid: {
//             show: false,
//             strokeDashArray: 4,
//             padding: {
//               left: 2,
//               right: 2,
//               top: -14
//             },
//           },
//           dataLabels: {
//             enabled: false,
//           },
//           legend: {
//             show: false,
//           },
//           xaxis: {
//             floating: false,
//             labels: {
//               show: true,
//               style: {
//                 fontFamily: "Inter, sans-serif",
//                 cssClass: 'text-xs font-normal fill-gray-500 dark:fill-gray-400'
//               }
//             },
//             axisBorder: {
//               show: false,
//             },
//             axisTicks: {
//               show: false,
//             },
//           },
//           yaxis: {
//             show: false,
//           },
//           fill: {
//             opacity: 1,
//           },
//         }

//         if(document.getElementById("column-chart")) {
//           const chart = new ApexCharts(document.getElementById("column-chart"), options);
//           chart.render();
//         }
//   }
// }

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

const getAtletAwarded = (atlet_id) => {
    selectedAtletNama.value = []
    for (let i = 0; i < atlet_id.length; i++) {
        axios.get(`/getAtletAwarded/${atlet_id[i]}`)
            .then((response) => {
                selectedAtletNama.value.push(response.data[0])
            })
            .catch((error) => {
                console.log(error)
            })
    }
}

let editedData = useForm({
    id: '',
    is_aktif:''
})

const ubahStatus = () => {
    if (props.data.is_aktif === 0) {
        editedData = {
            is_aktif: activated.value,
        }

        router.post(`/coach/update-status/${props.data.id}`,
            {
                _method: 'PUT',
                data: editedData
            },
            {
                onSuccess: () => {
                },
                onError: (e) => {
                    console.log(e)
                }
            }
        )
    } else {
        editedData = {
            is_aktif: deactivated.value,
        }

        router.post(`/coach/update-status/${props.data.id}`,
            {
                _method: 'PUT',
                data: editedData
            },
            {
                onSuccess: () => {
                },
                onError: (e) => {
                    console.log(e)
                }
            }
        )
    }
};

const checkboxStatus = () => {
    const checkbox = document.getElementById('status-pelatih')
    if (props.data.is_aktif === 1) {
        checkbox.setAttribute('checked', true)
    }
};

</script>
<template>
    <Head :title="`${title} - ${data.profil.nama}`"/>
    <Layout :title="`${title} - ${data.profil.nama}`">
        <div class="container mx-auto my-5 p-5">
            <div class="md:flex no-wrap md:mx-2">
                <!-- left side -->
                <div class="w-full md:w-3/12 md:mx-2">
                    <div class="bg-white p-3 border-t-4 border-sky-400">
                        <div class="image overflow-hidden">
                            <img :src="data.profil.foto_image" :alt="data.profil.nama" class="h-auto w-full mx-auto">
                        </div>
                        <h1 class="text-gray-900 font-bold text-xl leading-8 mt-4 mb-6 my-1">{{ data.profil.nama }}</h1>
                        <div>
                                <img :src="data.cabor.foto_image" :alt="data.cabor.nama" class="h-auto w-full mt-6">
                        </div>
                        <p class="mt-10 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6">
                                {{data.cabor.nama}}
                        </p>
                        <p class="mt-6 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6">
                                Atlet : {{ atlet.length }}
                        </p>
                        <div
                            v-for="atl in atlet"
                            class="mt-1 text-sm text-gray-500 hover:text-gray-600 leading-6"
                            >
                            <Link
                                :href="`/athlete/detail/${atl.id}`"
                                >
                                <p>
                                    - {{atl.profil.nama}}
                                </p>
                                </Link>
                        </div>
                        <ul class="bg-gray-100 text-gray-600 hover:text-gray-700 hover:shadow py-2 px-3 mt-10 divide-y rounded shadow-sm">
                            <li class="flex items-center py-3">
                                <span>Status</span>
                                <span class="ml-auto"></span>
                                <span v-if="data.is_aktif === 1" class="bg-sky-500 py-1 px-2 rounded text-white text-sm">Aktif</span>
                                <span v-else class="bg-red-500 py-1 px-2 rounded text-white text-sm">Tidak Aktif</span>
                            </li>
                        </ul>
                        <div
                            v-if="$page.props.user.permissions.includes('coach.statusUpdate') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="flex flex-row-reverse items-center mt-4">
                            <input type="checkbox" name="" id="status-pelatih" class="ml-2" @click="ubahStatus()" > <small>Aktifkan Pelatih</small>
                        </div>
                    </div>
                    <!-- end of profile card -->
                    <div class="my-4"></div>
                </div>
                <!-- right side -->
                <div class="w-full md:w-9/12 mx-2 h-">
                    <!-- profil tab -->
                    <!-- about section -->
                    <div class="bg-white p-3 shadow-sm rounded-sm">
                        <div class="flex items-center space-x-2 font-semibold text-gray-900 l">
                            <span class="text-green">
                                <svg class="h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                            </span>
                            <span class="tracking-wide">Biodata</span>
                        </div>
                        <div class="tet">
                            <div class="grid md:grid-cols-2 text-sm">
                                <div class="grid grid-cols-2">
                                    <div class="px-4 py-2 font-semibold">Nama Lengkap</div>
                                    <div class="px-4 py-2">{{ data.profil.nama }}</div>
                                </div>
                                <div class="grid grid-cols-2">
                                    <div class="px-4 py-2 font-semibold">NIK</div>
                                    <div class="px-4 py-2">{{ data.profil.nik }}</div>
                                </div>
                                <div class="grid grid-cols-2">
                                    <div class="px-4 py-2 font-semibold">NKK</div>
                                    <div class="px-4 py-2">{{ data.profil.no_kk }}</div>
                                </div>
                                <div class="grid grid-cols-2">
                                    <div class="px-4 py-2 font-semibold">Jenis Kelamin</div>
                                    <div class="px-4 py-2">{{ data.profil.jenis_kelamin }}</div>
                                </div>
                                <div class="grid grid-cols-2">
                                    <div class="px-4 py-2 font-semibold">Nomor HP</div>
                                    <div class="px-4 py-2">{{ data.profil.nomor_hp }}</div>
                                </div>
                                <div class="grid grid-cols-2">
                                    <div class="px-4 py-2 font-semibold">Email</div>
                                    <div class="px-4 py-2">{{ data.profil.email }}</div>
                                </div>
                                <div class="grid grid-cols-2">
                                    <div class="px-4 py-2 font-semibold">Kabupaten</div>
                                    <div class="px-4 py-2">{{ data.profil.kabupaten }}</div>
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
                                <!-- <div class="grid grid-cols-2">
                                    <div class="px-4 py-2 font-semibold">Kondisi Kesehatan</div>
                                    <div class="px-4 py-2">{{data.kondisi_kesehatan}}</div>
                                </div> -->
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
                    <!-- end of about section -->
                    <div class="my-4"></div>
                    <!-- - TODO:  <04-12-23, Belum fix untuk tambah prestasi> - -->
                    <!-- Experience and education -->
                    <div class="bg-white p-3 shadow-sm rounded-sm">
                        <div class="grid grid-cols-6">
                            <div class="xl:col-span-8 col-span-8 grid-cols-6">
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
                                                    <th class="px-4 py-2">Cabor</th>
                                                    <th class="px-4 py-2">Atlet</th>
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
                                                    <td class="border-b px-4 py-2">{{prestasi.cabor.nama}}</td>
                                                    <td class="border-b px-4 py-2" >
                                                        <ul v-for="atlet in prestasi.athletes">
                                                            <li>{{atlet.profil.nama}}</li>
                                                        </ul>
                                                        </td>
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
                                <div class="text-center col-span-6 text-gray-400">
                                    
                                </div>
                                <div class="mt-6 xl:col-span-6 col-span-6 grid grid-cols-6">
                                    <div class="col-span-5 flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                        <span class="text-green-500">
                                            <IconFileDescription />
                                        </span>
                                        <span class="tracking-wide">Diklat</span>
                                    </div>
                                    <div class="col-span-6 overflow-x-auto" v-if="filteredDiklatData != 0">
                                        <table class="m-auto w-full">
                                            <thead class="border-b">
                                                <tr>
                                                    <th class="px-4 py-2">Nama Kegiatan</th>
                                                    <th class="px-4 py-2">Tanggal Pelaksanaan</th>
                                                    <th class="px-4 py-2">Durasi Kegiatan</th>
                                                    <th class="px-4 py-2">Lokasi Kegiatan</th>
                                                    <th class="px-4 py-2">Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="dik in filteredDiklatData" :key="diklat.id">
                                                    <td class="border-b px-4 py-2">{{ dik.kegiatan }}</td>
                                                    <td class="border-b px-4 py-2">{{ dateFormat(dik.tanggal) }}</td>
                                                    <td class="border-b px-4 py-2">{{ dik.durasi }} {{ dik.satuan_durasi }}</td>
                                                    <td class="border-b px-4 py-2">{{ dik.lokasi }}</td>
                                                    <td class="border-b px-4 py-2">{{ dik.keterangan }}</td>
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
                                <div class="col-psan-6 mt-8 mb-8">
                                    <div class="col span-2 mt-8 xl:mt-0">
                                        <div class="flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                            <span class="text-green-500">
                                                <IconBusinessplan/>
                                            </span>
                                            <span class="tracking-wide">
                                                Dana Pembinaan
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-center col-span-6 text-gray-400">
                                        Tidak ada data diklat
                                    </div>
                                </div>
                                <div class="">
                                    
                                </div>
                            </div>
                        </div>
                    </div>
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
