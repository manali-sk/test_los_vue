<template>
    <div class="min-h-screen">
        <nav class="border-b border-gray-200 bg-white">
            <div class="mx-auto flex max-w-4xl items-center gap-6 px-6 py-4">
                <span class="font-semibold">test_los_vue</span>
                <RouterLink to="/" class="text-sm text-gray-600 hover:text-gray-900" active-class="!text-gray-900 font-medium">Home</RouterLink>
                <RouterLink to="/about" class="text-sm text-gray-600 hover:text-gray-900" active-class="!text-gray-900 font-medium">About</RouterLink>
            </div>
        </nav>
        <main class="mx-auto max-w-4xl px-6 py-10">
            <RouterView />
        </main>
    </div>
</template>
