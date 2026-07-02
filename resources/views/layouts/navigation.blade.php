<nav class="bg-blue-800 border-b border-blue-900">

    <div class="mx-auto px-6">

        <div class="flex justify-between h-16">

            <div class="flex items-center">

                <h1 class="text-white text-xl font-bold">
                    Sistem Pengaduan Dukcapil
                </h1>

            </div>

            <div class="flex items-center">

                <span class="text-white mr-4">
                    {{ Auth::user()->name }}
                </span>

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button class="text-white">
                            ▼
                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault();
                                         this.closest('form').submit();">

                                Logout

                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

        </div>

    </div>

</nav>