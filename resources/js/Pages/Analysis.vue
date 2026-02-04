<script setup>
import { getToday } from "@/common";
import Chart from "@/Components/Chart.vue";
import ResultTable from "@/Components/ResultTable.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { onMounted, reactive } from "vue";

const form = useForm({
    startDate: null,
    endDate: null,
    type: "perDay",
});

onMounted(() => {
    form.startDate = getToday();
    form.endDate = getToday(1);
});

const data = reactive({});

const getData = async () => {
    try {
        await axios
            .get("/api/analysis", {
                params: {
                    startDate: form.startDate,
                    endDate: form.endDate,
                    type: form.type,
                },
            })
            .then((res) => {
                console.log(res.data.data);
                data.data = res.data.data;
                data.labels = res.data.labels;
                data.totals = res.data.totals;
                data.type = res.data.type;
            });
    } catch (e) {
        console.log(e.message);
    }
};
</script>

<template>
    <Head title="データ分析" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                データ分析
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form @submit.prevent="getData">
                        <div class="p-6 text-gray-900">
                            <div>分析方法</div>
                            <input
                                type="radio"
                                v-model="form.type"
                                value="perDay"
                                checked
                            /><span class="mr-2">日別</span>
                            <input
                                type="radio"
                                v-model="form.type"
                                value="perMonth"
                            /><span class="mr-2">月別</span>
                            <input
                                type="radio"
                                v-model="form.type"
                                value="perYear"
                            /><span class="mr-2">年別</span>
                            <input
                                type="radio"
                                v-model="form.type"
                                value="decile"
                            /><span class="mr-2">デシル分析</span>
                            <div>
                                From:
                                <input
                                    type="date"
                                    name="startDate"
                                    v-model="form.startDate"
                                />
                                To:
                                <input
                                    type="date"
                                    name="startDate"
                                    v-model="form.endDate"
                                />
                            </div>
                        </div>
                        <div class="p-6 text-gray-900">
                            <button
                                class="flex mx-auto text-white bg-indigo-500 border-0 py-2 px-8 focus:outline-none hover:bg-indigo-600 rounded text-lg"
                            >
                                分析する
                            </button>
                        </div>
                    </form>
                    <div v-if="data.data" class="p-6">
                        <Chart :data="data" />
                    </div>
                </div>
            </div>
            <!-- ここにresulttable -->
             <ResultTable :data="data" />
        </div>
    </AuthenticatedLayout>
</template>
