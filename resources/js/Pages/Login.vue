<template>
    <div class="lg:flex">
        <div class="lg:w-1/2 xl:max-w-screen-sm">
            <div class="py-12 bg-indigo-100 lg:bg-white flex justify-center lg:justify-start lg:px-12">
                <div class="cursor-pointer flex items-center">
                    <div>
                        <img class="mx-auto h-10 w-auto" src="/images/koniriau.ico" alt="logo">
                    </div>
                    <div class="text-2xl text-indigo-800 tracking-wide ml-2 font-semibold">
                        <div class="">{{ appName.appName }}</div>
                        <div class="">{{ tenant.name }}</div>
                    </div>
                </div>
            </div>
            <div class="mt-10 px-12 sm:px-24 md:px-48 lg:px-12 lg:mt-16 xl:px-24 xl:max-w-2xl">
                <h2 class="text-center text-4xl text-indigo-900 font-display font-semibold lg:text-left xl:text-5xl
                    xl:text-bold">Log in</h2>
                <div class="mt-12">
                    <form method="post" @submit.prevent="submit">
                        <div>
                            <div class="text-sm font-bold text-gray-700 tracking-wide">Email Address</div>
                            <input v-model="form.email" id="email" name="email" type="email" autocomplete="off"
                                class="w-full text-lg py-2 border-b border-gray-300 focus:outline-none focus:border-indigo-500"
                                placeholder="nama@koniriau.org">
                        </div>
                        <div class="mt-8">
                            <div class="flex justify-between items-center">
                                <div class="text-sm font-bold text-gray-700 tracking-wide">
                                    Password
                                </div>
                                <div>
                                    <a class="text-xs font-display font-semibold text-indigo-600 hover:text-indigo-800
                                        cursor-pointer">
                                        Lupa password?
                                    </a>
                                </div>
                            </div>
                            <input v-model="form.password" id="password" name="password" type="password"
                                autocomplete="current-password" required
                                class="w-full text-lg py-2 border-b border-gray-300 focus:outline-none focus:border-indigo-500"
                                placeholder="Enter your password">
                                <div class="flex items-center mt-4">
                                    <input type="checkbox" name="" id="" class="mr-2" @click="showPassword()" > <small>Tampilkan password</small>
                                </div>
                        </div>
                        <div v-if="form.errors.email" v-text="form.errors.email" class="text-red-700 text-xs mt-1">
                        </div>
                        <div class="mt-10">
                            <button type="submit" class="bg-indigo-500 text-gray-100 p-4 w-full rounded-full tracking-wide
                                font-semibold font-display focus:outline-none focus:shadow-outline hover:bg-indigo-600
                                shadow-lg">
                                Log In
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="
        hidden
        lg:flex
        items-center
        justify-center
        bg-indigo-100
        flex-1 h-screen">
            <img alt="illustration" class="object-fill h-full w-full" src="/assets/img/svg/run.svg">
            <div class="max-w-xs transform duration-200 hover:scale-110 cursor-pointer">
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

let form = useForm({
    email: '',
    password: '',
});

const props = defineProps({
    appName: {
        type: String
    },
    tenant: String
})

let submit = () => {
    form.post('/login');
};

const showPassword = () => {
    var pass = document.getElementById('password')
    if (pass.type === 'password') {
        pass.type = 'text'
    } else {
        pass.type = 'password'
    }
}

</script>
