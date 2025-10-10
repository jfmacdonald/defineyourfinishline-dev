<?php
$company  = 'One Percent Profit Plan';
$menu     = [ 'The Plan', 'Weekly Updates', 'Health & Wealth', 'About' ];
$weekly   = Vite::asset( 'resources/images/weekly-profit-20251003.png' );
$articles = [
	[
		'title'   => '10/5 Weekend Update: Payday',
		'date'    => 'October 5, 2025',
		'image'   => Vite::asset( 'resources/images/volatility-4x5.jpg' ),
		'excerpt' => 'A key facet of this plan is taking withdrawals above my weekly goal.'
	],
	[
		'title'   => 'What It Was Like, What Happened, and What It Is Now',
		'date'    => 'October 1, 2025',
		'image'   => Vite::asset( 'resources/images/beforeandafter.jpg' ),
		'excerpt' => 'To not think about money – that is wealth.'
	],
	[
		'title'   => 'One Sheet to Rule Them All',
		'date'    => 'September 10, 2025',
		'image'   => Vite::asset( 'resources/images/gollum-4x5.jpg' ),
		'excerpt' => 'I spent time working on the “One Spreadsheet”, aka “The Spreadsheet to rule them all”.'
	]
]


?>

@extends('layouts.blank')

@section('content')

    <!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script> -->
    <div class="bg-white dark:bg-gray-900">
        <header class="absolute inset-x-0 top-0 z-50">
            <nav aria-label="Global" class="mx-auto flex max-w-7xl items-center justify-between p-6 lg:px-8">
                <div class="flex lg:flex-1">
                    <a href="#" class="-m-1.5 p-1.5"> <span class="sr-only">{{ $company }}</span>
                        <x-logo class="w-8 text-lime-700 dark:text-lime-300" />
                    </a>
                </div>
                <div class="flex lg:hidden">
                    <button
                            type="button"
                            command="show-modal"
                            commandfor="mobile-menu"
                            class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700 dark:text-gray-200">
                        <span class="sr-only">Open main menu</span>
                        <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                data-slot="icon"
                                aria-hidden="true"
                                class="size-6">
                            <path
                                    d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <div class="hidden lg:flex lg:gap-x-12">
                    @foreach( $menu as $item)
                        <a href="#" class="text-sm/6 font-semibold text-gray-900 dark:text-white">{{$item}}</a>
                    @endforeach
                </div>
                <div class="hidden lg:flex lg:flex-1 lg:justify-end">
                    <a href="#" class="text-sm/6 font-semibold text-gray-900 dark:text-white"> Contact
                        <span aria-hidden="true">&rarr;</span></a>
                </div>
            </nav>
            <el-dialog>
                <dialog id="mobile-menu" class="backdrop:bg-transparent lg:hidden">
                    <div tabindex="0" class="fixed inset-0 focus:outline-none">
                        <el-dialog-panel class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10 dark:bg-gray-900 dark:sm:ring-gray-100/10">
                            <div class="flex items-center justify-between">
                                <a href="#" class="-m-1.5 p-1.5"> <span class="sr-only">{{$company}}</span>
                                    <x-logo class="w-8 text-lime-700 dark:text-lime-300" />
                                </a>
                                <button
                                        type="button"
                                        command="close"
                                        commandfor="mobile-menu"
                                        class="-m-2.5 rounded-md p-2.5 text-gray-700 dark:text-gray-200">
                                    <span class="sr-only">Close menu</span>
                                    <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            data-slot="icon"
                                            aria-hidden="true"
                                            class="size-6">
                                        <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <div class="mt-6 flow-root">
                                <div class="-my-6 divide-y divide-gray-500/10 dark:divide-white/10">
                                    <div class="space-y-2 py-6">
                                        @foreach( $menu as $item)
                                            <a
                                                    href="#"
                                                    class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50 dark:text-white dark:hover:bg-white/5">
                                                {{$item}}
                                            </a>
                                        @endforeach
                                    </div>
                                    <div class="py-6">
                                        <a
                                                href="#"
                                                class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-gray-900 hover:bg-gray-50 dark:text-white dark:hover:bg-white/5">Contact</a>
                                    </div>
                                </div>
                            </div>
                        </el-dialog-panel>
                    </div>
                </dialog>
            </el-dialog>
        </header>

        {{-- hero --}}
        <div class="relative isolate overflow-hidden bg-linear-to-b from-lime-100/20 pt-14 dark:from-lime-950/10">
            <div
                    aria-hidden="true"
                    class="absolute inset-y-0 right-1/2 -z-10 -mr-96 w-[200%] origin-top-right skew-x-[-30deg] bg-white shadow-xl ring-1 shadow-lime-600/10 ring-lime-50 sm:-mr-80 lg:-mr-96 dark:bg-gray-800/30 dark:shadow-lime-400/10 dark:ring-white/5"></div>
            <div class="mx-auto max-w-7xl px-6 py-16 sm:py-20 lg:px-8">
                <div class="mx-auto max-w-2xl lg:mx-0 lg:grid lg:max-w-none lg:grid-cols-2 lg:gap-x-16 lg:gap-y-8 xl:grid-cols-1 xl:grid-rows-1 xl:gap-x-8">
                    <h1 class="max-w-2xl text-5xl font-accent font-semibold tracking-tight text-balance text-gray-900 sm:text-7xl lg:col-span-2 xl:col-auto dark:text-white">
                        The 1% Profit Plan
                    </h1>
                    <div class="mt-6 max-w-xl lg:mt-0 xl:col-end-1 xl:row-start-1">
                        <p class="text-lg font-medium text-pretty text-gray-500 sm:text-xl/8 dark:text-gray-400">Anim
                            aute id magna aliqua ad ad non deserunt sunt. Qui irure qui lorem cupidatat commodo. Elit
                            sunt amet fugiat veniam occaecat fugiat aliqua. Anim aute id magna aliqua ad ad non deserunt
                            sunt. Qui irure qui lorem cupidatat commodo.</p>
                        <div class="mt-10 flex items-center gap-x-6">
                            <a
                                    href="#"
                                    class="rounded-md bg-amber-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-amber-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-600 dark:bg-amber-500 dark:hover:bg-amber-400 dark:focus-visible:outline-amber-500">Get
                                started</a> <a href="#" class="text-sm/6 font-semibold text-gray-900 dark:text-white">Learn
                                more <span aria-hidden="true">→</span></a>
                        </div>
                    </div>
                    <img
                            src="{{ Vite::asset('resources/images/weekly-profit-20251003.png') }}"
                            alt=""
                            class="mt-10 aspect-16/9 w-full max-w-lg rounded-lg  object-cover outline-1 -outline-offset-1 outline-black/5 sm:mt-16 lg:mt-0 lg:max-w-none xl:row-span-2 xl:row-end-2 dark:outline-white/10" />
                </div>
            </div>
            <div class="absolute inset-x-0 bottom-0 -z-10 h-24 bg-linear-to-t from-white sm:h-32 dark:from-gray-900"></div>
        </div>

        {{-- Blog section --}}
        <div class="bg-white dark:bg-gray-900">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-4xl font-semibold tracking-tight text-balance text-gray-900 sm:text-5xl dark:text-white">
                        Executing the Plan</h2>
                    <p class="mt-2 text-lg/8 text-gray-600 dark:text-gray-300">
                        My journey to grow $60K to $200K in 500 days by targeting 1% profit each week.
                    </p>
                </div>
                {{-- Side by side --}}
                <div class="grid md:grid-cols-5 gap-6 mt-12 lg:mt-16">
                    <div class="md:col-span-3">
                        <div class="bg-white px-6 lg:px-8 dark:bg-gray-900">
                            <div class="mx-auto max-w-3xl text-base/7 text-gray-700 dark:text-gray-300">
                                <time
                                        datetime="2020-03-16"
                                        class="text-gray-600 dark:text-gray-400">October 8, 2025
                                </time>
                                <h3 class="mt-1 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-5xl dark:text-white">
                                    Physical Wealth</h3>


                                <figure class="mt-4">
                                    <img
                                            src="{{ Vite::asset('resources/images/archerplates-4x5.jpg') }}"
                                            alt=""
                                            class="aspect-square rounded-lg bg-gray-50 object-cover dark:bg-gray-800" />
                                    <figcaption class="mt-4 flex gap-x-2 text-sm/6 text-gray-500 dark:text-gray-400">
                                        <svg
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                                data-slot="icon"
                                                aria-hidden="true"
                                                class="mt-0.5 size-5 flex-none text-gray-300 dark:text-gray-600">
                                            <path
                                                    d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z"
                                                    clip-rule="evenodd"
                                                    fill-rule="evenodd" />
                                        </svg>
                                        Faucibus commodo massa rhoncus, volutpat.
                                    </figcaption>
                                </figure>
                                <p class="mt-6 text-xl/8">Aliquet nec orci mattis amet quisque ullamcorper neque, nibh
                                    sem. At arcu, sit dui mi, nibh dui, diam eget aliquam. Quisque id at vitae feugiat
                                    egestas ac. Diam nulla orci at in viverra scelerisque eget. Eleifend egestas
                                    fringilla sapien.</p>
                                
                                <a
                                        href="#"
                                        class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100 dark:bg-gray-800/60 dark:text-gray-300 dark:hover:bg-gray-800">
                                    Read more . . .
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="space-y-12 md:col-span-2 py-20">
                        @foreach($articles as $article)
                            <article class="relative isolate flex flex-col gap-8 md:flex-row">
                                <div class="relative aspect-video sm:aspect-2/1 md:aspect-square md:w-64 lg:shrink-0">
                                    <img
                                            src="{{$article['image']}}"
                                            alt=""
                                            class="absolute inset-0 size-full rounded-lg  bg-gray-50 object-cover dark:bg-gray-800" />
                                    <div class="absolute inset-0 rounded-lg  inset-ring inset-ring-gray-900/10 dark:inset-ring-white/10"></div>
                                </div>
                                <div>
                                    <div class="group relative max-w-xl">
                                        <h4 class="mt-3 text-normal/6 font-semibold text-gray-900 group-hover:text-gray-600 dark:text-white dark:group-hover:text-gray-300">
                                            <a href="#"> <span class="absolute inset-0"></span> {{ $article['title'] }}
                                            </a>
                                        </h4>
                                        <div class=" text-xs">
                                            <time
                                                    datetime="2020-03-16"
                                                    class="text-gray-600 dark:text-gray-400">{{ $article['date'] }}</time>
                                        </div>
                                        <p class="mt-3 text-sm/6 text-gray-600 dark:text-gray-400">
                                            {{ $article['excerpt'] }}
                                        </p>
                                        <div class="flex items-center gap-x-4 text-xs">
                                            <a
                                                    href="#"
                                                    class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100 dark:bg-gray-800/60 dark:text-gray-300 dark:hover:bg-gray-800">Tag1</a>
                                            <a
                                                    href="#"
                                                    class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100 dark:bg-gray-800/60 dark:text-gray-300 dark:hover:bg-gray-800">Tag2</a>
                                        </div>
                                    </div>
                                </div>
                            </article>

                        @endforeach
                    </div>
                </div>
                {{-- Text on image --}}
                <h2 class="mt-20">Alternate Blog Layouts</h2>
                <div class="mx-auto  grid max-w-2xl auto-rows-fr grid-cols-1 gap-8  lg:mx-0 lg:max-w-none lg:grid-cols-3">
                    @foreach($articles as $article)
                        <article class="relative isolate flex flex-col justify-end overflow-hidden rounded-lg  bg-gray-900 px-8 pt-80 pb-8 sm:pt-48 lg:pt-80 dark:bg-gray-800">
                            <img
                                    src="{{$article['image']}}"
                                    alt=""
                                    class="absolute inset-0 -z-10 size-full object-cover" />
                            <div class="absolute inset-0 -z-10 bg-linear-to-t from-black via-gray-900/30 dark:from-black/80 dark:via-black/40"></div>
                            <div class="absolute inset-0 -z-10 rounded-lg  inset-ring inset-ring-gray-900/10 dark:inset-ring-white/10"></div>

                            <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm/6 text-gray-50">
                                <time datetime="2020-03-16" class="mr-8">{{ $article['date'] }}</time>
                                <a
                                        href="#"
                                        class="relative z-10 rounded-full bg-transparent px-2 py-1 font-medium text-gray-100 hover:bg-gray-100 hover:text-gray-700 gdark:bg-gray-800/60 dark:text-gray-300 dark:hover:bg-gray-800">Category</a>
                            </div>
                            <h3 class="mt-1 text-lg/4 font-semibold text-white">
                                <a href="#"> <span class="absolute inset-0"></span> {{ $article['title'] }}</a>
                            </h3>
                        </article>
                    @endforeach
                </div>
                {{-- Image then text --}}
                <div class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-x-8 gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                    @foreach($articles as $article)
                        <article class="flex flex-col items-start justify-between">
                            <div class="flex max-w-xl grow flex-col justify-between">
                                <div class="relative w-full">
                                    <img
                                            src="{{ $article['image'] }}"
                                            alt=""
                                            class="aspect-video w-full rounded-lg  bg-gray-100 object-cover sm:aspect-2/1 lg:aspect-3/2 dark:bg-gray-800" />
                                    <div class="absolute inset-0 rounded-lg  inset-ring inset-ring-gray-900/10 dark:inset-ring-white/10"></div>
                                </div>
                                <div class="mt-4 flex items-center gap-x-4 text-xs">
                                    <time
                                            datetime="2020-03-16"
                                            class="text-gray-500 dark:text-gray-400"> {{ $article['date'] }}
                                    </time>
                                    <a
                                            href="#"
                                            class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100 dark:bg-gray-800/60 dark:text-gray-300 dark:hover:bg-gray-800">Category</a>
                                </div>
                                <div class="group relative grow">
                                    <h3 class="mt-3 text-lg/6 font-semibold text-gray-900 group-hover:text-gray-600 dark:text-white dark:group-hover:text-gray-300">
                                        <a href="#"> <span class="absolute inset-0"></span>
                                            {{ $article['title'] }}
                                        </a>
                                    </h3>
                                    <p class="mt-5 line-clamp-3 text-sm/6 text-gray-600 dark:text-gray-400">
                                        {{ $article['excerpt'] }}
                                    </p>
                                </div>

                            </div>
                        </article>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

@endsection
