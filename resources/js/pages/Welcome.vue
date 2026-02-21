<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Users,
    MessageSquare,
    Zap,
    Shield,
    Clock,
    TrendingUp,
    ChevronDown,
    ArrowRight,
} from 'lucide-vue-next';
import { ref } from 'vue';

import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible';
import { dashboard, login, register } from '@/routes';

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);

const openFaqs = ref<Record<number, boolean>>({});

const features = [
    {
        icon: Users,
        title: 'Contact Management',
        description:
            'Organize and manage all your contacts in one centralized location with advanced filtering.',
    },
    {
        icon: MessageSquare,
        title: 'Communication Hub',
        description:
            'Keep track of all interactions and conversations with your contacts effortlessly.',
    },
    {
        icon: Zap,
        title: 'Lightning Fast',
        description:
            'Experience blazing-fast performance with real-time updates and instant search.',
    },
    {
        icon: Shield,
        title: 'Secure & Private',
        description:
            'Your data is encrypted and stored securely with enterprise-grade protection.',
    },
    {
        icon: Clock,
        title: 'Time Tracking',
        description:
            'Monitor interaction history and follow-up timelines automatically.',
    },
    {
        icon: TrendingUp,
        title: 'Analytics Dashboard',
        description:
            'Get insights into your contact network with visual analytics and reports.',
    },
];

const faqs = [
    {
        id: 1,
        question: 'How do I get started with Contact Manager?',
        answer: 'Simply sign up for an account, create your first contact group, and start managing your contacts. Our easy-to-use interface will guide you through every step.',
    },
    {
        id: 2,
        question: 'Is my data safe and secure?',
        answer: 'Absolutely. We use industry-standard encryption and security protocols to protect your data. Your information is never shared with third parties.',
    },
    {
        id: 3,
        question: 'Can I import my existing contacts?',
        answer: 'Yes! We support importing from CSV files, vCard formats, and other popular contact management systems. Visit our import page to get started.',
    },
    {
        id: 4,
        question: 'What if I need help or have questions?',
        answer: 'Our support team is available 24/7 via email and chat. We also have comprehensive documentation and video tutorials on our help center.',
    },
];

function toggleFaq(id: number) {
    openFaqs.value[id] = !openFaqs.value[id];
}
</script>

<style scoped>
@keyframes float-slow-1 {
    0%,
    100% {
        transform: translate(0, 0);
    }
    25% {
        transform: translate(60px, -80px);
    }
    50% {
        transform: translate(40px, 40px);
    }
    75% {
        transform: translate(-50px, 60px);
    }
}

@keyframes float-slow-2 {
    0%,
    100% {
        transform: translate(0, 0);
    }
    25% {
        transform: translate(-70px, 50px);
    }
    50% {
        transform: translate(-40px, -60px);
    }
    75% {
        transform: translate(60px, -40px);
    }
}

@keyframes float-slow-3 {
    0%,
    100% {
        transform: translate(0, 0);
    }
    25% {
        transform: translate(50px, 60px);
    }
    50% {
        transform: translate(-60px, 50px);
    }
    75% {
        transform: translate(-40px, -70px);
    }
}

.float-1 {
    animation: float-slow-1 20s ease-in-out infinite;
}

.float-2 {
    animation: float-slow-2 22s ease-in-out infinite;
}

.float-3 {
    animation: float-slow-3 24s ease-in-out infinite;
}
</style>

<template>
    <Head title="Welcome to Contact Manager" />
    <!-- Hero Background Gradient -->
    <div class="min-h-screen bg-background">
        <!-- Animated background elements -->
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <!-- Gradient blur orbs -->
            <div
                class="float-1 absolute -top-40 -left-40 h-80 w-80 rounded-full bg-primary/40 opacity-40 mix-blend-multiply blur-3xl filter"
            />
            <div
                class="float-2 absolute -right-40 -bottom-40 h-80 w-80 rounded-full bg-accent/40 opacity-40 mix-blend-multiply blur-3xl filter"
            />
            <div
                class="float-3 absolute top-1/2 left-1/3 h-96 w-96 rounded-full bg-primary/30 opacity-30 mix-blend-multiply blur-3xl filter"
            />
        </div>

        <!-- Navigation -->
        <nav
            class="sticky top-0 z-19 border-b border-border/40 bg-background/80 backdrop-blur-md"
        >
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-2">
                        <!-- Logo -->
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-lg bg-linear-to-br from-primary to-primary/60"
                        >
                            <Users class="h-6 w-6 text-primary-foreground" />
                        </div>
                        <span class="text-lg font-bold text-foreground"
                            >Contact Manager</span
                        >
                    </div>

                    <!-- Auth Links -->
                    <div class="flex items-center gap-3">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="dashboard()"
                            as="button"
                            class="inline-flex h-10 items-center justify-center rounded-md px-4 py-2 text-sm font-medium ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                        >
                            Dashboard
                        </Link>
                        <template v-else>
                            <Link
                                :href="login()"
                                as="button"
                                class="inline-flex h-10 items-center justify-center rounded-md px-4 py-2 text-sm font-medium ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                            >
                                Log In
                            </Link>
                            <Link
                                v-if="canRegister"
                                :href="register()"
                                as="button"
                                class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                            >
                                Sign Up
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative z-10 px-4 pt-20 pb-32 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-5xl text-center">
                <!-- Badge -->
                <div
                    class="mb-6 inline-flex items-center gap-2 rounded-full border border-border/50 bg-card/50 px-4 py-1.5 text-sm backdrop-blur-sm"
                >
                    <span class="relative flex h-2 w-2">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary opacity-75"
                        />
                        <span
                            class="relative inline-flex h-2 w-2 rounded-full bg-primary"
                        />
                    </span>
                    <span class="text-muted-foreground"
                        >Now available for your team</span
                    >
                </div>

                <!-- Headline -->
                <h1
                    class="mb-6 text-5xl font-bold tracking-tighter text-foreground md:text-6xl lg:text-7xl"
                >
                    Manage Your
                    <span
                        class="bg-linear-to-r from-primary to-primary/60 bg-clip-text text-transparent"
                    >
                        Contacts Effortlessly</span
                    >
                </h1>

                <!-- Subheadline -->
                <p
                    class="mx-auto mb-8 max-w-2xl text-lg leading-relaxed text-muted-foreground md:text-xl"
                >
                    A modern contact management platform built with power and
                    simplicity. Organize, collaborate, and track all your
                    relationships in one beautiful place.
                </p>

                <!-- CTA Buttons -->
                <div
                    class="mb-16 flex flex-col justify-center gap-4 sm:flex-row"
                >
                    <Link
                        v-if="!$page.props.auth.user && canRegister"
                        :href="register()"
                        as="button"
                        class="group inline-flex h-12 items-center justify-center rounded-md bg-primary px-8 py-2 text-base font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                    >
                        Get Started Free
                        <ArrowRight
                            class="ml-2 h-4 w-4 transition-transform group-hover:translate-x-1"
                        />
                    </Link>
                    <Link
                        v-if="!$page.props.auth.user"
                        :href="login()"
                        as="button"
                        class="inline-flex h-12 items-center justify-center rounded-md border border-border bg-background px-8 py-2 text-base font-medium ring-offset-background transition-colors hover:bg-accent focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                    >
                        Sign In
                    </Link>
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                        as="button"
                        class="inline-flex h-12 items-center justify-center rounded-md bg-primary px-8 py-2 text-base font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                    >
                        Go to Dashboard
                    </Link>
                </div>

                <!-- Hero Image Placeholder -->
                <div
                    class="relative mx-auto max-w-4xl overflow-hidden rounded-xl border border-border/50 bg-card p-1 shadow-xl backdrop-blur"
                >
                    <div
                        class="relative flex min-h-96 items-center justify-center rounded-lg bg-linear-to-b from-primary/10 to-background p-12 md:p-20"
                    >
                        <div class="text-center">
                            <Users
                                class="mx-auto mb-4 h-24 w-24 text-primary/50"
                            />
                            <p class="text-lg text-muted-foreground">
                                Beautiful dashboard experience awaits
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section
            class="relative z-10 bg-linear-to-b from-transparent via-background/50 to-background px-4 py-20 sm:px-6 lg:px-8"
        >
            <div class="mx-auto max-w-6xl">
                <div class="mb-16 text-center">
                    <h2
                        class="mb-4 text-4xl font-bold text-foreground md:text-5xl"
                    >
                        Powerful Features
                    </h2>
                    <p class="mx-auto max-w-2xl text-xl text-muted-foreground">
                        Everything you need to manage contacts and build lasting
                        relationships
                    </p>
                </div>

                <div
                    class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3"
                >
                    <Card
                        v-for="(feature, index) in features"
                        :key="index"
                        class="border border-border/50 bg-card/50 backdrop-blur transition-all duration-300 hover:border-border hover:shadow-lg"
                    >
                        <CardHeader>
                            <div
                                class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10"
                            >
                                <component
                                    :is="feature.icon"
                                    class="h-6 w-6 text-primary"
                                />
                            </div>
                            <CardTitle class="text-xl">{{
                                feature.title
                            }}</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <p class="text-muted-foreground">
                                {{ feature.description }}
                            </p>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="relative z-10 px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl">
                <div class="mb-12 text-center">
                    <h2
                        class="mb-4 text-4xl font-bold text-foreground md:text-5xl"
                    >
                        Frequently Asked Questions
                    </h2>
                    <p class="text-lg text-muted-foreground">
                        Got questions? We've got answers.
                    </p>
                </div>

                <div class="space-y-3">
                    <Collapsible
                        v-for="faq in faqs"
                        :key="faq.id"
                        :open="openFaqs[faq.id]"
                        @update:open="toggleFaq(faq.id)"
                    >
                        <Card
                            class="overflow-hidden border border-border/50 bg-card/50 backdrop-blur"
                        >
                            <CollapsibleTrigger as-child>
                                <button
                                    class="flex w-full items-center justify-between px-6 py-4 text-left transition-colors hover:bg-accent/50"
                                >
                                    <span class="font-medium text-foreground">{{
                                        faq.question
                                    }}</span>
                                    <ChevronDown
                                        :class="`h-5 w-5 text-muted-foreground transition-transform duration-300 ${
                                            openFaqs[faq.id]
                                                ? 'rotate-180 transform'
                                                : ''
                                        }`"
                                    />
                                </button>
                            </CollapsibleTrigger>
                            <CollapsibleContent>
                                <div
                                    class="border-t border-border/50 px-6 pt-0 pb-4"
                                >
                                    <p class="text-muted-foreground">
                                        {{ faq.answer }}
                                    </p>
                                </div>
                            </CollapsibleContent>
                        </Card>
                    </Collapsible>
                </div>

                <!-- CTA for more help -->
                <div
                    class="mt-12 rounded-lg border border-border/50 bg-card/50 p-8 text-center backdrop-blur"
                >
                    <p class="mb-4 text-muted-foreground">
                        Still have questions?
                    </p>
                    <p class="font-medium text-foreground">
                        Our support team is here to help 24/7 via email and live
                        chat.
                    </p>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer
            class="relative z-10 mt-20 border-t border-border/40 bg-background/80 backdrop-blur"
        >
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="mb-8 grid grid-cols-1 gap-8 md:grid-cols-4">
                    <!-- Brand -->
                    <div>
                        <div class="mb-4 flex items-center gap-2">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-lg bg-linear-to-br from-primary to-primary/60"
                            >
                                <Users
                                    class="h-6 w-6 text-primary-foreground"
                                />
                            </div>
                            <span class="text-lg font-bold text-foreground"
                                >Contact Manager</span
                            >
                        </div>
                        <p class="text-sm text-muted-foreground">
                            Modern contact management for teams.
                        </p>
                    </div>

                    <!-- Product -->
                    <div>
                        <h3 class="mb-4 font-semibold text-foreground">
                            Product
                        </h3>
                        <ul class="space-y-2 text-sm text-muted-foreground">
                            <li>
                                <a
                                    href="#"
                                    class="transition-colors hover:text-foreground"
                                    >Features</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="transition-colors hover:text-foreground"
                                    >Pricing</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="transition-colors hover:text-foreground"
                                    >Security</a
                                >
                            </li>
                        </ul>
                    </div>

                    <!-- Company -->
                    <div>
                        <h3 class="mb-4 font-semibold text-foreground">
                            Company
                        </h3>
                        <ul class="space-y-2 text-sm text-muted-foreground">
                            <li>
                                <a
                                    href="#"
                                    class="transition-colors hover:text-foreground"
                                    >About</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="transition-colors hover:text-foreground"
                                    >Blog</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="transition-colors hover:text-foreground"
                                    >Careers</a
                                >
                            </li>
                        </ul>
                    </div>

                    <!-- Legal -->
                    <div>
                        <h3 class="mb-4 font-semibold text-foreground">
                            Legal
                        </h3>
                        <ul class="space-y-2 text-sm text-muted-foreground">
                            <li>
                                <a
                                    href="#"
                                    class="transition-colors hover:text-foreground"
                                    >Privacy</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="transition-colors hover:text-foreground"
                                    >Terms</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#"
                                    class="transition-colors hover:text-foreground"
                                    >Contact</a
                                >
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom -->
                <div
                    class="flex flex-col items-center justify-between border-t border-border/40 pt-8 md:flex-row"
                >
                    <p class="text-sm text-muted-foreground">
                        © 2026 Contact Manager. All rights reserved.
                    </p>
                    <div class="mt-4 flex gap-4 md:mt-0">
                        <a
                            href="#"
                            class="text-sm text-muted-foreground transition-colors hover:text-foreground"
                            >Twitter</a
                        >
                        <a
                            href="#"
                            class="text-sm text-muted-foreground transition-colors hover:text-foreground"
                            >GitHub</a
                        >
                        <a
                            href="#"
                            class="text-sm text-muted-foreground transition-colors hover:text-foreground"
                            >LinkedIn</a
                        >
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
