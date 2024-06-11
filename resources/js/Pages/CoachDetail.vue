<script setup="setup">
    import {Head, router, usePage, Link, useForm} from '@inertiajs/vue3';
    import {ref, computed, reactive, onMounted} from 'vue';
    import Layout from '../Layouts/App.vue'
    import Pagination from './Pagination.vue';
    import {initFlowbite} from 'flowbite';
import {
    IconFileDescription,
    IconClipboardHeart,
    IconPlus,
    IconX,
    IconChevronDown,
    IconTrash,
    IconAlertTriangle,

} from '@tabler/icons-vue';
import { IconInfoCircle } from '@tabler/icons-vue';
import { IconHeartRateMonitor } from '@tabler/icons-vue';
import ApexCharts from 'apexcharts';
import { IconBusinessplan } from '@tabler/icons-vue';
import { IconUserPlus } from '@tabler/icons-vue';
import axios from 'axios';
import PhotoUploader from './PhotoUploader.vue';
    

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
    getProvince()
    getCity()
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

const props = defineProps({
    data: Object,
    atlet: Object,
    diklat: Array,
    prestasi: {
        type: Array,
        require: true
    },
    atlet2: Object,
    cabor: Array
});

const selectedData = ref({})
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

let editedStatus = useForm({
    id: '',
    is_aktif:''
})

const ubahStatus = () => {
    if (props.data.is_aktif === 0) {
        editedStatus = {
            is_aktif: activated.value,
        }

        router.post(`/coach/update-status/${props.data.id}`,
            {
                _method: 'PUT',
                data: editedStatus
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
        editedStatus = {
            is_aktif: deactivated.value,
        }

        router.post(`/coach/update-status/${props.data.id}`,
            {
                _method: 'PUT',
                data: editedStatus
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

const drawer = ref(null)
const isPhotoRemoved = ref(false)
const isPhotoKtpRemoved = ref(false)
const editedPhoto = ref(null)
const editedPhotoFile = ref(null)
const editedPhotoKtp = ref(null)
const editedPhotoKtpFile = ref(null)
const isDestroyed = ref(false)
const provinsi = ref([])
const kota = ref([])
let editedData = useForm({
    nama: '',
    nik: '',
    email: '',
    nomor_hp: '',
    alamat: '',
    foto: '',
    cabor_id: '',
})

const getProvince = () => {
    axios.get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
        .then((response) => {
            provinsi.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
        console.log(provinsi.value);
}

const getCity = (nama) => {
    let idProvinsi = ''
    provinsi.value.forEach((item) => {
        if (item.name == nama) {
            idProvinsi = item.id
        }
    })

    selectedData.value.kabupaten = ''
    axios.get(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${idProvinsi}.json`)
        .then((response) => {
            kota.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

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
};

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

const removeFoto = (id) => {
    delete selectedData.value.foto
    isPhotoRemoved.value = true
}

const removeFotoKtp = (id) => {
    delete selectedData.value.foto_ktp
    isPhotoKtpRemoved.value = true
}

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
                            v-if="$page.props.user.permissions.includes('coach.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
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
                            <div class="flex flex-row w-full items-center">
                            <span class="text-green">
                                <svg class="h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                            </span>
                                <span class="flex-auto tracking-wide">Biodata</span>
                                <div 
                                    v-if="$page.props.user.permissions.includes('coach.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                    @click="updateDrawer(data)" class="bg-primary-600 text-white px-4 py-2 rounded-lg cursor-pointer">Edit</div>
                            </div>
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
                                    <div class="px-4 py-2">{{ data.profil.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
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
