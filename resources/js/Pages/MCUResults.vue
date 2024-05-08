<template>
    <div class="bg-gray-100">
        <div class="flex flex-col mx-[10%] bg-white px-6 py-3">
            <div class="bg-white flex flex-row">
                <div class="w-8/12 border-1 border-black pb-2 mx-auto border-[1px] m-2 pr-2">
                    <div class="flex flex-row items-center">
                        <div class="w-1/12 flex flex-row-reverse">
                            <img src="/images/koniriau.ico" alt="" class="h-[90px] absolute -mt-10 -mr-5">
                        </div>
                        <div class="flex flex-col text-center w-10/12 border-b-4 border-black">
                            <h1 class="text-[15pt] text-black arial font-extrabold">KOMITE OLAHRAGA NASIONAL INDONESIA
                            </h1>
                            <h1 class="text-[15pt] text-black arial font-extrabold">( KONI )</h1>
                            <h1 class="text-[15pt] text-black arial font-extrabold">PROVINSI RIAU</h1>
                            <P class="text-[9pt] text-black calibri border-black pb-2">JL. GAJAH MADA No. 200 TELP/FAX
                                (0761)
                                21201, 22637
                                PEKANBARU – RIAU e-mail:koni_riau@yahoo.com</P>
                        </div>
                        <div class="w-1/12">
                            <img src="/images/riau.png" alt="" class="h-[90px] w-[90px]">
                        </div>
                    </div>
                </div>
                <div class="w-4/12 border-y-[1px] border-r-[1px] border-black my-2">
                    <div class="grid">
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold">Nama Lengkap</div>
                            <div class="px-4 py-2">: {{ data.ps_nama }}</div>
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold">Nomor Rekam Medis</div>
                            <div class="px-4 py-2">: {{ data.ps_kode }}</div>
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold">Tanggal Lahir</div>
                            <div class="px-4 py-2">: {{ dateFormat(data.ps_tgl_lahir) }}</div>
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-2 font-semibold">Jenis Kelamin</div>
                            <div class="px-4 py-2">: {{ data.ps_jkel == 'l' ? 'Laki-laki' : 'Perempuan' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center bg-white">
                <p class="text-4xl text-black font-semibold">RESUME MEDIS</p>
            </div>
            <div class="border-black border-[1px]">
                <table style="border: 1px solid;">
                    <tbody>
                        <tr>
                            <td>Nomor Registrasi</td>
                            <td>:</td>
                            <td>{{ data.pl_reg_kode }}</td>
                            <td>Tanggal Pemeriksaan</td>
                            <td>:</td>
                            <td>{{ dateFormat(data.maap_created_at) }}</td>
                        </tr>
                        <tr>
                            <td>Keluhan</td>
                            <td>:</td>
                            <td colspan="4">{{ data.rmrj_keluhan }}</td>
                        </tr>
                        <tr>
                            <td>Ringkasan Riwayat Penyakit</td>
                            <td>:</td>
                            <td colspan="4">
                                {{ 
                                    data.rmrj_riwayat_penyakit
                                }}
                            </td>
                        </tr>
                        <tr>
                            <td>Tekanan Darah</td>
                            <td>:</td>
                            <td>{{ data.rmrj_tanda_vital_td_darah }} mmHg</td>
                            <td>Nadi</td>
                            <td>:</td>
                            <td>{{data.rmrj_tanda_vital_td_nadi}} x/m</td>
                        </tr>
                        <tr>
                            <td>Pernapasan</td>
                            <td>:</td>
                            <td>{{ data.rmrj_tanda_vital_td_pernapasan }} x/m</td>
                            <td>Suhu</td>
                            <td>:</td>
                            <td>{{ data.rmrj_tanda_vital_td_suhu }} <sup>°</sup>C</td>
                        </tr>
                        <tr>
                            <td>Pemeriksaan Fisik</td>
                            <td>:</td>
                            <td colspan="4">{{ data.rmrj_pemeriksaan_fisik }}</td>
                        </tr>
                        <tr>
                            <td>Tindakan Diagnostik Laboratorium</td>
                            <td>:</td>
                            <td colspan="4">{{ data.rmrj_tindakan_diagnostik_labor.trim() !== "" ? data.rmrj_tindakan_diagnostik_labor : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Tindakan Diagnostik Radiologi</td>
                            <td>:</td>
                            <td colspan="4">{{ data.rmrj_tindakan_diagnostik_radiologi.trim() !== "" ? data.rmrj_tindakan_diagnostik_radiologi : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Tindakan Diagnostik Lainya</td>
                            <td>:</td>
                            <td colspan="4">{{data.rmrj_tindakan_diagnostik_lainya.trim() !== "" ? data.rmrj_tindakan_diagnostik_lainya : '-'}}</td>
                        </tr>
                        <!-- <tr>
            <td>Diagnosa</td>
            <td>:</td>
            <td colspan="4">
                <table border='1'>
                    <tr>
                        <td>Jenis</td>
                        <td>ICD10</td>
                    </tr>
                    <tr>
                        <td>UTAMA</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 1</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 2</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 3</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 4</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 5</td>
                        <td>-</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>Tindakan</td>
            <td>:</td>
            <td colspan="4">
                <table border='1'>
                    <tr>
                        <td>Jenis</td>
                        <td>ICD9</td>
                    </tr>
                    <tr>
                        <td>UTAMA</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 1</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 2</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 3</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 4</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>TAMBAHAN 5</td>
                        <td>-</td>
                    </tr>
                </table>
            </td>
        </tr> -->
                        <tr>
                            <td>Terapi</td>
                            <td>:</td>
                            <td colspan="4">{{data.rmrj_terapi.trim() !== '' ? data.rmrj_terapi : '-'}}</td>
                        </tr>
                        <tr>
                            <td>Status Keluar</td>
                            <td>:</td>
                            <td colspan="4">{{ data.rmrj_status_keluar.trim() !== "" ? data.rmrj_status_keluar : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Rencana Tindak Lanjut</td>
                            <td>:</td>
                            <td colspan="4">{{ data.rmrj_rencana_tindak_lanjut.trim() !== "" ? data.rmrj_rencana_tindak_lanjut : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Keterangan Lainya</td>
                            <td>:</td>
                            <td colspan="4">{{ data.rmrj_keterangan_lainnya}}</td>
                        </tr>
                        <tr>
                            <td>Kesimpulan</td>
                            <td>:</td>
                            <td v-if="data.rmrj_kesimpulan === 0"colspan="4">Fit</td>
                            <td v-else-if="data.rmrj_kesimpulan === 1"colspan="4">Fit Dengan Catatan</td>
                            <td v-else colspan="4">Unfit</td>
                        </tr>
                        <!-- Fix these . later -->
                        <tr style="padding-top: 40px">
                            <td colspan="6" style="color: #FFF;">.</td>
                        </tr>
                        <tr style="padding-top: 40px">
                            <td colspan="6" style="color: #FFF;">.</td>
                        </tr>
                        <tr style="padding-top: 40px">
                            <td colspan="6" style="color: #FFF;">.</td>
                        </tr>
                        <tr style="padding-top: 40px">
                            <td colspan="6" style="color: #FFF;">.</td>
                        </tr>
                        <tr style="padding-top: 40px">
                            <td colspan="6" style="color: #FFF;">.</td>
                        </tr>
                        <tr>
                            <td align="right" colspan="3" style="text-decoration: underline;">dr Ruswaldi Munir, Sp.KO
                            </td>
                            <td align="right" colspan="3" style="text-decoration: underline;">{{ data.pgw_gelar_depan }} {{data.pgw_nama}} {{ data.pgw_gelar_belakang }}</td>
                        </tr>
                        <tr>
                            <td align="right" colspan="3">Nama dan Tanda Tangan Koordinator Klinik</td>
                            <td align="right" colspan="3">Nama dan Tanda Tangan Dokter yang memeriksa</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
<script setup>

const props = defineProps({
    data : Object,
})
const dateFormat = (date) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString('id-ID', options)
};

</script>