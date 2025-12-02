<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { Head } from '@inertiajs/vue3';

const form = ref({
    email: '',
    password: '',
});

const errors = ref<Record<string, string>>({});
const processing = ref(false);

const submit = () => {
    processing.value = true;
    errors.value = {};

    router.post('/', form.value, {
        preserveScroll: true,
        onError: (err) => {
            errors.value = err;
            processing.value = false;
        },
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>

<template>
    <Head title="Employee Sign In" />

    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-50 to-slate-100 px-4 py-12 dark:from-slate-900 dark:to-slate-800">
        <div class="w-full max-w-md">
            <!-- Card Container -->
            <div class="rounded-2xl bg-white p-8 shadow-2xl dark:bg-slate-800">
                <!-- Logo/Title -->
                <div class="mb-8 text-center">
                    <div class="mb-2 flex items-center justify-center">
                        <svg class="h-12 w-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-bold text-slate-900 dark:text-white">
                        Employee Portal
                    </h1>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                        Sign in to your employee account
                    </p>
                </div>

                <!-- Form -->
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Email Field -->
                    <div class="space-y-2">
                        <Label for="email" class="text-slate-700 dark:text-slate-300">
                            Email Address
                        </Label>
                        <Input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="employee@company.com"
                            class="h-11"
                        />
                        <InputError :message="errors.email" />
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <Label for="password" class="text-slate-700 dark:text-slate-300">
                            Password
                        </Label>
                        <Input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="h-11"
                        />
                        <InputError :message="errors.password" />
                    </div>

                    <!-- Submit Button -->
                    <Button
                        type="submit"
                        class="h-11 w-full bg-blue-600 text-base font-semibold hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600"
                        :disabled="processing"
                    >
                        <Spinner v-if="processing" class="mr-2" />
                        {{ processing ? 'Signing in...' : 'Sign In' }}
                    </Button>
                </form>

                <!-- Footer -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-slate-600 dark:text-slate-400">
                        Test
                    </p>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="mt-6 text-center">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Employee Portal test v1.0
                </p>
            </div>
        </div>
    </div>
</template>
