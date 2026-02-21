<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Auth::user()->categories()->withCount('contacts')->get();

        return inertia('categories/CategoriesIndex', ['categories' => $categories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia("categories/CategoriesCreate");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        Auth::user()->categories()->create($request->validated());
        return redirect()->route('categories.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        Gate::authorize('manageCategories', $category);
        return inertia('categories/CategoriesEdit', ['category' => $category]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category)
    {
        Gate::authorize('manageCategories', $category);
        $category->update($request->validated());
        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        Gate::authorize('manageCategories', $category);
        $category->delete();
        return  redirect()->route('categories.index');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Redirect;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $contacts = Auth::user()->contacts()
            ->with('category')
            ->search($request->search)
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->latest()
            ->paginate(6);
        $categories = Auth::user()->categories()->get();

        return inertia('contacts/ContactsIndex', [
            'contacts' => $contacts,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Auth::user()->categories()->get();
        return inertia('contacts/ContactsCreate', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactRequest $request)
    {
        Auth::user()->contacts()->create($request->validated());
        return redirect()->route('contacts.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        Gate::authorize('manageContacts', $contact);
        $categories = Auth::user()->categories()->get();
        return inertia('contacts/ContactsEdit', ['contact' => $contact, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContactRequest $request, Contact $contact)
    {
        Gate::authorize('manageContacts', $contact);
        $contact->update($request->validated());
        return redirect()->route('contacts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact): RedirectResponse
    {
        Gate::authorize('manageContacts', $contact);
        $contact->delete();
        return redirect()->route('contacts.index');
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'min:3']
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Create a new policy instance.
     */
    public function manageCategories(User $user, Category $category)
    {
        return $user->id === $category->user_id;
    }
}
<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

class ContactPolicy
{
    /**
     * Create a new policy instance.
     */
    public function manageContacts(User $user, Contact $contact)
    {
        return $user->id === $contact->user_id;
    }
}
<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';

import { debounce } from 'lodash';
import { Mail, SearchIcon } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

import {
    InputGroup,
    InputGroupAddon,
    InputGroupInput,
} from '@/components/ui/input-group';

import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import ContactCard from '../../components/ContactCard.vue';
import EmptyContent from '../../components/EmptyContent.vue';
import PageHeader from '../../components/PageHeader.vue';
import Pagination from '../../components/Pagination.vue';
import { create, index } from '../../routes/contacts';
import type { Category } from '../../types/category';
import type { Contact } from '../../types/contact';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Contacts',
        href: index().url,
    },
];

const page = usePage<{
    filters: {
        search?: string;
        category?: string;
    };
}>();

const props = defineProps<{
    contacts: {
        data: Contact[];
        links: {
            url: string | null;
            label: string;
            active: boolean;
        }[];
    };
    categories: Category[];
}>();

const search = ref<string>(page.props.filters.search ?? '');
const selectedCategory = ref<string>(page.props.filters.category ?? 'all');

const applyFilters = (overrides: Record<string, string | number> = {}) => {
    const params: Record<string, string | number> = {
        search: search.value,
    };

    if (selectedCategory.value && selectedCategory.value !== 'all') {
        params.category = selectedCategory.value;
    }

    router.get(
        '/contacts',
        {
            ...params,
            ...overrides,
        },
        {
            preserveState: true,
            replace: true,
            preserveScroll: true,
            only: ['contacts'],
        },
    );
};

const debounceFilters = debounce(() => applyFilters(), 500);

watch(search, () => debounceFilters(), { flush: 'post' });

watch(selectedCategory, () => applyFilters());

const hasContacts = computed(() => props.contacts.data.length > 0);
</script>

<template>
    <Head title="Contacts" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="relative min-h-screen flex-1 space-y-8 md:min-h-min">
                <PageHeader
                    title="Your Contacts"
                    subtitle="Manage your contacts and keep them organized."
                    :href="create().url"
                    button-title="Add Contact"
                    :show="true"
                />

                <section class="flex flex-col items-center gap-4 md:flex-row">
                    <!-- Search -->

                    <InputGroup class="max-w-xl">
                        <InputGroupInput
                            v-model="search"
                            placeholder="Search by name, email..."
                        />
                        <InputGroupAddon>
                            <SearchIcon />
                        </InputGroupAddon>
                    </InputGroup>

                    <!-- Filter by category -->

                    <Select v-model="selectedCategory">
                        <SelectTrigger>
                            <SelectValue placeholder="Select a category" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All </SelectItem>
                            <SelectItem
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.id.toString()"
                            >
                                {{ category.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </section>

                <!-- Empty state -->
                <EmptyContent
                    v-if="!hasContacts"
                    title="No contacts found"
                    subtitle="Start adding your contacts to see them here."
                    :href="create().url"
                    button-text="Add Contact"
                >
                    <template #icon>
                        <Mail class="h-8 w-8 text-primary" />
                    </template>
                </EmptyContent>

                <!-- Contacts grid -->
                <div
                    v-else
                    class="grid auto-rows-max gap-4 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <ContactCard :contacts="contacts" />
                </div>
                <!-- Pagination -->
                <div class="mt-4 flex justify-end">
                    <Pagination :links="contacts.links" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';

import { Building2, List, Mail, MapPin, Phone } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import FormInput from '../../components/FormInput.vue';
import InputError from '../../components/InputError.vue';
import PageHeader from '../../components/PageHeader.vue';
import Button from '../../components/ui/button/Button.vue';
import Card from '../../components/ui/card/Card.vue';
import CardContent from '../../components/ui/card/CardContent.vue';
import CardDescription from '../../components/ui/card/CardDescription.vue';
import CardHeader from '../../components/ui/card/CardHeader.vue';
import CardTitle from '../../components/ui/card/CardTitle.vue';
import { create, index, store } from '../../routes/contacts';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Contacts',
        href: index().url,
    },
    {
        title: 'Create Contact',
        href: create().url,
    },
];

interface Category {
    id: number;
    name: string;
}

interface Props {
    categories: Category[];
}
defineProps<Props>();
</script>

<template>
    <Head title="Create Contact" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div
                class="relative mx-auto min-h-screen w-full max-w-4xl flex-1 space-y-8 md:min-h-min"
            >
                <PageHeader title="Create Contact" :show="false" />
                <section class="flex flex-col items-center gap-4 md:flex-row">
                    <div class="w-full">
                        <Card class="border border-border/50 bg-card/50">
                            <CardHeader class="border-b border-border/40">
                                <CardTitle>Contact Information</CardTitle>
                                <CardDescription>
                                    Fill in the details to create a new contact
                                </CardDescription>
                            </CardHeader>

                            <CardContent class="pt-1">
                                <Form
                                    v-slot="{ errors }"
                                    :action="store().url"
                                    method="post"
                                    class="space-y-6"
                                >
                                    <!-- Name Row -->
                                    <div
                                        class="grid grid-cols-1 gap-4 md:grid-cols-2"
                                    >
                                        <!-- First Name -->
                                        <FormInput
                                            label="First Name *"
                                            name="first_name"
                                            id="first_name"
                                            placeholder="John"
                                            autocomplete="given-name"
                                            :message="errors.first_name"
                                        />

                                        <!-- Last Name -->
                                        <FormInput
                                            label="Last Name *"
                                            name="last_name"
                                            id="last_name"
                                            placeholder="Doe"
                                            autocomplete="family-name"
                                            :message="errors.last_name"
                                        />
                                    </div>

                                    <!-- Email -->
                                    <FormInput
                                        label="Email Address *"
                                        name="email"
                                        id="email"
                                        type="email"
                                        placeholder="john@example.com"
                                        autocomplete="email"
                                        :icon="Mail"
                                        :message="errors.email"
                                    />

                                    <!-- Phone -->
                                    <FormInput
                                        label="Phone Number"
                                        name="phone"
                                        id="phone"
                                        type="tel"
                                        placeholder="+1 (555) 123-4567"
                                        autocomplete="tel"
                                        :icon="Phone"
                                        :message="errors.phone"
                                    />

                                    <!-- Company -->
                                    <FormInput
                                        label="Company"
                                        name="company"
                                        id="company"
                                        type="text"
                                        placeholder="Acme Inc."
                                        autocomplete="organization"
                                        :icon="Building2"
                                        :message="errors.company"
                                    />

                                    <!-- Address -->
                                    <FormInput
                                        label="Address"
                                        name="address"
                                        id="address"
                                        type="text"
                                        placeholder="123 Main St, City, Country"
                                        autocomplete="street-address"
                                        :icon="MapPin"
                                        :message="errors.address"
                                    />

                                    <!-- Category -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-medium text-foreground"
                                        >
                                            <List class="h-4 w-4" />
                                            Category
                                        </label>
                                        <select
                                            name="category_id"
                                            class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm text-foreground ring-offset-background placeholder:text-muted-foreground focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:outline-none"
                                        >
                                            <option value="">
                                                Select a category
                                            </option>
                                            <option
                                                v-for="category in categories"
                                                :key="category.id"
                                                :value="category.id"
                                            >
                                                {{ category.name }}
                                            </option>
                                        </select>
                                        <InputError
                                            :message="errors.category_id"
                                        />
                                    </div>

                                    <!-- Actions -->
                                    <div
                                        class="flex items-center gap-3 border-t border-border/40 pt-6"
                                    >
                                        <Button type="submit" class="gap-2">
                                            Create Contact
                                        </Button>
                                        <Link :href="index().url" as="button">
                                            <Button variant="outline">
                                                Cancel
                                            </Button>
                                        </Link>
                                    </div>
                                </Form>
                            </CardContent>
                        </Card>
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';

import { Building2, List, Mail, MapPin, Phone } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import FormInput from '../../components/FormInput.vue';
import InputError from '../../components/InputError.vue';
import PageHeader from '../../components/PageHeader.vue';
import Button from '../../components/ui/button/Button.vue';
import Card from '../../components/ui/card/Card.vue';
import CardContent from '../../components/ui/card/CardContent.vue';
import CardDescription from '../../components/ui/card/CardDescription.vue';
import CardHeader from '../../components/ui/card/CardHeader.vue';
import CardTitle from '../../components/ui/card/CardTitle.vue';
import { index, update } from '../../routes/contacts';
import type { Contact } from '../../types/contact';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Contacts',
        href: index().url,
    },
    {
        title: 'Edit Contact',
        href: '#',
    },
];

interface Category {
    id: number;
    name: string;
}

interface Props {
    categories: Category[];
    contact: Contact;
}
defineProps<Props>();
</script>

<template>
    <Head title="Edit Contact" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div
                class="relative mx-auto min-h-screen w-full max-w-4xl flex-1 space-y-8 md:min-h-min"
            >
                <PageHeader title="Edit Contact" :show="false" />
                <section class="flex flex-col items-center gap-4 md:flex-row">
                    <div class="w-full">
                        <Card class="border border-border/50 bg-card/50">
                            <CardHeader class="border-b border-border/40">
                                <CardTitle>Contact Information</CardTitle>
                                <CardDescription>
                                    Fill in the details to edit the contact
                                </CardDescription>
                            </CardHeader>

                            <CardContent class="pt-1">
                                <Form
                                    v-slot="{ errors }"
                                    :action="
                                        update({ contact: contact.id }).url
                                    "
                                    method="put"
                                    class="space-y-6"
                                >
                                    <!-- Name Row -->
                                    <div
                                        class="grid grid-cols-1 gap-4 md:grid-cols-2"
                                    >
                                        <!-- First Name -->
                                        <FormInput
                                            label="First Name *"
                                            name="first_name"
                                            id="first_name"
                                            placeholder="John"
                                            autocomplete="given-name"
                                            :message="errors.first_name"
                                            :defaultValue="contact.first_name"
                                        />

                                        <!-- Last Name -->
                                        <FormInput
                                            label="Last Name *"
                                            name="last_name"
                                            id="last_name"
                                            placeholder="Doe"
                                            autocomplete="family-name"
                                            :message="errors.last_name"
                                            :defaultValue="contact.last_name"
                                        />
                                    </div>

                                    <!-- Email -->
                                    <FormInput
                                        label="Email Address *"
                                        name="email"
                                        id="email"
                                        type="email"
                                        placeholder="john@example.com"
                                        autocomplete="email"
                                        :icon="Mail"
                                        :message="errors.email"
                                        :defaultValue="contact.email"
                                    />

                                    <!-- Phone -->
                                    <FormInput
                                        label="Phone Number"
                                        name="phone"
                                        id="phone"
                                        type="tel"
                                        placeholder="+1 (555) 123-4567"
                                        autocomplete="tel"
                                        :icon="Phone"
                                        :message="errors.phone"
                                        :defaultValue="contact.phone"
                                    />

                                    <!-- Company -->
                                    <FormInput
                                        label="Company"
                                        name="company"
                                        id="company"
                                        type="text"
                                        placeholder="Acme Inc."
                                        autocomplete="organization"
                                        :icon="Building2"
                                        :message="errors.company"
                                        :defaultValue="contact.company"
                                    />

                                    <!-- Address -->
                                    <FormInput
                                        label="Address"
                                        name="address"
                                        id="address"
                                        type="text"
                                        placeholder="123 Main St, City, Country"
                                        autocomplete="street-address"
                                        :icon="MapPin"
                                        :message="errors.address"
                                        :defaultValue="contact.address"
                                    />

                                    <!-- Category -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-medium text-foreground"
                                        >
                                            <List class="h-4 w-4" />
                                            Category
                                        </label>
                                        <select
                                            name="category_id"
                                            class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm text-foreground ring-offset-background placeholder:text-muted-foreground focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:outline-none"
                                        >
                                            <option value="">
                                                Select a category
                                            </option>
                                            <option
                                                v-for="category in categories"
                                                :key="category.id"
                                                :value="category.id"
                                                :selected="
                                                    category.id ===
                                                    contact.category_id
                                                "
                                            >
                                                {{ category.name }}
                                            </option>
                                        </select>
                                        <InputError
                                            :message="errors.category_id"
                                        />
                                    </div>

                                    <!-- Actions -->
                                    <div
                                        class="flex items-center gap-3 border-t border-border/40 pt-6"
                                    >
                                        <Button type="submit" class="gap-2">
                                            Update Contact
                                        </Button>
                                        <Link :href="index().url" as="button">
                                            <Button variant="outline">
                                                Cancel
                                            </Button>
                                        </Link>
                                    </div>
                                </Form>
                            </CardContent>
                        </Card>
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

import { Edit, Mail, Trash2 } from 'lucide-vue-next';
import { computed } from 'vue';

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import DeleteAlertDialog from '../../components/DeleteAlertDialog.vue';
import EmptyContent from '../../components/EmptyContent.vue';
import PageHeader from '../../components/PageHeader.vue';
import Button from '../../components/ui/button/Button.vue';
import Card from '../../components/ui/card/Card.vue';
import CardContent from '../../components/ui/card/CardContent.vue';
import CardHeader from '../../components/ui/card/CardHeader.vue';
import CardTitle from '../../components/ui/card/CardTitle.vue';
import { create, edit } from '../../routes/categories';
import type { Category } from '../../types/category';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Categories',
        href: '#',
    },
];

const props = defineProps<{
    categories: Category[];
    // contacts_count: number;
}>();

const hasCategories = computed(() => props.categories.length);

const deleteCategory = (id: number) => {
    router.delete(`/categories/${id}`);
};
</script>

<template>
    <Head title="Categories" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="relative min-h-screen flex-1 space-y-8 md:min-h-min">
                <PageHeader
                    title="Your Categories"
                    subtitle="Your categories helps you to manage your contacts and keep them organized."
                    :href="create().url"
                    button-title="Add Category"
                    :show="true"
                />

                <!-- Empty state -->
                <EmptyContent
                    v-if="!hasCategories"
                    title="No category found"
                    subtitle="Start adding your categories to see them here."
                    :href="create().url"
                    button-text="Add Contact"
                >
                    <template #icon>
                        <Mail class="h-8 w-8 text-primary" />
                    </template>
                </EmptyContent>

                <!-- Categories grid -->
                <div
                    v-else
                    class="grid auto-rows-max gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                >
                    <Link
                        v-for="category in categories"
                        :key="category.id"
                        :href="`/contacts?category=${category.id}`"
                    >
                        <Card>
                            <CardHeader>
                                <div class="flex items-center justify-between">
                                    <CardTitle>{{ category.name }}</CardTitle>
                                    <div
                                        class="flex items-center gap-1"
                                        @click.prevent
                                    >
                                        <Link
                                            :href="
                                                edit({ category: category.id })
                                                    .url
                                            "
                                        >
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                class="h-8 w-8 p-0"
                                            >
                                                <Edit class="h-4 w-4" />
                                            </Button>
                                        </Link>
                                        <DeleteAlertDialog
                                            @delete="
                                                deleteCategory(category.id)
                                            "
                                        >
                                            <template #trigger>
                                                <Trash2
                                                    class="w-4 text-destructive"
                                                />
                                            </template>
                                        </DeleteAlertDialog>
                                    </div>
                                </div>
                            </CardHeader>
                            <CardContent class="text-muted-foreground">
                                You have
                                <span class="font-bold text-primary">
                                    {{ category.contacts_count }}
                                </span>
                                contacts in this category
                            </CardContent>
                        </Card>
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';

import FormInput from '../../components/FormInput.vue';

import PageHeader from '../../components/PageHeader.vue';
import Button from '../../components/ui/button/Button.vue';
import Card from '../../components/ui/card/Card.vue';
import CardContent from '../../components/ui/card/CardContent.vue';
import CardDescription from '../../components/ui/card/CardDescription.vue';
import CardHeader from '../../components/ui/card/CardHeader.vue';
import CardTitle from '../../components/ui/card/CardTitle.vue';
import { index, store } from '../../routes/categories';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Categories',
        href: index().url,
    },
    {
        title: 'Create Category',
        href: '#',
    },
];

interface Category {
    id: number;
    name: string;
}

interface Props {
    categories: Category[];
}
defineProps<Props>();
</script>

<template>
    <Head title="Create Category" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div
                class="relative mx-auto min-h-screen w-full max-w-4xl flex-1 space-y-8 md:min-h-min"
            >
                <PageHeader title="Create Category" :show="false" />
                <section class="flex flex-col items-center gap-4 md:flex-row">
                    <div class="w-full">
                        <Card class="border border-border/50 bg-card/50">
                            <CardHeader class="border-b border-border/40">
                                <CardTitle>Category Information</CardTitle>
                                <CardDescription>
                                    Fill in the details to create a new category
                                </CardDescription>
                            </CardHeader>

                            <CardContent class="pt-1">
                                <Form
                                    v-slot="{ errors }"
                                    :action="store().url"
                                    method="post"
                                    class="space-y-6"
                                >
                                    <!-- Name Row -->

                                    <!-- First Name -->
                                    <FormInput
                                        label="Name *"
                                        name="name"
                                        id="name"
                                        placeholder="Something..."
                                        autocomplete="given-name"
                                        :message="errors.name"
                                    />

                                    <!-- Actions -->
                                    <div
                                        class="flex items-center gap-3 border-t border-border/40 pt-6"
                                    >
                                        <Button type="submit" class="gap-2">
                                            Create Category
                                        </Button>
                                        <Link :href="index().url" as="button">
                                            <Button variant="outline">
                                                Cancel
                                            </Button>
                                        </Link>
                                    </div>
                                </Form>
                            </CardContent>
                        </Card>
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';

import FormInput from '../../components/FormInput.vue';

import PageHeader from '../../components/PageHeader.vue';
import Button from '../../components/ui/button/Button.vue';
import Card from '../../components/ui/card/Card.vue';
import CardContent from '../../components/ui/card/CardContent.vue';
import CardDescription from '../../components/ui/card/CardDescription.vue';
import CardHeader from '../../components/ui/card/CardHeader.vue';
import CardTitle from '../../components/ui/card/CardTitle.vue';
import { index, update } from '../../routes/categories';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Categories',
        href: index().url,
    },
    {
        title: 'Edit Category',
        href: '#',
    },
];

interface Category {
    id: number;
    name: string;
}

interface Props {
    category: Category;
}
defineProps<Props>();
</script>

<template>
    <Head title="Edit Category" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div
                class="relative mx-auto min-h-screen w-full max-w-4xl flex-1 space-y-8 md:min-h-min"
            >
                <PageHeader title="Edit Category" :show="false" />
                <section class="flex flex-col items-center gap-4 md:flex-row">
                    <div class="w-full">
                        <Card class="border border-border/50 bg-card/50">
                            <CardHeader class="border-b border-border/40">
                                <CardTitle>Category Information</CardTitle>
                                <CardDescription>
                                    Fill in the details to edit this category
                                </CardDescription>
                            </CardHeader>

                            <CardContent class="pt-1">
                                <Form
                                    v-slot="{ errors }"
                                    :action="
                                        update({ category: category.id }).url
                                    "
                                    method="put"
                                    class="space-y-6"
                                >
                                    <!-- Name Row -->

                                    <!-- First Name -->
                                    <FormInput
                                        label="Name *"
                                        name="name"
                                        id="name"
                                        placeholder="Something..."
                                        autocomplete="given-name"
                                        :message="errors.name"
                                        :defaultValue="category.name"
                                    />

                                    <!-- Actions -->
                                    <div
                                        class="flex items-center gap-3 border-t border-border/40 pt-6"
                                    >
                                        <Button type="submit" class="gap-2">
                                            Update Category
                                        </Button>
                                        <Link :href="index().url" as="button">
                                            <Button variant="outline">
                                                Cancel
                                            </Button>
                                        </Link>
                                    </div>
                                </Form>
                            </CardContent>
                        </Card>
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::resource('categories', \App\Http\Controllers\CategoryController::class)->except('show');
    Route::resource('contacts', \App\Http\Controllers\ContactController::class)->except('show');
});



require __DIR__ . '/settings.php';
