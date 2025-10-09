@extends('layouts.app')

@section('content')

    <x-heading level="h1" size="3xl" class="mb-6 flex gap-6 items-center">
        <x-icon-radicle class="w-24 h-24" />
        <b>Welcome to Radicle</b>
    </x-heading>

    <p class="my-6">
        <x-button href="https://github.com/roots/radicle/tree/main/docs">Radicle Docs</x-button>
    </p>
    <p class="my-6">This route is used for demonstration purposes. It is registered from <code>routes/web.php</code> and
        the template is located at <code>resources/views/welcome.blade.php</code>.</p>

    <x-heading level="h2" size="2xl" class="my-6">Components</x-heading>
    <p class="my-6">Components live in the <code>resources/views/components</code> directory.</p>

    <x-heading level="h3" size="xl" class="my-4" id="typography">Typography</x-heading>
    <p class="my-4">Typography components for consistent text styling across the site.</p>

    <div class="my-6 bg-gray-100 p-6">
        <x-heading level="h4" size="lg" class="mb-4">Headings</x-heading>

        <pre class="mb-6">
            <code class="language-blade">
                <x-heading level="h1">Page Title</x-heading>
                <x-heading level="h2">Section Title</x-heading>
                <x-heading level="h3">Subsection</x-heading>
            </code>
        </pre>

        <div class="space-y-2">
            <x-heading level="h1">Heading 1 (4xl)</x-heading>
            <x-heading level="h2">Heading 2 (3xl)</x-heading>
            <x-heading level="h3">Heading 3 (2xl)</x-heading>
            <x-heading level="h4">Heading 4 (xl)</x-heading>
            <x-heading level="h5">Heading 5 (lg)</x-heading>
            <x-heading level="h6">Heading 6 (base)</x-heading>
        </div>

        <x-heading level="h4" size="lg" class="mb-4 mt-8">Links</x-heading>

        <pre class="mb-6"><code class="language-blade">
                <x-link href="/page">Default link</x-link>
<x-link href="/page" variant="unstyled">Unstyled link</x-link>
<x-link href="https://example.com" external>External link</x-link></code></pre>

        <div class="space-y-2">
            <p>
                <x-link href="#" variant="default">Default link</x-link>
            </p>
            <p>
                <x-link href="#" variant="unstyled">Unstyled link</x-link>
            </p>
            <p>
                <x-link href="#" external>External link</x-link>
            </p>
        </div>

        <x-heading level="h4" size="lg" class="mb-4 mt-8">Lists</x-heading>

        <pre class="mb-6"><code class="language-blade"><x-list type="ul" spacing="normal">
    <x-list-item>First item</x-list-item>
    <x-list-item>Second item</x-list-item>
</x-list>

<x-list type="ol" spacing="tight">
    <x-list-item>Step one</x-list-item>
    <x-list-item>Step two</x-list-item>
</x-list></code></pre>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="font-medium mb-2">Unordered List:</p>
                <x-list type="ul" spacing="normal">
                    <x-list-item>First item</x-list-item>
                    <x-list-item>Second item</x-list-item>
                    <x-list-item>Third item</x-list-item>
                </x-list>
            </div>
            <div>
                <p class="font-medium mb-2">Ordered List:</p>
                <x-list type="ol" spacing="normal">
                    <x-list-item>First item</x-list-item>
                    <x-list-item>Second item</x-list-item>
                    <x-list-item>Third item</x-list-item>
                </x-list>
            </div>
        </div>
    </div>

    <x-heading level="h3" size="xl" class="my-4" id="buttons">Buttons</x-heading>
    <p class="my-4">The <code>core/button</code> block is rendered with the <code>x-button</code> Blade component.</p>

    <x-table
            :columns="['Attribute', 'Default', 'Options']"
            :rows="[
            ['<code>variant</code>', '<code>primary</code>', '<code>primary</code>, <code>outline</code>'],
            ['<code>size</code>', '<code>base</code>', '<code>xs</code>, <code>sm</code>, <code>base</code>, <code>lg</code>'],
            ['<code>element</code>', '<code>a</code>', '<code>a</code>, <code>button</code>'],
        ]"
    />

    <div class="my-6 bg-gray-100 p-6">
        <pre class="mb-6"><code class="language-blade"><x-button href="#">Button</x-button></code></pre>
        <x-button href="#">Button</x-button>

        <pre class="my-6"><code class="language-blade"><x-button
                        variant="outline"
                        href="#">Outline Button</x-button></code></pre>
        <x-button variant="outline" href="#">Outline Button</x-button>

        <pre class="my-6"><code class="language-blade"><x-button
                        variant="inverse"
                        href="#">Inverse Button</x-button></code></pre>
        <div class="bg-black p-4 inline-block">
            <x-button variant="inverse" href="#">Inverse Button</x-button>
        </div>
    </div>

    <x-heading level="h3" size="xl" class="my-6" id="modals">Modals</x-heading>
    <p class="my-4">The <code>radicle/modal</code> block is rendered with the <code>x-modal</code> Blade component.</p>

    <div class="my-6 bg-gray-100 p-6 relative">
        <pre class="mb-6"><code class="language-blade"><x-modal title="Modal Title">
    <x-slot name="button">Open modal</x-slot>
    Example modal
</x-modal></code></pre>

        <x-modal title="Modal Title">
            <x-slot name="button">Open modal</x-slot>
            Example modal
        </x-modal>
    </div>

    @push('scripts')
        <script defer src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
        <script defer src="https://unpkg.com/highlightjs-blade/dist/blade.min.js"></script>
        <script>
          document.addEventListener('DOMContentLoaded', (event) => {
            document.querySelectorAll('pre code').forEach((el) => {
              hljs.highlightElement(el)
            })
          })
        </script>
    @endpush
@endsection
