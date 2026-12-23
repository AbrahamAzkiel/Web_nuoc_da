<script setup>
import {computed} from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import {Head, Link, useForm} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(() => props.status === 'verification-link-sent');
</script>

<template>
    <MainLayout>
        <Head title="Xác minh email" />

        <div class="flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                <div class="mb-4 text-sm text-gray-600">
                    Cảm ơn bạn đã đăng ký! Vui lòng xác minh địa chỉ email bằng liên kết chúng tôi vừa gửi. Nếu chưa nhận được email, bạn có thể yêu cầu gửi lại.
                </div>

                <div class="mb-4 font-medium text-sm text-green-600" v-if="verificationLinkSent">
                    Liên kết xác minh mới đã được gửi đến email bạn đã đăng ký.
                </div>

                <form @submit.prevent="submit">
                    <div class="mt-4 flex items-center justify-between">
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            Gửi lại email xác minh
                        </PrimaryButton>

                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >Đăng xuất</Link
                        >
                    </div>
                </form>
            </div>
        </div>


    </MainLayout>
</template>
