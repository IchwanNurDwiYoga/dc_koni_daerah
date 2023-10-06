<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Layout from '../Layouts/App.vue'
import {
    IconFileDescription,
    IconClipboardHeart,
    IconPlus,
    IconX
} from '@tabler/icons-vue';

const title = 'Detail Atlet'

defineProps({
    data: Object,
    event: Object
})

const isKtpShowed = ref(false)
const modal = ref(null)
const form = ref({
    emas: '',
    perak: '',
    perunggu: '',
    event_id: '',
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

const createModal = () => {
    const targetEl = document.querySelector('#create-product-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const deleteModal = (field) =>{
    const targetEl = document.querySelector('#delete-modal')
    const modal = initModal(targetEl)
    modal.show()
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
    form.value.atlet_id = document.getElementById('atlet_id').value
    router.post('/achievement/', form.value,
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
                                :src="data.foto"
                                :alt="data.nama">
                            </div>
                            <h1 class="text-gray-900 font-bold text-xl leading-8 my-1">{{data.nama}}</h1>
                            <div>
                                <h3 class="text-gray-600 font-lg text-semibold leading-6">{{data.cabor.nama}}</h3>
                                <img :src="data.cabor.foto" :alt="data.cabor.nama" class="h-auto w-full mt-6">
                            </div>
                            <!-- <p class="text-sm text-gray-500 hover:text-gray-600 leading-6"> -->
                            <!--     {{data.cabor.nama}} -->
                            <!-- </p> -->
                            <!-- <ul -->
                            <!--     class="bg-gray-100 text-gray-600 hover:text-gray-700 hover:shadow py-2 px-3 mt-3 divide-y rounded shadow-sm"> -->
                                <!-- <li class="flex items-center py-3"> -->
                                <!--     <span>Status</span> -->
                                <!--     <span class="ml-auto"><span -->
                                <!--             class="bg-sky-500 py-1 px-2 rounded text-white text-sm">{{data.status}}</span></span> -->
                                <!-- </li> -->
                                <!-- <li class="flex items-center py-3"> -->
                                <!--     <span>Cabor</span> -->
                                <!--     <span class="ml-auto">{{data.cabor.nama}}</span> -->
                                <!-- </li> -->
                            <!-- </ul> -->
                        </div>
                        <!-- End of profile card -->
                        <div class="my-4"></div>
                        <!-- Friends card -->
                        <!-- <div class="bg-white p-3 hover:shadow"> -->
                        <!--     <div class="flex items-center space-x-3 font-semibold text-gray-900 text-xl leading-8"> -->
                        <!--         <span class="text-sky-500"> -->
                        <!--             <IconUser /> -->
                        <!--         </span> -->
                        <!--         <span>Similar Profiles</span> -->
                        <!--     </div> -->
                        <!--     <div class="grid grid-cols-3"> -->
                        <!--         <div class="text-center my-2"> -->
                        <!--             <img class="h-16 w-16 rounded-full mx-auto" -->
                        <!--             src="" -->
                        <!--             alt=""> -->
                        <!--             <a href="#" class="text-main-color"></a> -->
                        <!--         </div> -->
                        <!--     </div> -->
                        <!-- </div> -->
                        <!-- End of friends card -->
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
                                        <div class="px-4 py-2">{{data.nomor_kartu_keluarga}}</div>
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
                                        <div class="px-4 py-2 font-semibold">Kondisi Kesehatan</div>
                                        <div class="px-4 py-2">{{data.kondisi_kesehatan}}</div>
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
                                <img :src="data.foto_ktp" :alt="data.nik" class="h-auto">
                            </div>
                        </div>
                        <!-- End of about section -->

                        <div class="my-4"></div>

                        <!-- Experience and education -->
                        <div class="bg-white p-3 shadow-sm rounded-sm">

                            <div class="grid grid-cols-2">
                                <div class="grid grid-cols-2">
                                    <div class="flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                        <span clas="text-green-500">
                                            <IconFileDescription />
                                        </span>
                                        <span class="tracking-wide">Prestasi</span>
                                    </div>
                                    <div class="flex items-center justify-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                        <button
                                            @click="createModal"
                                            type="button"
                                            id="create-product-button"
                                            >
                                            <IconPlus class="w-4 h-4 mr-1.5" />
                                        </button>
                                    </div>
                                    <div v-if="data.prestasi.length != 0">
                                        <ul v-for="prestasi in data.prestasi" class="mt-2 list-inside space-y-2">
                                            <li>
                                                <div class="text-sky-600">{{prestasi.event.nama}}</div>
                                                <div class="text-yellow-500 text-xs">Emas : {{prestasi.emas}} medali</div>
                                                <div class="text-gray-500 text-xs">Perak : {{prestasi.perak}} medali</div>
                                                <div class="text-orange-500 text-xs">Perunggu : {{prestasi.perunggu}} medali</div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div v-else class="text-gray-400">
                                        Tidak ada data prestasi
                                    </div>
                                </div>
                                <div>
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
                                    <div v-else class="text-gray-400">
                                        Belum ada data MCU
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
                            Tambah Event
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
                                    <select
                                        v-model="form.event_id"
                                        id="jenis"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        required
                                        >
                                        <option value="" disabled>Pilih event</option>
                                        <option
                                        v-for="item in event"
                                        :key="item.id"
                                        :value="item.id"
                                        >
                                        {{item.nama}}
                                        </option>
                                    </select>
                            </div>
                            <div>
                                <label
                                    for="emas"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Emas
                                </label>
                                    <input
                                    v-model="form.emas"
                                    type="number"
                                    name="emas"
                                    id="emas"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan jumlah perolehan emas"
                                    required=""
                                    />
                            </div>
                            <div>
                                <label
                                    for="perak"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Perak
                                </label>
                                    <input
                                    v-model="form.perak"
                                    type="number"
                                    name="perak"
                                    id="perak"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan jumlah perolehan perak"
                                    required=""
                                    />

                            </div>
                            <div>
                                <label
                                    for="perunggu"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                    >
                                    Perunggu
                                </label>
                                    <input
                                    v-model="form.perunggu"
                                    type="number"
                                    name="perunggu"
                                    id="perunggu"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan jumlah perolehan perunggu"
                                    required=""
                                    />
                            </div>
                            <input type="number" :value="data.id" hidden name="atlet_id" id="atlet_id"/>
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
</style>
