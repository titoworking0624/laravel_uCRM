<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import InputError from "@/Components/InputError.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { computed, onMounted, ref } from "vue";
import dayjs from "dayjs";

const props = defineProps({
    errors: Object,
    items: Array,
    order: Array,
});

const order = props.order[0];

const itemList = ref([]);
// 0~9までの配列
const quantity = Array.from({ length: 10 }, (_, i) => i);

const form = useForm({
    id: order.id,
    date: dayjs(order.created_at).format("YYYY-MM-DD"),
    customer_id: order.customer_id,
    status: order.status,
    items: [],
});

// ページ読み込み後即座に実行
onMounted(() => {
    props.items.forEach((item) => {
        itemList.value.push({
            id: item.id,
            name: item.name,
            price: item.price,
            quantity: item.quantity,
        });
    });
});

const totalPrice = computed(() => {
    let total = 0;
    itemList.value.forEach((item) => {
        total += item.price * item.quantity;
    });
    return total;
});

const updatePurchase = (id) => {
    itemList.value.forEach((item) => {
        if (item.quantity > 0)
            form.items.push({ id: item.id, quantity: item.quantity });
    });
    form.put(route("purchases.update", { purchase: id }));
};
</script>

<template>
    <Head title="購買履歴 編集画面" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                購買履歴 編集画面
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <section class="text-gray-600 body-font relative">
                            <form @submit.prevent="updatePurchase(form.id)">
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
                                                    <input
                                                        disabled
                                                        type="date"
                                                        id="date"
                                                        name="date"
                                                        :value="form.date"
                                                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                                                    />
                                                </div>
                                            </div>
                                            <div class="p-2 w-full">
                                                <div class="relative">
                                                    <label
                                                        for="customer"
                                                        class="leading-7 text-sm text-gray-600"
                                                        >会員名</label
                                                    >
                                                    <input
                                                        disabled
                                                        type="text"
                                                        id="customer"
                                                        name="customer"
                                                        :value="
                                                            order.customer_name
                                                        "
                                                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                                                    />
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
                                                                class="px-4 py-3 title-font tracking-wider font-medium text-gray-900 text-sm bg-gray-100 rounded-tl rounded-bl"
                                                            >
                                                                Id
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
                                                            v-for="item in itemList"
                                                            :key="item.id"
                                                        >
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                {{ item.id }}
                                                            </td>
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                {{ item.name }}
                                                            </td>
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                {{ item.price }}
                                                            </td>
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                <select
                                                                    name="quantity"
                                                                    v-model="
                                                                        item.quantity
                                                                    "
                                                                >
                                                                    <option
                                                                        v-for="q in quantity"
                                                                        :value="
                                                                            q
                                                                        "
                                                                    >
                                                                        {{ q }}
                                                                    </option>
                                                                </select>
                                                            </td>
                                                            <td
                                                                class="px-4 py-3 border-b-2 border-gray-200"
                                                            >
                                                                {{
                                                                    item.price *
                                                                    item.quantity
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="p-2 w-full">
                                                <div>
                                                    <label
                                                        class="leading-7 text-sm text-gray-600"
                                                        >合計金額</label
                                                    >
                                                    <div
                                                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out"
                                                    >
                                                        {{ totalPrice }} 円
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="p-2 w-full">
                                                <div class="relative">
                                                    <label
                                                        for="status"
                                                        class="leading-7 text-sm text-gray-600"
                                                        >ステータス</label
                                                    >
                                                    <input
                                                        disabled
                                                        type="radio"
                                                        id="status"
                                                        v-model="form.status"
                                                        name="status"
                                                        value="1"
                                                    />未キャンセル
                                                    <input
                                                        disabled
                                                        type="radio"
                                                        id="status"
                                                        v-model="form.status"
                                                        name="status"
                                                        value="0"
                                                    />キャンセルする
                                                </div>
                                            </div>
                                            <div class="p-2 w-full">
                                                <button
                                                    class="flex mx-auto text-white bg-indigo-500 border-0 py-2 px-8 focus:outline-none hover:bg-indigo-600 rounded text-lg"
                                                >
                                                    更新する
                                                </button>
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
