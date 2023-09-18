<script setup>
    import Header from '../Pages/Header.vue';
    import Sidebar from '../Pages/Sidebar.vue';

    defineProps({
        title: String
    })
</script>

<template>
    <aside >
        <Sidebar />
    </aside>
        <main class="lg:w-[calc(100%-14rem)] w-[calc(100%-3.73rem)] ml-auto">
            <div class="2xl:container mx-auto space-y-6">

                <header class="bg-white">
                    <Header :title="title" />
                </header>

                <article>
                    <div class="p-6 lg:px-12">
                        <div class="flex justify-center items-center ">
                            <slot :title="title" />
                        </div>
                    </div>
                </article>
            </div>
        </main>
</template>
