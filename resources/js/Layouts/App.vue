<script setup>
    import Header from '../Pages/Header.vue';
    import Sidebar from '../Pages/Sidebar.vue';
    import Toast from '../Pages/Toast.vue';

    const props = defineProps({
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
                <div v-if="$page.props.flash.success !== null || $page.props.flash.error !== null">
                    <Toast
                        class="cursor-pointer"
                        @click="() => { $page.props.flash.success = null; $page.props.flash.error = null }"
                        :color="$page.props.flash.success ? 'green' : 'red'"
                        :status="$page.props.flash.success ? 'success' : 'error'"
                        :text="$page.props.flash.success ? $page.props.flash.success : $page.props.flash.error" />
                </div>
                <article>
                    <div class="p-6 lg:px-12">
                        <div v-if="title !== 'Dashboard'" class="flex justify-center items-center ">
                            <slot :title="title" />
                        </div>
                        <div v-else>
                            <slot :title="title" />
                        </div>
                    </div>
                </article>
            </div>
        </main>
</template>
