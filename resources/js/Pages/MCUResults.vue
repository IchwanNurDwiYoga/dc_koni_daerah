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
                <p class="text-4xl text-black font-semibold">Asesmen Awal Medis General</p>
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                A. ANAMNESIS
            </div>
            <div class="border-[1px] border-black my-2 grid">
                <div class="grid">
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Sumber</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_anamnesis_sumber }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Keluhan</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_anamnesis_keluhan }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Riwayat Penyakit Sekarang</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_anamnesis_riwayat_penyakit_sekarang
                            }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Riwayat Penyakit Dahulu</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_anamnesis_riwayat_penyakit_dahulu
                            }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Riwayat Penyakit Dalam Keluarga
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{
                            data.aamp_anamnesis_riwayat_penyakit_dalam_keluarga }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Alergi</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_anamnesis_riwayat_alergi }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Riwayat Pengobatan</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_anamnesis_riwayat_pengobatan }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                </div>
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                B. PSIKO-SOSIAL-EKONOMI-KULTURAL & SPIRITUAL
            </div>
            <div class="border-[1px] border-black my-2 grid">
                <div class="grid">
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Pekerjaan</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_bpsek_pekerjaan }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Ekonomi</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_bpsek_ekonomi }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Imunisasi</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_bpsek_imunisasi
                            }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Emosional</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_bpsek_status_emosional
                            }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Riwayat Perilaku Kekerasan
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{
                            data.aamp_bpsek_riwayat_perilaku_kekerasan }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Ketergantungan Obat</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_bpsek_ketergantungan_obat }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Ketergantungan Alkohol</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_bpsek_ketergantungan_obat }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Merokok</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_bpsek_ketergantungan_alkohol }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Agama</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_bpsek_agama }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Suku</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_bpsek_suku }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                </div>
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                C. PEMERIKSAAN TANDA VITAL
            </div>
            <div class="border-[1px] border-black my-2 grid">
                <div class="flex flex-row w-full border-b-[1px] border-black space-x-8">
                    <div class="px-4 py-2 text-[12pt] text-black"><b>GCS E</b> : {{ data.aamp_pttv_gcs_e }}</div>
                    <div class="px-4 py-2 text-[12pt] text-black"><b>GCS M</b> : {{ data.aamp_pttv_gcs_m }}</div>
                    <div class="px-4 py-2 text-[12pt] text-black"><b>GCS V</b> : {{ data.aamp_pttv_gcs_v }}</div>
                    <div class="px-4 py-2 text-[12pt] text-black"><b>Nadi(x/m)</b> : {{ data.aamp_pttv_nadi }}</div>
                    <div class="px-4 py-2 text-[12pt] text-black"><b>TD(mmHg)</b> : {{ data.aamp_pttv_darah }}</div>
                    <div class="px-4 py-2 text-[12pt] text-black"><b>Pernapasan(x/m)</b> : {{ data.aamp_pttv_pernapasan
                        }}</div>
                    <div class="px-4 py-2 text-[12pt] text-black"><b>Suhu(C)</b> : {{ data.aamp_pttv_suhu }}</div>
                    <div class="px-4 py-2 text-[12pt] text-black"><b>Sato2(%)</b> : {{ data.aamp_pttv_sato2 }}</div>
                </div>
                <div class="grid">
                    <div class="grid grid-cols-3 border-b-[1px] border-black">
                        <div class="px-4 py-2 text-[12pt] text-black">
                            <b>BB(Kg)</b> : {{ data.aamp_pttv_berat_badan_kg }}
                            <b>TB(Cm)</b> : {{ data.aamp_pttv_tinggi_badan_cm }}
                            <b>Keadaan Gizi</b> : {{ data.aamp_pttv_keadaan_gizi }}
                        </div>
                        <div class="px-4 py-2 text-[12pt] text-black"><b>keadaan Umum</b> : {{
                            data.aamp_pttv_keadaan_umum }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"><b>Tingkat Kesadaran</b> : {{
                            data.aamp_pttv_tingkat_kesadaran }}</div>
                    </div>
                </div>
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                D. PEMERIKSAAN FISIK
            </div>
            <div class="border-[1px] border-black my-2 grid">
                <div class="grid">
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Kepala</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_kepala }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Muka</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_muka }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Mata</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_mata }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Mulut</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_mulut }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Leher</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_leher }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Thorax</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_thorax }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Jantung</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_jantung}}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Paru</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_paru }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Hati</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_hati }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Limpa</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_limpa }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Abdomen</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_abdomen }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Ginjal Kemih</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_ginjal_kemih }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Anus</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_anus }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Ektremitas</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_ektremitas }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Lainnya</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pf_lainya }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                </div>
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                E. STAUS LOKALIS
            </div>
            <div class="my-1">
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                F. PEMERIKSAAN PENUNJANG
            </div>
            <div class="border-[1px] border-black my-2 grid">
                <div class="grid">
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Laboratorium</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pemeriksaan_penunjang_lab }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Radiologi</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pemeriksaan_penunjang_rad }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Lainnya</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_pemeriksaan_penunjang_lainya }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                </div>
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                G. DIAGNOSIS/MASALAH
            </div>
            <div class="border-[1px] border-black my-2 grid">
                <div class="grid">
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Utama</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_diagnosis_nps_utama_deskripsi.trim() === "" ? '-' : data.aamp_diagnosis_nps_utama_deskripsi }}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Tambahan 1</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_diagnosis_nps_tambahan1_deskripsi.trim() === "" ? '-' : data.aamp_diagnosis_nps_tambahan1_deskripsi}}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Tambahan 2</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_diagnosis_nps_tambahan2_deskripsi.trim() === "" ? '-' : data.aamp_diagnosis_nps_tambahan2_deskripsi}}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Tambahan 3</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_diagnosis_nps_tambahan3_deskripsi.trim() === "" ? '-' : data.aamp_diagnosis_nps_tambahan3_deskripsi}}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                    <div class="grid grid-cols-5 border-b-[1px] border-black">
                        <div class="px-4 py-2 font-semibold text-[12pt] text-black">Tambahan 4</div>
                        <div class="px-4 py-2 text-[12pt] text-black">: {{ data.aamp_diagnosis_nps_tambahan4_deskripsi.trim() === "" ? '-' : data.aamp_diagnosis_nps_tambahan4_deskripsi}}</div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                        <div class="px-4 py-2 text-[12pt] text-black"></div>
                    </div>
                </div>
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                H. PENATA LAKSANAAN
            </div>
            <div class="border-[1px] border-black my-2 grid">
                <div class="flex flex-row w-full ">
                    <div class="px-4 py-2">{{ data.aamp_penatalaksanaan.trim() === "" ?  '-' : data.aamp_penatalaksanaan }}</div>
                </div>
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                I. PEMERIKSAAN LANJUTAN
            </div>
            <div class="border-[1px] border-black my-2 grid">
                <div class="flex flex-row w-full ">
                    <div class="px-4 py-2">{{ data.aamp_pemeriksaan_lanjutan.trim() === "" ?  '-' : data.aamp_pemeriksaan_lanjutan }}</div>
                </div>
            </div>
            <div class="w-full border-[1px] border-black pl-2 py-2 bg-sky-600 font-bold text-white">
                J. RENCANA ASUHAN/TINDAK LANJUT
            </div>
            <div class="border-[1px] border-black my-2 grid">
                <div class="flex flex-row w-full ">
                    <div class="px-4 py-2">{{ data.aamp_rencana_asuhan.trim() === "" ?  '-' : data.aamp_rencana_asuhan }}</div>
                </div>
                <div class="border-t-[1px] border-black h-40">
                </div>
                <div class="border-t-[1px] border-black">
                    <div class="w-full flex flex-row-reverse pr-2 text-[12pt]">
                        {{ data.pgw_gelar_depan.trim() !== "" ? data.pgw_gelar_depan+". " : "" }}
                        {{ data.pgw_nama }}
                        {{ data.pgw_gelar_belakang.trim() !== "" ? ", "+data.pgw_gelar_belakang : "" }}
                    </div>
                </div>
                <div class="border-t-[1px] border-black">
                    <div class="w-full flex flex-row-reverse pr-2 text-[12pt]">
                        <p>Nama dan TTD Dokter yang membuat</p>
                    </div>
                </div>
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