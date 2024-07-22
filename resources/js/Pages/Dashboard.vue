<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

</script>

<template>
       <Head title="Dashboard" />

<AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-8 grid gap-8">
                        <h2 class="font-bold text-2xl">Welcome to the FIA Hot Lunch Ordering Platform!</h2>
                    <p>
                        At FIA, we are committed to continuously improving our processes to better serve our school community. Our new platform for ordering and managing your child's hot lunches is part of this commitment. Here’s everything you need to know:
                    </p>

                    <div class="grid">
                        <iframe class="w-full h-96 rounded-md" src="https://www.youtube-nocookie.com/embed/hH61t6goenY?si=Of75ztl0buqx7sgk" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div>
                        <h3 class="font-bold text-primary-900 text-lg">Ordering Process:</h3>
                        <ul class="list-disc list-inside">
                            <li>
                                You will receive an email notification when the monthly menu is available.
                            </li>
                            <li>
                                Log in to the website to place or adjust your orders.
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="font-bold text-primary-900 text-lg">Billing Information:</h3>
                        <ul class="list-disc list-inside">
                            <li>
                                Charges for meals will be billed through your school account.
                            </li>
                            <li>
                                Billing is applied retrospectively.
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="font-bold text-primary-900 text-lg">Supplier and Quality Assurance:</h3>
                        <ul class="list-disc list-inside">
                            <li>
                                We have partnered with Claribel to provide high-quality hot lunches.
                            </li>
                            <li>
                                FIA adheres to the nutritional standards set by the United States Food and Drug Administration (FDA).
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="font-bold text-primary-900 text-lg">Meal Options:</h3>
                        <ul class="list-disc list-inside">
                            <li>
                                Elementary Regular: Perfectly portioned for younger students.
                            </li>
                            <li>
                                Elementary Hardy: Larger servings tailored for older elementary students.
                            </li>
                            <li>
                                Regular: Suitable portions for middle and high school students.
                            </li>
                            <li>
                                Hardy Meals: Generous servings for students with bigger appetites.
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="font-bold text-primary-900 text-lg">Ordering Guidelines:</h3>
                        <ul class="list-disc list-inside">
                            <li>
                                Orders or changes must be made at least 4 business days before the meal date.
                            </li>
                            <li>
                                No changes can be made within 4 business days of the meal date.
                            </li>
                            <li>
                                For absences (such as field trips or vacations), log in and select "no meal" to avoid charges.
                            </li>
                            <li>
                                If your child is sick, notify the business office before 8:30 am on the day to cancel the meal without charge.
                            </li>
                        </ul>
                    </div>

                    <p>
                        Thank you for using our Hot Lunch Ordering Platform. We aim to ensure your child enjoys nutritious meals tailored to their needs.
                    </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
