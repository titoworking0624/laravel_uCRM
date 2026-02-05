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
    rfmPrms: {
        // recency（最新購入日）
        r: { score5: 14, score4: 28, score3: 60, score2: 90 },
        // frequency（類型購入回数）
        f: { score5: 7, score4: 5, score3: 3, score2: 2 },
        // monetary（累計購入金額）
        m: { score5: 300000, score4: 200000, score3: 100000, score2: 30000 },
    },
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
                    rfmPrms: form.rfmPrms,
                },
            })
            .then((res) => {
                // console.log(res.data.data);
                data.data = res.data.data;
                if (res.data.labels) data.labels = res.data.labels;
                if (res.data.eachCount) data.eachCount = res.data.eachCount;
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
                            <input
                                type="radio"
                                v-model="form.type"
                                value="rfm"
                            /><span class="mr-2">RFM分析</span>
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
                            <div v-if="form.type === 'rfm'" class="my-8">
                                <table class="mx-auto">
                                    <thead>
                                        <tr>
                                            <th>ランク</th>
                                            <th>R(〇日位置内)</th>
                                            <th>F(〇回以上)</th>
                                            <th>M(〇円以上)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>5</td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['r'][
                                                            'score5'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['f'][
                                                            'score5'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['m'][
                                                            'score5'
                                                        ]
                                                    "
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['r'][
                                                            'score4'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['f'][
                                                            'score4'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['m'][
                                                            'score4'
                                                        ]
                                                    "
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['r'][
                                                            'score3'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['f'][
                                                            'score3'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['m'][
                                                            'score3'
                                                        ]
                                                    "
                                                />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['r'][
                                                            'score2'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['f'][
                                                            'score2'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['m'][
                                                            'score2'
                                                        ]
                                                    "
                                                />
                                            </td>
                                        </tr>
                                        <!-- <tr>
                                            <td>1</td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['r'][
                                                            'score1'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['f'][
                                                            'score1'
                                                        ]
                                                    "
                                                />
                                            </td>
                                            <td>
                                                <input
                                                    type="number"
                                                    v-model="
                                                        form.rfmPrms['m'][
                                                            'score1'
                                                        ]
                                                    "
                                                />
                                            </td>
                                        </tr> -->
                                    </tbody>
                                </table>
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
                    <div v-show="data.data" class="p-6">
                        <div v-if="data.type != 'rfm'">
                            <Chart :data="data" />
                        </div>
                    </div>
                </div>
            </div>
            <!-- ここにresulttable -->
            <ResultTable :data="data" />
        </div>
    </AuthenticatedLayout>
</template>
