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
                            <img class="h-auto w-full mx-auto" :src="data.profil.foto_image" :alt="data.profil.nama">
                        </div>
                        <div class="flex flex-col items-center">
                            <h1 class="text-gray-900 font-bold text-xl leading-8 mt-4 mb-6 my-1">{{ data.profil.nama }}
                            </h1>
                        </div>
                        <div>
                            <!-- <h3 class="text-gray-600 font-lg text-semibold leading-6">{{data.cabor.nama}}</h3> -->
                            <img :src="data.cabor.foto_image" :alt="data.cabor.nama" class="h-auto w-full mt-6">
                        </div>
                        <p class="mt-10 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6">
                            {{ data.cabor.nama }}
                        </p>
                        <div class="flex flex-row items-center space-x-2">
                            <div class="mt-6 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6">Status
                                Keatletan : Atlet </div>
                            <h1 class="mt-6 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6">
                                {{ data.status_keatletan }}</h1>

                        </div>
                        <p class="mt-6 font-bold text-sm text-gray-500 hover:text-gray-600 leading-6">
                            Pelatih :
                            <!-- {{ pelatih.profil.nama }} -->
                        </p>
                        <div v-for="pel in pelatih" class="mt-1 text-sm text-gray-500 hover:text-gray-600 leading-6">
                            <Link :href="`/coach/detail/${pel.id}`">
                            <p>
                                - {{ pel.profil.nama }}
                            </p>
                            </Link>
                        </div>
                        <ul
                            class="bg-gray-100 text-gray-600 hover:text-gray-700 hover:shadow py-2 px-3 mt-10 divide-y rounded shadow-sm">
                            <li class="flex items-center py-3">
                                <span>Status</span>
                                <span class="ml-auto">
                                    <span v-if="data.is_aktif" class="bg-sky-500 py-1 px-2 rounded text-white text-sm">
                                        Aktif
                                    </span>
                                    <span v-else class="bg-red-500 py-1 px-2 rounded text-white text-sm">
                                        Tidak Aktif
                                    </span>
                                </span>
                            </li>
                        </ul>
                        <div v-if="$page.props.user.permissions.includes('athlete.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="flex flex-row-reverse items-center mt-4">
                            <input type="checkbox" name="" id="status-atlet" class="ml-2" @click="statusUpdate()">
                            <small>Aktifkan Atlet</small>
                        </div>
                    </div>
                    <!-- End of profile card -->
                    <div class="my-4"></div>
                </div>
                <!-- Right Side -->
                <div class="w-full md:w-9/12 mx-2 h-64">
                    <!-- Profile tab -->
                    <!-- About Section -->
                    <div class="bg-white p-3 shadow-sm rounded-sm">
                        <div class="flex flex-row items-center">
                            <div class="flex flex-auto items-center space-x-2 font-semibold text-gray-900 leading-8">
                                <span clas="text-green-500">
                                    <svg class="h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </span>
                                <span class="tracking-wide">Biodata</span>
                            </div>
                            <div v-if="$page.props.user.permissions.includes('athlete.update') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                @click="updateDrawer(data)"
                                class="flex flex-row items-center text-white font-semibold px-4 py-2 bg-sky-500 hover:bg-sky-400 rounded-lg cursor-pointer">
                                Edit
                            </div>
                        </div>
                        <div class="text-gray-700">
                            <div class="grid md:grid-cols-2 text-sm">
                                <div class="grid grid-cols-2">
                                    <div class="px-4 py-2 font-semibold">Nama Lengkap</div>
                                    <div class="px-4 py-2">{{ data.profil.nama }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">NIK</div>
                                    <div class="px-4 py-2">{{ data.profil.nik != 0 ? data.profil.nik : '-' }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">No. KK</div>
                                    <div class="px-4 py-2">{{ data.profil.no_kk != null ? data.profil.no_kk : '-' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">No. BPJS Kesehatan</div>
                                    <div class="px-4 py-2">{{ data.profil.no_bpjs_kesehatan != null ?
                                        data.profil.no_bpjs_kesehatan
                                        : '-' }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">No. BPJS Naker</div>
                                    <div class="px-4 py-2">{{ data.profil.no_bpjs_ketenagakerjaan != null ?
                                        data.profil.no_bpjs_ketenagakerjaan : '-' }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Jenis Kelamin</div>
                                    <div class="px-4 py-2">{{ data.profil.jenis_kelamin === 'L' ? 'Laki-laki' :
                                        'Perempuan' }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Nomor HP</div>
                                    <div class="px-4 py-2">{{ data.profil.nomor_hp != null ? data.profil.nomor_hp : '-'
                                        }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Email</div>
                                    <div class="px-4 py-2">
                                        <a class="text-blue-800" :href="`mailto:${data.profil.email}`">
                                            {{ data.profil.email != null ? data.profil.email : '-' }}</a>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Kabupaten</div>
                                    <div class="px-4 py-2">{{ data.profil.kabupaten != null ? data.profil.kabupaten :
                                        '-' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Provinsi</div>
                                    <div class="px-4 py-2">{{ data.profil.provinsi != null ? data.profil.provinsi : '-'
                                        }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Alamat Lengkap</div>
                                    <div class="px-4 py-2">{{ data.profil.alamat != null ? data.profil.alamat : '-' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Alamat Domisili</div>
                                    <div class="px-4 py-2">{{ data.profil.alamat_domisili != null ?
                                        data.profil.alamat_domisili
                                        : '-' }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Status</div>
                                    <div class="px-4 py-2">{{ data.profil.status != null ? data.profil.status : '-' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Lokasi Latihan/TC</div>
                                    <div class="px-4 py-2">{{ data.provinsi_latihan !== null ? data.provinsi_latihan +
                                        ', '
                                        : '-' }} <br>{{ data.kabupaten_latihan !== null ? data.kabupaten_latihan : '' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Pekerjaan</div>
                                    <div class="px-4 py-2">{{ data.profil.pekerjaan != null ? data.profil.pekerjaan :
                                        '-' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Tanggal Lahir</div>
                                    <div class="px-4 py-2">{{ data.profil.tanggal_lahir != null ?
                                        dateFormat(data.profil.tanggal_lahir) : '-' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Tempat Lahir</div>
                                    <div class="px-4 py-2">{{ data.profil.tempat_lahir != null ?
                                        data.profil.tempat_lahir :
                                        '-'
                                        }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Tinggi Badan</div>
                                    <div class="px-4 py-2">{{ data.profil.tinggi != null ? data.profil.tinggi + ' cm' :
                                        '-'
                                        }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Berat Badan</div>
                                    <div class="px-4 py-2">{{ data.profil.berat != null ? data.profil.berat + ' Kg' :
                                        '-'
                                        }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Ukuran Baju</div>
                                    <div class="px-4 py-2">{{ data.profil.ukuran_baju != null ? data.profil.ukuran_baju
                                        :
                                        '-' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Ukuran Sepatu</div>
                                    <div class="px-4 py-2">{{ data.profil.ukuran_sepatu != null ?
                                        data.profil.ukuran_sepatu :
                                        '-' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Ukuran Training Spak/Pack</div>
                                    <div class="px-4 py-2">{{ data.profil.ukuran_training_spek != null ?
                                        data.profil.ukuran_training_spek : '-' }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Ukuran Baju Kaos</div>
                                    <div class="px-4 py-2">{{ data.profil.ukuran_baju_kaos != null ?
                                        data.profil.ukuran_baju_kaos : '-' }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Ukuran Topi</div>
                                    <div class="px-4 py-2">{{ data.profil.ukuran_topi != null ? data.profil.ukuran_topi
                                        : '-' }}
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Ukuran Celana Training</div>
                                    <div class="px-4 py-2">{{ data.profil.ukuran_celana_training != null ?
                                        data.profil.ukuran_celana_training : '-' }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Ukuran Jaket Training</div>
                                    <div class="px-4 py-2">{{ data.profil.ukuran_jaket_training != null ?
                                        data.profil.ukuran_jaket_training : '-' }}</div>
                                </div>
                                <!-- <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Kondisi Kesehatan</div>
                                    <div class="px-4 py-2">{{ data.kondisi_kesehatan != null ? data.kondisi_kesehatan :
                                        '-'
                                        }}
                                    </div>
                                </div> -->
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Pendidikan terakhir</div>
                                    <div class="px-4 py-2">{{ data.profil.pendidikan_terakhir != null ?
                                        data.profil.pendidikan_terakhir : '-' }}</div>
                                </div>
                                <div class="grid grid-cols-2 mr-4">
                                    <div class="px-4 py-2 font-semibold">Golongan Darah</div>
                                    <div class="px-4 py-2">{{ data.profil.golongan_darah != null ?
                                        data.profil.golongan_darah
                                        :
                                        '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button
                            class="block w-full text-sky-700 text-sm font-semibold rounded-lg hover:bg-gray-100 focus:outline-none focus:shadow-outline focus:bg-gray-100 hover:shadow-xs p-3 my-4"
                            @click="isKtpShowed = !isKtpShowed">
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
                                <div class="flex w-full col-span-8 items-center">
                                    <div
                                        class="col-span-5 flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3 flex-auto">
                                        <span clas="text-green-500">
                                            <IconFileDescription />
                                        </span>
                                        <span class="tracking-wide">Prestasi</span>
                                    </div>
                                    <div @click="tambahPrestasi()"
                                        class="bg-sky-500 text-white font-semibold px-4 py-2 flex flex-row items-center rounded-lg cursor-pointer hover:bg-sky-400">
                                        <IconPlus class="w-5 mr-2" />
                                        Tambah Prestasi
                                    </div>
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
                                                <td class="border-b px-4 py-2">{{ prestasi.event.nama }}</td>
                                                <td class="border-b px-4 py-2">{{ prestasi.event.jenis }}</td>
                                                <td class="border-b px-4 py-2">{{ prestasi.cabor.nama }}</td>
                                                <td class="border-b px-4 py-2">{{ prestasi.nomor_pertandingan.gender }}
                                                </td>
                                                <td class="border-b px-4 py-2">{{ prestasi.nomor_pertandingan.nomor }}
                                                </td>
                                                <td class="border-b px-4 py-2">{{ prestasi.fase.fase }}</td>
                                                <td class="border-b px-4 py-2">{{ prestasi.medali == null ? '-' :
                                                    prestasi.medali }}</td>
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
                                    <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                                        aria-label="Table navigation">
                                        <!-- TODO PRESTASI -->
                                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                            Menampilkan
                                            <span class="font-semibold text-gray-900 dark:text-white">
                                                {{ filteredPrestasiData.length ? (currentPage - 1) * perPage + 1 : 0 }}
                                                -
                                                {{ filteredPrestasiData.length ? (currentPage - 1) * perPage +
                                                    filteredPrestasiData.length : 0 }}

                                            </span>
                                            dari
                                            <span class="font-semibold text-gray-900 dark:text-white">
                                                {{ prestasi.length }}
                                            </span>
                                            data
                                        </span>
                                        <Pagination :totalPages="totalPages" :perPage="perPage"
                                            :currentPage="currentPage" @pageChanged="onPageChanged" />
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
                                    <div v-if="monitoring.length == 0"
                                        class="text-gray-400 items-center justify-center text-center">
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
                                <div class="flex w-full col-span-8 items-center">
                                    <div
                                        class="col-span-5 flex flex-auto items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                        <span clas="text-green-500">
                                            <IconFileDescription />
                                        </span>
                                        <span class="tracking-wide">Diklat</span>
                                    </div>
                                    <div class="">
                                        <button
                                            v-if="$page.props.user.permissions.includes('training.storeAtlet') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                            @click="createModalDiklat(data)" type="button" id="create-product-button"
                                            class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                            <IconPlus class="w-4 h-4 mr-1.5" />
                                            Tambah data diklat
                                        </button>
                                    </div>
                                </div>
                                <div class="col-span-6 overflow-x-auto" v-if="filteredDiklatData != 0">
                                    <table class="m-auto w-full">
                                        <thead class="border-b">
                                            <tr>
                                                <th class="px-4 py-2">Nama Kegiatan</th>
                                                <th class="px-4 py-2">Lokasi Kegiatan</th>
                                                <th class="px-4 py-2">Keterangan</th>
                                                <th class="px-4 py-2">Bukti/Sertifikat</th>
                                                <!-- <th class="px-4 py-2">Aksi</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- TODO prestasi -->
                                            <tr v-for="diklat in filteredDiklatData" :key="diklat.id">
                                                <td class="border-b px-4 py-2">
                                                    <div class="flex flex-col ">
                                                        <div class="text-lg font-semibold">
                                                            {{ diklat.kegiatan }}
                                                        </div>
                                                        <div class="text-[10pt]">
                                                            Tanggal : {{ dateFormat(diklat.tanggal) }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <!-- <td class="border-b px-4 py-2">
                                                    {{diklat.durasi}}{{diklat.satuan_durasi}}
                                                </td> -->
                                                <td class="border-b px-4 py-2">
                                                    <div class="flex flex-col ">
                                                        <div class="font-semibold text-md">
                                                            Di {{ diklat.lokasi }}
                                                        </div>
                                                        <div class="text-xs">
                                                            Selama {{ diklat.durasi }} {{ diklat.satuan_durasi }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="border-b px-4 py-2">{{ diklat.keterangan }}</td>
                                                <td class="border-b px-4 py-2 items-center">
                                                    <div v-if="diklat.bukti_sertifikat !== null"
                                                        lass="flex flex-col items-center">
                                                        <button @click="buktiPreviewModal(diklat)" type="button"
                                                            class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                            <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                            Bukti Pelatihan
                                                        </button>
                                                    </div>
                                                </td>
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
                                    <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                                        aria-label="Table navigation">
                                        <!-- TODO DIKLAT -->
                                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                            Menampilkan
                                            <span class="font-semibold text-gray-900 dark:text-white">
                                                {{ filteredDiklatData.length ? (currentPageDiklat - 1) * perPageDiklat +
                                                    1
                                                    : 0 }} - {{ filteredDiklatData.length ? (currentPageDiklat - 1) *
                                                    perPageDiklat + filteredDiklatData.length : 0 }}

                                            </span>
                                            dari
                                            <span class="font-semibold text-gray-900 dark:text-white">
                                                {{ diklat.length }}
                                            </span>
                                            data
                                        </span>
                                        <Pagination :totalPages="totalPagesDiklat" :perPage="perPageDiklat"
                                            :currentPage="currentPageDiklat" @pageChanged="onPageChangedDiklat" />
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
                                        <span class="tracking-wide">Pemeriksaan Kesehatan</span>
                                    </div>
                                    <div class="col-span-6 overflow-x-auto" v-if="AsesmenAwalMedis">
                                        <table class="m-auto w-full">
                                            <thead class="border-b">
                                                <tr>
                                                    <th class="px-4 py-2 text-left">Tanggal Pemeriksaan</th>
                                                    <th class="px-4 py-2 text-left">Nama</th>
                                                    <th class="px-4 py-2 text-left">Kesimpulan</th>
                                                    <th class="px-4 py-2 text-left">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- TODO prestasi -->
                                                <tr v-for="item in filteredMCUData">
                                                    <td class="border-b px-4 py-2 font-bold">
                                                        {{ dateFormat(item.maap_created_at) }}</td>
                                                    <td class="border-b px-4 py-2 font-bold">{{ item.ps_nama }}</td>
                                                    <td v-if="item.rmrj_kesimpulan === 0"
                                                        class="border-b px-4 py-2 font-bold text-gray-50">
                                                        <div class="flex flex-col w-full">
                                                            <div class="bg-lime-500 text-center py-2 rounded-lg">
                                                                Fit
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td v-else-if="item.rmrj_kesimpulan === 1"
                                                        class="border-b px-4 py-2 font-bold text-gray-50">
                                                        <div class="flex flex-col w-full">
                                                            <div class="bg-amber-500 text-center py-2 rounded-lg">
                                                                Fit Dengan Catatan
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td v-else="item.rmrj_kesimpulan === 2"
                                                        class="border-b px-4 py-2 font-bold text-gray-50">
                                                        <div class="flex flex-col w-full">
                                                            <div class="bg-red-500 text-center py-2 rounded-lg">
                                                                Unfit
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="border-b px-4 py-2">
                                                        <button
                                                            v-if="$page.props.user.permissions.includes('mcu.result') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                                            @click="downloadMCUResult(item)" class="">
                                                            <div
                                                                class="bg-sky-400 border border-sky-500 rounded-lg p-2 text-white font-bold">
                                                                Lihat Detail</div>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                                            aria-label="Table navigation">
                                            <!-- TODO DIKLAT -->
                                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                                Menampilkan
                                                <span class="font-semibold text-gray-900 dark:text-white">
                                                    {{ filteredMCUData.length ? (currentPageMCU - 1) * perPageMCU +
                                                        1
                                                        : 0 }} - {{ filteredMCUData.length ? (currentPageMCU - 1) *
                                                        perPageMCU + filteredMCUData.length : 0 }}

                                                </span>
                                                dari
                                                <span class="font-semibold text-gray-900 dark:text-white">
                                                    {{ mcu.length }}
                                                </span>
                                                data
                                            </span>
                                            <Pagination :totalPages="totalPagesMCU" :perPage="perPageMCU"
                                                :currentPage="currentPageMCU" @pageChanged="onPageChangedMCU" />
                                        </nav>
                                    </div>
                                    <div v-else class="text-gray-400 items-center justify-center text-center">
                                        Belum ada data MCU
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 xl:col-span-6 col-span-6 grid grid-cols-6">
                                <div
                                    class="col-span-5 flex items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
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
                                <div class="col-span-6 overflow-x-auto" v-if="filteredlink_laporanData != 0">
                                    <table class="m-auto w-full">
                                        <thead class="border-b">
                                            <tr>
                                                <th colspan="" class="px-4 py-2 w-1/2">Agenda Pemeriksaan</th>
                                                <!-- <th colspan="" class="px-4 py-2 w-1/2">Level Fisik</th> -->
                                                <th colspan="" class="px-4 py-2 w-1/2">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- TODO prestasi -->
                                            <tr v-for="pemeriksaan in filteredlink_laporanData" :key="pemeriksaan.id">
                                                <td class="border-b px-4 py-2 text-left font-medium">
                                                    {{ pemeriksaan.agenda_pemeriksaan_fisik.nama_agenda }}
                                                </td>
                                                <!-- <td class="border-b px-4 py-2 text-center">
                                                    <div v-if="pemeriksaan.level_fisik === 'OMEGA'"
                                                        class="flex flex-col w-full">
                                                        <div class="bg-lime-500 text-center py-2 text-gray-100 font-medium rounded-lg mx-[30%]">
                                                            {{pemeriksaan.level_fisik}}
                                                        </div>
                                                    </div>
                                                    <div v-else-if="pemeriksaan.level_fisik === 'ALPHA'" 
                                                        class="flex flex-col w-full">
                                                        <div class="bg-sky-500 text-center py-2 text-gray-100 font-medium rounded-lg mx-[30%]">
                                                            {{pemeriksaan.level_fisik}}
                                                        </div>
                                                    </div>
                                                    <div v-else-if="pemeriksaan.level_fisik === 'BETA'" 
                                                        class="flex flex-col w-full">
                                                        <div class="bg-yellow-500 text-center py-2 text-gray-100 font-medium rounded-lg mx-[30%]">
                                                            {{pemeriksaan.level_fisik}}
                                                        </div>
                                                    </div>
                                                    <div v-else-if="pemeriksaan.level_fisik === 'DELTA'"
                                                        class="flex flex-col w-full">
                                                        <div class="bg-amber-500 text-center py-2 text-gray-100 font-medium rounded-lg mx-[30%]">
                                                            {{pemeriksaan.level_fisik}}
                                                        </div>
                                                    </div>
                                                    <div v-else-if="pemeriksaan.level_fisik === 'EPSILON'"
                                                        class="flex flex-col w-full">
                                                        <div class="bg-red-500 text-center py-2 text-gray-100 font-medium rounded-lg mx-[30%]">
                                                            {{pemeriksaan.level_fisik}}
                                                        </div>
                                                    </div>
                                                    <div v-else-if="pemeriksaan.level_fisik === 'THETA'"
                                                        class="flex flex-col w-full">
                                                        <div class="bg-rose-600 text-center py-2 text-gray-100 font-medium rounded-lg mx-[30%]">
                                                            {{pemeriksaan.level_fisik}}
                                                        </div>
                                                    </div>
                                                    <div v-else-if="pemeriksaan.level_fisik === 'ZETA'"
                                                        class="flex flex-col w-full">
                                                        <div class="bg-violet-500 text-center py-2 text-gray-100 font-medium rounded-lg mx-[30%]">
                                                            {{pemeriksaan.level_fisik}}
                                                        </div>
                                                    </div>
                                                </td> -->
                                                <td class="border-b px-4 py-2 text-center">
                                                    <div v-if="pemeriksaan.file_pemeriksaan === ''"
                                                        class="shadow-lg rounded-lg flex flex-col items-center py-2 px-8 bg-amber-400 relative group cursor-not-allowed">
                                                        <IconFileOff class="text-white font-extrabold " />
                                                        <div
                                                            class="shadow-lg rounded-lg opacity-0 group-hover:opacity-100 duration-300 absolute inset-x-0 bottom-0 flex justify-center items-end text-sm bg-amber-400 text-amber-100 font-semibold">
                                                            File Tidak Tersedia</div>
                                                    </div>
                                                    <div v-else @click="download(pemeriksaan)"
                                                        class="flex flex-col items-center bg-sky-500 p-2 rounded-lg shadow-lg cursor-pointer">
                                                        <!-- <button   type="button" -->
                                                        <!-- class="text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"> -->
                                                        <IconDownload class="text-white" />
                                                        <!-- </button> -->
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                                        aria-label="Table navigation">
                                        <!-- TODO PRESTASI -->
                                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                            Menampilkan
                                            <span class="font-semibold text-gray-900 dark:text-white">
                                                {{ filteredlink_laporanData.length ? (currentPagelink_laporan - 1)
                                                    * perPagelink_laporan + 1 : 0 }} - {{ filteredlink_laporanData.length ?
                                                    (currentPagelink_laporan - 1) * perPagelink_laporan +
                                                    filteredlink_laporanData.length : 0 }}

                                            </span>
                                            dari
                                            <span class="font-semibold text-gray-900 dark:text-white">
                                                {{ link_laporan.length }}
                                            </span>
                                            data
                                        </span>
                                        <Pagination :totalPages="totalPageslink_laporan" :perPage="perPagelink_laporan"
                                            :currentPage="currentPagelink_laporan"
                                            @pageChanged="onPageChangedlink_laporan" />
                                    </nav>
                                </div>
                                <div v-else class="text-center col-span-6 text-gray-400">
                                    Tidak ada data Pemeriksaan Fisik
                                </div>
                            </div>
                            <div class="col-span-6 mt-8 mb-8">
                                <div class="col-span-2 mt-8 xl:mt-0">
                                    <div class="flex flex-row items-center">
                                        <div
                                            class="flex flex-auto items-center space-x-2 font-semibold text-gray-900 leading-8 mb-3">
                                            <span clas="text-green-500">
                                                <IconBusinessplan />
                                            </span>
                                            <span class="tracking-wide">Dana Pembinaan</span>
                                        </div>
                                        <div @click="createModalPembinaan(data)"
                                            v-if="$page.props.user.permissions.includes('fund.storeAtlet') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                            class="flex flex-row items-center bg-sky-500 hover:bg-sky-400 rounded-lg px-4 py-2 cursor-pointer text-white font-semibold">
                                            <IconPlus class="w-5 mr-2" />
                                            Tambah Dana Pembinaan
                                        </div>
                                    </div>
                                    <div v-if="pembinaan.length == 0"
                                        class="text-gray-400 items-center justify-center text-center">
                                        Belum ada data pembinaan
                                    </div>
                                    <div v-else class="text-gray-400">
                                        <div class="w-full bg-white  dark:bg-gray-800 p-4 md:p-6">
                                            <div class="flex justify-between mb-5">
                                                <div class="grid gap-4 grid-cols-2">
                                                </div>

                                            </div>
                                            <div id="line-chart"></div>
                                            <div
                                                class="grid grid-cols-1 items-center border-gray-200 border-t dark:border-gray-700 justify-between mt-2.5">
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

        <!-- form edit data atlet -->
        <form @submit.prevent="editData" id="drawer-update-product"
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
                                <div v-if="fotoSize > 1000000" class="flex flex-row items-center justify-center pt-2">
                                    <IconAlertTriangle class="text-red-700 mr-2" />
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
                            <div class="relative p-2 bg-gray-100 rounded-lg  justify-center align-items-center flex">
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
                        <div @click="resetKTPFotoSize" v-else class="flex items-center justify-center w-full">
                            <PhotoUploader class="w-full" id="edit-foto-ktp" @input="editFotoKtp($event)"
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
                                <div v-if="fotoKTPSize > 1000000"
                                    class="flex flex-row items-center justify-center pt-2">
                                    <IconAlertTriangle class="text-red-700 mr-2" />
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
                                {{ item.name }}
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
                                {{ item.name }}
                            </option>
                        </select>
                    </div>
                    <div class="relative">
                        <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            <b>Alamat Lengkap</b>
                        </span>
                        <textarea v-model="selectedData.alamat" placeholder="Masukkan alamat" name="alamat" id="alamat"
                            cols="30" rows="4"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 datepicker-input">
                        </textarea>
                    </div>
                    <div class="relative">
                        <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            <b>Alamat Domisili</b>
                        </span>
                        <textarea required v-model="selectedData.alamat_domisili" placeholder="Masukkan alamat domisili"
                            name="alamat_domisili" id="alamat_domisili" cols="30" rows="4"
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
                        <select @change="getCityLatihan($event.target.value)" v-model="selectedData.provinsi_latihan"
                            id="provinsi"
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
                        <label for="statusKeatletan"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            <b>Status Keatletan</b>
                        </label>
                        <select v-model="selectedData.status_keatletan" id="statusKeatletan"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            <option value="" disabled>Pilih Status Keatletan</option>
                            <option v-for="item in statusKeatletan" :key="item.id" :value="item.id">
                                {{ item.nama }}
                            </option>
                        </select>
                    </div>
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
                        <label for="jenis-kelamin" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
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
                        <label for="Tempat Lahir" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            <b>Tempat Lahir</b>
                        </label>
                        <input type="text" id="tempat-lahir"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            v-model="selectedData.tempat_lahir" placeholder="Masukkan tempat lahir" />
                    </div>
                    <div>
                        <label for="tanggal-lahir" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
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
                                {{ item.nama }}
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
                                {{ item.nama }}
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
                                {{ item.nama }}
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
                        <label for="ukuran_topi" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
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
                            <option v-for="item in ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3', 'Lainnya']" :key="item"
                                :value="item">
                                {{ item }}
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
                                {{ item.id }}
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
        </form>
        <!-- end form -->

        <!-- modal tambah diklat -->
        <div id="create-product-modal" tabindex="-1" aria-hidden="true"
            class="hidden mt-4 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
            <div class="relative w-full max-w-3xl h-full md:h-full">
                <!-- Modal content -->
                <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    <!-- Modal header -->
                    <div
                        class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Tambah Data Diklat
                        </h3>
                        <button @click="closeModal" type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                            <IconX class="w-5 h-5" />
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form @submit.prevent="submitDataDiklat">
                        <div class="grid gap-4 mb-4 sm:grid-cols-2">
                            <div>
                                <label for="cabor" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Cabor
                                </label>
                                <input type="text" name="cabor" id="cabor"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    v-model="selectedDataForDiklat.cabor_nama" required disabled />
                            </div>
                            <div>
                                <label for="peserta"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Jenis Peserta
                                </label>
                                <input type="text" name="peserta" id="peserta"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    v-model="selectedDataForDiklat.jenis_peserta" required disabled />
                            </div>
                            <div>
                                <label for="atlet" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Nama Atlet
                                </label>
                                <input type="text" name="atlet" id="atlet"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    v-model="selectedDataForDiklat.nama_atlet" required disabled />
                            </div>
                            <div>
                                <label for="kegiatan"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Nama Kegiatan
                                </label>
                                <input v-model="formDiklat.kegiatan" type="text" name="kegiatan" id="kegiatan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan nama kegiatan" required="" />
                            </div>
                            <div>
                                <label for="tanggal"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Pilih Tanggal Pelatihan
                                </label>
                                <input v-model="formDiklat.tanggal" type="date" name="tanggal" id="tanggal"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan tanggal pelatihan" required="" />
                            </div>
                            <div>
                                <label for="durasi"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Durasi Kegiatan
                                </label>
                                <div class="flex">
                                    <input v-model="formDiklat.durasi" type="number" name="durasi" id="durasi"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-l-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan durasi kegiatan" required />
                                    <select v-model="formDiklat.satuan_durasi"
                                        class="bg-gray-50 border border-l-0 border-gray-300 text-gray-900 text-sm rounded-r-lg focus:ring-primary-600 focus:border-primary-600 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                        <option value="HARI">HARI</option>
                                        <option value="BULAN">BULAN</option>
                                    </select>
                                </div>
                            </div>
                            <!-- <div>
                                <label for="lokasi"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Lokasi Kegiatan
                                </label>
                                <input v-model="form.lokasi" type="text" name="lokasi" id="lokasi"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan lokasi kegiatan" required="" />
                            </div> -->
                            <div>
                                <div class="flex justify-between">
                                    <label for="nomor-pertandingan"
                                        class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Lokasi Kegiatan
                                    </label>
                                    <label for="nomor-pertandingan"
                                        class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    </label>
                                </div>
                                <select v-model="formDiklat.lokasi" id="nomor_pertandingan"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required>
                                    <option value="" disabled>
                                        Pilih Lokasi
                                    </option>
                                    <option value="baru">
                                        Tambah Lokasi Baru
                                    </option>
                                    <option v-for="item in lokasiLatihan" :key="item.id" :value="item.lokasi">
                                        {{ item.lokasi }}
                                    </option>
                                </select>
                            </div>
                            <div v-if="formDiklat.lokasi === 'baru'" class=""></div>
                            <div v-if="formDiklat.lokasi === 'baru'">
                                <div class="flex justify-start">
                                    <label for="nomor-pertandingan"
                                        class="mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        Lokasi TC Baru
                                    </label>
                                </div>
                                <input type="text" v-model="formDiklat.lokasi_baru" name="nomor" id="nomor"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan Lokasi Baru" />
                            </div>
                            <div class="sm:col-span-2">
                                <label for="keterangan"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Keterangan
                                </label>
                                <textarea v-model="formDiklat.keterangan" id="keterangan" rows="4"
                                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan keterangan">
                            </textarea>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Bukti / Sertifikat Pelatihan
                            </span>
                            <div @click="resetFotoSertifikatSize" class="">
                                <PhotoUploader id="upload-foto" @input="upFotoSertifikat($event)"
                                    :isDestroyed="isDestroyed">
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span class="font-semibold">
                                            Klik untuk <i>upload</i> sertifikat anda
                                        </span>
                                        atau '<i>drag and drop</i>'
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        SVG, PNG, JPG atau GIF (1024 Kb atau 1 MB)
                                    </p>
                                    <div v-if="fotoSertifikatSize > 1000000"
                                        class="flex flex-row items-center justify-center pt-2">
                                        <IconAlertTriangle class="text-red-700 mr-2" />
                                        <small class="text-red-700">File terlalu besar !</small>
                                    </div>
                                </PhotoUploader>
                            </div>
                        </div>
                        <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                            <div v-if="fotoSertifikatSize > 1000000" class="">
                                <button
                                    class="w-full sm:w-auto justify-center text-white inline-flex bg-gray-500 hover:bg-gray-400 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-500 dark:focus:ring-gray-400 cursor-not-allowed"
                                    disabled>
                                    Simpan Data
                                </button>
                            </div>
                            <div v-else class="">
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
        <!-- end tambah diklat -->

        <!-- Modal Bukti diklat -->
        <div id="bukti-modal" tabindex="-1"
            class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative w-full h-auto max-w-md max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <button type="button" @click="closeModal()"
                        class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white">
                        <IconX class="w-5 h-5" />
                        <span class="sr-only">Close modal</span>
                    </button>
                    <div class="p-6 text-center">
                        <div class="image overflow-hidden">
                            <img class="h-auto w-full mx-auto"
                                :src="'https://dc.koniriau.org/' + selectedBuktiDiklat.sertifikat">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end modal bukti diklat -->

        <!-- modal tambah pembinaan -->
        <div id="create-modal-pembinaan" tabindex="-1" aria-hidden="true"
            class="hidden mt-4 overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
            <div class="relative w-full max-w-3xl h-full md:h-full">
                <!-- Modal content -->
                <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    <!-- Modal header -->
                    <div
                        class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Tambah Data Pembinaan
                        </h3>
                        <button @click="closeModal" type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                            <IconX class="w-5 h-5" />
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form @submit.prevent="submitDataPembinaan">
                        <div class="grid gap-4 mb-4 sm:grid-cols-2">
                            <div>
                                <label for="cabor" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Cabor
                                </label>
                                <input v-model="selectedDataForPembinaan.cabor_nama" type="text" name="cabor" id="cabor"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 cursor-not-allowed"
                                    placeholder="Masukkan nama cabor" required="" disabled />
                            </div>
                            <div>
                                <label for="atlet" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Nama Atlet
                                </label>
                                <input v-model="selectedDataForPembinaan.nama" type="text" name="atlet" id="atlet"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 cursor-not-allowed"
                                    placeholder="Masukkan nama atlet" required="" disabled />
                            </div>
                            <div>
                                <label for="tahun" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Tahun
                                </label>
                                <input v-model="formPembinaan.tahun" type="number" name="tahun" id="tahun"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Masukkan tahun pembinaan" required="" />
                            </div>
                            <div>
                                <label for="nominal"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Nominal
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-2">
                                        RP
                                    </span>
                                    <input v-model="formPembinaan.nominal" type="text" @input="formatNominal"
                                        name="nominal" id="nominal"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 pl-10 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        placeholder="Masukkan nominal" required />
                                </div>
                            </div>
                        </div>
                        <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                            <button type="submit"
                                class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                Simpan Data
                            </button>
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
        <!-- end modal -->
    </Layout>
</template>

<script setup>
import { Head, router, usePage, Link, useForm } from '@inertiajs/vue3';
import { watch, ref, computed, reactive, onMounted } from 'vue';
import Layout from '../Layouts/App.vue'
import Pagination from './Pagination.vue';
import { initFlowbite, Drawer, Modal } from 'flowbite';
import {
    IconFileDescription,
    IconClipboardHeart,
    IconPlus,
    IconX,
    IconFileOff,
    IconTrash,
    IconEyeFilled,
    IconAlertTriangle,
    IconChevronDown
} from '@tabler/icons-vue';
import { IconInfoCircle, IconDownload } from '@tabler/icons-vue';
import { IconHeartRateMonitor } from '@tabler/icons-vue';
import ApexCharts from 'apexcharts';
import { IconBusinessplan } from '@tabler/icons-vue';
import { IconUserPlus } from '@tabler/icons-vue';
import axios from 'axios';
import PhotoUploader from './PhotoUploader.vue';

const title = 'Detail Atlet'

const totalPages = computed(() => {
    return Math.ceil(usePage().props.prestasi.length / perPage.value)
})

const totalPagesDiklat = computed(() => {
    return Math.ceil(usePage().props.diklat.length / perPageDiklat.value)
})

const totalPageslink_laporan = computed(() => {
    return Math.ceil(usePage().props.link_laporan.length / perPagelink_laporan.value)
})

const totalPagesMCU = computed(() => {
    return Math.ceil(usePage().props.mcu.length / perPageMCU.value)
})


const onPageChanged = (page) => {
    currentPage.value = page
}
const onPageChangedDiklat = (page) => {
    currentPageDiklat.value = page
}
const onPageChangedlink_laporan = (page) => {
    currentPagelink_laporan.value = page
}
const onPageChangedMCU = (page) => {
    currentPageMCU.value = page
}
const perPage = ref(5)
const currentPage = ref(1)

const perPageDiklat = ref(5)
const currentPageDiklat = ref(1)

const perPagelink_laporan = ref(5)
const currentPagelink_laporan = ref(1)

const perPageMCU = ref(5)
const currentPageMCU = ref(1)

const isComponentMounted = ref(false)

onMounted(() => {
    initFlowbite()
    isComponentMounted.value = true
    renderCharts()
    getProvince()
    getProvinceLatihan()
    checkboxStatus()
    // updateDrawer()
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
const filteredlink_laporanData = computed(() => {
    const data = usePage().props.link_laporan
    const start = (currentPagelink_laporan.value - 1) * perPagelink_laporan.value
    const end = currentPagelink_laporan.value * perPagelink_laporan.value
    return data.slice(start, end)
})

const filteredMCUData = computed(() => {
    const data = usePage().props.mcu
    const start = (currentPageMCU.value - 1) * perPageMCU
    const end = currentPageMCU.value * perPageMCU.value
    return data.slice(start, end)
});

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
    link_laporan: Object,
    mcu: Object,
    atletAll: Array,
    lokasiLatihan: Array,
    link_laporan: Array
})

const selectedData = ref({})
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



const pelatihByCabor = ref({})
const drawer = ref(null)
const eventSelected = ref('')
const caborSelected = ref('')
const nomorPertandingan = ref([])
const eventNama = ref('')
const caborNama = ref('')
const nomorPertandinganNama = ref('')
const faseNama = ref('')

const activated = ref(1)
const deactivated = ref(0)

const jenisKelamin = ref([
    { id: 'L', nama: 'Laki-laki' },
    { id: 'P', nama: 'Perempuan' },
])
const status = ref([
    { id: 'Belum Menikah', nama: 'Belum Menikah' },
    { id: 'Menikah', nama: 'Menikah' },
])
const statusKeatletan = ref([
    { id: 'KONI', nama: 'KONI' },
    { id: 'NON-KONI', nama: 'NON-KONI' },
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
    { id: 'B+', nama: 'B' },
    { id: 'AB+', nama: 'AB+' },
    { id: 'O+', nama: 'O+' },
    { id: 'A-', nama: 'A-' },
    { id: 'B-', nama: 'B-' },
    { id: 'AB-', nama: 'AB-' },
    { id: 'O-', nama: 'O-' },
])
const provinsi = ref([])
const provinsiLatihan = ref([])
const kota = ref([])
const kotaLatihan = ref([])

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

const formatMoney = (nominal) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(nominal)
}

const cariEvent = ref('')

const filteredEvent = computed(() => {
    return props.event.filter((item) => {
        return item.nama.toLowerCase().includes(cariEvent.value.toLowerCase())
    })
})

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

const renderCharts = () => {
    if (isComponentMounted.value && typeof ApexCharts !== 'undefined') {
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

        if (document.getElementById("column-chart")) {
            const chart = new ApexCharts(document.getElementById("column-chart"), options);
            chart.render();
        }
    }
}

const closeModal = () => {
    fotoSize.value = 0
    fotoKTPSize.value = 0
    fotoSertifikatSize.value = 0
    isDestroyed.value = true
    formDiklat.kegiatan = ''
    formDiklat.tanggal = ''
    formDiklat.durasi = ''
    formDiklat.keterangan = ''
    formDiklat.foto = ''
    formDiklat.fotoFile = ''
    formDiklat.lokasi = 'Pilih Lokasi'
    formPembinaan.tahun = ''
    formPembinaan.nominal = ''
    modal.value.hide()
    if (Object.keys(form).length > 0) {
        Object.keys(form).forEach((key) => {
            form[key] = ''
        })
    }
}

const download = ((field) => {
    window.open(field.link_laporan)
})

const AsesmenAwalMedis = ref({});

const downloadMCUResult = ((field) => {
    const url = '/getMCUResult/' + field.rmrj_id
    window.open(url, '_blank')
});

const tambahPrestasi = () => {
    router.get('/achievement');
}

const tambahDiklat = () => {
    router.get('/training');
}

const tambahPembinaan = () => {
    router.get('/fund')
};

const isDestroyed = ref(false)
const isPhotoRemoved = ref(false)
const isPhotoKtpRemoved = ref(false)

const updateDrawer = (field) => {
    isPhotoRemoved.value = false
    isPhotoKtpRemoved.value = false

    getCity(field.profil.provinsi)
    getCityLatihan(field.provinsi_latihan)
    getCabor(field.cabor_id)

    selectedData.value = Object.assign({}, field.profil)
    selectedData.value.cabor_id = field.cabor.id
    selectedData.value.atlet_id = field.id
    selectedData.value.pelatih_id = field.pelatih_id
    selectedData.value.kondisi_kesehatan = field.kondisi_kesehatan
    selectedData.value.provinsi_latihan = field.provinsi_latihan
    selectedData.value.kabupaten_latihan = field.kabupaten_latihan
    selectedData.value.status_keatletan = field.status_keatletan

    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = initDrawer(targetEl)
    drawer.show()
}

const editedPhoto = ref(null)
const editedPhotoFile = ref(null)
const editedPhotoKtp = ref(null)
const editedPhotoKtpFile = ref(null)

const editFoto = (event) => {
    editedPhoto.value = event.value[0]
    editedPhotoFile.value = event.value
    fotoSize.value = event.value[0].size

}

const editFotoKtp = (event) => {
    editedPhotoKtp.value = event.value[0]
    editedPhotoKtpFile.value = event.value
    fotoKTPSize.value = event.value[0].size

}

let editedData = useForm({
    nama: '',
    nik: '',
    email: '',
    nomor_hp: '',
    alamat: '',
    foto: '',
    cabor_id: '',
})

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
        provinsi: selectedData.value.provinsi,
        kabupaten: selectedData.value.kabupaten,
        kondisi_kesehatan: selectedData.value.kondisi_kesehatan,
        pendidikan_terakhir: selectedData.value.pendidikan_terakhir,
        foto: foto,
        foto_ktp: foto_ktp,
        cabor_id: selectedData.value.cabor_id,
        pelatih_id: selectedData.value.pelatih_id,
        is_photo_removed: isPhotoRemoved.value,
        is_photo_ktp_removed: isPhotoKtpRemoved.value,
        no_bpjs_kes: selectedData.value.no_bpjs_kesehatan,
        no_bpjs_naker: selectedData.value.no_bpjs_ketenagakerjaan,
        ukuran_baju: selectedData.value.ukuran_baju,
        ukuran_sepatu: selectedData.value.ukuran_sepatu,
        ukuran_training_spek: selectedData.value.ukuran_training_spek,
        ukuran_baju_kaos: selectedData.value.ukuran_baju_kaos,
        ukuran_topi: selectedData.value.ukuran_topi,
        ukuran_celana_training: selectedData.value.ukuran_celana_training,
        ukuran_jaket_training: selectedData.value.ukuran_jaket_training,
        alamat_domisili: selectedData.value.alamat_domisili,
        provinsi_latihan: selectedData.value.provinsi_latihan,
        kabupaten_latihan: selectedData.value.kabupaten_latihan,
        status_keatletan: selectedData.value.status_keatletan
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

const getCabor = (item) => {
    axios.get(`/getCoach/${item}`)
        .then((response) => {
            pelatihByCabor.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

const removeFoto = (id) => {
    delete props.data.profil.foto
    isPhotoRemoved.value = true
}

const removeFotoKtp = (id) => {
    delete props.data.profil.foto_ktp
    isPhotoKtpRemoved.value = true
}

const closeDrawer = () => {
    isDestroyed.value = true
    isPhotoRemoved.value = false
    isPhotoKtpRemoved.value = false
    selectedData.value = Object.assign({}, {})
    drawer.value.hide()
}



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

    axios.get(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${idProvinsi}.json`)
        .then((response) => {
            kota.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

const getProvinceLatihan = () => {
    axios.get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
        .then((response) => {
            provinsiLatihan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
}

const getCityLatihan = (nama) => {
    let idProvinsiLatihan = ''
    provinsiLatihan.value.forEach((item) => {
        if (item.name == nama) {
            idProvinsiLatihan = item.id
        }
    })

    axios.get(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${idProvinsiLatihan}.json`)
        .then((response) => {
            kotaLatihan.value = response.data
        })
        .catch((error) => {
            console.log(error)
        })
};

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
};

const checkboxStatus = () => {
    const checkbox = document.getElementById('status-atlet')
    if (props.data.is_aktif === 1) {
        checkbox.setAttribute('checked', true)
    }
}

const statusUpdate = () => {
    if (props.data.is_aktif === 0) {
        editedData = {
            is_aktif: activated.value
        }

        router.post(`/athlete/status-update/${props.data.id}`,
            {
                _method: 'PUT',
                data: editedData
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
        editedData = {
            is_aktif: deactivated.value
        }

        router.post(`/athlete/status-update/${props.data.id}`,
            {
                _method: 'PUT',
                data: editedData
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

const fotoSize = ref(0);
const fotoKTPSize = ref(0);
const fotoSertifikatSize = ref(0);

const resetFotoSize = () => {
    fotoSize.value = 0
    editedPhoto.value = ''
    editedPhotoFile.value = ''

}

const resetKTPFotoSize = () => {
    fotoKTPSize.value = 0
    editedPhotoKtp.value = ''
    editedPhotoKtpFile.value = ''
};

const resetFotoSertifikatSize = () => {
    fotoSertifikatSize.value = 0
    editedPhotoKtp.value = ''
    editedPhotoKtpFile.value = ''
};

const upFotoSertifikat = (event) => {
    formDiklat.fotoFile = event.value[0]
    formDiklat.foto = event.value
    fotoSertifikatSize.value = event.value[0].size
}

const formDiklat = reactive({
    status_peserta: 'ATLET',
    peserta_id: props.data.id,
    cabor: props.data.cabor_id,
    kegiatan: '',
    tanggal: '',
    durasi: '',
    satuan_durasi: 'HARI',
    keterangan: '',
    foto: '',
    fotoFile: '',
    lokasi: ''
})

const selectedDataForDiklat = ref({})

const createModalDiklat = (data) => {
    selectedDataForDiklat.value.cabor_id = data.cabor_id
    selectedDataForDiklat.value.cabor_nama = data.cabor.nama
    selectedDataForDiklat.value.jenis_peserta = 'ATLET'
    selectedDataForDiklat.value.nama_atlet = data.profil.nama
    const targetEl = document.querySelector('#create-product-modal')
    const modal = initModal(targetEl)
    modal.show()
}

const initModal = (targetEl) => {
    isDestroyed.value = false
    modal.value = new Modal(targetEl, {
        backdropClass: 'bg-gray-900 bg-opacity-50',
        closable: false,
        onShow: () => {
        },
        onHide: () => {
            fotoSertifikatSize.value = 0
        },
    })
    return modal.value
}

function submitDataDiklat() {
    router.post('/training/atlet', formDiklat,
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

const selectedBuktiDiklat = ref({})
const buktiPreviewModal = (field) => {
    selectedBuktiDiklat.value.sertifikat = field.bukti_sertifikat
    const targetEl = document.querySelector('#bukti-modal')
    const modal = initModal(targetEl)
    modal.show()

};

// bagian tambah pembinaan
const selectedDataForPembinaan = ref({})
const createModalPembinaan = (data) => {
    selectedDataForPembinaan.value.nama = data.profil.nama
    selectedDataForPembinaan.value.atlet_id = data.id
    selectedDataForPembinaan.value.cabor_nama = data.cabor.nama
    selectedDataForPembinaan.value.cabor_id = data.cabor.id
    const targetEl = document.querySelector('#create-modal-pembinaan')
    const modal = initModal(targetEl)
    modal.show()
};
const formPembinaan = reactive({
    cabor_id: props.data.cabor.id,
    atlet_id: props.data.id,
    tahun: '',
    nominal: ''
});

const formatNominal = () => {
    let value = formPembinaan.nominal.toString().replace(/[^\d]/g, ''); // Remove non-numeric characters

    // Add commas every three digits starting from the right, tetap lakukan sebanyak apa pun angka nya (123141421231421241231)
    value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

    formPembinaan.nominal = value
};

function submitDataPembinaan() {
    formPembinaan.nominal = formPembinaan.nominal.replace(/,/g, '')
    router.post('/fund/atlet', formPembinaan,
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
    pointer-events: none;
    /* Mencegah tautan diklik */
    color: #ccc;
    /* Ganti warna untuk menunjukkan non-interactivity */
    cursor: not-allowed;
    /* Ganti kursor saat hover */
}
</style>
