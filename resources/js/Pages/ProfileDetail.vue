<script setup>
import { Head, router, usePage, Link, useForm } from '@inertiajs/vue3';
import { ref, computed, reactive, onMounted, watch } from 'vue';
import Layout from '../Layouts/App.vue'
import { initFlowbite } from 'flowbite';
import {
    IconFileDescription,
    IconClipboardHeart,
    IconPlus,
    IconX,
IconChevronDown
} from '@tabler/icons-vue';
import {IconInfoCircle} from '@tabler/icons-vue';
import axios from 'axios';

const title = 'Detail Profil'
const isComponentMounted = ref(false)

onMounted(() => {
    initFlowbite()
    isComponentMounted.value = true
})

const props = defineProps({
    data: Object,
    userData: Object
})

const selectedData = ref(null)
const isKtpShowed = ref(false)
const modal = ref(null)
const confirmPassword = ref('')
const error = ref('')
const form = reactive({
    event: '',
    cabor: '',
    nomor_pertandingan: '',
    fase: '',
    medali: '',
    atlet_id: '',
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

watch(confirmPassword, () => {
    checkConfirmationPassword()
})

const updateModal = (field) => {
    const targetEl = document.querySelector('#create-product-modal')
    selectedData.value = Object.assign({}, field)
    const modal = initModal(targetEl)
    modal.show()
}


const closeModal = () => {
    confirmPassword.value = ''
    modal.value.hide()
    if (Object.keys(form).length > 0) {
        Object.keys(form).forEach((key) => {
            form[key] = ''
        })
    }
}

let editedData = useForm({
    nama: '',
    jenis: '',
    lokasi: '',
    tanggal_mulai: '',
    tanggal_selesai: '',
    foto: '',
})

const editData = () => {
    editedData = {
        id: props.userData.id,
        name: props.userData.name,
        email: props.userData.email,
        password: props.userData.newPassword,
        profil_id: props.userData.profil_id,
        roles: props.userData.roles,
    }

    router.post(`/profile/update-password/${props.userData.id}`,
        {
            _method: 'PUT',
            data: editedData
        },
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

const checkConfirmationPassword = () => {
    if(props.userData.newPassword && props.userData.newPassword !== confirmPassword.value){
        error.value = 'Password tidak sama'
        return false
    }else{
        error.value = ''
        return true
    }
};

const showPassword = () => {
    var pass = document.getElementById('password')
    if (pass.type === 'password') {
        pass.type = 'text'
    } else {
        pass.type = 'password'
    }
};

</script>
<template>
    <Head :title="`${title} - ${data.nama}`" />
        <Layout :title="`${title} - ${data.nama}`">
            <div class="container mx-auto my-5 p-5">
                <div class="md:flex no-wrap md:-mx-2 ">
                    <!-- Left Side -->
                    <div class="w-full md:w-3/12 md:mx-2">
                        <!-- Profile Card -->
                        <div class="bg-white p-3 border-t-4 border-sky-400">
                            <div class="image overflow-hidden">
                                <img class="h-auto w-full mx-auto"
                                :src="data.foto_image"
                                :alt="data.nama">
                            </div>
                            <h1 class="text-gray-900 font-bold text-xl leading-8 mt-4 mb-6 my-1">{{data.nama}}</h1>
                            <!-- <div> -->
                                <!-- <h3 class="text-gray-600 font-lg text-semibold leading-6">{{data.cabor.nama}}</h3> -->
                                <!-- <img :src="data.cabor.foto_image" :alt="data.cabor.nama" class="h-auto w-full mt-6"> -->
                            <!-- </div> -->
                            <!-- <p class="mt-10 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6"> -->
                            <!--     {{data.cabor.nama}} -->
                            <!-- </p> -->
                            <!-- <p class="mt-6 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6"> -->
                            <!--     Pelatih : -->
                            <!-- </p> -->
                            <!-- <div -->
                            <!--     v-for="pel in pelatih" -->
                            <!--     class="mt-1 text-sm text-gray-500 hover:text-gray-600 leading-6" -->
                            <!--     > -->
                            <!--     <Link -->
                            <!--         href="" -->
                            <!--         > -->
                            <!--         <p> -->
                            <!--             - {{pel.profil.nama}} -->
                            <!--         </p> -->
                            <!--     </Link> -->
                            <!-- </div> -->
                            <!-- <ul -->
                            <!--     class="bg-gray-100 text-gray-600 hover:text-gray-700 hover:shadow py-2 px-3 mt-10 divide-y rounded shadow-sm"> -->
                            <!--     <li class="flex items-center py-3"> -->
                            <!--         <span>Status</span> -->
                            <!--         <span class="ml-auto"> -->
                            <!--             <span -->
                            <!--                 v-if="data.is_aktif" -->
                            <!--                 class="bg-sky-500 py-1 px-2 rounded text-white text-sm"> -->
                            <!--                 Aktif -->
                            <!--             </span> -->
                            <!--             <span -->
                            <!--                 v-else -->
                            <!--                 class="bg-red-500 py-1 px-2 rounded text-white text-sm"> -->
                            <!--                 Tidak Aktif -->
                            <!--             </span> -->
                            <!--         </span> -->
                            <!--     </li> -->
                            <!-- </ul> -->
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
                                        <div class="px-4 py-2">{{data.nama}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">NIK</div>
                                        <div class="px-4 py-2">{{data.nik}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Nomor Kartu Keluarga</div>
                                        <div class="px-4 py-2">{{data.no_kk}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Jenis Kelamin</div>
                                        <div class="px-4 py-2">{{data.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Nomor HP</div>
                                        <div class="px-4 py-2">{{ data.nomor_hp }}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Email</div>
                                        <div class="px-4 py-2">
                                            <a class="text-blue-800" :href="`mailto:${data.email}`">{{data.email}}</a>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Kabupaten</div>
                                        <div class="px-4 py-2">{{data.kabupaten}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Provinsi</div>
                                        <div class="px-4 py-2">{{data.provinsi}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Alamat Lengkap</div>
                                        <div class="px-4 py-2">{{data.alamat}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Status</div>
                                        <div class="px-4 py-2">{{data.status}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Pekerjaan</div>
                                        <div class="px-4 py-2">{{data.pekerjaan}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Tanggal Lahir</div>
                                        <div class="px-4 py-2">{{data.tanggal_lahir}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Tempat Lahir</div>
                                        <div class="px-4 py-2">{{data.tempat_lahir}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Tinggi Badan</div>
                                        <div class="px-4 py-2">{{data.tinggi}} cm</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Berat Badan</div>
                                        <div class="px-4 py-2">{{data.berat}} kg</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Pendidikan terakhir</div>
                                        <div class="px-4 py-2">{{data.pendidikan_terakhir}}</div>
                                    </div>
                                    <div class="grid grid-cols-2">
                                        <div class="px-4 py-2 font-semibold">Golongan Darah</div>
                                        <div class="px-4 py-2">{{data.golongan_darah}}</div>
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
                                <img :src="data.foto_ktp_image" :alt="data.nik" class="h-auto">
                            </div>
                            <button @click="updateModal(userData)" 
                                class="block w-full text-sky-700 text-sm font-semibold rounded-lg hover:bg-gray-100 focus:outline-none focus:shadow-outline focus:bg-gray-100 hover:shadow-xs p-3 my-4"
                                >
                                Ubah Sandi
                            </button>
                        </div>
                        <!-- End of about section -->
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
                    <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                        <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                            <h3 class="flex flex-col text-lg font-semibold text-gray-900 dark:text-white">
                                Ubah Sandi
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
                        <form
                            @submit.prevent="editData"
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
                            <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300" role="alert">
                                Nama user akan diupdate berdasarkan data profil
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                                <div>
                                    <label
                                        for="name"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                        >
                                        <b>Nama</b>
                                    </label>
                                    <input
                                        type="text"
                                        name="nama"
                                        disabled
                                        class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        v-model="userData.name"
                                        placeholder="Masukkan nama user"
                                        required=""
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
                                        name="email"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        v-model="userData.email"
                                        placeholder="Masukkan email user"
                                        required=""
                                        />
                                </div>
                                <div>
                                    <label
                                        for="password"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                        >
                                        <b>Password</b>
                                    </label>
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        v-model="userData.newPassword"
                                        placeholder="Masukkan password baru"
                                        />
                                </div>
                                <div>
                                    <label
                                        for="password-confirm"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                        >
                                        <b>Confirm Password</b>
                                    </label>
                                    <input
                                        id="password"
                                        type="password"
                                        name="password-confirm"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        v-model="confirmPassword"
                                        placeholder="Confirm password baru"
                                        />
                                    <div class="text-sm text-red-600">
                                        {{error}}
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" name="" id="" class="mr-2" @click="showPassword()" > <small>Tampilkan password</small>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mt-6 sm:w-1/2">
                                <button
                                    type="submit"
                                    class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                    @click="editData(userData)"
                                    >
                                    Update data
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
