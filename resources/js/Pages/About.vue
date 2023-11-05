<template>
    <Head :title="title" />
        <Layout :title="title">
        <div class="container">

            <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="myTab" data-tabs-toggle="#myTabContent" role="tablist">
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg" id="visi-tab" data-tabs-target="#visi" type="button" role="tab" aria-controls="visi" aria-selected="false">
                            Visi
                        </button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="misi-tab" data-tabs-target="#misi" type="button" role="tab" aria-controls="misi" aria-selected="false">
                            Misi
                        </button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="struktur-tab" data-tabs-target="#struktur" type="button" role="tab" aria-controls="struktur" aria-selected="false">
                            Struktur Organisasi
                        </button>
                    </li>
                </ul>
            </div>
            <div id="myTabContent">
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="visi" role="tabpanel" aria-labelledby="visi-tab">
                    KONI mempunyai tujuan mewujudkan prestasi olahraga yang membanggakan ditingkat dunia, membangun watak, mengangkat harkat dan martabat dan karakter kehormatan bangsa dalam rangka ikut serta mempererat, membina persatuan dan kesatuan bangsa, serta memperkokoh ketahanan nasional
                </div>
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="misi" role="tabpanel" aria-labelledby="misi-tab">
                    <p>
                    1. KONI menjadi induk organisasi yang professional, modern, dan mandiri
                    </p>

                    <p>
                    2. Pembinaan usia dini dan peningkatan prestasi atlet yang terencana dan berkesinambungan
                    </p>

                    <p>
                    3. Turut serta mengembangkan Sport Science, Sport Industry, dan Sport Tourism
                    </p>
                </div>
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="struktur" role="tabpanel" aria-labelledby="struktur-tab">
                    <img src="/assets/img/about/struktur.jpg" alt="Struktur Organisasi" class="w-full">
                </div>
            </div>
        </div>

        </Layout>
</template>

<script setup>
    import Layout from '../Layouts/App.vue'
    import { Head } from '@inertiajs/vue3'
    import { computed, onMounted } from 'vue'
    import { Drawer, initFlowbite, Modal } from 'flowbite'

    const title = computed(() => 'Tentang KONI')

    onMounted(() => {
        initFlowbite()
    })
</script>
