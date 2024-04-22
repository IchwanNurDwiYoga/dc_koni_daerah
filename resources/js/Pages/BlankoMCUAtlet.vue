<template>
    <div id="app" ref="document" class="bg-gray-300 py-4 shadow-xl">
        <div class="border border-black p-8 mx-[20%] bg-white">
            <div id="element-to-convert">
                <div class="flex flex-row items-center border-b-4 border-black pb-2 mx-auto">
                    <div class="w-1/12 flex flex-row-reverse">
                        <img src="/images/koniriau.ico" alt="" class="h-[90px] absolute -mt-10 -mr-5">
                    </div>
                    <div class="flex flex-col text-center w-10/12">
                        <h1 class="text-[15pt] text-blue-700 arial font-extrabold">KOMITE OLAHRAGA NASIONAL INDONESIA
                        </h1>
                        <h1 class="text-[15pt] text-blue-700 arial font-extrabold">( KONI )</h1>
                        <h1 class="text-[15pt] text-blue-700 arial font-extrabold">PROVINSI RIAU</h1>
                        <P class="text-[9pt] text-blue-700 calibri">JL. GAJAH MADA No. 200 TELP/FAX (0761) 21201, 22637
                            PEKANBARU – RIAU e-mail:koni_riau@yahoo.com</P>
                    </div>
                    <div class="w-1/12">
                        <img src="/images/riau.png" alt="" class="h-[90px] w-[90px]">

                    </div>
                </div>
                <div class="border-t-2 border-black mt-1">
                    <div class="mt-4 px-8">
                        <div class="grid md:grid-cols-2 text-xs arial">
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Nama</div>
                                <div class="py-1">{{ data.profil.nama }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">NIK</div>
                                <div class="py-1">{{ data.profil.nik != 0 ? data.profil.nik : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">No. KK</div>
                                <div class="py-1">{{ data.profil.no_kk != 0 ? data.profil.no_kk : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">No. BPJS Kesehatan</div>
                                <div class="py-1">{{ data.profil.no_bpjs_kesehatan != 0 ? data.profil.no_bpjs_kesehatan
                                    : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">No. BPJS Naker</div>
                                <div class="py-1">{{ data.profil.no_bpjs_ketenagakerjaan != 0 ?
                                    data.profil.no_bpjs_ketenagakerjaan : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Jenis Kelamin</div>
                                <div class="py-1">{{ data.profil.jenis_kelamin === 'L' ? 'Laki-laki' :
                                    'Perempuan' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Nomor HP</div>
                                <div class="py-1">{{ data.profil.nomor_hp != 0 ? data.profil.nomor_hp : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Email</div>
                                <div class="py-1">
                                    <a class="text-blue-800" :href="`mailto:${data.profil.email}`">
                                        {{ data.profil.email != null ? data.profil.email : '-'}}</a>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Kabupaten</div>
                                <div class="py-1">{{ data.profil.kabupaten != null ? data.profil.kabupaten : '-' }}
                                </div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Provinsi</div>
                                <div class="py-1">{{ data.profil.provinsi != null ? data.profil.provinsi : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Alamat Lengkap</div>
                                <div class="py-1">{{ data.profil.alamat != null ? data.profil.alamat : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Alamat Domisili</div>
                                <div class="py-1">{{ data.profil.alamat_domisili != null ? data.profil.alamat_domisili
                                    : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Status</div>
                                <div class="py-1">{{ data.profil.status != null ? data.profil.status : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Lokasi Latihan/TC</div>
                                <div class="py-1">{{ data.provinsi_latihan !== null ? data.provinsi_latihan + ', '
                                    : '-' }} <br>{{ data.kabupaten_latihan !== null ? data.kabupaten_latihan : '' }}
                                </div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Pekerjaan</div>
                                <div class="py-1">{{ data.profil.pekerjaan != null ? data.profil.pekerjaan :'-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Tanggal Lahir</div>
                                <div class="py-1">{{ data.profil.tanggal_lahir != null ?
                                    dateFormat(data.profil.tanggal_lahir) : '-'}}
                                </div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Tempat Lahir</div>
                                <div class="py-1">{{ data.profil.tempat_lahir != null ? data.profil.tempat_lahir : '-'
                                    }}
                                </div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Tinggi Badan</div>
                                <div class="py-1">{{ data.profil.tinggi != 0 ? data.profil.tinggi+' cm' : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Berat Badan</div>
                                <div class="py-1">{{ data.profil.berat != 0 ? data.profil.berat+' Kg' : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Ukuran Baju</div>
                                <div class="py-1">{{ data.profil.ukuran_baju != 0 ? data.profil.ukuran_baju : '-' }}
                                </div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Ukuran Sepatu</div>
                                <div class="py-1">{{ data.profil.ukuran_sepatu != null ? data.profil.ukuran_sepatu :
                                    '-'}}
                                </div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Ukuran Training Spak/Pack</div>
                                <div class="py-1">{{ data.profil.ukuran_training_spek != 0 ?
                                    data.profil.ukuran_training_spek : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2">
                                <div class="py-1 font-semibold">Ukuran Baju Kaos</div>
                                <div class="py-1">{{ data.profil.ukuran_baju_kaos != null ?
                                    data.profil.ukuran_baju_kaos : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2">
                                <div class="py-1 font-semibold">Ukuran Topi</div>
                                <div class="py-1">{{ data.profil.ukuran_topi != null ? data.profil.ukuran_topi
                                    : '-' }}
                                </div>
                            </div>
                            <div class="grid grid-cols-2">
                                <div class="py-1 font-semibold">Ukuran Celana Training</div>
                                <div class="py-1">{{ data.profil.ukuran_celana_training != null ?
                                    data.profil.ukuran_celana_training : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2">
                                <div class="py-1 font-semibold">Ukuran Jaket Training</div>
                                <div class="py-1">{{ data.profil.ukuran_jaket_training != null ?
                                    data.profil.ukuran_jaket_training : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Kondisi Kesehatan</div>
                                <div class="py-1">{{ data.kondisi_kesehatan != null ? data.kondisi_kesehatan : '-' }}
                                </div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Pendidikan terakhir</div>
                                <div class="py-1">{{ data.profil.pendidikan_terakhir != null ?
                                    data.profil.pendidikan_terakhir : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 mr-4">
                                <div class="py-1 font-semibold">Golongan Darah</div>
                                <div class="py-1">{{ data.profil.golongan_darah != null ? data.profil.golongan_darah :
                                    '-'}}
                                </div>
                            </div>
                        </div>
                        <div class="mt-1 flex flex-col">
                            <div class="w-full text-center">
                                <h1 class="arial font-bold mb-2">FORM PERMINTAAN PEMERIKSAAN LABORATORIUM</h1>
                            </div>
                            <div class="mt-1">
                                <table class="border-collapse border border-black text-sm">
                                    <thead>
                                        <tr>
                                            <th class="px-8">
                                                <div class="mb-1">JENIS PEMERIKSAAN</div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <tr v-for="item in tableItems">
                                            <td class="border border-black">
                                                <div class="mb-1">
                                                    {{item}}
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="w-full text-right mt-2">
                                <h1 class="font-bold">Dokter Penanggung Jawab</h1>
                                <div class="w-full flex flex-row-reverse">
                                    <div class="h-28 w-1/3 border-b-2 border-black border-dotted"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-32">
                <button @click="exportToPDF"
                    class="animate-bounce px-8 py-2 bg-red-600 text-white font-extrabold rounded-lg shadow-xl shadow-red-700">
                    <div class="flex flex-row items-center">
                        <span>
                            <IconFileTypePdf />
                        </span>
                        Download
                    </div>
                </button>
            </div>
        </div>
    </div>
</template>
<script setup>
import html2pdf from 'html2pdf.js'
import{IconFileTypePdf} from '@tabler/icons-vue'
const props = defineProps({
    data: Object
});

const exportToPDF = () => {
    var element = document.getElementById('element-to-convert')
    var opt = {
        margin: 12,
        filename: 'Blanko MCU '+props.data.profil.nama+'.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: {format: 'letter', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}

const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options)
}

const tableItems = [
    'Darah Rutin',
    'Urin Rutin',
    'GDS',
    'SGOT',
    'SGPT',
    'Ureum',
    'Kreatinin'
];
</script>

<style>
.arial {
    font-family: "Arial", sans-serif;
    font-style: normal;
}
.calibri {
    font-family: "calibri", sans-serif;
    font-weight: bold;
    font-style: normal;
}
table{
    font-size: 12pt;
}

.grid{
    font-size: 10pt;
}
</style>