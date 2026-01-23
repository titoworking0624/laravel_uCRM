<script setup>
import { Link } from '@inertiajs/vue3';

</script>

<template>
Intertiaテストです。<br>
<a href="">aタグ経由です</a><br>
<Link href="">Link経由です</Link>
<Link :href="route('inertia.index')">名前付きルートの確認です</Link>
</template>
