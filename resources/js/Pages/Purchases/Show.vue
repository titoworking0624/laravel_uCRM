<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router } from "@inertiajs/vue3";
import dayjs from "dayjs";
import { onMounted } from "vue";

const props = defineProps({
    items: Array,
    order: Array,
});

const order = props.order[0];

onMounted(() => {
    console.log(props.items);
    console.log(props.order);
});
</script>

<template>
    <Head title="購買履歴 詳細画面" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                購買履歴 詳細画面
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <section class="text-gray-600 body-font relative">
                            <form>
                                <div class="container px-5 py-8 mx-auto">
                                    <div class="lg:w-1/2 md:w-2/3 mx-auto">
                                        <div class="flex flex-wrap -m-2">
                                            <div class="p-2 w-full">
                                                <div class="relative">
                                                    <label
                                                        for="date"
                                                        class="leading-7 text-sm text-gray-600"
                                                        >日付</label
                                                    >
                                                    <div
                                                        id="date"
                                                        name="date"
                                                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                                                    >
                                                        {{
                                                            dayjs(
                                                                order.created_at,
                                                            ).format(
                                                                "YYYY/MM/DD",
                                                            )
                                                        }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 w-full">
                                                <div class="relative">
                                                    <label
                                                        for="customer"
                                                        class="leading-7 text-sm text-gray-600"
                                                        >顧客名</label
                                                    >
                                                    <div
                                                        id="customer"
                                                        name="customer"
                                                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                                                    >
                                                        {{
                                                            order.customer_name
                                                        }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="w-full mx-auto mt-8 overflow-auto"
                                            >
                                                <table
                                                    class="table-auto w-full text-left whitespace-no-wrap"
                                                >
                                                    <thead>
                                                        <tr>
                                                            <th
                                                                class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100"
                                                            >
                                                                id
                                                            </th>
                                                            <th
                                                                class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100"
                                                            >
                                                                商品名
                                                            </th>
                                                            <th
                                                                class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100"
                                                            >
                                                                価格
                                                            </th>
                                                            <th
                                                                class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100"
                                                            >
                                                                数量
                                                            </th>
                                                            <th
                                                                class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100"
                                                            >
                                                                合計価格
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr
                                                            v-for="item in items"
                                                            :key="item.id"
                                                        >
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                {{
                                                                    item.item_id
                                                                }}
                                                            </td>
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                {{
                                                                    item.item_name
                                                                }}
                                                            </td>
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                {{
                                                                    item.item_price
                                                                }}
                                                            </td>
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                {{
                                                                    item.quantity
                                                                }}
                                                            </td>
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                {{
                                                                    item.subtotal
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="p-2 w-full">
                                                <div class="relative">
                                                    <label
                                                        for="price"
                                                        class="leading-7 text-sm text-gray-600"
                                                        >合計金額</label
                                                    >
                                                    <div
                                                        id="price"
                                                        name="price"
                                                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                                                    >
                                                        {{ order.total }} 円
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 w-full">
                                                <div>
                                                    <label
                                                        class="leading-7 text-sm text-gray-600"
                                                        >ステータス</label
                                                    >
                                                    <div
                                                        v-if="
                                                            order.status == true
                                                        "
                                                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                                                    >
                                                        未キャンセル
                                                    </div>
                                                    <div
                                                        v-if="
                                                            order.status ==
                                                            false
                                                        "
                                                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                                                    >
                                                        キャンセル済
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 w-full">
                                                <div>
                                                    <label
                                                        class="leading-7 text-sm text-gray-600"
                                                        >キャンセル日</label
                                                    >
                                                    <div
                                                        v-if="
                                                            order.status ==
                                                            false
                                                        "
                                                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                                                    >
                                                        {{
                                                            dayjs(
                                                                order.updated_at,
                                                            ).format(
                                                                "YYYY/MM/DD",
                                                            )
                                                        }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div v-if="order.status == true" class="p-2 w-full">
                                            <Link
                                                as="button"
                                                :href="
                                                    route('purchases.edit', {
                                                        purchase: order.id,
                                                    })
                                                "
                                                class="flex mx-auto text-white bg-indigo-500 border-0 py-2 px-8 focus:outline-none hover:bg-indigo-600 rounded text-lg"
                                                >編集する</Link
                                            >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
