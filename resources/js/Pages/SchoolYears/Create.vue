<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
</script>

<template>
    <Head title="create school year" />

    <AppLayout>
        <div class="mx-auto w-full max-w-3xl space-y-6">
            <div class="flex gap-4">
                <div class="grow">
                    <h1 class="page-title">Create School Year</h1>
                </div>
                <div>
                    <Link :href="route('schoolyears.index')" class="btn btn-link">
                        <i class="ri-arrow-left-line"></i>
                        Back
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
