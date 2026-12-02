<header class="bg-white shadow-sm">
    <div class="mx-auto flex  items-center justify-left md:hidden py-4">
        <button type="button" onclick="toggleMenu()" class="px-4 cursor-pointer text-stone-400">
            <x-heroicon-o-bars-3 class="size-8" />
        </button>
    </div>
    <div id="mobileNav" class="mx-auto flex items-center justify-center hidden md:hidden">
        <div class="flex flex-col items-center w-full">
            <a href="{{ route('dashboard') }}" 
                @class([
                    'py-4',
                    'font-bold ',
                    'hover:bg-orange-100',
                    'bg-orange-100' => request()->routeIs('dashboard'),
                    'hover:text-orange-600',
                    'text-orange-600' => request()->routeIs('dashboard'), // Se ativo fonte fica laranja
                    'text-stone-600' => ! request()->routeIs('dashboard'),
                    'w-full',
                    'text-center'
                ])
            >Início</a>
            <a href="{{ route('reviews.food-reviews') }}" 
                @class([
                    'py-4',
                    'font-bold ',
                    'hover:bg-orange-100',
                    'hover:text-orange-600',
                    'bg-orange-100' => request()->routeIs('reviews.food-reviews'),
                    'text-orange-600' => request()->routeIs('reviews.food-reviews'), // Se ativo fonte fica laranja
                    'text-stone-600' => ! request()->routeIs('reviews.food-reviews'),
                        'w-full',
                    'text-center'
                ])
            >Avaliações</a>
            <a href="{{ route('foods.index') }}" 
                @class([
                    'py-4',
                    'font-bold ',
                    'hover:bg-orange-100',
                    'hover:text-orange-600',
                    'bg-orange-100' => request()->routeIs('foods.index'),
                    'text-orange-600' => request()->routeIs('foods.index'), // Se ativo fonte fica laranja
                    'text-stone-600' => ! request()->routeIs('foods.index'),
                    'w-full',
                    'text-center'
                ])
            >Comidas</a>
            <a href="{{ route('pets.index') }}" 
                @class([
                    'py-4',
                    'font-bold ',
                    'hover:bg-orange-100 ',
                    'hover:text-orange-600',
                    'bg-orange-100' => request()->routeIs('pets.index'),
                    'text-orange-600' => request()->routeIs('pets.index'), // Se ativo fonte fica laranja
                    'text-stone-600' => ! request()->routeIs('pets.index'),
                    'w-full',
                    'text-center'
                ])
            >Meus pets</a>
            <a href="{{ route('users.edit') }}" 
                @class([
                    'py-4',
                    'font-bold ',
                    'hover:bg-orange-100 ',
                    'hover:text-orange-600',
                    'bg-orange-100' => request()->routeIs('users.edit'),
                    'text-orange-600' => request()->routeIs('users.edit'), // Se ativo fonte fica laranja
                    'text-stone-600' => ! request()->routeIs('users.edit'),
                    'w-full',
                    'text-center'
                ])
            >Configurar conta</a>
            <form action="{{ route('logout') }}" method="POST"
                @class([
                    'items-center',
                    'w-full',
                ])
            >
                @csrf
                <button type="submit" class="w-full cursor-pointer  px-4 py-4 font-bold text-red-600 hover:bg-red-500 hover:text-red-50">Sair</button>
            </form>
        </div>
    </div>
    <div class="mx-auto flex items-center justify-between px-6 py-4  hidden md:flex">
        <div class="w-1">
            <a href="{{ route('dashboard') }}" class="text-2xl font-extrabold text-orange-600">{{ config('app.name') }}</a>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" 
                @class([
                    'rounded-full',
                    'px-2',
                    'py-2',
                    'font-bold ',
                    'hover:bg-orange-100',
                    'bg-orange-100' => request()->routeIs('dashboard'),
                    'hover:text-orange-600',
                    'text-orange-600' => request()->routeIs('dashboard'), // Se ativo fonte fica laranja
                    'text-stone-600' => ! request()->routeIs('dashboard'),
                ])
            >Início</a>
            <a href="{{ route('reviews.food-reviews') }}" 
                @class([
                    'rounded-full',
                    'px-2',
                    'py-2',
                    'font-bold ',
                    'hover:bg-orange-100',
                    'hover:text-orange-600',
                    'bg-orange-100' => request()->routeIs('reviews.food-reviews'),
                    'text-orange-600' => request()->routeIs('reviews.food-reviews'), // Se ativo fonte fica laranja
                    'text-stone-600' => ! request()->routeIs('reviews.food-reviews'),
                ])
            >Avaliações</a>
            <a href="{{ route('foods.index') }}" 
                @class([
                    'rounded-full',
                    'px-2',
                    'py-2',
                    'font-bold ',
                    'hover:bg-orange-100',
                    'hover:text-orange-600',
                    'bg-orange-100' => request()->routeIs('foods.index'),
                    'text-orange-600' => request()->routeIs('foods.index'), // Se ativo fonte fica laranja
                    'text-stone-600' => ! request()->routeIs('foods.index'),
                ])
            >Comidas</a>
            <a href="{{ route('pets.index') }}" 
                @class([
                    'rounded-full',
                    'px-2',
                    'py-2',
                    'font-bold ',
                    'hover:bg-orange-100 ',
                    'hover:text-orange-600',
                    'bg-orange-100' => request()->routeIs('pets.index'),
                    'text-orange-600' => request()->routeIs('pets.index'), // Se ativo fonte fica laranja
                    'text-stone-600' => ! request()->routeIs('pets.index'),
                ])
            >Meus pets</a>
            <a  href="{{ route('users.edit', []) }}" class="text-stone-600">{{ auth()->user()->name }}</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="cursor-pointer rounded-full border border-orange-500 px-4 py-2 font-bold text-orange-600 hover:bg-orange-50">Sair</button>
            </form>
        </div>
    </div>
</header>