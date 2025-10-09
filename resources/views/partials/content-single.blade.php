<article @php(post_class('h-entry'))>
    <header>
        <x-heading level="h1" size="3xl" class="p-name mb-6">
            {!! $title !!}
        </x-heading>

        @include('partials.entry-meta')
    </header>

    <div class="e-content space-y-4 mb-8">
        @php(the_content())
    </div>

    <footer>
        <nav class="page-nav flex justify-between" aria-label="Page">
            {!! get_previous_post_link('%link', '&laquo; Previous Post') !!} {!! get_next_post_link('%link', 'Next Post &raquo;') !!}
        </nav>
    </footer>

    @php(comments_template())
</article>
