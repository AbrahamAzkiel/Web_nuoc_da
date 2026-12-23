<script setup>
import {Head, usePage} from '@inertiajs/vue3'
import MainLayout from "@/Layouts/MainLayout.vue";
import Link from "@/Components/Link.vue";

defineProps({
    title: String,
});

const page = usePage();
</script>

<template>
    <Head :title="title"/>
    <MainLayout>
        <section class="ice-hero">
            <div class="ice-hero__content">
                <p class="ice-hero__eyebrow">{{ __('Ice delivery') }}</p>
                <h1>{{ __('Pure ice') }}</h1>
                <p class="ice-hero__description">{{ __('Hero description') }}</p>
                <a href="#products" class="ice-hero__button">{{ __('Shop ice') }}</a>
            </div>
            <div class="ice-hero__art" aria-hidden="true">
                <span class="ice-cube ice-cube--large"></span>
                <span class="ice-cube ice-cube--small"></span>
                <span class="ice-sparkle">✦</span>
            </div>
        </section>

        <section id="products" class="max-w-7xl mx-auto px-4 py-12">
            <h2 class="section-title">{{ __('Fresh ice every day') }}</h2>
            <div class="ice-categories">
                <Link
                    v-for="category in page.props.catalogRootCats"
                    :key="category.id"
                    :href="route('catalog', category.slug)"
                    class="ice-category"
                >
                    <span class="ice-category__icon" aria-hidden="true">❄</span>
                    <span>{{ category.name }}</span>
                    <span class="ice-category__arrow" aria-hidden="true">→</span>
                </Link>
            </div>
        </section>

        <section id="delivery" class="benefits max-w-7xl mx-auto px-4 pb-14">
            <article class="benefit">
                <span class="benefit__icon" aria-hidden="true">⏱</span>
                <h2>{{ __('Fast delivery') }}</h2>
                <p>{{ __('Fast delivery description') }}</p>
            </article>
            <article class="benefit">
                <span class="benefit__icon" aria-hidden="true">✧</span>
                <h2>{{ __('Food safe') }}</h2>
                <p>{{ __('Food safe description') }}</p>
            </article>
            <article id="about" class="benefit">
                <span class="benefit__icon" aria-hidden="true">❄</span>
                <h2>{{ __('For everyone') }}</h2>
                <p>{{ __('For everyone description') }}</p>
            </article>
        </section>
    </MainLayout>
</template>

<style scoped>
.ice-hero {
    position: relative;
    display: flex;
    min-height: 430px;
    align-items: center;
    overflow: hidden;
    padding: 3rem max(1.5rem, calc((100% - 80rem) / 2));
    background: linear-gradient(115deg, #082f49 0%, #0c6382 58%, #b8eff4 100%);
    color: #fff;
}

.ice-hero__content {
    position: relative;
    z-index: 1;
    max-width: 620px;
}

.ice-hero__eyebrow {
    margin-bottom: 0.75rem;
    color: #9ce8f1;
    font-size: 0.9rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.ice-hero h1 {
    margin: 0;
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    font-weight: 800;
    line-height: 1;
}

.ice-hero__description {
    max-width: 550px;
    margin: 1.25rem 0 1.75rem;
    color: #e2f7fa;
    font-size: 1.1rem;
    line-height: 1.7;
}

.ice-hero__button {
    display: inline-flex;
    align-items: center;
    border-radius: 0.5rem;
    background: #e8fbff;
    padding: 0.8rem 1.4rem;
    color: #07506b;
    font-weight: 700;
    transition: background 150ms ease;
}

.ice-hero__button:hover {
    background: #fff;
}

.ice-hero__art {
    position: absolute;
    right: max(2rem, calc((100% - 78rem) / 2));
    width: 300px;
    height: 300px;
}

.ice-cube {
    position: absolute;
    display: block;
    border: 1px solid rgba(255, 255, 255, 0.8);
    border-radius: 1.75rem;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.88), rgba(160, 235, 248, 0.35));
    box-shadow: inset 12px 12px 24px rgba(255, 255, 255, 0.35), 0 24px 55px rgba(0, 32, 54, 0.2);
    transform: rotate(28deg);
}

.ice-cube--large {
    top: 50px;
    left: 40px;
    width: 185px;
    height: 185px;
}

.ice-cube--small {
    top: 145px;
    left: 0;
    width: 95px;
    height: 95px;
    transform: rotate(-18deg);
}

.ice-sparkle {
    position: absolute;
    top: 18px;
    right: 12px;
    color: #e7fcff;
    font-size: 3rem;
}

.section-title {
    margin-bottom: 1.5rem;
    color: #103c55;
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 800;
}

.ice-categories {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 1rem;
}

.ice-category {
    display: flex;
    min-height: 118px;
    align-items: center;
    gap: 0.9rem;
    border: 1px solid #d9edf1;
    border-radius: 0.75rem;
    background: #fff;
    padding: 1.25rem;
    color: #103c55;
    font-size: 1.05rem;
    font-weight: 700;
    box-shadow: 0 8px 25px rgba(18, 83, 106, 0.06);
    transition: transform 150ms ease, box-shadow 150ms ease;
}

.ice-category:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(18, 83, 106, 0.12);
}

.ice-category__icon {
    display: grid;
    width: 46px;
    height: 46px;
    flex: 0 0 46px;
    place-items: center;
    border-radius: 50%;
    background: #e7f8fb;
    color: #1683a3;
    font-size: 1.5rem;
}

.ice-category__arrow {
    margin-left: auto;
    color: #1683a3;
    font-size: 1.3rem;
}

.benefits {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1rem;
}

.benefit {
    border-radius: 0.75rem;
    background: #edf8fa;
    padding: 1.5rem;
}

.benefit__icon {
    color: #1683a3;
    font-size: 1.7rem;
}

.benefit h2 {
    margin: 0.75rem 0 0.35rem;
    color: #103c55;
    font-size: 1.1rem;
    font-weight: 700;
}

.benefit p {
    margin: 0;
    color: #526d78;
    line-height: 1.6;
}

@media (max-width: 700px) {
    .ice-hero {
        min-height: 410px;
    }

    .ice-hero__art {
        right: -120px;
        opacity: 0.45;
    }
}
</style>
