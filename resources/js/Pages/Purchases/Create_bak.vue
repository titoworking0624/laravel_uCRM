<script setup>
import { getToday } from "@/common";
import { useForm } from "@inertiajs/vue3";
import { computed, onMounted, ref } from "vue";

const props = defineProps({
    customers: Array,
    items: Array,
});

const itemList = ref([]);
// 0~9までの配列
const quantity = Array.from({ length: 10 }, (_, i) => i);

const form = useForm({
    date: null,
    customer_id: null,
    status: true,
    items: [],
});

// ページ読み込み後即座に実行
onMounted(() => {
    form.date = getToday();
    props.items.forEach((item) => {
        itemList.value.push({
            id: item.id,
            name: item.name,
            price: item.price,
            quantity: 0,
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

const storePurchase = () => {
    // if (form.customer_id === null) {
    //     form.items = null;
    //     return;
    // }
    itemList.value.forEach((item) => {
        if (item.quantity > 0)
            form.items.push({ id: item.id, quantity: item.quantity });
    });
    form.post(route("purchases.store"));
};
</script>
<template>
    <form @submit.prevent="storePurchase">
        日付<br />
        <input type="date" name="date" v-model="form.date" /><br />
        会員名<br />
        <select name="customer" v-model="form.customer_id">
            <br />
            <br />
            <option
                v-for="customer in customers"
                :value="customer.id"
                :key="customer.id"
            >
                {{ customer.id }} : {{ customer.name }}
            </option>
        </select>
        商品・サービス<br />
        <table>
            <br />
            <thead>
                <th>ID</th>
                <th>商品名</th>
                <th>価格</th>
                <th>数量</th>
                <th>合計価格</th>
            </thead>
            <tbody>
                <tr v-for="item in itemList">
                    <td>{{ item.id }}</td>
                    <td>{{ item.name }}</td>
                    <td>{{ item.price }}</td>
                    <td>
                        <select name="quantity" v-model="item.quantity">
                            <option v-for="q in quantity" :value="q">
                                {{ q }}
                            </option>
                        </select>
                    </td>
                    <td>{{ item.price * item.quantity }}</td>
                </tr>
            </tbody>
        </table>
        合計{{ totalPrice }}円<br />
        <button type="submit">登録する</button>
    </form>
</template>
