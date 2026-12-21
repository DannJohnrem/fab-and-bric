<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Package,
    PackageCheck,
    Search,
    Tags,
    TriangleAlert,
    X,
} from '@lucide/vue';
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { index as productIndex } from '@/routes/admin/products';

type Product = {
    id: number;
    name: string;
    sku: string;
    description: string | null;
    category: string;
    price: string;
    stock: number;
    is_active: boolean;
    relevance: number | null;
};

type PaginatedProducts = {
    data: Product[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

const props = defineProps<{
    products: PaginatedProducts;
    filters: { q: string };
    stats: {
        total: number;
        active: number;
        lowStock: number;
        categories: number;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Products',
                href: productIndex(),
            },
        ],
    },
});

const search = ref(props.filters.q);

const hasQuery = computed(() => props.filters.q !== '');

const resultLabel = computed(() => {
    if (!hasQuery.value) {
        return `${props.products.total} products`;
    }

    const count = props.products.total;

    return `${count} ${count === 1 ? 'result' : 'results'} for “${props.filters.q}”`;
});

const priceFormatter = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});

const formatPrice = (price: string): string =>
    priceFormatter.format(Number(price));

const visit = (term: string) => {
    router.get(
        productIndex.url({ query: { q: term || undefined } }),
        {},
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ['products', 'filters'],
        },
    );
};

let debounceTimer: ReturnType<typeof setTimeout> | undefined;

const scheduleVisit = (term: string) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => visit(term), 300);
};

watch(search, (value) => scheduleVisit(value.trim()));

onBeforeUnmount(() => clearTimeout(debounceTimer));

const submit = () => {
    clearTimeout(debounceTimer);
    visit(search.value.trim());
};

const clearSearch = () => {
    search.value = '';
    submit();
};
</script>

<template>
    <Head title="Products" />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Products</h1>
                <p class="text-sm text-muted-foreground">
                    Search the catalog by product name, SKU, category or
                    description.
                </p>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <Card class="gap-2 py-4">
                <CardHeader class="px-4">
                    <CardDescription class="flex items-center gap-2">
                        <Package class="size-4 text-brand-coral" />
                        Total products
                    </CardDescription>
                    <CardTitle class="text-2xl tabular-nums">
                        {{ stats.total }}
                    </CardTitle>
                </CardHeader>
            </Card>

            <Card class="gap-2 py-4">
                <CardHeader class="px-4">
                    <CardDescription class="flex items-center gap-2">
                        <PackageCheck class="size-4 text-brand-teal" />
                        Active
                    </CardDescription>
                    <CardTitle class="text-2xl tabular-nums">
                        {{ stats.active }}
                    </CardTitle>
                </CardHeader>
            </Card>

            <Card class="gap-2 py-4">
                <CardHeader class="px-4">
                    <CardDescription class="flex items-center gap-2">
                        <TriangleAlert class="size-4 text-chart-3" />
                        Low stock
                    </CardDescription>
                    <CardTitle class="text-2xl tabular-nums">
                        {{ stats.lowStock }}
                    </CardTitle>
                </CardHeader>
            </Card>

            <Card class="gap-2 py-4">
                <CardHeader class="px-4">
                    <CardDescription class="flex items-center gap-2">
                        <Tags class="size-4 text-chart-4" />
                        Categories
                    </CardDescription>
                    <CardTitle class="text-2xl tabular-nums">
                        {{ stats.categories }}
                    </CardTitle>
                </CardHeader>
            </Card>
        </div>

        <Card class="gap-0 overflow-hidden py-0">
            <CardHeader class="gap-3 border-b py-4">
                <form class="relative" role="search" @submit.prevent="submit">
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <Input
                        v-model="search"
                        type="search"
                        name="q"
                        autocomplete="off"
                        aria-label="Search products"
                        placeholder="Search products, SKUs, categories…"
                        class="h-10 pr-10 pl-9"
                    />
                    <Button
                        v-if="search !== ''"
                        type="button"
                        variant="ghost"
                        size="icon-sm"
                        class="absolute top-1/2 right-1 -translate-y-1/2"
                        aria-label="Clear search"
                        @click="clearSearch"
                    >
                        <X />
                    </Button>
                </form>
                <p class="text-xs text-muted-foreground" aria-live="polite">
                    {{ resultLabel }}
                </p>
            </CardHeader>

            <CardContent class="p-0">
                <div
                    v-if="products.data.length === 0"
                    class="flex flex-col items-center justify-center gap-2 px-6 py-16 text-center"
                >
                    <Search class="size-8 text-muted-foreground" />
                    <p class="font-medium">
                        {{
                            hasQuery
                                ? `No products match “${filters.q}”`
                                : 'No products yet'
                        }}
                    </p>
                    <p class="max-w-sm text-sm text-muted-foreground">
                        {{
                            hasQuery
                                ? 'Try a different product name, SKU, category or a keyword from the description.'
                                : 'Seed the starter catalog to see products here.'
                        }}
                    </p>
                    <Button
                        v-if="hasQuery"
                        variant="outline"
                        size="sm"
                        class="mt-2"
                        @click="clearSearch"
                    >
                        Clear search
                    </Button>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] text-sm">
                        <thead>
                            <tr class="border-b text-left text-xs text-muted-foreground">
                                <th class="px-4 py-3 font-medium">Product</th>
                                <th class="px-4 py-3 font-medium">Category</th>
                                <th class="px-4 py-3 text-right font-medium">
                                    Price
                                </th>
                                <th class="px-4 py-3 font-medium">Stock</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="product in products.data"
                                :key="product.id"
                                class="border-b last:border-0 hover:bg-muted/50"
                            >
                                <td class="px-4 py-3">
                                    <div class="font-medium">
                                        {{ product.name }}
                                    </div>
                                    <div
                                        class="text-xs text-muted-foreground"
                                    >
                                        {{ product.sku }}
                                        <template v-if="product.description">
                                            · {{ product.description }}
                                        </template>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <Badge variant="outline">
                                        {{ product.category }}
                                    </Badge>
                                </td>
                                <td
                                    class="px-4 py-3 text-right font-medium tabular-nums"
                                >
                                    {{ formatPrice(product.price) }}
                                </td>
                                <td class="px-4 py-3">
                                    <Badge
                                        v-if="product.stock === 0"
                                        variant="destructive"
                                    >
                                        Out of stock
                                    </Badge>
                                    <Badge
                                        v-else-if="product.stock <= 5"
                                        variant="outline"
                                        class="border-chart-3/50 text-chart-3"
                                    >
                                        Low · {{ product.stock }}
                                    </Badge>
                                    <span
                                        v-else
                                        class="text-muted-foreground tabular-nums"
                                    >
                                        {{ product.stock }} in stock
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <Badge
                                        v-if="product.is_active"
                                        class="bg-brand-teal/15 text-brand-teal-dark dark:text-brand-teal"
                                    >
                                        Active
                                    </Badge>
                                    <Badge v-else variant="secondary">
                                        Draft
                                    </Badge>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </CardContent>

            <div
                v-if="products.data.length > 0"
                class="flex flex-wrap items-center justify-between gap-3 border-t px-4 py-3 text-sm"
            >
                <p class="text-muted-foreground tabular-nums">
                    Showing {{ products.from }}–{{ products.to }} of
                    {{ products.total }}
                </p>
                <div class="flex items-center gap-2">
                    <Button
                        v-if="products.prev_page_url"
                        variant="outline"
                        size="sm"
                        as-child
                    >
                        <Link :href="products.prev_page_url" preserve-scroll>
                            <ArrowLeft />
                            Previous
                        </Link>
                    </Button>
                    <Button v-else variant="outline" size="sm" disabled>
                        <ArrowLeft />
                        Previous
                    </Button>

                    <span class="px-1 text-muted-foreground tabular-nums">
                        Page {{ products.current_page }} of
                        {{ products.last_page }}
                    </span>

                    <Button
                        v-if="products.next_page_url"
                        variant="outline"
                        size="sm"
                        as-child
                    >
                        <Link :href="products.next_page_url" preserve-scroll>
                            Next
                            <ArrowRight />
                        </Link>
                    </Button>
                    <Button v-else variant="outline" size="sm" disabled>
                        Next
                        <ArrowRight />
                    </Button>
                </div>
            </div>
        </Card>
    </div>
</template>
