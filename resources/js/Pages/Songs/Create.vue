<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Checkbox, InputLabel, InputError, EditorInput, SelectInput, TextInput, TextareaInput } from '@/Components/Forms'

defineProps({
    genres: Array,
})

const form = useForm({
    title: '',
    author: '', 
    genre: '',
})

function submit() {
    form.post(route('songs.store'), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => form.reset(),
    })
}
</script>

<template>
    <Head title="Create Song" />

    <AppLayout>
        <div class="mx-auto w-full max-w-xl space-y-6">
            <div class="flex gap-4">
                <div class="grow">  
                    <h1 class="page-title">Create Song</h1>
                </div>

                <div>
                    <Link :href="route('songs.index')" class="btn btn-link">
                        <i class="ri-arrow-left-long-fill"></i>
                        Back
                    </Link>
                </div>
            </div>

            <form class="space-y-4 md:space-y-6" @submit.prevent="submit">
                <div class="card">
                    <div class="card-body space-y-4">
                        <div>
                            <InputLabel value="Title" for="title" />
                            <TextInput id="title" v-model="form.title" class="w-full" required />
                            <InputError :message="form.errors.title" />
                        </div>

                        <div>
                            <InputLabel value="Genre" for="genre" />
                            <SelectInput id="genre" v-model="form.genre" class="w-full" required>
                                <option value=""></option>
                                <option v-for="genre in genres" :key="genre.value" :value="genre.value" v-text="genre.label"></option>
                            </SelectInput>
                        </div>

                        <div>
                            <InputLabel value="Author" for="author" />
                            <TextInput id="author" v-model="form.author" class="w-full" required />
                            <InputError :message="form.errors.author" />
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" :disabled="form.processing" class="btn btn-primary">
                        <i class="ri-save-line"></i>
                        <span>Submit</span>
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>