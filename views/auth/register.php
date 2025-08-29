<div class="h-full w-full grid place-content-center bg-gray-200 ">
    <div class=" w-[90vw] md:w-[50vw] lg:w-[30vw] bg-white rounded-lg shadow-2xl p-10">
        <h1 class="text-center text-3xl font-bold">Create New Acc Here</h1>
        <p class="text-center">hapa kama sio Admin Usijari!</p>

        <form action="" method="post">
            <div class="flex flex-col w-[70%] mx-auto mt-10 space-y-2">
                <label for="email">Name</label>
                <input type="text" name="name" id="name" required class="p-2 border-2 border-gray-400 rounded-lg"
                    placeholder="Enter Your Email">
            </div>

            <div class="flex flex-col w-[70%] mx-auto mt-10 space-y-2">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required class="p-2 border-2 border-gray-400 rounded-lg"
                    placeholder="Enter Your Email">
            </div>

            <div class="flex flex-col w-[70%] mx-auto mt-5 space-y-2">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required
                    class="p-2 border-2 border-gray-400 rounded-lg" placeholder="******">
            </div>

            <div class="w-[70%] mx-auto">
                <button
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold p-4 rounded-lg mt-5 w-full ">Sign Up</button>
            </div>
        </form>
    </div>
</div>