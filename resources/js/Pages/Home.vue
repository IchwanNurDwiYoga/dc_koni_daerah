<template>
    <Layout>
        <Head title="Welcome" />

        <h1 class="text-3xl font-bold underline">
            Hello {{ username }}
        </h1>

        Permissions: 

        <div v-if="$page.props.user.permissions.includes('read articles')">
            Read article
        </div>

        <div v-if="$page.props.user.permissions.includes('write articles')">
            Write article
        </div>

        <div v-if="$page.props.user.permissions.includes('edit articles')">
            Edit article
        </div>

        <div v-if="$page.props.user.permissions.includes('delete articles')">
            Delete article
        </div>

        <Link href="/logout" method="post" as="button">Log Out</Link>

    </Layout>
</template>

<script setup>
import Layout from '../Layouts/App.vue'
import { defineProps, computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'

const page = usePage()

const username = computed(() => page.props.auth.user.username)

console.log(page.props)

defineProps({ user: Object })

</script>