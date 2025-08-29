<div class=" border-b-2 border-gray-100">
    <nav class="flex justify-between items-center pt-2 px-4">
        <div class="">
            <h1 class="text-orange-500 text-2xl ">Kanjunju Market</h1>
        </div>
        <div class="w-1/3 relative">
            <input type="text" placeholder="What are you looking for!" class="border-2 border-gray-400 rounded-full p-2 w-full">
            <div class="flex gap-2 absolute right-1 top-1 bg-orange-500 text-white px-4 py-[6px] rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 ">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                Search
            </div>
        </div>
        <div class="">
            <?php if (isLogin()) : ?>
                <form action="?action=logout" method="post">
                    <button type="submit" class="bg-white hover:bg-orange-500 hover:text-white duration-300 text-black font-bold py-2 px-4 rounded">Logout</button>
                </form>
            <?php else : ?>
                <a href="?action=login" class="bg-white hover:bg-orange-500 hover:text-white duration-300 text-black  py-2 px-4 rounded flex gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    Sign In
                </a>
            <?php endif; ?>
        </div>
    </nav>
    <div class="">
        <nav class="flex justify-center items-center p-4">
            <div class="w-full">
                <ul class="flex gap-4">
                    <li class="hover:text-orange-500 duration-300"><a href="#">Home</a></li>
                    <li class="hover:text-orange-500 duration-300"><a href="#">About</a></li>
                    <li class="hover:text-orange-500 duration-300"><a href="#">Contact</a></li>
                </ul>
            </div>
        </nav>
    </div>
</div>