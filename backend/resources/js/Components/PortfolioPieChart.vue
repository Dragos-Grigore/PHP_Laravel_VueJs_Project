<script setup>
import { Pie } from "vue-chartjs";

import { Chart as ChartJS, ArcElement, Tooltip, Legend } from "chart.js";

ChartJS.register(ArcElement, Tooltip, Legend);

const props = defineProps({
    portfolio: Object,
});

const data = {
    labels: props.portfolio?.items.map((i) => i.symbol) ?? [],

    datasets: [
        {
            data: props.portfolio?.items.map((i) => i.current_value) ?? [],

            backgroundColor: [
                "#3B82F6", // blue
                "#10B981", // green
                "#F59E0B", // amber
                "#EF4444", // red
                "#8B5CF6", // violet
                "#06B6D4", // cyan
                "#EC4899", // pink
                "#84CC16", // lime
            ],

            borderColor: "#ffffff",
            borderWidth: 2,
        },
    ],
};

const options = {
    responsive: true,
    maintainAspectRatio: false,

    plugins: {
        legend: {
            position: "bottom",
            labels: {
                padding: 20,
                font: {
                    size: 14,
                },
            },
        },

        tooltip: {
            callbacks: {
                label(context) {
                    return context.label + ": $" + context.raw.toLocaleString();
                },
            },
        },
    },
};
</script>

<template>
    <div class="h-96">
        <Pie :data="data" :options="options" />
    </div>
</template>
