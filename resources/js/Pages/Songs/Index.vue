<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Pagination from '@/Components/Paginations/Pagination.vue'

defineProps({
    songs: Object,
})
</script>

<template>
    <Head title="songs" />

    <AppLayout>
        <div class="mx-auto w-full max-w-7xl space-y-6">
            <div class="flex gap-4">
                <div class="grow">
                    <h1 class="page-title">Songs</h1>
                </div>

                <div>
                    <Link :href="route('songs.create')" class="btn btn-link">
                        <i class="ri-add-line"></i>
                        Create
                    </Link>
                </div>
            </div>

            <div v-if="songs.data.length" class="card overflow-hidden">
                <div class="table-wrapperx">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Genre</th>
                                <th>Date Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="song in songs.data" :key="song.id">
                                <tr>
                                    <td>
                                        <Link
                                            :href="route('songs.show', { song: song.id })"
                                            class="font-bold hover:underline hover:decoration-teal-500"
                                            v-text="song.title"
                                        ></Link>
                                    </td>
                                    <td v-text="song.author"></td>
                                    <td v-html="song.genre"></td>
                                    <td>
                                        <div v-text="song.created_at.date"></div>
                                        <div class="text-xs text-zinc-500" v-text="song.created_at.time"></div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div v-else>
                <div class="card">
                    <div class="card-body">
                        <div class="text-center text-zinc-500">No Song found</div>
                    </div>
                </div>
            </div>

            <Pagination :pagination="songs" />
        </div>
    </AppLayout>
</template>
