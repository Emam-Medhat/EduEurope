# EduGate Component Library

Reusable Blade components for the EduGate design system. All components use Tailwind CSS v4 design tokens and Lucide icons via `data-lucide`.

## Buttons

```blade
<x-btn-primary href="/register" icon="rocket">Get Started</x-btn-primary>
<x-btn-secondary type="button" icon="filter">Filters</x-btn-secondary>
<x-btn-ghost icon="x">Close</x-btn-ghost>
```

Props: `type`, `href`, `size` (`sm|md|lg`), `loading`, `icon`

## Badge

```blade
<x-badge variant="success" icon="check">Fully funded</x-badge>
```

Variants: `primary`, `success`, `warning`, `danger`, `neutral`

## Card

```blade
<x-card interactive>
  Content
</x-card>
```

## Form Controls

```blade
<x-input label="Email" name="email" type="email" :error="$errors->first('email')" />
<x-select label="Country" name="country" placeholder="Select…">
  <option value="de">Germany</option>
</x-select>
```

## Modal

```blade
<x-modal name="confirm" title="Confirm action">
  Are you sure?
  <x-slot:footer>
    <x-btn-secondary @click="$dispatch('close-modal', 'confirm')">Cancel</x-btn-secondary>
    <x-btn-primary>Confirm</x-btn-primary>
  </x-slot:footer>
</x-modal>

<button @click="$dispatch('open-modal', 'confirm')">Open</button>
```

## Dropdown

```blade
<x-dropdown>
  <x-slot:trigger>
    <button class="btn-ghost">Menu</button>
  </x-slot:trigger>
  <a href="#" class="block rounded-xl px-4 py-2.5 text-sm hover:bg-secondary-50">Item</a>
</x-dropdown>
```

## Tooltip / Avatar / Alert / Skeleton

```blade
<x-tooltip text="Save scholarship">
  <button><i data-lucide="bookmark"></i></button>
</x-tooltip>

<x-avatar :src="$user->avatar_url" :name="$user->name" size="lg" />

<x-alert type="success" dismissible>Profile updated.</x-alert>

<x-skeleton variant="card" :count="3" class="grid gap-4 md:grid-cols-3" />
```

## Domain Cards

```blade
<x-scholarship-card :scholarship="$scholarship" />
<x-university-card :university="$university" />
<x-country-card :country="$country" />
```

## Breadcrumb

```blade
<x-breadcrumb :items="[
  ['label' => 'Home', 'url' => '/'],
  ['label' => 'Countries', 'url' => '/countries'],
  ['label' => 'Germany'],
]" />
```

## Toast (global)

Included in layout. From Alpine:

```js
$store.toast.show('Saved!', 'success')
```

## Compare Bar

Included in layout. Uses `$store.compare`.
