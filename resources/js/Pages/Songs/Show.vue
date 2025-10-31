<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import SelectInput from '@/Components/Forms/SelectInput.vue'
import InputLabel from '@/Components/Forms/InputLabel.vue'

const props = defineProps({
    song: Object,
    genres: Array,
})

const form = useForm({
    genres: '',
})

function destroy() {
    form.delete(route('songs.destroy', { song: props.song.id }), {
        preserveScroll: true,
        preserveState: true,
        onBefore: () => confirm('Are you sure you want to delete this song?'),
    })
}
</script>

<template>
    <Head :title="song.title" />

    <AppLayout>
        <div class="mx-auto w-full max-w-xl space-y-6">
            <div class="flex gap-4">
                <div class="grow">
                    <h1 class="page-title">{{ song.title }}</h1>
                </div>

                <div>
                    <Link :href="route('songs.index')" class="btn btn-link">
                        <i class="ri-arrow-left-long-fill"></i>
                        Back
                    </Link>
                </div>
            </div>

            <div class="card">
                <div class="card-body space-y-4">
                    <div>
                        <div class="font-bold">Title</div>
                        <div v-text="song.title"></div>
                    </div>

                    <div>
                        <div class="font-bold">Author</div>
                        <div v-html="song.author"></div>
                    </div>

                    <div>
                        <div class="font-bold">Genres</div>
                        <div v-html="song.genre"></div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <Link :href="route('songs.edit', { song: song.id })" class="btn btn-primary">
                    <i class="ri-pencil-line"></i>
                    Edit
                </Link>

                <button type="button" :disabled="form.processing" class="btn btn-danger" @click="destroy">
                    <i class="ri-delete-bin-line"></i>
                    <span>Delete Song</span>
                </button>
            </div>
        </div>
    </AppLayout>
</template>
